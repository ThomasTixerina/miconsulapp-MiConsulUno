# GitHub Models - Configuración en n8n

## Modelos Disponibles (Según tu Tier de Copilot)

### Verifica tus Modelos Disponibles
Ve a: https://github.com/marketplace/models → Select a Model

### Modelos Confirmados como Funcionando:
| Modelo | Proveedor | Mejor Para |
|--------|-----------|------------|
| `openai/gpt-4o` | OpenAI | Código, razonamiento, multitarea |
| `openai/gpt-4o-mini` | OpenAI | Rápido, económico |

### Según tu Tier (Copilot Free/Pro/Business):

**Copilot Free:**
- Low: GPT-4o-mini, Llama variants
- High: GPT-4o (limitado)

**Copilot Pro:**
- Más modelos disponibles
- Mayor límite de requests

**Para ver todos los disponibles:** Ve al playground en github.com/marketplace/models y selecciona el modelo para ver su nombre exacto en el código.

## Límites Gratuitos
- **50-150 requests/día** según tu tier de Copilot
- **128K tokens** de contexto

---

## APIs de IA Configuradas

### Groq (Lento pero potente)
- **API Key**: `gsk_TU_TOKEN`
- **Endpoint**: `https://api.groq.com/openai/v1/chat/completions`
- **Mejores modelos para código**:
  - `llama-3.3-70b-versatile` ⭐ (recomendado para código)
  - `llama-3.1-8b-instant` (rápido)
  - `qwen/qwen3-32b` (balanceado)
  - `moonshotai/kimi-k2-instruct` (multimodal)

### Opción 1: Credential "Header Auth"

1. Ve a **n8n → Credentials → New → Header Auth**
2. Nombre: `GitHub Models API`
3. Headers:
   - `Authorization`: `Bearer github_pat_TU_TOKEN`
   - `Content-Type`: `application/json`
4. **Save**

### Opción 2: Usar en HTTP Request Node

```json
{
  "method": "POST",
  "url": "https://models.github.ai/inference/chat/completions",
  "authentication": "genericCredentialType",
  "genericAuthType": "headerAuth",
  "credential": "GitHub Models API",
  "body": {
    "model": "openai/gpt-4o",
    "messages": [
      { "role": "user", "content": "{{ $json.prompt }}" }
    ],
    "temperature": 0.7
  }
}
```

---

## Ejemplo: Elegir Modelo Dinámicamente

Para cambiar el modelo según necesidad:

| Caso | Modelo Recomendado |
|------|-------------------|
| Código complejo | `openai/gpt-4o` |
| Código rápido/ligero | `meta-llama/Llama-3.1-8B-Instruct` |
| Razonamiento profundo | `mistralai/Mistral-large-2407` |
| Multilingual | `meta-llama/Llama-3.1-405B-Instruct` |
| Presupuesto | `openai/gpt-4o-mini` |

---

## API Endpoint
```
POST https://models.github.ai/inference/chat/completions
```

**Headers requeridos:**
- `Authorization: Bearer {TU_GITHUB_TOKEN}`
- `Content-Type: application/json`

**Body:**
```json
{
  "model": "openai/gpt-4o",
  "messages": [
    { "role": "user", "content": "Tu prompt aquí" }
  ],
  "temperature": 0.7,
  "max_tokens": 2000
}
```
