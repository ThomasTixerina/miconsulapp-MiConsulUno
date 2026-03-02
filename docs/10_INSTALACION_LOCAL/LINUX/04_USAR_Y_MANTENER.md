# 🔧 Usar y Mantener MiConsul en Linux

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te enseñará a usar MiConsul, n8n y los comandos básicos de mantenimiento.
> 
> ⏱️ **Tiempo estimado:** 15-20 minutos

---

## 📋 Servicios que Tienes

Después de la instalación, tienes estos servicios funcionando:

| Servicio | URL | Descripción |
|----------|-----|-------------|
| **MiConsul** | http://localhost:8000 | Gestión del consultorio |
| **n8n** | http://localhost:5678 | Automatizaciones |
| **MySQL** | localhost:3306 | Base de datos |
| **PostgreSQL** | localhost:5432 | Base de datos n8n |
| **Redis** | localhost:6379 | Cache y colas |

---

## 🌐 Paso 1: Acceder a las Aplicaciones

### Acceder a MiConsul

1. Abre tu navegador
2. Ve a: `http://localhost:8000`
3. Login con:
   - Usuario: `admin`
   - Contraseña: `admin` (cambia inmediatamente)

### Acceder a n8n

1. Ve a: `http://localhost:5678`
2. Login con el email y contraseña que configuraste en .env

---

## 🔧 Comandos Básicos de Docker

### Ver estado de contenedores

```bash
# Ver contenedores activos
docker ps

# Ver todos los contenedores (incluidos detenidos)
docker ps -a

# Ver estado en formato tabla
docker compose ps
```

### Ver logs

```bash
# Ver logs de un servicio específico
docker logs miconsul-app
docker logs n8n
docker logs miconsul-db

# Ver logs en tiempo real
docker logs -f n8n

# Últimas 50 líneas
docker logs --tail 50 n8n
```

### Reiniciar servicios

```bash
# Reiniciar un servicio
docker restart miconsul-app
docker restart n8n

# Reiniciar todos los servicios
docker compose restart
```

### Detener e iniciar

```bash
# Detener todos los servicios
docker compose down

# Iniciar todos los servicios
docker compose up -d

# Detener un servicio específico
docker stop n8n

# Iniciar un servicio específico
docker start n8n
```

---

## 🔄 Actualizar MiConsul

### Paso a paso

```bash
# 1. Ir a la carpeta
cd ~/MiConsulApp

# 2. Detener servicios
docker compose down

# 3. Actualizar código (si usas git)
git pull

# 4. Descargar nuevas imágenes
docker compose pull

# 5. Recrear contenedores
docker compose up -d
```

---

## 💾 Respaldos (Backups)

### Respaldar base de datos MySQL

```bash
# Crear carpeta de backups
mkdir -p ~/backups

# Respaldar MySQL
docker exec miconsul-db mysqldump -u root -pTuPassword mysql > ~/backups/miconsul_$(date +%Y%m%d).sql

# Ver backups
ls -la ~/backups/
```

### Restaurar base de datos

```bash
# Restaurar desde backup
docker exec -i miconsul-db mysql -u root -pTuPassword miconsul_uno < ~/backups/miconsul_20260226.sql
```

### Respaldar datos de n8n

```bash
# Volumen de n8n
docker run --rm -v n8n_data:/data -v $(pwd)/backup_n8n:/backup alpine tar czf /backup/n8n_$(date +%Y%m%d).tar.gz /data
```

---

## 🧹 Limpieza y Mantenimiento

### Limpiar recursos no usados

```bash
# Eliminar contenedores detenidos
docker container prune -f

# Eliminar imágenes sin usar
docker image prune -a -f

# Eliminar volúmenes huérfanos
docker volume prune -f

# Limpieza completa
docker system prune -a -f --volumes
```

### Ver uso de recursos

```bash
# Ver uso de recursos
docker stats
```

```
CONTAINER ID   NAME          CPU %   MEM USAGE / LIMIT     MEM %   NET I/O           BLOCK I/O
a1b2c3d4e5f6   miconsul-app  0.12%   256MiB / 512MiB       50.00%  1.2MB / 500KB     10MB / 0B
b2c3d4e5f6a1   n8n           0.50%   512MiB / 1GiB        50.00%  5MB / 2MB         20MB / 0B
```

---

## 🔒 Seguridad

### Cambiar contraseñas regularmente

```bash
# 1. Detener servicios
docker compose down

# 2. Editar .env
nano .env

# 3. Cambiar:
# - MYSQL_ROOT_PASSWORD
# - MYSQL_PASSWORD
# - N8N_BASIC_AUTH_PASSWORD
# - POSTGRES_PASSWORD
# - REDIS_PASSWORD

# 4. Guardar y salir (Ctrl+O, Enter, Ctrl+X)

# 5. Recrear contenedores
docker compose up -d
```

### Actualizar Docker regularmente

```bash
# Actualizar Docker Engine
sudo apt update && sudo apt upgrade docker-ce docker-ce-cli containerd.io

# Reiniciar
sudo systemctl restart docker
```

---

## 📊 Monitoreo

### Crear script de monitoreo

```bash
# Crear archivo
nano ~/monitor.sh
```

Contenido:

```bash
#!/bin/bash
echo "=== Estado de MiConsul ==="
echo ""
echo "Contenedores:"
docker ps --format "table {{.Names}}\t{{.Status}}\t{{.Ports}}"
echo ""
echo "Uso de recursos:"
docker stats --no-stream --format "table {{.Name}}\t{{.CPUPerc}}\t{{.MemUsage}}"
echo ""
echo "Últimos errores:"
docker logs --tail 5 miconsul-app 2>&1 | grep -i error
```

```bash
# Dar permisos
chmod +x ~/monitor.sh

# Ejecutar
~/monitor.sh
```

---

## 🆘 Solución de Problemas

### MiConsul no carga

```bash
# Verificar logs
docker logs miconsul-app

# Reiniciar
docker restart miconsul-app
```

### n8n no carga

```bash
# Verificar logs
docker logs n8n

# Verificar base de datos
docker exec n8n-postgres pg_isready -U n8n
```

### No puedo conectar a MySQL

```bash
# Verificar que MySQL está corriendo
docker ps | grep mysql

# Ver logs
docker logs miconsul-db

# Probar conexión
docker exec -it miconsul-db mysql -u miconsul_uno -p
```

### Docker consume mucha memoria

```bash
# Ver qué consume
docker stats

# Limitar memoria de un contenedor
docker update --memory=512m --memory-swap=1g n8n

# Luego reiniciar
docker restart n8n
```

---

## 📅 Tareas de Mantenimiento Recomendadas

| Frecuencia | Tarea |
|------------|-------|
| **Diario** | Verificar que servicios están corriendo |
| **Semanal** | Respaldar base de datos |
| **Mensual** | Actualizar Docker y contenedores |
| **Mensual** | Limpiar recursos no usados |

---

## 📞 Obtener Ayuda

Si tienes problemas:

1. **Revisa los logs:**
   ```bash
   docker compose logs
   ```

2. **Verifica el estado:**
   ```bash
   docker ps
   ```

3. **Consulta la documentación:**
   - GitHub: github.com/ThomasTixerina/miconsul-installer
   - Wiki: (en construcción)

---

## ✅ Checklist de Mantenimiento

- [ ] Sé cómo ver el estado de los contenedores
- [ ] Sé cómo ver los logs
- [ ] Sé cómo reiniciar un servicio
- [ ] Sé cómo hacer un backup
- [ ] Tengo un script de monitoreo
- [ ] Conozco las tareas de mantenimiento

---

## ➡️ Próximos Pasos

1. **Configura los 6 workflows esenciales** - Automatizaciones para tu consultorio
2. **Integra con Google Calendar** - Sincroniza citas
3. **Configura WhatsApp** - Comunicación con pacientes

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
