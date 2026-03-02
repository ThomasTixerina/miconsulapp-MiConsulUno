# 🐳 Instalar Docker en el Servidor

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te enseñará a instalar Docker en tu servidor VPS.
> 
> ⏱️ **Tiempo estimado:** 15-20 minutos

---

## 📋 ¿Por qué Docker?

Docker permite que MiConsul funcione en cualquier servidor sin problemas de compatibilidad. Todo queda empaquetado y listo para usar.

---

## 🔧 Paso 1: Actualizar el Sistema

```bash
# Actualizar lista de paquetes
sudo apt update

# Actualizar paquetes existentes
sudo apt upgrade -y
```

Esto puede tomar 5-10 minutos.

---

## 📦 Paso 2: Instalar Dependencias

```bash
# Instalar paquetes necesarios
sudo apt install apt-transport-https ca-certificates curl gnupg lsb-release -y
```

---

## 🔑 Paso 3: Añadir Clave GPG de Docker

### Para Ubuntu

```bash
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /usr/share/keyrings/docker-archive-keyring.gpg
```

### Para Debian

```bash
curl -fsSL https://download.docker.com/linux/debian/gpg | sudo gpg --dearmor -o /usr/share/keyrings/docker-archive-keyring.gpg
```

---

## 📂 Paso 4: Añadir Repositorio de Docker

### Para Ubuntu

```bash
echo "deb [arch=amd64 signed-by=/usr/share/keyrings/docker-archive-keyring.gpg] https://download.docker.com/linux/ubuntu $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
```

### Para Debian

```bash
echo "deb [arch=amd64 signed-by=/usr/share/keyrings/docker-archive-keyring.gpg] https://download.docker.com/linux/debian $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
```

---

## 🐳 Paso 5: Instalar Docker Engine

```bash
# Actualizar índice de paquetes
sudo apt update

# Instalar Docker
sudo apt install docker-ce docker-ce-cli containerd.io docker-compose-plugin -y
```

---

## ▶️ Paso 6: Iniciar Docker

```bash
# Iniciar servicio
sudo systemctl start docker

# Habilitar inicio automático
sudo systemctl enable docker

# Verificar estado
sudo systemctl status docker
```

Debería mostrar `active (running)` en verde.

---

## ✅ Paso 7: Verificar Instalación

```bash
# Versión de Docker
docker --version
```

Ejemplo de salida:
```
Docker version 24.0.7, build 311b9ff
```

```bash
# Versión de Docker Compose
docker compose version
```

Ejemplo de salida:
```
Docker Compose version v2.24.0
```

---

## 👤 Paso 8: Configurar Usuario

### Añadir usuario al grupo docker

```bash
# Reemplaza 'tuusuario' con tu nombre de usuario
sudo usermod -aG docker tuusuario
```

### Aplicar cambios

Cierra sesión y vuelve a entrar, o ejecuta:

```bash
newgrp docker
```

---

## 🧪 Paso 9: Probar Docker

```bash
# Ejecutar contenedor de prueba
docker run hello-world
```

Debería mostrar:

```
Hello from Docker!
This message shows that your installation appears to be working correctly.
```

---

## 🔥 Paso 10: Configurar Firewall (Opcional pero Recomendado)

```bash
# Instalar UFW
sudo apt install ufw -y

# Permitir SSH (importante para no perder acceso)
sudo ufw allow 22/tcp

# Permitir HTTP y HTTPS
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp

# Habilitar firewall
sudo ufw enable
```

⚠️ **IMPORTANTE:** Siempre permite el puerto SSH (22) antes de habilitar el firewall.

---

## 🗑️ Limpieza (Opcional)

```bash
# Limpiar caché
docker system prune -a
```

---

## ✅ Checklist

- [ ] `docker --version` funciona
- [ ] `docker compose version` funciona
- [ ] `docker run hello-world` funciona
- [ ] Mi usuario está en el grupo docker

---

## ❓ Problemas Comunes

### "docker: command not found"

| Causa | Solución |
|-------|----------|
| Docker no se instaló correctamente | Repite los pasos de instalación |

### "permission denied"

| Causa | Solución |
|-------|----------|
| Usuario no está en grupo docker | Ejecuta `sudo usermod -aG docker tuusuario` |

---

## ⏭️ Próximo Paso

Docker está instalado. Ahora configuremos el dominio:

**[Ir a: 04_CONFIGURAR_DOMINIO.md →](04_CONFIGURAR_DOMINIO.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
