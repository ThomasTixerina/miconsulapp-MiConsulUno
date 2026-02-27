# 🐳 Instalar Docker Desktop en Mac

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te enseñará a instalar Docker Desktop en tu Mac, necesario para ejecutar MiConsul.
> 
> ⏱️ **Tiempo estimado:** 15-25 minutos

---

## 📋 ¿Qué es Docker Desktop?

Docker Desktop es una aplicación que permite ejecutar aplicaciones en "contenedores" separados. Es como tener una computadora virtual pequeña dentro de tu Mac.

```
┌─────────────────────────────────────────────────────────────┐
│                      TU MAC                                  │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │              🐳 DOCKER DESKTOP (App)                │   │
│  │                                                      │   │
│  │  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  │   │
│  │  │ 📦 Contenedor│  │ 📦 Contenedor│  │ 📦 Contenedor│  │   │
│  │  │ MiConsulApp │  │    MySQL    │  │    n8n     │  │   │
│  │  └─────────────┘  └─────────────┘  └─────────────┘  │   │
│  │                                                      │   │
│  └─────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
```

---

## 📦 Paso 1: Requisitos del Sistema

| Requisito | Mínimo | Recomendado |
|------------|--------|-------------|
| **macOS** | Monterey (12) | Sonoma (14) |
| **Chip** | Intel | Apple M1/M2/M3 |
| **RAM** | 4 GB | 8 GB |
| **Disco** | 10 GB | 20 GB libres |

### ¿Qué chip tiene tu Mac?

1. 🍎 → **Acerca de este Mac**
2. Mira en **Chip**:

```
┌─────────────────────────────────────────────────────────────┐
│  Acerca de este Mac                                        │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  MacBook Pro                                               │
│  Chip Apple M2                      ← Aquí dice el chip    │
│  16 GB de memoria                                         │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

| Si dice... | Entonces usa... |
|------------|-----------------|
| **Apple M1** | Versión Apple Silicon |
| **Apple M2** | Versión Apple Silicon |
| **Apple M3** | Versión Apple Silicon |
| **Intel** | Versión Intel |

---

## 📥 Paso 2: Descargar Docker Desktop

### Método 1: Descarga directa

1. Abre **Safari**
2. Ve a: **docker.com/products/docker-desktop**
3. Clic en **"Download for Mac"**

```
┌─────────────────────────────────────────────────────────────┐
│  🐳 Docker Desktop                                         │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │                                                      │   │
│  │           Download for Mac                          │   │
│  │           ⬇️                                         │   │
│  │                                                      │   │
│  └─────────────────────────────────────────────────────┘   │
│                                                             │
│  ✓ Mac                            ✓ Windows               │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

4. Elige tu versión:

```
┌─────────────────────────────────────────────────────────────┐
│  Download Docker Desktop                                    │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  🖥️  Mac with Intel chip                                  │
│     └─ Docker.dmg (580MB)                                 │
│                                                             │
│  🍎  Mac with Apple silicon                                │
│     └─ Docker.dmg (600MB)                                 │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

5. Clic en la versión correcta
6. Guardar en **Descargas**

### Método 2: Con Homebrew

Si tienes Homebrew instalado:

```bash
# Actualizar
brew update

# Instalar
brew install --cask docker
```

---

## ⚙️ Paso 3: Instalar Docker Desktop

### Instalación paso a paso

1. Ve a **Descargas** (Finder → Descargas)
2. Busca **Docker.dmg**
3. **Doble clic** para abrir

```
┌─────────────────────────────────────────────────────────────┐
│  📥 Descargas                                               │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│   Docker.dmg              ← Doble clic aquí                │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

4. Arrastra **Docker** a la carpeta **Aplicaciones**

```
┌─────────────────────────────────────────────────────────────┐
│  Docker                                                    │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│   🐳 Docker                               →   💻 Aplicaciones/
│                                                             │
│   Arrastra Docker aquí                                │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

5. Ve a **Aplicaciones**
6. **Doble clic** en **Docker**

---

## ▶️ Paso 4: Primera Ejecución

### Configuración inicial

1. Docker abrirá una ventana
2. Acepta los **Términos de servicio**

```
┌─────────────────────────────────────────────────────────────┐
│  Docker Desktop                                           │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│   Terms of Service                                        │
│                                                             │
│   ☑️ I accept the Terms of Service                        │
│                                                             │
│                    [Accept]                                │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

3. Permite **conexiones de red** si pregunta

```
┌─────────────────────────────────────────────────────────────┐
│  Docker Desktop Would Like to Accept                      │
│  Incoming Network Connections                             │
│                                                             │
│        [Allow]  [Deny]                                    │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

4. Espera a que **inicie** (puede tomar 1-2 minutos)

```
┌─────────────────────────────────────────────────────────────┐
│  🐳 Docker Desktop está iniciando...                      │
│                                                             │
│   Por favor espera...                                      │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### Verificar que está corriendo

1. Busca el ícono de **Docker** en la barra del menú (arriba)

```
┌─────────────────────────────────────────────────────────────┐
│  🔍 📁 🌐  🐳 ✅  ...                    (arriba)         │
│              │                                              │
│              └── Docker corriendo (marca verde)            │
└─────────────────────────────────────────────────────────────┘
```

2. Si tiene una **marca verde** ✅, ¡está funcionando!

---

## ⚙️ Paso 5: Configuración Recomendada

### Aumentar memoria (si tienes 8GB+)

1. Clic en el ícono de Docker
2. Selecciona **"Settings"** (Configuración)

```
🐳 Docker
├── Open Docker Desktop
├── Preferences...       ← Clic aquí
├── About Docker
├── ---
└── Quit Docker Desktop
```

3. Ve a **Resources** → **Memory**

```
┌─────────────────────────────────────────────────────────────┐
│  Docker Desktop > Settings > Resources > Memory           │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Memory Limit:  [==========2 GB==========] ← Mover a 4GB  │
│                                                             │
│  [Apply & Restart]                                         │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

4. Cambia a **4 GB** o más
5. Clic en **Apply & Restart**

---

## ✅ Paso 6: Verificar Instalación

### Usando Terminal

1. Abre **Terminal** (Cmd + Espacio, escribe "Terminal")
2. Escribe:

```bash
docker --version
```

Debería mostrar:

```
Docker version 24.0.7, build 311b9ff
```

3. Escribe:

```bash
docker ps
```

Debería mostrar una tabla vacía (sin errores):

```
CONTAINER ID   IMAGE   COMMAND   CREATED   STATUS   PORTS   NAMES
```

---

## 🗑️ Desinstalar (si necesitas)

```bash
# En Terminal
sudo rm -rf /Applications/Docker.app
rm -rf ~/Library/Containers/com.docker.docker
rm -rf ~/.docker
```

---

## ✅ Checklist

- [ ] Descargué Docker Desktop
- [ ] Arrastré Docker a Aplicaciones
- [ ] Abrí Docker por primera vez
- [ ] Acepté los términos
- [ ] Docker está corriendo (ícono con ✅ verde)
- [ ] `docker --version` funciona

---

## ❓ Problemas Comunes

### Docker no inicia

| Causa | Solución |
|-------|----------|
| macOS incompatible | Actualiza a macOS 12+ |
| Falta espacio | Libera 10GB en disco |
| Necesita reiniciar | Reinicia tu Mac |

### Error de permisos

```
Error: Cannot connect to the Docker daemon
```

**Solución:**

```bash
# Añadir usuario al grupo docker
sudo dscl . -append /groups/com.apple.sharepoint.group gid 501
sudo dscl . -append /groups/docker gid 501
```

---

## ⏭️ Próximo Paso

Docker está instalado. Ahora configuremos MiConsul:

**[Ir a: 03_CONFIGURAR_EJECUCION.md →](03_CONFIGURAR_EJECUCION.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
