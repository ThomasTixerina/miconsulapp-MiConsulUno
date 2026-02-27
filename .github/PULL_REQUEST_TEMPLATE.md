# Descripción

## 📝 Resumen de Cambios

Proporciona un resumen claro y conciso de los cambios realizados en este PR.

## 🎯 Tipo de Cambio

¿Qué tipo de cambio introduce este PR? Marca todas las opciones que apliquen:

- [ ] 🐛 Bug fix (corrección de un problema)
- [ ] ✨ Nueva funcionalidad (feature)
- [ ] 💥 Breaking change (cambio que rompe compatibilidad)
- [ ] 📚 Documentación
- [ ] 🎨 Mejora de estilo/formato (sin cambio de funcionalidad)
- [ ] ♻️ Refactorización (sin cambio de funcionalidad)
- [ ] ⚡ Mejora de rendimiento
- [ ] ✅ Añadir/actualizar tests
- [ ] 🔧 Configuración (cambios en archivos de configuración)
- [ ] 🚀 Deployment/CI/CD

## 🔗 Issues Relacionados

Enlaza los issues relacionados con este PR:

- Resuelve #[número de issue]
- Relacionado con #[número de issue]
- Parte de #[número de issue]

## 🔄 Contexto y Motivación

¿Por qué es necesario este cambio? ¿Qué problema resuelve?

## 📋 Detalles de Implementación

Describe los cambios técnicos principales:

1. **Cambio 1:**
   - Descripción del cambio
   - Archivos afectados: `ruta/archivo.php`
   - Razón del cambio

2. **Cambio 2:**
   - Descripción del cambio
   - Archivos afectados: `ruta/archivo.php`
   - Razón del cambio

## 🧪 Testing Realizado

Describe las pruebas que realizaste para verificar tus cambios:

### Pruebas Funcionales
- [ ] Probado en navegador Chrome
- [ ] Probado en navegador Firefox
- [ ] Probado en dispositivo móvil
- [ ] Probado con diferentes roles de usuario (admin, médico, recepcionista, cajero)

### Escenarios de Prueba
1. **Escenario 1:**
   - Pasos: [describe los pasos]
   - Resultado esperado: [describe el resultado]
   - Resultado obtenido: ✅ Funciona correctamente

2. **Escenario 2:**
   - Pasos: [describe los pasos]
   - Resultado esperado: [describe el resultado]
   - Resultado obtenido: ✅ Funciona correctamente

### Tests Automatizados
- [ ] Los tests existentes pasan
- [ ] Añadí nuevos tests para cubrir mis cambios
- [ ] N/A - No hay tests implementados aún

## 📸 Capturas de Pantalla / Videos

Si hay cambios visuales, añade capturas de pantalla o videos para demostrar:

**Antes:**
[Captura de pantalla del estado anterior]

**Después:**
[Captura de pantalla con los cambios]

## 🔒 Consideraciones de Seguridad

- [ ] Este cambio no introduce vulnerabilidades de seguridad
- [ ] He revisado el código por posibles problemas de:
  - [ ] SQL Injection
  - [ ] XSS (Cross-Site Scripting)
  - [ ] CSRF (Cross-Site Request Forgery)
  - [ ] Exposición de datos sensibles
  - [ ] Problemas de autenticación/autorización

**Detalles de seguridad (si aplica):**
[Describe cualquier consideración de seguridad relevante]

## 📊 Impacto en Rendimiento

- [ ] Este cambio no afecta el rendimiento
- [ ] Este cambio mejora el rendimiento
- [ ] Este cambio puede afectar el rendimiento (explicar abajo)

**Detalles de rendimiento (si aplica):**
[Describe el impacto en rendimiento y mediciones si las tienes]

## 🗄️ Cambios en Base de Datos

- [ ] No hay cambios en base de datos
- [ ] Hay cambios en el esquema de base de datos (describir abajo)
- [ ] Hay scripts de migración incluidos

**Descripción de cambios en BD:**
```sql
-- Incluye los scripts SQL aquí si aplica
```

**Migración requerida:**
- [ ] No requiere migración
- [ ] Requiere migración manual (instrucciones en descripción)
- [ ] Migración automática incluida

## 🔧 Variables de Entorno / Configuración

- [ ] No se requieren cambios de configuración
- [ ] Se requieren nuevas variables de entorno (listar abajo)
- [ ] Se modificaron variables existentes (listar abajo)

**Variables nuevas/modificadas:**
```
NUEVA_VARIABLE=valor
OTRA_VARIABLE=valor
```

## 📚 Documentación

- [ ] He actualizado la documentación relevante
- [ ] He actualizado los comentarios en el código
- [ ] He actualizado README.md si es necesario
- [ ] He actualizado docs/ si es necesario
- [ ] No se requiere actualización de documentación

## ✅ Checklist Pre-Merge

Antes de solicitar revisión, verifica que has completado:

### Código
- [ ] El código sigue los estándares de estilo del proyecto (PSR-2/PSR-12)
- [ ] He realizado auto-revisión de mi código
- [ ] He comentado el código en áreas difíciles de entender
- [ ] No hay código comentado o debug statements
- [ ] No hay `console.log()` o `var_dump()` de depuración

### Git
- [ ] Los commits siguen el formato Conventional Commits
- [ ] Los mensajes de commit son descriptivos
- [ ] No hay conflictos con la rama base
- [ ] La historia de commits es limpia (considera squash si es necesario)

### Testing
- [ ] He probado los cambios localmente
- [ ] Los cambios funcionan con Docker
- [ ] He probado casos edge y escenarios de error
- [ ] He verificado que no rompo funcionalidad existente

### Seguridad
- [ ] No hay credenciales o secretos en el código
- [ ] Las entradas de usuario están validadas
- [ ] Las salidas están sanitizadas
- [ ] He seguido las mejores prácticas de seguridad

### Base de Datos
- [ ] Las queries usan prepared statements
- [ ] Los índices necesarios están presentes
- [ ] Las migraciones están documentadas

### Deployment
- [ ] He actualizado config.toml con la nueva versión (si aplica)
- [ ] He verificado que los cambios son compatibles con el proceso de deployment
- [ ] He considerado el impacto en entornos dev/uat/prod

## 👀 Notas para Revisores

Información adicional que los revisores deben saber:

- Áreas que requieren atención especial
- Decisiones de diseño que tomaste y por qué
- Aspectos que te gustaría que revisen cuidadosamente
- Preguntas o dudas que tengas

## 🔮 Trabajo Futuro

Si este PR es parte de un trabajo más grande o deja trabajo pendiente:

- [ ] Issue #[número] para [descripción]
- [ ] Issue #[número] para [descripción]

## 📞 Contacto

Si hay preguntas sobre este PR, puedes contactarme:
- GitHub: @[tu-usuario]
- Email: [tu-email]

---

## 🙏 Agradecimientos

Menciona a cualquier persona que ayudó con este PR:
- @usuario por [contribución]

---

**Nota para el autor:** Por favor completa todas las secciones relevantes antes de solicitar revisión. Elimina las secciones que no apliquen a tu PR.
