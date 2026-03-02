# GUIA: Test Manual Fidelización

## ¿Qué hace este flujo?
Es un workflow de **prueba manual** para verificar que el sistema de fidelización funciona correctamente. Permite ejecutar el flujo de fidelización a demanda sin esperar triggers automáticos.

## Requisitos Previos
- [ ] n8n instalado y corriendo
- [ ] Credenciales MySQL configuradas
- [ ] Credenciales YCloud (opcional)
- [ ] Credenciales Email (opcional)

## ¿Qué debes cambiar?

### 1. Credencial MySQL
- Ve a **n8n → Credentials**
- Busca **"MySQL miconsul"** o crea una nueva
- Configura:
  - **Host**: `miconsul-db` (local) o tu IP (producción)
  - **Database**: `miconsul_uno`
  - **User**: `miconsul_uno`
  - **Password**: (el que configuraste en .env)

### 2. ID de Paciente de Prueba
- En el nodo "Manual Trigger" o similar
- Busca donde se pide el `customer_id`
- Pon el ID de un paciente existente en tu base de datos

### 3. Credenciales de Comunicación
Si quieres probar el envío:
- **YCloud**: Configura tu API key
- **Email**: Configura SMTP

## Cómo Ejecutar
1. Ve a n8n
2. Abre el workflow
3. Haz clic en **"Execute Workflow"**
4. El workflow ejecutará la secuencia de fidelización

## ¿Problemas?

| Problema | Solución |
|----------|----------|
| No encuentra paciente | Verificar que el ID existe |
| Error de conexión | Verificar credenciales MySQL |
| No envía mensaje | Verificar YCloud/Email |

## Notas
- Es un workflow de PRUEBA
- Úsalo para validar que todo funciona
- Puedes ejecutarlo múltiples veces
