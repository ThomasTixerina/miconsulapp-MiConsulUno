# 📋 Resumen de Sesión - MiConsul + n8n + Cloudflare Tunnel

**Fecha:** 25-26 de Febrero, 2026  
**Estado:** En Progreso - Continuación Mañana  
**Responsable:** Gordon + Usuario

---

## 🎯 Objetivo General
Crear una configuración segura con **Cloudflare Tunnel** para exponer MiConsul y n8n a través de HTTPS, usando dominios personalizados en lugar de localhost.

---

## ✅ Lo Que Ya Completamos

### 1. **Limpieza de Imágenes Docker** ✓
- Se eliminaron 5 imágenes no utilizadas
- Se liberaron ~2.94GB de espacio en disco
- Se ejecutó `docker system prune -f --volumes`

### 2. **Configuración de n8n con TRUST_PROXY** ✓
- Se agregó `TRUST_PROXY=true` al `.env.integrated`
- Esto resolvió el error: `ERR_ERL_UNEXPECTED_X_FORWARDED_FOR`
- n8n ahora confía en headers de proxy de Cloudflare

### 3. **Cambio de Puerto de MiConsul** ✓
- Puerto original: `8000`
- Puerto nuevo: `8100` (para evitar conflictos comunes)
- Actualizado en `docker-compose.quick.yml`
- Motivo: Detectar si el problema está en puertos comunes o en configuración

### 4. **Creación de docker-compose.quick.yml** ✓
- Usa imágenes preexistentes (sin buildear)
- Evita problemas de timeout con descargas
- Contiene todas las configuraciones necesarias

### 5. **Todos los Contenedores Levantados** ✓
```
✓ miconsul-app     (puerto 8100)
✓ miconsul-db      (puerto 3306)
✓ n8n-integrated   (puerto 5678)
✓ n8n-postgres     (puerto 5432)
✓ miconsul-redis   (puerto 6379)
✓ miconsul-tunnel  (Cloudflare)
```

---

## 🚧 Problemas Encontrados y Soluciones

### Problema 1: Dominio `miconsulapp.com` Ocupado
- **Error:** "An A, AAAA, or CNAME record with that host already exists"
- **Solución:** Cambiar a dominio `cmassalud.com` (confirmado disponible)

### Problema 2: Túnel ID Incorrecto
- **Causa:** El `TunnelID` 57e2eb06-5f80-4e63-8ddd-552ba0df3d0b estaba configurado para `miconsulapp.com`
- **Estado del Túnel:** "Unauthorized: Tunnel not found"
- **Próximo Paso:** Crear nuevo túnel en Cloudflare específicamente para `cmassalud.com`

---

## 📝 Archivos Modificados

### 1. `.env.integrated`
```env
# Agregado:
TRUST_PROXY=true
```

### 2. `cloudflared/config.yml`
```yaml
tunnel: 57e2eb06-5f80-4e63-8ddd-552ba0df3d0b
credentials-file: /etc/cloudflared/credentials.json

ingress:
  - hostname: n8n.cmassalud.com
    service: http://n8n:5678
  - hostname: app.cmassalud.com
    service: http://miconsul-app:80
  - service: http_status:404
```

### 3. `docker-compose.quick.yml` (NUEVO)
- Puerto MiConsul: `8100`
- Usa imágenes preexistentes
- Sin buildear Dockerfiles

---

## 🔴 Estado Actual (End of Day)

**Contenedores:** ✅ Todos levantados y saludables  
**Puertos Locales:** ✅ Listos
- `http://localhost:8100` → MiConsul
- `http://localhost:5678` → n8n

**Cloudflare Tunnel:** ❌ Necesita Nuevo Túnel
- Túnel actual usa `miconsulapp.com` (incorrecto)
- Necesita crear uno nuevo para `cmassalud.com`

---

## 🎬 Próximos Pasos (MAÑANA)

### Paso 1: Crear Nuevo Túnel en Cloudflare
1. Ir a **Zero Trust** → **Networks** → **Tunnels**
2. Click en **"Create a tunnel"**
3. Tipo: **Cloudflared**
4. Nombre: `cmassalud-main`
5. Crear y obtener:
   - `Tunnel ID` (nuevo)
   - `Tunnel Secret` (nuevo)

### Paso 2: Configurar Rutas en Cloudflare
1. **Ruta 1:**
   - Subdomain: `n8n`
   - Domain: `cmassalud.com`
   - Service: `http://localhost:5678`

2. **Ruta 2:**
   - Subdomain: `app`
   - Domain: `cmassalud.com`
   - Service: `http://localhost:8100`

### Paso 3: Actualizar Credenciales
1. Proporcionar nuevo `Tunnel ID` y `Tunnel Secret`
2. Actualizar `cloudflared/credentials.json`
3. Actualizar `cloudflared/config.yml` con el nuevo TunnelID

### Paso 4: Reiniciar Túnel
```bash
docker restart miconsul-tunnel
docker logs miconsul-tunnel --tail 20
```

### Paso 5: Testear
```
✓ http://localhost:8100          (MiConsul local)
✓ http://localhost:5678          (n8n local)
✓ https://app.cmassalud.com      (MiConsul vía Cloudflare)
✓ https://n8n.cmassalud.com      (n8n vía Cloudflare)
```

---

## 📊 Puertos Configurados

| Aplicación | Puerto Local | Puerto Contenedor | Dominio Cloudflare | Protocolo |
|-----------|-------------|------------------|-------------------|-----------|
| MiConsul | 8100 | 80 | app.cmassalud.com | HTTP→HTTPS |
| n8n | 5678 | 5678 | n8n.cmassalud.com | HTTP→HTTPS |
| MySQL | 3306 | 3306 | - (interno) | TCP |
| PostgreSQL | 5432 | 5432 | - (interno) | TCP |
| Redis | 6379 | 6379 | - (interno) | TCP |

---

## 🔑 Credenciales Actuales (NO VÁLIDAS PARA cmassalud.com)

```json
{
  "AccountTag": "ACCOUNT_TAG",
  "TunnelSecret": "TUNNEL_SECRET",
  "TunnelID": "TUNNEL_ID"
}
```
⚠️ Estas credenciales son para `miconsulapp.com`, no para `cmassalud.com`

---

## 📁 Archivos a Usar Mañana

```
n8n-docker-v2/
├── docker-compose.quick.yml          ← USAR ESTE
├── .env.integrated                   ← YA CON TRUST_PROXY=true
├── cloudflared/
│   ├── config.yml                    ← ACTUALIZAR CON NUEVO TUNNEL ID
│   └── credentials.json              ← ACTUALIZAR CON NUEVAS CREDENCIALES
```

---

## 💡 Notas Importantes

1. **Puerto 8100:** Fue elegido deliberadamente para evitar conflictos con puertos comunes (8000, 3000, etc.)
2. **cmassalud.com:** Es el dominio que ya está disponible en tu cuenta Cloudflare
3. **Credenciales:** NUNCA hacer push a Git (están en .gitignore)
4. **Red Docker:** miconsul_network conecta todos los contenedores internamente

---

## 📞 Información de Contacto

Si algo se rompe mañana:
1. Ejecutar: `docker ps` (verificar que todos los contenedores estén UP)
2. Ejecutar: `docker logs miconsul-tunnel --tail 50` (revisar errores del túnel)
3. Revisar: `cloudflared/config.yml` (verificar TunnelID y dominios)
4. Revisar: `cloudflared/credentials.json` (verificar que no esté vacío)

---

## 🎯 Meta Final

Una vez completado mañana, tendremos:

✅ **MiConsul** accesible en:
- `http://localhost:8100` (local)
- `https://app.cmassalud.com` (internet seguro)

✅ **n8n** accesible en:
- `http://localhost:5678` (local)
- `https://n8n.cmassalud.com` (internet seguro)

✅ Ambos con:
- HTTPS automático (certificados Cloudflare)
- Sin abrir puertos en firewall
- Comunicación interna Docker entre aplicaciones
- Escalable y seguro

---

**Documento preparado por:** Gordon  
**Para reanudar mañana:** Solicitar nuevo Tunnel ID y Tunnel Secret de Cloudflare para cmassalud.com  
**Versión:** 1.0
