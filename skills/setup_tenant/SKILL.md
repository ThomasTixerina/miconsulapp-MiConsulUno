---
name: Setup New Tenant
description: Guide to adding a new tenant to MiConsulUno with a custom HTTPS domain using Cloudflare Tunnels.
---

# Setup New Tenant (Skill)

Este documento detalla el procedimiento estándar para dar de alta un nuevo inquilino (tenant) en **MiConsulUno** asegurando acceso HTTPS automático y sin reinicios del servidor.

## Requisitos Previos

- Acceso al panel de administración de **Cloudflare** del dominio principal (`miconsul.com`).
- Acceso a **MiConsulUno** con permisos de *Administrador* para crear la práctica.
- (Opcional) El `practica_id` generado para el nuevo cliente.

## Pasos de Implementación

### 1. Configuración DNS (Cloudflare)

No es necesario tocar el servidor. Todo se maneja desde el DNS gracias al "Wildcard Tunnel".

1. Inicia sesión en [Zero Trust / Cloudflare Dashboard](https://dash.cloudflare.com/).
2. Ve a la sección **DNS** de tu dominio.
3. Agrega un nuevo registro:
    - **Type**: `CNAME`
    - **Name**: `[nombre-del-cliente]` (ej. `corpodental`)
    - **Target**: `[tu-uuid-del-tunel].cfargotunnel.com` (o el CNAME global que hayas definido para el túnel).
    - **Proxy status**: `Proxied` (Nube naranja activada).
4. Guardar.
    - *Resultado*: `https://[nombre-del-cliente].miconsul.com` ahora apunta a tu servidor Docker automáticamente.

### 2. Alta en MiConsulUno (Base de Datos)

El sistema debe reconocer este nuevo dominio y vincularlo a sus datos.

1. Ingresa a MiConsulUno como Administrador.
2. Crea la nueva **Práctica/Consultorio**.
3. Asegúrate de registrar el **Dominio** (o nombre del tenant) en el campo correspondiente (si existe) o anota el `ID` de la nueva práctica.
    *(Nota: El sistema detectará automáticamente el subdominio y buscará la práctica asociada).*

### 3. (Opcional) Automatizaciones con n8n

Si el cliente requiere webhooks personalizados:

1. En Cloudflare, repite el paso 1 pero con el subdominio del webhook:
    - `webhook-[nombre-cliente].miconsul.com`
2. En n8n, configura el disparador para escuchar en este subdominio si tu licencia de n8n o configuración lo permite, o utiliza el dominio principal de n8n filtrando por la ruta.

## Solución de Problemas

- **Error 502 Bad Gateway**: El contenedor Docker está apagado o el túnel no puede conectar con el servicio `php-apache` en el puerto 80.
- **Página de Login General**: Si al entrar ves el login genérico en lugar del personalizado, el sistema no reconoció el subdominio. Revisa que el dominio en el navegador coincida con la configuración en la Base de Datos.
