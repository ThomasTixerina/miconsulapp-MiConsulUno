# Guía de Desarrollo - MiConsul V1

Esta guía proporciona toda la información necesaria para configurar y trabajar en el entorno de desarrollo de MiConsul V1.

## 📋 Tabla de Contenidos

1. [Requisitos del Sistema](#requisitos-del-sistema)
2. [Configuración Inicial](#configuración-inicial)
3. [Estructura del Proyecto](#estructura-del-proyecto)
4. [Uso de Docker](#uso-de-docker)
5. [Variables de Entorno](#variables-de-entorno)
6. [Comandos Útiles](#comandos-útiles)
7. [Desarrollo Local](#desarrollo-local)
8. [Debugging](#debugging)
9. [Base de Datos](#base-de-datos)
10. [Troubleshooting](#troubleshooting)

## 💻 Requisitos del Sistema

### Obligatorios

- **Docker**: 20.10 o superior
- **Docker Compose**: 1.29 o superior
- **Git**: 2.0 o superior
- **Sistema Operativo**: Linux, macOS, o Windows con WSL2
- **RAM**: Mínimo 4GB (recomendado 8GB)
- **Disco**: Mínimo 10GB libres

### Opcionales (para desarrollo sin Docker)

- **PHP**: 5.6 o superior
- **Apache**: 2.4 o superior
- **MySQL**: 5.7 o superior
- **Composer**: Última versión estable
- **Node.js**: 12+ (si se requiere para assets)

### Herramientas Recomendadas

- **IDE**: Visual Studio Code, PHPStorm, o Sublime Text
- **Cliente MySQL**: MySQL Workbench, DBeaver, o phpMyAdmin
- **Cliente Git**: GitKraken, SourceTree, o línea de comandos
- **Cliente API**: Postman o Insomnia (si se trabaja con APIs)

## ⚙️ Configuración Inicial

### 1. Clonar el Repositorio

```bash
# Clonar el repositorio
git clone https://github.com/ThomasTixerina/MiConsulUno.git
cd MiConsulUno

# Verificar las ramas disponibles
git branch -a
```

### 2. Configurar Git

```bash
# Configurar tu identidad
git config user.name "Tu Nombre"
git config user.email "tu.email@ejemplo.com"

# Configurar el editor por defecto (opcional)
git config core.editor "code --wait"  # Para VS Code
```

### 3. Instalar Docker

Si aún no tienes Docker instalado:

**Linux:**
```bash
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh
sudo usermod -aG docker $USER
```

**macOS:**
- Descarga e instala [Docker Desktop para Mac](https://www.docker.com/products/docker-desktop)

**Windows:**
- Instala [WSL2](https://docs.microsoft.com/es-es/windows/wsl/install)
- Descarga e instala [Docker Desktop para Windows](https://www.docker.com/products/docker-desktop)

### 4. Verificar Instalación

```bash
docker --version
docker-compose --version
```

## 📁 Estructura del Proyecto

```
MiConsulUno/
│
├── app/                          # Código fuente de la aplicación
│   ├── administracion/          # Módulo de administración
│   │   ├── pacientes/          # Gestión de pacientes
│   │   ├── usuarios/           # Gestión de usuarios
│   │   └── roles/              # Gestión de roles y permisos
│   │
│   ├── agenda/                  # Módulo de agenda y citas
│   │   ├── nueva_cita.php     # Crear nueva cita
│   │   ├── calendario.php     # Vista de calendario
│   │   └── recordatorios.php  # Sistema de recordatorios
│   │
│   ├── caja/                    # Módulo de caja y facturación
│   │   ├── cobros.php         # Registro de cobros
│   │   ├── facturas.php       # Emisión de facturas
│   │   └── reportes_caja.php  # Reportes financieros
│   │
│   ├── expediente/              # Módulo de expedientes médicos
│   │   ├── consulta.php       # Registro de consultas
│   │   ├── historial.php      # Historial clínico
│   │   └── recetas.php        # Prescripciones médicas
│   │
│   ├── reportes/                # Módulo de reportes
│   │   ├── a_reportes/        # Reportes tipo A
│   │   └── b_reportes/        # Reportes tipo B
│   │
│   ├── assets/                  # Recursos estáticos
│   │   ├── css/               # Hojas de estilo
│   │   ├── js/                # JavaScript
│   │   └── images/            # Imágenes
│   │
│   ├── componentes/             # Componentes reutilizables
│   │   ├── header.php         # Encabezado común
│   │   ├── footer.php         # Pie de página
│   │   └── sidebar.php        # Barra lateral
│   │
│   ├── config.php               # Configuración de la aplicación
│   ├── db.php                   # Configuración de base de datos
│   ├── index.php                # Punto de entrada principal
│   └── login.php                # Sistema de autenticación
│
├── db_build/                     # Construcción de base de datos
│   ├── init/                    # Scripts de inicialización
│   │   ├── 01-schema.sql       # Esquema de base de datos
│   │   ├── 02-data.sql         # Datos iniciales
│   │   └── 03-procedures.sql   # Stored procedures
│   ├── Dockerfile               # Dockerfile para MySQL
│   └── import_csv.py            # Script para importar datos CSV
│
├── backup_scripts/               # Scripts de respaldo
│   ├── backup_db.sh            # Backup de base de datos
│   └── restore_db.sh           # Restauración de backup
│
├── .github/                      # Configuración de GitHub
│   ├── ISSUE_TEMPLATE/         # Plantillas de issues
│   ├── workflows/              # GitHub Actions (CI/CD)
│   └── PULL_REQUEST_TEMPLATE.md # Plantilla de PRs
│
├── docs/                         # Documentación
│   ├── CONTRIBUTING.md         # Guía de contribución
│   ├── DEVELOPMENT.md          # Esta guía
│   ├── CODE_REVIEW.md          # Guía de revisión de código
│   ├── ARCHITECTURE.md         # Arquitectura del sistema
│   ├── DEPLOYMENT.md           # Guía de despliegue
│   └── API.md                  # Documentación de API
│
├── Dockerfile                    # Dockerfile de la aplicación PHP
├── docker-compose.yml            # Configuración de servicios Docker
├── Jenkinsfile                   # Pipeline de CI/CD
├── config.toml                   # Configuración de versión
├── deployscript.sh              # Script de despliegue
├── .gitignore                   # Archivos ignorados por Git
└── README.md                     # Documentación principal
```

### Descripción de Directorios Clave

- **`app/`**: Todo el código PHP de la aplicación
- **`db_build/`**: Scripts SQL para crear y poblar la base de datos
- **`backup_scripts/`**: Herramientas para backup y recuperación
- **`docs/`**: Documentación técnica y guías

## 🐳 Uso de Docker

### Arquitectura de Contenedores

MiConsul V1 usa dos contenedores principales:

1. **php-apache**: Servidor web Apache con PHP 5.6
2. **mysql**: Servidor de base de datos MySQL 5.7

### Comandos Básicos

#### Levantar los Servicios

```bash
# Construir y levantar los contenedores
docker-compose up -d

# Ver logs en tiempo real
docker-compose logs -f

# Ver logs de un servicio específico
docker-compose logs -f php-apache
docker-compose logs -f mysql
```

#### Detener los Servicios

```bash
# Detener los contenedores (mantiene volúmenes)
docker-compose stop

# Detener y eliminar contenedores (mantiene volúmenes)
docker-compose down

# Detener, eliminar contenedores Y volúmenes (¡cuidado!)
docker-compose down -v
```

#### Estado de los Servicios

```bash
# Ver estado de contenedores
docker-compose ps

# Ver uso de recursos
docker stats
```

#### Reconstruir Contenedores

```bash
# Reconstruir imagen sin caché
docker-compose build --no-cache

# Reconstruir y levantar
docker-compose up -d --build
```

### Acceder a los Contenedores

```bash
# Acceder al contenedor PHP
docker-compose exec php-apache bash

# Acceder al contenedor MySQL
docker-compose exec mysql bash

# Ejecutar comando MySQL directamente
docker-compose exec mysql mysql -u root -p
```

### Gestión de Volúmenes

```bash
# Listar volúmenes
docker volume ls

# Ver detalles de un volumen
docker volume inspect miconsuluno_mysql_data

# Crear backup manual del volumen
docker run --rm -v miconsuluno_mysql_data:/data -v $(pwd):/backup \
  alpine tar czf /backup/mysql_backup_$(date +%Y%m%d).tar.gz -C /data .
```

## 🔐 Variables de Entorno

### Variables en docker-compose.yml

El archivo `docker-compose.yml` define las siguientes variables de entorno:

```yaml
# Servicio PHP
php-apache:
  environment:
    MYSQL_HOST: localhost
    MYSQL_USER: miconsul_uno
    MYSQL_PASSWORD: Alfonso01
    MYSQL_DB: miconsul_uno

# Servicio MySQL
mysql:
  environment:
    MYSQL_ROOT_PASSWORD: rootpass
    MYSQL_DATABASE: miconsul_uno
    MYSQL_USER: miconsul_uno
    MYSQL_PASSWORD: Alfonso01
```

### Variables de Producción

Para producción, estas variables se gestionan a través de Jenkins usando credenciales cifradas. Ver [DEPLOYMENT.md](DEPLOYMENT.md) para más detalles.

### Crear Archivo .env (Opcional)

Puedes crear un archivo `.env` en la raíz del proyecto:

```bash
# .env
MYSQL_HOST=localhost
MYSQL_USER=miconsul_uno
MYSQL_PASSWORD=Alfonso01
MYSQL_DB=miconsul_uno
MYSQL_ROOT_PASSWORD=rootpass
```

Y modificar `docker-compose.yml` para usar:

```yaml
env_file:
  - .env
```

**IMPORTANTE**: Nunca commitear el archivo `.env` al repositorio. Ya está incluido en `.gitignore`.

## 🛠️ Comandos Útiles

### Git

```bash
# Ver estado de cambios
git status

# Ver cambios no commiteados
git diff

# Ver cambios en un archivo específico
git diff app/agenda/calendario.php

# Ver commits recientes
git log --oneline -10

# Actualizar desde upstream
git fetch upstream
git merge upstream/dev

# Crear y cambiar a nueva rama
git checkout -b feature/nueva-funcionalidad
```

### Docker

```bash
# Limpiar contenedores detenidos
docker container prune

# Limpiar imágenes no usadas
docker image prune

# Limpiar todo (¡cuidado!)
docker system prune -a

# Ver espacio usado por Docker
docker system df

# Copiar archivos desde/hacia contenedor
docker cp archivo.txt php-apache:/var/www/html/
docker cp php-apache:/var/www/html/archivo.txt ./
```

### MySQL

```bash
# Acceder a MySQL
docker-compose exec mysql mysql -u root -p

# Ejecutar script SQL
docker-compose exec -T mysql mysql -u root -p < script.sql

# Crear backup
docker-compose exec mysql mysqldump -u root -p miconsul_uno > backup.sql

# Restaurar backup
docker-compose exec -T mysql mysql -u root -p miconsul_uno < backup.sql

# Ver tablas
docker-compose exec mysql mysql -u root -p -e "USE miconsul_uno; SHOW TABLES;"
```

### PHP

```bash
# Verificar sintaxis PHP
docker-compose exec php-apache php -l app/index.php

# Ver información de PHP
docker-compose exec php-apache php -i

# Ejecutar script PHP
docker-compose exec php-apache php script.php
```

## 💻 Desarrollo Local

### Configuración del IDE

#### Visual Studio Code

Instala las siguientes extensiones:

- **PHP IntelliSense**: `felixfbecker.php-intellisense`
- **PHP Debug**: `felixfbecker.php-debug`
- **Docker**: `ms-azuretools.vscode-docker`
- **MySQL**: `cweijan.vscode-mysql-client2`
- **GitLens**: `eamodio.gitlens`

Configuración recomendada (`.vscode/settings.json`):

```json
{
  "editor.formatOnSave": true,
  "editor.tabSize": 4,
  "editor.insertSpaces": true,
  "files.insertFinalNewline": true,
  "files.trimTrailingWhitespace": true,
  "php.validate.executablePath": "/usr/bin/php",
  "[php]": {
    "editor.defaultFormatter": "junstyle.php-cs-fixer"
  }
}
```

#### PHPStorm

1. Configurar intérprete de PHP remoto (Docker)
2. Configurar conexión a base de datos MySQL
3. Habilitar inspecciones de código PSR-2/PSR-12
4. Configurar Docker Compose como deployment

### Flujo de Trabajo de Desarrollo

1. **Levantar entorno**
```bash
docker-compose up -d
```

2. **Hacer cambios en el código**
   - Los cambios en `/app` se reflejan inmediatamente (volumen montado)

3. **Ver cambios en el navegador**
   - Visita http://localhost:8000

4. **Ver logs si hay errores**
```bash
docker-compose logs -f php-apache
```

5. **Hacer commit de cambios**
```bash
git add .
git commit -m "feat(modulo): descripción del cambio"
git push origin tu-rama
```

### Hot Reload

Los cambios en archivos PHP se reflejan inmediatamente sin necesidad de reiniciar contenedores. Sin embargo, si modificas:

- **Dockerfile**: Necesitas reconstruir la imagen
- **docker-compose.yml**: Necesitas recrear los contenedores
- **Configuración de Apache**: Necesitas reiniciar el contenedor

```bash
# Reiniciar servicio específico
docker-compose restart php-apache

# Reconstruir y reiniciar todo
docker-compose up -d --build
```

## 🐛 Debugging

### Logs de PHP

#### Ver Logs en Tiempo Real

```bash
# Logs de Apache
docker-compose exec php-apache tail -f /var/log/apache2/error.log

# Logs de PHP (si están configurados)
docker-compose exec php-apache tail -f /var/log/php_errors.log
```

#### Habilitar Logs de PHP

En el contenedor, edita la configuración de PHP:

```bash
docker-compose exec php-apache bash

# Editar php.ini
echo "log_errors = On" >> /usr/local/etc/php/php.ini
echo "error_log = /var/log/php_errors.log" >> /usr/local/etc/php/php.ini

# Reiniciar Apache
service apache2 restart
```

### Debugging con Xdebug (Avanzado)

Para configurar Xdebug en el contenedor:

1. Modificar `Dockerfile`:
```dockerfile
RUN pecl install xdebug-2.5.5 \
    && docker-php-ext-enable xdebug
```

2. Configurar Xdebug:
```ini
xdebug.remote_enable=1
xdebug.remote_host=host.docker.internal
xdebug.remote_port=9000
```

3. Configurar tu IDE para escuchar en el puerto 9000

### Debugging de SQL

```bash
# Habilitar general log en MySQL
docker-compose exec mysql mysql -u root -p

# En MySQL
SET GLOBAL general_log = 'ON';
SET GLOBAL general_log_file = '/var/log/mysql/query.log';

# Ver queries en tiempo real
docker-compose exec mysql tail -f /var/log/mysql/query.log
```

## 🗄️ Base de Datos

### Acceso a MySQL

**Desde línea de comandos:**
```bash
docker-compose exec mysql mysql -u root -p
# Password: rootpass

# O como usuario de aplicación
docker-compose exec mysql mysql -u miconsul_uno -p
# Password: Alfonso01
```

**Desde phpMyAdmin (si está habilitado):**
- URL: http://localhost:8000/myadmin
- Usuario: `miconsul_uno`
- Contraseña: `Alfonso01`

### Estructura de Base de Datos

```sql
-- Ver todas las tablas
USE miconsul_uno;
SHOW TABLES;

-- Ver estructura de una tabla
DESCRIBE pacientes;

-- Ver índices
SHOW INDEX FROM pacientes;
```

### Scripts de Inicialización

Los scripts en `/db_build/init/` se ejecutan automáticamente al crear el contenedor MySQL por primera vez:

1. `01-schema.sql`: Crea el esquema de base de datos
2. `02-data.sql`: Inserta datos iniciales
3. `03-procedures.sql`: Crea stored procedures y functions

### Resetear Base de Datos

```bash
# Eliminar volumen de MySQL (¡perderás todos los datos!)
docker-compose down -v

# Levantar de nuevo (ejecutará scripts de init)
docker-compose up -d

# Esperar a que MySQL esté listo
docker-compose exec mysql mysqladmin ping -u root -p
```

### Migraciones (Manual)

Para cambios en el esquema:

1. Crea un script SQL en `/db_build/migrations/`
2. Documenta el cambio
3. Ejecuta manualmente:

```bash
docker-compose exec -T mysql mysql -u root -p miconsul_uno < db_build/migrations/nueva_migracion.sql
```

## 🔧 Troubleshooting

### Puerto 8000 ya está en uso

```bash
# Ver qué proceso usa el puerto
sudo lsof -i :8000

# Matar el proceso
sudo kill -9 PID

# O cambiar el puerto en docker-compose.yml
ports:
  - "8080:80"  # Usar 8080 en lugar de 8000
```

### Contenedor MySQL no inicia

```bash
# Ver logs detallados
docker-compose logs mysql

# Verificar permisos de volumen
docker volume inspect miconsuluno_mysql_data

# Eliminar volumen corrupto y recrear
docker-compose down -v
docker-compose up -d
```

### Cambios en código no se reflejan

```bash
# Verificar que el volumen esté montado correctamente
docker-compose exec php-apache ls -la /var/www/html

# Reiniciar contenedor
docker-compose restart php-apache

# Limpiar caché del navegador
# Ctrl+Shift+R o Cmd+Shift+R
```

### Error de permisos en archivos

```bash
# Dentro del contenedor
docker-compose exec php-apache chown -R www-data:www-data /var/www/html

# O desde el host (Linux)
sudo chown -R $USER:$USER app/
```

### No se puede conectar a MySQL desde PHP

Verifica la configuración en `app/db.php`:

```php
// El host debe ser 'mysql' (nombre del servicio en docker-compose)
$host = getenv('MYSQL_HOST') ?: 'mysql';
```

### Docker consume mucho espacio

```bash
# Ver uso de espacio
docker system df

# Limpiar recursos no usados
docker system prune -a --volumes

# CUIDADO: Esto eliminará todo lo que no esté en uso
```

## 📚 Recursos Adicionales

- [Docker Documentation](https://docs.docker.com/)
- [Docker Compose Documentation](https://docs.docker.com/compose/)
- [PHP Manual](https://www.php.net/manual/es/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Apache HTTP Server Documentation](https://httpd.apache.org/docs/)

## 🆘 Obtener Ayuda

Si encuentras problemas:

1. Revisa esta guía de troubleshooting
2. Busca en los [Issues existentes](https://github.com/ThomasTixerina/MiConsulUno/issues)
3. Abre un nuevo issue con:
   - Descripción del problema
   - Pasos para reproducir
   - Logs relevantes
   - Sistema operativo y versiones

---

¿Encontraste un error en esta guía o tienes sugerencias? ¡Abre un PR!
