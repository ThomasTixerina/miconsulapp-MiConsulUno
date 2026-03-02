# 🎉 MiConsulUno - Sistema de Gestión Dental

**Sistema completo de gestión para consultorios dentales con automatización n8n**

---

## 🚀 Quick Start (5 minutos)

### Windows
```powershell
# 1. Descargar el repositorio
git clone https://github.com/MiConsulApp/MiConsulUno.git
cd MiConsulUno

# 2. Ejecutar instalación
install.bat
```

### Linux/Mac
```bash
# 1. Descargar el repositorio
git clone https://github.com/MiConsulApp/MiConsulUno.git
cd MiConsulUno

# 2. Ejecutar instalación
chmod +x install.sh
./install.sh
```

### Manual
```bash
# 1. Copiar configuración
cp .env.example .env

# 2. Editar .env con tus datos
notepad .env

# 3. Iniciar
docker compose up -d
```

Si ya tienes otros contenedores usando los puertos 8000/5678/3306/5432/6379, cambia esos valores en `.env`.

---

## 🌐 Accesos

| Servicio | URL Local | Credenciales |
|----------|-----------|--------------|
| **MiConsul** | http://localhost:8000 | Los que configures |
| **n8n** | http://localhost:5678 | Tu email + password |

Nota: si ya tienes otros contenedores usando esos puertos, ajusta `APP_PORT`, `N8N_PORT`, `MYSQL_PORT`, `POSTGRES_PORT`, `REDIS_PORT` en `.env` (ejemplo: `MYSQL_PORT=3307`, `POSTGRES_PORT=5433`, `REDIS_PORT=6380`).

---

## 📋 Requisitos

### Local
- Docker Desktop (Windows/Mac/Linux)
- 4GB RAM mínimo
- 20GB disco

### Producción
- Servidor Ubuntu 22.04+
- 4GB RAM
- Dominio (opcional)

---

## 📦 Qué incluye

### Servicios Core
- ✅ MiConsulUno (PHP + Apache)
- ✅ MySQL 5.7
- ✅ n8n (Workflow Engine)
- ✅ PostgreSQL (n8n metadata)
- ✅ Redis (Cache/Colas)

### Opcionales
- ☁️ Cloudflare Tunnel (dominio propio)
- 📱 WhatsApp (YCloud)
- 🤖 IA (Groq, GitHub, OpenRouter)

---

## 📚 Workflows Incluidos

| Workflow | Descripción |
|----------|-------------|
| Importar Pacientes | Importa pacientes desde Google Sheets |
| Importar Servicios | Importa servicios y precios |
| Fidelización | Envía mensajes a pacientes nuevos |
| Reporte Doctores | Reporte diario de operaciones |
| Notificaciones Caja | Alertas de tickets de caja |

Ver guías en `docs/workflows/*/GUIA.md`

---

## 🔧 Comandos Útiles

```bash
# Ver estado
docker compose ps

# Ver logs
docker compose logs -f

# Reiniciar
docker compose restart

# Detener
docker compose down

# Exponer n8n a internet (temporal)
docker compose --profile cloudflare-try up -d cloudflared-try

# Exponer n8n a internet (ngrok)
docker compose --profile ngrok up -d ngrok

# Exponer n8n a internet (Cloudflare Tunnel con token)
docker compose --profile cloudflare up -d cloudflared

# Actualizar
git pull
docker compose up -d
```

---

## 📖 Documentación

- [Guía de Instalación Local](docs/INSTALACION_LOCAL.md)
- [Guía de Instalación VPS](docs/INSTALACION_VPS.md)
- [FAQ - Problemas Comunes](docs/FAQ.md)
- [Guías de Workflows](docs/workflows/)

---

## 🆘 Soporte

1. Revisa el [FAQ](docs/FAQ.md)
2. Verifica los logs: `docker compose logs`
3. Consulta la documentación

---

## 📄 Licencia

MIT License - Libre para usar y modificar

---

**Versión**: 1.0.0
**Fecha**: 2026-02-25
