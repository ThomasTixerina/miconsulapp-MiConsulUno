"""
Conexión a base de datos MySQL.
Reutiliza la misma conexión que el sistema actual.
"""

import mysql.connector
from mysql.connector import pooling, Error as MySQLError
from typing import Optional, Dict, List, Any
from contextlib import contextmanager
from dataclasses import dataclass
import logging

from .config import get_config

logger = logging.getLogger(__name__)


@dataclass
class DatabaseConfig:
    host: str
    port: int
    user: str
    password: str
    database: str
    pool_name: str = 'miconsul_pool'
    pool_size: int = 5


class Database:
    _pool: Optional[pooling.MySQLConnectionPool] = None
    _config: Optional[DatabaseConfig] = None
    
    @classmethod
    def initialize(cls, config: Optional[DatabaseConfig] = None):
        if config is None:
            app_config = get_config()
            config = DatabaseConfig(
                host=app_config.MYSQL_HOST,
                port=app_config.MYSQL_PORT,
                user=app_config.MYSQL_USER,
                password=app_config.MYSQL_PASSWORD,
                database=app_config.MYSQL_DATABASE,
            )
        
        cls._config = config
        
        try:
            cls._pool = pooling.MySQLConnectionPool(
                pool_name=config.pool_name,
                pool_size=config.pool_size,
                host=config.host,
                port=config.port,
                user=config.user,
                password=config.password,
                database=config.database,
                autocommit=True,
                charset='utf8mb4',
                collation='utf8mb4_unicode_ci'
            )
            logger.info(f"Pool MySQL creado: {config.host}:{config.port}/{config.database}")
        except MySQLError as e:
            logger.error(f"Error creando pool MySQL: {e}")
            raise
    
    @classmethod
    def get_connection(cls):
        if cls._pool is None:
            cls.initialize()
        
        try:
            return cls._pool.get_connection()
        except MySQLError as e:
            logger.error(f"Error obteniendo conexión: {e}")
            raise
    
    @classmethod
    @contextmanager
    def connection(cls):
        conn = None
        try:
            conn = cls.get_connection()
            yield conn
        finally:
            if conn:
                conn.close()
    
    @classmethod
    def execute_query(cls, query: str, params: tuple = None, fetch: str = 'all') -> Any:
        with cls.connection() as conn:
            cursor = conn.cursor(dictionary=True)
            try:
                cursor.execute(query, params)
                
                if fetch == 'all':
                    return cursor.fetchall()
                elif fetch == 'one':
                    return cursor.fetchone()
                elif fetch == 'value':
                    row = cursor.fetchone()
                    return list(row.values())[0] if row else None
                else:
                    return cursor.fetchall()
            finally:
                cursor.close()
    
    @classmethod
    def execute_insert(cls, query: str, params: tuple = None) -> int:
        with cls.connection() as conn:
            cursor = conn.cursor()
            try:
                cursor.execute(query, params)
                conn.commit()
                return cursor.lastrowid
            finally:
                cursor.close()
    
    @classmethod
    def execute_update(cls, query: str, params: tuple = None) -> int:
        with cls.connection() as conn:
            cursor = conn.cursor()
            try:
                cursor.execute(query, params)
                conn.commit()
                return cursor.rowcount
            finally:
                cursor.close()
    
    @classmethod
    def execute_many(cls, query: str, params_list: List[tuple]) -> int:
        with cls.connection() as conn:
            cursor = conn.cursor()
            try:
                cursor.executemany(query, params_list)
                conn.commit()
                return cursor.rowcount
            finally:
                cursor.close()
    
    @classmethod
    def check_first_sale(cls, customer_id: int) -> int:
        query = "SELECT COUNT(*) as venta_count FROM ospos_sales WHERE customer_id = %s"
        result = cls.execute_query(query, (customer_id,), fetch='value')
        return result or 0
    
    @classmethod
    def get_patient_data(cls, person_id: int) -> Optional[Dict]:
        query = """
            SELECT 
                p.person_id,
                p.first_name,
                p.last_name,
                p.email,
                p.phone_number,
                p.address_1,
                p.city,
                p.state,
                p.zip
            FROM ospos_people p
            WHERE p.person_id = %s
        """
        return cls.execute_query(query, (person_id,), fetch='one')
    
    @classmethod
    def get_sale_data(cls, sale_id: int) -> Optional[Dict]:
        query = """
            SELECT 
                s.sale_id,
                s.sale_time,
                s.subtotal,
                s.tax,
                s.total,
                s.internal_comment,
                s.is_suspended,
                s.customer_id,
                s.employee_id,
                s.doctor_id,
                s.store_id,
                CONCAT(p.first_name, ' ', p.last_name) AS paciente_nombre,
                p.email AS paciente_email,
                p.phone_number AS paciente_telefono,
                CONCAT(emp.first_name, ' ', emp.last_name) AS recepcion,
                CONCAT(doc.first_name, ' ', doc.last_name) AS doctor,
                suc.name AS sucursal_nombre,
                suc.phone AS sucursal_tel,
                suc.address AS sucursal_dir
            FROM ospos_sales s
            LEFT JOIN ospos_people p ON s.customer_id = p.person_id
            LEFT JOIN ospos_people emp ON s.employee_id = emp.person_id
            LEFT JOIN ospos_people doc ON s.doctor_id = doc.person_id
            LEFT JOIN ospos_locations suc ON s.store_id = suc.location_id
            WHERE s.sale_id = %s
        """
        return cls.execute_query(query, (sale_id,), fetch='one')
    
    @classmethod
    def get_sale_items(cls, sale_id: int) -> List[Dict]:
        query = """
            SELECT 
                i.name AS servicio,
                si.unit_price AS precio,
                si.quantity_purchased AS cantidad,
                si.discount_percent AS descuento,
                ROUND(si.unit_price * si.quantity_purchased * (1 - si.discount_percent / 100), 2) AS total_item
            FROM ospos_sale_items si
            LEFT JOIN ospos_items i ON si.item_id = i.item_id
            WHERE si.sale_id = %s
            ORDER BY si.line ASC
        """
        return cls.execute_query(query, (sale_id,), fetch='all')
    
    @classmethod
    def get_sale_payments(cls, sale_id: int) -> List[Dict]:
        query = """
            SELECT 
                payment_type AS metodo,
                payment_amount * -1 AS monto
            FROM ospos_sale_payments
            WHERE sale_id = %s
            ORDER BY payment_id ASC
        """
        return cls.execute_query(query, (sale_id,), fetch='all')
    
    @classmethod
    def close_pool(cls):
        if cls._pool:
            cls._pool = None
            logger.info("Pool MySQL cerrado")


@contextmanager
def get_db_connection():
    with Database.connection() as conn:
        yield conn


def init_db(config: Optional[DatabaseConfig] = None):
    Database.initialize(config)
    return Database
