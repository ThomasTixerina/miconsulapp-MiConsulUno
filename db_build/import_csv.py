import csv
import re
import os
import io

# --- Configuración ---

# El nombre de tu archivo SQL gigante
SQL_FILE_PATH = 'miconsul_uno (2) working.sql'

# Las tablas específicas que quieres extraer
TARGET_TABLES = [
    'events_tt',
    'materiales',
    'ospos_expedientes',
    'ospos_inventory',
    'ospos_sales',
    'ospos_sales_comisiones',
    'ospos_sales_items'
]

# Carpeta donde se guardarán los CSVs
OUTPUT_DIR = 'output_csvs'

# Codificación del archivo SQL de entrada
INPUT_ENCODING = 'iso-8859-1'

# Codificación para los archivos CSV de salida (UTF-8 es recomendado)
OUTPUT_ENCODING = 'iso-8859-1'

# ---------------------

# Compilamos una expresión regular para capturar eficientemente
# el nombre de la tabla y la lista de columnas.
# Ejemplo: INSERT INTO `events_tt` (`col1`, `col2`) VALUES
insert_re = re.compile(
    r"INSERT INTO \`([^`]+)\` \(([^)]+)\) VALUES", 
    re.IGNORECASE
)

# Diccionario para mantener abiertos los archivos CSV y sus writers
csv_writers = {}
file_handles = {}

# Asegurarse de que el directorio de salida exista
os.makedirs(OUTPUT_DIR, exist_ok=True)

# Variables de estado
current_table_name = None
current_writer = None

print(f"Iniciando procesamiento de {SQL_FILE_PATH}...")

try:
    with open(SQL_FILE_PATH, 'r', encoding=INPUT_ENCODING) as f_sql:
        for line in f_sql:
            
            # 1. Buscar una nueva declaración INSERT
            match = insert_re.match(line)
            if match:
                table_name = match.group(1)
                
                # Si no es una tabla que nos interesa, la ignoramos
                if table_name not in TARGET_TABLES:
                    current_writer = None
                    continue

                print(f"\n--- Encontrada tabla: {table_name} ---")
                current_table_name = table_name

                # 2. Preparar el archivo CSV (si es la primera vez que vemos esta tabla)
                if table_name not in csv_writers:
                    # Parsear los encabezados (columnas)
                    headers_raw = match.group(2)
                    headers = [h.strip().strip('`') for h in headers_raw.split(',')]
                    
                    csv_path = os.path.join(OUTPUT_DIR, f"{table_name}.csv")
                    print(f"Creando archivo: {csv_path}")
                    
                    f_out = open(csv_path, 'w', encoding=OUTPUT_ENCODING, newline='')
                    writer = csv.writer(f_out)
                    writer.writerow(headers) # Escribir la fila de encabezados
                    
                    file_handles[table_name] = f_out
                    csv_writers[table_name] = writer
                
                # Establecer el writer activo
                current_writer = csv_writers[table_name]
                continue # Pasar a la siguiente línea (donde empiezan los datos)

            # 3. Si estamos "dentro" de un INSERT, procesar las filas de datos
            if current_writer:
                line_stripped = line.strip()
                
                # Las filas de datos comienzan con '('
                if line_stripped.startswith('('):
                    # Determinar si es la última fila de este batch
                    is_last_row = False
                    if line_stripped.endswith(');'):
                        is_last_row = True
                        # Quitar el '(' inicial y el ');' final
                        data_string = line_stripped[1:-2] 
                    elif line_stripped.endswith('),'):
                        # Quitar el '(' inicial y el '),' final
                        data_string = line_stripped[1:-2]
                    else:
                        # Línea malformada o un INSERT de una sola línea muy raro
                        continue

                    # 4. Usar csv.reader para parsear la fila de forma segura
                    # Esto maneja comas dentro de strings, 'NULLs', etc.
                    reader = csv.reader(
                        io.StringIO(data_string), 
                        quotechar="'",  # El dump usa comillas simples
                        escapechar='\\', # Asumimos escape estándar
                        skipinitialspace=True
                    )
                    
                    try:
                        row = next(reader)
                        # Limpiar los valores (quitar espacios extra y convertir 'NULL' a '')
                        cleaned_row = []
                        for val in row:
                            cleaned_val = val.strip()
                            if cleaned_val == 'NULL':
                                cleaned_row.append('')
                            else:
                                cleaned_row.append(cleaned_val)
                        
                        # Escribir la fila limpia al CSV
                        current_writer.writerow(cleaned_row)

                    except StopIteration:
                        # Fila vacía (ej. '();'), la ignoramos
                        pass
                    
                    # 5. Si fue la última fila, resetear el estado
                    if is_last_row:
                        current_writer = None
                        current_table_name = None

finally:
    # 6. Cerrar todos los archivos CSV
    print("\nProceso terminado. Cerrando archivos...")
    for f in file_handles.values():
        f.close()

print(f"¡Éxito! Los archivos CSV están en la carpeta '{OUTPUT_DIR}'.")