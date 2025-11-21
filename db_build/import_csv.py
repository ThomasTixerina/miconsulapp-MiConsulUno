import csv
import re
import os
import io
import pandas as pd
import pyarrow as pa
import pyarrow.parquet as pq

# --- Configuración ---

SQL_FILE_PATH = 'miconsul_uno (2) working.sql'
OUTPUT_DIR = 'output_data'
BATCH_SIZE = 50000

# Tablas que queremos en PARQUET
PARQUET_TABLES = [
    'events_tt',
    'ospos_expedientes',
    'ospos_sales',
    'ospos_sales_items'
]

# Tablas que queremos en CSV
# NOTA: Agregué la coma que faltaba después de 'ospos_sales_items'
CSV_TABLES = [
    'events_tt',
    'ospos_expedientes',
    'ospos_sales',
    'ospos_sales_items',
    'materiales',
    'ospos_inventory',
    'ospos_sales_comisiones'
]

INPUT_ENCODING = 'iso-8859-1'
OUTPUT_ENCODING_CSV = 'utf-8'

# ---------------------

insert_re = re.compile(r"INSERT INTO \`([^`]+)\` \(([^)]+)\) VALUES", re.IGNORECASE)

# Gestión de recursos
csv_writers = {}
file_handles_csv = {}
parquet_writers = {}
parquet_schemas = {}
parquet_batches = {}
parquet_headers = {}

os.makedirs(OUTPUT_DIR, exist_ok=True)

# Variables de estado para el bucle
current_table_name = None
write_to_parquet = False
write_to_csv = False
current_writer_csv = None

print(f"Iniciando procesamiento dual (CSV + Parquet)...")

try:
    with open(SQL_FILE_PATH, 'r', encoding=INPUT_ENCODING) as f_sql:
        for line in f_sql:
            
            # -------------------------------------------------------
            # 1. DETECCIÓN DE NUEVO INSERT (Cabecera)
            # -------------------------------------------------------
            match = insert_re.match(line)
            if match:
                table_name = match.group(1)
                
                # Reiniciar banderas para esta nueva tabla
                write_to_parquet = False
                write_to_csv = False
                current_writer_csv = None
                
                # Verificar si debemos procesar esta tabla en algún formato
                is_in_parquet_list = table_name in PARQUET_TABLES
                is_in_csv_list = table_name in CSV_TABLES
                
                if not is_in_parquet_list and not is_in_csv_list:
                    current_table_name = None
                    continue # No nos interesa, siguiente línea
                
                # Si llegamos aquí, sí nos interesa
                current_table_name = table_name
                headers_raw = match.group(2)
                headers = [h.strip().strip('`') for h in headers_raw.split(',')]
                
                print(f"--> Procesando tabla: {table_name}")

                # --- CONFIGURAR PARQUET ---
                if is_in_parquet_list:
                    write_to_parquet = True
                    parquet_headers[table_name] = headers
                    if table_name not in parquet_writers:
                        path = os.path.join(OUTPUT_DIR, f"{table_name}.parquet")
                        # Esquema: todo string para evitar errores de tipos mixtos
                        pa_schema = pa.schema([(h, pa.string()) for h in headers])
                        parquet_schemas[table_name] = pa_schema
                        parquet_writers[table_name] = pq.ParquetWriter(path, pa_schema)
                        parquet_batches[table_name] = []
                
                # --- CONFIGURAR CSV ---
                if is_in_csv_list:
                    write_to_csv = True
                    if table_name not in csv_writers:
                        path = os.path.join(OUTPUT_DIR, f"{table_name}.csv")
                        f_out = open(path, 'w', encoding=OUTPUT_ENCODING_CSV, newline='')
                        writer = csv.writer(f_out)
                        writer.writerow(headers)
                        file_handles_csv[table_name] = f_out
                        csv_writers[table_name] = writer
                    current_writer_csv = csv_writers[table_name]
                
                continue

            # -------------------------------------------------------
            # 2. PROCESAMIENTO DE FILAS DE DATOS
            # -------------------------------------------------------
            if not current_table_name:
                continue

            line_stripped = line.strip()
            if not line_stripped.startswith('('):
                continue

            # Detectar final del bloque INSERT
            is_last_row = False
            data_string = ""
            
            if line_stripped.endswith(');'):
                is_last_row = True
                data_string = line_stripped[1:-2]
            elif line_stripped.endswith('),'):
                data_string = line_stripped[1:-2]
            else:
                continue # Línea malformada o vacía

            # Parsear la línea SQL a una lista de Python
            try:
                reader = csv.reader(io.StringIO(data_string), quotechar="'", escapechar='\\', skipinitialspace=True)
                row = next(reader)
            except Exception as e:
                print(f"Error parseando fila en {current_table_name}: {e}")
                continue

            # Limpieza base (convertir 'NULL' string a objeto None de Python)
            cleaned_row = []
            for val in row:
                v = val.strip()
                if v == 'NULL':
                    cleaned_row.append(None)
                else:
                    cleaned_row.append(v)

            # --- ESCRIBIR EN PARQUET ---
            if write_to_parquet:
                parquet_batches[current_table_name].append(cleaned_row)
                
                # Flush del batch si está lleno o es la última fila
                batch = parquet_batches[current_table_name]
                if len(batch) >= BATCH_SIZE or is_last_row:
                    if batch:
                        df = pd.DataFrame(batch, columns=parquet_headers[current_table_name])
                        table = pa.Table.from_pandas(df, schema=parquet_schemas[current_table_name])
                        parquet_writers[current_table_name].write_table(table)
                        batch.clear()

            # --- ESCRIBIR EN CSV ---
            if write_to_csv:
                # Transformación especial para CSV MySQL: None -> '\N'
                csv_row = ['\\N' if val is None else val for val in cleaned_row]
                current_writer_csv.writerow(csv_row)

            # Resetear al finalizar el INSERT
            if is_last_row:
                current_table_name = None
                write_to_parquet = False
                write_to_csv = False

finally:
    print("\nCerrando archivos...")
    for f in file_handles_csv.values():
        f.close()
    for w in parquet_writers.values():
        w.close()
        
print(f"¡Terminado! Revisa la carpeta: {OUTPUT_DIR}")
