from tables import get_tables
from sqlalchemy import create_engine
import pandas as pd
import datetime
import os

ENV = 'uat'

ts = int(datetime.datetime.now().timestamp())
def create_subfolder():
    os.mkdir(f'./backups/{ENV}/{ts}')

port = {
    'dev':7001,
    'uat':8001,
    'prod':9001
}

engine = create_engine(f"mysql+mysqlconnector://root:rootpass@100.101.161.29:{port[ENV]}/miconsul_uno")

config = {
        'user':'root',
        'password':'rootpass',
        'host':'100.101.161.29',
        'database':'miconsul_uno',
        'port':port[ENV]
    }


create_subfolder()

for table in get_tables(config):
    df = pd.read_sql(f"SELECT * FROM {table}", engine)
    df.to_csv(f'./backups/{ENV}/{ts}/{table}.csv', index=False)