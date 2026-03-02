# GUIA: Fidelización Email + WhatsApp

## ¿Qué hace este flujo?
Envía comunicaciones de fidelización a pacientes nuevos y existentes mediante email y WhatsApp (YCloud). Automatiza el seguimiento con los pacientes para aumentar la retención.

## Requisitos Previos
- [ ] n8n instalado y corriendo
- [ ] Credenciales MySQL configuradas
- [ ] Cuenta YCloud activada (opcional)
- [ ] Cuenta de email SMTP configurada

## ¿Qué debes cambiar?

### 1. Credencial MySQL
- Ve a **n8n → Credentials**
- Busca **"MySQL miconsul"** o crea una nueva
- Configura:
  - **Host**: `miconsul-db` (local) o tu IP (producción)
  - **Database**: `miconsul_uno`
  - **User**: `miconsul_uno`
  - **Password**: (el que configuraste en .env)

### 2. Credencial YCloud (WhatsApp)
- Ve a **n8n → Credentials**
- Busca **"YCloud WhatsApp"**
- Configura:
  - **API Key**: Tu API key de YCloud
  - **Sender**: Tu número de WhatsApp (ej: +528113090909)

### 3. Credencial Email (SMTP)
- Ve a **n8n → Credentials**
- Busca **"SMTP"** o crea una nueva
- Configura tu servidor de email

### 4. Configuración del Trigger
- El workflow se ejecuta cada **1 minuto** (configurable)
- Puedes cambiar el intervalo en el nodo "Cron"

## ¿Problemas?

| Problema | Solución |
|----------|----------|
| No conecta a MySQL | Verificar que el host sea `miconsul-db` |
| Error de credenciales | Revisar usuario y password en .env |
| WhatsApp no envía | Verificar API Key de YCloud |
| Email no llega | Revisar configuración SMTP |

## Próximos Pasos
1. Activa el workflow en n8n
2. Haz una prueba con un paciente de prueba
3. Verifica que lleguen los mensajes
