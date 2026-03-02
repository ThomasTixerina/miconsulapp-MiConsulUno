"""
MiConsul Python - Core Module
Infraestructura base para workflows migrados de n8n
"""

from .config import Config, get_config
from .database import Database, get_db_connection
from .email_service import EmailService, send_email
from .whatsapp_ycloud import YCloudClient, send_whatsapp
from .logger import WorkflowLogger, log_execution, log_success, log_error, log_warning, log_info, get_logger

__all__ = [
    'Config', 'get_config',
    'Database', 'get_db_connection', 
    'EmailService', 'send_email',
    'YCloudClient', 'send_whatsapp',
    'WorkflowLogger', 'log_execution', 'log_success', 'log_error', 'log_warning', 'log_info', 'get_logger'
]

__version__ = '1.0.0'
