import csv
import re
import os
import io
import pandas as pd
import pyarrow as pa
import pyarrow.parquet as pq

# --- Configuración ---

# El nombre de tu archivo SQL gigante
SQL_FILE_PATH = 'miconsul_uno (2) working.sql'

# 1. Tablas que irán a PARQUET (las grandes)
PARQUET_TABLES = [
    'events_tt',
    'ospos_expedientes',
    'ospos_sales',
    'ospos_sales_items'
]

# 2. Tablas que irán a CSV (las demás que nos interesan)
CSV_TABLES = [
    'materiales',
    'ospos_inventory',
    'ospos_sales_comisiones'
]

# 3. Tamaño del lote para escribir en Parquet (ajústalo según tu RAM)
# 50,000 filas es un tamaño razonable
BATCH_SIZE = 50000

# Carpeta donde se guardarán los archivos
OUTPUT_DIR = 'output_data'

# Codificación del archivo SQL de entrada
INPUT_ENCODING = 'iso-8859-1'
# Codificación para los archivos CSV de salida
OUTPUT_ENCODING_CSV = 'utf-8'

# ---------------------

# Expresión regular para capturar el INSERT
insert_re = re.compile(
    r"INSERT INTO \`([^`]+)\` \(([^)]+)\) VALUES", 
    re.IGNORECASE
)

# Diccionarios para manejar los 'writers' de cada tipo
csv_writers = {}
file_handles_csv = {}

parquet_writers = {}
parquet_schemas = {}
parquet_batches = {}
parquet_headers = {}

# Asegurarse de que el directorio de salida exista
os.makedirs(OUTPUT_DIR, exist_ok=True)

# Variables de estado
current_table_name = None
current_writer_csv = None
is_parquet_table = False

print(f"Iniciando procesamiento de {SQL_FILE_PATH}...")

try:
    with open(SQL_FILE_PATH, 'r', encoding=INPUT_ENCODING) as f_sql:
        for line in f_sql:
            
            # 1. Buscar una nueva declaración INSERT
            match = insert_re.match(line)
            if match:
                table_name = match.group(1)
                
                # Resetear estados
                current_writer_csv = None
                is_parquet_table = False
                
                # Parsear los encabezados (columnas)
                headers_raw = match.group(2)
                headers = [h.strip().strip('`') for h in headers_raw.split(',')]

                # --- CASO 1: Tabla PARQUET ---
                if table_name in PARQUET_TABLES:
                    print(f"\n--- Procesando (Parquet): {table_name} ---")
                    is_parquet_table = True
                    current_table_name = table_name
                    parquet_headers[table_name] = headers
                    
                    if table_name not in parquet_writers:
                        parquet_path = os.path.join(OUTPUT_DIR, f"{table_name}.parquet")
                        print(f"Creando archivo: {parquet_path}")
                        
                        # Crear un esquema de PyArrow (asumiendo todo como string)
                        # Esto es más seguro que inferir tipos lote por lote
                        pa_schema = pa.schema(
                            [(h, pa.string()) for h in headers]
                        )
                        parquet_schemas[table_name] = pa_schema
                        
                        # Crear el writer de Parquet
                        writer = pq.ParquetWriter(parquet_path, pa_schema)
                        parquet_writers[table_name] = writer
                        parquet_batches[table_name] = []

                # --- CASO 2: Tabla CSV ---
                elif table_name in CSV_TABLES:
                    print(f"\n--- Procesando (CSV): {table_name} ---")
                    current_table_name = table_name
                    
                    if table_name not in csv_writers:
                        csv_path = os.path.join(OUTPUT_DIR, f"{table_name}.csv")
                        print(f"Creando archivo: {csv_path}")
                        
                        f_out = open(csv_path, 'w', encoding=OUTPUT_ENCODING_CSV, newline='')
                        writer = csv.writer(f_out)
                        writer.writerow(headers) # Escribir la fila de encabezados
                        
                        file_handles_csv[table_name] = f_out
                        csv_writers[table_name] = writer
                    
                    current_writer_csv = csv_writers[table_name]
                
                # --- CASO 3: Tabla que no nos interesa ---
                else:
                    current_table_name = None

                continue # Pasar a la siguiente línea (donde empiezan los datos)

            # 2. Si no estamos rastreando una tabla, saltar línea
            if not current_table_name:
                continue

            # 3. Procesar las filas de datos
            line_stripped = line.strip()
            
            if line_stripped.startswith('('):
                is_last_row = False
                if line_stripped.endswith(');'):
                    is_last_row = True
                    data_string = line_stripped[1:-2] 
                elif line_stripped.endswith('),'):
                    data_string = line_stripped[1:-2]
                else:
                    continue

                # Parsear la fila de forma segura
                try:
                    reader = csv.reader(
                        io.StringIO(data_string), 
                        quotechar="'",
                        escapechar='\\',
                        skipinitialspace=True
                    )
                    row = next(reader)
                    cleaned_row = []
                    for val in row:
                        cleaned_val = val.strip()
                        if cleaned_val == 'NULL':
                            cleaned_row.append(None) # Usar None para Parquet/Pandas
                        else:
                            cleaned_row.append(cleaned_val)
                except Exception as e:
                    print(f"Error parseando fila: {e} | Fila: {data_string[:50]}...")
                    continue
                
                # --- Escribir en PARQUET (Batch) ---
                if is_parquet_table:
                    parquet_batches[current_table_name].append(cleaned_row)
                    
                    batch = parquet_batches[current_table_name]
                    
                    # Si el lote está lleno O es la última fila del INSERT, escribir
                    if len(batch) >= BATCH_SIZE or is_last_row:
                        if batch: # Asegurarse de que el lote no esté vacío
                            # Crear un DataFrame y luego una Tabla de PyArrow
                            df = pd.DataFrame(batch, columns=parquet_headers[current_table_name])
                            pa_table = pa.Table.from_pandas(df, schema=parquet_schemas[current_table_name])
                            
                            parquet_writers[current_table_name].write_table(pa_table)
                            batch.clear() # Limpiar el lote

                # --- Escribir en CSV (Directo) ---
                elif current_writer_csv:
                    # CSV no maneja 'None', usar string vacío
                    csv_row = [val if val is not None else '' for val in cleaned_row]
                    current_writer_csv.writerow(csv_row)

                # Si fue la última fila, resetear el estado
                if is_last_row:
                    current_table_name = None
                    current_writer_csv = None
                    is_parquet_table = False

finally:
    # 4. Cerrar todos los archivos
    print("\nProceso terminado. Cerrando archivos...")
    for f in file_handles_csv.values():
        f.close()
        
    for w in parquet_writers.values():
        w.close()

print(f"¡Éxito! Los archivos están en la carpeta '{OUTPUT_DIR}'.")