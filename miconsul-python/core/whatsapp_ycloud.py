"""
Cliente para YCloud WhatsApp API.
Envía mensajes de WhatsApp usando templates aprobados por Meta.
"""

import requests
from typing import Optional, Dict, Any, List
import logging
import json

from .config import get_config

logger = logging.getLogger(__name__)


class YCloudClient:
    def __init__(self):
        self.config = get_config()
        self.api_url = self.config.YCLOUD_API_URL
        self.api_key = self.config.YCLOUD_API_KEY
        self.sender = self.config.YCLOUD_SENDER
    
    def _get_headers(self) -> Dict[str, str]:
        return {
            'Content-Type': 'application/json',
            'X-API-Key': self.api_key
        }
    
    def send_template_message(
        self,
        to: str,
        template_name: str,
        language_code: str = 'es_MX',
        header_params: List[str] = None,
        body_params: List[str] = None,
        button_params: List[Dict] = None
    ) -> Dict[str, Any]:
        
        components = []
        
        if header_params:
            header_component = {
                'type': 'header',
                'parameters': [{'type': 'text', 'text': param} for param in header_params]
            }
            components.append(header_component)
        
        if body_params:
            body_component = {
                'type': 'body',
                'parameters': [{'type': 'text', 'text': param} for param in body_params]
            }
            components.append(body_component)
        
        if button_params:
            for btn in button_params:
                button_component = {
                    'type': 'button',
                    'sub_type': btn.get('sub_type', 'url'),
                    'index': btn.get('index', 0),
                    'parameters': [{'type': 'text', 'text': btn.get('url', '')}]
                }
                components.append(button_component)
        
        payload = {
            'from': self.sender,
            'to': to,
            'type': 'template',
            'template': {
                'name': template_name,
                'language': {'code': language_code},
                'components': components
            }
        }
        
        return self._send_request(payload)
    
    def send_text_message(
        self,
        to: str,
        message: str,
        preview_url: bool = False
    ) -> Dict[str, Any]:
        
        payload = {
            'from': self.sender,
            'to': to,
            'type': 'text',
            'text': {
                'body': message,
                'preview_url': preview_url
            }
        }
        
        return self._send_request(payload)
    
    def _send_request(self, payload: Dict) -> Dict[str, Any]:
        try:
            response = requests.post(
                self.api_url,
                headers=self._get_headers(),
                json=payload,
                timeout=30
            )
            
            if response.status_code == 200 or response.status_code == 201:
                result = response.json()
                logger.info(f"WhatsApp enviado a {payload.get('to')}")
                return {
                    'success': True,
                    'message_id': result.get('messageId'),
                    'status': result.get('status', 'sent'),
                    'to': payload.get('to')
                }
            else:
                error_msg = response.text
                logger.error(f"Error YCloud ({response.status_code}): {error_msg}")
                return {
                    'success': False,
                    'error': error_msg,
                    'status_code': response.status_code,
                    'to': payload.get('to')
                }
        
        except requests.exceptions.Timeout:
            logger.error("Timeout conectando a YCloud")
            return {
                'success': False,
                'error': 'Timeout conectando a YCloud API',
                'to': payload.get('to')
            }
        except requests.exceptions.RequestException as e:
            logger.error(f"Error de conexión YCloud: {e}")
            return {
                'success': False,
                'error': str(e),
                'to': payload.get('to')
            }
    
    def send_welcome_message(self, phone: str, patient_name: str) -> Dict:
        return self.send_text_message(
            to=phone,
            message=f"🦷 ¡Hola {patient_name}! Gracias por confiar en MiConsul Dental. "
                   f"Como bienvenida:\n\n"
                   f"🎁 Limpieza GRATIS en tu próxima visita\n"
                   f"🛡️ Garantía de 5 años + 5 años de regalo\n\n"
                   f"¡Nos vemos pronto!"
        )
    
    def send_ticket_notification(
        self,
        phone: str,
        sale_id: int,
        patient_name: str,
        total: float,
        fecha: str,
        template_name: str = 'ticket_pago_miconsul'
    ) -> Dict:
        
        return self.send_template_message(
            to=phone,
            template_name=template_name,
            header_params=[str(sale_id)],
            body_params=[
                patient_name,
                f"${total:,.2f}",
                fecha
            ]
        )
    
    def send_appointment_reminder(
        self,
        phone: str,
        patient_name: str,
        doctor_name: str,
        date: str,
        time: str,
        template_name: str = 'recordatorio_cita'
    ) -> Dict:
        
        return self.send_template_message(
            to=phone,
            template_name=template_name,
            body_params=[
                patient_name,
                doctor_name,
                date,
                time
            ]
        )


_ycloud_client: Optional[YCloudClient] = None


def get_ycloud_client() -> YCloudClient:
    global _ycloud_client
    if _ycloud_client is None:
        _ycloud_client = YCloudClient()
    return _ycloud_client


def send_whatsapp(
    to: str,
    message: str = None,
    template_name: str = None,
    template_params: Dict = None,
    **kwargs
) -> Dict:
    client = get_ycloud_client()
    
    if template_name:
        return client.send_template_message(
            to=to,
            template_name=template_name,
            **(template_params or {}),
            **kwargs
        )
    elif message:
        return client.send_text_message(to=to, message=message, **kwargs)
    else:
        raise ValueError("Se requiere 'message' o 'template_name'")
