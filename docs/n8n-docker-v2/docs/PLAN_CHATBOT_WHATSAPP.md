# Plan: Chatbot WhatsApp para MiConsulUno

## Objetivo
Crear un asistente virtual que responda automáticamente preguntas de pacientes via WhatsApp, sin pagar mensualidades adicionales.

## Arquitectura

```
Paciente → WhatsApp → YCloud API → n8n → [Clasificación + IA] → Respuesta
                                              ↓
                                    MySQL (guardar historial)
```

## Costos

| Componente | Costo |
|------------|-------|
| YCloud WhatsApp | Ya lo tienes |
| n8n (Docker) | Ya lo tienes |
| **Gemini API (Google)** | 🆓 Gratis (15 RPM, 1000/día) |

---

## Fases de Implementación

### Fase 1: Recepción de Mensajes (2 hrs)
- [ ] Crear webhook en n8n para recibir mensajes de YCloud
- [ ] Configurar YCloud para enviar webhooks a tu túnel
- [ ] Probar que n8n reciba mensajes entrantes

### Fase 2: Clasificación de Mensajes (2 hrs)
- [ ] Crear nodo que clasifique el mensaje:
  - **Cita** → ¿Quiere agendar/cancelar?
  - **Pago** → ¿Tiene duda de pago?
  - **Médico** → ¿Consulta sobre tratamiento?
  - **Ubicación** → ¿Dónde están?
  - **Saludo** → Hola/Buenas
  - **Otro** → Derivar a humano

### Fase 3: Respuestas Automáticas (4 hrs)
- [ ] Configurar respuestas predefinidas para cada categoría
- [ ] Integrar Gemini (Google AI) para respuestas más naturales
- [ ] Crear menú interactivo (opciones numeradas)

### Fase 4: Integración con Base de Datos (2 hrs)
- [ ] Guardar cada conversación en MySQL
- [ ] Identificar paciente por número de teléfono
- [ ] Historial de interacciones

### Fase 5: Derivar a Humano (1 hr)
- [ ] Si el bot no puede responder → notificar a secretaria
- [ ] Botón para "hablar con alguien"

---

## Flujo de Conversación Propuesto

```
[PACIENTE] Hola
[BOT] 👋 ¡Bienvenido a MiConsulUno!
      Soy tu asistente virtual.
      
      ¿En qué puedo ayudarte?
      1️⃣ Agendar cita
      2️⃣ Mis citas
      3️⃣ Costos y tratamientos
      4️⃣ Ubicación
      5️⃣ Hablar con alguien

[PACIENTE] 1
[BOT] Perfecto 📅
      
      ¿Qué tipo de cita necesitas?
      1️⃣ Consulta dental
      2️⃣ Urgencia
      3️⃣ Revisión/Seguimiento
      4️⃣ Limpieza

[PACIENTE] Consulta dental
[BOT] Tenemos disponibilidad:
      
      📅 Lunes 24 Feb: 10:00, 11:30, 16:00
      📅 Martes 25 Feb: 09:00, 14:00, 17:30
      
      ¿Cuál prefieres? (responde con fecha y hora)
```

---

## FAQ (Respuestas Predefinidas)

### 📅 Citas
- **¿Cómo agendo?** "Puede agendar replying a este chat o llamarnos al..."
- **¿Puedo cancelar?** "Sí, por favor avise 24hrs antes"

### 💰 Costos
- **¿Cuánto cuesta una consulta?** "La primera consulta tiene costo de $350"
- **¿Aceptan seguros?** "Aceptamos seguros dentales. Cuéntanos cuál tienes"

### 📍 Ubicación
- **¿Dónde están?** "Estamos en [DIRECCIÓN]. Tenemos estacionamiento gratuito"
- **¿A qué horas operan?** "Lunes a viernes 9am-7pm, sábados 9am-2pm"

### 🏥 Servicios
- **¿Qué tratamientos hacen?** "Odontología general, endodoncia, ortodoncia, implantes, estética dental"

---

## Requisitos Técnicos

### Variables de Entorno Necesarias
```
GEMINI_API_KEY=TU_API_KEY_AQUI
YCLOUD_API_KEY=TU_API_KEY_AQUI
YCLOUD_WHATSAPP_SENDER=+528113090909
```

### Workflows n8n a Crear
1. `ycloud-webhook-receptor` - Recibe mensajes
2. `chatbot-clasificador` - Clasifica intención
3. `chatbot-respuestas` - Genera respuestas
4. `chatbot-guardar-historial` - Guarda en MySQL

---

## Alternativa: Sin Gemini (100% Gratis)

Si no quieres usar Gemini, podemos hacer un chatbot **basado en reglas**:
- Menú interactivo con opciones numeradas
- Respuestas predefinidas
- Sin IA generativa

**Pero tendrá limitaciones:**
- No puede responder preguntas no programadas
- Menos natural

---

## Próximos Pasos

1. ✅ Instalación de YCloud API Key → Completado
2. ⏳ Crear webhook receptor en n8n
3. ⏳ Probar recepción de mensajes
4. ⏳ Decidir: ¿OpenAI o chatbot sin IA?
5. ⏳ Implementar clasificación y respuestas

---

## Próximos Pasos

1. ✅ Instalación de YCloud API Key → Completado
2. ⏳ Crear webhook receptor en n8n
3. ⏳ Probar recepción de mensajes
4. ⏳ Implementar chatbot híbrido (Menú + IA)
5. ⏳ Probar flujo completo

---

## ✅ Estrategia Elegida: HÍBRIDA (Ambos)

Implementaremos **AMBOS** sistemas juntos:

```
Paciente → Menú interactivo (default)
           ↓
    [Pregunta libre / "Otro"] → Gemini AI
           ↓
    [Opción del menú] → Respuesta predefinida
           ↓
    Si IA falla → Derivar a humano
```

### Flujo Híbrido:

1. **Paciente dice "Hola"** → Bot muestra menú
2. **Paciente elige opción 1-5** → Respuesta predefinida
3. **Paciente escribe pregunta libre** → Gemini responde
4. **Gemini no sabe** → Derivar a secretaria

### Cuándo usa cada uno:

| Caso | Responde |
|------|----------|
| Elige número del menú | Menú (gratis) |
| Pregunta: "¿Cuánto cuesta?" | Menú (gratis) |
| Pregunta: "¿Me duele esto, qué puede ser?" | Gemini |
| Pregunta compleja no programada | Gemini |

### Beneficios:
- ✅ 80% de preguntas respondidas con menú (gratis)
- ✅ 20% preguntas complejas con IA (gratis - Gemini)
- ✅ Si falla IA, fallback a humano
- ✅ Mejor de ambos mundos
