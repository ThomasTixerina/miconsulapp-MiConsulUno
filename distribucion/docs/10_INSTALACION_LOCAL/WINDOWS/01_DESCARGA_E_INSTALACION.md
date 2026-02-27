# 📥 Cómo Descargar MiConsulApp

> **MiConsulApp - Tu Consultorio Digital**
> 
> Esta guía te enseñará paso a paso cómo descargar MiConsulApp a tu computadora.
> 
> ⏱️ **Tiempo estimado:** 5 minutos

---

## 📋 Lo que vas a necesitar

| Requisito | Descripción |
|-----------|-------------|
| Computadora | Windows 10/11, Mac o Linux |
| Conexión a Internet | Para descargar el archivo |
| Cuenta de GitHub | Para acceder al código (gratis) |

---

## 🖥️ Opciones de Descarga

### Opción 1: Descargar desde GitHub (Recomendado)

Esta es la forma más fácil y segura de obtener MiConsulApp.

#### Paso 1: Abre tu navegador

1. Haz clic en el icono de tu navegador (Chrome, Edge, Firefox, Safari)
2. En la barra de direcciones, escribe: `github.com`
3. Presiona **Enter**

```
┌─────────────────────────────────────────────────────────────┐
│  🔍 https://github.com                                      │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│   GitHub                                                    │
│   ┌─────────────────────────────────────────────────────┐  │
│   │  Where the world builds software                   │  │
│   └─────────────────────────────────────────────────────┘  │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

#### Paso 2: Busca el repositorio

1. En la barra de búsqueda de GitHub (arriba), escribe: `ThomasTixerina/miconsul-installer`
2. Presiona **Enter**

```
┌─────────────────────────────────────────────────────────────┐
│  🔍 Q ThomasTixerina/miconsul-installer                ▢   │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│   Resultados                                                │
│   ┌─────────────────────────────────────────────────────┐  │
│   │  📁 ThomasTixerina/miconsul-installer              │  │
│   │     Sistema de gestión para consultorios dentales   │  │
│   └─────────────────────────────────────────────────────┘  │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

#### Paso 3: Descarga el archivo ZIP

1. Haz clic en el repositorio `ThomasTixerina/miconsul-installer`
2. Busca el botón verde **"Code"**
3. Haz clic en **"Download ZIP"**

```
┌─────────────────────────────────────────────────────────────┐
│  📁 ThomasTixerina / miconsul-installer       ⭐ 100  🍴 20│
├─────────────────────────────────────────────────────────────┤
│                                                             │
│   ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │
│   │  ⬇️ Code    ▼│  │  ⭐ Star    │  │  🍴 Fork    │     │
│   └──────────────┘  └──────────────┘  └──────────────┘     │
│        │                                                      │
│        └──▼ Download ZIP                                    │
│            └──▼ miconsul-installer-main.zip (3 MB)        │
└─────────────────────────────────────────────────────────────┘
```

#### Paso 4: Guarda el archivo

1. El navegador preguntará "¿Dónde quieres guardar el archivo?"
2. Selecciona una carpeta fácil de encontrar, como **"Descargas"**
3. Haz clic en **"Guardar"**

```
┌─────────────────────────────────────────────────────────────┐
│  💾 Guardar como: miconsulapp-main.zip                       │
│                                                             │
│  📂 Guardar en:  Este equipo > Descargas                   │
│                                                             │
│  [Guardar]  [Cancelar]                                     │
└─────────────────────────────────────────────────────────────┘
```

---

### Opción 2: Clonar con Git (Avanzados)

Si sabes usar la línea de comandos:

```bash
# Abrir PowerShell (Windows) o Terminal (Mac/Linux)
git clone https://github.com/ThomasTixerina/miconsul-installer.git
```

---

## 📂 Dónde quedó el archivo?

| Sistema | Ubicación por defecto |
|---------|----------------------|
| **Windows** | `C:\Users\TU_USUARIO\Downloads\miconsul-installer-main.zip` |
| **Mac** | `/Users/TU_USUARIO/Downloads/miconsul-installer-main.zip` |
| **Linux** | `/home/TU_USUARIO/Descargas/miconsul-installer-main.zip` |

---

## 📦 Qué contiene el archivo ZIP?

Al descomprimir verás:

```
miconsul-installer-main/
├── 📄 README.md              ← Guía de inicio
├── 🐳 docker-compose.yml     ← Configuración principal
├── 📄 .env.example          ← Plantilla de configuración
├── 📄 install.sh            ← Script Linux/Mac
├── 📄 install.bat           ← Script Windows
├── 📁 MiConsulUno/          ← App PHP
├── 📁 n8n-docker-v2/        ← n8n y workflows
└── 📁 docs/                 ← Documentación
```

---

## ⚠️ Error Común: "No puedo descargar"

| Problema | Solución |
|----------|----------|
| GitHub pide iniciar sesión | Crea una cuenta gratis en github.com |
| La descarga no inicia | Desactiva el bloqueador de ventanas emergentes |
| Archivo muy grande | La descarga puede tomar 1-2 minutos con internet lento |

---

## ✅ Checklist de完成

- [ ] Tengo una cuenta de GitHub (o puedo usar la opción pública)
- [ ] Descargué el archivo ZIP
- [ ] Sé dónde se guardó el archivo

---

## ➡️ Próximo Paso

Ahora que tienes el archivo, necesitas instalar Docker:

**[Ir a: 02_INSTALAR_DOCKER_DESKTOP.md →](02_INSTALAR_DOCKER_DESKTOP.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
