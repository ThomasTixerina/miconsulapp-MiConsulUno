# 🐧 Preparar Sistema Linux para MiConsul

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te enseñará a preparar tu computadora con Linux antes de instalar MiConsul.
> 
> ⏱️ **Tiempo estimado:** 15-20 minutos

---

## 📋 Requisitos del Sistema

| Requisito | Mínimo | Recomendado |
|-----------|--------|-------------|
| **Sistema** | Ubuntu 20.04 / Debian 11 | Ubuntu 22.04 LTS |
| **RAM** | 4 GB | 8 GB |
| **Disco** | 20 GB libres | 50 GB SSD |
| **Usuario** | Usuario con sudo | Usuario no root |

---

## 🔍 Paso 1: Verificar tu Sistema

### ¿Qué versión de Linux tienes?

1. Abre la **Terminal** (Ctrl + Alt + T)
2. Copia y pega este comando:

```bash
cat /etc/os-release
```

3. Verás algo como esto:

```
NAME="Ubuntu"
VERSION="22.04.3 LTS (Jammy Jellyfish)"
ID=ubuntu
ID_LIKE=debian
PRETTY_NAME="Ubuntu 22.04.3 LTS"
VERSION_ID="22.04"
```

### ¿Es compatible?

| ✅ Compatible | ❌ No Compatible |
|--------------|------------------|
| Ubuntu 20.04 LTS | Ubuntu 18.04 o anterior |
| Ubuntu 22.04 LTS | Debian 10 o anterior |
| Ubuntu 24.04 LTS | Fedora |
| Debian 11 | Arch Linux |
| Debian 12 | CentOS |

---

## 🔄 Paso 2: Actualizar el Sistema

### ¿Por qué actualizar?

Mantener el sistema actualizado:
- ✅ Corrige errores de seguridad
- ✅ Mejora el rendimiento
- ✅ Evita problemas de compatibilidad

### Cómo actualizar

1. En la Terminal, escribe:

```bash
sudo apt update && sudo apt upgrade -y
```

2. Presiona **Enter**
3. Te pedira tu contraseña (no verás caracteres al escribir)
4. Presiona **Enter** de nuevo

```
[sudo] contraseña para usuario: ********
```

5 que termine (p. Espera auede tomar 5-10 minutos)

```
Leyendo listas de paquetes... Hecho
Construyendo árbol de dependencias... Hecho
Leyendo información de estado... Hecho
Calculando actualización... Hecho
Los siguientes paquetes se actualizarán:
  ...
```

---

## 📦 Paso 3: Instalar Herramientas Básicas

### Instalar Curl y Git

Necesitamos estas herramientas para descargar MiConsul:

```bash
sudo apt install curl git -y
```

Verás algo como:

```
Leyendo lista de paquetes... Hecho
Instalando:
  curl (7.81.0-1ubuntu1)
  git (1:2.34.1-1ubuntu1)
...
Configurando curl (7.81.0-1ubuntu1)
Configurando git (1:2.34.1-1ubuntu1)
```

### Verificar instalación

```bash
curl --version
git --version
```

Debería mostrar las versiones:

```
curl 7.81.0 (Linux/x86_64)
git version 2.34.1
```

---

## 👤 Paso 4: Crear Usuario (Opcional)

### ¿Necesitas un usuario nuevo?

| Si tu PC es... | Entonces... |
|----------------|-------------|
| Solo para ti | Usa tu usuario actual |
| Compartido | Crea usuario dedicado |
| Servidor | Crea usuario dedicado |

### Crear usuario "miconsul"

```bash
# Crear usuario
sudo adduser miconsul

# Te pedirá:
# - Contraseña (ingresa una segura)
# - Nombre completo (opcional)
# - Teléfono (opcional)
# - Presiona Y para confirmar

# Añadir al grupo docker (después de instalar Docker)
sudo usermod -aG docker miconsul
```

### Cambiar entre usuarios

```bash
# Cambiar a usuario miconsul
su - miconsul

# Volver a tu usuario
exit
```

---

## 🖥️ Paso 5: Estructura de Carpetas

### Crear carpeta de trabajo

```bash
# Ir a tu carpeta home
cd ~

# Crear carpeta para MiConsul
mkdir -p MiConsulApp

# Entrar a la carpeta
cd MiConsulApp

# Verificar
pwd
```

Debería mostrar: `/home/TU_USUARIO/MiConsulApp`

---

## 🔐 Paso 6: Configurar Firewall (Opcional)

### ¿Qué es el firewall?

El firewall protege tu sistema de accesos no autorizados.

### Instalar UFW (Uncomplicated Firewall)

```bash
sudo apt install ufw -y
```

### Configurar reglas básicas

```bash
# Permitir SSH (importante si es servidor remoto)
sudo ufw allow 22/tcp

# Permitir HTTP (MiConsul)
sudo ufw allow 80/tcp

# Permitir HTTPS (n8n)
sudo ufw allow 443/tcp

# Habilitar firewall
sudo ufw enable

# Ver estado
sudo ufw status
```

**⚠️ Precaución:** Si estás conectándote remotamente, NO habilites el firewall hasta haber permitido el puerto SSH (22), o perderás la conexión.

---

## ✅ Checklist de Verificación

Antes de continuar, verifica que todo esté correcto:

- [ ] Mi sistema es Ubuntu 20.04+ o Debian 11+
- [ ] Ejecuté `sudo apt update && upgrade`
- [ ] `curl --version` funciona
- [ ] `git --version` funciona
- [ ] Tengo carpeta ~/MiConsulApp creada
- [ ] (Opcional) Creé usuario miconsul

---

## ❓ Problemas Comunes

### ❌ "sudo: apt: command not found"

| Causa | Solución |
|-------|----------|
| No es Debian/Ubuntu | Esta guía no es para tu sistema |
| Error de escritura | Verifica la conexión a internet |

### ❌ "Error al actualizar"

```bash
# Solución: verificar conexión
ping -c 3 google.com

# Si no hay internet, verifica tu WiFi o cable
```

### ❌ "Permiso denegado" al crear carpeta

```bash
# Verifica que estás en tu home
cd ~
pwd  # Debe mostrar /home/TU_USUARIO
```

---

## ➡️ Próximo Paso

Tu sistema Linux está listo. Ahora instalemos Docker:

**[Ir a: 02_INSTALAR_DOCKER.md →](02_INSTALAR_DOCKER.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
