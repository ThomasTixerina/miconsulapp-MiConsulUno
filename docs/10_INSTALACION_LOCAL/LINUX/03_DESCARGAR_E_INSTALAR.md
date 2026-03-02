# 📥 Descargar e Instalar MiConsul en Linux

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te enseñará a descargar MiConsul desde GitHub y configurarlo en tu sistema Linux.
> 
> ⏱️ **Tiempo estimado:** 15-20 minutos (más descarga de imágenes)

---

## 📋 Antes de Comenzar

### Qué vas a lograr

```
┌─────────────────────────────────────────────────────────────┐
│  ANTES                          DESPUÉS                     │
│                                                             │
│  💾 Repositorio en GitHub    →    🖥️ MiConsul funcionando  │
│  (código fuente)                     en localhost:8000       │
│                                           +                 │
│                                     n8n en localhost:5678    │
└─────────────────────────────────────────────────────────────┘
```

### Lo que necesitas

- ✅ Docker instalado (guía anterior completada)
- ✅ Conexión a Internet
- ✅ Cuenta GitHub (opcional, para contribuir)

---

## 📦 Paso 1: Descargar Repositorio

### Opción A: Clonar con Git (Recomendado)

Si tienes Git instalado:

```bash
# Ir a tu carpeta home
cd ~

# Clonar el repositorio
git clone https://github.com/ThomasTixerina/miconsul-installer.git MiConsulApp

# Entrar a la carpeta
cd MiConsulApp
```

### Opción B: Descargar ZIP

Si prefieres no usar Git:

```bash
# Ir a carpeta
cd ~

# Descargar ZIP
wget https://github.com/ThomasTixerina/miconsul-installer/archive/main.zip

# Extraer
unzip main.zip

# Renombrar carpeta
mv miconsul-installer-main MiConsulApp

# Entrar
cd MiConsulApp
```

### Verificar archivos

```bash
# Listar contenido
ls -la
```

Deberías ver:

```
drwxr-xr-x  1 usuario usuario  4096 Feb 26 10:00 .
drwxr-xr-x  1 usuario usuario  4096 Feb 26 10:00 ..
-rw-r--r--  1 usuario usuario  1437 Feb 26 10:00 README.md
-rw-r--r--  1 usuario usuario   256 Feb 26 10:00 docker-compose.yml
-rw-r--r--  1 usuario usuario   512 Feb 26 10:00 install.sh
-rw-r--r--  1 usuario usuario   256 Feb 26 10:00 .env.example
drwxr-xr-x  1 usuario usuario  4096 Feb 26 10:00 MiConsulUno/
drwxr-xr-x  1 usuario usuario  4096 Feb 26 10:00 n8n-docker-v2/
```

---

## ⚙️ Paso 2: Configurar Variables de Entorno

### ¿Qué son las variables de entorno?

Son configuraciones que MiConsul necesita para funcionar:
- Contraseñas de base de datos
- Puertos de acceso
- Nombre de tu clínica

### Copiar archivo de configuración

```bash
# Copiar ejemplo
cp .env.example .env
```

### Editar el archivo .env

```bash
# Abrir con nano (editor de texto)
nano .env
```

### Configuraciones importantes

Edita estas líneas:

```env
# =============================================
# MiConsul - Configuración
# =============================================

# ----- Identificación de tu Clínica -----
CLINIC_NAME=Mi Consultorio Dental
EMAIL=tucorreo@email.com

# ----- Puertos -----
APP_PORT=8000
N8N_PORT=5678

# ----- MySQL -----
MYSQL_ROOT_PASSWORD=RootSegura2024!
MYSQL_DATABASE=miconsul_uno
MYSQL_USER=miconsul_uno
MYSQL_PASSWORD=PasswordSegura2024!

# ----- n8n -----
N8N_BASIC_AUTH_ACTIVE=true
N8N_BASIC_AUTH_USER=tucorreo@email.com
N8N_BASIC_AUTH_PASSWORD=PasswordN8n2024!

# ----- PostgreSQL (n8n) -----
POSTGRES_DB=n8n
POSTGRES_USER=n8n
POSTGRES_PASSWORD=PasswordPostgres2024!

# ----- Redis -----
REDIS_PASSWORD=PasswordRedis2024!

# ----- App Secret -----
APP_SECRET_KEY=ClaveSecreta2024!
```

**⚠️ IMPORTANTE:** Cambia todas las contraseñas por otras seguras.

### Guardar y salir

1. Presiona **Ctrl + O** (escribir)
2. Presiona **Enter** (confirmar)
3. Presiona **Ctrl + X** (salir)

---

## 🎬 Paso 3: Ejecutar Instalación

### Método A: Con script interactivo (Recomendado)

```bash
# Dar permisos de ejecución
chmod +x install.sh

# Ejecutar
./install.sh
```

El script te preguntará:

```
🎉 INSTALACIÓN MiConsul - Linux
================================

📋 Nombre de tu clínica: Mi Consultorio Dental
📧 Tu email: tucorreo@email.com
🔢 Puerto para MiConsul [8000]: 
🔢 Puerto para n8n [5678]: 

✅ Configuración guardada en .env

🚀 Iniciando contenedores...
```

### Método B: Manual (docker compose)

```bash
# Iniciar todos los servicios
docker compose up -d
```

### Esperar a que descargue imágenes

La primera vez puede tomar **5-15 minutos** dependiendo de tu internet:

```
[+] Running 10/10
 ⠿ db7a8c9d1e2a Pull complete                                  500MB
 ⠿ 8f2a1b3c4d5e Pull complete                                  200MB
 ⠿ 9a3b4c5d6e7f Pull complete                                  150MB
```

---

## ✅ Paso 4: Verificar Servicios

### Ver contenedores en ejecución

```bash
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

### Ver logs (opcional)

```bash
# Ver logs de MiConsul
docker logs miconsul-app

# Ver logs de n8n
docker logs n8n
```

---

## 🌐 Paso 5: Acceder a MiConsul

### Abrir en navegador

1. Abre tu navegador (Firefox, Chrome, etc.)
2. Escribe: `http://localhost:8000`
3. Presiona **Enter**

### Credenciales por defecto

| Campo | Valor |
|-------|-------|
| **Usuario** | `admin` |
| **Contraseña** | `admin` |

**⚠️ CAMBIA LA CONTRASEÑA inmediatamente después de entrar**

---

## 🌐 Paso 6: Acceder a n8n

### Abrir en navegador

1. Escribe: `http://localhost:5678`
2. Presiona **Enter**

### Configurar cuenta

La primera vez te pedirá:

1. **Email**: El que configuraste en .env
2. **Password**: El que configuraste en N8N_BASIC_AUTH_PASSWORD

---

## 📊 Servicios Disponibles

| Servicio | URL Local | Descripción |
|----------|-----------|-------------|
| **MiConsul** | http://localhost:8000 | App de gestión |
| **n8n** | http://localhost:5678 | Automatizaciones |
| **MySQL** | localhost:3306 | Base de datos |
| **PostgreSQL** | localhost:5432 | Base de datos n8n |
| **Redis** | localhost:6379 | Cache/Colas |

---

## ✅ Checklist de Verificación

- [ ] Descargué/cloné el repositorio
- [ ] Copié .env.example a .env
- [ ] Edité las contraseñas en .env
- [ ] Ejecuté install.sh o docker compose up -d
- [ ] `docker ps` muestra 5 contenedores
- [ ] http://localhost:8000 funciona
- [ ] http://localhost:5678 funciona

---

## ❓ Problemas Comunes

### ❌ "Error pulling image"

| Causa | Solución |
|-------|----------|
| Internet lento | Espera más tiempo |
| Error de red | Verifica conexión: `ping google.com` |

### ❌ "Port already in use"

| Causa | Solución |
|-------|----------|
| Puerto 8000 usado | Cambia APP_PORT=8001 en .env |

### ❌ "Cannot connect to the Docker daemon"

| Causa | Solución |
|-------|----------|
| Docker no iniciado | `sudo systemctl start docker` |

### ❌ "Access denied for user"

| Causa | Solución |
|-------|----------|
| Contraseña incorrecta | Verifica MYSQL_PASSWORD en .env |

---

## ➡️ Próximo Paso

Ahora aprende a usar y mantener MiConsul:

**[Ir a: 04_USAR_Y_MANTENER.md →](04_USAR_Y_MANTENER.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
