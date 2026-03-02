"""
Configuración centralizada para MiConsul Python.
Lee variables de entorno desde .env y proporciona acceso uniforme.
"""

import os
from pathlib import Path
from dataclasses import dataclass, field
from typing import Optional
from dotenv import load_dotenv


@dataclass
class Config:
    MYSQL_HOST: str = 'localhost'
    MYSQL_PORT: int = 3306
    MYSQL_USER: str = 'miconsul_uno'
    MYSQL_PASSWORD: str = ''
    MYSQL_DATABASE: str = 'miconsul_uno'
    
    SMTP_HOST: str = 'smtp.gmail.com'
    SMTP_PORT: int = 587
    SMTP_USER: str = ''
    SMTP_PASSWORD: str = ''
    SMTP_FROM_EMAIL: str = 'notificaciones@miconsul.com'
    SMTP_FROM_NAME: str = 'MiConsul Dental'
    
    YCLOUD_API_KEY: str = ''
    YCLOUD_API_URL: str = 'https://api.ycloud.com/v2/whatsapp/messages'
    YCLOUD_SENDER: str = ''
    
    GOOGLE_CLIENT_ID: str = ''
    GOOGLE_CLIENT_SECRET: str = ''
    
    LOG_FILE: str = 'logs/workflows.json'
    LOG_LEVEL: str = 'INFO'
    
    CLINICA_NOMBRE: str = 'MiConsul Dental'
    CLINICA_SLOGAN: str = 'Sonrisas que duran toda la vida'
    CLINICA_LOGO_URL: str = ''
    CLINICA_TELEFONO: str = ''
    CLINICA_EMAIL: str = ''
    CLINICA_WEB: str = ''
    CLINICA_INSTAGRAM: str = ''
    
    ENVIRONMENT: str = 'development'
    DEBUG: bool = False
    
    _instance: Optional['Config'] = field(default=None, repr=False)
    
    @classmethod
    def get_instance(cls) -> 'Config':
        if cls._instance is None:
            cls._instance = cls._load_from_env()
        return cls._instance
    
    @classmethod
    def _load_from_env(cls) -> 'Config':
        env_path = Path(__file__).parent.parent / '.env'
        if env_path.exists():
            load_dotenv(env_path)
        else:
            load_dotenv()
        
        return cls(
            MYSQL_HOST=os.getenv('MYSQL_HOST', 'localhost'),
            MYSQL_PORT=int(os.getenv('MYSQL_PORT', '3306')),
            MYSQL_USER=os.getenv('MYSQL_USER', 'miconsul_uno'),
            MYSQL_PASSWORD=os.getenv('MYSQL_PASSWORD', ''),
            MYSQL_DATABASE=os.getenv('MYSQL_DATABASE', 'miconsul_uno'),
            
            SMTP_HOST=os.getenv('SMTP_HOST', 'smtp.gmail.com'),
            SMTP_PORT=int(os.getenv('SMTP_PORT', '587')),
            SMTP_USER=os.getenv('SMTP_USER', ''),
            SMTP_PASSWORD=os.getenv('SMTP_PASSWORD', ''),
            SMTP_FROM_EMAIL=os.getenv('SMTP_FROM_EMAIL', 'notificaciones@miconsul.com'),
            SMTP_FROM_NAME=os.getenv('SMTP_FROM_NAME', 'MiConsul Dental'),
            
            YCLOUD_API_KEY=os.getenv('YCLOUD_API_KEY', ''),
            YCLOUD_API_URL=os.getenv('YCLOUD_API_URL', 'https://api.ycloud.com/v2/whatsapp/messages'),
            YCLOUD_SENDER=os.getenv('YCLOUD_SENDER', ''),
            
            GOOGLE_CLIENT_ID=os.getenv('GOOGLE_CLIENT_ID', ''),
            GOOGLE_CLIENT_SECRET=os.getenv('GOOGLE_CLIENT_SECRET', ''),
            
            LOG_FILE=os.getenv('LOG_FILE', 'logs/workflows.json'),
            LOG_LEVEL=os.getenv('LOG_LEVEL', 'INFO'),
            
            CLINICA_NOMBRE=os.getenv('CLINICA_NOMBRE', 'MiConsul Dental'),
            CLINICA_SLOGAN=os.getenv('CLINICA_SLOGAN', 'Sonrisas que duran toda la vida'),
            CLINICA_LOGO_URL=os.getenv('CLINICA_LOGO_URL', ''),
            CLINICA_TELEFONO=os.getenv('CLINICA_TELEFONO', ''),
            CLINICA_EMAIL=os.getenv('CLINICA_EMAIL', ''),
            CLINICA_WEB=os.getenv('CLINICA_WEB', ''),
            CLINICA_INSTAGRAM=os.getenv('CLINICA_INSTAGRAM', ''),
            
            ENVIRONMENT=os.getenv('ENVIRONMENT', 'development'),
            DEBUG=os.getenv('DEBUG', 'false').lower() == 'true',
        )
    
    def get_mysql_connection_string(self) -> str:
        return f"mysql+mysqlconnector://{self.MYSQL_USER}:{self.MYSQL_PASSWORD}@{self.MYSQL_HOST}:{self.MYSQL_PORT}/{self.MYSQL_DATABASE}"


_config: Optional[Config] = None


def get_config() -> Config:
    global _config
    if _config is None:
        _config = Config.get_instance()
    return _config


def reload_config() -> Config:
    global _config
    Config._instance = None
    _config = Config.get_instance()
    return _config
