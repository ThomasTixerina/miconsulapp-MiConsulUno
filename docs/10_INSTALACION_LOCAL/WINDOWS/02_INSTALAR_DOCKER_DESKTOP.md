# 🐳 Cómo Instalar Docker Desktop (Windows)

> **MiConsulApp - Tu Consultorio Digital**
> 
> Docker es el programa que permite ejecutar MiConsulApp en tu computadora sin instalar PHP, MySQL y Apache por separado.
> 
> ⏱️ **Tiempo estimado:** 20-30 minutos

---

## 📋 Antes de Comenzar

### ¿Qué es Docker Desktop?
Docker Desktop es un programa que crea "contenedores" donde viven las aplicaciones. Es como tener computadoras virtuales pequeñas dentro de tu PC.

```
┌─────────────────────────────────────────────────────────────┐
│              TU COMPUTADORA CON DOCKER                      │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │  🐳 DOCKER DESKTOP (El programa que instalas)       │   │
│  │                                                      │   │
│  │  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  │   │
│  │  │ 📦 Contenedor│  │ 📦 Contenedor│  │ 📦 Contenedor│  │   │
│  │  │ MiConsulApp │  │    MySQL    │  │    n8n     │  │   │
│  │  └─────────────┘  └─────────────┘  └─────────────┘  │   │
│  │                                                      │   │
│  └─────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
```

### Requisitos del Sistema

| Requisito | Mínimo | Recomendado |
|------------|--------|-------------|
| **Sistema Operativo** | Windows 10/11 Pro | Windows 11 |
| **Memoria RAM** | 4 GB | 8 GB o más |
| **Espacio en disco** | 10 GB libres | 20 GB libres |
| **Procesador** | 64 bits | Intel o AMD moderno |

### ⚠️ Nota Importante sobre Windows Home

| Versión de Windows | ¿Docker Desktop funciona? |
|--------------------|---------------------------|
| **Windows 11 Home** | ✅ Sí (desde 2022) |
| **Windows 10 Home** | ⚠️ Solo con WSL2 |
| **Windows 10/11 Pro** | ✅ Sí, sin problemas |

---

## 📥 Paso 1: Descargar Docker Desktop

### Método 1: Descarga Directa (Recomendado)

1. Abre tu navegador (Chrome, Edge, Firefox)
2. Ve a: `https://www.docker.com/products/docker-desktop/`
3. Haz clic en **"Download for Windows"**

```
┌─────────────────────────────────────────────────────────────┐
│  🐳 Docker Desktop                                         │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │                                                      │   │
│  │           Download for Windows                      │   │
│  │           ⬇️                                         │   │
│  │                                                      │   │
│  └─────────────────────────────────────────────────────┘   │
│                                                             │
│  Requirements: Windows 10 64-bit: Pro, Enterprise,         │
│  or Education (Build 19044 or later)                       │
└─────────────────────────────────────────────────────────────┘
```

### Método 2: Con Chocolatey (Avanzado)

Si tienes Chocolatey instalado, escribe en PowerShell:

```powershell
choco install docker-desktop
```

---

## ⚙️ Paso 2: Instalar Docker Desktop

### Paso 2.1: Ejecutar el instalador

1. Ve a tu carpeta de **Descargas**
2. Busca el archivo `Docker Desktop Installer.exe`
3. Haz **doble clic** para ejecutar

```
📂 Descargas
   ├── 📄 Docker Desktop Installer.exe  ← Doble clic aquí
   ├── 📄 miconsulapp-main.zip
   └── 📄 ...
```

### Paso 2.2: Pantalla de Bienvenida

1. Verás una pantalla de Docker
2. Haz clic en **"OK"** o **"Aceptar"**

```
┌─────────────────────────────────────────────────────────────┐
│                    Docker Desktop Setup                      │
│                                                             │
│   🐳  Docker Desktop                                        │
│                                                             │
│        Welcome to Docker Desktop Setup                      │
│                                                             │
│              [ OK ]                                         │
└─────────────────────────────────────────────────────────────┘
```

### Paso 2.3: Configuración de Instalación

**Recomendado: Deja las opciones por defecto**

```
┌─────────────────────────────────────────────────────────────┐
│                    Docker Desktop Setup                      │
│                                                             │
│   ☑️ Use WSL 2 instead of Hyper-V (recommended)            │
│   ☐ Add shortcut to desktop                                │
│   ☐ Save installation credentials                         │
│   ☑️ Use Windows containers (no needed for us)             │
│                                                             │
│   [Install]                          [Cancel]               │
└─────────────────────────────────────────────────────────────┘
```

### Paso 2.4: Esperar la Instalación

Verás una barra de progreso:

```
┌─────────────────────────────────────────────────────────────┐
│                    Docker Desktop Setup                      │
│                                                             │
│   Installing Docker Desktop...                              │
│                                                             │
│   ████████████████████░░░░░░░░░░░░░░░░░░░ 75%              │
│                                                             │
│   Por favor espera...                                       │
└─────────────────────────────────────────────────────────────┘
```

⏱️ **Esto toma entre 2-5 minutos**

### Paso 2.5: Instalación Completada

Cuando termine, verás:

```
┌─────────────────────────────────────────────────────────────┐
│                    Docker Desktop Setup                      │
│                                                             │
│   ✅ Docker Desktop has been installed successfully!        │
│                                                             │
│              [Close]                                        │
└─────────────────────────────────────────────────────────────┘
```

Haz clic en **"Close"**

---

## ▶️ Paso 3: Iniciar Docker Desktop

### Paso 3.1: Buscar Docker

1. Haz clic en el **menú Inicio** (logo de Windows)
2. Escribe: `Docker`
3. Selecciona **"Docker Desktop"**

```
🔍 Escribe aquí para buscar...
┌─────────────────────────────────────────────────────────────┐
│   🐳 Docker Desktop                                         │
│   📄 Docker Desktop Installer                              │
└─────────────────────────────────────────────────────────────┘
```

### Paso 3.2: Primera Ejecución

1. Verás el ícono de Docker en tu escritorio o en la barra de tareas
2. Puede pedirte **reiniciar** la computadora
3. Si pide reiniciar, hazlo y vuelve a abrir Docker

```
┌─────────────────────────────────────────────────────────────┐
│  🐳 Docker Desktop está iniciando...                        │
│                                                             │
│  Por favor espera...                                        │
└─────────────────────────────────────────────────────────────┘
```

### Paso 3.3: Verificar que está funcionando

1. Verás el ícono de Docker en la **barra de tareas** (abajo a la derecha)
2. Si tiene una **marca verde**, ¡está funcionando! ✅

```
┌─────────────────────────────────────────────────────────────┐
│  Barra de tareas (abajo)                                    │
│                                                             │
│  🖥️  🔍 📁 🐳 ✅  🌐  🔔                                   │
│              │                                              │
│              └── Docker ejecutándose                         │
└─────────────────────────────────────────────────────────────┘
```

---

## 🔧 Paso 4: Configuración Adicional (Opcional)

### Habilitar WSL2 (si no se habilitó solo)

Si tienes Windows 10 Home o la instalación no funcionó:

1. Abre **PowerShell como Administrador**
2. Copia y pega este comando:

```powershell
wsl --install
```

3. Reinicia tu computadora
4. Vuelve a abrir Docker Desktop

### Asignar más memoria a Docker (Recomendado)

Si tienes 8GB o más de RAM:

1. Haz clic derecho en el ícono de Docker
2. Selecciona **"Settings"**
3. Ve a **"Resources"** → **"Memory"**
4. Cambia a **"4 GB"** o más

```
┌─────────────────────────────────────────────────────────────┐
│  Docker Desktop > Settings > Resources > Memory             │
│                                                             │
│  Memory Limit: [==========4 GB==========] ← Mover a 4GB    │
│                                                             │
│  [Apply & Restart]                                          │
└─────────────────────────────────────────────────────────────┘
```

---

## ✅ Checklist de Verificación

- [ ] Docker Desktop se descargó correctamente
- [ ] La instalación terminó sin errores
- [ ] Docker Desktop se abre sin problemas
- [ ] El ícono tiene marca verde (funcionando)
- [ ] No hubo errores al iniciar

---

## ❓ Problemas Comunes

### ❌ "Docker Desktop no puede iniciar"

| Causa | Solución |
|-------|----------|
| Virtualización deshabilitada | Reinicia, entra a BIOS y habilita "Intel VT-x" |
| WSL2 no instalado | Ejecuta `wsl --install` en PowerShell |
| Necesita reinicio | Reinicia la computadora |

### ❌ "Error: WSL 2 installation is incomplete"

```powershell
# En PowerShell como Administrador:
wsl --install
# Reinicia la computadora
```

### ❌ "Cannot enable Hyper-V"

Solo necesitas WSL2, no Hyper-V. Desmarca esa opción en la instalación.

---

## ➡️ Próximo Paso

Docker está instalado. Ahora vamos a configurar MiConsul:

**[Ir a: 03_CONFIGURAR_PRIMER_EJECUCION.md →](03_CONFIGURAR_PRIMER_EJECUCION.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
