# 📅 Workflow: Recordatorio de Citas

> **MiConsul - Automatizaciones**
> 
> Este workflow envía recordatorios automáticos a los pacientes 24 horas antes de su cita.
> 
> ⏱️ **Tiempo de configuración:** 15 minutos

---

## 📋 ¿Qué hace este workflow?

```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│   Cron      │ ──▶ │   MySQL     │ ──▶ │   YCloud    │
│   (Diario)  │     │  (Buscar)   │     │ (WhatsApp)  │
└─────────────┘     └─────────────┘     └─────────────┘

Ejemplo de mensaje:
"Hola María, te recordamos que tienes cita mañana a las 10:30 AM 
con el Dr. Juan. ¡Te esperamos!"
```

---

## 📦 Requisitos Previos

| Requisito | Descripción |
|-----------|-------------|
| ✅ n8n instalado y funcionando | localhost:5678 |
| ✅ MySQL configurado | Credencial de MiConsul |
| ✅ YCloud configurado | API key de WhatsApp |
| ✅ Base de datos con pacientes | Tabla de citas |

---

## 🔧 Configuración en n8n

### Paso 1: Crear nuevo workflow

1. Ve a **n8n** → **New** → **Blank workflow**

### Paso 2: Nodo Trigger (Cron)

1. Añade el nodo **"Schedule Trigger"**
2. Configura:
   - **Runs**: Every day
   - **Hour**: 8 (8:00 AM)
   - **Minute**: 0

```
┌─────────────────────────────────────────────────────────────┐
│  Schedule Trigger                                         │
│  ─────────────────────────────────────────────             │
│  Runs: Every day                                          │
│  At: 8:00 AM                                              │
└─────────────────────────────────────────────────────────────┘
```

### Paso 3: Nodo MySQL (Buscar citas)

1. Añade el nodo **"MySQL"**
2. Selecciona tu credencial de MySQL
3. Configura la consulta:

```sql
SELECT 
    c.id,
    c.fecha,
    c.hora,
    p.nombre,
    p.apellido,
    p.telefono,
    d.nombre as doctor,
    s.nombre as servicio
FROM citas c
JOIN pacientes p ON c.paciente_id = p.id
JOIN doctores d ON c.doctor_id = d.id
JOIN servicios s ON c.servicio_id = s.id
WHERE DATE(c.fecha) = CURDATE() + INTERVAL 1 DAY
AND c.estado != 'cancelada'
```

### Paso 4: Nodo IF (Verificar teléfono)

1. Añade el nodo **"IF"**
2. Configura:
   - **Condition 1**: `telefono`
   - **Operation**: is not empty

### Paso 5: Nodo YCloud (Enviar WhatsApp)

1. En la rama "true" del IF, añade **"YCloud"**
2. Configura tu credencial
3. Configura el mensaje:

| Campo | Valor |
|-------|-------|
| **Phone** | `{{ $json.telefono }}` |
| **Message** | `Hola {{ $json.nombre }}, te recordamos que tienes cita mañana ({{ $json.fecha }} {{ $json.hora }}) con el Dr. {{ $json.doctor }} para {{ $json.servicio }}. ¡Te esperamos!` |

---

## ▶️ Activar Workflow

1. Clic en el toggle **"Active"** (arriba a la derecha)
2. Debe mostrar **"Active"** en verde

---

## ✅ Checklist

- [ ] Trigger configurado para ejecutar diario a las 8 AM
- [ ] Consulta SQL devuelve las citas de mañana
- [ ] Verificación de teléfono funciona
- [ ] Mensaje de WhatsApp se envía correctamente
- [ ] Workflow está activo

---

## ❓ Problemas Comunes

### No envía mensajes

| Causa | Solución |
|-------|----------|
| YCloud no configurado | Verifica credencial de YCloud |
| Teléfono vacío | Verifica que los pacientes tengan teléfono |

### No encuentra citas

| Causa | Solución |
|-------|----------|
| Tabla diferente | Verifica el nombre de tus tablas |

---

## 📝 Personalizar Mensaje

Puedes cambiar el mensaje según tus necesidades:

```
Ejemplos:
- "Hola {{nombre}}, recuerda tu cita mañana a las {{hora}}"
- "¡Hola! Te esperamos mañana a las {{hora}} para tu tratamiento de {{servicio}}"
```

---

## ⏭️ Próximo Workflow

Continúa con el siguiente workflow:

**[Ir a: 02_Bienvenida_Pacientes.md →](../workflows/02_bienvenida/GUIA.md)**

---

*Documento creado para MiConsul - Automatizaciones*
*Versión 1.0 - 2026*
