# Historial de Pruebas y Correcciones - MiConsulUno

Este documento sirve como bitácora de los errores encontrados durante la migración a PHP 8 y las pruebas de usuario, así como de las respectivas correcciones aplicadas.

## Registro de Cambios

### 26 de Febrero de 2026

*   **Problema:** Usuario `admin` no tenía acceso a la pestaña de "Administración".
    *   **Diagnóstico:** El campo `cargo` en la base de datos tenía el valor de texto `"Administrador"` en lugar del valor numérico `"1"` esperado por el código (`app/miconsulnav.php`, `app/header.php`).
    *   **Corrección:** Se actualizó la base de datos para que el usuario `admin` tenga `cargo = '1'`.

*   **Problema:** Pantalla oscura / bloqueada tras iniciar sesión (overlay permanente).
    *   **Diagnóstico:** Posible conflicto con un script de precarga de imágenes (`jquery.queryloader2.js`) o notificaciones (`noty`) que creaba un *overlay* y no se ocultaba tras cargar la página debido a errores de compatibilidad en PHP 8 / jQuery.
    *   **Corrección:** Se implementó un script de rescate temporal ("kill-switch") al final de `index.php` para limpiar overlays que ocupan el 100% de la pantalla después de 1 segundo de cargar (`#TB_overlay`, `.ui-widget-overlay`, `#qLoverlay`, `.noty_modal`).

*   **Problema:** Múltiples alertas de tipo Warning de PHP 8 ("Undefined array key 'a'").
    *   **Diagnóstico:** La funcionalidad antigua de mysql_polyfill que ocultaba errores no se cargaba lo suficientemente pronto.
    *   **Corrección:** Se integró `error_reporting(E_ERROR | E_PARSE);` en la línea 2 de `app/index.php` para atajar los mensajes mostrados en pantalla en toda la aplicación.

*   **Problema:** Error fatal al actualizar datos con acentos/caracteres especiales (ej. en "Dirección"). `Fatal error: Uncaught mysqli_sql_exception: Incorrect string value...`
    *   **Diagnóstico:** Al estar utilizando PHP 8 y las funciones `mysqli` por debajo, el *charset* de la conexión a la base de datos es por defecto `utf8mb4`. Sin embargo, la aplicación antigua usa activamente `utf8_decode()` antes de guardar, lo que produce una cadena en formato `ISO-8859-1` (latin1). Esto generaba un choque de codificaciones que `mysqli` rechazaba.
    *   **Corrección:** Se modificó la conexión centralizada en la función `mysql_connect()` dentro del archivo `app/mysql_polyfill.php` para inyectar `mysqli_set_charset($__mysql_polyfill_link, "latin1");`. De este modo, MySQL entiende correctamente el formato proveniente del código antiguo y lo maneja de manera nativa sin fallar.

*   **Problema:** Especialidades duplicadas repetidas múltiples veces en los listados.
    *   **Diagnóstico:** Durante procesos automáticos de importación de listas (probablemente usando n8n o similares), se crearon varias veces los mismos nombres de especialidad, generando registros extra en la tabla `especialidades` que ensuciaban la vista y las asignaciones de servicios.
    *   **Corrección:** Se ejecutó un script en la base de datos (SQL) para agrupar todas las especialidades por nombre. De cada grupo, se mantuvo el primer registro (`MIN(id)`), se actualizaron en cascada todos los servicios (`ospos_items`) que apuntaban a las copias duplicadas para redirigirlos al registro principal, y finalmente se eliminaron las copias extra de `especialidades`.

*   **Problema:** No se pueden seleccionar los niveles de acceso (Cargo: administrador, doctor, recepcionista) al agregar personal y el listado general de doctor/personal aparece vacío.
    *   **Diagnóstico:** Al inspeccionar la base de datos, la tabla `cat_tipo_usuarios` que proporciona estos cargos de forma dinámica estaba completamente vacía. Esto provocaba que tanto el listado estuviera roto como el menú desplegable (dropdown) apareciera en blanco.
    *   **Corrección:** Se creó y ejecutó un script SQL para reconstruir e insertar los cuatro niveles de acceso por defecto (Administrador de sistema, Encargado, Recepcionista, Doctor) relacionados con el ID de la clínica (`practica_id = 1`) en la tabla `cat_tipo_usuarios`.

---

*(Nuevos reportes de falla se irán agregando a continuación)*
