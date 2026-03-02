"""
Workflow de Fidelización - Migra fidelizacion_email_whatsapp.json
Envía email y WhatsApp de bienvenida a pacientes nuevos.

Ejecución:
    python wf_fidelizacion.py --customer_id 123
    python wf_fidelizacion.py --params '{"customer_id": 123}'
"""

import sys
import json
import argparse
import time
from pathlib import Path
from typing import Dict, Any

sys.path.insert(0, str(Path(__file__).parent.parent))

from core import (
    get_config,
    Database,
    send_email,
    send_whatsapp,
    log_success,
    log_error,
    log_info
)


def wf_fidelizacion(customer_id: int) -> Dict[str, Any]:
    """
    Workflow de fidelización para pacientes nuevos.
    
    Lógica migrada de fidelizacion_email_whatsapp.json:
    1. Verificar si es primera venta del paciente
    2. Si es primera venta, obtener datos del paciente
    3. Enviar email de bienvenida
    4. Enviar WhatsApp de bienvenida
    
    Args:
        customer_id: ID del cliente/paciente (ospos_people.person_id)
    
    Returns:
        Dict con resultado de la ejecución
    """
    start_time = time.time()
    workflow_name = 'fidelizacion'
    result = {
        'workflow': workflow_name,
        'customer_id': customer_id,
        'success': False,
        'is_new_patient': False,
        'email_sent': False,
        'whatsapp_sent': False
    }
    
    try:
        config = get_config()
        log_info(workflow_name, f"Iniciando fidelización para customer_id={customer_id}")
        
        # Paso 1: Verificar si es primera venta
        venta_count = Database.check_first_sale(customer_id)
        log_info(workflow_name, f"Ventas del paciente: {venta_count}")
        
        if venta_count != 1:
            result['is_new_patient'] = False
            result['message'] = f"El paciente ya tiene {venta_count} ventas, no es nuevo"
            log_info(workflow_name, result['message'])
            return result
        
        result['is_new_patient'] = True
        
        # Paso 2: Obtener datos del paciente
        patient = Database.get_patient_data(customer_id)
        
        if not patient:
            result['error'] = f"No se encontró paciente con ID {customer_id}"
            log_error(workflow_name, result['error'])
            return result
        
        patient_name = f"{patient.get('first_name', '')} {patient.get('last_name', '')}".strip()
        patient_email = patient.get('email')
        patient_phone = patient.get('phone_number')
        
        log_info(workflow_name, f"Paciente: {patient_name} | Email: {patient_email} | Tel: {patient_phone}")
        result['patient'] = {
            'name': patient_name,
            'email': patient_email,
            'phone': patient_phone
        }
        
        # Paso 3: Enviar email de bienvenida
        if patient_email:
            try:
                email_result = send_email(
                    to_email=patient_email,
                    subject=f"🦷 Bienvenido a {config.CLINICA_NOMBRE}, {patient.get('first_name', '')}",
                    template_name='bienvenida_email.html',
                    template_context={
                        'nombre': patient.get('first_name', ''),
                        'apellido': patient.get('last_name', ''),
                        'clinica_nombre': config.CLINICA_NOMBRE,
                        'clinica_slogan': config.CLINICA_SLOGAN,
                        'clinica_telefono': config.CLINICA_TELEFONO,
                        'clinica_email': config.CLINICA_EMAIL,
                        'clinica_web': config.CLINICA_WEB,
                    }
                )
                result['email_sent'] = email_result.get('success', False)
                result['email_result'] = email_result
                
                if result['email_sent']:
                    log_info(workflow_name, f"✅ Email enviado a {patient_email}")
                else:
                    log_error(workflow_name, f"❌ Email falló: {email_result.get('error')}")
                    
            except Exception as e:
                result['email_error'] = str(e)
                log_error(workflow_name, f"❌ Error enviando email: {e}")
        else:
            result['email_sent'] = False
            result['email_error'] = "Paciente sin email registrado"
            log_info(workflow_name, "⚠️ Paciente sin email")
        
        # Paso 4: Enviar WhatsApp de bienvenida
        if patient_phone:
            try:
                wa_message = (
                    f"🦷 ¡Hola {patient.get('first_name', '')}! "
                    f"Gracias por confiar en {config.CLINICA_NOMBRE}. Como bienvenida:\n\n"
                    f"🎁 Limpieza GRATIS en tu próxima visita\n"
                    f"🛡️ Garantía de 5 años + 5 años de regalo\n\n"
                    f"¡Nos vemos pronto!"
                )
                wa_result = send_whatsapp(to=patient_phone, message=wa_message)
                result['whatsapp_sent'] = wa_result.get('success', False)
                result['whatsapp_result'] = wa_result
                
                if result['whatsapp_sent']:
                    log_info(workflow_name, f"✅ WhatsApp enviado a {patient_phone}")
                else:
                    log_error(workflow_name, f"❌ WhatsApp falló: {wa_result.get('error')}")
                    
            except Exception as e:
                result['whatsapp_error'] = str(e)
                log_error(workflow_name, f"❌ Error enviando WhatsApp: {e}")
        else:
            result['whatsapp_sent'] = False
            result['whatsapp_error'] = "Paciente sin teléfono registrado"
            log_info(workflow_name, "⚠️ Paciente sin teléfono")
        
        # Resultado final
        duration_ms = int((time.time() - start_time) * 1000)
        result['duration_ms'] = duration_ms
        result['success'] = result['email_sent'] or result['whatsapp_sent']
        
        if result['success']:
            log_success(workflow_name, 
                       f"Fidelización completada para {patient_name}", 
                       params={'customer_id': customer_id},
                       result=result,
                       duration_ms=duration_ms)
        else:
            log_error(workflow_name,
                     f"Fidelización sin notificaciones para {patient_name}",
                     duration_ms=duration_ms)
        
        return result
        
    except Exception as e:
        duration_ms = int((time.time() - start_time) * 1000)
        result['error'] = str(e)
        result['duration_ms'] = duration_ms
        log_error(workflow_name, f"Error general: {e}", duration_ms=duration_ms)
        return result


def main():
    parser = argparse.ArgumentParser(
        description='Workflow de fidelización para nuevos pacientes',
        formatter_class=argparse.RawDescriptionHelpFormatter,
        epilog="""
Ejemplos:
    python wf_fidelizacion.py --customer_id 123
    python wf_fidelizacion.py --params '{"customer_id": 123}'
        """
    )
    
    parser.add_argument(
        '--customer_id', '-c',
        type=int,
        required=True,
        help='ID del cliente/paciente'
    )
    
    parser.add_argument(
        '--params', '-p',
        type=str,
        help='Parámetros en formato JSON (alternativa a --customer_id)'
    )
    
    args = parser.parse_args()
    
    if args.params:
        params = json.loads(args.params)
        customer_id = params.get('customer_id')
    else:
        customer_id = args.customer_id
    
    if not customer_id:
        print(json.dumps({'success': False, 'error': 'customer_id es requerido'}))
        sys.exit(1)
    
    result = wf_fidelizacion(customer_id)
    print(json.dumps(result, indent=2, ensure_ascii=False))
    sys.exit(0 if result.get('success') else 1)


if __name__ == '__main__':
    main()
