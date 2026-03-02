# MiConsul Python - Sistema de Workflows

Migración gradual de workflows de n8n a scripts Python nativos para el sistema MiConsul.

## Estructura del Proyecto

```
miconsul-python/
├── core/                   # Infraestructura base
│   ├── __init__.py         # Exports del módulo
│   ├── config.py           # Configuración y variables de entorno
│   ├── database.py         # Conexión MySQL reutilizable
│   ├── email_service.py    # Envío de emails con templates
│   ├── whatsapp_ycloud.py  # Cliente de WhatsApp via YCloud
│   └── logger.py           # Sistema de logs en JSON
│
├── workflows/              # Scripts CLI (uno por workflow n8n)
│   ├── wf_test.py          # Workflow de prueba
│   ├── wf_fidelizacion.py  # Bienvenida a pacientes nuevos
│   └── ...                 # Más workflows a migrar
│
├── templates/              # Templates HTML para emails
│   ├── bienvenida_email.html
│   └── ticket_email.html
│
├── logs/                   # Logs de ejecución
│   └── workflows.json
│
├── bridge/                 # Integración con PHP
│   └── call_workflow.php
│
├── .env.example            # Template de variables de entorno
├── requirements.txt        # Dependencias Python
└── README.md               # Este archivo
```

## Instalación

### 1. Crear entorno virtual (recomendado)

```bash
cd miconsul-python
python -m venv venv

# Windows
venv\Scripts\activate

# Linux/Mac
source venv/bin/activate
```

### 2. Instalar dependencias

```bash
pip install -r requirements.txt
```

### 3. Configurar variables de entorno

```bash
cp .env.example .env
# Editar .env con tus credenciales
```

## Uso

### Desde línea de comandos (CLI)

```bash
# Test básico
python workflows/wf_test.py --message "Hola mundo"

# Test con conexión a BD
python workflows/wf_test.py --test-db

# Fidelización de paciente
python workflows/wf_fidelizacion.py --customer_id 123

# Usando JSON para parámetros
python workflows/wf_fidelizacion.py --params '{"customer_id": 123}'
```

### Desde PHP

```php
<?php
require_once 'miconsul-python/bridge/call_workflow.php';

// Ejecutar workflow
$result = call_workflow('fidelizacion', ['customer_id' => 123]);

if ($result['success']) {
    echo "Fidelización completada";
} else {
    echo "Error: " . $result['error'];
}

// Usando helper específico
$result = wf_fidelizacion(123);

// Obtener logs
$logs = get_workflow_logs(10);

// Obtener estadísticas
$stats = get_workflow_stats(24);
?>
```

## Workflows Disponibles

| Workflow | JSON Original | Script Python | Estado |
|----------|---------------|---------------|--------|
| Test | `webhook_test_workflow.json` | `wf_test.py` | ✅ Migrado |
| Fidelización | `fidelizacion_email_whatsapp.json` | `wf_fidelizacion.py` | ✅ Migrado |
| Ticket de Caja | `ticket_caja_notificacion.json` | `wf_ticket_caja.py` | 📅 Pendiente |
| Reporte Diario | `reporte_diario_doctores.json` | `wf_reporte_diario.py` | 📅 Pendiente |
| Importar Pacientes | `importar_pacientes_miconsul.json` | `wf_importar_pacientes.py` | 📅 Pendiente |
| Importar Servicios | `import_servicios_miconsul.json` | `wf_importar_servicios.py` | 📅 Pendiente |
| Hub de Eventos | `mi_consul_hub_eventos.json` | `wf_hub_eventos.py` | 📅 Pendiente |

## Mapeo de Nodos n8n → Python

| Nodo n8n | Equivalente Python |
|----------|-------------------|
| `webhook` | Argumentos CLI o FastAPI endpoint |
| `if` | `if/else` nativo |
| `mySql` | `Database.execute_query()` |
| `emailSend` | `send_email()` con templates Jinja2 |
| `httpRequest` | `requests.post()` o `send_whatsapp()` |
| `code` (JS) | Funciones Python nativo |
| `set` | Variables o `dataclasses` |
| `switch` | `match/case` (Python 3.10+) |

## Panel de Logs en MiConsul

Para ver los logs desde PHP:

```php
<?php
require_once 'miconsul-python/bridge/call_workflow.php';

$logs = get_workflow_logs(50);
$stats = get_workflow_stats(24);
?>

<div class="workflow-logs">
    <h3>Estadísticas (24h)</h3>
    <p>Total: <?= $stats['total'] ?> | Éxito: <?= $stats['success'] ?> | 
       Error: <?= $stats['error'] ?> | Tasa: <?= $stats['success_rate'] ?>%</p>
    
    <table>
        <tr>
            <th>Timestamp</th>
            <th>Workflow</th>
            <th>Estado</th>
            <th>Mensaje</th>
        </tr>
        <?php foreach ($logs as $log): ?>
        <tr>
            <td><?= $log['timestamp'] ?></td>
            <td><?= $log['workflow'] ?></td>
            <td class="status-<?= $log['status'] ?>"><?= $log['status'] ?></td>
            <td><?= $log['message'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
```

## Agregar Nuevo Workflow

1. Crear archivo en `workflows/wf_nombre.py`
2. Importar módulos de `core/`
3. Implementar función principal
4. Agregar argument parsing
5. Registrar en `bridge/call_workflow.php`

Template básico:

```python
"""
Workflow: Nombre del workflow
Migra: nombre_archivo.json
"""

import sys
import json
import argparse
from pathlib import Path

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


def wf_nombre(params: dict) -> dict:
    """Descripción del workflow"""
    workflow_name = 'nombre'
    result = {'workflow': workflow_name, 'success': False}
    
    try:
        # Lógica aquí
        log_info(workflow_name, "Iniciando...")
        
        # ...
        
        result['success'] = True
        log_success(workflow_name, "Completado", result=result)
        return result
        
    except Exception as e:
        result['error'] = str(e)
        log_error(workflow_name, f"Error: {e}")
        return result


def main():
    parser = argparse.ArgumentParser(description='Workflow nombre')
    parser.add_argument('--params', '-p', type=str, help='Parámetros JSON')
    args = parser.parse_args()
    
    params = json.loads(args.params) if args.params else {}
    result = wf_nombre(params)
    
    print(json.dumps(result, indent=2, ensure_ascii=False))
    sys.exit(0 if result.get('success') else 1)


if __name__ == '__main__':
    main()
```

## Testing

```bash
# Test de configuración
python workflows/wf_test.py --message "Test de configuración"

# Test con BD
python workflows/wf_test.py --test-db

# Test completo (requiere credenciales configuradas)
python workflows/wf_test.py --test-db --test-email --email-to "test@email.com"
```

## Notas

- Los scripts son **CLI puros**, no requieren servidor
- Python se ejecuta bajo demanda desde PHP
- Los logs se guardan en JSON para fácil lectura
- Los templates HTML son editables sin tocar Python
