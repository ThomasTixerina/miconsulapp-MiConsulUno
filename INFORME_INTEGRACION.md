# Informe de Integración: MiConsulUno + n8n

Este documento resume el estado actual de la integración entre la plataforma legacy **MiConsulUno** (PHP/MySQL) y el motor de automatización **n8n** dentro de un entorno Docker unificado.

## 🏗️ Arquitectura del Sistema
Se ha implementado una arquitectura basada en **Docker Compose** que orquesta 6 servicios esenciales en una red interna privada llamada `miconsul_network`.

### Servicios Activos:
1.  **`miconsul-app`**: Aplicación MiConsulUno (PHP 5.6 + Apache).
2.  **`miconsul-db`**: Base de Datos MySQL 5.7 (Puerto interno 3306).
3.  **`n8n-integrated`**: Motor de flujos n8n.
4.  **`n8n-postgres`**: Base de Datos PostgreSQL para n8n.
5.  **`miconsul-redis`**: Bus de eventos y colas para n8n.
6.  **`miconsul-tunnel`**: Túnel de Cloudflare para acceso HTTPS seguro desde el exterior.

---

## ⚙️ Configuración de Automatización
Se han configurado las herramientas necesarias para el control programático y la integración de datos.

### Credenciales de acceso:
- **n8n Editor**: [http://localhost:5678](http://localhost:5678)
- **Email/Pass n8n**: Configurado en tu `.env` (no se versiona)
- **n8n API Key**: Permite el control externo de flujos y credenciales.
- **MySQL Credential ID**: `7KzZxdBmNl9SdLZT` (Host: `miconsul-db`).

### Variables de Entorno:
Toda la configuración **sensible** reside en el archivo `.env.integrated` (no versionado). Usa `.env.example` como plantilla para distribución.

---

## 📂 Flujo de Importación Masiva (Administración)
Se ha diseñado un workflow específico para automatizar la carga de servicios y especialidades desde una URL de Google Sheets.

- **Nombre del Workflow**: `MiConsulUno - Importar Administración: Especialidades + Servicios`
- **ID del Workflow**: `Ll2PFxnZP3tmPw3o`
- **Fuente de Datos**: [Plantilla de Google Sheets](https://docs.google.com/spreadsheets/d/1VAFtGLJ7nAl0uBQwOCzgjjTMvNkaLAY0/export?format=csv)

### Lógica del Flujo:
1.  **Creación de Especialidades**: Crea automáticamente las 15 categorías principales (Operatoria, Cirugía, etc.) si no existen.
2.  **Mapeo de Nombres**: Traduce los nombres del Excel a los IDs correspondientes en la base de datos (ej: "Implantes" → "Implantología").
3.  **Insert Idempotente**: Verifica si el servicio ya existe antes de insertarlo để evitar duplicados.

---

## 🛠️ Problemas Resueltos
### Error `ECONNREFUSED`
Se corrigió la conexión de n8n hacia MySQL. n8n intentaba usar `localhost`, pero al estar en contenedores separados, se configuró el host como **`miconsul-db`**, permitiendo la comunicación interna por DNS de Docker.

---

## 🚀 Próximos Pasos
1.  **Ejecutar**: Entrar a n8n y hacer clic en "Execute Workflow" en el flujo `Ll2PFxnZP3tmPw3o`.
2.  **Validar**: Revisar en MiConsulUno (Administración > Servicios) que los nuevos tratamientos aparezcan listados con sus precios correctos.
3.  **Expandir**: Se puede usar este mismo patrón para importar Doctores, Sucursales y Pacientes.

---
**Fecha de Informe**: 2026-02-19
**Estado**: Operativo y Configurado
