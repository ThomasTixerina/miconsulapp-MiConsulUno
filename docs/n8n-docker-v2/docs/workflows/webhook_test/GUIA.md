# GUIA: Webhook Test

## ¿Qué hace este flujo?
Es un workflow de **prueba** que recibe solicitudes HTTP/webhook y devuelve una respuesta. Útil para verificar que tu sistema puede comunicarse con n8n.

## Requisitos Previos
- [ ] n8n instalado y corriendo

## ¿Qué debes cambiar?

### 1. Obtener la URL del Webhook
- Ve a n8n y abre el workflow
- Haz clic en el nodo "Webhook"
- Copia la URL que aparece (algo como `https://tu-dominio.com/webhook/xxx`)

### 2. Probar el Webhook
Desde terminal:
```bash
curl -X POST "TU_WEBHOOK_URL" \
  -H "Content-Type: application/json" \
  -d '{"test": "data", "message": "Hello"}'
```

### 3. Configurar tu Aplicación
Configura tu aplicación para enviar requests al webhook:
- **URL**: La URL del paso 1
- **Método**: POST
- **Content-Type**: application/json

## Respuesta Esperada
El workflow devolverá un JSON con:
```json
{
  "success": true,
  "received": { ... },
  "timestamp": "..."
}
```

## ¿Problemas?

| Problema | Solución |
|----------|----------|
| 404 Not Found | Verificar que el webhook esté activo |
| 403 Forbidden | Verificar headers de autenticación |
| Timeout | El servidor no responde a tiempo |

## Notas
- Este es un workflow de PRUEBA
- Úsalo para verificar conectividad
- No es para producción
