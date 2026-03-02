# 🔧 Mantenimiento del Servidor

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te enseñará a mantener tu servidor funcionando correctamente.
> 
> ⏱️ **Tiempo de lectura:** 15 minutos

---

## 📋 Tareas de Mantenimiento

| Frecuencia | Tarea |
|------------|-------|
| **Diario** | Verificar estado de servicios |
| **Semanal** | Respaldar base de datos |
| **Mensual** | Actualizar software |
| **Mensual** | Limpiar recursos |

---

## 📊 Comandos Diarios

### Ver estado de contenedores

```bash
# Ver contenedores activos
docker ps

# Ver todos los contenedores
docker ps -a

# Ver estado con docker compose
docker compose ps
```

### Ver logs

```bash
# Logs de un servicio
docker logs miconsul-app
docker logs n8n
docker logs miconsul-db

# Logs en tiempo real
docker logs -f n8n

# Últimas 50 líneas
docker logs --tail 50 n8n
```

### Ver recursos

```bash
# Uso de CPU y memoria
docker stats
```

```
CONTAINER ID   NAME          CPU %   MEM USAGE / LIMIT     MEM %
a1b2c3d4e5f6   miconsul-app  0.12%   256MiB / 512MiB       50.00%
b2c3d4e5f6a1   n8n           0.50%   512MiB / 1GiB        50.00%
```

---

## 💾 Respaldos (Backups)

### Respaldar MySQL

```bash
# Crear carpeta de backups
mkdir -p /opt/backups

# Respaldar base de datos
docker exec miconsul-db mysqldump -u root -pTuPassword miconsul_uno > /opt/backups/miconsul_$(date +%Y%m%d).sql

#压缩 (opcional)
gzip /opt/backups/miconsul_$(date +%Y%m%d).sql
```

### Respaldar n8n workflows

```bash
# Respaldar volumen de n8n
docker run --rm -v n8n_data:/data -v /opt/backups:/backup alpine tar czf /backup/n8n_$(date +%Y%m%d).tar.gz /data
```

### Script automático de backup

```bash
# Crear script
sudo nano /opt/backup.sh
```

Contenido:

```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/opt/backups"
mkdir -p $BACKUP_DIR

# Backup MySQL
docker exec miconsul-db mysqldump -u root -p$MYSQL_ROOT_PASSWORD miconsul_uno | gzip > $BACKUP_DIR/miconsul_$DATE.sql.gz

# Backup n8n
docker run --rm -v n8n_data:/data -v $BACKUP_DIR:/backup alpine tar czf $BACKUP_DIR/n8n_$DATE.tar.gz /data

# Mantener solo últimos 7 días
find $BACKUP_DIR -name "*.sql.gz" -mtime +7 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +7 -delete

echo "Backup completado: $DATE"
```

```bash
# Dar permisos
chmod +x /opt/backup.sh
```

### Programar backup automático

```bash
# Editar crontab
crontab -e
```

Añadir línea para ejecutar diario a las 2 AM:

```
0 2 * * * /opt/backup.sh >> /var/log/backup.log 2>&1
```

---

## 🔄 Actualizaciones

### Actualizar MiConsul

```bash
# Ir al directorio
cd /opt/miconsul

# Detener servicios
docker compose down

# Actualizar código (si usas git)
git pull

# Descargar nuevas imágenes
docker compose pull

# Recrear contenedores
docker compose up -d
```

### Actualizar Docker

```bash
# Ubuntu
sudo apt update
sudo apt upgrade docker-ce docker-ce-cli containerd.io

# Reiniciar Docker
sudo systemctl restart docker
```

---

## 🧹 Limpieza

### Limpiar recursos no usados

```bash
# Contenedores detenidos
docker container prune -f

# Imágenes sin usar
docker image prune -a -f

# Volúmenes huérfanos
docker volume prune -f

# Limpieza completa
docker system prune -a -f --volumes
```

---

## 🛡️ Seguridad

### Cambiar contraseñas regularmente

```bash
# Editar .env
cd /opt/miconsul
nano .env

# Cambiar:
# - MYSQL_ROOT_PASSWORD
# - MYSQL_PASSWORD
# - N8N_BASIC_AUTH_PASSWORD
# - POSTGRES_PASSWORD

# Recrear contenedores
docker compose up -d
```

### Actualizar Ubuntu

```bash
sudo apt update && sudo apt upgrade -y
sudo reboot
```

---

## 📈 Monitoreo

### Crear script de monitoreo

```bash
sudo nano /opt/monitor.sh
```

Contenido:

```bash
#!/bin/bash
echo "=== MiConsul - Estado del Servidor ==="
echo "Fecha: $(date)"
echo ""
echo "Contenedores:"
docker ps --format "table {{.Names}}\t{{.Status}}\t{{.Ports}}"
echo ""
echo "Uso de recursos:"
docker stats --no-stream --format "table {{.Name}}\t{{.CPUPerc}}\t{{.MemUsage}}"
echo ""
echo "Últimos errores en MiConsul:"
docker logs --tail 3 miconsul-app 2>&1 | grep -i error || echo "Sin errores"
echo ""
echo "Últimos errores en n8n:"
docker logs --tail 3 n8n 2>&1 | grep -i error || echo "Sin errores"
```

```bash
chmod +x /opt/monitor.sh

# Ejecutar
/opt/monitor.sh
```

---

## 🔥 Recuperación ante Problemas

### Si MiConsul no responde

```bash
# Reiniciar contenedor
docker restart miconsul-app

# Ver logs
docker logs miconsul-app
```

### Si n8n no responde

```bash
# Reiniciar
docker restart n8n

# Ver logs
docker logs n8n
```

### Si la base de datos no conecta

```bash
# Reiniciar MySQL
docker restart miconsul-db

# Verificar
docker logs miconsul-db
```

### Si todo falla: Reinicio completo

```bash
# Detener todo
docker compose down

# Eliminar volúmenes (⚠️ PIERDES DATOS)
# docker compose down -v

# Iniciar de nuevo
docker compose up -d
```

---

## 📅 Calendario de Mantenimiento

| Día | Tarea |
|-----|-------|
| **Lunes** | Verificar estado con `docker ps` |
| **Miércoles** | Revisar logs de errores |
| **Viernes** | Respaldar base de datos |
| **Mes** | Actualizar software |
| **Mes** | Limpiar recursos |

---

## ✅ Checklist

- [ ] Sé cómo ver el estado de contenedores
- [ ] Sé cómo ver los logs
- [ ]Tengo script de backup configurado
- [ ] Sé cómo actualizar MiConsul
- [ ] Sé cómo reiniciar servicios

---

## 📞 Si Necesitas Ayuda

1. **Logs**: `docker compose logs`
2. **Estado**: `docker ps`
3. **Recursos**: `docker stats`
4. **Soporte**: Crea un issue en GitHub

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
