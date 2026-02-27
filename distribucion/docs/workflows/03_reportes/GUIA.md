# 📊 Workflow: Reporte Diario de Doctores

> **MiConsul - Automatizaciones**
> 
> Este workflow genera y envía un reporte diario con las estadísticas del día a los doctores.
> 
> ⏱️ **Tiempo de configuración:** 20 minutos

---

## 📋 ¿Qué hace este workflow?

```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│   Cron      │ ──▶ │   MySQL     │ ──▶ │   Email     │
│   (Diario)  │     │  (Consultas)│     │  (Enviar)   │
└─────────────┘     └─────────────┘     └─────────────┘

Contenido del reporte:
━━━━━━━━━━━━━━━━━━━━━━━━
📊 REPORTE DIARIO
Fecha: 26/02/2026
━━━━━━━━━━━━━━━━━━━━━━━━

👨‍⚕️ Dr. Juan Pérez
   Citas: 8
   Atendidos: 6
   Ingresos: $15,000

👩‍⚕️ Dra. Ana López
   Citas: 6
   Atendidos: 5
   Ingresos: $12,500

💰 TOTAL DÍA:
   Citas: 14
   Ingresos: $27,500
━━━━━━━━━━━━━━━━━━━━━━━━
```

---

## 📦 Requisitos Previos

| Requisito | Descripción |
|-----------|-------------|
| ✅ n8n instalado | localhost:5678 |
| ✅ MySQL configurado | Credencial de MiConsul |
| ✅ Gmail o SMTP | Para enviar emails |

---

## 🔧 Configuración en n8n

### Paso 1: Trigger Cron

1. Añade **"Schedule Trigger"**
2. Configura:
   - **Runs**: Every day
   - **Hour**: 18 (6:00 PM)
   - **Minute**: 0

### Paso 2: MySQL - Citas por Doctor

1. Añade **"MySQL"**
2. Consulta:

```sql
SELECT 
    d.id as doctor_id,
    d.nombre as doctor_nombre,
    d.email as doctor_email,
    COUNT(c.id) as total_citas,
    SUM(CASE WHEN c.estado = 'completada' THEN 1 ELSE 0 END) as atendidos,
    SUM(CASE WHEN c.estado = 'completada' THEN COALESCE(c.total, 0) ELSE 0 END) as ingresos
FROM doctores d
LEFT JOIN citas c ON d.id = c.doctor_id 
    AND DATE(c.fecha) = CURDATE()
GROUP.id, d.nombre, BY d d.email
ORDER BY d.nombre
```

### Paso 3: MySQL - Total General

1. Añade otro **"MySQL"**
2. Consulta:

```sql
SELECT 
    COUNT(*) as total_citas,
    SUM(CASE WHEN estado = 'completada' THEN 1 ELSE 0 END) as total_atendidos,
    SUM(CASE WHEN estado = 'completada' THEN COALESCE(total, 0) ELSE 0 END) as total_ingresos
FROM citas
WHERE DATE(fecha) = CURDATE()
```

### Paso 4: Function - Formatear Reporte

1. Añade **"Function"**
2. Código JavaScript:

```javascript
const doctores = $json.doctores;
const totales = $json.totales[0];

let reporte = `📊 REPORTE DIARIO\n`;
reporte += `Fecha: ${new Date().toLocaleDateString('es-MX')}\n`;
reporte += `━━━━━━━━━━━━━━━━━━━━━━━━\n\n`;

for (const doc of doctores) {
  reporte += `👨‍⚕️ ${doc.doctor_nombre}\n`;
  reporte += `   Citas: ${doc.total_citas}\n`;
  reporte += `   Atendidos: ${doc.atendidos}\n`;
  reporte += `   Ingresos: $${Number(doc.ingresos).toLocaleString('es-MX')}\n\n`;
}

reporte += `💰 TOTAL DÍA:\n`;
reporte += `   Citas: ${totales.total_citas}\n`;
reporte += `   Ingresos: $${Number(totales.total_ingresos).toLocaleString('es-MX')}\n`;
reporte += `━━━━━━━━━━━━━━━━━━━━━━━━`;

return { reporte, doctores, totales };
```

### Paso 5: Email - Enviar a Cada Doctor

1. Añade **"Gmail"** o **"SMTP"**
2. Configura:

| Campo | Valor |
|-------|-------|
| **To** | `{{ $json.doctor_email }}` |
| **Subject** | 📊 Reporte Diario - {{ $json.fecha }} |
| **Body** | `{{ $json.reporte }}` |

### Paso 6: Email - Enviar Resumen al Admin

1. Añade otro **"Gmail"**
2. Configura para enviar al administrador

---

## ▶️ Activar Workflow

1. Clic en **"Active"**
2. Se ejecutará automáticamente a las 6 PM todos los días

---

## ✅ Checklist

- [ ] Trigger configurado para 6 PM
- [ ] Consulta de doctores funciona
- [ ] Consulta de totales funciona
- [ ] Formateo del reporte correcto
- [ ] Emails se envían correctamente
- [ ] Workflow activo

---

## 📝 Personalizar Reporte

Puedes añadir más estadísticas:

```javascript
// Añadir al query original:
, SUM(CASE WHEN c.tipo = 'consulta' THEN 1 ELSE 0 END) as consultas
, SUM(CASE WHEN c.tipo = 'limpieza' THEN 1 ELSE 0 END) as limpiezas
, SUM(CASE WHEN c.tipo = 'ortodoncia' THEN 1 ELSE 0 END) as ortodoncias
```

---

## 📊 Métricas Adicionales

| Métrica | Descripción |
|---------|-------------|
| Citas totales | Número de citas del día |
| Pacientes atendidos | Citas completadas |
| Ingresos totales | Suma de todos los pagos |
| Servicios más populares | Tipo de tratamiento más frecuente |
| Tasa de cancelación | Citas canceladas vs programadas |

---

## ⏭️ Próximo Workflow

**[Ir a: 04_Google_Calendar.md →](../workflows/04_calendario/GUIA.md)**

---

*Documento creado para MiConsul - Automatizaciones*
*Versión 1.0 - 2026*
