# GUIA: Hub de Eventos (Central)

## ¿Qué hace este flujo?
Es un **hub central** que recibe eventos de diferentes fuentes y los distribuye a los workflows correspondientes. acts como un orquestador principal del sistema.

## Requisitos Previos
- [ ] n8n instalado y corriendo
- [ ] Credenciales MySQL configuradas
- [ ] Webhook configurado (si usa webhooks)

## ¿Qué debes cambiar?

### 1. Credencial MySQL
- Ve a **n8n → Credentials**
- Busca **"MySQL miconsul"**
- Configura:
  - **Host**: `miconsul-db` (local) o tu IP (producción)
  - **Database**: `miconsul_uno`
  - **User**: `miconsul_uno`
  - **Password**: (el que configuraste en .env)

### 2. Webhook URL
- El workflow tiene un webhook de entrada
- Copia la URL del webhook
- Configura tus servicios externos para enviar eventos a esta URL

### 3. Rutas de Eventos
Revisa las rutas de eventos en el flujo y configúralas según:
- Tipos de eventos que recibes
- Workflows que deben dispararse

## Estructura de Eventos Esperada
```json
{
  "event_type": "venta|nuevo_paciente|cita|...",
  "data": { ... }
}
```

## ¿Problemas?

| Problema | Solución |
|----------|----------|
| No recibe eventos | Verificar URL del webhook |
| Eventos no se procesan | Revisar formato del JSON |
| Error de routing | Verificar tipos de evento |

## Notas
- Es el flujo central de integración
- Puedes agregar nuevas rutas según necesidades
