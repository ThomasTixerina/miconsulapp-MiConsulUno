# 🔐 Conectar al Servidor por SSH

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te enseñará a conectarte a tu servidor VPS de forma segura usando SSH.
> 
> ⏱️ **Tiempo estimado:** 10-15 minutos

---

## 📋 ¿Qué es SSH?

SSH (Secure Shell) es un protocolo que te permite controlar tu servidor de forma remota y segura. Es como tener acceso directo a la terminal del servidor.

```
┌─────────────────────────────────────────────────────────────┐
│                    CONEXIÓN SSH                             │
│                                                             │
│   Tu Computadora                                          │
│        │                                                    │
│        │  Conexión segura (cifrada)                       │
│        ▼                                                    │
│   ☁️ Servidor VPS                                         │
│        └── Terminal remota                                 │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

---

## 🔑 Antes de Comenzar

Necesitas:
- ✅ Servidor VPS creado
- ✅ IP pública del servidor
- ✅ Usuario y contraseña (o clave SSH)

---

## 🖥️ Método 1: Conectar desde Windows

### Opción A: PowerShell (Recomendado)

1. Abre **PowerShell**
2. Escribe:

```powershell
ssh usuario@tu_ip_del_servidor
```

Ejemplo:

```powershell
ssh root@192.168.1.100
```

3. Presiona **Enter**
4. Te preguntará "¿Confías en este host?" → Escribe **yes**
5. Ingresa tu contraseña

```
The authenticity of host '192.168.1.100' can't be established.
Are you sure you want to continue connecting (yes/no)? yes
root@192.168.1.100's password: ********
```

### Opción B: PuTTY

1. Descarga **PuTTY** desde **putty.org**
2. Abre PuTTY
3. En **Host Name**, escribe tu IP:

```
┌─────────────────────────────────────────────────────────────┐
│  PuTTY Configuration                                       │
│  ─────────────────────────────────────────                  │
│  Host Name: 192.168.1.100                                 │
│  Port: 22                                                  │
│  Connection type: SSH                                      │
│                                                             │
│  [Open]                                                    │
└─────────────────────────────────────────────────────────────┘
```

4. Clic en **Open**
5. Login: `root`
6. Password: Tu contraseña

---

## 🍎 Método 2: Conectar desde Mac

1. Abre **Terminal** (Cmd + Espacio, escribe "Terminal")
2. Escribe:

```bash
ssh root@tu_ip_del_servidor
```

Ejemplo:

```bash
ssh root@192.168.1.100
```

3. Presiona **Enter**
4. Ingresa tu contraseña

---

## 🐧 Método 3: Conectar desde Linux

Igual que Mac:

```bash
ssh root@tu_ip_del_servidor
```

---

## 📊 Encontrar tu IP

| Proveedor | Dónde encontrar la IP |
|-----------|---------------------|
| **Oracle Cloud** | Compute → Instances → IP pública |
| **Hetzner** | Server Overview → IP |
| **DigitalOcean** | Droplet → IP Address |
| **AWS** | Instance Details → Public IP |

---

## 🔧 Comandos Básicos en el Servidor

Una vez conectado, estos son los comandos esenciales:

### Información del sistema

```bash
# Ver versión de Linux
cat /etc/os-release

# Ver recursos
free -h          # Memoria
df -h            # Disco
nproc            # Núcleos CPU
```

### Actualizar sistema

```bash
# Actualizar lista de paquetes
sudo apt update

# Instalar actualizaciones
sudo apt upgrade -y
```

### Navegar archivos

```bash
# Ver directorio actual
pwd

# Listar archivos
ls

# Ir a carpeta
cd /carpeta

# Ir a home
cd ~
```

---

## 🔐 Conexión con Clave SSH (Más Seguro)

### Generar clave SSH (en tu computadora)

```bash
# Generar clave
ssh-keygen -t ed25519 -C "tu_email@email.com"

# Ver clave pública
cat ~/.ssh/id_ed25519.pub
```

### Añadir clave al servidor

1. Copia tu clave pública
2. En el servidor, crea el archivo:

```bash
mkdir -p ~/.ssh
nano ~/.ssh/authorized_keys
```

3. Pega tu clave pública
4. Guarda (Ctrl+O, Enter, Ctrl+X)
5. Cambia permisos:

```bash
chmod 700 ~/.ssh
chmod 600 ~/.ssh/authorized_keys
```

### Conectar sin contraseña

```bash
ssh -i ~/.ssh/id_ed25519 root@tu_ip
```

---

## ⚠️ Medidas de Seguridad

### Cambiar contraseña root

```bash
passwd
```

### Crear usuario no-root (recomendado)

```bash
# Crear usuario
adduser miconsul

# Añadir al grupo sudo
usermod -aG sudo miconsul

# Cambiar a ese usuario
su - miconsul
```

### Configurar firewall básico

```bash
# Instalar UFW
sudo apt install ufw -y

# Habilitar SSH
sudo ufw allow ssh

# Habilitar HTTP/HTTPS
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp

# Habilitar firewall
sudo ufw enable
```

---

## ✅ Checklist

- [ ] Tengo la IP de mi servidor
- [ ] Puedo conectar vía SSH
- [ ] Conozco los comandos básicos
- [ ] Cambié la contraseña root

---

## ❓ Problemas Comunes

### "Connection timed out"

| Causa | Solución |
|-------|----------|
| IP incorrecta | Verifica la IP en el panel del proveedor |
| Firewall bloqueando | Asegúrate de abrir el puerto 22 |

### "Permission denied"

| Causa | Solución |
|-------|----------|
| Contraseña incorrecta | Verifica tu contraseña |
| Clave SSH incorrecta | Revisa que la clave pública esté bien registrada |

---

## ⏭️ Próximo Paso

Ahora instalemos Docker en el servidor:

**[Ir a: 03_INSTALAR_DOCKER.md →](03_INSTALAR_DOCKER.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
