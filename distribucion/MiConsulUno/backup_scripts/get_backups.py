from tables import get_tables
from sqlalchemy import create_engine
import pandas as pd
import datetime
import os

ENV = os.getenv('BACKUP_ENV', 'local')
ts = int(datetime.datetime.now().timestamp())

def create_subfolder():
    os.makedirs(f'./backups/{ENV}/{ts}', exist_ok=True)

db_host = os.getenv('BACKUP_DB_HOST') or os.getenv('MYSQL_HOST') or '127.0.0.1'
db_port = int(os.getenv('BACKUP_DB_PORT') or os.getenv('MYSQL_PORT') or '3306')
db_name = os.getenv('BACKUP_DB_NAME') or os.getenv('MYSQL_DATABASE') or os.getenv('MYSQL_DB') or 'miconsul_uno'
db_user = os.getenv('BACKUP_DB_USER') or os.getenv('MYSQL_USER') or 'root'
db_password = os.getenv('BACKUP_DB_PASSWORD') or os.getenv('MYSQL_ROOT_PASSWORD') or os.getenv('MYSQL_PASSWORD') or ''

if not db_password:
    raise SystemExit('Missing DB password. Set BACKUP_DB_PASSWORD or MYSQL_ROOT_PASSWORD/MYSQL_PASSWORD')

engine = create_engine(
    f"mysql+mysqlconnector://{db_user}:{db_password}@{db_host}:{db_port}/{db_name}"
)

config = {
    'user': db_user,
    'password': db_password,
    'host': db_host,
    'database': db_name,
    'port': db_port,
}


create_subfolder()

for table in get_tables(config):
    df = pd.read_sql(f"SELECT * FROM {table}", engine)
    df.to_csv(f'./backups/{ENV}/{ts}/{table}.csv', index=False)
