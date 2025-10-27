import mysql.connector

def get_tables():
    config = {
        'user':'',
        'password':'',
        'host':'',
        'database':'miconsul_uno',
        'port':3306
    }

    try:
        conn = mysql.connector.connect(**config)
        cursor = conn.cursor()

        cursor.execute('SHOW TABLES;')

        print(f'Tables in database {config["database"]}')

        for (table_name,) in cursor:
            print(f'- {table_name}')

    except mysql.connector.Error as err:
        print(err)

    finally:
        # 4. Close the cursor and connection
        if 'cursor' in locals() and cursor is not None:
            cursor.close()
        if 'conn' in locals() and conn.is_connected():
            conn.close()
            print("\nConnection closed.")