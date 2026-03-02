# GUIA: GitHub Models - Multi Model

## ¿Qué hace este flujo?
Permite seleccionar entre múltiples modelos de IA dinámicamente. Útil para comparar respuestas de diferentes modelos o usar el más apropiado según el caso.

## Requisitos Previos
- [ ] n8n instalado y corriendo
- [ ] Cuenta de GitHub con acceso a GitHub Models
- [ ] Token de GitHub con scope `models:read`

## Modelos Disponibles

| Código | Modelo | Mejor Para |
|--------|--------|------------|
| `gpt4o` | GPT-4o | Código, razonamiento |
| `gpt4o-mini` | GPT-4o Mini | Rápido, económico |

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

### 3. Seleccionar Modelo
En el nodo de entrada, especifica el modelo:
- Envía `{"model": "gpt4o", "prompt": "tu pregunta"}` para GPT-4o
- Envía `{"model": "gpt4o-mini", "prompt": "tu pregunta"}` para GPT-4o Mini

### 4. Tu Prompt
En el campo `prompt` del JSON de entrada.

## Ejemplo de Uso
```bash
# Usar GPT-4o
curl -X POST "URL_DEL_WEBHOOK" \
  -H "Content-Type: application/json" \
  -d '{"model": "gpt4o", "prompt": "Explica quantum computing"}'

# Usar GPT-4o Mini
curl -X POST "URL_DEL_WEBHOOK" \
  -H "Content-Type: application/json" \
  -d '{"model": "gpt4o-mini", "prompt": "Hola"}'
```

## ¿Problemas?

| Problema | Solución |
|----------|----------|
| Modelo no reconocido | Usar códigos: gpt4o o gpt4o-mini |
| Error de token | Verificar credentials |
| Rate limit | Cambiar a modelo más pequeño |

## Ventajas de Este Workflow
- Un solo workflow para múltiples modelos
- Fácil comparar resultados
- Selección dinámica según necesidad
