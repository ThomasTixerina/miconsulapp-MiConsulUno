# ⚙️ Configurar MiConsulApp por Primera Vez

> **MiConsulApp - Tu Consultorio Digital**
> 
> En esta guía vas a extraer el archivo descargado y configurar MiConsulApp para que funcione en tu computadora.
> 
> ⏱️ **Tiempo estimado:** 10-15 minutos

---

## 📋 Antes de Comenzar

### Qué vas a lograr

```
┌─────────────────────────────────────────────────────────────┐
│  ANTES                          DESPUÉS                     │
│                                                             │
│  📄 miconsulapp.zip        →    🖥️ MiConsulApp funcionando│
│  (archivo comprimido)            en localhost:8000        │
└─────────────────────────────────────────────────────────────┘
```

### Lo que necesitas tener

- ✅ Docker Desktop instalado y funcionando (icono verde)
- ✅ Archivo ZIP de MiConsulApp descargado
- ✅ Conexión a Internet (para descargar las imágenes)

---

## 📂 Paso 1: Extraer el Archivo ZIP

### Windows 10/11

#### Método 1: Con el Explorador de Archivos

1. Abre el **Explorador de Archivos** (icono de carpeta en la barra de tareas)
2. Ve a **Descargas** (o donde guardaste el archivo)

```
📂 Este equipo > Descargas
   ├── 📄 Docker Desktop Installer.exe
   ├── 📄 miconsulapp-main.zip     ←
   └── 📄 ...
```

3. Haz **clic derecho** sobre `miconsulapp-main.zip`
4. Selecciona **"Extraer todo..."**

```
┌─────────────────────────────────────────────────────────────┐
│  clic derecho                                               │
│  ┌─────────────────────────────────────────────────────┐   │
│  │  📄 Abrir                                           │   │
│  │  📄 Extraer todo...          ← SELECCIONA ESTE    │   │
│  │  📄 Comprimir en zip...                           │   │
│  │  🔗 Crear acceso directo                          │   │
│  │  🗑️ Eliminar                                      │   │
│  └─────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
```

#### Método 2: Arrastrar y Soltar

1. Crea una carpeta llamada `MiConsulApp` en tu escritorio
2. Abre esa carpeta
3. Arrastra el archivo ZIP desde Descargas y suéltalo ahí

---

## 📁 Paso 2: Mover a una Ubicación Fija

### Ubicación Recomendada

Crea una carpeta en el disco C (o donde prefieras):

```
C:\
└── MiConsulApp\           ← Nueva carpeta
    └── miconsulapp-main\  ← Archivos extraídos
```

### Cómo crear la carpeta

1. Haz clic derecho en el escritorio o en una carpeta vacía
2. Selecciona **"Nuevo"** → **"Carpeta"**
3. Escribe el nombre: `MiConsulApp`

```
┌─────────────────────────────────────────────────────────────┐
│  clic derecho > Nuevo > Carpeta                            │
│                                                             │
│  📂 Nueva Carpeta                                        │
│  └─────────────────────────────────────────────────────┘   │
│         ↑                                                  │
│         └── Escribe: MiConsulApp                           │
└─────────────────────────────────────────────────────────────┘
```

### Mover los archivos

1. Entra a la carpeta `miconsulapp-main` (los archivos extraídos)
2. Selecciona **todos los archivos** (Ctrl + A)
3. Cóplialos (Ctrl + C)
4. Pégalos en tu nueva carpeta `C:\MiConsulApp`

```
C:\MiConsulApp\
├── 📄 README.md
├── 🐳 docker-compose.yml
├── 📝 Dockerfile
├── 📁 app\
├── 📁 db_build\
└── 📁 scripts\
```

---

## ⚙️ Paso 3: Configurar las Variables de Entorno

### ¿Qué son las variables de entorno?

Son como **configuración** que MiConsulApp necesita para funcionar:
- Nombre de tu base de datos
- Contraseñas
- Puertos

### Paso 3.1: Copiar el archivo de configuración

1. Entra a la carpeta `C:\MiConsulApp`
2. Busca el archivo `.env.example`
3. Haz **clic derecho** → **Copiar**
4. Haz **clic derecho** → **Pegar**
5. Renombra el archivo pegado a `.env`

```
📂 C:\MiConsulApp
   ├── 📄 .env.example        ← Copia este archivo
   ├── 📄 .env               ← Y renómbralo así
   ├── 🐳 docker-compose.yml
   └── ...
```

### Paso 3.2: Editar el archivo .env

1. Haz **clic derecho** en `.env`
2. Selecciona **"Abrir con"** → **"Bloc de notas"**

```
┌─────────────────────────────────────────────────────────────┐
│  📄 .env                                                    │
├─────────────────────────────────────────────────────────────┤
│  # MiConsulApp Configuration                               │
│                                                             │
│  MYSQL_ROOT_PASSWORD=RootPass2024!     ← Contraseña root  │
│  MYSQL_DATABASE=miconsul_uno           ← Nombre de tu DB  │
│  MYSQL_USER=miconsul_uno               ← Usuario           │
│  MYSQL_PASSWORD=MysqlPass2024!        ← Tu contraseña    │
│                                                             │
│  SITE_URL=http://localhost:8000       ← URL de acceso     │
└─────────────────────────────────────────────────────────────┘
```

### Paso 3.3: Cambiar las contraseñas (Importante!)

**⚠️ SEGURIDAD: Cambia las contraseñas por defecto**

| Campo | Valor Recomendado | Ejemplo |
|-------|------------------|---------|
| `MYSQL_ROOT_PASSWORD` | Una contraseña segura | `MiConsul2024!` |
| `MYSQL_PASSWORD` | Otra contraseña | `Dental123@` |
| `MYSQL_USER` | Tu nombre de usuario | `admin` |

⚠️ **No uses estas contraseñas en producción:**
- `RootPass2024!`
- `MysqlPass2024!`
- `password`
- `123456`

---

## ▶️ Paso 4: Ejecutar MiConsulApp

### Método 1: Con Docker Desktop (Gráfico)

1. Abre **Docker Desktop**
2. Busca la carpeta `C:\MiConsulApp` en el Explorador
3. Selecciona el archivo `docker-compose.yml`
4. Haz **clic derecho** → **Abrir con** → **Docker Desktop**

```
📂 C:\MiConsulApp\
   ├── 🐳 docker-compose.yml     ← Clic derecho > Abrir con
   ├── 📄 .env                   ← Docker Desktop
   └── ...
```

### Método 2: Con PowerShell (Línea de comandos)

#### Paso 4.1: Abrir PowerShell

1. Haz clic en el **menú Inicio**
2. Escribe: `PowerShell`
3. Selecciona **"Windows PowerShell"**

```
🔍 Escribe aquí para buscar...
┌─────────────────────────────────────────────────────────────┐
│   📟 Windows PowerShell                                    │
│   📟 Windows PowerShell (x86)                             │
└─────────────────────────────────────────────────────────────┘
```

#### Paso 4.2: Ir a la carpeta de MiConsulApp

Escribe este comando y presiona **Enter**:

```powershell
cd C:\MiConsulApp
```

#### Paso 4.3: Ejecutar Docker Compose

Escribe este comando y presiona **Enter**:

```powershell
docker-compose up -d
```

Verás algo como:

```
PS C:\MiConsulApp> docker-compose up -d
[+] Running 2/2
 ✔ Container miconsul-mysql    Started
 ✔ Container miconsul-app      Started
```

⏱️ **La primera vez toma 3-5 minutos** (descarga las imágenes)

---

## 🌐 Paso 5: Acceder a MiConsulApp

### Abrir en el navegador

1. Abre tu navegador (Chrome, Edge, Firefox)
2. En la barra de direcciones, escribe: `http://localhost:8000`
3. Presiona **Enter**

```
┌─────────────────────────────────────────────────────────────┐
│  🌐 http://localhost:8000                                  │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│   ┌─────────────────────────────────────────────────────┐ │
│   │                                                      │ │
│   │           🦷 MiConsulApp                            │ │
│   │                                                      │ │
│   │           Tu Consultorio Digital                   │ │
│   │                                                      │ │
│   │    [Usuario: admin]    [Contraseña: ******]         │ │
│   │                                                      │ │
│   │                   [Entrar]                          │ │
│   │                                                      │ │
│   └─────────────────────────────────────────────────────┘ │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### Credenciales por Defecto

| Campo | Valor |
|-------|-------|
| **Usuario** | `admin` |
| **Contraseña** | `admin` |

⚠️ **Cambia esta contraseña después del primer ingreso!**

---

## ✅ Checklist de Verificación

- [ ] Extraje el archivo ZIP
- [ ] Copié `.env.example` a `.env`
- [ ] Edité las contraseñas en `.env`
- [ ] Ejecuté `docker-compose up -d`
- [ ] Docker muestra los contenedores funcionando
- [ ] Puedo acceder a `http://localhost:8000`
- [ ] El login funciona con admin/admin

---

## ❓ Problemas Comunes

### ❌ "docker-compose no se reconoce"

| Causa | Solución |
|-------|----------|
| Docker Desktop no está abierto | Abre Docker Desktop primero |
| No está en el PATH | Abre PowerShell desde el menú de Docker |

### ❌ "Error al conectar con la base de datos"

| Causa | Solución |
|-------|----------|
| MySQL no ha iniciado | Espera 30 segundos y reintenta |
| Contraseña incorrecta | Verifica el archivo `.env` |

### ❌ "Puerto 8000 en uso"

| Causa | Solución |
|-------|----------|
| Otra aplicación usa el puerto | Cambia el puerto en docker-compose.yml |

---

## 🎉 ¡Felicidades!

**MiConsulApp está funcionando en tu computadora**

```
┌─────────────────────────────────────────────────────────────┐
│                                                             │
│   🦷 MiConsulApp - Tu Consultorio Digital                │
│                                                             │
│   ✅ ¡Instalación completada!                              │
│                                                             │
│   📍 http://localhost:8000                                │
│   👤 Usuario: admin                                        │
│   🔑 Contraseña: admin                                    │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

---

## ➡️ Próximo Paso

Ahora aprende a usar MiConsul:

**[Ir a: 04_USAR_MICONSULAPP.md →](04_USAR_MICONSULAPP.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
