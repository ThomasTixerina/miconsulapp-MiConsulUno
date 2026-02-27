# 🤖 Workflow: Chatbot IA con WhatsApp

> **MiConsul - Automatizaciones**
> 
> Este workflow crea un asistente virtual con IA que responde a pacientes 24/7 por WhatsApp.
> 
> ⏱️ **Tiempo de configuración:** 30 minutos

---

## 📋 ¿Qué hace este workflow?

```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│   YCloud    │ ──▶ │   IA       │ ──▶ │   YCloud    │
│  (Recibir)  │     │ (Groq/OpenAI│     │ (Responder) │
└─────────────┘     └─────────────┘     └─────────────┘

Ejemplo de conversación:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Paciente: Hola, quiero agendar una cita
Bot:      ¡Hola! 👋 Con gusto te ayudo.
           ¿Qué tipo de servicio necesitas?
           
Paciente: Limpieza dental
Bot:      Perfecto. Nuestras limpieza es $599.
           ¿Te gustaría agendar para mañana a las 10am?
           
Paciente: Si, por favor
Bot:      ¡Listo! Tu cita está confirmada para 
           mañana a las 10am. Te enviaremos 
           un recordatorio. 😊
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
```

---

## 📦 Requisitos Previos

| Requisito | Descripción |
|-----------|-------------|
| ✅ n8n instalado | localhost:5678 |
| ✅ YCloud configurado | WhatsApp Business API |
| ✅ API de IA | Groq, OpenAI, o OpenRouter |
| ✅ MySQL | Para buscar pacientes |

---

## 🔧 Configuración en n8n

### Paso 1: Trigger YCloud (Webhook)

1. Añade **"YCloud"** como trigger
2. Configura:
   - **Webhook Type**: incoming_message

### Paso 2: MySQL - Buscar Paciente

```sql
SELECT 
    id,
    nombre,
    apellido,
    telefono,
    email
FROM pacientes
WHERE telefono = '{{ $json.from }}'
LIMIT 1
```

### Paso 3: Function - Preparar Prompt

1. Añade **"Function"**
2. Código:

```javascript
const paciente = $json.paciente[0];
const mensaje = $json.mensaje;

const systemPrompt = `
Eres el asistente virtual de una clínica dental llamada "Sonrisas Perfectas".
Tu trabajo es ayudar a los pacientes con:

1. Agendar citas
2. Responder preguntas sobre servicios
3. Información de precios
4. Ubicación y horario

Información de la clínica:
- Dirección: [Tu dirección]
- Teléfono: [Tu teléfono]
- Horario: Lunes a viernes 9am-7pm, Sábado 9am-2pm
- Servicios: Limpieza ($599), Resina ($800), Blanqueamiento ($1,499), Ortodoncia, Implantes

Sé amable, profesional y breve.
Si el paciente quiere agendar, pide: nombre, servicio preferido, fecha y hora.
Después confirma la cita.

${paciente ? `El paciente es: ${paciente.nombre} ${paciente.apellido}` : 'Es un nuevo paciente.'}
`;

return {
  messages: [
    { role: 'system', content: systemPrompt },
    { role: 'user', content: mensaje }
  ],
  paciente: paciente
};
```

### Paso 4: IA - Groq (Recomendado)

1. Añade **"Groq"**
2. Configura credencial
3. Configura:

| Campo | Valor |
|-------|-------|
| **Model** | llama-3.3-70b-versatile |
| **Messages** | `{{ $json.messages }}` |
| **Temperature** | 0.7 |

### Alternativa: OpenAI

1. Añade **"OpenAI"**
2. Configura credencial
3. Usa modelo **gpt-4o**

### Paso 5: YCloud - Responder

1. Añade **"YCloud"**
2. Configura:

| Campo | Valor |
|-------|-------|
| **Action** | send_message |
| **To** | `{{ $json.from }}` |
| **Message** | `{{ $json.respuesta.choices[0].message.content }}` |

---

## 📝 Plantilla de Conversación

### Flujo de Agendar Cita

```
1. Paciente saluda
   → Bot: "¡Hola! 👋 Soy el asistente de [Clínica]. ¿En qué puedo ayudarte?"

2. Paciente pide cita
   → Bot: "Con gusto. ¿Qué servicio necesitas? (Limpieza, Resina, Blanqueamiento, etc.)"

3. Paciente indica servicio
   → Bot: "Perfecto. ¿Qué fecha y hora te gustaría?"

4. Paciente indica fecha
   → Bot: "[Confirmación]. ¿A nombre de quién queda la cita?"

5. Paciente da nombre
   → Bot: "¡Listo! Tu cita está confirmada para [fecha] a las [hora]. 
           Te enviaremos un recordatorio. 🦷"
```

### Manejo de Errores

```
Si no entiende:
"Disculpa, no entendí. ¿Podrías explicarlo de otra forma?
O si prefieres, llámanos al [teléfono] y te atiende una persona."
```

---

## ▶️ Activar Workflow

1. Activa el trigger de YCloud
2. El bot estará activo 24/7

---

## 💰 Costos Estimados

| Proveedor IA | Costo por 1000 msgs |
|--------------|---------------------|
| **Groq** (推荐) | $0.01 |
| **OpenAI** | $0.05 |
| **OpenRouter** | $0.03 |

---

## ✅ Checklist

- [ ] YCloud configurado como trigger
- [ ] MySQL busca paciente por teléfono
- [ ] Prompt configurado correctamente
- [ ] IA responde correctamente
- [ ] WhatsApp envía respuesta
- [ ] Workflow activo 24/7

---

## 🎨 Personalizar el Bot

### Cambiar personalidad

```javascript
const systemPrompt = `
Eres "Dr. Sonrie", el asistente amigable de la clínica...
// Personaliza el tono: formal, casual, divertido, etc.
`;
```

### Añadir más servicios

```javascript
const servicios = `
Nuestros servicios:
- Limpieza dental: $599
- Resina: $800  
- Blanqueamiento: $1,499
- Ortodoncia: desde $3,000
- Implantes: desde $8,000
- Urgencias: disponibles
`;
```

---

## ⚠️ Consideraciones de Seguridad

1. **No almacenar datos sensibles** en conversaciones
2. **Verificar identidad** antes de dar información confidencial
3. **Limitar acciones** que el bot puede hacer (solo consultas)

---

## 📊 Métricas del Chatbot

| Métrica | Descripción |
|---------|-------------|
| Mensajes totales | Conversaciones del mes |
| Citas agendadas | Por el bot |
| Tasa de resolución | % resueltas sin humano |
| Satisfacción | Encuesta al final |

---

## ⏭️ Fin de los Workflows

¡Felicidades! Has completado los 6 workflows esenciales.

Ahora puedes:

1. **Personalizar** cada workflow según tus necesidades
2. **Combinar** workflows para crear automatizaciones más complejas
3. **Crear nuevos** workflows basados en estos ejemplos

---

## 📚 Recursos Adicionales

- Documentación n8n: docs.n8n.io
- API YCloud: ycloud.io/docs
- Modelos Groq: groq.com

---

*Documento creado para MiConsul - Automatizaciones*
*Versión 1.0 - 2026*
