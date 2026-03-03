# Cambios Realizados - 03/03/2026

## Estado del Repo

**Branch actual**: `distribucion-installer`

**Objetivo**: Dejar el repo "ZIP deployable / copy-paste deployable" para levantar MiConsulUno + n8n

---

## Cambios Realizados

### 1. Archivos Modificados

#### `.gitignore` (root)
- Agregado ignore para:
  - `**/.svn/`
  - `**/.ftpquota`
  - `*.log`
  - `apache_error.log`

#### `docker-compose.yml` (root y distribucion/)
- Cambiado `CLOUDFLARE_TUNNEL_TOKEN?` a `${CLOUDFLARE_TUNNEL_TOKEN:-}` (evita error si no está configurado)
- Cambiado `NGROK_AUTHTOKEN?` a `${NGROK_AUTHTOKEN:-}`

#### `install.sh` (root y distribucion/)
- Agregado input para puertos de DB (MySQL, PostgreSQL, Redis)
- Cambiado a `docker compose up -d --remove-orphans`

#### `install.bat`
- Agregado input para puertos de DB (MySQL, PostgreSQL, Redis)

#### `distribucion/.env.example`
- Actualizado con puertos configurables

---

### 2. Estado de Git

**Archivos staged** (de trabajo anterior):
- `distribucion/.env.example`
- `distribucion/MiConsulUno/` (vendorizado)
- `distribucion/n8n-docker-v2/`

**Archivos unstaged** (no commiteados):
- `.vscode/cline_mcp_settings.json`
- `MiConsulUno` (submodule modificado)
- `distribucion/MiConsulUno/app/administracion/crearmodificarservicio.php`
- `distribucion/MiConsulUno/app/administracion/crearservicio.php`
- `distribucion/MiConsulUno/app/caja/application/controllers/sales.php`
- `distribucion/MiConsulUno/app/expediente/colonias.php`
- `distribucion/MiConsulUno/app/ncaja/sales.php`
- `distribucion/MiConsulUno/app/vercaja/application/controllers/sales.php`
- `n8n-docker-v2` (submodule modificado)

---

### 3. Prueba de Instalador (distribucion/)

Se ejecutó `install.sh` en `distribucion/`:
- Input dado: App=18000, n8n=15678, MySQL=13306, PostgreSQL=15432, Redis=16379
- Build de PHP exitoso (~5 min)
- Contenedores iniciados: n8n-db, redis, miconsul-db, n8n, miconsul-app
- **Error**: miconsul-db healthcheck falló (contenedor unhealthy)

---

### 4. Problema Identificado

El healthcheck de MySQL en el Dockerfile está fallando:
```
dependency failed to start: container disttest-miconsul-db-1 is unhealthy
```

**Posible causa**: El healthcheck usa `mysqladmin ping` pero la contraseña root no está llegando correctamente al contenedor.

---

## Pendiente por Hacer

### Tarea 1: Arreglar healthcheck de MySQL
- Revisar `distribucion/MiConsulUno/db_build/Dockerfile`
- Ajustar healthcheck para usar variable correcta

### Tarea 2: Commit de cambios
- Hacer commit de todos los cambios hechos

### Tarea 3: Prueba final del instalador
- Una vez arreglado el healthcheck, probar de nuevo

### Tarea 4: ZIP deployable
- Crear ZIP del directorio `distribucion/`

### Tarea 5: Documentación
- Actualizar README si es necesario

### Tarea 6: GitHub
- Push de cambios al remoto

---

## Comandos Útiles para Continuar

```bash
# Ver logs del contenedor MySQL
docker logs disttest-miconsul-db-1

# Ver estado de contenedores
docker ps -a

# Rebuild sin cache
docker compose build --no-cache

# Down y up limpio
docker compose down -v
docker compose up -d
```
