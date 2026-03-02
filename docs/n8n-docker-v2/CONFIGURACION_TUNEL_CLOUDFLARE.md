# 🔒 Configuración de Túnel Cloudflare - MiConsul + n8n

**Fecha:** 25 de Febrero, 2026  
**Responsable:** Gordon (Docker AI Assistant)  
**Destinatario:** Antigravity  
**Estatus:** ✅ Completado

---

## 📋 Resumen Ejecutivo

Se ha configurado un **Túnel Permanente de Cloudflare** para exponer de forma segura ambas aplicaciones (MiConsul + n8n) con HTTPS automático, sin necesidad de abrir puertos en el firewall local.

### URLs Finales
- **MiConsul:** https://app.miconsulapp.com
- **n8n:** https://n8n.miconsulapp.com

---

## 🏗️ Arquitectura Implementada

```
Internet (Cloudflare Edge)
        ↓
  Túnel Cloudflare (TUNNEL_ID)
        ↓
   Docker Host (localhost)
    ↙        ↘
MiConsul      n8n
localhost:8000  localhost:5678
```

### Red Docker
- **Nombre:** `miconsul_network`
- **Tipo:** Bridge
- **Componentes:**
  - miconsul-app (PHP 5.6 + Apache)
  - miconsul-db (MySQL 5.7)
  - n8n-integrated (Workflow Engine)
  - n8n-postgres (PostgreSQL 15)
  - miconsul-redis (Redis 7)
  - miconsul-tunnel (Cloudflare Tunnel)

---

## 📁 Archivos Modificados

### 1. `.env.integrated` — Variables de Entorno

**Cambio Principal:** Agregar `TRUST_PROXY=true`

```env
# ----- n8n Configuration -----
N8N_PORT=5678
N8N_PROTOCOL=https
NODE_ENV=production
N8N_BASIC_AUTH_ACTIVE=true
 N8N_BASIC_AUTH_USER=admin@example.com
 N8N_BASIC_AUTH_PASSWORD=CHANGE_ME
TRUST_PROXY=true  ← NUEVO: Permite que n8n confíe en headers de proxy

# ----- Cloudflare / Webhooks -----
WEBHOOK_URL=https://n8n.miconsulapp.com/
N8N_EDITOR_BASE_URL=https://n8n.miconsulapp.com/
```

**¿Por qué `TRUST_PROXY=true`?**
- Cloudflare agrega headers `X-Forwarded-For` a todas las peticiones
- n8n necesita confiar en estos headers para obtener la IP correcta del cliente
- Sin esto, n8n mostraba error: `ERR_ERL_UNEXPECTED_X_FORWARDED_FOR`

---

### 2. `cloudflared/config.yml` — Configuración del Túnel

**Estado Anterior:**
```yaml
tunnel: 57e2eb06-5f80-4e63-8ddd-552ba0df3d0b
credentials-file: /etc/cloudflared/credentials.json

ingress:
  - hostname: n8n.miconsulapp.com
    service: http://n8n:5678
  - service: http_status:404
```

**Estado Actual (Modificado):**
```yaml
tunnel: 57e2eb06-5f80-4e63-8ddd-552ba0df3d0b
credentials-file: /etc/cloudflared/credentials.json

ingress:
  - hostname: n8n.miconsulapp.com
    service: http://n8n:5678
  - hostname: app.miconsulapp.com      ← NUEVO: Agregar MiConsul
    service: http://miconsul-app:80   ← NUEVO: Apunta al puerto 80 del contenedor
  - service: http_status:404
```

**Explicación:**
- El túnel recibe tráfico de ambos dominios
- Cada petición a `n8n.miconsulapp.com` se enruta a `http://n8n:5678` (contenedor)
- Cada petición a `app.miconsulapp.com` se enruta a `http://miconsul-app:80` (contenedor)
- La última línea captura cualquier dominio no configurado y devuelve 404

**URLs de Dominios vs Puertos Locales:**

| Dominio | → | Contenedor | Puerto |
|---------|---|-----------|--------|
| n8n.miconsulapp.com | → | n8n | 5678 |
| app.miconsulapp.com | → | miconsul-app | 80 |

---

### 3. `cloudflared/credentials.json` — Credenciales del Túnel

```json
{
  "AccountTag": "ACCOUNT_TAG",
  "TunnelSecret": "TUNNEL_SECRET",
  "TunnelID": "TUNNEL_ID"
}
```

**Componentes:**
- **AccountTag:** Identificador de la cuenta Cloudflare
- **TunnelSecret:** Clave privada del túnel (MANTENER SEGURA - no publicar)
- **TunnelID:** UUID único del túnel

**Nota Importante:** Este archivo NO debe ser versionado en Git (ya está en `.gitignore`)

---

### 4. `docker-compose.integrated.yml` — Servicio Cloudflare

**Sección del Túnel (sin cambios funcionales, solo clarificación):**

```yaml
  # ====================================================
  # 6. Cloudflare Tunnel — Permanent HTTPS with Token
  # ====================================================
  cloudflared:
    image: cloudflare/cloudflared:latest
    container_name: miconsul-tunnel
    command: tunnel --config /etc/cloudflared/config.yml run
    volumes:
      - ./cloudflared:/etc/cloudflared  ← Monta config.yml y credentials.json
    restart: unless-stopped
    depends_on:
      - n8n                              ← Espera a que n8n esté listo
    networks:
      - miconsul_network                 ← Conecta al puente compartido
```

**¿Cómo funciona?**
1. El contenedor lee `config.yml` y `credentials.json` desde el volumen
2. Se conecta a Cloudflare usando el `TunnelID` y `TunnelSecret`
3. Establece 4 conexiones redundantes a diferentes servidores Cloudflare
4. Rutea el tráfico según las reglas del `ingress`

---

## 🔧 Cambios Realizados Paso a Paso

### Paso 1: Limpiar Imágenes No Utilizadas
```bash
docker rmi cloudflare/cloudflared:latest ghcr.io/github/github-mcp-server:latest \
  miconsul-mysql:integrated n8n-docker-v2-miconsul-app:latest n8nio/n8n:latest -f
docker image prune -f
```
**Resultado:** Se liberaron ~5GB de espacio en disco

### Paso 2: Iniciar Docker Desktop
```
Windows: Clic en Docker Desktop en menú Inicio
Esperar a que el ícono esté verde en la bandeja del sistema
```

### Paso 3: Levantar los Contenedores
```bash
cd C:\Users\user\n8n-miconsul\n8n-docker-v2
docker-compose -f docker-compose.integrated.yml --env-file .env.integrated up -d
```

**Contenedores activos:**
- ✅ miconsul-app (PHP/Apache) — Puerto 8000
- ✅ miconsul-db (MySQL 5.7) — Puerto 3306
- ✅ n8n-integrated (n8n) — Puerto 5678
- ✅ n8n-postgres (PostgreSQL 15) — Puerto 5432
- ✅ miconsul-redis (Redis 7) — Puerto 6379
- ✅ miconsul-tunnel (Cloudflare) — Sin puerto local

### Paso 4: Diagnosticar Error de Proxy
```
Problema: ValidationError - X-Forwarded-For header sin trust proxy
Solución: Agregar TRUST_PROXY=true al .env.integrated
Resultado: Error desaparece ✅
```

### Paso 5: Actualizar config.yml del Túnel
```
Antes: Solo n8n.miconsulapp.com
Después: Ambos dominios (n8n + app)
```

### Paso 6: Reiniciar Contenedor del Túnel
```bash
docker restart miconsul-tunnel
```

**Verificación:**
```
docker logs miconsul-tunnel --tail 20
```

**Esperado:**
```
INF Registered tunnel connection connIndex=0 connection=10c1f180-... ip=198.41.200.63 location=dfw06 protocol=quic
INF Registered tunnel connection connIndex=1 connection=dc5a32dd-... ip=198.41.192.227 location=qro01 protocol=quic
INF Registered tunnel connection connIndex=2 connection=ba41ff9b-... ip=198.41.192.77 location=qro01 protocol=quic
INF Registered tunnel connection connIndex=3 connection=27d23165-... ip=198.41.200.193 location=dfw06 protocol=quic
```
✅ **4 conexiones = Túnel activo**

---

## 🔐 Seguridad Implementada

### 1. HTTPS Automático
- Certificado SSL/TLS generado automáticamente por Cloudflare
- Válido en todos los navegadores
- Renovación automática (sin intervención manual)

### 2. Aislamiento de Red
- Las aplicaciones NO están expuestas directamente en internet
- No se abrieron puertos en el firewall del sistema
- Solo Cloudflare puede conectar al túnel

### 3. Credenciales Protegidas
- `credentials.json` contiene secretos (no publicado en Git)
- `TunnelSecret` nunca se expone en URLs o logs
- Políticas de acceso en Cloudflare dashboard

### 4. Headers Seguros
- Cloudflare agrega automáticamente:
  - `X-Forwarded-Proto: https`
  - `X-Forwarded-For: <IP real del cliente>`
  - `CF-Connecting-IP: <IP real>`
  - `CF-Ray: <Identificador de request>`

---

## 📊 Configuración de Rutas (Ingress Rules)

| # | Dominio | Destino | Puerto | Función |
|---|---------|---------|--------|---------|
| 1 | n8n.miconsulapp.com | n8n | 5678 | Workflow Engine |
| 2 | app.miconsulapp.com | miconsul-app | 80 | Aplicación Legacy |
| 3 | * (otro) | - | - | 404 Not Found |

---

## 🌐 Acceso a las Aplicaciones

### MiConsul
```
URL:        https://app.miconsulapp.com
Protocolo:  HTTPS (automático)
Redirección: Cloudflare → localhost:8000
```

### n8n
```
URL:        https://n8n.miconsulapp.com
Usuario:    admin@example.com
Contraseña: CHANGE_ME
Protocolo:  HTTPS (automático)
Redirección: Cloudflare → localhost:5678
```

---

## 🔍 Troubleshooting

### El túnel no se conecta
```bash
# Verificar logs
docker logs miconsul-tunnel --tail 30

# Buscar errores:
# - "no such host" → Problema DNS (verificar resolver)
# - "Connection terminated" → Credenciales inválidas
# - "address already in use" → Puerto local en uso
```

### n8n muestra error de proxy
```bash
# Verificar que TRUST_PROXY=true esté en .env.integrated
cat .env.integrated | grep TRUST_PROXY

# Reiniciar n8n
docker restart n8n-integrated
```

### MiConsul no responde
```bash
# Verificar que el contenedor esté saludable
docker ps | grep miconsul-app

# Ver logs
docker logs miconsul-app --tail 50

# Verificar conectividad
docker exec miconsul-tunnel curl http://miconsul-app:80
```

### Certificado SSL invalido
```
Causa: Dominio no configurado en Cloudflare
Solución: Agregar dominio en Cloudflare dashboard
```

---

## 📝 Variables de Entorno Clave

```env
# URL pública del editor n8n
N8N_EDITOR_BASE_URL=https://n8n.miconsulapp.com/

# URL para webhooks (workflows que reciben peticiones HTTP)
WEBHOOK_URL=https://n8n.miconsulapp.com/

# Confiar en headers de proxy (Cloudflare)
TRUST_PROXY=true

# Protocolo debe ser HTTPS (no HTTP)
N8N_PROTOCOL=https
```

---

## 🚀 Comandos Útiles

```bash
# Iniciar todo
docker-compose -f docker-compose.integrated.yml --env-file .env.integrated up -d

# Ver estado de contenedores
docker-compose -f docker-compose.integrated.yml --env-file .env.integrated ps

# Ver logs de un servicio
docker logs miconsul-tunnel -f          # Túnel
docker logs n8n-integrated -f           # n8n
docker logs miconsul-app -f             # MiConsul

# Reiniciar un servicio
docker restart miconsul-tunnel

# Detener todo
docker-compose -f docker-compose.integrated.yml --env-file .env.integrated down

# Verificar red Docker
docker network inspect miconsul_network
```

---

## ✅ Checklist de Validación

- [x] Docker Desktop iniciado
- [x] Todos los contenedores en estado "Up"
- [x] Túnel Cloudflare con 4 conexiones registradas
- [x] `TRUST_PROXY=true` en `.env.integrated`
- [x] `config.yml` con ambos dominios configurados
- [x] Credenciales en `credentials.json`
- [x] n8n accesible en https://n8n.miconsulapp.com
- [x] MiConsul accesible en https://app.miconsulapp.com
- [x] Certificados HTTPS válidos
- [x] Sin errores de proxy en logs de n8n

---

## 📞 Contacto / Soporte

Para reportar problemas o modificaciones:
1. Revisar logs: `docker logs <container_name>`
2. Verificar config en `cloudflared/config.yml`
3. Confirmar variables en `.env.integrated`
4. Consultar Cloudflare dashboard para estado del túnel

---

**Documento generado por:** Gordon  
**Última actualización:** 25/02/2026  
**Versión:** 1.0
