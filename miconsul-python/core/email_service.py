"""
Servicio de envío de emails con soporte para templates Jinja2.
Compatible con SMTP (Gmail, etc.).
"""

import smtplib
from email.mime.text import MIMEText
from email.mime.multipart import MIMEMultipart
from email.mime.base import MIMEBase
from email import encoders
from typing import Optional, List, Dict, Any
from pathlib import Path
import logging
from jinja2 import Environment, FileSystemLoader, select_autoescape

from .config import get_config

logger = logging.getLogger(__name__)


class EmailService:
    def __init__(self):
        self.config = get_config()
        self._setup_templates()
    
    def _setup_templates(self):
        templates_dir = Path(__file__).parent.parent / 'templates'
        templates_dir.mkdir(exist_ok=True)
        
        self.env = Environment(
            loader=FileSystemLoader(str(templates_dir)),
            autoescape=select_autoescape(['html', 'xml'])
        )
    
    def render_template(self, template_name: str, context: Dict[str, Any]) -> str:
        try:
            template = self.env.get_template(template_name)
            return template.render(**context)
        except Exception as e:
            logger.error(f"Error renderizando template {template_name}: {e}")
            raise
    
    def send_email(
        self,
        to_email: str,
        subject: str,
        html_content: str = None,
        text_content: str = None,
        template_name: str = None,
        template_context: Dict = None,
        attachments: List[Dict] = None,
        cc: List[str] = None,
        bcc: List[str] = None,
        reply_to: str = None,
        from_email: str = None,
        from_name: str = None
    ) -> Dict[str, Any]:
        
        if template_name and template_context:
            html_content = self.render_template(template_name, template_context)
        
        if not html_content and not text_content:
            raise ValueError("Se requiere html_content, text_content o template_name")
        
        from_email = from_email or self.config.SMTP_FROM_EMAIL
        from_name = from_name or self.config.SMTP_FROM_NAME
        
        msg = MIMEMultipart('alternative')
        msg['From'] = f"{from_name} <{from_email}>" if from_name else from_email
        msg['To'] = to_email
        msg['Subject'] = subject
        
        if cc:
            msg['Cc'] = ', '.join(cc)
        if bcc:
            msg['Bcc'] = ', '.join(bcc)
        if reply_to:
            msg['Reply-To'] = reply_to
        
        if text_content:
            msg.attach(MIMEText(text_content, 'plain', 'utf-8'))
        
        if html_content:
            msg.attach(MIMEText(html_content, 'html', 'utf-8'))
        
        if attachments:
            for attachment in attachments:
                self._add_attachment(msg, attachment)
        
        try:
            with smtplib.SMTP(self.config.SMTP_HOST, self.config.SMTP_PORT) as server:
                server.starttls()
                server.login(self.config.SMTP_USER, self.config.SMTP_PASSWORD)
                
                recipients = [to_email]
                if cc:
                    recipients.extend(cc)
                if bcc:
                    recipients.extend(bcc)
                
                server.sendmail(from_email, recipients, msg.as_string())
            
            logger.info(f"Email enviado a {to_email}: {subject}")
            return {
                'success': True,
                'to': to_email,
                'subject': subject,
                'message': 'Email enviado correctamente'
            }
        
        except smtplib.SMTPException as e:
            logger.error(f"Error SMTP enviando email a {to_email}: {e}")
            return {
                'success': False,
                'to': to_email,
                'subject': subject,
                'error': str(e)
            }
        except Exception as e:
            logger.error(f"Error enviando email a {to_email}: {e}")
            return {
                'success': False,
                'to': to_email,
                'subject': subject,
                'error': str(e)
            }
    
    def _add_attachment(self, msg: MIMEMultipart, attachment: Dict):
        path = attachment.get('path')
        filename = attachment.get('filename')
        content = attachment.get('content')
        
        if path:
            with open(path, 'rb') as f:
                content = f.read()
            if not filename:
                filename = Path(path).name
        
        if content and filename:
            part = MIMEBase('application', 'octet-stream')
            part.set_payload(content)
            encoders.encode_base64(part)
            part.add_header('Content-Disposition', f'attachment; filename="{filename}"')
            msg.attach(part)
    
    def send_welcome_email(self, patient_data: Dict) -> Dict:
        context = {
            'nombre': patient_data.get('first_name', ''),
            'apellido': patient_data.get('last_name', ''),
            'email': patient_data.get('email', ''),
            'clinica_nombre': self.config.CLINICA_NOMBRE,
            'clinica_slogan': self.config.CLINICA_SLOGAN,
            'clinica_telefono': self.config.CLINICA_TELEFONO,
            'clinica_email': self.config.CLINICA_EMAIL,
            'clinica_web': self.config.CLINICA_WEB,
        }
        
        return self.send_email(
            to_email=patient_data['email'],
            subject=f"🦷 Bienvenido a {self.config.CLINICA_NOMBRE}, {patient_data.get('first_name', '')}",
            template_name='bienvenida_email.html',
            template_context=context
        )
    
    def send_ticket_email(self, sale_data: Dict, items: List[Dict], payments: List[Dict]) -> Dict:
        context = {
            **sale_data,
            'items': items,
            'payments': payments,
            'clinica_nombre': self.config.CLINICA_NOMBRE,
            'clinica_slogan': self.config.CLINICA_SLOGAN,
            'clinica_telefono': self.config.CLINICA_TELEFONO,
            'clinica_email': self.config.CLINICA_EMAIL,
            'clinica_web': self.config.CLINICA_WEB,
            'clinica_logo_url': self.config.CLINICA_LOGO_URL,
        }
        
        return self.send_email(
            to_email=sale_data['paciente_email'],
            subject=f"✅ Tu comprobante de pago - {self.config.CLINICA_NOMBRE} | Folio #{sale_data['sale_id']}",
            template_name='ticket_email.html',
            template_context=context,
            reply_to=self.config.CLINICA_EMAIL
        )


_email_service: Optional[EmailService] = None


def get_email_service() -> EmailService:
    global _email_service
    if _email_service is None:
        _email_service = EmailService()
    return _email_service


def send_email(
    to_email: str,
    subject: str,
    html_content: str = None,
    template_name: str = None,
    template_context: Dict = None,
    **kwargs
) -> Dict:
    service = get_email_service()
    return service.send_email(
        to_email=to_email,
        subject=subject,
        html_content=html_content,
        template_name=template_name,
        template_context=template_context,
        **kwargs
    )
