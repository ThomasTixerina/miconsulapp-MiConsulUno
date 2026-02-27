# 📆 Workflow: Google Calendar Integration

> **MiConsul - Automatizaciones**
> 
> Este workflow sincroniza las citas de MiConsul con Google Calendar automáticamente.
> 
> ⏱️ **Tiempo de configuración:** 25 minutos

---

## 📋 ¿Qué hace este workflow?

```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│   Webhook   │ ──▶ │   MySQL     │ ──▶ │   Google    │
│   (Nueva    │     │  (Obtener)  │     │   Calendar  │
│    Cita)    │     │             │     │  (Crear)    │
└─────────────┘     └─────────────┘     └─────────────┘

Resultado en Google Calendar:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
🦷 Cita Dental - María García
📅 27/02/2026
⏰ 10:30 AM - 11:00 AM
📍 Dr. Juan Pérez - Limpieza
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
```

---

## 📦 Requisitos Previos

| Requisito | Descripción |
|-----------|-------------|
| ✅ n8n instalado | localhost:5678 |
| ✅ MySQL configurado | Credencial de MiConsul |
| ✅ Cuenta Google | Gmail personal o de trabajo |
| ✅ Google Calendar API | Configurado en Google Cloud |

---

## 🔧 Paso 1: Configurar Google Cloud

### 1.1 Crear proyecto

1. Ve a **console.cloud.google.com**
2. Crea un nuevo proyecto: `MiConsul-n8n`
3. Selecciona el proyecto

### 1.2 Habilitar API

1. Ve a **APIs & Services** → **Library**
2. Busca **Google Calendar API**
3. Clic en **Enable**

### 1.3 Crear credenciales

1. Ve a **APIs & Services** → **Credentials**
2. Clic en **Create Credentials** → **OAuth client ID**
3. Configura:
   - **Application type**: Desktop app
   - **Name**: MiConsul n8n

### 1.4 Descargar JSON

1. Descarga el archivo JSON
2. Renómbralo a `credentials.json`
3. Lo usaremos en n8n

---

## 🔧 Configuración en n8n

### Paso 1: Crear Trigger Webhook

1. Añade **"Webhook"**
2. Configura:
   - **HTTP Method**: POST
   - **Path**: nuevacita

### Paso 2: MySQL - Obtener Datos de la Cita

```sql
SELECT 
    c.id,
    c.fecha,
    c.hora,
    c.notas,
    c.duracion,
    p.nombre,
    p.apellido,
    p.email,
    d.nombre as doctor,
    s.nombre as servicio,
    s.duracion_minutos
FROM citas c
JOIN pacientes p ON c.paciente_id = p.id
JOIN doctores d ON c.doctor_id = d.id
JOIN servicios s ON c.servicio_id = s.id
WHERE c.id = {{ $json.cita_id }}
```

### Paso 3: Google Calendar - Crear Evento

1. Añade **"Google Calendar"**
2. Añade nueva credencial:
   - **OAuth2** → **Google Calendar**
   - Selecciona el archivo `credentials.json`
   - Autoriza con tu cuenta Google
3. Configura el evento:

| Campo | Valor |
|-------|-------|
| **Calendar ID** | primary |
| **Summary** | 🦷 {{ $json.servicio }} - {{ $json.nombre }} {{ $json.apellido }} |
| **Start Date/Time** | `{{ $json.fecha }}T{{ $json.hora }}:00` |
| **End Date/Time** | Calcula según duración |
| **Description** | Doctor: {{ $json.doctor }}\nNotas: {{ $json.notas }} |
| **Location** | Tu clínica |

### Paso 4: Function - Calcular Hora Fin

1. Añade **"Function"** antes de Google Calendar
2. Código:

```javascript
const start = new Date($json.start);
const duration = $json.duracion_minutos || 30;
const end = new Date(start.getTime() + duration * 60000);

return {
  ...$json,
  start_iso: start.toISOString(),
  end_iso: end.toISOString(),
  start_date: start.toISOString().split('T')[0],
  start_time: start.toTimeString().split(' ')[0].substring(0, 5),
  end_time: end.toTimeString().split(' ')[0].substring(0, 5)
};
```

---

## 🔗 Configurar Webhook en MiConsul

1. Ve a **MiConsul** → **Configuración** → **Webhooks**
2. Añade:
   - **URL**: `https://tu-n8n.com/webhook/nuevacita`
   - **Evento**: Nueva cita

---

## ▶️ Activar Workflow

1. Activa el webhook
2. Copia la URL
3. Configura en MiConsul

---

## 🔄 Sincronización Inversa (Opcional)

Para que cuando se elimine una cita en MiConsul, también se elimine de Google Calendar:

### Workflow Eliminar Cita

1. **Trigger**: Webhook (eliminar_cita)
2. **MySQL**: Obtener eventId de la cita
3. **Google Calendar**: Delete Event

---

## ✅ Checklist

- [ ] Proyecto Google Cloud creado
- [ ] Google Calendar API habilitada
- [ ] Credenciales OAuth configuradas en n8n
- [ ] Webhook funciona
- [ ] Eventos se crean en Google Calendar

---

## ❓ Problemas Comunes

### "Invalid credentials"

| Causa | Solución |
|-------|----------|
| Token expirado | Vuelve a autorizar en n8n |

### "Calendar not found"

| Causa | Solución |
|-------|----------|
| ID incorrecto | Usa "primary" para calendario principal |

---

## 📅 Estructura del Evento

```
📅 Cita Dental - María García
━━━━━━━━━━━━━━━━━━━━━━━━━━━
🕐 Fecha: 27/02/2026
🕐 Hora: 10:30 - 11:00
👨‍⚕️ Doctor: Dr. Juan Pérez
🦷 Servicio: Limpieza Dental
📝 Notas: -
━━━━━━━━━━━━━━━━━━━━━━━━━━━
```

---

## ⏭️ Próximo Workflow

**[Ir a: 05_Fidelizacion.md →](../workflows/05_fidelizacion/GUIA.md)**

---

*Documento creado para MiConsul - Automatizaciones*
*Versión 1.0 - 2026*
