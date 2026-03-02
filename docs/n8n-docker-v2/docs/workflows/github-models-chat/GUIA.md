# GUIA: GitHub Models - Chat

## ¿Qué hace este flujo?
Permite enviar prompts a modelos de IA (GPT-4o, etc.) a través de GitHub Models. Útil para probar generación de texto, código, y otras tareas de IA.

## Requisitos Previos
- [ ] n8n instalado y corriendo
- [ ] Cuenta de GitHub con acceso a GitHub Models
- [ ] Token de GitHub con scope `models:read`

## ¿Qué debes cambiar?

### 1. Credencial GitHub
- Ve a **n8n → Credentials**
- Crea una nueva credential tipo **"Header Auth"**
- Nombre: `GitHub Models API`
- Headers:
  - **Authorization**: `Bearer {TU_GITHUB_TOKEN}`
  - **Content-Type**: `application/json`

### 2. Obtener GitHub Token
1. Ve a https://github.com/settings/tokens
2. Crea un nuevo token (Fine-grained)
3. Selecciona scopes: `models:read`
4. Copia el token

### 3. Modelo a Usar
En el nodo HTTP Request, puedes cambiar el modelo:
- `openai/gpt-4o` - Mejor calidad
- `openai/gpt-4o-mini` - Más rápido

### 4. Tu Prompt
En el nodo "User Input" o equivalente, cambia el prompt por el que desees probar.

## Ejemplo de Uso
```json
{
  "model": "openai/gpt-4o",
  "messages": [
    { "role": "user", "content": "Tu pregunta aquí" }
  ]
}
```

## ¿Problemas?

| Problema | Solución |
|----------|----------|
| 401 Unauthorized | Verificar token de GitHub |
| 403 Forbidden | Verificar scope models:read |
| Rate limit | Esperar o usar modelo más pequeño |

## Notas
- GitHub Models tiene límites gratuitos
- GPT-4o: 50 requests/día
- GPT-4o-mini: 150 requests/día
