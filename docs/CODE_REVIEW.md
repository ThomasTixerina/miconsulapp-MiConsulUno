# Guía de Revisión de Código - MiConsul V1

Esta guía proporciona un marco completo para realizar revisiones de código efectivas y constructivas en el proyecto MiConsul V1.

## 📋 Tabla de Contenidos

1. [Objetivos de la Revisión de Código](#objetivos-de-la-revisión-de-código)
2. [Roles y Responsabilidades](#roles-y-responsabilidades)
3. [Checklist para Revisores](#checklist-para-revisores)
4. [Criterios de Calidad](#criterios-de-calidad)
5. [Buenas Prácticas PHP](#buenas-prácticas-php)
6. [Seguridad](#seguridad)
7. [Qué Buscar en una Revisión](#qué-buscar-en-una-revisión)
8. [Cómo Dar Feedback Constructivo](#cómo-dar-feedback-constructivo)
9. [Proceso de Revisión](#proceso-de-revisión)
10. [Preguntas Frecuentes](#preguntas-frecuentes)

## 🎯 Objetivos de la Revisión de Código

La revisión de código tiene múltiples propósitos:

1. **Calidad del código**: Asegurar que el código cumple con los estándares establecidos
2. **Seguridad**: Identificar potenciales vulnerabilidades
3. **Mantenibilidad**: Garantizar que el código sea fácil de entender y mantener
4. **Aprendizaje**: Compartir conocimiento entre el equipo
5. **Consistencia**: Mantener un estilo coherente en toda la base de código
6. **Detección temprana de bugs**: Encontrar problemas antes de que lleguen a producción

## 👥 Roles y Responsabilidades

### Autor del Código

- Escribir código limpio y bien documentado
- Realizar auto-revisión antes de solicitar review
- Proporcionar contexto adecuado en la descripción del PR
- Responder a comentarios de manera constructiva
- Hacer cambios solicitados o justificar decisiones

### Revisor

- Revisar el código en tiempo razonable (2-3 días hábiles)
- Proporcionar feedback constructivo y específico
- Verificar que el código cumple con los estándares
- Sugerir mejoras cuando sea apropiado
- Aprobar cuando el código está listo

### Mantener (Líder Técnico)

- Resolver conflictos o desacuerdos
- Definir y actualizar estándares
- Asegurar consistencia en las revisiones
- Hacer merge del código aprobado

## ✅ Checklist para Revisores

### Checklist General

Use esta checklist para cada Pull Request:

#### 1. Información del PR
- [ ] El título del PR es descriptivo
- [ ] La descripción explica claramente qué hace el cambio
- [ ] Se incluyen issues relacionados
- [ ] El tipo de cambio está especificado (feature, bugfix, etc.)

#### 2. Código
- [ ] El código sigue los estándares de estilo del proyecto
- [ ] Las funciones y métodos son pequeños y enfocados
- [ ] Los nombres de variables, funciones y clases son descriptivos
- [ ] No hay código duplicado
- [ ] No hay código comentado innecesariamente
- [ ] El código es fácil de entender

#### 3. Funcionalidad
- [ ] El código hace lo que dice que hace
- [ ] La lógica es correcta
- [ ] Los casos edge están manejados
- [ ] No rompe funcionalidad existente
- [ ] La funcionalidad está completa

#### 4. Seguridad
- [ ] No hay vulnerabilidades de SQL injection
- [ ] No hay vulnerabilidades de XSS
- [ ] La entrada de usuario está validada
- [ ] La salida está sanitizada
- [ ] No hay credenciales o secretos en el código
- [ ] Los permisos y autorizaciones son correctos

#### 5. Base de Datos
- [ ] Las queries están optimizadas
- [ ] Se usan prepared statements
- [ ] Los índices necesarios están presentes
- [ ] No hay N+1 query problems
- [ ] Las transacciones están bien manejadas

#### 6. Testing
- [ ] El código ha sido probado localmente
- [ ] Los casos de prueba están documentados
- [ ] Se han considerado casos de error
- [ ] Se probó en diferentes navegadores (si aplica)

#### 7. Documentación
- [ ] Los comentarios explican el "por qué", no el "qué"
- [ ] La documentación técnica está actualizada
- [ ] Los cambios de API están documentados
- [ ] El README se actualizó si es necesario

#### 8. Rendimiento
- [ ] No hay loops innecesarios
- [ ] Las queries son eficientes
- [ ] Los recursos se liberan apropiadamente
- [ ] No hay operaciones bloqueantes innecesarias

## 📊 Criterios de Calidad

### Código Limpio

El código debe ser:

#### Legible
```php
// ❌ MAL: Nombres crípticos
function gup($a, $b) {
    return $a + $b;
}

// ✅ BIEN: Nombres descriptivos
function calcularTotalConImpuesto($subtotal, $impuesto) {
    return $subtotal + $impuesto;
}
```

#### Simple
```php
// ❌ MAL: Demasiado complejo
if ($usuario->getRol() == 'admin' || 
    ($usuario->getRol() == 'medico' && $usuario->getTipo() == 'especialista')) {
    if ($fecha >= $fechaInicio && $fecha <= $fechaFin) {
        // hacer algo
    }
}

// ✅ BIEN: Extraer a métodos
if ($this->usuarioPuedeAcceder($usuario) && $this->fechaEnRango($fecha)) {
    // hacer algo
}

private function usuarioPuedeAcceder($usuario) {
    return $usuario->getRol() == 'admin' || 
           $usuario->esMedicoEspecialista();
}

private function fechaEnRango($fecha) {
    return $fecha >= $this->fechaInicio && 
           $fecha <= $this->fechaFin;
}
```

#### DRY (Don't Repeat Yourself)
```php
// ❌ MAL: Código duplicado
function guardarPaciente($datos) {
    if (!isset($datos['nombre']) || empty($datos['nombre'])) {
        throw new Exception('Nombre requerido');
    }
    if (!isset($datos['apellido']) || empty($datos['apellido'])) {
        throw new Exception('Apellido requerido');
    }
    // ...
}

// ✅ BIEN: Extraer validación común
function guardarPaciente($datos) {
    $this->validarCampoRequerido($datos, 'nombre');
    $this->validarCampoRequerido($datos, 'apellido');
    // ...
}

private function validarCampoRequerido($datos, $campo) {
    if (!isset($datos[$campo]) || empty($datos[$campo])) {
        throw new Exception("$campo requerido");
    }
}
```

### Funciones Pequeñas

Una función debe hacer una sola cosa y hacerla bien:

```php
// ❌ MAL: Función que hace demasiado
function procesarPaciente($datos) {
    // Valida
    // Guarda en BD
    // Envía email
    // Genera PDF
    // Actualiza estadísticas
}

// ✅ BIEN: Funciones pequeñas y enfocadas
function procesarPaciente($datos) {
    $this->validarDatosPaciente($datos);
    $paciente = $this->guardarPaciente($datos);
    $this->enviarEmailBienvenida($paciente);
    $this->generarExpediente($paciente);
    $this->actualizarEstadisticas();
    return $paciente;
}
```

### Manejo de Errores

```php
// ❌ MAL: Ignorar errores
$resultado = mysqli_query($conn, $query);
if ($resultado) {
    // procesar
}

// ✅ BIEN: Manejar errores apropiadamente
try {
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $resultado = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error en consulta: " . $e->getMessage());
    throw new DatabaseException("Error al obtener pacientes");
}
```

## 💻 Buenas Prácticas PHP

### SQL Injection Prevention

```php
// ❌ PELIGROSO: Concatenación directa
$query = "SELECT * FROM pacientes WHERE id = " . $_GET['id'];
$result = mysqli_query($conn, $query);

// ✅ SEGURO: Prepared statements (PDO)
$stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");
$stmt->execute([$_GET['id']]);
$result = $stmt->fetchAll();

// ✅ SEGURO: Prepared statements (MySQLi)
$stmt = $mysqli->prepare("SELECT * FROM pacientes WHERE id = ?");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();
$result = $stmt->get_result();
```

### XSS Prevention

```php
// ❌ PELIGROSO: Salida sin sanitizar
echo $nombrePaciente;
echo "<div>" . $_POST['comentario'] . "</div>";

// ✅ SEGURO: Usar htmlspecialchars
echo htmlspecialchars($nombrePaciente, ENT_QUOTES, 'UTF-8');
echo "<div>" . htmlspecialchars($_POST['comentario'], ENT_QUOTES, 'UTF-8') . "</div>";

// ✅ MEJOR: Función helper
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
echo e($nombrePaciente);
```

### Validación de Entrada

```php
// ❌ MAL: Confiar en la entrada del usuario
$edad = $_POST['edad'];
$email = $_POST['email'];

// ✅ BIEN: Validar y sanitizar
$edad = filter_var($_POST['edad'], FILTER_VALIDATE_INT);
if ($edad === false || $edad < 0 || $edad > 150) {
    throw new ValidationException('Edad inválida');
}

$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
if ($email === false) {
    throw new ValidationException('Email inválido');
}
```

### Configuración Segura de Sesiones

```php
// ✅ BIEN: Configuración segura de sesión
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_only_cookies', 1);
session_start();

// Regenerar ID de sesión en login
if ($loginExitoso) {
    session_regenerate_id(true);
}
```

## 🔒 Seguridad

### Checklist de Seguridad Específica

- [ ] **Autenticación**: ¿Las credenciales se manejan de forma segura?
- [ ] **Autorización**: ¿Se verifica que el usuario tenga permisos?
- [ ] **SQL Injection**: ¿Se usan prepared statements?
- [ ] **XSS**: ¿La salida está sanitizada?
- [ ] **CSRF**: ¿Hay tokens CSRF en formularios?
- [ ] **File Upload**: ¿Se valida tipo y tamaño de archivo?
- [ ] **Sesiones**: ¿Las sesiones están configuradas de forma segura?
- [ ] **Passwords**: ¿Se usan funciones de hashing apropiadas?
- [ ] **Logs**: ¿No se guardan datos sensibles en logs?
- [ ] **Error Messages**: ¿Los errores no revelan información sensible?

### Passwords

```php
// ❌ NUNCA: Almacenar passwords en texto plano
$query = "INSERT INTO usuarios (password) VALUES ('$password')";

// ❌ MAL: Usar MD5 o SHA1
$hash = md5($password);

// ✅ BIEN: Usar password_hash
$hash = password_hash($password, PASSWORD_DEFAULT);

// Verificar password
if (password_verify($passwordIngresado, $hashAlmacenado)) {
    // Login exitoso
}
```

### File Upload

```php
// ✅ BIEN: Validar upload de archivos
$allowed = ['jpg', 'jpeg', 'png', 'pdf'];
$filename = $_FILES['archivo']['name'];
$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

if (!in_array($ext, $allowed)) {
    throw new ValidationException('Tipo de archivo no permitido');
}

if ($_FILES['archivo']['size'] > 5 * 1024 * 1024) { // 5MB
    throw new ValidationException('Archivo muy grande');
}

// Generar nombre único
$nuevoNombre = uniqid() . '.' . $ext;
$destino = 'uploads/' . $nuevoNombre;

if (!move_uploaded_file($_FILES['archivo']['tmp_name'], $destino)) {
    throw new Exception('Error al subir archivo');
}
```

## 🔍 Qué Buscar en una Revisión

### 1. Lógica y Algoritmos

- ¿La lógica es correcta?
- ¿Hay casos edge no considerados?
- ¿El algoritmo es eficiente?
- ¿Hay condiciones de carrera?

### 2. Manejo de Datos

- ¿Los datos se validan apropiadamente?
- ¿Las conversiones de tipo son correctas?
- ¿Se manejan valores null/empty?
- ¿Los datos sensibles están protegidos?

### 3. Base de Datos

- ¿Las queries están optimizadas?
- ¿Hay índices apropiados?
- ¿Se usan transacciones cuando es necesario?
- ¿Hay riesgo de deadlocks?

### 4. Interfaz de Usuario

- ¿La UI es intuitiva?
- ¿Hay validación en el cliente?
- ¿Los mensajes de error son claros?
- ¿Es responsive?

### 5. Testing

- ¿El código es testeable?
- ¿Los tests cubren casos importantes?
- ¿Los tests fallan cuando deberían?

## 💬 Cómo Dar Feedback Constructivo

### Principios del Feedback Efectivo

1. **Sea específico**: Señale exactamente qué y dónde
2. **Sea objetivo**: Base sus comentarios en estándares, no en preferencias personales
3. **Sea constructivo**: Ofrezca soluciones, no solo critique
4. **Sea respetuoso**: Critique el código, no a la persona
5. **Explique el por qué**: Ayude al autor a entender la razón

### Ejemplos de Feedback

#### ❌ Feedback Pobre

```
"Este código está mal"
"No me gusta esto"
"Reescribe esto"
```

#### ✅ Feedback Constructivo

```
"Esta función tiene más de 50 líneas y hace varias cosas. 
Considera dividirla en funciones más pequeñas para mejorar 
la legibilidad y facilitar el testing."

"Aquí hay una vulnerabilidad de SQL injection. Deberías usar 
prepared statements como en línea 45 del archivo db.php."

"Esta query podría ser más eficiente si agregas un índice en 
la columna 'fecha_cita'. Esto mejoraría el rendimiento cuando 
hay muchos registros."
```

### Tipos de Comentarios

Use prefijos para clasificar comentarios:

- **[CRÍTICO]**: Debe corregirse antes del merge
- **[BLOCKER]**: Problema de seguridad o bug grave
- **[SUGERENCIA]**: Mejora opcional
- **[NITPICK]**: Detalle menor de estilo
- **[PREGUNTA]**: Necesita aclaración

Ejemplos:

```
[CRÍTICO] Esta función es vulnerable a SQL injection. 
Debe usar prepared statements.

[SUGERENCIA] Considera usar un switch en lugar de múltiples 
if-else para mejor legibilidad.

[PREGUNTA] ¿Por qué usamos este approach en lugar del estándar 
que usamos en el módulo de agenda?

[NITPICK] Falta un espacio después del if según PSR-2.
```

### Reconocer lo Bueno

No solo señale problemas. También reconozca:

```
"✅ Excelente manejo de errores aquí!"
"👍 Me gusta cómo extrajiste esta lógica a un método separado"
"💡 Buena idea usar este patrón"
```

## 🔄 Proceso de Revisión

### 1. Primera Pasada (5-10 minutos)

- Lee la descripción del PR
- Revisa los archivos cambiados
- Entiende el contexto y objetivo
- Identifica áreas de mayor riesgo

### 2. Revisión Detallada (20-30 minutos)

- Revisa cada archivo línea por línea
- Usa el checklist
- Deja comentarios específicos
- Verifica seguridad y lógica

### 3. Testing (10-15 minutos)

- Haz checkout de la rama
- Prueba los cambios localmente
- Verifica casos edge
- Prueba en diferentes escenarios

### 4. Feedback (5-10 minutos)

- Organiza tus comentarios
- Prioriza lo crítico
- Da feedback constructivo
- Aprueba o solicita cambios

### Tiempos Recomendados

- **PR pequeño** (< 100 líneas): 15-20 minutos
- **PR mediano** (100-500 líneas): 30-45 minutos
- **PR grande** (> 500 líneas): 1-2 horas (considerar dividir)

### Estados del PR

1. **En Revisión**: Esperando review
2. **Cambios Solicitados**: El autor debe hacer modificaciones
3. **Aprobado**: Listo para merge
4. **Rechazado**: No se puede mergear (raro)

## ❓ Preguntas Frecuentes

### ¿Cuántos reviewers debe tener un PR?

**Mínimo**: 1 revisor
**Recomendado**: 2 revisores
**Crítico** (producción, seguridad): 2+ revisores

### ¿Qué tan estricto debo ser?

- **Crítico** (seguridad, bugs): Muy estricto, bloquear merge
- **Importante** (estándares, performance): Estricto, solicitar cambios
- **Menor** (estilo, nitpicks): Flexible, puede ser sugerencia

### ¿Debo probar el código localmente?

**Sí, siempre**, especialmente para:
- Nuevas funcionalidades
- Cambios en lógica crítica
- Refactorizaciones grandes
- Fixes de bugs

**No es necesario** para:
- Cambios de documentación
- Correcciones tipográficas
- Cambios muy pequeños de estilo

### ¿Qué hago si no estoy seguro de algo?

1. Pregunta al autor en un comentario
2. Consulta con otro miembro del equipo
3. Investiga en la documentación
4. Si persiste la duda, marca para discusión en equipo

### ¿Cuándo aprobar un PR?

Aprueba cuando:
- [ ] Todos los comentarios críticos están resueltos
- [ ] El código cumple con los estándares
- [ ] No hay problemas de seguridad
- [ ] Probaste los cambios localmente
- [ ] La documentación está actualizada

### ¿Qué hago con PRs muy grandes?

1. Pide al autor que lo divida en PRs más pequeños
2. Si no es posible, programa una sesión de revisión en equipo
3. Enfócate primero en las partes críticas
4. Revisa en múltiples sesiones

## 📚 Recursos Adicionales

- [Code Review Best Practices](https://google.github.io/eng-practices/review/)
- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [PHP: The Right Way](https://phptherightway.com/)
- [PSR-2 Coding Style Guide](https://www.php-fig.org/psr/psr-2/)
- [Clean Code PHP](https://github.com/jupeter/clean-code-php)

## 🎓 Mejora Continua

Como revisor:
- Aprende de las revisiones de otros
- Mantente actualizado con mejores prácticas
- Da y recibe feedback sobre tu estilo de revisión
- Comparte conocimientos con el equipo

Como autor:
- Aprende de los comentarios recibidos
- Haz auto-revisiones antes de solicitar review
- Aplica lo aprendido en futuros PRs
- Agradece el tiempo de los revisores

---

La revisión de código es una herramienta de aprendizaje y mejora continua. ¡Úsala de manera constructiva y positiva!
