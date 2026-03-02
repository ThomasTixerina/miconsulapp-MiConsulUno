# Workflows de Agentes - Guía de Uso

Esta guía explica cómo usar los workflows n8n para interactuar con los agentes del orquestrador (Support, Deployment, Customization, Migration).

## 📋 Lista de Workflows

- **support-agent-workflow.json** - Interactúa con el agente de soporte
- **deployment-agent-workflow.json** - Interactúa con el agente de despliegue
- **customization-agent-workflow.json** - Interactúa con el agente de personalización
- **migration-agent-workflow.json** - Interactúa con el agente de migración

## 🚀 Cómo Importar un Workflow

1. Abre tu instancia n8n
2. Ve a **Workflows** > **Import from File**
3. Selecciona el archivo JSON correspondiente
4. Haz clic en **Import**

## 🔧 Configuración

### Webhook URL

Cada workflow expone un webhook en:
```
POST /webhook/{agent-type}
```

Por ejemplo, para el agente de soporte:
```
POST https://tu-n8n-instance.com/webhook/support
```

### Parámetros Requeridos

Todos los workflows requieren al menos:

```json
{
  "tenantId": "id-del-tenant"
}
```

Parámetros adicionales pueden incluirse en `data` para pasar información específica al agente.

### Ejemplo de Request

```bash
curl -X POST https://tu-n8n-instance.com/webhook/support \
  -H "Content-Type: application/json" \
  -d '{
    "tenantId": "cdental",
    "data": {
      "issue": "Workflow failing",
      "description": "El workflow de fidelización no se ejecuta"
    }
  }'
```

## ✅ Respuestas

### Éxito
```json
{
  "status": "success",
  "message": "Support agent triggered"
}
```

### Error de Validación
```json
{
  "status": "error",
  "message": "Validation failed: tenantId is required"
}
```

### Error del Orquestrador
```json
{
  "status": "error",
  "message": "Failed to trigger support agent"
}
```

## 🔄 Flujo de Trabajo

1. **Recepción**: El webhook recibe la solicitud externa
2. **Validación**: Verifica que `tenantId` esté presente
3. **API Call**: Envía POST al orquestrador en `/api/agents/{agent-type}`
4. **Respuesta**: Devuelve el resultado al caller

## 🛠️ Personalización

Puedes modificar los workflows para:
- Añadir más validaciones
- Cambiar la URL del orquestrador
- Añadir autenticación
- Integrar con otros sistemas

## 📊 Monitoreo

Los workflows incluyen error handling básico. Revisa los logs de n8n para debugging.

## 🔗 Integración con el Orquestrador

Asegúrate de que:
- El orquestrador esté corriendo en `http://localhost:3000`
- Los agentes estén activos
- Redis esté conectado para el event bus

Para más información sobre el orquestrador, consulta `agents/orchestrator/README.md`.