# GUIA: Fidelización Pacientes Nuevos

## ¿Qué hace este flujo?
Detecta cuando un paciente realiza su primera compra y le envía una comunicación personalizada de bienvenida con ofertas exclusivas para fidelizarlo.

## Requisitos Previos
- [ ] n8n instalado y corriendo
- [ ] Credenciales MySQL configuradas
- [ ] Tabla `ospos_sales` con datos de ventas
- [ ] Tabla `ospos_customers` con datos de pacientes

## ¿Qué debes cambiar?

### 1. Credencial MySQL
- Ve a **n8n → Credentials**
- Busca **"MySQL miconsul"** o crea una nueva
- Configura:
  - **Host**: `miconsul-db` (local) o tu IP (producción)
  - **Database**: `miconsul_uno`
  - **User**: `miconsul_uno`
  - **Password**: (el que configuraste en .env)

### 2. Verificar Estructura de Base de Datos
Asegúrate de tener estas tablas:
- `ospos_sales` - ventas
- `ospos_customers` - clientes/pacientes

### 3. Configurar Filtros
- El workflow filtra por `venta_count = 1` (primera compra)
- Puedes modificar este filtro según tus necesidades

### 4. Personalizar Mensajes
Busca los nodos de Email/WhatsApp y personaliza:
- Título del email
- Ofertas incluidas
- Datos de tu clínica

## ¿Problemas?

| Problema | Solución |
|----------|----------|
| No detecta nuevas ventas | Verificar que la tabla tenga datos |
| Error de conexión | Verificar host y credenciales |
| No envía mensajes | Revisar configuración de YCloud/Email |

## Notas
- El workflow se ejecuta cada **1 minuto**
- Solo envía mensaje a pacientes con primera compra
