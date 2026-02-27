# 🎉 Workflow: Bienvenida de Pacientes

> **MiConsul - Automatizaciones**
> 
> Este workflow envía un mensaje de bienvenida automático cuando se registra un nuevo paciente.
> 
> ⏱️ **Tiempo de configuración:** 15 minutos

---

## 📋 ¿Qué hace este workflow?

```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│   Webhook   │ ──▶ │   MySQL     │ ──▶ │   YCloud    │
│   (Trigger) │     │  (Buscar)   │     │ (WhatsApp)  │
└─────────────┘     └─────────────┘     └─────────────┘

Ejemplo de mensaje:
"¡Bienvenido a nuestra clínica! 🦷
Gracias por confiar en nosotros. 
Te Esperamos en: Calle Principal 123
Horario: L-V 9am-7pm"
```

---

## 📦 Requisitos Previos

| Requisito | Descripción |
|-----------|-------------|
| ✅ n8n instalado | localhost:5678 |
| ✅ MySQL configurado | Credencial de MiConsul |
| ✅ YCloud configurado | API key de WhatsApp |
| ✅ Webhook configurado | En MiConsul (opcional) |

---

## 🔧 Configuración en n8n

### Paso 1: Crear webhook

1. Ve a **n8n** → **New** → **Blank workflow**
2. Añade el nodo **"Webhook"**
3. Configura:
   - **HTTP Method**: POST
   - **Path**: nuevo-paciente

```
┌─────────────────────────────────────────────────────────────┐
│  Webhook                                                   │
│  ─────────────────────────────────────────────             │
│  URL: https://tu-dominio.com/webhook/nuevo-paciente       │
│  Method: POST                                             │
│  Test URL: https://tu-dominio.com/webhook/test           │
└─────────────────────────────────────────────────────────────┘
```

### Paso 2: Nodo MySQL (Obtener datos)

1. Añade el nodo **"MySQL"**
2. Configura la consulta:

```sql
SELECT 
    id,
    nombre,
    apellido,
    telefono,
    email,
    DATE_FORMAT(created_at, '%d/%m/%Y') as fecha_registro
FROM pacientes
WHERE id = {{ $json.paciente_id }}
LIMIT 1
```

### Paso 3: Nodo IF (Verificar teléfono)

1. Añade el nodo **"IF"**
2. Configura:
   - **Condition**: `telefono` is not empty

### Paso 4: Nodo Email (Bienvenida por correo)

1. En la rama "true", añade **"Gmail"** o **"SMTP"**
2. Configura:

| Campo | Valor |
|-------|-------|
| **To** | `{{ $json.email }}` |
| **Subject** | ¡Bienvenido a nuestra clínica! 🦷 |
| **Body** | (HTML con mensaje de bienvenida) |

### Paso 5: Nodo YCloud (WhatsApp)

1. Añade **"YCloud"**
2. Configura:

| Campo | Valor |
|-------|-------|
| **Phone** | `{{ $json.telefono }}` |
| **Message** | `¡Bienvenido {{ $json.nombre }}! 🦷\n\nGracias por confiar en nuestra clínica dental.\n\n📍 Estamos en: [Dirección de tu clínica]\n📞 Tel: [Tu teléfono]\n🕐 Horario: L-V 9am-7pm\n\n¡Te esperamos!` |

---

## 🔗 Configurar Webhook en MiConsul

Para que MiConsul notifique a n8n cuando se registre un paciente:

1. Ve a **MiConsul** → **Configuración** → **Webhooks**
2. Añade nuevo webhook:
   - **URL**: `https://tu-n8n.com/webhook/nuevo-paciente`
   - **Evento**: Nuevo paciente

---

## ▶️ Activar Workflow

1. Clic en **"Active"**
2. Copia la URL del webhook
3. Configura en MiConsul

---

## ✅ Checklist

- [ ] Webhook configurado
- [ ] Consulta MySQL funciona
- [ ] Envía email de bienvenida
- [ ] Envía mensaje de WhatsApp
- [ ] Workflow está activo

---

## 📝 Plantilla de Email

```html
<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h1 style="color: #007bff;">¡Bienvenido a nuestra clínica! 🦷</h1>
        
        <p>Hola <strong>{{nombre}}</strong>,</p>
        
        <p>Gracias por confiar en nosotros para cuidar de tu salud dental.</p>
        
        <h3>Nuestra clínica:</h3>
        <ul>
            <li>📍 Dirección: [Tu dirección]</li>
            <li>📞 Teléfono: [Tu teléfono]</li>
            <li>🕐 Horario: Lunes a Viernes 9am - 7pm</li>
        </ul>
        
        <p>¡Te esperamos!</p>
        
        <hr>
        <p style="color: #666; font-size: 12px;">
            Este mensaje fue enviado automáticamente.
        </p>
    </div>
</body>
</html>
```

---

## ⏭️ Próximo Workflow

**[Ir a: 03_Reporte_Diario.md →](../workflows/03_reportes/GUIA.md)**

---

*Documento creado para MiConsul - Automatizaciones*
*Versión 1.0 - 2026*
