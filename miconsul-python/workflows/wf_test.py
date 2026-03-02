"""
Workflow de prueba - Migra webhook_test_workflow.json
Sirve como plantilla para crear nuevos workflows.

Ejecución:
    python wf_test.py --message "Hola mundo"
    python wf_test.py --params '{"message": "test", "count": 5}'
"""

import sys
import json
import argparse
import time
from pathlib import Path
from typing import Dict, Any, Optional

sys.path.insert(0, str(Path(__file__).parent.parent))

from core import (
    get_config,
    get_db_connection,
    send_email,
    send_whatsapp,
    log_success,
    log_error,
    log_info,
    Database
)


def wf_test(params: Dict[str, Any]) -> Dict[str, Any]:
    """
    Workflow de prueba simple.
    
    Args:
        params: Diccionario con parámetros de entrada
            - message: Mensaje de prueba
            - test_db: Si True, prueba conexión a BD
            - test_email: Si True, prueba envío de email (requiere email_to)
            - test_whatsapp: Si True, prueba envío de WhatsApp (requiere phone)
    
    Returns:
        Dict con resultado de la ejecución
    """
    start_time = time.time()
    workflow_name = 'test'
    result = {
        'workflow': workflow_name,
        'success': True,
        'tests': []
    }
    
    try:
        config = get_config()
        message = params.get('message', 'Test desde Python')
        
        log_info(workflow_name, f"Iniciando test: {message}", params=params)
        
        # Test 1: Configuración
        test_config = {
            'name': 'config',
            'success': True,
            'message': f"Configuración cargada: {config.CLINICA_NOMBRE}"
        }
        result['tests'].append(test_config)
        log_info(workflow_name, f"✅ Config: {config.CLINICA_NOMBRE}")
        
        # Test 2: Base de datos (opcional)
        if params.get('test_db', False):
            try:
                db_test = Database.execute_query("SELECT 1 as test", fetch='one')
                test_db = {
                    'name': 'database',
                    'success': True,
                    'message': f"Conexión DB OK: {config.MYSQL_HOST}"
                }
                result['tests'].append(test_db)
                log_info(workflow_name, f"✅ DB: {config.MYSQL_HOST}")
            except Exception as e:
                test_db = {
                    'name': 'database',
                    'success': False,
                    'error': str(e)
                }
                result['tests'].append(test_db)
                log_error(workflow_name, f"❌ DB Error: {e}")
        
        # Test 3: Email (opcional)
        if params.get('test_email', False) and params.get('email_to'):
            try:
                email_result = send_email(
                    to_email=params['email_to'],
                    subject=f"🧪 Test desde Python - {config.CLINICA_NOMBRE}",
                    html_content=f"""
                        <h2>Test de Workflow Python</h2>
                        <p>Mensaje: {message}</p>
                        <p>Hora: {time.strftime('%Y-%m-%d %H:%M:%S')}</p>
                        <p>Clínica: {config.CLINICA_NOMBRE}</p>
                    """
                )
                test_email = {
                    'name': 'email',
                    'success': email_result.get('success', False),
                    'message': f"Email enviado a {params['email_to']}"
                }
                result['tests'].append(test_email)
                if email_result.get('success'):
                    log_info(workflow_name, f"✅ Email enviado a {params['email_to']}")
                else:
                    log_error(workflow_name, f"❌ Email falló: {email_result.get('error')}")
            except Exception as e:
                test_email = {
                    'name': 'email',
                    'success': False,
                    'error': str(e)
                }
                result['tests'].append(test_email)
                log_error(workflow_name, f"❌ Email Error: {e}")
        
        # Test 4: WhatsApp (opcional)
        if params.get('test_whatsapp', False) and params.get('phone'):
            try:
                wa_result = send_whatsapp(
                    to=params['phone'],
                    message=f"🧪 Test Python: {message} - {config.CLINICA_NOMBRE}"
                )
                test_wa = {
                    'name': 'whatsapp',
                    'success': wa_result.get('success', False),
                    'message': f"WhatsApp enviado a {params['phone']}"
                }
                result['tests'].append(test_wa)
                if wa_result.get('success'):
                    log_info(workflow_name, f"✅ WhatsApp enviado a {params['phone']}")
                else:
                    log_error(workflow_name, f"❌ WhatsApp falló: {wa_result.get('error')}")
            except Exception as e:
                test_wa = {
                    'name': 'whatsapp',
                    'success': False,
                    'error': str(e)
                }
                result['tests'].append(test_wa)
                log_error(workflow_name, f"❌ WhatsApp Error: {e}")
        
        # Calcular duración
        duration_ms = int((time.time() - start_time) * 1000)
        result['duration_ms'] = duration_ms
        
        # Verificar si todos los tests pasaron
        failed_tests = [t for t in result['tests'] if not t.get('success', True)]
        if failed_tests:
            result['success'] = False
            result['failed_count'] = len(failed_tests)
            log_error(workflow_name, f"Tests completados con {len(failed_tests)} errores", 
                     result=result, duration_ms=duration_ms)
        else:
            log_success(workflow_name, f"Todos los tests pasaron ({len(result['tests'])} tests)", 
                       result=result, duration_ms=duration_ms)
        
        return result
        
    except Exception as e:
        duration_ms = int((time.time() - start_time) * 1000)
        result['success'] = False
        result['error'] = str(e)
        log_error(workflow_name, f"Error general: {e}", duration_ms=duration_ms)
        return result


def main():
    parser = argparse.ArgumentParser(
        description='Workflow de prueba para MiConsul Python',
        formatter_class=argparse.RawDescriptionHelpFormatter,
        epilog="""
Ejemplos:
    python wf_test.py --message "Hola mundo"
    python wf_test.py --params '{"message": "test", "test_db": true}'
    python wf_test.py --message "Test completo" --test-db --test-email --email-to "test@email.com"
        """
    )
    
    parser.add_argument(
        '--message', '-m',
        type=str,
        default='Test desde Python',
        help='Mensaje de prueba'
    )
    
    parser.add_argument(
        '--params', '-p',
        type=str,
        help='Parámetros en formato JSON'
    )
    
    parser.add_argument(
        '--test-db',
        action='store_true',
        help='Probar conexión a base de datos'
    )
    
    parser.add_argument(
        '--test-email',
        action='store_true',
        help='Probar envío de email'
    )
    
    parser.add_argument(
        '--email-to',
        type=str,
        help='Email destino para prueba'
    )
    
    parser.add_argument(
        '--test-whatsapp',
        action='store_true',
        help='Probar envío de WhatsApp'
    )
    
    parser.add_argument(
        '--phone',
        type=str,
        help='Teléfono destino para WhatsApp (formato: +521234567890)'
    )
    
    args = parser.parse_args()
    
    # Construir parámetros
    if args.params:
        params = json.loads(args.params)
    else:
        params = {
            'message': args.message,
            'test_db': args.test_db,
            'test_email': args.test_email,
            'email_to': args.email_to,
            'test_whatsapp': args.test_whatsapp,
            'phone': args.phone
        }
    
    # Ejecutar workflow
    result = wf_test(params)
    
    # Imprimir resultado como JSON
    print(json.dumps(result, indent=2, ensure_ascii=False))
    
    # Exit code
    sys.exit(0 if result.get('success') else 1)


if __name__ == '__main__':
    main()
