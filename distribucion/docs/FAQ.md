# FAQ - Preguntas Frecuentes

## 🚀 Instalación

### Docker no está instalado
**Problema**: Al ejecutar `install.bat` o `install.sh`, dice "Docker no encontrado"

**Solución**:
1. Descarga Docker Desktop desde https://docker.com
2. Instala y ejecuta Docker Desktop
3. Espera a que diga "Docker is running"

---

### Puerto ya en uso
**Problema**: Error "port is already allocated"

**Solución**:
1. Edita `.env` y cambia el puerto:
   ```
   APP_PORT=8001
   N8N_PORT=5679
   ```
2. ODetén el otro servicio que usa ese puerto

---

### Error de permisos (Linux/Mac)
**Problema**: "Permission denied" al ejecutar install.sh

**Solución**:
```bash
chmod +x install.sh
./install.sh
```

---

## 🐳 Docker

### Contenedores no inician
**Problema**: Los contenedores停留在 "starting"

**Solución**:
```bash
# Ver logs
docker compose logs

# Reiniciar
docker compose restart
```

---

### Error de memoria
**Problema**: "Cannot create container"

**Solución**:
1. Abre Docker Desktop
2. Ve a Settings > Resources
3. Aumenta memoria a 4GB

---

## 🗄️ MySQL

### No conecta a MySQL
**Problema**: "Connection refused" o "Unknown host"

**Solución**:
1. Verifica que el contenedor esté corriendo: `docker ps`
2. El host debe ser `miconsul-db` (no localhost)
3. Verifica credenciales en `.env`

---

### Base de datos vacía
**Problema**: La aplicación dice "No such database"

**Solución**:
1. El script de instalación crea la DB automáticamente
2. Si no, ejecuta:
   ```bash
   docker exec -it miconsul-db mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS miconsul_uno;"
   ```

---

## 🌐 Red/Acceso

### No puedo acceder a localhost
**Problema**: http://localhost:8000 no responde

**Solución**:
1. Verifica contenedores: `docker compose ps`
2. Verifica puertos: `netstat -an | findstr 8000`
3. Windows: Desactiva firewall temporalmente o permite Docker

---

### Cambiar de localhost a dominio
**Problema**: Quiero usar mi dominio en lugar de localhost

**Solución**:
1. Edita `.env`:
   ```
   DOMAIN=miconsulapp.com
   N8N_PROTOCOL=https
   ```
2. Configura Cloudflare Tunnel (ver docs)
3. Actualiza DNS en Cloudflare

---

## 🤖 n8n

### No puedo acceder a n8n
**Problema**: http://localhost:5678 no responde

**Solución**:
```bash
# Ver logs de n8n
docker logs n8n

# Reiniciar
docker compose restart n8n
```

---

### Olvidé mi password de n8n
**Solución**:
1. Detén n8n: `docker compose stop n8n`
2. Edita `.env` y cambia `N8N_BASIC_AUTH_PASSWORD`
3. Inicia: `docker compose up -d n8n`

---

## 📱 WhatsApp (YCloud)

### No envía mensajes
**Problema**: YCloud conectado pero no envía

**Solución**:
1. Verifica API Key en `.env`
2. Verifica número sender
3. Revisa logs: `docker logs ycloud`

---

## 🔧 Problemas Generales

### Todo está lento
**Solución**:
```bash
# Ver uso de recursos
docker stats

# Limpiar contenedores no usados
docker system prune
```

---

### Error al actualizar
**Problema**: Después de `git pull` no funciona

**Solución**:
```bash
# Respaldar .env
cp .env .env.backup

# Reconstruir
docker compose down
docker compose build --no-cache
docker compose up -d
```

---

## 📞 Más Ayuda

1. **Logs**: `docker compose logs -f`
2. **Estado**: `docker compose ps`
3. **Reiniciar todo**: `docker compose restart`

---

## ✅ Checklist de Problemas

- [ ] Docker Desktop ejecutándose
- [ ] Puertos disponibles
- [ ] Credenciales correctas en .env
- [ ] Contenedores corriendo
- [ ] Logs sin errores
