# 🦷 Guía de Uso: MiConsulApp

> **MiConsulApp - Tu Consultorio Digital**
> 
> Aprende a usar el sistema de gestión para tu consultorio dental.
> 
> ⏱️ **Tiempo estimado de lectura:** 10 minutos

---

## 📋 Índice de Contenidos

| # | Tema | Enlace |
|---|------|--------|
| 1 | Cómo acceder al sistema | [Ir ↓](#1-cómo-acceder-al-sistema) |
| 2 | El Panel Principal | [Ir ↓](#2-el-panel-principal) |
| 3 | Gestión de Pacientes | [Ir ↓](#3-gestión-de-pacientes) |
| 4 | Citas y Agenda | [Ir ↓](#4-citas-y-agenda) |
| 5 | Caja y Pagos | [Ir ↓](#5-caja-y-pagos) |
| 6 | Inventario | [Ir ↓](#6-inventario) |
| 7 | Administración | [Ir ↓](#7-administración) |
| 8 | Configuración | [Ir ↓](#8-configuración) |

---

## 1. Cómo Acceder al Sistema

### Desde tu computadora (Local)

1. Abre tu navegador (Chrome, Edge, Firefox)
2. Escribe: `http://localhost:8000`
3. Presiona **Enter**

```
🌐 http://localhost:8000
```

### Pantalla de Login

```
┌─────────────────────────────────────────────────────────────┐
│                                                             │
│                    🦷 MiConsulApp                          │
│                  Tu Consultorio Digital                     │
│                                                             │
│   ┌─────────────────────────────────────────────────────┐ │
│   │                                                     │ │
│   │   👤 Usuario:  [____________]                       │ │
│   │                                                     │ │
│   │   🔑 Contraseña: [____________]                     │ │
│   │                                                     │ │
│   │              [  ENTRAR  ]                          │ │
│   │                                                     │ │
│   └─────────────────────────────────────────────────────┘ │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### Credenciales por Defecto

| Campo | Valor inicial |
|-------|---------------|
| **Usuario** | `admin` |
| **Contraseña** | `admin` |

⚠️ **Cambia tu contraseña inmediatamente después de entrar!**

---

## 2. El Panel Principal

### Cómo se ve la pantalla principal

```
┌─────────────────────────────────────────────────────────────┐
│ 🦷 MiConsulApp                              👤 admin [Salir]│
├─────────────────────────────────────────────────────────────┤
│ ┌─────────┐ ┌─────────┐ ┌─────────┐ ┌─────────┐           │
│ │ PACIENTES│ │  CITAS  │ │  CAJA   │ │ REPORTES│           │
│ │    156  │ │   12    │ │ $45,000 │ │  📊    │           │
│ └─────────┘ └─────────┘ └─────────┘ └─────────┘           │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │                 RESUMEN DEL DÍA                     │   │
│  │                                                     │   │
│  │   Citas programadas: 12                            │   │
│  │   Pacientes atendidos: 8                           │   │
│  │   Ingresos del día: $8,500                         │   │
│  │   Próxima cita: 10:30 AM - María García            │   │
│  │                                                     │   │
│  └─────────────────────────────────────────────────────┘   │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │              PRÓXIMAS CITAS                         │   │
│  │  ┌─────────────────────────────────────────────┐    │   │
│  │  │ 10:30 - María García - Limpieza             │    │   │
│  │  │ 11:00 - Juan Pérez - Ortodoncia             │    │   │
│  │  │ 11:30 - Ana López - Consulta                │    │   │
│  │  └─────────────────────────────────────────────┘    │   │
│  └─────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
```

### Explicación de las secciones

| Sección | Qué muestra |
|---------|-------------|
| **Pacientes** | Total de pacientes registrados |
| **Citas** | Citas programadas para hoy |
| **Caja** | Ingresos del día |
| **Reportes** | Estadísticas y gráficos |

---

## 3. Gestión de Pacientes

### Agregar un nuevo paciente

1. En el menú lateral, haz clic en **"Pacientes"**
2. Busca el botón **"+ Nuevo Paciente"** (arriba a la derecha)
3. Llena el formulario:

```
┌─────────────────────────────────────────────────────────────┐
│                 NUEVO PACIENTE                              │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Nombre(s):        [María]                                 │
│  Apellido:         [García]                                │
│  Fecha de nacimiento: [15/03/1985]                        │
│  Género:           [Femenino ▼]                            │
│  Teléfono:        [55 1234 5678]                          │
│  Email:           [maria@email.com]                        │
│  Dirección:       [Calle 123, Col. Centro]                │
│  ¿Cómo nos conoció?: [Recomendación ▼]                    │
│  Notas:           [________________]                       │
│                                                             │
│              [GUARDAR]    [CANCELAR]                        │
└─────────────────────────────────────────────────────────────┘
```

### Buscar un paciente

1. En la pantalla de pacientes, usa la barra de búsqueda
2. Escribe el nombre, teléfono o email
3. Los resultados aparecen automáticamente

```
🔍 Buscar paciente: [María    ] ← Escribe aquí
┌─────────────────────────────────────────────────────────────┐
│  Resultados:                                                │
│  ┌─────────────────────────────────────────────────────┐  │
│  │ 👤 María García        55 1234 5678    [Editar]    │  │
│  │ 👤 María López         55 8765 4321    [Editar]    │  │
│  └─────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
```

### Ver historial de un paciente

1. Haz clic en el nombre del paciente
2. Verás toda su información:

```
┌─────────────────────────────────────────────────────────────┐
│  👤 MARÍA GARCÍA                             [Editar]       │
├─────────────────────────────────────────────────────────────┤
│  ┌──────────────────┐  ┌────────────────────────────┐  │
│  │ INFORMACIÓN      │  │ HISTORIAL MÉDICO             │  │
│  │ ────────────────  │  │ ─────────────────────────── │  │
│  │ Tel: 55 1234 5678 │  │ 📅 20/02/2026 - Limpieza    │  │
│  │ Email: ...        │  │ 📅 15/01/2026 - Resina      │  │
│  │ Dirección: ...   │  │ 📅 10/12/2025 - Consulta    │  │
│  └──────────────────┘  └────────────────────────────┘  │
│  ┌──────────────────┐  ┌────────────────────────────┐  │
│  │ PAGOS            │  │ PRÓXIMA CITA               │  │
│  │ ────────────────  │  │ ─────────────────────────── │  │
│  │ Total: $15,000   │  │ 15/03/2026 - 10:30 AM      │  │
│  │ Pendiente: $0    │  │ Dr. Juan - Ortodoncia     │  │
│  └──────────────────┘  └────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
```

---

## 4. Citas y Agenda

### Agendar una nueva cita

1. Ve al menú **"Citas"**
2. Haz clic en **"+ Nueva Cita"**
3. Selecciona:

```
┌─────────────────────────────────────────────────────────────┐
│                  NUEVA CITA                                 │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Paciente:      [María García       ▼] (buscar)           │
│  Doctor:        [Dr. Juan Pérez     ▼]                    │
│  Fecha:         [📅 25/02/2026     ]                      │
│  Hora:          [10:30 ▼]                                  │
│  Tipo:          [Limpieza         ▼]                       │
│  Duración:      [30 minutos       ▼]                      │
│  Notas:         [__________________________]              │
│                                                             │
│              [GUARDAR CITA]  [CANCELAR]                    │
└─────────────────────────────────────────────────────────────┘
```

### Tipos de cita disponibles

| Tipo | Duración típica |
|------|-----------------|
| Consulta | 30 min |
| Limpieza | 45 min |
| Resina | 60 min |
| Extracción | 45 min |
| Implante | 90 min |
| Ortodoncia | 30 min |
| Urgencia | 30 min |

### Estados de una cita

| Estado | Color | Significado |
|--------|-------|-------------|
| **Pendiente** | 🟡 Amarillo | Esperando |
| **Confirmada** | 🟢 Verde | El paciente confirmó |
| **En atención** | 🔵 Azul | El doctor está atendiendo |
| **Completada** | ⚪ Gris | Ya se atendió |
| **Cancelada** | 🔴 Rojo | Se canceló |

---

## 5. Caja y Pagos

### Registrar un pago

1. Ve a **"Caja"**
2. Selecciona el paciente
3. Ingresa el monto y método de pago

```
┌─────────────────────────────────────────────────────────────┐
│                 REGISTRAR PAGO                              │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Paciente:      María García                               │
│  Tratamiento:   Limpieza dental                            │
│  Monto:         [$ 1,500.00          ]                    │
│  Método:        [Efectivo         ▼]                       │
│                 □ Generar recibo                            │
│                                                             │
│              [REGISTRAR PAGO]  [CANCELAR]                  │
└─────────────────────────────────────────────────────────────┘
```

### Métodos de pago disponibles

- 💵 Efectivo
- 💳 Tarjeta de crédito
- 💳 Tarjeta de débito
- 📱 Transferencia
- 📅 Plan de pagos

### Ver reportes de caja

En la sección de reportes puedes ver:

```
┌─────────────────────────────────────────────────────────────┐
│              REPORTE DE CAJA - HOY                          │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  INGRESOS                          EGRESOS                 │
│  ──────────                        ─────────               │
│  Efectivo:     $5,000              Gastos:   $500          │
│  Tarjeta:      $3,500              ─────────               │
│  Transferencia: $1,000                                  │
│  ──────────                        TOTAL:    $500          │
│  TOTAL:        $9,500                                    │
│                                                             │
│  RESUMEN:                                                 │
│  Ganancias del día: $9,000                               │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

---

## 6. Inventario

### Agregar productos al inventario

1. Ve a **"Inventario"**
2. Haz clic en **"+ Agregar Producto"**

```
┌─────────────────────────────────────────────────────────────┐
│              AGREGAR PRODUCTO                               │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Nombre:         [Guantes de latex                      ] │
│  Categoría:      [Materiales           ▼]                 │
│  Cantidad:       [100                                      ] │
│  Unidad:         [piezas              ▼]                   │
│  Costo unitario: [$ 50.00            ]                    │
│  Precio venta:   [$ 80.00            ]                    │
│  Proveedor:      [Dental Plus          ▼]                 │
│                                                             │
│              [GUARDAR]         [CANCELAR]                  │
└─────────────────────────────────────────────────────────────┘
```

### Alerts de inventario bajo

El sistema te avisa cuando un producto está por terminarse:

```
⚠️ ALERTA: Inventario bajo
─────────────────────────────────
• Guantes de latex: 5 unidades
• Anestesia: 3 unidades
• Algodón: 10 unidades
```

---

## 7. Administración

### Configuración del consultorio

1. Ve a **"Administración"** → **"Configuración"**

```
┌─────────────────────────────────────────────────────────────┐
│              CONFIGURACIÓN GENERAL                          │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Datos del Consultorio:                                    │
│  ─────────────────────                                     │
│  Nombre: [Clínica Dental Sonrisa]                         │
│  Dirección: [Calle 123, Col. Centro, CDMX]               │
│  Teléfono: [55 1234 5678]                                 │
│  Email: [contacto@clinicasonrisa.com]                     │
│                                                             │
│  Horario de atención:                                       │
│  ─────────────────────                                     │
│  Lunes a viernes: 9:00 AM - 7:00 PM                       │
│  Sábado: 9:00 AM - 2:00 PM                                │
│  Domingo: Cerrado                                          │
│                                                             │
│  Moneda: [Peso Mexicano (MXN) ▼]                          │
│  IVA: [16% ▼]                                             │              [GU │
│                                                             │
ARDAR CAMBIOS]                             │
└─────────────────────────────────────────────────────────────┘
```

### Gestión de doctores

1. Ve a **"Administración"** → **"Doctores"**
2. Agrega, edita o desactiva doctores

---

## 8. Configuración

### Cambiar tu contraseña

1. Haz clic en tu nombre de usuario (arriba a la derecha)
2. Selecciona **"Perfil"**
3. Cambia tu contraseña

### Respaldar la base de datos

**IMPORTANTE:** Haz respaldos regulares

1. Ve a **"Administración"** → **"Respaldo"**
2. Haz clic en **"Crear Respaldo"**
3. Guarda el archivo en un lugar seguro

---

## 🔧 Mantenimiento Básico

### Apagar el sistema (al terminar el día)

1. Cierra sesión en MiConsulApp
2. Si quieres detener los contenedores:

```powershell
# En PowerShell, desde la carpeta MiConsulApp
docker-compose down
```

### Iniciar el sistema (al día siguiente)

```powershell
# En PowerShell
docker-compose up -d
```

### Actualizar MiConsulApp

```powershell
# Detener
docker-compose down

# Descargar nueva versión
# (reemplazar archivos)

# Iniciar
docker-compose up -d
```

---

## ✅ Checklist de Primeros Pasos

- [ ] Iniciar sesión por primera vez
- [ ] Cambiar contraseña de admin
- [ ] Configurar datos del consultorio
- [ ] Agregar doctores
- [ ] Agregar servicios/tratamientos
- [ ] Agregar primeros pacientes de prueba

---

## ❓ Necesitas Ayuda?

| Problema | Dónde buscar |
|----------|--------------|
| Error técnico | Revisa los logs en Docker |
| Olvidé mi contraseña | Contacta al administrador |
| El sistema está lento | Aumenta la RAM de Docker |

---

## ➡️ Siguiente Paso

Ahora configura n8n para automatizar tu consultorio:

**[Ir a: 05_CONFIGURAR_N8N.md →](05_CONFIGURAR_N8N.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
