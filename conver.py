import pandas as pd

# 1. Leer el archivo Excel
df = pd.read_excel('datos.xlsx')

# 2. Seleccionar solo las columnas necesarias
columns_needed = ['PROVINCIA', 'MUNICIPIO', 'LOCALIDAD', 'RECINTO', 'MESA']
df = df[columns_needed]

# Función para limpiar y escapar caracteres para SQL
def sql_safe(text):
    if pd.isna(text):
        return ''
    return str(text).replace("'", "''")  # Escapar apóstrofes

# 3. Generar archivo SQL válido para PostgreSQL
table_name = 'recintos'  # Cambia por el nombre de tu tabla
columns_sql = ['provincia', 'municipio', 'localidad', 'recinto', 'mesas']

values_list = []
for _, row in df.iterrows():
    prov = sql_safe(row['PROVINCIA'])
    muni = sql_safe(row['MUNICIPIO'])
    localidad = sql_safe(row['LOCALIDAD'])
    recinto = sql_safe(row['RECINTO'])
    mesas = row['MESA']
    values_list.append(f"('{prov}', '{muni}', '{localidad}', '{recinto}', {mesas})")

# Unir todas las filas con comas
values_str = ",\n".join(values_list)

# Crear SQL final
sql = f"INSERT INTO {table_name} ({', '.join(columns_sql)}) VALUES\n{values_str};"

# Guardar en archivo
with open('insert_recintos_postgres.sql', 'w', encoding='utf-8') as f:
    f.write(sql)

print("Archivo SQL generado correctamente con todas las filas tal cual.")
