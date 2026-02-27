# MiConsul V1

Sistema integral de gestión médica y administrativa para consultorios y clínicas.

## 📋 Descripción

MiConsul V1 es una plataforma web completa desarrollada en PHP que facilita la gestión de consultorios médicos, incluyendo:

- **Gestión de Pacientes**: Registro, expedientes médicos y seguimiento de historial clínico
- **Agenda de Citas**: Programación y gestión de consultas médicas
- **Administración**: Control de usuarios, roles y permisos
- **Caja y Facturación**: Gestión de pagos y emisión de comprobantes
- **Reportes**: Generación de reportes administrativos y médicos
- **Sistema de Referidos**: Gestión de pacientes referidos por otros profesionales

## 🚀 Características Principales

- Interfaz web intuitiva y responsive
- Sistema de autenticación y autorización por roles
- Gestión completa de expedientes médicos electrónicos
- Módulo de caja integrado
- Sistema de reportes personalizables
- Backup automatizado de base de datos
- Despliegue containerizado con Docker

## 🛠️ Stack Tecnológico

- **Backend**: PHP 5.6
- **Servidor Web**: Apache 2
- **Base de Datos**: MySQL
- **Containerización**: Docker & Docker Compose
- **CI/CD**: Jenkins
- **Control de Versiones**: Git

## 📦 Requisitos Previos

Antes de comenzar, asegúrate de tener instalado:

- [Docker](https://docs.docker.com/get-docker/) (versión 20.10 o superior)
- [Docker Compose](https://docs.docker.com/compose/install/) (versión 1.29 o superior)
- Git (versión 2.0 o superior)
- 2GB de RAM mínimo disponible
- 5GB de espacio en disco

### Para Desarrollo Local (Opcional)
- PHP 5.6 o superior
- MySQL 5.7 o superior
- Composer (para gestión de dependencias PHP)

## 🔧 Instalación y Configuración

### Instalación con Docker (Recomendado)

1. **Clonar el repositorio**
```bash
git clone https://github.com/ThomasTixerina/MiConsulUno.git
cd MiConsulUno
```

2. **Configurar variables de entorno**
```bash
# Las credenciales por defecto están en docker-compose.yml
# Para producción, modifica estos valores según tus necesidades
```

3. **Construir y levantar los contenedores**
```bash
docker-compose up -d
```

4. **Verificar que los servicios estén corriendo**
```bash
docker-compose ps
```

5. **Acceder a la aplicación**
- Aplicación principal: http://localhost:8000
- phpMyAdmin: http://localhost:8000/myadmin (si está habilitado)

### Configuración Inicial de Base de Datos

La base de datos se inicializa automáticamente al levantar los contenedores. Los scripts de inicialización se encuentran en `/db_build/init/`.

## 📖 Guía de Inicio Rápido

### Primera Vez

1. Accede a http://localhost:8000
2. Usa las credenciales de administrador por defecto (consulta con el equipo)
3. Cambia tu contraseña inmediatamente
4. Configura los parámetros del sistema según tus necesidades

### Uso Diario

- **Registrar paciente**: Navegas a Administración > Pacientes > Nuevo
- **Agendar cita**: Menú Agenda > Nueva Cita
- **Consultar expediente**: Expediente > Buscar Paciente
- **Generar reporte**: Reportes > Seleccionar tipo de reporte

## 🏗️ Arquitectura del Proyecto

```
MiConsulUno/
├── app/                    # Código fuente de la aplicación PHP
│   ├── administracion/    # Módulo de administración
│   ├── agenda/            # Módulo de agenda de citas
│   ├── caja/              # Módulo de caja y facturación
│   ├── expediente/        # Módulo de expedientes médicos
│   ├── reportes/          # Módulo de reportes
│   ├── usuarios/          # Gestión de usuarios
│   ├── assets/            # Recursos estáticos (CSS, JS, imágenes)
│   ├── componentes/       # Componentes reutilizables
│   └── config.php         # Configuración de la aplicación
├── db_build/              # Scripts de construcción de base de datos
│   ├── init/              # Scripts de inicialización SQL
│   └── Dockerfile         # Dockerfile para MySQL
├── backup_scripts/        # Scripts de respaldo automático
├── .github/               # Configuración de GitHub (templates, workflows)
├── docs/                  # Documentación del proyecto
├── Dockerfile             # Dockerfile para la aplicación PHP
├── docker-compose.yml     # Configuración de servicios Docker
├── Jenkinsfile            # Pipeline de CI/CD
└── config.toml            # Configuración de versión del proyecto
```

### Flujo de Datos

1. **Usuario** → Interfaz Web (Apache/PHP)
2. **Aplicación PHP** → Base de Datos MySQL
3. **Jenkins** → Construcción y Despliegue Automatizado
4. **Docker** → Orquestación de Contenedores

Para más detalles sobre la arquitectura, consulta [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

## 🧪 Testing

```bash
# Ejecutar tests (cuando estén implementados)
docker-compose exec php-apache php vendor/bin/phpunit
```

## 📚 Documentación Adicional

- [Guía de Contribución](docs/CONTRIBUTING.md) - Cómo contribuir al proyecto
- [Guía de Desarrollo](docs/DEVELOPMENT.md) - Configuración del entorno de desarrollo
- [Guía de Revisión de Código](docs/CODE_REVIEW.md) - Estándares de revisión
- [Arquitectura del Sistema](docs/ARCHITECTURE.md) - Detalles técnicos de arquitectura
- [Guía de Despliegue](docs/DEPLOYMENT.md) - Proceso de deployment
- [Documentación API](docs/API.md) - Endpoints y APIs disponibles

## 🤝 Contribución

¡Las contribuciones son bienvenidas! Por favor, lee nuestra [Guía de Contribución](docs/CONTRIBUTING.md) para más detalles sobre:

- Cómo reportar bugs
- Cómo proponer nuevas funcionalidades
- Proceso de desarrollo y pull requests
- Estándares de código

## 🔒 Seguridad

Si encuentras alguna vulnerabilidad de seguridad, por favor **NO** abras un issue público. En su lugar, contacta directamente al equipo de desarrollo.

## 📋 Backups

Los scripts de backup automático se encuentran en `/backup_scripts/`. Configura cron jobs para ejecutarlos periódicamente:

```bash
# Ejemplo de cron job para backup diario a las 2 AM
0 2 * * * /ruta/al/backup_script.sh
```

## 🐛 Troubleshooting

### Problema: Los contenedores no inician
```bash
# Verificar logs
docker-compose logs php-apache
docker-compose logs mysql

# Reiniciar servicios
docker-compose down
docker-compose up -d
```

### Problema: Error de conexión a base de datos
- Verifica que el contenedor MySQL esté corriendo: `docker-compose ps`
- Revisa las credenciales en `docker-compose.yml`
- Verifica la conectividad: `docker-compose exec php-apache ping mysql`

### Problema: Permisos de archivos
```bash
# Ajustar permisos en el contenedor
docker-compose exec php-apache chown -R www-data:www-data /var/www/html
```

## 📝 Changelog

Para ver el historial de cambios y versiones, consulta el archivo de [Releases](https://github.com/ThomasTixerina/MiConsulUno/releases).

## 👥 Equipo

- **Desarrollo y Mantenimiento**: Thomas Tixerina
- **Organización**: [ThomasTixerina](https://github.com/ThomasTixerina)

## 📄 Licencia

Este proyecto es propietario. Todos los derechos reservados.

## 📞 Contacto y Soporte

Para preguntas, sugerencias o soporte:

- **Issues**: [GitHub Issues](https://github.com/ThomasTixerina/MiConsulUno/issues)
- **Email**: [Contactar al equipo]
- **Documentación**: [Wiki del proyecto](https://github.com/ThomasTixerina/MiConsulUno/wiki)

## 🙏 Agradecimientos

Gracias a todos los contribuidores y al equipo que ha hecho posible este proyecto.

---

**Nota**: Este README es para la versión 1 de MiConsul. Para versiones anteriores o posteriores, consulta las ramas correspondientes.
