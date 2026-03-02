# 📋 Índice de Workflows - MiConsul

> **Automatizaciones disponibles para tu consultorio dental**

---

## 🎯 6 Workflows Esenciales

| # | Workflow | Descripción | Frecuencia |
|---|----------|-------------|------------|
| 1 | 📅 **Recordatorio de Citas** | Envía recordatorio 24h antes por WhatsApp | Diario 8am |
| 2 | 🎉 **Bienvenida Pacientes** | Email + WhatsApp de bienvenida | Por webhook |
| 3 | 📊 **Reporte Diario** | Stats de doctores por email | Diario 6pm |
| 4 | 📆 **Google Calendar** | Sincroniza citas con Google Calendar | Por webhook |
| 5 | 🔄 **Fidelización** | Seguimiento post-tratamiento | Semanal |
| 6 | 🤖 **Chatbot IA** | Asistente virtual WhatsApp 24/7 | 24/7 |

---

## 🚀 Inicio Rápido

### Configurar primer workflow (Recordatorio de Citas)

1. Ve a **n8n** (localhost:5678)
2. Clic en **New** → **Blank workflow**
3. Añade los nodos según la guía: `01_citas/GUIA.md`
4. Activa el workflow

---

## 📁 Estructura

```
workflows/
├── 01_citas/
│   └── GUIA.md          ← Recordatorio de citas
├── 02_bienvenida/
│   └── GUIA.md          ← Bienvenida pacientes
├── 03_reportes/
│   └── GUIA.md          ← Reporte diario
├── 04_calendario/
│   └── GUIA.md          ← Google Calendar
├── 05_fidelizacion/
│   └── GUIA.md          ← Fidelización
└── 06_chatbot/
    └── GUIA.md          ← Chatbot IA
```

---

## ⚡ Requisitos Comunes

| Servicio | Descripción |
|----------|-------------|
| **n8n** | localhost:5678 |
| **MySQL** | Base de datos de MiConsul |
| **YCloud** | WhatsApp Business |
| **Gmail/SMTP** | Para enviar emails |
| **Google Calendar** | Para sincronización |

---

## 🔧 Configuración de Credenciales

### MySQL

| Campo | Valor |
|-------|-------|
| Host | `miconsul-db` |
| Database | `miconsul_uno` |
| User | `miconsul_uno` |
| Password | (del archivo .env) |

### YCloud

| Campo | Valor |
|-------|-------|
| API Key | (de tu cuenta YCloud) |
| Sender | (tu número de WhatsApp) |

### Groq (IA)

| Campo | Valor |
|-------|-------|
| API Key | (de groq.com) |

---

## 📖 Guías Detalladas

### Workflow 1: Recordatorio de Citas

**Qué hace:** Envía WhatsApp a pacientes 24h antes de su cita

**Trigger:** Diario a las 8:00 AM

**Pasos:**
1. Schedule Trigger (Cron)
2. MySQL (buscar citas de mañana)
3. IF (verificar teléfono)
4. YCloud (enviar mensaje)

**[Ver guía completa →](01_citas/GUIA.md)**

---

### Workflow 2: Bienvenida Pacientes

**Qué hace:** Envía mensaje de bienvenida cuando se registra un paciente nuevo

**Trigger:** Webhook desde MiConsul

**Pasos:**
1. Webhook
2. MySQL (obtener datos)
3. Gmail (email)
4. YCloud (WhatsApp)

**[Ver guía completa →](02_bienvenida/GUIA.md)**

---

### Workflow 3: Reporte Diario

**Qué hace:** Envía reporte diario con stats a doctores

**Trigger:** Diario a las 6:00 PM

**Pasos:**
1. Schedule Trigger
2. MySQL (citas por doctor)
3. MySQL (totales)
4. Function (formatear)
5. Gmail (enviar)

**[Ver guía completa →](03_reportes/GUIA.md)**

---

### Workflow 4: Google Calendar

**Qué hace:** Sincroniza citas con Google Calendar automáticamente

**Trigger:** Webhook de nueva cita

**Pasos:**
1. Webhook
2. MySQL (datos cita)
3. Function (calcular hora fin)
4. Google Calendar (crear evento)

**[Ver guía completa →](04_calendario/GUIA.md)**

---

### Workflow 5: Fidelización

**Qué hace:** Seguimiento automático 30 días después del tratamiento

**Trigger:** Semanal (lunes 9am)

**Pasos:**
1. Schedule Trigger
2. MySQL (pacientes hace 30 días)
3. Switch (por tipo servicio)
4. YCloud (WhatsApp)
5. Gmail (email)

**[Ver guía completa →](05_fidelizacion/GUIA.md)**

---

### Workflow 6: Chatbot IA

**Qué hace:** Asistente virtual que responde 24/7 por WhatsApp

**Trigger:** YCloud webhook

**Pasos:**
1. YCloud (recibir mensaje)
2. MySQL (buscar paciente)
3. Function (preparar prompt)
4. Groq/OpenAI (generar respuesta)
5. YCloud (enviar respuesta)

**[Ver guía completa →](06_chatbot/GUIA.md)**

---

## 🎓 Siguientes Pasos

1. **Configura las credenciales** en n8n
2. **Importa los workflows** uno por uno
3. **Personaliza** los mensajes
4. **Activa** cada workflow

---

## ❓ Ayuda

| Problema | Solución |
|----------|----------|
| No conecta MySQL | Verifica credencial |
| YCloud no envía | Verifica API key |
| IA no responde | Verifica API key de Groq |

---

*Documento creado para MiConsul - Automatizaciones*
*Versión 1.0 - 2026*
