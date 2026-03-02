# 🚀 Instalar MiConsul en el Servidor

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te enseñará a instalar MiConsul y n8n en tu servidor VPS.
> 
> ⏱️ **Tiempo estimado:** 20-30 minutos

---

## 📋 Antes de Comenzar

Asegúrate de tener:
- ✅ Docker instalado en el servidor
- ✅ Dominio configurado (opcional)
- ✅ Acceso SSH al servidor

---

## 👤 Paso 1: Crear Usuario para MiConsul

```bash
# Crear usuario
sudo adduser miconsul

# Añadir al grupo docker
sudo usermod -aG docker miconsul

# Dar permisos sudo (opcional)
sudo usermod -aG sudo miconsul
```

---

## 📁 Paso 2: Preparar Directorio

```bash
# Cambiar al usuario miconsul
su - miconsul

# Crear directorio
mkdir -p /opt/miconsul
cd /opt/miconsul
```

---

## 📥 Paso 3: Descargar MiConsul

### Opción A: Clonar con Git

```bash
# Clonar repositorio
git clone https://github.com/ThomasTixerina/miconsul-installer.git .

# Si está vacío, descarga el ZIP
cd ..
rm -rf miconsul
wget https://github.com/ThomasTixerina/miconsul-installer/archive/main.zip
unzip main.zip
mv miconsul-installer-main miconsul
cd miconsul
```

### Verificar archivos

```bash
ls -la
```

Deberías ver:
```
docker-compose.yml
.env.example
install.sh
MiConsulUno/
n8n-docker-v2/
```

---

## ⚙️ Paso 4: Configurar Variables de Entorno

```bash
# Copiar archivo de configuración
cp .env.example .env

# Editar
nano .env
```

### Configuración importante

```env
# =============================================
# MiConsul - Producción
# =============================================

# ----- Identificación -----
CLINIC_NAME=Mi Consultorio Dental
EMAIL=tucorreo@email.com

# ----- Puertos -----
APP_PORT=8000
N8N_PORT=5678

# ----- Dominio -----
DOMAIN=tudental.com
APP_URL=https://app.tudental.com
N8N_URL=https://n8n.tudental.com

# ----- MySQL -----
MYSQL_ROOT_PASSWORD=RootSegura2024!
MYSQL_DATABASE=miconsul_uno
MYSQL_USER=miconsul_uno
MYSQL_PASSWORD=PasswordSegura2024!

# ----- n8n -----
N8N_BASIC_AUTH_ACTIVE=true
N8N_BASIC_AUTH_USER=tucorreo@email.com
N8N_BASIC_AUTH_PASSWORD=PasswordN8n2024!
N8N_PROTOCOL=https
WEBHOOK_URL=https://n8n.tudental.com

# ----- PostgreSQL -----
POSTGRES_DB=n8n
POSTGRES_USER=n8n
POSTGRES_PASSWORD=PasswordPostgres2024!

# ----- Redis -----
REDIS_PASSWORD=PasswordRedis2024!

# ----- App Secret -----
APP_SECRET_KEY=ClaveSecreta2024!

# ----- Configuración Extra -----
NODE_ENV=production
```

Guarda con Ctrl+O, Enter, Ctrl+X.

---

## ▶️ Paso 5: Ejecutar Instalación

```bash
# Dar permisos al script
chmod +x install.sh

# Ejecutar
./install.sh
```

### O manualmente

```bash
# Iniciar servicios
docker compose up -d
```

---

## ⏳ Paso 6: Esperar a que Inicien los Servicios

```bash
# Ver estado
docker ps
```

Deberías ver 5 contenedores:

```
CONTAINER ID   IMAGE          STATUS          PORTS
a1b2c3d4e5f6   miconsul-app   Up 2 minutes   0.0.0.0:8000->80/tcp
f6e5d4c3b2a1   miconsul-db    Up 3 minutes   0.0.0.0:3306->3306/tcp
b2c3d4e5f6a1   n8n            Up 2 minutes   0.0.0.0:5678->5678/tcp
c3d4e5f6a1b2   n8n-postgres   Up 3 minutes   0.0.0.0:5432->5432/tcp
d4e5f6a1b2c3   redis          Up 3 minutes   0.0.0.0:6379->6379/tcp
```

---

## ✅ Paso 7: Verificar Funcionamiento

### Acceso local

```bash
# Probar MiConsul
curl http://localhost:8000

# Probar n8n
curl http://localhost:5678
```

### Acceso remoto (con dominio)

| Servicio | URL |
|----------|-----|
| **MiConsul** | https://app.tudental.com |
| **n8n** | https://n8n.tudental.com |

---

## 🔒 Paso 8: Configurar SSL/HTTPS

Si usas Cloudflare Tunnel, HTTPS ya está configurado automáticamente.

### Verificar certificado

1. Ve a **https://app.tudental.com**
2. Haz clic en el candado 🔒 en la barra del navegador
3. Debería decir "Conexión segura"

---

## 👤 Paso 9: Credenciales Iniciales

### MiConsul

| Campo | Valor |
|-------|-------|
| **Usuario** | `admin` |
| **Contraseña** | `admin` |

⚠️ **CAMBIAR INMEDIATAMENTE**

### n8n

| Campo | Valor |
|-------|-------|
| **Email** | El que configuraste en .env |
| **Password** | El que configuraste en N8N_BASIC_AUTH_PASSWORD |

---

## 📊 Servicios Disponibles

| Servicio | URL Local | URL Externa |
|----------|-----------|-------------|
| **MiConsul** | http://localhost:8000 | https://app.tudental.com |
| **n8n** | http://localhost:5678 | https://n8n.tudental.com |
| **MySQL** | localhost:3306 | - |
| **PostgreSQL** | localhost:5432 | - |

---

## ✅ Checklist

- [ ] Descargué MiConsul en el servidor
- [ ] Configuré .env para producción
- [ ] Ejecuté docker compose up -d
- [ ] 5 contenedores están corriendo
- [ ] Puedo acceder a MiConsul desde el navegador
- [ ] Puedo acceder a n8n desde el navegador

---

## ❓ Problemas Comunes

### "Access denied" en MySQL

| Causa | Solución |
|-------|----------|
| Contraseña incorrecta | Verifica MYSQL_PASSWORD en .env |

### Puerto en uso

| Causa | Solución |
|-------|----------|
| Puerto 8000 usado | Cambia APP_PORT=8001 en .env |

### No puedo acceder desde internet

| Causa | Solución |
|-------|----------|
| Cloudflare Tunnel no funciona | Ver logs: `docker logs cloudflared` |

---

## ⏭️ Próximo Paso

Ahora aprende a mantener tu servidor:

**[Ir a: 06_MANTENIMIENTO.md →](06_MANTENIMIENTO.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
