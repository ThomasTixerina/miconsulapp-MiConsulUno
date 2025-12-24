# Guía de Contribución - MiConsul V1

¡Gracias por tu interés en contribuir a MiConsul V1! Esta guía te ayudará a entender cómo puedes colaborar efectivamente con el proyecto.

## 📋 Tabla de Contenidos

1. [Código de Conducta](#código-de-conducta)
2. [¿Cómo puedo contribuir?](#cómo-puedo-contribuir)
3. [Configuración del Entorno](#configuración-del-entorno)
4. [Proceso de Desarrollo](#proceso-de-desarrollo)
5. [Estándares de Código](#estándares-de-código)
6. [Proceso de Commits](#proceso-de-commits)
7. [Pull Requests](#pull-requests)
8. [Revisión de Código](#revisión-de-código)

## 📜 Código de Conducta

Este proyecto se adhiere a un Código de Conducta que todos los contribuidores deben seguir. Por favor, lee [CODE_OF_CONDUCT.md](../CODE_OF_CONDUCT.md) antes de contribuir.

## 🤝 ¿Cómo puedo contribuir?

Hay muchas formas de contribuir a MiConsul V1:

### Reportar Bugs

Si encuentras un bug, por favor:

1. Verifica que el bug no haya sido reportado ya en [Issues](https://github.com/ThomasTixerina/MiConsulUno/issues)
2. Si no existe, abre un nuevo issue usando la plantilla de bug report
3. Incluye toda la información solicitada en la plantilla
4. Añade capturas de pantalla si es relevante
5. Etiqueta el issue apropiadamente

### Proponer Nuevas Funcionalidades

Para proponer una nueva funcionalidad:

1. Abre un issue usando la plantilla de feature request
2. Describe claramente el problema que resuelve
3. Explica la solución propuesta
4. Considera alternativas
5. Espera feedback del equipo antes de comenzar a codificar

### Mejorar la Documentación

La documentación siempre puede mejorar. Puedes:

- Corregir errores tipográficos
- Aclarar explicaciones confusas
- Añadir ejemplos
- Traducir documentación
- Crear diagramas o ilustraciones

### Contribuir con Código

Para contribuir código:

1. Encuentra un issue existente o crea uno nuevo
2. Comenta en el issue que trabajarás en él
3. Sigue el proceso de desarrollo descrito abajo
4. Envía un Pull Request

## ⚙️ Configuración del Entorno

### Hacer Fork y Clonar el Repositorio

1. **Haz Fork del repositorio**
   - Ve a https://github.com/ThomasTixerina/MiConsulUno
   - Click en el botón "Fork" en la esquina superior derecha

2. **Clona tu fork**
```bash
git clone https://github.com/TU-USUARIO/MiConsulUno.git
cd MiConsulUno
```

3. **Añade el repositorio original como upstream**
```bash
git remote add upstream https://github.com/ThomasTixerina/MiConsulUno.git
```

4. **Verifica los remotes**
```bash
git remote -v
# origin    https://github.com/TU-USUARIO/MiConsulUno.git (fetch)
# origin    https://github.com/TU-USUARIO/MiConsulUno.git (push)
# upstream  https://github.com/ThomasTixerina/MiConsulUno.git (fetch)
# upstream  https://github.com/ThomasTixerina/MiConsulUno.git (push)
```

### Configurar el Entorno de Desarrollo

Para configurar tu entorno de desarrollo local, sigue las instrucciones detalladas en [DEVELOPMENT.md](DEVELOPMENT.md).

## 🔄 Proceso de Desarrollo

### Estrategia de Branching

Seguimos un modelo de branching basado en Git Flow:

- **`main`**: Rama de producción, siempre estable
- **`uat`**: Rama de User Acceptance Testing (pre-producción)
- **`dev`**: Rama de desarrollo, integración continua
- **`feature/*`**: Ramas para nuevas funcionalidades
- **`bugfix/*`**: Ramas para correcciones de bugs
- **`hotfix/*`**: Ramas para correcciones urgentes en producción

### Crear una Nueva Rama

1. **Asegúrate de estar actualizado**
```bash
git checkout dev
git pull upstream dev
```

2. **Crea tu rama**
```bash
# Para una nueva funcionalidad
git checkout -b feature/nombre-descriptivo

# Para un bug fix
git checkout -b bugfix/nombre-del-bug

# Para un hotfix
git checkout -b hotfix/descripcion-urgente
```

### Nomenclatura de Ramas

- Usa minúsculas
- Separa palabras con guiones
- Sé descriptivo pero conciso
- Ejemplos:
  - `feature/agregar-modulo-recetas`
  - `bugfix/corregir-calculo-edad`
  - `hotfix/seguridad-sql-injection`

## 💻 Estándares de Código

### PHP

Seguimos los estándares PSR-2 y PSR-12 de PHP-FIG:

#### Indentación y Formato
```php
<?php
// Usar 4 espacios para indentación (no tabs)
class EjemploClase
{
    public function ejemploMetodo($parametro)
    {
        if ($condicion) {
            // código aquí
        }
    }
}
```

#### Nomenclatura
- **Clases**: PascalCase (`PacienteController`, `ExpedienteModel`)
- **Métodos y funciones**: camelCase (`obtenerPaciente()`, `calcularEdad()`)
- **Variables**: camelCase (`$nombrePaciente`, `$fechaNacimiento`)
- **Constantes**: UPPER_SNAKE_CASE (`MAX_INTENTOS`, `DB_HOST`)

#### Comentarios
```php
/**
 * Descripción breve del método
 *
 * Descripción más detallada si es necesario.
 * Puede ocupar múltiples líneas.
 *
 * @param string $parametro Descripción del parámetro
 * @return bool Descripción del valor de retorno
 */
public function metodoEjemplo($parametro)
{
    // Comentario de una línea para lógica compleja
    return true;
}
```

#### Seguridad

**IMPORTANTE**: Siempre sigue estas prácticas de seguridad:

```php
// ✅ CORRECTO: Usar prepared statements
$stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");
$stmt->execute([$id]);

// ❌ INCORRECTO: Concatenación directa (SQL injection)
$query = "SELECT * FROM pacientes WHERE id = " . $id;

// ✅ CORRECTO: Sanitizar salida HTML
echo htmlspecialchars($nombrePaciente, ENT_QUOTES, 'UTF-8');

// ❌ INCORRECTO: Salida directa (XSS)
echo $nombrePaciente;

// ✅ CORRECTO: Validar entrada
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    // procesar email
}
```

### SQL

```sql
-- Usar mayúsculas para palabras clave SQL
SELECT nombre, apellido
FROM pacientes
WHERE fecha_registro >= '2024-01-01'
ORDER BY apellido ASC;

-- Usar nombres descriptivos en español para tablas y columnas
CREATE TABLE citas_medicas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    paciente_id INT NOT NULL,
    fecha_hora DATETIME NOT NULL,
    motivo_consulta TEXT,
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id)
);
```

### JavaScript

```javascript
// Usar camelCase
const nombreCompleto = 'Juan Pérez';

// Usar const/let, no var
const CONSTANTE = 'valor';
let variable = 'otro valor';

// Funciones descriptivas
function validarFormularioPaciente() {
    // código aquí
}

// Comentarios claros
// Valida que el formato del RFC sea correcto
if (!validarRFC(rfc)) {
    mostrarError('RFC inválido');
}
```

### HTML/CSS

```html
<!-- Usar indentación de 2 espacios -->
<div class="contenedor-pacientes">
  <h2>Lista de Pacientes</h2>
  <ul class="lista-pacientes">
    <li>Paciente 1</li>
  </ul>
</div>
```

```css
/* Usar nombres de clases descriptivas en español */
.boton-guardar {
  background-color: #4CAF50;
  color: white;
  padding: 10px 20px;
}

/* Agrupar propiedades relacionadas */
.card-paciente {
  /* Posicionamiento */
  position: relative;
  
  /* Modelo de caja */
  padding: 15px;
  margin: 10px 0;
  
  /* Visual */
  background-color: #fff;
  border: 1px solid #ddd;
}
```

## 📝 Proceso de Commits

### Conventional Commits

Usamos el estándar [Conventional Commits](https://www.conventionalcommits.org/) para mensajes de commit:

```
<tipo>(<alcance>): <descripción>

[cuerpo opcional]

[footer opcional]
```

#### Tipos de Commit

- **feat**: Nueva funcionalidad
- **fix**: Corrección de bug
- **docs**: Cambios en documentación
- **style**: Cambios de formato (espacios, comas, etc.)
- **refactor**: Refactorización de código
- **perf**: Mejoras de rendimiento
- **test**: Añadir o modificar tests
- **chore**: Tareas de mantenimiento

#### Ejemplos

```bash
# Funcionalidad nueva
git commit -m "feat(agenda): agregar filtro por especialidad médica"

# Corrección de bug
git commit -m "fix(caja): corregir cálculo de IVA en facturas"

# Documentación
git commit -m "docs(readme): actualizar instrucciones de instalación"

# Refactorización
git commit -m "refactor(expediente): extraer lógica de validación a función separada"

# Con cuerpo descriptivo
git commit -m "feat(pacientes): agregar campo de teléfono móvil

- Añadir columna 'telefono_movil' a la tabla pacientes
- Actualizar formulario de registro
- Agregar validación de formato telefónico"
```

### Buenas Prácticas para Commits

1. **Commits atómicos**: Un commit = un cambio lógico
2. **Mensajes claros**: Describe QUÉ y POR QUÉ, no CÓMO
3. **Commits frecuentes**: Haz commit frecuentemente, no acumules cambios
4. **Revisa antes de commit**: Usa `git diff` para revisar tus cambios

```bash
# Ver cambios antes de hacer commit
git diff

# Agregar archivos específicos
git add app/pacientes/registro.php

# Hacer commit con mensaje descriptivo
git commit -m "feat(pacientes): validar RFC antes de guardar"

# Push a tu rama
git push origin feature/tu-rama
```

## 🔀 Pull Requests

### Antes de Crear un PR

1. **Actualiza tu rama con dev**
```bash
git checkout dev
git pull upstream dev
git checkout tu-rama
git rebase dev
```

2. **Asegúrate de que todo funciona**
```bash
# Levanta el entorno
docker-compose up -d

# Verifica que no hay errores
docker-compose logs php-apache
```

3. **Revisa tus cambios**
```bash
git diff dev...tu-rama
```

### Crear el Pull Request

1. Push de tu rama a tu fork
```bash
git push origin tu-rama
```

2. Ve a GitHub y crea el Pull Request
3. Usa la plantilla de PR proporcionada
4. Completa toda la información solicitada
5. Asigna reviewers apropiados
6. Añade labels relevantes

### Plantilla de Pull Request

Al crear un PR, asegúrate de:

- [ ] Completar la descripción de cambios
- [ ] Especificar el tipo de cambio
- [ ] Listar los issues relacionados
- [ ] Completar el checklist pre-merge
- [ ] Añadir capturas de pantalla si hay cambios visuales
- [ ] Describir el testing realizado

### Durante la Revisión

- Responde a los comentarios de manera constructiva
- Haz los cambios solicitados en commits adicionales
- Pide aclaraciones si no entiendes un comentario
- Marca conversaciones como resueltas cuando aplique

## 👀 Revisión de Código

Como revisor, consulta la [Guía de Revisión de Código](CODE_REVIEW.md) para criterios detallados.

## ✅ Checklist antes de Enviar PR

- [ ] El código sigue los estándares establecidos
- [ ] He probado los cambios localmente
- [ ] He actualizado la documentación si es necesario
- [ ] Los commits siguen el formato Conventional Commits
- [ ] He resuelto todos los conflictos con la rama base
- [ ] No hay errores de linting
- [ ] He añadido comentarios donde el código es complejo
- [ ] He considerado implicaciones de seguridad
- [ ] He probado en diferentes navegadores (si aplica)

## 🧪 Ejecutar Tests

```bash
# Cuando los tests estén implementados
docker-compose exec php-apache php vendor/bin/phpunit

# Verificar linting PHP
docker-compose exec php-apache php -l app/tu-archivo.php
```

## ❓ Preguntas Frecuentes

### ¿Cuánto tiempo toma revisar un PR?

Intentamos revisar PRs dentro de 2-3 días hábiles. Los PRs más pequeños se revisan más rápido.

### ¿Puedo trabajar en múltiples issues simultáneamente?

Sí, pero crea una rama separada para cada issue. Esto facilita la revisión y el merge.

### ¿Qué hago si mi PR tiene conflictos?

```bash
# Actualiza tu rama con los últimos cambios
git checkout dev
git pull upstream dev
git checkout tu-rama
git rebase dev

# Resuelve conflictos manualmente
# Después de resolver
git add .
git rebase --continue
git push origin tu-rama --force
```

### ¿Dónde puedo pedir ayuda?

- Comenta en el issue o PR relacionado
- Abre un nuevo issue con la etiqueta "question"
- Contacta al equipo de desarrollo

## 📚 Recursos Adicionales

- [PSR-2: Coding Style Guide](https://www.php-fig.org/psr/psr-2/)
- [PSR-12: Extended Coding Style](https://www.php-fig.org/psr/psr-12/)
- [Conventional Commits](https://www.conventionalcommits.org/)
- [Git Flow](https://nvie.com/posts/a-successful-git-branching-model/)
- [OWASP PHP Security Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/PHP_Configuration_Cheat_Sheet.html)

## 🙏 Agradecimientos

¡Gracias por contribuir a MiConsul V1! Cada contribución, sin importar su tamaño, es valiosa y apreciada.

---

¿Tienes sugerencias para mejorar esta guía? ¡Abre un PR con tus cambios!
