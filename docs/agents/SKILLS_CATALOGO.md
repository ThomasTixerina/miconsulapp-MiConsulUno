# Catalogo de Skills (Agentes) para MiConsul + n8n

Este proyecto usa el termino "skills" en el sentido de: capacidades reutilizables para que un agente (humano o IA) pueda crear, validar y publicar workflows de n8n sin romper instalaciones de terceros.

Nota sobre "Talavy": en este contexto normalmente se refiere a **Tavily** (busqueda web) y su **Tavily MCP Server** + "Agent Skills". Si en tu nota original querias decir otra herramienta, ajustamos este catalogo.

## Skills recomendadas (orden de prioridad)

1) n8n Workflow Builder
- Objetivo: construir workflows consistentes con MiConsul (nombres, triggers, credenciales, manejo de errores).
- Entregables:
  - `docs/workflows/<flow>/workflow.json`
  - `docs/workflows/<flow>/GUIA.md`

2) n8n Validation Expert
- Objetivo: validar que un export de workflow sea portable.
- Checklist minimo:
  - JSON valido UTF-8
  - sin secretos embebidos (tokens, API keys)
  - sin `active: true`
  - sin IDs fijos (si aparecen)
  - credenciales referenciadas por tipo/nombre generico

3) n8n Credential Mapper
- Objetivo: documentar exactamente que credenciales debe crear el usuario en n8n.
- Entregable: seccion "Credenciales" en cada `GUIA.md`.

4) MiConsul DB Schema Navigator
- Objetivo: ayudar a armar queries MySQL seguras y compatibles con el schema actual.
- Practica: preferir vistas/consultas de solo lectura para reportes; evitar writes desde n8n salvo necesidad.

5) Webhook Contract Designer
- Objetivo: definir contratos estables entre MiConsul (PHP) y n8n (webhooks), con ejemplos de payload.
- Entregable: seccion "Webhook" en `GUIA.md` (payload de ejemplo + como probar con curl/Postman).

## Fuentes / Ecosistema

- MCP Registry (oficial): https://registry.modelcontextprotocol.io/
- Marketplace (LobeHub): https://lobehub.com/mcp
- Tavily MCP Server: https://docs.tavily.com/documentation/mcp

## Siguiente accion

- Adoptar un set minimo de MCPs (web search, git, docker, n8n API) y estandarizar su configuracion via `.env` local (no versionado).
