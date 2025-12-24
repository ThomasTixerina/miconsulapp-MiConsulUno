# Documentación de API - MiConsul V1

Esta documentación describe los endpoints internos y puntos de integración disponibles en MiConsul V1.

## 📋 Tabla de Contenidos

1. [Visión General](#visión-general)
2. [Autenticación](#autenticación)
3. [Endpoints de Pacientes](#endpoints-de-pacientes)
4. [Endpoints de Citas](#endpoints-de-citas)
5. [Endpoints de Consultas](#endpoints-de-consultas)
6. [Endpoints de Usuarios](#endpoints-de-usuarios)
7. [Códigos de Respuesta](#códigos-de-respuesta)
8. [Ejemplos de Uso](#ejemplos-de-uso)
9. [Errores Comunes](#errores-comunes)

## 🌐 Visión General

MiConsul V1 no implementa una API RESTful formal. Sin embargo, varios archivos PHP procesan requests HTTP y pueden considerarse como endpoints internos.

### Base URL

```
Desarrollo: http://localhost:8000
UAT: http://192.168.1.197:8000
Producción: http://192.168.1.197:9000
```

### Formato de Respuesta

La mayoría de endpoints retornan HTML o redirigen a otras páginas. Algunos endpoints AJAX retornan JSON.

### Convenciones

- **Método HTTP**: Principalmente POST para operaciones que modifican datos
- **Formato**: HTML forms con `application/x-www-form-urlencoded`
- **Respuestas AJAX**: JSON cuando se especifica

## 🔐 Autenticación

### Sistema de Sesiones

MiConsul usa sesiones PHP para autenticación:

```php
// Iniciar sesión
session_start();

// Verificar autenticación
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
```

### Login

**Endpoint:** `POST /login.php`

**Parámetros:**
```
email: string (requerido) - Email del usuario
password: string (requerido) - Contraseña del usuario
```

**Respuesta Exitosa:**
```
Redirección a: /index.php
Session establecida con:
  - usuario_id
  - rol
  - nombre
```

**Respuesta de Error:**
```
Redirección a: /wronglogin.php
```

**Ejemplo:**
```html
<form action="login.php" method="POST">
    <input type="email" name="email" required>
    <input type="password" name="password" required>
    <button type="submit">Iniciar Sesión</button>
</form>
```

### Logout

**Endpoint:** `GET /logout.php`

**Efecto:**
- Destruye la sesión
- Redirecciona a `/loggedout.php`

### Verificación de Permisos

Muchos archivos verifican roles:

```php
// Ejemplo de verificación de rol
if ($_SESSION['rol'] !== 'admin' && $_SESSION['rol'] !== 'medico') {
    die('Acceso denegado');
}
```

## 👥 Endpoints de Pacientes

### Listar Pacientes

**Ubicación:** `/administracion/pacientes/listar.php`

**Método:** GET

**Parámetros de Query:**
```
search: string (opcional) - Término de búsqueda
page: int (opcional) - Número de página
limit: int (opcional) - Registros por página
```

**Respuesta:** HTML table con lista de pacientes

---

### Crear Paciente

**Ubicación:** `/administracion/pacientes/procesar_nuevo.php`

**Método:** POST

**Parámetros:**
```php
[
    'nombre' => string (requerido),
    'apellido_paterno' => string (requerido),
    'apellido_materno' => string (opcional),
    'fecha_nacimiento' => date (requerido, formato: YYYY-MM-DD),
    'genero' => enum ('M', 'F', 'Otro') (requerido),
    'telefono' => string (opcional),
    'email' => email (opcional),
    'direccion' => string (opcional),
    'rfc' => string (opcional),
    'curp' => string (opcional)
]
```

**Validaciones:**
- Nombre y apellido paterno son obligatorios
- Email debe tener formato válido
- Fecha de nacimiento no puede ser futura
- RFC debe tener 12-13 caracteres
- CURP debe tener 18 caracteres

**Respuesta Exitosa:**
```
Redirección a: /administracion/pacientes/ver.php?id=[nuevo_id]
```

**Respuesta de Error:**
```
Redirección a: /administracion/pacientes/nuevo.php?error=[mensaje]
```

---

### Buscar Paciente

**Ubicación:** `/administracion/pacientes/buscar.php`

**Método:** GET/POST

**Parámetros:**
```
q: string - Término de búsqueda (nombre, apellido, RFC, CURP)
```

**Respuesta:** HTML con resultados de búsqueda

**Ejemplo de Query SQL subyacente:**
```sql
SELECT * FROM pacientes 
WHERE nombre LIKE ? 
   OR apellido_paterno LIKE ? 
   OR apellido_materno LIKE ?
   OR rfc LIKE ?
   OR curp LIKE ?
LIMIT 50
```

---

### Ver Paciente

**Ubicación:** `/administracion/pacientes/ver.php`

**Método:** GET

**Parámetros:**
```
id: int (requerido) - ID del paciente
```

**Respuesta:** HTML con información completa del paciente

---

### Actualizar Paciente

**Ubicación:** `/administracion/pacientes/actualizar.php`

**Método:** POST

**Parámetros:**
```php
[
    'id' => int (requerido),
    'nombre' => string (requerido),
    'apellido_paterno' => string (requerido),
    // ... otros campos igual que en crear
]
```

**Respuesta:** Redirección a ver paciente o formulario de edición con error

---

### Eliminar Paciente (Soft Delete)

**Ubicación:** `/administracion/pacientes/eliminar.php`

**Método:** POST

**Parámetros:**
```
id: int (requerido) - ID del paciente
confirmar: boolean (requerido) - Confirmación de eliminación
```

**Efecto:** Marca el paciente como inactivo (activo = 0)

## 📅 Endpoints de Citas

### Listar Citas

**Ubicación:** `/agenda/calendario.php`

**Método:** GET

**Parámetros:**
```
fecha: date (opcional) - Fecha para mostrar (default: hoy)
medico_id: int (opcional) - Filtrar por médico
```

**Respuesta:** Vista de calendario con citas

---

### Crear Cita

**Ubicación:** `/agenda/procesar_cita.php`

**Método:** POST

**Parámetros:**
```php
[
    'paciente_id' => int (requerido),
    'medico_id' => int (requerido),
    'fecha_hora' => datetime (requerido, formato: YYYY-MM-DD HH:MM:SS),
    'duracion_minutos' => int (opcional, default: 30),
    'motivo_consulta' => string (requerido),
    'notas' => string (opcional)
]
```

**Validaciones:**
- Fecha no puede ser en el pasado
- Médico debe existir y estar activo
- Paciente debe existir
- No debe haber conflicto de horario

**Respuesta Exitosa:**
```json
{
    "success": true,
    "cita_id": 123,
    "mensaje": "Cita agendada exitosamente"
}
```

**Respuesta de Error:**
```json
{
    "success": false,
    "error": "Horario no disponible"
}
```

---

### Obtener Citas del Día (AJAX)

**Ubicación:** `/agenda/api/citas_dia.php`

**Método:** GET

**Parámetros:**
```
fecha: date (requerido, formato: YYYY-MM-DD)
medico_id: int (opcional)
```

**Respuesta:**
```json
{
    "success": true,
    "citas": [
        {
            "id": 1,
            "hora": "09:00",
            "paciente": "Juan Pérez González",
            "motivo": "Consulta general",
            "estado": "confirmada"
        },
        {
            "id": 2,
            "hora": "10:00",
            "paciente": "María López García",
            "motivo": "Seguimiento",
            "estado": "pendiente"
        }
    ]
}
```

---

### Cancelar Cita

**Ubicación:** `/agenda/cancelar_cita.php`

**Método:** POST

**Parámetros:**
```
cita_id: int (requerido)
motivo_cancelacion: string (requerido)
```

**Respuesta:** Redirección al calendario

## 🏥 Endpoints de Consultas

### Registrar Consulta

**Ubicación:** `/expediente/procesar_consulta.php`

**Método:** POST

**Parámetros:**
```php
[
    'paciente_id' => int (requerido),
    'cita_id' => int (opcional),
    'fecha_consulta' => datetime (requerido),
    'motivo' => string (requerido),
    'sintomas' => string (requerido),
    'diagnostico' => string (requerido),
    'tratamiento' => string (requerido),
    'observaciones' => string (opcional),
    
    // Signos vitales
    'peso' => float (opcional),
    'altura' => float (opcional),
    'presion_arterial' => string (opcional),
    'temperatura' => float (opcional),
    
    // Receta (opcional)
    'generar_receta' => boolean,
    'medicamentos' => array (si generar_receta = true)
]
```

**Ejemplo de Medicamentos:**
```php
'medicamentos' => [
    [
        'nombre' => 'Paracetamol 500mg',
        'dosis' => '1 tableta cada 8 horas',
        'duracion' => '5 días'
    ],
    [
        'nombre' => 'Amoxicilina 500mg',
        'dosis' => '1 cápsula cada 12 horas',
        'duracion' => '7 días'
    ]
]
```

**Respuesta Exitosa:**
```
Redirección a: /expediente/ver_consulta.php?id=[consulta_id]
```

---

### Ver Historial de Consultas

**Ubicación:** `/expediente/historial.php`

**Método:** GET

**Parámetros:**
```
paciente_id: int (requerido)
limit: int (opcional, default: 10) - Número de consultas a mostrar
```

**Respuesta:** HTML con listado de consultas ordenadas por fecha descendente

---

### Generar Receta (PDF)

**Ubicación:** `/expediente/generar_receta_pdf.php`

**Método:** GET

**Parámetros:**
```
consulta_id: int (requerido)
```

**Respuesta:** PDF downloadable con la receta médica

## 👤 Endpoints de Usuarios

### Listar Usuarios

**Ubicación:** `/administracion/usuarios/listar.php`

**Método:** GET

**Requiere:** Rol de admin

**Respuesta:** HTML table con lista de usuarios

---

### Crear Usuario

**Ubicación:** `/administracion/usuarios/crear.php`

**Método:** POST

**Requiere:** Rol de admin

**Parámetros:**
```php
[
    'email' => email (requerido, único),
    'password' => string (requerido, min 8 caracteres),
    'nombre' => string (requerido),
    'apellido' => string (requerido),
    'rol' => enum ('admin', 'medico', 'recepcionista', 'cajero')
]
```

**Validaciones:**
- Email único en el sistema
- Password debe tener al menos 8 caracteres
- Password se almacena con password_hash()

**Respuesta:** Redirección a lista de usuarios

---

### Cambiar Contraseña

**Ubicación:** `/usuarios/cambiar_password.php`

**Método:** POST

**Parámetros:**
```
password_actual: string (requerido)
password_nuevo: string (requerido)
password_confirmar: string (requerido)
```

**Validaciones:**
- Password actual debe ser correcto
- Passwords nuevos deben coincidir
- Password nuevo debe tener al menos 8 caracteres

## 📊 Códigos de Respuesta

### HTTP Status Codes

| Código | Significado | Uso en MiConsul |
|--------|-------------|-----------------|
| 200 | OK | Página cargada exitosamente |
| 302 | Found (Redirect) | Redirección después de acción exitosa |
| 400 | Bad Request | Datos de formulario inválidos |
| 401 | Unauthorized | Usuario no autenticado |
| 403 | Forbidden | Usuario sin permisos |
| 404 | Not Found | Recurso no existe |
| 500 | Internal Server Error | Error del servidor |

### Códigos de Respuesta Personalizados (JSON)

```json
// Éxito
{
    "success": true,
    "data": { ... },
    "mensaje": "Operación exitosa"
}

// Error de validación
{
    "success": false,
    "error": "Campos requeridos faltantes",
    "campos": ["nombre", "email"]
}

// Error del servidor
{
    "success": false,
    "error": "Error al procesar la solicitud"
}
```

## 💡 Ejemplos de Uso

### Ejemplo 1: Login con cURL

```bash
curl -X POST http://localhost:8000/login.php \
  -d "email=medico@miconsul.com" \
  -d "password=mipassword123" \
  -c cookies.txt
```

### Ejemplo 2: Crear Paciente con cURL

```bash
curl -X POST http://localhost:8000/administracion/pacientes/procesar_nuevo.php \
  -b cookies.txt \
  -d "nombre=Juan" \
  -d "apellido_paterno=Pérez" \
  -d "apellido_materno=González" \
  -d "fecha_nacimiento=1990-01-15" \
  -d "genero=M" \
  -d "telefono=5551234567" \
  -d "email=juan.perez@email.com"
```

### Ejemplo 3: Consultar Citas del Día con JavaScript

```javascript
// Obtener citas del día actual
fetch('/agenda/api/citas_dia.php?fecha=2024-01-15')
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('Citas del día:', data.citas);
      data.citas.forEach(cita => {
        console.log(`${cita.hora} - ${cita.paciente}: ${cita.motivo}`);
      });
    }
  })
  .catch(error => console.error('Error:', error));
```

### Ejemplo 4: Formulario de Búsqueda de Paciente

```html
<form action="/administracion/pacientes/buscar.php" method="GET">
    <input 
        type="text" 
        name="q" 
        placeholder="Buscar paciente (nombre, RFC, CURP)"
        required
    >
    <button type="submit">Buscar</button>
</form>
```

### Ejemplo 5: AJAX para Verificar Disponibilidad de Horario

```javascript
function verificarDisponibilidad(medicoId, fechaHora) {
    return fetch('/agenda/api/verificar_disponibilidad.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            medico_id: medicoId,
            fecha_hora: fechaHora
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.disponible) {
            console.log('Horario disponible');
            return true;
        } else {
            console.log('Horario no disponible:', data.motivo);
            return false;
        }
    });
}

// Uso
verificarDisponibilidad(5, '2024-01-15 10:00:00')
    .then(disponible => {
        if (disponible) {
            // Permitir agendar cita
        }
    });
```

## ❌ Errores Comunes

### Error 1: Sesión Expirada

**Síntoma:**
```
Redirección continua a login.php
```

**Causa:** La sesión ha expirado o las cookies no se están enviando

**Solución:**
```php
// Incrementar tiempo de sesión en php.ini
session.gc_maxlifetime = 3600  // 1 hora

// O configurar programáticamente
ini_set('session.gc_maxlifetime', 3600);
```

### Error 2: Acceso Denegado

**Síntoma:**
```html
<h1>Acceso Denegado</h1>
<p>No tienes permisos para acceder a esta página</p>
```

**Causa:** El usuario no tiene el rol requerido

**Solución:** Verificar que el usuario tenga el rol apropiado en la tabla `usuarios`

### Error 3: Error de Conexión a Base de Datos

**Síntoma:**
```
Warning: mysqli_connect(): (HY000/2002): Connection refused
```

**Causa:** No se puede conectar a MySQL

**Solución:**
```bash
# Verificar que MySQL esté corriendo
docker-compose ps mysql

# Verificar configuración en config.php
# Asegurar que MYSQL_HOST apunta a 'mysql' en Docker
```

### Error 4: Campo Requerido Faltante

**Síntoma:**
```json
{
    "success": false,
    "error": "Campo 'nombre' es requerido"
}
```

**Causa:** Parámetro obligatorio no enviado

**Solución:** Verificar que todos los campos requeridos estén en el POST

### Error 5: Formato de Fecha Inválido

**Síntoma:**
```
Error al procesar fecha
```

**Causa:** Formato de fecha incorrecto

**Solución:** Usar formato ISO 8601: `YYYY-MM-DD` o `YYYY-MM-DD HH:MM:SS`

```javascript
// JavaScript
const fecha = new Date().toISOString().split('T')[0]; // 2024-01-15

// PHP
$fecha = date('Y-m-d'); // 2024-01-15
```

## 🔮 API RESTful Futura

Para una futura versión, se planea implementar una API RESTful completa con:

- Autenticación vía JWT (JSON Web Tokens)
- Versionado de API (`/api/v1/...`)
- Documentación con OpenAPI/Swagger
- Rate limiting
- Webhooks para integraciones
- API keys para clientes externos

### Ejemplo de Diseño Futuro

```
GET    /api/v1/pacientes         - Listar pacientes
POST   /api/v1/pacientes         - Crear paciente
GET    /api/v1/pacientes/:id     - Ver paciente
PUT    /api/v1/pacientes/:id     - Actualizar paciente
DELETE /api/v1/pacientes/:id     - Eliminar paciente

GET    /api/v1/citas             - Listar citas
POST   /api/v1/citas             - Crear cita
GET    /api/v1/citas/:id         - Ver cita
PATCH  /api/v1/citas/:id/cancelar - Cancelar cita
```

## 📚 Recursos Adicionales

- [REST API Tutorial](https://restfulapi.net/)
- [HTTP Status Codes](https://httpstatuses.com/)
- [JSON API Specification](https://jsonapi.org/)
- [OpenAPI Specification](https://swagger.io/specification/)

## 🤝 Contribuir

Si desarrollas nuevos endpoints o modificas existentes, por favor:

1. Documenta los cambios en este archivo
2. Incluye ejemplos de uso
3. Describe parámetros y respuestas
4. Añade manejo de errores apropiado

---

Esta documentación refleja el estado actual del sistema. Para la implementación de una API RESTful formal, consulta con el equipo de desarrollo.
