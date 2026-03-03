# opencode-agents-skills

Este directorio contiene agentes y skills globales que opencode puede utilizar durante las sesiones de desarrollo.

## Cómo usar los agentes

### Invocar un agente específico

Puedes pedirle a opencode que use un agente de dos formas:

1. **Por nombre de skill**: `Usa el agente de [nombre] para [tarea]`
2. **Directamente con el Task tool**: Usar el skill correspondiente definido más abajo

### Skills disponibles

| Skill | Descripción | Uso |
|-------|-------------|-----|
| `firecrawl` | Web scraping, búsqueda y automatización de navegador | Ver `.agents/skills/firecrawl/SKILL.md` |

### Agregar nuevos agentes

Para agregar un nuevo agente:

1. Crear una carpeta dentro de `opencode-agents-skills/` con el nombre del agente
2. Crear un archivo `SKILL.md` con la estructura de metadata(yaml) + documentación
3. Registrar el skill en la sección de abajo

## Estructura de un Skill

```yaml
---
name: nombre-del-skill
description: |
  Descripción breve de qué hace el skill.
  Puede tener múltiples líneas.
allowed-tools:
  - Bash(comando *)
  - Read
  - Write
---

# Documentación del skill
```

## Comandos disponibles del proyecto

- **Instalar dependencias**: `pnpm install`
- **Iniciar dev server**: `pnpm dev`
- **Ejecutar tests**: `pnpm test`

## Estilo de código

- TypeScript strict mode
- Comillas simples, sin punto y coma
- Usar patrones funcionales donde sea posible
