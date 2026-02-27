# ⚡ Configurar n8n en Windows

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te enseñará a configurar n8n para crear automatizaciones para tu consultorio.
> 
> ⏱️ **Tiempo estimado:** 15-20 minutos

---

## 📋 ¿Qué es n8n?

n8n es una herramienta que te permite crear automatizaciones sin programar. Es como tener un asistente que hace tareas repetitivas por ti.

```
┌─────────────────────────────────────────────────────────────┐
│                     EJEMPLOS DE AUTOMATIZACIÓN               │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  📅 Recordatorio de citas    →  📱 WhatsApp al paciente   │
│                                                             │
│  🆕 Nuevo paciente           →  📧 Email de bienvenida     │
│                                                             │
│  📊 Fin del día              →  📈 Reporte automático      │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

---

## 🌐 Paso 1: Acceder a n8n

### Después de ejecutar install.bat

n8n se instala automáticamente junto con MiConsul. Para acceder:

1. Abre tu navegador (Chrome, Edge, Firefox)
2. Escribe: `http://localhost:5678`
3. Presiona **Enter**

```
┌─────────────────────────────────────────────────────────────┐
│  🌐 http://localhost:5678                                  │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│   ┌─────────────────────────────────────────────────────┐ │
│   │                                                      │ │
│   │                    ⚡ n8n                            │ │
│   │                                                      │ │
│   │            Tu email y contraseña                    │ │
│   │                                                      │ │
│   │    [tuemail@email.com]                              │ │
│   │    [**************]                                  │ │
│   │                                                      │ │
│   │                  [ENTRAR]                           │ │
│   │                                                      │ │
│   └─────────────────────────────────────────────────────┘ │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### Credenciales

| Campo | Valor |
|-------|-------|
| **Email** | El que configuraste en .env |
| **Password** | El que configuraste en N8N_BASIC_AUTH_PASSWORD |

---

## 🎯 Paso 2: Navegar en n8n

### La interfaz principal

```
┌─────────────────────────────────────────────────────────────┐
│  ⚡ n8n - Workflow Automation                              │
├─────────────────────────────────────────────────────────────┤
│ ┌──────────┐                                               │
│ │ Workflows│  ┌────────────────────────────────────────┐ │
│ │          │  │                                        │ │
│ │ Credent. │  │         Panel principal                │ │
│ │          │  │                                        │ │
│ │ Executions│ │    + New                               │ │
│ │          │  │    Templates                           │ │
│ │ Settings │  │                                        │ │
│ │          │  │                                        │ │
│ └──────────┘  └────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────┘
```

### Secciones principales

| Sección | Para qué sirve |
|---------|---------------|
| **Workflows** | Ver y gestionar tus automatizaciones |
| **Credentials** | Guardar contraseñas y API keys |
| **Executions** | Ver el historial de ejecuciones |
| **Settings** | Configuración de n8n |

---

## 🔑 Paso 3: Configurar Credenciales

### ¿Qué son las credenciales?

Son las "llaves" que n8n usa para conectarse a otros servicios:
- Base de datos MySQL
- Email (Gmail, SMTP)
- WhatsApp (YCloud)
- Google Calendar

### Configurar conexión a MySQL

1. En el menú izquierda, haz clic en **"Credentials"**

```
┌─────────────────────────────────────────────────────────────┐
│  Credentials                                               │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  + Add Credential                                          │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐  │
│  │ 🔌 MySQL                                     [...]  │  │
│  ├─────────────────────────────────────────────────────┤  │
│  │ 📦 PostgreSQL                               [...]  │  │
│  ├─────────────────────────────────────────────────────┤  │
│  │ 💬 Slack                                        [...]  │  │
│  └─────────────────────────────────────────────────────┘  │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

2. Clic en **"+ Add Credential"**
3. Busca **"MySQL"** y selecciónalo
4. Completa los datos:

| Campo | Valor |
|-------|-------|
| **Name** | MiConsul DB |
| **Host** | `miconsul-db` |
| **Database** | `miconsul_uno` |
| **User** | `miconsul_uno` |
| **Password** | La que pusiste en .env |

5. Clic en **"Save"**

### Probar la conexión

1. Clic en **"Test Connection"**
2. Debe mostrar ✅ verde: "Connection successful"

---

## 📦 Paso 4: Importar Primer Workflow

### ¿Qué es un workflow?

Un workflow es una automatización. Tiene:
- **Trigger** (disparador): Cuándo se ejecuta
- **Nodes** (nodos): Qué hace cada paso
- **Connections** (conexiones): Cómo se conectan los pasos

### Importar un workflow existente

1. Ve a **n8n** → **Templates** (o busca en docs/workflows/)
2. Busca "Fidelización de Pacientes"
3. Clic en **"Use workflow"**

### Estructura básica

```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│   Trigger   │ ──▶ │    Node     │ ──▶ │   Action    │
└─────────────┘     └─────────────┘     └─────────────┘

Ejemplo:
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│ Cron (cada) │ ──▶ │ MySQL (buscar)│ ──▶ │ Email (enviar)│
└─────────────┘     └─────────────┘     └─────────────┘
```

---

## ▶️ Paso 5: Activar un Workflow

### Cómo activar

1. Abre el workflow
2. Busca el toggle **"Active"** (arriba a la derecha)
3. Cámbialo a **ON** (azul)

```
┌─────────────────────────────────────────────────────────────┐
│  Workflow: Fidelización Pacientes         [○ Inactive]    │
│                                              (Active)      │
└─────────────────────────────────────────────────────────────┘
```

### Verificar que funciona

1. Ve a **"Executions"** (izquierda)
2. Debería aparecer una nueva ejecución

---

## 🔧 Configurar Webhooks

### ¿Qué es un webhook?

Un webhook es una URL especial que recibe información de otros sistemas.

### Crear un webhook

1. En tu workflow, añade un nodo **"Webhook"**
2. Copia la URL del webhook
3. Pega esa URL en el otro sistema (MiConsul, Google Forms, etc.)

```
┌─────────────────────────────────────────────────────────────┐
│  Webhook                                                     │
│  ─────────────────────────────────────────────              │
│  URL: https://localhost:5678/webhook/abc123                │
│                                                             │
│  [Copy URL]                                                 │
└─────────────────────────────────────────────────────────────┘
```

---

## 🌐 Workflows Incluidos

### 6 Workflows Esenciales

| # | Workflow | Qué hace | Trigger |
|---|----------|----------|---------|
| 1 | 📅 **Recordatorio de Citas** | Envía recordatorio 24h antes | Cada día 8am |
| 2 | 🎉 **Bienvenida Pacientes** | Email/WhatsApp de bienvenida | Nuevo paciente |
| 3 | 📊 **Reporte Diario** | Stats de doctores | Cada día 6pm |
| 4 | 📆 **Google Calendar** | Sincroniza citas con Google | Webhook |
| 5 | 🔄 **Fidelización** | Seguimiento post-tratamiento | 30 días después |
| 6 | 🤖 **IA Chatbot** | Asistente virtual WhatsApp | 24/7 |

---

## 💡 Primeros Pasos Recomendados

### 1. Configura tu primera credencial

Ya configuraste MySQL. Ahora puedes añadir:
- **Gmail** (para enviar emails)
- **YCloud** (para WhatsApp)
- **Google Calendar** (para sincronizar)

### 2. Prueba un workflow simple

Crea un workflow que envíe un email cuando se ejecute:

```
┌─────────────┐     ┌─────────────┐
│ Manual      │ ──▶ │ Gmail       │
│ (Botón)     │     │ (Enviar)    │
└─────────────┘     └─────────────┘
```

### 3. Explora los templates

n8n tiene cientos de templates gratuitos:
- Clic en **"Templates"**
- Busca lo que necesites
- Clic en **"Use workflow"**

---

## 🛠️ Comandos Útiles

### En PowerShell

```powershell
# Ver logs de n8n
docker logs n8n

# Reiniciar n8n
docker restart n8n

# Ver estado
docker ps | findstr n8n
```

---

## ✅ Checklist

- [ ] Puedo acceder a n8n en localhost:5678
- [ ] Inicio sesión con mis credenciales
- [ ] Configuré la credencial de MySQL
- [ ] Probé la conexión a MySQL
- [ ] Sé cómo importar un workflow
- [ ] Sé cómo activar un workflow

---

## ❓ Problemas Comunes

### "Cannot connect to MySQL"

| Causa | Solución |
|-------|----------|
| Contenedor no iniciado | Verifica que MySQL esté corriendo: `docker ps` |
| Host incorrecto | El host debe ser `miconsul-db` (no localhost) |
| Contraseña incorrecta | Verifica en el archivo .env |

### "Invalid credentials"

| Causa | Solución |
|-------|----------|
| Email/ Password wrong | Verifica N8N_BASIC_AUTH_USER y PASSWORD en .env |

### n8n muy lento

| Causa | Solución |
|-------|----------|
| Poca RAM | Aumenta memoria en Docker Desktop → Settings → Resources |

---

## ⏭️ Próximos Pasos

1. **Importar los 6 workflows esenciales** - Explora docs/workflows/
2. **Configurar Google Calendar** - Sincroniza tus citas
3. **Configurar WhatsApp** - Conecta YCloud

**[Ir a: 06_WORKFLOWS_ESSENCIALES.md →](../workflows/01_citas/GUIA.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
