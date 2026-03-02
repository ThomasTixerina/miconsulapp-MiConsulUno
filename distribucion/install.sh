#!/bin/bash
# =============================================================================
# MiConsulUno - Script de Instalación Automática
# =============================================================================
# Uso: ./install.sh
# =============================================================================

set -e

# Colores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Función para imprimir con color
print_status() { echo -e "${BLUE}[INFO]${NC} $1"; }
print_success() { echo -e "${GREEN}[OK]${NC} $1"; }
print_warning() { echo -e "${YELLOW}[WARN]${NC} $1"; }
print_error() { echo -e "${RED}[ERROR]${NC} $1"; }

# Banner
echo ""
echo "╔════════════════════════════════════════════════════════════════╗"
echo "║           🎉 INSTALACIÓN MiConsulUno 🎉                      ║"
echo "║           Sistema de Gestión Dental                            ║"
echo "╚════════════════════════════════════════════════════════════════╝"
echo ""

# =============================================================================
# 1. Verificar Docker
# =============================================================================
print_status "Verificando Docker..."

if ! command -v docker &> /dev/null; then
    print_error "Docker no está instalado."
    echo "Por favor instala Docker Desktop desde: https://docker.com"
    exit 1
fi

if ! command -v docker-compose &> /dev/null && ! docker compose version &> /dev/null; then
    print_error "Docker Compose no está instalado."
    exit 1
fi

print_success "Docker encontrado"
docker --version
echo ""

# =============================================================================
# 2. Configuración Interactiva
# =============================================================================
echo "═══════════════════════════════════════════════════════════════════"
echo "                    CONFIGURACIÓN                                 "
echo "═══════════════════════════════════════════════════════════════════"
echo ""

# Nombre de la clínica
read -p "📋 Nombre de tu clínica: " CLINIC_NAME
CLINIC_NAME=${CLINIC_NAME:-"MiConsul Dental"}

# Email
read -p "📧 Tu email (para alertas): " EMAIL
EMAIL=${EMAIL:-"dentista@email.com"}

# Dominio (opcional)
read -p "🌐 Dominio (deja vacío para localhost): " DOMAIN
DOMAIN=${DOMAIN:-""}

# Puerto para MiConsul
read -p "🔢 Puerto para MiConsul [8000]: " APP_PORT
APP_PORT=${APP_PORT:-8000}

# Puerto para n8n
read -p "🔢 Puerto para n8n [5678]: " N8N_PORT
N8N_PORT=${N8N_PORT:-5678}

# Puertos de base de datos / cache (para evitar conflictos)
read -p "🗄️  Puerto para MySQL [3306]: " MYSQL_PORT
MYSQL_PORT=${MYSQL_PORT:-3306}

read -p "🗄️  Puerto para PostgreSQL [5432]: " POSTGRES_PORT
POSTGRES_PORT=${POSTGRES_PORT:-5432}

read -p "🗄️  Puerto para Redis [6379]: " REDIS_PORT
REDIS_PORT=${REDIS_PORT:-6379}

# ¿Activar WhatsApp YCloud?
read -p "📱 ¿Activar WhatsApp YCloud? (s/n): " ENABLE_YCLOUD
ENABLE_YCLOUD=${ENABLE_YCLOUD:-n}

YCLOUD_API_KEY=""
YCLOUD_SENDER=""

if [[ "$ENABLE_YCLOUD" == "s" || "$ENABLE_YCLOUD" == "S" ]]; then
    read -p "   API Key de YCloud: " YCLOUD_API_KEY
    read -p "   Número sender (ej: +528113090909): " YCLOUD_SENDER
fi

# ¿Activar Cloudflare Tunnel?
read -p "☁️ ¿Activar Cloudflare Tunnel? (s/n): " ENABLE_CLOUDFLARE
ENABLE_CLOUDFLARE=${ENABLE_CLOUDFLARE:-n}

CLOUDFLARE_TOKEN=""
if [[ "$ENABLE_CLOUDFLARE" == "s" || "$ENABLE_CLOUDFLARE" == "S" ]]; then
    read -p "   Cloudflare Tunnel Token: " CLOUDFLARE_TOKEN
fi

echo ""
echo "═══════════════════════════════════════════════════════════════════"

# =============================================================================
# 3. Generar Contraseñas Seguras
# =============================================================================
print_status "Generando contraseñas seguras..."

# Generar passwords aleatorios
MYSQL_ROOT_PASSWORD=$(openssl rand -base64 12 2>/dev/null || head -c 18 /dev/urandom | base64)
MYSQL_PASSWORD=$(openssl rand -base64 12 2>/dev/null || head -c 18 /dev/urandom | base64)
N8N_PASSWORD=$(openssl rand -base64 12 2>/dev/null || head -c 18 /dev/urandom | base64)
POSTGRES_PASSWORD=$(openssl rand -base64 12 2>/dev/null || head -c 18 /dev/urandom | base64)
REDIS_PASSWORD=$(openssl rand -base64 12 2>/dev/null || head -c 18 /dev/urandom | base64)

# Generar secret key para la app
APP_SECRET_KEY=$(openssl rand -hex 32 2>/dev/null || head -c 32 /dev/urandom | xxd -p)

print_success "Contraseñas generadas"

# =============================================================================
# 4. Crear archivo .env
# =============================================================================
print_status "Creando archivo de configuración (.env)..."

cat > .env << EOF
# =============================================
# MiConsulUno - Configuración Automática
# =============================================
# Generado el: $(date)

# ----- Clínica -----
CLINIC_NAME=$CLINIC_NAME
EMAIL=$EMAIL

# ----- Puerto -----
APP_PORT=$APP_PORT
N8N_PORT=$N8N_PORT

# Si tienes otros contenedores usando estos puertos, puedes cambiarlos.
MYSQL_PORT=$MYSQL_PORT
POSTGRES_PORT=$POSTGRES_PORT
REDIS_PORT=$REDIS_PORT

# ----- Dominio -----
DOMAIN=$DOMAIN

# ----- MySQL -----
MYSQL_ROOT_PASSWORD=$MYSQL_ROOT_PASSWORD
MYSQL_DATABASE=miconsul_uno
MYSQL_USER=miconsul_uno
MYSQL_PASSWORD=$MYSQL_PASSWORD

# ----- n8n -----
N8N_BASIC_AUTH_ACTIVE=true
N8N_BASIC_AUTH_USER=$EMAIL
N8N_BASIC_AUTH_PASSWORD=$N8N_PASSWORD

# Local por defecto (cambia a https en producción)
N8N_PROTOCOL=http
WEBHOOK_URL=http://localhost:$N8N_PORT
N8N_EDITOR_BASE_URL=http://localhost:$N8N_PORT
N8N_LOG_LEVEL=info

# ----- PostgreSQL (n8n) -----
POSTGRES_DB=n8n
POSTGRES_USER=n8n
POSTGRES_PASSWORD=$POSTGRES_PASSWORD
POSTGRES_NON_ROOT_USER=n8n
POSTGRES_NON_ROOT_PASSWORD=$POSTGRES_PASSWORD

# ----- Redis -----
REDIS_PASSWORD=$REDIS_PASSWORD

# ----- App Secret -----
APP_SECRET_KEY=$APP_SECRET_KEY

# ----- YCloud WhatsApp -----
YCLOUD_API_KEY=$YCLOUD_API_KEY
YCLOUD_WHATSAPP_SENDER=$YCLOUD_SENDER
EOF

if [[ "$ENABLE_CLOUDFLARE" == "s" || "$ENABLE_CLOUDFLARE" == "S" ]]; then
    cat >> .env << EOF

# ----- Cloudflare Tunnel -----
CLOUDFLARE_TUNNEL_TOKEN=$CLOUDFLARE_TOKEN
EOF
fi

print_success "Archivo .env creado"

# =============================================================================
# 5. Verificar docker-compose.yml
# =============================================================================
if [ ! -f "docker-compose.yml" ]; then
    print_error "No se encontró docker-compose.yml"
    print_status "Descargando archivo base..."
    # El usuario debe tener el archivo
fi

# =============================================================================
# 6. Iniciar contenedores
# =============================================================================
echo ""
print_status "Iniciando contenedores..."
echo ""

if docker compose version &> /dev/null; then
    docker compose up -d --remove-orphans
else
    docker-compose up -d --remove-orphans
fi

# =============================================================================
# 7. Esperar a que estén listos
# =============================================================================
echo ""
print_status "Esperando a que los servicios estén listos..."
sleep 10

# =============================================================================
# 8. Mostrar resultados
# =============================================================================
echo ""
echo "╔════════════════════════════════════════════════════════════════╗"
echo "║                   ✅ INSTALACIÓN COMPLETA                      ║"
echo "╚════════════════════════════════════════════════════════════════╝"
echo ""
echo "🌐 ACCESOS:"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
if [ -z "$DOMAIN" ]; then
    echo "   MiConsul:     http://localhost:$APP_PORT"
    echo "   n8n:          http://localhost:$N8N_PORT"
else
    echo "   MiConsul:     https://$DOMAIN"
    echo "   n8n:          https://n8n.$DOMAIN"
fi
echo ""
echo "📧 CREDENCIALES:"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "   Email:        $EMAIL"
echo "   n8n Password: $N8N_PASSWORD"
echo ""
echo "🔑 CONTRASEÑAS (guarda estas claves):"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "   MySQL Root:   $MYSQL_ROOT_PASSWORD"
echo "   MySQL User:   $MYSQL_PASSWORD"
echo "   PostgreSQL:   $POSTGRES_PASSWORD"
echo "   Redis:        $REDIS_PASSWORD"
echo ""
echo "⚠️  IMPORTANTE:"
echo "   Guarda este archivo .env en un lugar seguro"
echo "   NO compartas las contraseñas"
echo ""
echo "📖 Próximos pasos:"
echo "   1. Accede a n8n y configura las credenciales"
echo "   2. Importa los workflows desde la carpeta docs/workflows/"
echo "   3. Lee las guías en docs/workflows/*/GUIA.md"
echo ""
print_success "¡Instalación completada!"
