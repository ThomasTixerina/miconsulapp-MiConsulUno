# Arquitectura del Sistema - MiConsul V1

Este documento describe la arquitectura técnica del sistema MiConsul V1, incluyendo componentes, flujos de datos, integración con bases de datos y estrategia de deployment.

## 📋 Tabla de Contenidos

1. [Visión General](#visión-general)
2. [Arquitectura de Alto Nivel](#arquitectura-de-alto-nivel)
3. [Componentes del Sistema](#componentes-del-sistema)
4. [Flujo de Datos](#flujo-de-datos)
5. [Base de Datos](#base-de-datos)
6. [Containerización con Docker](#containerización-con-docker)
7. [CI/CD con Jenkins](#cicd-con-jenkins)
8. [Seguridad](#seguridad)
9. [Escalabilidad](#escalabilidad)
10. [Monitoreo y Logs](#monitoreo-y-logs)

## 🌐 Visión General

MiConsul V1 es una aplicación web monolítica desarrollada en PHP que sigue un patrón de arquitectura tradicional de tres capas:

- **Capa de Presentación**: HTML, CSS, JavaScript
- **Capa de Lógica de Negocio**: PHP 5.6
- **Capa de Datos**: MySQL 5.7

### Stack Tecnológico

```
┌─────────────────────────────────────┐
│         FRONTEND                    │
│   HTML5 + CSS3 + JavaScript         │
│   Bootstrap (Framework UI)          │
└─────────────────────────────────────┘
              ↕
┌─────────────────────────────────────┐
│         BACKEND                     │
│         PHP 5.6                     │
│    Apache 2.4 (Servidor Web)        │
└─────────────────────────────────────┘
              ↕
┌─────────────────────────────────────┐
│         BASE DE DATOS               │
│         MySQL 5.7                   │
└─────────────────────────────────────┘
```

## 🏗️ Arquitectura de Alto Nivel

### Diagrama de Arquitectura

```
                                    Internet
                                       ↓
                          ┌────────────────────────┐
                          │   Reverse Proxy        │
                          │   (Opcional)           │
                          └────────────────────────┘
                                       ↓
┌────────────────────────────────────────────────────────────────┐
│                     Docker Host                                │
│                                                                │
│  ┌─────────────────────────────┐  ┌──────────────────────┐   │
│  │  Container: php-apache      │  │  Container: mysql    │   │
│  │                             │  │                      │   │
│  │  ┌─────────────────────┐   │  │  ┌───────────────┐  │   │
│  │  │   Apache HTTP       │   │  │  │  MySQL Server │  │   │
│  │  │   Server            │   │  │  │               │  │   │
│  │  └─────────────────────┘   │  │  └───────────────┘  │   │
│  │           ↕                 │  │         ↕           │   │
│  │  ┌─────────────────────┐   │  │  ┌───────────────┐  │   │
│  │  │   PHP 5.6           │───┼──┼─→│   Database    │  │   │
│  │  │   Application       │   │  │  │   miconsul_uno│  │   │
│  │  └─────────────────────┘   │  │  └───────────────┘  │   │
│  │           ↕                 │  │                      │   │
│  │  ┌─────────────────────┐   │  │                      │   │
│  │  │   Application       │   │  │                      │   │
│  │  │   Code (/app)       │   │  │                      │   │
│  │  └─────────────────────┘   │  │                      │   │
│  │                             │  │                      │   │
│  │  Port: 8000 → 80           │  │  Port: 3306          │   │
│  └─────────────────────────────┘  └──────────────────────┘   │
│                                                                │
│  ┌─────────────────────────────────────────────────────────┐ │
│  │              Docker Network: miconsul                    │ │
│  └─────────────────────────────────────────────────────────┘ │
│                                                                │
│  ┌─────────────────────────────────────────────────────────┐ │
│  │              Docker Volumes                              │ │
│  │   - mysql_data (persistencia de base de datos)          │ │
│  └─────────────────────────────────────────────────────────┘ │
└────────────────────────────────────────────────────────────────┘
                              ↕
                    ┌────────────────────┐
                    │  Jenkins Server    │
                    │  (CI/CD Pipeline)  │
                    └────────────────────┘
```

## 🧩 Componentes del Sistema

### 1. Servidor Web y Aplicación (Container: php-apache)

**Responsabilidades:**
- Servir contenido estático (HTML, CSS, JS, imágenes)
- Ejecutar código PHP
- Manejar sesiones de usuario
- Procesar requests HTTP
- Generar respuestas dinámicas

**Tecnologías:**
- Apache HTTP Server 2.4
- PHP 5.6 con extensiones:
  - `mysqli` / `pdo_mysql`: Conexión a base de datos
  - `gd`: Procesamiento de imágenes
  - `mbstring`: Manejo de strings multibyte
  - `curl`: Cliente HTTP

**Configuración Clave:**
```apache
# Virtual Host Configuration
<VirtualHost *:80>
    ServerName localhost
    DocumentRoot /var/www/html
    
    <Directory /var/www/html>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```

### 2. Base de Datos (Container: mysql)

**Responsabilidades:**
- Almacenar datos persistentes
- Gestionar transacciones
- Ejecutar queries y stored procedures
- Mantener integridad referencial

**Características:**
- MySQL 5.7
- Motor de almacenamiento: InnoDB
- Charset: utf8mb4
- Collation: utf8mb4_unicode_ci

**Esquema Principal:**
```sql
-- Tablas principales
- pacientes: Información de pacientes
- usuarios: Usuarios del sistema
- citas: Citas médicas
- expedientes: Expedientes médicos
- consultas: Registro de consultas
- recetas: Prescripciones médicas
- facturas: Facturación
- pagos: Registro de pagos
```

### 3. Módulos de Aplicación

#### Módulo de Administración
```
app/administracion/
├── pacientes/
│   ├── nuevo.php          # Registrar nuevo paciente
│   ├── editar.php         # Editar información de paciente
│   ├── listar.php         # Listar todos los pacientes
│   └── buscar.php         # Búsqueda de pacientes
├── usuarios/
│   ├── crear.php          # Crear usuario
│   ├── permisos.php       # Gestión de permisos
│   └── roles.php          # Gestión de roles
└── configuracion/
    └── sistema.php        # Configuración del sistema
```

#### Módulo de Agenda
```
app/agenda/
├── calendario.php         # Vista de calendario
├── nueva_cita.php         # Agendar nueva cita
├── editar_cita.php        # Modificar cita
├── cancelar_cita.php      # Cancelar cita
└── recordatorios.php      # Sistema de recordatorios
```

#### Módulo de Expediente
```
app/expediente/
├── consulta.php           # Registrar consulta médica
├── historial.php          # Ver historial clínico
├── recetas.php            # Generar recetas
├── notas.php              # Notas médicas
└── archivos.php           # Archivos adjuntos
```

#### Módulo de Caja
```
app/caja/
├── cobros.php             # Registrar cobros
├── facturas.php           # Generar facturas
├── corte_caja.php         # Corte de caja
└── reportes_caja.php      # Reportes financieros
```

#### Módulo de Reportes
```
app/reportes/
├── a_reportes/            # Reportes administrativos
│   ├── pacientes.php
│   ├── citas.php
│   └── ingresos.php
└── b_reportes/            # Reportes médicos
    ├── consultas.php
    └── epidemiologicos.php
```

## 🔄 Flujo de Datos

### 1. Flujo de Autenticación

```
Usuario → login.php
    ↓
Validar credenciales
    ↓
Query: SELECT * FROM usuarios WHERE email = ?
    ↓
Verificar password_hash
    ↓
Crear sesión PHP
    ↓
Redirigir a dashboard
```

**Código de ejemplo:**
```php
// login.php
session_start();
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch();

if ($usuario && password_verify($password, $usuario['password'])) {
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['rol'] = $usuario['rol'];
    session_regenerate_id(true);
    header('Location: index.php');
}
```

### 2. Flujo de Registro de Paciente

```
Usuario (Recepcionista/Admin)
    ↓
Formulario: nuevo_paciente.php
    ↓
POST → procesar_paciente.php
    ↓
Validar datos de entrada
    ↓
BEGIN TRANSACTION
    ↓
INSERT INTO pacientes
    ↓
INSERT INTO expedientes (expediente inicial)
    ↓
COMMIT TRANSACTION
    ↓
Respuesta: paciente_creado.php
```

### 3. Flujo de Consulta Médica

```
Médico → expediente/consulta.php
    ↓
Buscar paciente
    ↓
Cargar expediente (historial)
    ↓
Registrar consulta actual
    ↓
Generar receta (opcional)
    ↓
Registrar pago (opcional)
    ↓
Actualizar expediente
    ↓
Imprimir resumen
```

### 4. Flujo de Datos - Cita Médica

```
┌──────────────┐
│   Usuario    │
│ (Recepción)  │
└──────┬───────┘
       │
       ↓ (1) Accede a agenda/nueva_cita.php
┌──────────────────────┐
│  Formulario de Cita  │
│  - Paciente          │
│  - Fecha/Hora        │
│  - Motivo            │
└──────┬───────────────┘
       │
       ↓ (2) POST de datos
┌─────────────────────────┐
│  Validación de Datos    │
│  - Campos requeridos    │
│  - Formato de fecha     │
│  - Disponibilidad       │
└──────┬──────────────────┘
       │
       ↓ (3) Query a BD
┌──────────────────────────────────┐
│  Base de Datos                   │
│  INSERT INTO citas               │
│  (paciente_id, fecha_hora, ...)  │
└──────┬───────────────────────────┘
       │
       ↓ (4) Respuesta
┌──────────────────────┐
│  Confirmación        │
│  + Email/SMS         │
│  (si configurado)    │
└──────────────────────┘
```

## 🗄️ Base de Datos

### Modelo de Datos Principal

```sql
-- Tabla de Pacientes
CREATE TABLE pacientes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    apellido_paterno VARCHAR(100) NOT NULL,
    apellido_materno VARCHAR(100),
    fecha_nacimiento DATE NOT NULL,
    genero ENUM('M', 'F', 'Otro') NOT NULL,
    telefono VARCHAR(20),
    email VARCHAR(100),
    direccion TEXT,
    rfc VARCHAR(13),
    curp VARCHAR(18),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE,
    INDEX idx_nombre (nombre, apellido_paterno),
    INDEX idx_fecha_registro (fecha_registro)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de Usuarios
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    rol ENUM('admin', 'medico', 'recepcionista', 'cajero') NOT NULL,
    activo BOOLEAN DEFAULT TRUE,
    ultimo_acceso TIMESTAMP NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_rol (rol)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de Citas
CREATE TABLE citas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    paciente_id INT NOT NULL,
    medico_id INT NOT NULL,
    fecha_hora DATETIME NOT NULL,
    duracion_minutos INT DEFAULT 30,
    motivo_consulta TEXT,
    estado ENUM('pendiente', 'confirmada', 'en_curso', 'completada', 'cancelada') DEFAULT 'pendiente',
    notas TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id),
    FOREIGN KEY (medico_id) REFERENCES usuarios(id),
    INDEX idx_fecha_hora (fecha_hora),
    INDEX idx_paciente (paciente_id),
    INDEX idx_medico (medico_id),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de Expedientes
CREATE TABLE expedientes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    paciente_id INT UNIQUE NOT NULL,
    tipo_sangre VARCHAR(5),
    alergias TEXT,
    enfermedades_cronicas TEXT,
    medicamentos_actuales TEXT,
    contacto_emergencia_nombre VARCHAR(200),
    contacto_emergencia_telefono VARCHAR(20),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de Consultas
CREATE TABLE consultas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    paciente_id INT NOT NULL,
    medico_id INT NOT NULL,
    cita_id INT,
    fecha_consulta DATETIME NOT NULL,
    motivo TEXT NOT NULL,
    sintomas TEXT,
    diagnostico TEXT,
    tratamiento TEXT,
    observaciones TEXT,
    peso DECIMAL(5,2),
    altura DECIMAL(5,2),
    presion_arterial VARCHAR(20),
    temperatura DECIMAL(4,2),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id),
    FOREIGN KEY (medico_id) REFERENCES usuarios(id),
    FOREIGN KEY (cita_id) REFERENCES citas(id),
    INDEX idx_paciente (paciente_id),
    INDEX idx_fecha (fecha_consulta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Relaciones entre Tablas

```
┌─────────────┐         ┌─────────────┐
│  pacientes  │────────→│ expedientes │
└──────┬──────┘  1:1    └─────────────┘
       │
       │ 1:N
       ↓
┌─────────────┐
│    citas    │
└──────┬──────┘
       │
       │ 1:1
       ↓
┌─────────────┐
│  consultas  │
└──────┬──────┘
       │
       │ 1:N
       ↓
┌─────────────┐
│   recetas   │
└─────────────┘

┌─────────────┐
│  usuarios   │
└──────┬──────┘
       │ 1:N
       ├──────→ citas (como médico)
       └──────→ consultas (como médico)
```

## 🐳 Containerización con Docker

### Dockerfile - Aplicación PHP

```dockerfile
FROM php:5.6.31-apache

# Configurar repositorios Debian Archive
RUN echo "deb http://archive.debian.org/debian jessie main" > /etc/apt/sources.list

# Instalar dependencias
RUN apt-get update --allow-unauthenticated && \
    apt-get install -y --allow-unauthenticated \
    libmysqlclient-dev && \
    docker-php-ext-install mysql mysqli pdo pdo_mysql

# Copiar código de aplicación
ADD ./app /var/www/html

# Configurar Apache
COPY ./app/my-site.conf /etc/apache2/sites-available/my-site.conf
RUN a2enmod rewrite headers && \
    a2dissite 000-default && \
    a2ensite my-site

EXPOSE 80
```

### docker-compose.yml

```yaml
services:
  php-apache:
    build: .
    image: miconsul-php-apache:v0.0.22
    ports:
      - "8000:80"
    depends_on:
      - mysql
    environment:
      MYSQL_HOST: mysql
      MYSQL_USER: miconsul_uno
      MYSQL_PASSWORD: ${MYSQL_PASSWORD}
      MYSQL_DB: miconsul_uno
    networks:
      - miconsul

  mysql:
    build: ./db_build
    image: miconsul-mysql:v0.0.21
    environment:
      MYSQL_ROOT_PASSWORD: ${MYSQL_ROOT_PASSWORD}
      MYSQL_DATABASE: miconsul_uno
      MYSQL_USER: miconsul_uno
      MYSQL_PASSWORD: ${MYSQL_PASSWORD}
    volumes:
      - mysql_data:/var/lib/mysql
    ports:
      - "3306:3306"
    networks:
      - miconsul

volumes:
  mysql_data:

networks:
  miconsul:
```

### Beneficios de la Containerización

1. **Portabilidad**: Mismo entorno en desarrollo y producción
2. **Aislamiento**: Dependencias aisladas por servicio
3. **Escalabilidad**: Fácil replicar servicios
4. **Versionado**: Control de versiones de imágenes
5. **Reproducibilidad**: Entornos consistentes

## 🚀 CI/CD con Jenkins

### Pipeline de Deployment

El archivo `Jenkinsfile` define el pipeline de CI/CD:

```
┌─────────────────────────────────────────────────┐
│           Pipeline de Jenkins                   │
└─────────────────────────────────────────────────┘
                     │
                     ↓
         ┌───────────────────────┐
         │  1. Checkout          │
         │  - Detectar cambios   │
         │  - Verificar config   │
         └──────────┬────────────┘
                     ↓
         ┌───────────────────────┐
         │  2. Get Secrets       │
         │  - Credenciales BD    │
         │  - Variables entorno  │
         └──────────┬────────────┘
                     ↓
         ┌───────────────────────┐
         │  3. Extract Version   │
         │  - Leer config.toml   │
         │  - Definir tag        │
         └──────────┬────────────┘
                     ↓
         ┌───────────────────────┐
         │  4. Build             │
         │  - Docker build       │
         │  - Push to registry   │
         └──────────┬────────────┘
                     ↓
         ┌───────────────────────┐
         │  5. Deploy            │
         │  - SSH to server      │
         │  - Stop old container │
         │  - Pull new image     │
         │  - Start container    │
         └───────────────────────┘
```

### Entornos

El sistema soporta múltiples entornos:

| Entorno | Branch | Puerto | Network        |
|---------|--------|--------|----------------|
| Dev     | dev    | 7000   | miconsul-dev   |
| UAT     | uat    | 8000   | miconsul-uat   |
| Prod    | main   | 9000   | miconsul       |

### Estrategia de Versionado

```toml
# config.toml
version = "0.0.22"
```

El pipeline solo se ejecuta cuando cambia `config.toml`, lo que permite control explícito de deployments.

## 🔒 Seguridad

### Capas de Seguridad

1. **Autenticación**
   - Sesiones PHP con cookies HttpOnly
   - Passwords hasheados con `password_hash()`
   - Regeneración de session ID en login

2. **Autorización**
   - Sistema de roles (admin, médico, recepcionista, cajero)
   - Verificación de permisos en cada página
   - Acceso basado en roles

3. **Base de Datos**
   - Prepared statements (PDO/MySQLi)
   - Principio de menor privilegio
   - Usuario de aplicación sin permisos DROP

4. **Entrada/Salida**
   - Validación de entrada con `filter_var()`
   - Sanitización de salida con `htmlspecialchars()`
   - CSRF tokens en formularios

5. **Red**
   - Comunicación interna vía Docker network
   - Exposición mínima de puertos
   - Variables de entorno para secretos

### Configuración Segura de PHP

```ini
; php.ini
expose_php = Off
display_errors = Off
log_errors = On
session.cookie_httponly = 1
session.cookie_secure = 1
session.use_only_cookies = 1
```

## 📈 Escalabilidad

### Escalabilidad Horizontal (Futura)

Para escalar la aplicación:

1. **Load Balancer**
```
                    ┌─────────────┐
Internet ─────────→│Load Balancer│
                    └──────┬──────┘
                           │
            ┌──────────────┼──────────────┐
            ↓              ↓              ↓
      ┌──────────┐   ┌──────────┐   ┌──────────┐
      │ PHP App 1│   │ PHP App 2│   │ PHP App 3│
      └──────────┘   └──────────┘   └──────────┘
            └──────────────┬──────────────┘
                           ↓
                    ┌─────────────┐
                    │MySQL Master │
                    └──────┬──────┘
                           │
                    ┌──────┴──────┐
                    ↓             ↓
              ┌──────────┐  ┌──────────┐
              │MySQL     │  │MySQL     │
              │Replica 1 │  │Replica 2 │
              └──────────┘  └──────────┘
```

2. **Sesiones Compartidas**
   - Redis para almacenar sesiones
   - Permite distribución de requests

3. **Caché**
   - Varnish o NGINX para caché HTTP
   - Redis/Memcached para caché de aplicación

### Escalabilidad Vertical (Actual)

Aumentar recursos del servidor:
- CPU: 4+ cores
- RAM: 8GB+
- Disco: SSD, 100GB+

## 📊 Monitoreo y Logs

### Logs de Aplicación

```bash
# Logs de Apache
/var/log/apache2/access.log
/var/log/apache2/error.log

# Logs de PHP (si configurado)
/var/log/php_errors.log

# Logs de MySQL
/var/log/mysql/error.log
/var/log/mysql/query.log (si habilitado)
```

### Métricas a Monitorear

1. **Aplicación**
   - Tiempo de respuesta
   - Tasa de errores
   - Sesiones activas

2. **Base de Datos**
   - Queries lentas
   - Conexiones activas
   - Tamaño de base de datos

3. **Sistema**
   - Uso de CPU
   - Uso de memoria
   - Uso de disco
   - Uso de red

### Herramientas Recomendadas (Futuro)

- **Monitoreo**: Prometheus + Grafana
- **Logs**: ELK Stack (Elasticsearch, Logstash, Kibana)
- **APM**: New Relic o Datadog
- **Uptime**: UptimeRobot o Pingdom

## 🔄 Backup y Recuperación

### Estrategia de Backup

```bash
# Script de backup automático
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups"

# Backup de base de datos
docker-compose exec -T mysql mysqldump \
  -u root -p$MYSQL_ROOT_PASSWORD \
  miconsul_uno > $BACKUP_DIR/db_$DATE.sql

# Backup de archivos subidos
tar -czf $BACKUP_DIR/files_$DATE.tar.gz app/uploads/

# Retener backups de los últimos 30 días
find $BACKUP_DIR -name "*.sql" -mtime +30 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +30 -delete
```

### Procedimiento de Recuperación

1. **Restaurar Base de Datos**
```bash
docker-compose exec -T mysql mysql -u root -p < backup.sql
```

2. **Restaurar Archivos**
```bash
tar -xzf files_backup.tar.gz -C app/
```

3. **Verificar Integridad**
```bash
# Verificar tablas
docker-compose exec mysql mysqlcheck -u root -p --all-databases
```

## 📚 Recursos y Referencias

- [PHP Manual](https://www.php.net/manual/es/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Docker Documentation](https://docs.docker.com/)
- [Apache HTTP Server Documentation](https://httpd.apache.org/docs/)
- [Jenkins Documentation](https://www.jenkins.io/doc/)

## 🔮 Evolución Futura

### Mejoras Planificadas

1. **Migración a PHP 8.x**
2. **Implementación de Framework (Laravel/Symfony)**
3. **API RESTful**
4. **Aplicación móvil**
5. **Microservicios selectivos**
6. **Integración con servicios de terceros**
7. **Machine Learning para diagnósticos**

---

Este documento es un recurso vivo. A medida que el sistema evoluciona, esta documentación debe actualizarse para reflejar los cambios arquitectónicos.
