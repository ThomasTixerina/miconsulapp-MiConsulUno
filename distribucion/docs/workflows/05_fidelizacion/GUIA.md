# 🔄 Workflow: Fidelización de Pacientes

> **MiConsul - Automatizaciones**
> 
> Este workflow hace seguimiento automático a pacientes después de su tratamiento, enviando promociones y recordatorios para volver.
> 
> ⏱️ **Tiempo de configuración:** 20 minutos

---

## 📋 ¿Qué hace este workflow?

```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│   Cron      │ ──▶ │   MySQL     │ ──▶ │   YCloud    │
│   (Semanal) │     │  (Buscar)   │     │ (WhatsApp)  │
└─────────────┘     └─────────────┘     └─────────────┘
     │                                             │
     │     ┌─────────────┐                         │
     └────▶│   Email    │─────────────────────────┘
           │  (Promo)   │
           └─────────────┘

Ejemplo de mensaje:
"¡Hola María! 👋
Han pasado 30 días desde tu última limpieza dental.
¿Todo bien con tu sonrisa? 😁

🎁 OFERTA ESPECIAL:
Limpieza + Revisión: $599 (antes $800)
Válido solo esta semana.

📞 Agenda tu cita: [tu teléfono]
"
```

---

## 📦 Requisitos Previos

| Requisito | Descripción |
|-----------|-------------|
| ✅ n8n instalado | localhost:5678 |
| ✅ MySQL configurado | Con historial de tratamientos |
| ✅ YCloud configurado | WhatsApp Business |
| ✅ Gmail o SMTP | Para emails |

---

## 🔧 Configuración en n8n

### Paso 1: Trigger Cron

1. Añade **"Schedule Trigger"**
2. Configura:
   - **Runs**: Every week
   - **Day of week**: Monday
   - **Hour**: 9 (9:00 AM)

### Paso 2: MySQL - Pacientes a Seguir

```sql
SELECT 
    p.id,
    p.nombre,
    p.apellido,
    p.telefono,
    p.email,
    MAX(c.fecha) as ultima_cita,
    DATEDIFF(CURDATE(), MAX(c.fecha)) as dias_transcurridos,
    c.servicio_id,
    s.nombre as ultimo_servicio
FROM pacientes p
JOIN citas c ON p.id = c.paciente_id
JOIN servicios s ON c.servicio_id = s.id
WHERE c.estado = 'completada'
GROUP BY p.id, p.nombre, p.apellido, p.telefono, p.email, c.servicio_id, s.nombre
HAVING dias_transcurridos BETWEEN 25 AND 35
ORDER BY dias_transcurridos DESC
```

**Explicación:**
- Busca pacientes cuya última cita fue hace 25-35 días
- Esto permite hacer seguimiento 1 mes después

### Paso 3: IF - Verificar Teléfono

1. Añade **"IF"**
2. **Condition**: `telefono` is not empty

### Paso 4: Switch - Según Servicio

1. Añade **"Switch"**
2. Configura según el tipo de servicio:

| Campo | Valor |
|-------|-------|
| **Data**: | `{{ $json.servicio_id }}` |
| **Cases**: | 1 = Limpieza, 2 = Resina, 3 = Ortodoncia |

### Paso 5: YCloud - Mensaje Personalizado

#### Para Limpieza (después de 30 días)

```
Hola {{ $json.nombre }}! 👋

Han pasado {{ $json.dias_transcurridos }} días desde tu limpieza. ¿Todo bien con tu sonrisa? 😁

🎁 Recordatorio:
Es momento de tu limpieza preventiva.
Agenda tu cita y obtén 20% de descuento en tu próxima limpieza.

📞 Llámanos: [tu teléfono]
```

#### Para Ortodoncia (después de 30 días)

```
Hola {{ $json.nombre }}! 👋

Recuerda que tu tratamiento de ortodoncia requiere seguimiento mensual.
¿Ya agendaste tu próxima cita?

📅 No dejes pasar más tiempo para mantener tu tratamiento al día.
```

### Paso 6: Email - Seguimiento

1. Añade **"Gmail"**
2. Envía email con promoción:

| Campo | Valor |
|-------|-------|
| **To** | `{{ $json.email }}` |
| **Subject** | 👋 ¿Cómo está tu sonrisa, {{ $json.nombre }}? |
| **Body** | HTML con promoción |

---

## 📝 Plantilla de Email

```html
<h2>¡Hola {{nombre}}!</h2>

<p>Han pasado <strong>{{dias_transcurridos}} días</strong> desde tu última visita y wantedíamos saber cómo está todo.</p>

<h3>🎁 Oferta especial para ti</h3>
<ul>
    <li>Limpieza dental: $599 (antes $800)</li>
    <li>Revisión + Radiografía: $299</li>
    <li>Blanqueamiento: $1,499</li>
</ul>

<p><strong>Válido solo esta semana:</strong> 20% de descuento adicional</p>

<p>📞 Agenda tu cita: [teléfono]</p>

<p>¡Te esperamos!</p>
```

---

## ▶️ Activar Workflow

1. Activa el workflow
2. Se ejecutará cada lunes a las 9 AM

---

## 📊 Métricas de Fidelización

| Métrica | Descripción |
|---------|-------------|
| Pacientes Contactados | Número de pacientes en el mes |
| Citas Agendadas | Pacientes que volvieron |
| Tasa de Retención | % que volvió en 30 días |
| Ingresos por Fidelización | Ingresos de pacientes recurrentes |

---

## ✅ Checklist

- [ ] Trigger configurado (semanal)
- [ ] Query devuelve pacientes correctos
- [ ] Mensajes personalizados por servicio
- [ ] WhatsApp se envía correctamente
- [ ] Email se envía correctamente
- [ ] Workflow activo

---

## 🎯 Estrategias de Fidelización

| Después de... | Acción Recomendada |
|---------------|------------------|
| 30 días | Recordatorio de limpieza |
| 60 días | Oferta de-blanqueamiento |
| 90 días | Promo de ortodoncia |
| 180 días | Llamada personal |

---

## ⏭️ Próximo Workflow

**[Ir a: 06_Chatbot_IA.md →](../workflows/06_chatbot/GUIA.md)**

---

*Documento creado para MiConsul - Automatizaciones*
*Versión 1.0 - 2026*
