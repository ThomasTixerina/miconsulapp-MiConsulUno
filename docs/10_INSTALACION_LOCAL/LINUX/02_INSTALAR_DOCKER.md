# 🐳 Instalar Docker en Linux

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te enseñará a instalar Docker en tu sistema Linux, necesario para ejecutar MiConsul.
> 
> ⏱️ **Tiempo estimado:** 15-25 minutos

---

## 📋 ¿Qué es Docker?

Docker es un programa que permite ejecutar aplicaciones en "contenedores" separados de tu sistema. Es como tener computadoras virtuales pequeñas dentro de tu PC.

```
┌─────────────────────────────────────────────────────────────┐
│                    TU COMPUTADORA LINUX                      │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │              🐳 DOCKER (Instalado)                  │   │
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

## 📦 Paso 1: Instalar Docker Engine

### Método 1: Script Automático (Recomendado para Principiantes)

Este método es el más fácil:

```bash
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh
```

Verás mucho texto scrolling, espera a que termine:

```
# Executing docker install script, commit: ...
# ...
✅ Docker has been successfully installed!
```

### Método 2: Instalación Manual (Ubuntu)

Si prefieres hacerlo paso a paso:

#### 1. Quitar versiones anteriores

```bash
sudo apt remove docker docker-engine docker.io containerd runc
```

#### 2. Instalar dependencias

```bash
sudo apt install apt-transport-https ca-certificates curl gnupg lsb-release -y
```

#### 3. Añadir clave GPG de Docker

```bash
# Para Ubuntu
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /usr/share/keyrings/docker-archive-keyring.gpg

# Para Debian
curl -fsSL https://download.docker.com/linux/debian/gpg | sudo gpg --dearmor -o /usr/share/keyrings/docker-archive-keyring.gpg
```

#### 4. Añadir repositorio de Docker

```bash
# Para Ubuntu
echo "deb [arch=amd64 signed-by=/usr/share/keyrings/docker-archive-keyring.gpg] https://download.docker.com/linux/ubuntu $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

# Para Debian
echo "deb [arch=amd64 signed-by=/usr/share/keyrings/docker-archive-keyring.gpg] https://download.docker.com/linux/debian $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
```

#### 5. Instalar Docker

```bash
sudo apt update
sudo apt install docker-ce docker-ce-cli containerd.io -y
```

---

## 🔧 Paso 2: Instalar Docker Compose

Docker Compose permite gestionar múltiples contenedores a la vez.

### Opción A: Como plugin (Docker reciente)

```bash
sudo apt install docker-compose-plugin -y
```

### Opción B: Binario independiente

```bash
# Descargar versión específica (verifica la última en https://github.com/docker/compose/releases)
sudo curl -L "https://github.com/docker/compose/releases/download/v2.24.0/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose

# Dar permisos
sudo chmod +x /usr/local/bin/docker-compose
```

---

## ▶️ Paso 3: Iniciar y Habilitar Docker

### Iniciar el servicio

```bash
# Iniciar Docker
sudo systemctl start docker

# Habilitar inicio automático
sudo systemctl enable docker
```

### Verificar que está funcionando

```bash
# Estado del servicio
sudo systemctl status docker
```

Debería mostrar `active (running)` en verde:

```
● docker.service - Docker Application Container Engine
     Loaded: loaded (/lib/systemd/system/docker.service; enabled)
     Active: active (running) since Mon 2026-02-26 10:00:00 UTC; 5min ago
```

---

## 👤 Paso 4: Añadir Usuario al Grupo Docker

### ¿Por qué?

Para poder usar Docker sin escribir `sudo` constantemente.

### Añadir tu usuario

```bash
# Reemplaza 'tuusuario' por tu nombre de usuario
sudo usermod -aG docker tuusuario
```

### Aplicar cambios

Cierra sesión y vuelve a entrar, o ejecuta:

```bash
newgrp docker
```

### Verificar

```bash
# Ejecutar un contenedor de prueba
docker run hello-world
```

Debería mostrar:

```
Hello from Docker!
This message shows that your installation appears to be working correctly.
```

---

## ✅ Paso 5: Verificar Instalación

### Comandos de verificación

```bash
# Versión de Docker
docker --version
# Ejemplo: Docker version 24.0.7, build 311b9ff

# Versión de Docker Compose
docker compose version
# Ejemplo: Docker Compose version v2.24.0

# Ver contenedores activos (debería estar vacío)
docker ps
```

---

## 🔧 Configuración Recomendada

### Asignar más memoria (si tienes 8GB+)

Si tu PC tiene 8GB o más de RAM, Docker funcionará mejor:

```bash
# No necesitas hacer nada extra en Linux
# Docker usa los recursos disponibles automáticamente
```

### Configurar inicio automático

```bash
# Verificar que Docker inicia con el sistema
sudo systemctl is-enabled docker
# Debe mostrar: enabled
```

---

## 🗑️ Paso 6: Limpiar (Opcional)

Después de la instalación, puedes limpiar:

```bash
# Eliminar instalación temporal
rm get-docker.sh

# Limpiar caché de Docker
docker system prune -a
```

---

## ✅ Checklist de Verificación

- [ ] `docker --version` muestra una versión
- [ ] `docker compose version` muestra una versión
- [ ] `docker run hello-world` funciona
- [ ] Puedo usar `docker` sin sudo

---

## ❓ Problemas Comunes

### ❌ "docker: command not found"

| Causa | Solución |
|-------|----------|
| Docker no se instaló | Repite los pasos de instalación |
| Sesión no actualizada | Cierra sesión y vuelve a entrar |

### ❌ "permission denied while trying to connect to the Docker daemon"

| Causa | Solución |
|-------|----------|
| Usuario no está en grupo docker | Ejecuta `sudo usermod -aG docker tuusuario` |

### ❌ Docker no inicia

```bash
# Ver errores
sudo journalctl -xe -u docker
```

---

## ➡️ Próximo Paso

Docker está instalado. Ahora descarguemos e instalemos MiConsul:

**[Ir a: 03_DESCARGAR_E_INSTALAR.md →](03_DESCARGAR_E_INSTALAR.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
