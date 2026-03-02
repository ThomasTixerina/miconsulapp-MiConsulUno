@echo off
REM =============================================================================
REM MiConsulUno - Script de Instalación Automática (Windows)
REM =============================================================================
REM Uso: install.bat
REM =============================================================================

setlocal enabledelayedexpansion

title 🎉 Instalacion MiConsulUno

color 0A

echo.
echo ╔════════════════════════════════════════════════════════════════╗
echo ║           🎉 INSTALACIÓN MiConsulUno 🎉                      ║
echo ║           Sistema de Gestion Dental                            ║
echo ╚════════════════════════════════════════════════════════════════╝
echo.

REM =============================================================================
REM 1. Verificar Docker
REM =============================================================================
echo [INFO] Verificando Docker...

where docker >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Docker no esta instalado.
    echo Por favor instala Docker Desktop desde: https://docker.com
    pause
    exit /b 1
)

docker --version >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo [ERROR] Docker no esta ejecutandose.
    echo Por favor inicia Docker Desktop
    pause
    exit /b 1
)

echo [OK] Docker encontrado
docker --version
echo.

REM =============================================================================
REM 2. Configuracion Interactiva
REM =============================================================================
echo ════════════════════════════════════════════════════════════════════
echo                     CONFIGURACION
echo ════════════════════════════════════════════════════════════════════
echo.

set /p CLINIC_NAME="📋 Nombre de tu clinica: "
if "!CLINIC_NAME!"=="" set CLINIC_NAME=MiConsul Dental

set /p EMAIL="📧 Tu email (para alertas): "
if "!EMAIL!"=="" set EMAIL=dentista@email.com

set /p DOMAIN="🌐 Dominio (deja vacio para localhost): "

set /p APP_PORT="🔢 Puerto para MiConsul [8000]: "
if "!APP_PORT!"=="" set APP_PORT=8000

set /p N8N_PORT="🔢 Puerto para n8n [5678]: "
if "!N8N_PORT!"=="" set N8N_PORT=5678

set /p MYSQL_PORT="🗄️  Puerto para MySQL [3306]: "
if "!MYSQL_PORT!"=="" set MYSQL_PORT=3306

set /p POSTGRES_PORT="🗄️  Puerto para PostgreSQL [5432]: "
if "!POSTGRES_PORT!"=="" set POSTGRES_PORT=5432

set /p REDIS_PORT="🗄️  Puerto para Redis [6379]: "
if "!REDIS_PORT!"=="" set REDIS_PORT=6379

set /p ENABLE_YCLOUD="📱 ¿Activar WhatsApp YCloud? (s/n): "
if "!ENABLE_YCLOUD!"=="" set ENABLE_YCLOUD=n

set YCLOUD_API_KEY=
set YCLOUD_SENDER=

if /i "!ENABLE_YCLOUD!"=="s" (
    set /p YCLOUD_API_KEY="   API Key de YCloud: "
    set /p YCLOUD_SENDER="   Numero sender (ej: +528113090909): "
)

set /p ENABLE_CLOUDFLARE="☁️ ¿Activar Cloudflare Tunnel? (s/n): "
if "!ENABLE_CLOUDFLARE!"=="" set ENABLE_CLOUDFLARE=n

set CLOUDFLARE_TOKEN=

if /i "!ENABLE_CLOUDFLARE!"=="s" (
    set /p CLOUDFLARE_TOKEN="   Cloudflare Tunnel Token: "
)

echo.
echo ════════════════════════════════════════════════════════════════════

REM =============================================================================
REM 3. Generar Contrasenas Seguras
REM =============================================================================
echo [INFO] Generando contrasenas seguras...

REM Generar passwords aleatorios usando PowerShell
for /f "delims=" %%a in ('powershell -Command "[System.Security.Cryptography.RandomNumberGenerator]::GetBytes(16) | ForEach-Object { [Convert]::ToBase64String($_) }"') do set MYSQL_ROOT_PASSWORD=%%a
for /f "delims=" %%a in ('powershell -Command "[System.Security.Cryptography.RandomNumberGenerator]::GetBytes(16) | ForEach-Object { [Convert]::ToBase64String($_) }"') do set MYSQL_PASSWORD=%%a
for /f "delims=" %%a in ('powershell -Command "[System.Security.Cryptography.RandomNumberGenerator]::GetBytes(16) | ForEach-Object { [Convert]::ToBase64String($_) }"') do set N8N_PASSWORD=%%a
for /f "delims=" %%a in ('powershell -Command "[System.Security.Cryptography.RandomNumberGenerator]::GetBytes(16) | ForEach-Object { [Convert]::ToBase64String($_) }"') do set POSTGRES_PASSWORD=%%a
for /f "delims=" %%a in ('powershell -Command "[System.Security.Cryptography.RandomNumberGenerator]::GetBytes(16) | ForEach-Object { [Convert]::ToBase64String($_) }"') do set REDIS_PASSWORD=%%a
for /f "delims=" %%a in ('powershell -Command "[System.Security.Cryptography.RandomNumberGenerator]::GetBytes(32) | ForEach-Object { [Convert]::ToHexString($_) }"') do set APP_SECRET_KEY=%%a

echo [OK] Contrasenas generadas

REM =============================================================================
REM 4. Crear archivo .env
REM =============================================================================
echo [INFO] Creando archivo de configuracion (.env)...

(
echo # =============================================
echo # MiConsulUno - Configuracion Automatica
echo # =============================================
echo # Generado el: %date% %time%
echo.
echo # ----- Clinica -----
echo CLINIC_NAME=%CLINIC_NAME%
echo EMAIL=%EMAIL%
echo.
echo # ----- Puerto -----
echo APP_PORT=%APP_PORT%
echo N8N_PORT=%N8N_PORT%
echo.
echo # Si tienes otros contenedores usando estos puertos, puedes cambiarlos.
echo MYSQL_PORT=%MYSQL_PORT%
echo POSTGRES_PORT=%POSTGRES_PORT%
echo REDIS_PORT=%REDIS_PORT%
echo.
echo # ----- Dominio -----
echo DOMAIN=%DOMAIN%
echo.
echo # ----- MySQL -----
echo MYSQL_ROOT_PASSWORD=%MYSQL_ROOT_PASSWORD%
echo MYSQL_DATABASE=miconsul_uno
echo MYSQL_USER=miconsul_uno
echo MYSQL_PASSWORD=%MYSQL_PASSWORD%
echo.
echo # ----- n8n -----
echo N8N_BASIC_AUTH_ACTIVE=true
echo N8N_BASIC_AUTH_USER=%EMAIL%
echo N8N_BASIC_AUTH_PASSWORD=%N8N_PASSWORD%
echo.
echo # Local por defecto (cambia a https en produccion)
echo N8N_PROTOCOL=http
echo WEBHOOK_URL=http://localhost:%N8N_PORT%
echo N8N_EDITOR_BASE_URL=http://localhost:%N8N_PORT%
echo N8N_LOG_LEVEL=info
echo.
echo # ----- PostgreSQL (n8n) -----
echo POSTGRES_DB=n8n
echo POSTGRES_USER=n8n
echo POSTGRES_PASSWORD=%POSTGRES_PASSWORD%
echo POSTGRES_NON_ROOT_USER=n8n
echo POSTGRES_NON_ROOT_PASSWORD=%POSTGRES_PASSWORD%
echo.
echo # ----- Redis -----
echo REDIS_PASSWORD=%REDIS_PASSWORD%
echo.
echo # ----- App Secret -----
echo APP_SECRET_KEY=%APP_SECRET_KEY%
) > .env

if /i "!ENABLE_YCLOUD!"=="s" (
    (
    echo.
    echo # ----- YCloud WhatsApp -----
    echo YCLOUD_API_KEY=%YCLOUD_API_KEY%
    echo YCLOUD_WHATSAPP_SENDER=%YCLOUD_SENDER%
    ) >> .env
)

if /i "!ENABLE_CLOUDFLARE!"=="s" (
    (
    echo.
    echo # ----- Cloudflare Tunnel -----
    echo CLOUDFLARE_TUNNEL_TOKEN=%CLOUDFLARE_TOKEN%
    ) >> .env
)

echo [OK] Archivo .env creado

REM =============================================================================
REM 5. Verificar docker-compose.yml
REM =============================================================================
if not exist "docker-compose.yml" (
    echo [ERROR] No se encontro docker-compose.yml
    echo Descarga el repositorio desde GitHub
    pause
    exit /b 1
)

REM =============================================================================
REM 6. Iniciar contenedores
REM =============================================================================
echo.
echo [INFO] Iniciando contenedores...
echo.

docker compose up -d 2>nul
if %ERRORLEVEL% NEQ 0 (
    docker-compose up -d
)

REM =============================================================================
REM 7. Esperar a que esten listos
REM =============================================================================
echo.
echo [INFO] Esperando a que los servicios esten listos...
timeout /t 10 /nobreak >nul

REM =============================================================================
REM 8. Mostrar resultados
REM =============================================================================
echo.
echo ╔════════════════════════════════════════════════════════════════╗
echo ║                   ✅ INSTALACION COMPLETA                      ║
echo ╚════════════════════════════════════════════════════════════════╝
echo.
echo 🌐 ACCESOS:
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
if "%DOMAIN%"=="" (
    echo    MiConsul:     http://localhost:%APP_PORT%
    echo    n8n:          http://localhost:%N8N_PORT%
) else (
    echo    MiConsul:     https://%DOMAIN%
    echo    n8n:          https://n8n.%DOMAIN%
)
echo.
echo 📧 CREDENCIALES:
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo    Email:        %EMAIL%
echo    n8n Password: %N8N_PASSWORD%
echo.
echo 🔑 CONTRASENAS (guarda estas claves):
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo    MySQL Root:   %MYSQL_ROOT_PASSWORD%
echo    MySQL User:   %MYSQL_PASSWORD%
echo    PostgreSQL:   %POSTGRES_PASSWORD%
echo    Redis:        %REDIS_PASSWORD%
echo.
echo ⚠️  IMPORTANTE:
echo    Guarda este archivo .env en un lugar seguro
echo    NO compartas las contrasenas
echo.
echo 📖 Proximos pasos:
echo    1. Accede a n8n y configura las credenciales
echo    2. Importa los workflows desde la carpeta docs/workflows/
echo    3. Lee las guias en docs/workflows/*/GUIA.md
echo.
echo [OK] ¡Instalacion completada!
echo.

pause
