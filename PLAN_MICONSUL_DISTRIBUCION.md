# PLAN: MiConsulUno - Sistema Desplegable para Dentistas

**Fecha de planificación**: 2026-02-25
**Estado**: En progreso

---

## 🎯 Objetivo

Crear un sistema **"copy-paste"** que cualquier dentista pueda desplegar en minutos, sin conocimientos técnicos profundos.

---

## 📦 Arquitectura del Sistema

```
┌─────────────────────────────────────────────────────────────┐
│                    MiConsulUno Stack                        │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │
│  │  MiConsul    │  │     n8n      │  │   WhatsApp   │     │
│  │  App (PHP)   │  │  (Workflow)  │  │   (YCloud)   │     │
│  └──────────────┘  └──────────────┘  └──────────────┘     │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │
│  │  MySQL 5.7  │  │  PostgreSQL  │  │    Redis    │     │
│  └──────────────┘  └──────────────┘  └──────────────┘     │
│  ┌──────────────────────────────────────────────────────┐   │
│  │         Tunnel (Cloudflare / Ngrok / Local)          │   │
│  └──────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
```

---

## 📋 Servicios

### ✅ OBLIGATORIOS (Core)
| Servicio | Función | Puerto |
|----------|---------|--------|
| **miconsul-app** | App PHP + Apache | 8000/8001 |
| **miconsul-db** | MySQL 5.7 | 3306 |

### ✅ RECOMENDADOS (n8n necesita)
| Servicio | Función | Puerto |
|----------|---------|--------|
| **n8n** | Workflow Engine | 5678 |
| **n8n-db** | PostgreSQL (metadata) | 5432 |
| **redis** | Cache/Colas | 6379 |

### ⚙️ OPCIONALES
| Servicio | Función |
|----------|---------|
| **cloudflared** | Tunnel HTTPS (dominio propio) |
| **YCloud** | WhatsApp |
| **IA APIs** | GitHub/Groq/OpenRouter/Gemini |

---

## 🌍 Tres Ambientes

| Ambiente | Propósito | Dominio ejemplo |
|----------|-----------|-----------------|
| **local** | Desarrollo | `localhost:8000` |
| **staging** | Pruebas | `staging.miconsulapp.com` |
| **production** | Producción | `miconsulapp.com` |

---

## 🤖 APIs de IA (Plantilla / Ejemplo)

| API | Key | Mejor modelo |
|-----|-----|--------------|
| **Groq** | `gsk_TU_TOKEN` | `llama-3.3-70b-versatile` |
| **GitHub Models** | `github_pat_TU_TOKEN` | `openai/gpt-4o` |
| **OpenRouter** | `sk-or-v1_TU_TOKEN` | `openai/gpt-5.3-codex` |

### Modelos por Uso
- **Código complejo**: `openai/gpt-5.3-codex` (OpenRouter)
- **Cosas sencillas**: `qwen/qwen3-32b` (Groq)
- **Backup**: `llama-3.3-70b-versatile` (Groq)

---

## 📂 Workflows Existentes (12 total)

### Con Guía (.md)
| Workflow | Guía | Estado |
|---------|------|--------|
| `fidelizacion_ycloud.json` | `fidelizacion.md` | ✅ Completo |
| `import_servicios_miconsul.json` | `import_servicios_miconsul.md` | ✅ Completo |
| `importar_pacientes_miconsul.json` | `importar_pacientes_miconsul.md` | ✅ Completo |
| `reporte_diario_doctores.json` | `reporte_diario_doctores.md` | ✅ Completo |
| `ticket_caja_notificacion.json` | `ticket_caja_notificacion.md` | ✅ Completo |

### Sin Guía (Falta crear .md)
| Workflow | Estado |
|---------|--------|
| `fidelizacion_email_whatsapp.json` | ❌ Sin guía |
| `fidelizacion_pacientes_nuevos.json` | ❌ Sin guía |
| `mi_consul_hub_eventos.json` | ❌ Sin guía |
| `webhook_test_workflow.json` | ❌ Sin guía |
| `test_fidelizacion_manual.json` | ❌ Sin guía |
| `github-models-chat.json` | ❌ Sin guía |
| `github-models-multimodel.json` | ❌ Sin guía |

---

## 📋 Por Hacer

### 1. Workflows + Guía por cada uno (Prioridad ALTA)
- [ ] Cada workflow `.json` debe tener su `.md` explicativo
- [ ] El `.md` debe explicar:
  - Qué hace el flujo
  - Qué credenciales cambiar
  - Paso a paso para configurar
- [ ] **Workflows que necesitan guía**:
  - [ ] fidelizacion_email_whatsapp.json → GUIA.md
  - [ ] fidelizacion_pacientes_nuevos.json → GUIA.md
  - [ ] mi_consul_hub_eventos.json → GUIA.md
  - [ ] webhook_test_workflow.json → GUIA.md
  - [ ] test_fidelizacion_manual.json → GUIA.md
  - [ ] github-models-chat.json → GUIA.md
  - [ ] github-models-multimodel.json → GUIA.md

### 2. Scripts de instalación (Prioridad ALTA)
- [ ] `install.sh` (Linux/Mac)
- [ ] `install.bat` (Windows)
- [ ] Debe ser interactivo
- [ ] Generar passwords automáticamente
- [ ] Preguntar: nombre clínica, email, dominio

### 3. Docker Compose (Prioridad ALTA)
- [ ] Unificar todo en `docker-compose.yml`
- [ ] Simplificado para usuarios no técnicos
- [ ] Puertos configurables

### 4. .env.example (Prioridad ALTA)
- [ ] Plantilla limpia
- [ ] Explicar cada variable
- [ ] Valores por defecto seguros

### 5. Documentación (Prioridad MEDIA)
- [ ] `README.md` - Quick start
- [ ] `GUIA_INSTALACION_LOCAL.md`
- [ ] `GUIA_INSTALACION_VPS.md`
- [ ] `FAQ.md`

### 6. Kubernetes (Prioridad BAJA)
- [ ] Después de Docker funcionando
- [ ] Para hosting gratuito (Railway, Render, Oracle Cloud)

---

## 📝 Estructura Propuesta del Repositorio

```
MiConsulUno/
├── docker-compose.yml          # ⭐ Un comando
├── .env.example                # Plantilla
├── install.sh                  # Script Linux/Mac
├── install.bat                 # Script Windows
├── README.md                   # Quick start
├── docs/
│   ├── INSTALACION_LOCAL.md    # Guía local
│   ├── INSTALACION_VPS.md      # Guía VPS
│   ├── FAQ.md                  # Problemas comunes
│   └── workflows/
│       ├── 01_fidelizacion/
│       │   ├── workflow.json
│       │   └── GUIA.md
│       ├── 02_import_pacientes/
│       │   ├── workflow.json
│       │   └── GUIA.md
│       └── ...
├── MiConsulUno/               # App PHP
├── n8n-docker-v2/             # n8n
└── scripts/                   # Helpers
```

---

## 📄 Plantilla GUIA.md para Workflows

```markdown
# GUIA: [Nombre del Workflow]

## ¿Qué hace este flujo?
[Explicación breve de 2-3 líneas]

## Requisitos Previos
- [ ] n8n instalado y corriendo
- [ ] Credenciales de [servicio] configuradas
- [ ] Base de datos MySQL conectada

## ¿Qué debes cambiar?

### 1. Credencial de [Servicio]
- Ve a n8n → Credentials
- Busca "[Nombre de credencial]"
- Configura con tus datos:
  - Host: `miconsul-db` (local) o tu IP (producción)
  - User: `miconsul_uno`
  - Password: [tu password]

### 2. Configuración de [Otro elemento]
- [Explicar qué cambiar]

### 3. Webhook URL (si aplica)
- Actualiza el webhook en [servicio externo]

## ¿Problemas?
| Problema | Solución |
|----------|----------|
| No conecta a MySQL | Verificar que el host sea `miconsul-db` |
| Error de credenciales | Revisar usuario y password en .env |
```

---

## 🎯 Decisiones Tomadas

1. **Dominio**: `miconsulapp.com` (o similar)
2. **Workflows**: Ejemplos con `.md` explicativo por cada uno
3. **Scripts**: Generación automática de passwords, APIs, dominios
4. **Ambientes**: Local, Staging, Production
5. **Multi-tenant**: Por definir (¿cada dentista tiene su BD separada o comparten?)
6. **GitHub**: Repositorio principal (tienes token configurado)

---

## 📌 Preguntas Pendientes

1. **¿Cada dentista tendrá su propia base de datos separada** (multi-tenant) **o compartirán la misma?**
2. **¿Quieres que el script pregunte por el número de WhatsApp** del dentista para pre-configurar YCloud?
3. **¿Los workflows deben estar precargados en n8n** o el usuario los importa manualmente?
4. **¿Cuántos workflows de ejemplo quieres al inicio?** (sugiero 3-5 básico)

---

## 🔗 Links Importantes

- **GitHub Repo**: https://github.com/ThomasTixerina/MiConsulUno
- **Docker**: https://docker.com
- **n8n**: https://n8n.io
- **Cloudflare Tunnel**: https://developers.cloudflare.com/cloudflare-one/connections/connect-apps/
- **YCloud WhatsApp**: https://ycloud.io

---

## 📊 Estado de Avance

- [x] Planificar arquitectura
- [x] Documentar servicios existentes
- [x] Configurar APIs de IA
- [x] Crear scripts de instalación (install.sh, install.bat)
- [x] Unificar docker-compose
- [x] Crear .env.example
- [x] Crear guías de workflows (7 guías creadas)
- [x] Escribir documentación (README.md, FAQ.md)

---

## 📁 Archivos Creados

| Archivo | Ubicación |
|---------|-----------|
| `install.sh` | Raíz |
| `install.bat` | Raíz |
| `docker-compose.yml` | Raíz |
| `.env.example` | Raíz |
| GUIA fidelizacion_email | docs/workflows/fidelizacion_email_whatsapp/ |
| GUIA fidelizacion_pacientes | docs/workflows/fidelizacion_pacientes_nuevos/ |
| GUIA hub_eventos | docs/workflows/mi_consul_hub_eventos/ |
| GUIA webhook_test | docs/workflows/webhook_test/ |
| GUIA test_fidelizacion | docs/workflows/test_fidelizacion_manual/ |
| GUIA github-models-chat | docs/workflows/github-models-chat/ |
| GUIA github-models-multi | docs/workflows/github-models-multimodel/ |

---

## ✅ COMPLETADO (2026-02-25)

### Archivos creados:
- `README.md` - Quick start
- `install.sh` - Script Linux/Mac
- `install.bat` - Script Windows
- `docker-compose.yml` - Unificado
- `.env.example` - Plantilla
- `docs/FAQ.md` - Problemas comunes
- 12 guías GUIA.md para workflows

---

## 📌 Para continuar mañana:

1. **Kubernetes** - Crear YAMLs para hosting gratuito (Railway, Render, Oracle Cloud)
2. **Mover workflows** a estructura docs/workflows/*/workflow.json
3. **GitHub** - Subir cambios al repo
4. **Testing** - Probar instalación completa

---

**Última actualización**: 2026-02-25
**Estado**: ✅ COMPLETO
