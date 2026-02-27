# Guía de Despliegue - MiConsul V1

Esta guía describe el proceso completo de despliegue de MiConsul V1 a los diferentes entornos, configuración de Jenkins, manejo de variables de entorno y procedimientos de rollback.

## 📋 Tabla de Contenidos

1. [Visión General](#visión-general)
2. [Entornos](#entornos)
3. [Proceso de Despliegue](#proceso-de-despliegue)
4. [Configuración de Jenkins](#configuración-de-jenkins)
5. [Variables de Entorno](#variables-de-entorno)
6. [Deployment Manual](#deployment-manual)
7. [Rollback](#rollback)
8. [Verificación Post-Deployment](#verificación-post-deployment)
9. [Troubleshooting](#troubleshooting)

## 🌐 Visión General

MiConsul V1 utiliza un pipeline automatizado de CI/CD con Jenkins que se activa cuando se detectan cambios en el archivo `config.toml`. El proceso incluye construcción de imágenes Docker, push al registry interno y despliegue automático a los servidores.

### Flujo de Deployment

```
Cambio en config.toml
         ↓
    Git Push
         ↓
Jenkins detecta cambio (polling cada 1 min)
         ↓
Ejecuta Pipeline
    ├─ Checkout
    ├─ Get Secrets
    ├─ Extract Version
    ├─ Build Docker Image
    ├─ Push to Registry
    └─ Deploy to Server
         ↓
Aplicación desplegada
```

## 🏢 Entornos

### Configuración de Entornos

| Entorno | Branch | Servidor      | Puerto | Docker Network | URL                        |
|---------|--------|---------------|--------|----------------|----------------------------|
| Dev     | `dev`  | 192.168.1.197 | 7000   | miconsul-dev   | http://192.168.1.197:7000  |
| UAT     | `uat`  | 192.168.1.197 | 8000   | miconsul-uat   | http://192.168.1.197:8000  |
| Prod    | `main` | 192.168.1.197 | 9000   | miconsul       | http://192.168.1.197:9000  |

### Características por Entorno

#### Desarrollo (dev)
- **Propósito**: Desarrollo activo y pruebas tempranas
- **Estabilidad**: Baja - cambios frecuentes
- **Datos**: Datos de prueba, pueden ser resetados
- **Logs**: Nivel DEBUG habilitado
- **Acceso**: Solo equipo de desarrollo

#### UAT (User Acceptance Testing)
- **Propósito**: Pruebas de aceptación por usuarios
- **Estabilidad**: Media - cambios controlados
- **Datos**: Datos de prueba representativos de producción
- **Logs**: Nivel INFO
- **Acceso**: Equipo de desarrollo + stakeholders

#### Producción (main)
- **Propósito**: Sistema en uso por usuarios finales
- **Estabilidad**: Alta - solo cambios validados
- **Datos**: Datos reales, backups automáticos
- **Logs**: Nivel WARNING/ERROR
- **Acceso**: Controlado estrictamente

## 🚀 Proceso de Despliegue

### Pre-requisitos

1. Acceso al repositorio Git
2. Acceso a Jenkins
3. Acceso SSH al servidor de destino (para rollback manual)
4. Permisos para modificar `config.toml`

### Paso a Paso: Deployment Automático

#### 1. Preparar el Código

```bash
# Asegúrate de estar en la rama correcta
git checkout dev  # o uat, o main

# Actualiza tu rama local
git pull origin dev

# Verifica que tus cambios estén commiteados
git status
```

#### 2. Actualizar Versión

Edita el archivo `config.toml` e incrementa la versión:

```toml
# config.toml
version = "0.0.23"  # Incrementa desde 0.0.22
```

**Convención de Versionado:**
- Formato: `MAJOR.MINOR.PATCH`
- **MAJOR**: Cambios incompatibles con versiones anteriores
- **MINOR**: Nueva funcionalidad compatible con versiones anteriores
- **PATCH**: Correcciones de bugs

#### 3. Commit y Push

```bash
# Agregar config.toml
git add config.toml

# Commit con mensaje descriptivo
git commit -m "chore: actualizar versión a 0.0.23 para deployment"

# Push al repositorio
git push origin dev
```

#### 4. Monitorear Jenkins

1. Accede a Jenkins: `http://jenkins-server/`
2. Busca el job correspondiente a tu rama
3. Espera a que el polling detecte el cambio (máximo 1 minuto)
4. El pipeline se ejecutará automáticamente

#### 5. Verificar Pipeline

Observa cada stage del pipeline:

- ✅ **Checkout**: Código descargado
- ✅ **Get Secrets**: Credenciales obtenidas
- ✅ **Extract Version**: Versión detectada
- ✅ **Build**: Imagen Docker construida
- ✅ **Deploy**: Contenedor desplegado

### Tiempos Esperados

- **Build**: 3-5 minutos
- **Deploy**: 1-2 minutos
- **Total**: 5-7 minutos aproximadamente

## ⚙️ Configuración de Jenkins

### Variables de Entorno en Jenkins

Para cada entorno (dev, uat, main), Jenkins necesita las siguientes credenciales configuradas:

#### Credenciales Requeridas

```
MYSQL_HOST-dev
MYSQL_USER-dev
MYSQL_PASSWORD-dev
MYSQL_DB-dev
MYSQL_ROOT_PASSWORD-dev

MYSQL_HOST-uat
MYSQL_USER-uat
MYSQL_PASSWORD-uat
MYSQL_DB-uat
MYSQL_ROOT_PASSWORD-uat

MYSQL_HOST-main
MYSQL_USER-main
MYSQL_PASSWORD-main
MYSQL_DB-main
MYSQL_ROOT_PASSWORD-main

server-ssh-credential  # Credencial SSH para acceder al servidor
```

### Configurar Credenciales en Jenkins

1. **Acceder a Jenkins**
   - URL: `http://jenkins-server/`
   - Login con credenciales de administrador

2. **Navegar a Credentials**
   - Dashboard → Manage Jenkins → Manage Credentials
   - Click en "(global)" domain
   - Click en "Add Credentials"

3. **Agregar Credencial de String**
   - Kind: Secret text
   - Scope: Global
   - Secret: [valor de la credencial]
   - ID: [nombre como MYSQL_HOST-dev]
   - Description: [descripción clara]

4. **Agregar Credencial SSH**
   - Kind: SSH Username with private key
   - Scope: Global
   - ID: server-ssh-credential
   - Username: [usuario SSH]
   - Private Key: [clave privada SSH]

### Configuración del Job Jenkins

El `Jenkinsfile` ya está configurado en el repositorio. Sin embargo, para crear el job:

1. **Crear Pipeline Job**
   - New Item → Pipeline
   - Nombre: `miconsul-[branch-name]`

2. **Configurar Origen del Pipeline**
   - Definition: Pipeline script from SCM
   - SCM: Git
   - Repository URL: `https://github.com/ThomasTixerina/MiConsulUno.git`
   - Branch: `*/dev` (o la rama correspondiente)
   - Script Path: `Jenkinsfile`

3. **Configurar Trigger**
   - Build Triggers: Poll SCM
   - Schedule: `H/1 * * * *` (cada minuto)

4. **Configurar Agente**
   - Asegurar que existe un agente con label `miconsul-builder`
   - El agente debe tener Docker instalado

## 🔐 Variables de Entorno

### Variables de Producción

Las variables de entorno de producción se gestionan a través de Jenkins y **NUNCA** deben estar en el código fuente.

#### Ejemplo de Valores (NO usar en producción)

```bash
# Desarrollo
MYSQL_HOST=mysql
MYSQL_USER=miconsul_uno
MYSQL_PASSWORD=dev_password_123
MYSQL_DB=miconsul_uno
MYSQL_ROOT_PASSWORD=dev_root_pass

# UAT
MYSQL_HOST=mysql
MYSQL_USER=miconsul_uno_uat
MYSQL_PASSWORD=uat_password_456
MYSQL_DB=miconsul_uno_uat
MYSQL_ROOT_PASSWORD=uat_root_pass

# Producción
MYSQL_HOST=mysql
MYSQL_USER=miconsul_uno_prod
MYSQL_PASSWORD=[CONTRASEÑA SEGURA]
MYSQL_DB=miconsul_uno_prod
MYSQL_ROOT_PASSWORD=[CONTRASEÑA SEGURA DE ROOT]
```

### Rotación de Credenciales

**Frecuencia recomendada**: Cada 90 días

**Proceso:**

1. Generar nuevas credenciales
2. Actualizar en Jenkins
3. Ejecutar deployment
4. Verificar funcionamiento
5. Deshabilitar credenciales antiguas

## 🛠️ Deployment Manual

En caso de que Jenkins no esté disponible, puedes hacer deployment manual:

### Pre-requisitos

```bash
# Instalar Docker
docker --version

# Acceso SSH al servidor
ssh user@192.168.1.197
```

### Proceso Manual

#### 1. Construir Imagen Localmente

```bash
# Clonar repositorio
git clone https://github.com/ThomasTixerina/MiConsulUno.git
cd MiConsulUno

# Checkout a la rama deseada
git checkout main

# Construir imagen
docker build -t 192.168.1.197:5000/miconsul-php-main:0.0.23 .

# Tag como latest
docker tag 192.168.1.197:5000/miconsul-php-main:0.0.23 \
           192.168.1.197:5000/miconsul-php-main:latest
```

#### 2. Push al Registry

```bash
# Push de ambas tags
docker push 192.168.1.197:5000/miconsul-php-main:0.0.23
docker push 192.168.1.197:5000/miconsul-php-main:latest
```

#### 3. Desplegar en Servidor

```bash
# SSH al servidor
ssh user@192.168.1.197

# Detener contenedor existente
docker stop miconsul-php-container-main
docker rm miconsul-php-container-main

# Eliminar imagen antigua
docker image rm 192.168.1.197:5000/miconsul-php-main

# Pull nueva imagen
docker pull 192.168.1.197:5000/miconsul-php-main

# Ejecutar nuevo contenedor
docker run --name miconsul-php-container-main \
  -d \
  --restart unless-stopped \
  -p 9000:80 \
  --network miconsul \
  -e MYSQL_HOST=mysql \
  -e MYSQL_USER=miconsul_uno_prod \
  -e MYSQL_PASSWORD=[PASSWORD] \
  -e MYSQL_DB=miconsul_uno_prod \
  192.168.1.197:5000/miconsul-php-main
```

#### 4. Verificar Deployment

```bash
# Verificar que el contenedor está corriendo
docker ps | grep miconsul-php-container-main

# Ver logs
docker logs miconsul-php-container-main

# Probar aplicación
curl http://192.168.1.197:9000
```

## ⏪ Rollback

### Cuándo Hacer Rollback

- Bug crítico detectado en producción
- Pérdida de funcionalidad importante
- Problemas de rendimiento graves
- Vulnerabilidad de seguridad

### Procedimientos de Rollback

#### Método 1: Rollback a Versión Anterior (Rápido)

```bash
# SSH al servidor
ssh user@192.168.1.197

# Detener contenedor actual
docker stop miconsul-php-container-main
docker rm miconsol-php-container-main

# Listar imágenes disponibles
docker images | grep miconsul-php-main

# Ejecutar versión anterior (ejemplo: 0.0.22)
docker run --name miconsul-php-container-main \
  -d \
  --restart unless-stopped \
  -p 9000:80 \
  --network miconsul \
  -e MYSQL_HOST=mysql \
  -e MYSQL_USER=miconsul_uno_prod \
  -e MYSQL_PASSWORD=[PASSWORD] \
  -e MYSQL_DB=miconsul_uno_prod \
  192.168.1.197:5000/miconsul-php-main:0.0.22
```

#### Método 2: Rollback vía Jenkins

1. **Revertir commit**
```bash
# En tu máquina local
git checkout main
git revert HEAD  # Revierte el último commit
git push origin main
```

2. **Actualizar config.toml a versión anterior**
```bash
# Editar config.toml
version = "0.0.22"  # Versión anterior

git add config.toml
git commit -m "chore: rollback a versión 0.0.22"
git push origin main
```

3. **Jenkins ejecutará el pipeline automáticamente**

#### Método 3: Rollback de Base de Datos (Si es necesario)

```bash
# SSH al servidor
ssh user@192.168.1.197

# Listar backups disponibles
ls -lh /backups/*.sql

# Restaurar backup
docker exec -i mysql mysql -u root -p[PASSWORD] miconsul_uno_prod < /backups/db_backup_20240101.sql

# Verificar
docker exec mysql mysql -u root -p[PASSWORD] -e "USE miconsul_uno_prod; SHOW TABLES;"
```

### Tiempo de Rollback

- **Solo aplicación**: 2-3 minutos
- **Aplicación + Base de datos**: 5-10 minutos (depende del tamaño)

## ✅ Verificación Post-Deployment

### Checklist de Verificación

#### 1. Verificación de Infraestructura

```bash
# Contenedor corriendo
docker ps | grep miconsul-php-container

# Logs sin errores críticos
docker logs --tail 50 miconsul-php-container-main | grep -i error

# Uso de recursos
docker stats miconsul-php-container-main --no-stream
```

#### 2. Verificación de Aplicación

- [ ] La página principal carga correctamente
- [ ] El login funciona
- [ ] Las rutas principales están accesibles
- [ ] No hay errores JavaScript en consola

```bash
# Verificar código de respuesta HTTP
curl -I http://192.168.1.197:9000

# Debe retornar HTTP 200 OK
```

#### 3. Verificación de Base de Datos

```bash
# Verificar conexión a BD desde contenedor PHP
docker exec miconsul-php-container-main php -r "
  \$conn = new mysqli('mysql', 'miconsul_uno_prod', '[PASSWORD]', 'miconsul_uno_prod');
  if (\$conn->connect_error) {
    exit(1);
  }
  echo 'Conexión exitosa';
"
```

#### 4. Verificación Funcional

Probar funciones críticas:
- [ ] Login de usuario
- [ ] Crear paciente
- [ ] Agendar cita
- [ ] Registrar consulta
- [ ] Generar reporte

#### 5. Verificación de Performance

```bash
# Tiempo de respuesta
time curl http://192.168.1.197:9000

# Debe ser < 2 segundos
```

### Smoke Tests

Script automatizado para verificación rápida:

```bash
#!/bin/bash
# smoke-test.sh

BASE_URL="http://192.168.1.197:9000"

echo "Ejecutando Smoke Tests..."

# Test 1: Página principal
if curl -s -o /dev/null -w "%{http_code}" $BASE_URL | grep -q "200"; then
  echo "✅ Página principal OK"
else
  echo "❌ Página principal FALLO"
  exit 1
fi

# Test 2: Login page
if curl -s -o /dev/null -w "%{http_code}" $BASE_URL/login.php | grep -q "200"; then
  echo "✅ Login page OK"
else
  echo "❌ Login page FALLO"
  exit 1
fi

# Test 3: Verificar logs
if docker logs miconsul-php-container-main 2>&1 | grep -qi "error"; then
  echo "⚠️  Errores encontrados en logs"
else
  echo "✅ No hay errores en logs"
fi

echo "Smoke Tests completados"
```

## 🔧 Troubleshooting

### Problema: Pipeline de Jenkins Falla en Build

**Síntomas:**
- Error durante `docker build`
- Mensaje: "Cannot connect to Docker daemon"

**Solución:**
```bash
# En el agente de Jenkins
sudo systemctl status docker
sudo systemctl start docker

# Verificar permisos
sudo usermod -aG docker jenkins
sudo systemctl restart jenkins
```

### Problema: No se Puede Hacer Push al Registry

**Síntomas:**
- Error: "unauthorized: authentication required"

**Solución:**
```bash
# Login al registry
docker login 192.168.1.197:5000

# Verificar configuración de registry inseguro
cat /etc/docker/daemon.json
# Debe incluir:
{
  "insecure-registries": ["192.168.1.197:5000"]
}

# Reiniciar Docker
sudo systemctl restart docker
```

### Problema: Contenedor No Inicia Después del Deployment

**Síntomas:**
- Contenedor en estado "Restarting"
- Error en logs: "Cannot connect to MySQL"

**Solución:**
```bash
# Verificar que MySQL esté corriendo
docker ps | grep mysql

# Verificar red Docker
docker network inspect miconsul

# Verificar variables de entorno
docker inspect miconsul-php-container-main | grep -A 10 Env

# Verificar conectividad
docker exec miconsul-php-container-main ping mysql
```

### Problema: Aplicación Carga pero Muestra Errores

**Síntomas:**
- HTTP 500 errors
- Página en blanco

**Solución:**
```bash
# Revisar logs de PHP
docker exec miconsul-php-container-main tail -f /var/log/apache2/error.log

# Revisar permisos
docker exec miconsul-php-container-main ls -la /var/www/html

# Verificar configuración PHP
docker exec miconsul-php-container-main php -i | grep error
```

### Problema: Rollback No Funciona

**Síntomas:**
- Imagen anterior no disponible
- Registry no responde

**Solución:**
```bash
# Opción 1: Reconstruir imagen anterior
git checkout [commit-anterior]
docker build -t 192.168.1.197:5000/miconsul-php-main:0.0.22 .
docker push 192.168.1.197:5000/miconsul-php-main:0.0.22

# Opción 2: Usar backup local
docker load < /backups/miconsul-php-main-0.0.22.tar

# Opción 3: Deployment manual completo desde repositorio
```

## 📞 Contactos de Emergencia

En caso de problemas críticos en producción:

1. **Líder Técnico**: [Contacto]
2. **DevOps**: [Contacto]
3. **On-call**: [Contacto]

## 📋 Checklist de Deployment

Use esta checklist para cada deployment a producción:

### Pre-Deployment
- [ ] Código revisado y aprobado
- [ ] Tests pasando (cuando estén implementados)
- [ ] Versión actualizada en config.toml
- [ ] Changelog actualizado
- [ ] Backup de BD tomado
- [ ] Equipo notificado del deployment
- [ ] Ventana de mantenimiento programada (si aplica)

### Durante Deployment
- [ ] Pipeline de Jenkins ejecutado exitosamente
- [ ] Contenedor nuevo corriendo
- [ ] Logs revisados (sin errores)
- [ ] Smoke tests pasados

### Post-Deployment
- [ ] Verificación funcional completa
- [ ] Usuarios notificados
- [ ] Documentación actualizada
- [ ] Monitoreo activo por 1 hora

## 📚 Recursos Adicionales

- [Jenkins Pipeline Documentation](https://www.jenkins.io/doc/book/pipeline/)
- [Docker Deployment Best Practices](https://docs.docker.com/develop/dev-best-practices/)
- [Blue-Green Deployment](https://martinfowler.com/bliki/BlueGreenDeployment.html)

---

Esta guía debe actualizarse con cada cambio significativo en el proceso de deployment.
