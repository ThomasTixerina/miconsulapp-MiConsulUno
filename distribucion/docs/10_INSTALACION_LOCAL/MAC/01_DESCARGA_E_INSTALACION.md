# 📥 Descargar MiConsul en Mac

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te enseñará paso a paso cómo descargar MiConsul a tu Mac.
> 
> ⏱️ **Tiempo estimado:** 10-15 minutos

---

## 📋 Lo que vas a necesitar

| Requisito | Descripción |
|-----------|-------------|
| Mac | macOS 12 (Monterey) o superior |
| Conexión a Internet | Para descargar archivos |
| Cuenta de GitHub | Opcional (para contribuir) |
| Espacio | 5 GB libres mínimo |

---

## 🔍 Paso 1: Verificar tu macOS

### ¿Qué versión tienes?

1. Haz clic en el **🍎 Menú Apple** (esquina superior izquierda)
2. Selecciona **"Acerca de este Mac"**

```
┌─────────────────────────────────────────────────────────────┐
│  🍎 Acerca de este Mac                                      │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  MacBook Pro                                               │
│  Chip Apple M2                                            │
│  16 GB de memoria                                         │
│                                                             │
│  macOS Sonoma (Versión 14.3)      ← Versión del sistema  │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### ¿Es compatible?

| ✅ Compatible | ❌ No Compatible |
|--------------|-----------------|
| macOS 14 Sonoma | macOS 11 Big Sur o anterior |
| macOS 13 Ventura | macOS 10.15 Catalina |
| macOS 12 Monterey | Versiones anteriores |

---

## 💻 Paso 2: Preparar Carpeta de Trabajo

### Crear carpeta para MiConsul

1. Abre **Finder** (icono de cara sonriente en el Dock)
2. Ve a tu **Documents** (Documentos)
3. Clic derecho → **"Nueva carpeta"**
4. Nombra la carpeta: `MiConsulApp`

```
📁 Documentos/
    └── 📁 MiConsulApp/        ← Nueva carpeta
```

---

## 🌐 Paso 3: Crear Cuenta GitHub (Opcional)

### ¿Necesitas una cuenta?

| Si quieres... | Necesitas cuenta |
|---------------|------------------|
| Solo descargar | No, puedes usar ZIP |
| Recibir actualizaciones | Sí |
| Contribuir al proyecto | Sí |

### Crear cuenta

1. Abre **Safari** (o tu navegador preferido)
2. Ve a: **github.com**
3. Clic en **"Sign up"**

```
┌─────────────────────────────────────────────────────────────┐
│  GitHub                                                     │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│   Where the world builds software                          │
│                                                             │
│   ┌─────────────────────────────────────────────────────┐  │
│   │  Username    Email    Password                      │  │
│   └─────────────────────────────────────────────────────┘  │
│                                                             │
│                    [Sign up for GitHub]                    │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

4. Completa el formulario:
   - **Username**: Elige un nombre de usuario
   - **Email**: Tu correo electrónico
   - **Password**: Mínimo 8 caracteres

5. Verifica tu email (GitHub enviará un código)
6. ¡Listo! Cuenta creada

---

## 📥 Paso 4: Descargar Repositorio

### Opción A: Descargar ZIP (Más fácil)

1. Abre tu navegador
2. Ve a: **github.com/ThomasTixerina/miconsul-installer**
3. Busca el botón verde **"Code"**
4. Clic en **"Download ZIP"**

```
┌─────────────────────────────────────────────────────────────┐
│  📁 ThomasTixerina / miconsul-installer     ⭐ 100  🍴 20  │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│   ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │
│   │  ⬇️ Code    ▼│  │  ⭐ Star    │  │  🍴 Fork    │     │
│   └──────────────┘  └──────────────┘  └──────────────┘     │
│        │                                                      │
│        └──▼ Download ZIP                                    │
│            └──▼ miconsul-installer-main.zip (2.5 MB)       │
└─────────────────────────────────────────────────────────────┘
```

5. El archivo se descargará a **Descargas**

### Opción B: Clonar con Git

Si tienes Git instalado:

```bash
# Abrir Terminal (Cmd + Espacio, escribe "Terminal")
# Copia y pega:

cd ~/Documents/MiConsulApp
git clone https://github.com/ThomasTixerina/miconsul-installer.git .
```

---

## 📂 Paso 5: Extraer Archivo ZIP

### Si descargaste el ZIP:

1. Ve a **Descargas** (en Finder)
2. Busca `miconsul-installer-main.zip`
3. **Doble clic** para extraer

```
📥 Descargas/
    ├── 📄 miconsul-installer-main.zip    ← Doble clic aquí
    └── 📁 miconsul-installer-main/        ← Se crea solo
```

4. **Mueve** la carpeta extraída a `Documents/MiConsulApp/`

```
📁 Documents/
    └── 📁 MiConsulApp/
        └── 📁 miconsul-installer-main/    ← Contenido del ZIP
            ├── 📄 README.md
            ├── 📄 docker-compose.yml
            ├── 📄 install.sh
            └── ...
```

### Renombrar (opcional)

Para que sea más fácil, renombra la carpeta:

1. Clic derecho en `miconsul-installer-main`
2. Selecciona **"Renombrar"**
3. Escribe: `miconsul-installer`

---

## ✅ Paso 6: Verificar Contenido

### Abre la carpeta y verifica

Deberías ver estos archivos:

```
📁 miconsul-installer/
    ├── 📄 README.md              ← Guía de inicio
    ├── 📄 docker-compose.yml     ← Configuración Docker
    ├── 📄 .env.example          ← Plantilla de configuración
    ├── 📄 install.sh           ← Script de instalación
    ├── 📄 install.bat          ← Script Windows
    ├── 📁 MiConsulUno/         ← App PHP
    ├── 📁 n8n-docker-v2/       ← n8n y workflows
    └── 📁 docs/                ← Documentación
```

---

## ⏭️ Próximo Paso

Ahora necesitas instalar Docker Desktop:

**[Ir a: 02_INSTALAR_DOCKER.md →](02_INSTALAR_DOCKER.md)**

---

## ❓ Problemas Comunes

### No puedo descargar

| Problema | Solución |
|----------|----------|
| GitHub pide login | Crea cuenta gratis o descarga el ZIP público |
| Internet lento | La descarga es pequeña (~3MB), espera un poco |

### No encuentro la carpeta

| Problema | Solución |
|----------|----------|
| ¿Dónde se guardó? | Revisa la carpeta **Descargas** |
| ¿Cómo abrir? | Finder → Descargas |

---

## ✅ Checklist

- [ ] Mi Mac tiene macOS 12 o superior
- [ ] Tengo carpeta Documents/MiConsulApp
- [ ] Descargué el ZIP (o cloné con Git)
- [ ] Extraje el archivo
- [ ] Puedo ver los archivos en la carpeta

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
