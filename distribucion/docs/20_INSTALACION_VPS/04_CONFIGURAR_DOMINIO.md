# 🌐 Configurar Dominio y Cloudflare Tunnel

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te enseñará a configurar un dominio y habilitar HTTPS gratis con Cloudflare Tunnel.
> 
> ⏱️ **Tiempo estimado:** 20-30 minutos

---

## 📋 ¿Qué es Cloudflare Tunnel?

Cloudflare Tunnel te permite exponer tus servicios locales a internet de forma segura, sin abrir puertos en el firewall.

```
┌─────────────────────────────────────────────────────────────┐
│                 CLOUDFLARE TUNNEL                           │
│                                                             │
│   Tu Servidor                                              │
│   ┌──────────────┐                                         │
│   │ MiConsul     │                                         │
│   │ localhost:8000│                                         │
│   └──────┬───────┘                                         │
│          │                                                  │
│          │ cloudflared                                     │
│          │ (túnel seguro)                                   │
│          ▼                                                  │
│   ☁️ Cloudflare                                            │
│   ┌──────────────┐                                         │
│   │ app.tudental.│ → https://app.tudental.com             │
│   └──────────────┘                                         │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

**Beneficios:**
- ✅ HTTPS automático (certificados gratis)
- ✅ Sin abrir puertos
- ✅ Seguro y encriptado
- ✅ Dominio propio

---

## 🏷️ Paso 1: Comprar Dominio (Opcional)

### Opciones populares

| Registrador | Precio/año | Ventajas |
|-------------|------------|----------|
| **Namecheap** | $10-15 | Fácil uso |
| **GoDaddy** | $10-15 | Muy popular |
| **Cloudflare** | $10-12 | Mejor seguridad |

### Comprar en Cloudflare (Recomendado)

1. Ve a **cloudflare.com**
2. Clic en **"Sign Up"**
3. Ingresa el dominio que quieres
4. Completa la compra

---

## 🔧 Paso 2: Configurar DNS en Cloudflare

### Si ya tienes dominio

1. Inicia sesión en **cloudflare.com**
2. Clic en **"Add a site"**
3. Ingresa tu dominio
4. Selecciona plan gratuito

### Configurar DNS

1. Ve a **DNS** → **Add record**

#### Registro para MiConsul

| Type | Name | Content | Proxy |
|------|------|---------|-------|
| A | app | TU_IP_DEL_VPS | Proxied (orange) |
| A | n8n | TU_IP_DEL_VPS | Proxied (orange) |

```
┌─────────────────────────────────────────────────────────────┐
│  DNS Management                                            │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Type | Name | Content        | TTL | Proxy               │
│  ────────────────────────────────────────────────────────  │
│  A    | app | 192.168.1.100   | Auto| 🌕 Proxied        │
│  A    | n8n | 192.168.1.100   | Auto| 🌕 Proxied        │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

---

## 🛠️ Paso 3: Instalar Cloudflared en el Servidor

### Descargar e instalar

```bash
# Descargar cloudflared
wget -q https://github.com/cloudflare/cloudflared/releases/latest/download/cloudflared-linux-amd64 -O /usr/local/bin/cloudflared

# Dar permisos
chmod +x /usr/local/bin/cloudflared

# Verificar
cloudflared --version
```

---

## 🔐 Paso 4: Autenticar con Cloudflare

### En tu computadora (no en el servidor)

1. Ve a **dash.cloudflare.com**
2. **Zero Trust** → **Networks** → **Tunnels**
3. Clic en **"Add tunnel"**
4. Selecciona **Cloudflared**

```
┌─────────────────────────────────────────────────────────────┐
│  Add New Tunnel                                            │
│  ─────────────────────────────────────────────              │
│  Name: miconsul-production                                 │
│                                                             │
│  [Save Tunnel]                                             │
└─────────────────────────────────────────────────────────────┘
```

5. Copia el **Tunnel ID** y **Tunnel Secret**

### En el servidor: Crear credenciales

```bash
# Crear directorio
mkdir -p ~/.cloudflared

# Crear archivo de credenciales
nano ~/.cloudflared/credentials.json
```

Contenido:

```json
{
  "AccountTag": "TU_ACCOUNT_TAG",
  "TunnelSecret": "TU_TUNNEL_SECRET",
  "TunnelID": "TU_TUNNEL_ID"
}
```

Guarda con Ctrl+O, Enter, Ctrl+X.

---

## ⚙️ Paso 5: Configurar el Túnel

```bash
# Crear configuración
sudo nano /etc/cloudflared/config.yml
```

Contenido:

```yaml
tunnel: TU_TUNNEL_ID
credentials-file: /root/.cloudflared/credentials.json

ingress:
  - hostname: app.tudental.com
    service: http://localhost:8000
  - hostname: n8n.tudental.com
    service: http://localhost:5678
  - service: http_status:404
```

⚠️ Reemplaza:
- `TU_TUNNEL_ID` con tu ID real
- `app.tudental.com` con tu dominio real
- `n8n.tudental.com` con tu subdominio real

Guarda y sale.

---

## 🌐 Paso 6: Configurar DNS en Cloudflare

### Desde el servidor

```bash
# Configurar ruta DNS para app
cloudflared tunnel route dns TU_TUNNEL_ID app.tudental.com

# Configurar ruta DNS para n8n
cloudflared tunnel route dns TU_TUNNEL_ID n8n.tudental.com
```

### Verificar en Cloudflare

Ve a **dash.cloudflare.com** → **DNS** y verifica que aparezcan los registros CNAME:

| Type | Name | Target | Proxy |
|------|------|--------|-------|
| CNAME | app | TU_TUNNEL_ID.cloudflared.io | Proxied |
| CNAME | n8n | TU_TUNNEL_ID.cloudflared.io | Proxied |

---

## ▶️ Paso 7: Iniciar el Túnel

### Método 1: Manual (para pruebas)

```bash
cloudflared tunnel run TU_TUNNEL_ID
```

### Método 2: Como servicio (recomendado)

```bash
# Instalar como servicio
sudo cloudflared service install

# Iniciar
sudo systemctl start cloudflared

# Habilitar al inicio
sudo systemctl enable cloudflared

# Ver estado
sudo systemctl status cloudflared
```

---

## ✅ Checklist

- [ ] Tengo un dominio configurado en Cloudflare
- [ ] Instalé cloudflared en el servidor
- [ ] Creé el túnel en Cloudflare
- [ ] Configuré los registros DNS
- [ ] El túnel está corriendo

---

## 🌐 URLs de Acceso

Después de configurar, tus servicios serán accesibles en:

| Servicio | URL |
|----------|-----|
| **MiConsul** | https://app.tudental.com |
| **n8n** | https://n8n.tudental.com |

---

## ❓ Problemas Comunes

### "Tunnel not found"

| Causa | Solución |
|-------|----------|
| Tunnel ID incorrecto | Verifica el ID en el dashboard |

### DNS no resuelve

| Causa | Solución |
|-------|----------|
| Propagación DNS | Espera hasta 24 horas |
| Proxy deshabilitado | Asegúrate que esté "Proxied" |

---

## ⏭️ Próximo Paso

Ahora instalemos MiConsul en el servidor:

**[Ir a: 05_INSTALAR_MICONSUL.md →](05_INSTALAR_MICONSUL.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
