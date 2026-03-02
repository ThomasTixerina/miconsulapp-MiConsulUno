# Modelos de IA - Configuración

## APIs Configuradas

| API | Key | Estado |
|-----|-----|--------|
| **Groq** | `gsk_TU_TOKEN` | ✅ |
| **GitHub Models** | `github_pat_...` | ✅ |
| **OpenRouter** | `sk-or-v1-...` | ✅ |
| **Gemini** | `AIzaSyADq7...` | ⚠️ cuota agotada |

---

## Modelos por Uso

### 🥇 Código Complejo (Principal)
**API: OpenRouter**
- Modelo: `openai/gpt-5.3-codex`
- Endpoint: `https://openrouter.ai/api/v1/chat/completions`
- Headers:
  - `Authorization: Bearer sk-or-v1_TU_TOKEN`
  - `Content-Type: application/json`
  - `HTTP-Referer: https://n8n.miconsulapp.com`

### 🥈 Cosas Sencillas (Ligero)
**API: Groq**
- Modelo: `qwen/qwen3-32b`
- Endpoint: `https://api.groq.com/openai/v1/chat/completions`
- Headers:
  - `Authorization: Bearer gsk_TU_TOKEN`

### 🥉 Backup (GitHub Models)
- Modelo: `openai/gpt-4o`
- Endpoint: `https://models.github.ai/inference/chat/completions`

---

## Ejemplo n8n - HTTP Request

```json
{
  "url": "https://openrouter.ai/api/v1/chat/completions",
  "method": "POST",
  "authentication": "genericCredentialType",
  "genericAuthType": "headerAuth",
  "sendBody": true,
  "body": {
    "model": "openai/gpt-5.3-codex",
    "messages": [
      { "role": "user", "content": "{{ $json.prompt }}" }
    ],
    "max_tokens": 2000
  },
  "headers": {
    "HTTP-Referer": "https://n8n.miconsulapp.com"
  }
}
```

---

## Prioridad para Coding

1. **GPT-5.3-codex** (OpenRouter) - Código complejo
2. **llama-3.3-70b-versatile** (Groq) - Código rápido
3. **qwen/qwen3-32b** (Groq) - Cosas sencillas
4. **openai/gpt-4o** (GitHub Models) - Backup
