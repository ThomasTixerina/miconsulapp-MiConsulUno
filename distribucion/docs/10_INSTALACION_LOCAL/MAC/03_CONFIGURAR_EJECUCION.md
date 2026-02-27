# ⚙️ Configurar y Ejecutar MiConsul en Mac

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te enseñará a configurar MiConsul en tu Mac y ponerlo a funcionar.
> 
> ⏱️ **Tiempo estimado:** 15-20 minutos (más descarga de imágenes)

---

## 📋 Antes de Comenzar

### Qué vas a lograr

```
┌─────────────────────────────────────────────────────────────┐
│  ANTES                          DESPUÉS                     │
│                                                             │
│  📁 Archivos en carpeta      →    🖥️ MiConsul funcionando  │
│                                    en localhost:8000       │
│                                          +                 │
│                                    n8n en localhost:5678    │
└─────────────────────────────────────────────────────────────┘
```

### Lo que necesitas

- ✅ Docker Desktop instalado y corriendo
- ✅ Archivos de MiConsul en Documents/MiConsulApp

---

## 📂 Paso 1: Preparar Archivos

### Verificar ubicación

1. Abre **Finder**
2. Ve a **Documents/MiConsulApp**
3. Deberías ver:

```
📁 Documents/MiConsulApp/
    ├── 📄 README.md
    ├── 📄 docker-compose.yml
    ├── 📄 .env.example
    ├── 📄 install.sh
    ├── 📄 install.bat
    ├── 📁 MiConsulUno/
    ├── 📁 n8n-docker-v2/
    └── 📁 docs/
```

### Si estás en la carpeta correcta, continúa

Si tienes una subcarpeta (miconsul-installer), entra a ella:

```bash
cd ~/Documents/MiConsulApp/miconsul-installer
```

---

## ⚙️ Paso 2: Configurar Variables de Entorno

### ¿Qué son las variables de entorno?

Son configuraciones que MiConsul necesita para funcionar:
- Contraseñas de base de datos
- Puertos de acceso
- Nombre de tu clínica

### Copiar archivo de configuración

1. Abre **Finder** → **Documents** → **MiConsulApp**
2. Busca `.env.example`
3. **Copia** el archivo (Cmd + C)
4. **Pega** (Cmd + V)
5. **Renombra** la copia a `.env`

```
📁 MiConsulApp/
    ├── 📄 .env.example      ← Copia este
    ├── 📄 .env             ← Y renombra así
    └── ...
```

### Editar el archivo .env

1. **Doble clic** en `.env`
2. Se abrirá en **TextEdit** (o tu editor preferido)
3. Edita las configuraciones importantes:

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

4. **Guarda** el archivo (Cmd + S)
5. **Cierra** el editor

---

## ▶️ Paso 3: Ejecutar Instalación

### Abrir Terminal

1. Cmd + Espacio
2. Escribe: `Terminal`
3. Presiona **Enter**

### Ir a la carpeta

```bash
cd ~/Documents/MiConsulApp
```

### Método A: Con script (Recomendado)

```bash
# Dar permisos
chmod +x install.sh

# Ejecutar
./install.sh
```

El script te preguntará:

```
🎉 INSTALACIÓN MiConsul - macOS
================================

📋 Nombre de tu clínica: Mi Consultorio Dental
📧 Tu email: tucorreo@email.com
🔢 Puerto para MiConsul [8000]: 
🔢 Puerto para n8n [5678]: 

✅ Configuración guardada en .env

🚀 Iniciando contenedores...
```

### Método B: Manual con Docker Compose

```bash
# Iniciar todos los servicios
docker compose up -d
```

### Esperar descarga de imágenes

La primera vez puede tomar **5-15 minutos**:

```
[+] Running 10/10
 ⠿ db7a8c9d1e2a Pull complete                                  500MB
 ⠿ 8f2a1b3c4d5e Pull complete                                  200MB
 ⠿ 9a3b4c5d6e7f Pull complete                                  150MB
```

⏳ **Ten paciencia, ¡es normal que tarde!** 

---

## ✅ Paso 4: Verificar Servicios

### Ver contenedores en ejecución

En Terminal:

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

### Ver en Docker Desktop

1. Clic en ícono Docker en menú
2. **Containers** debe mostrar los 5 servicios

---

## 🌐 Paso 5: Acceder a MiConsul

### Abrir en navegador

1. Abre **Safari** (o Chrome)
2. Escribe: `http://localhost:8000`
3. Presiona **Enter**

### Credenciales por defecto

| Campo | Valor |
|-------|-------|
| **Usuario** | `admin` |
| **Contraseña** | `admin` |

**⚠️ CAMBIA LA CONTRASEÑA inmediatamente**

---

## 🌐 Paso 6: Acceder a n8n

### Abrir en navegador

1. Ve a: `http://localhost:5678`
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

## ✅ Checklist

- [ ] Copié .env.example a .env
- [ ] Edité las contraseñas en .env
- [ ] Ejecuté install.sh o docker compose up -d
- [ ] `docker ps` muestra 5 contenedores
- [ ] http://localhost:8000 funciona
- [ ] http://localhost:5678 funciona

---

## ❓ Problemas Comunes

### "Port already in use"

| Causa | Solución |
|-------|----------|
| Puerto 8000 usado | Cambia APP_PORT=8001 en .env |

### "Cannot connect to Docker"

| Causa | Solución |
|-------|----------|
| Docker no iniciado | Abre Docker Desktop |

### "Access denied" en MySQL

| Causa | Solución |
|-------|----------|
| Contraseña incorrecta | Verifica MYSQL_PASSWORD en .env |

### Docker muy lento en Mac M1/M2/M3

**Solución:**

1. Docker → Settings → General
2. ☑️ **Use Rosetta for x86/amd64 emulation**

---

## ⏭️ Próximo Paso

Ahora aprende a usar las aplicaciones:

**[Ir a: 04_USAR_APPS.md →](04_USAR_APPS.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
