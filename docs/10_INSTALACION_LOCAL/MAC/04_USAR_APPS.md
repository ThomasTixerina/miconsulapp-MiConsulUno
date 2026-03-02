# 📱 Usar MiConsul y n8n en Mac

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te enseñará a usar MiConsul, n8n y los comandos básicos.
> 
> ⏱️ **Tiempo estimado:** 20-30 minutos

---

## 🌐 Acceder a las Aplicaciones

Después de la instalación, tienes estos servicios:

| Servicio | URL | Descripción |
|----------|-----|-------------|
| **MiConsul** | http://localhost:8000 | Gestión del consultorio |
| **n8n** | http://localhost:5678 | Automatizaciones |

---

## 📋 Paso 1: Usar MiConsul

### Acceder

1. Abre **Safari**
2. Ve a: `http://localhost:8000`
3. Login con:
   - Usuario: `admin`
   - Contraseña: `admin` (cambia inmediatamente)

### Primera vez: Cambiar contraseña

1. Clic en tu perfil (arriba derecha)
2. **"Cambiar contraseña"**
3. Ingresa contraseña actual: `admin`
4. Ingresa nueva contraseña (mínimo 8 caracteres)
5. **"Guardar"**

### Explorando MiConsul

```
┌─────────────────────────────────────────────────────────────┐
│  🦷 MiConsul - Mi Consultorio                              │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐                │
│  │  Pacientes│  │ Citas    │  │ Doctores │                │
│  └──────────┘  └──────────┘  └──────────┘                │
│                                                             │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐                │
│  │ Servicios │  │  Caja    │  │ Reportes │                │
│  └──────────┘  └──────────┘  └──────────┘                │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### Agregar primer paciente

1. Clic en **Pacientes**
2. Clic en **"+"** (agregar)
3. Completa los datos:
   - Nombre
   - Apellido
   - Teléfono
   - Email
4. **"Guardar"**

---

## ⚙️ Paso 2: Usar n8n

### Acceder

1. Ve a: `http://localhost:5678`
2. Login con tu email y contraseña

### Navegar en n8n

```
┌─────────────────────────────────────────────────────────────┐
│  ⚡ n8n - Workflow Automation                               │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌─────────────────────────────────────────────────────┐  │
│  │                                                      │  │
│  │     🆕 New        ✂️ Copy        📋 Templates     │  │
│  │                                                      │  │
│  │     ┌─────────────────────────────────────────┐    │  │
│  │     │                                          │    │  │
│  │     │         Panel de Workflows              │    │  │
│  │     │                                          │    │  │
│  │     └─────────────────────────────────────────┘    │  │
│  │                                                      │  │
│  └─────────────────────────────────────────────────────┘  │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### Configurar primera credencial

1. Clic en **"Credentials"** (izquierda)
2. Clic en **"+ Add Credential"**

```
┌─────────────────────────────────────────────────────────────┐
│  Credentials                                               │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  + Add Credential                                          │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐  │
│  │ 🔌 MySQL                                     [...]  │  │
│  ├─────────────────────────────────────────────────────┤  │
│  │ 📦 PostgreSQL                               [...]  │  │
│  ├─────────────────────────────────────────────────────┤  │
│  │ 💬 Slack                                        [...]  │
│  └─────────────────────────────────────────────────────┘  │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

3. Selecciona **MySQL**
4. Configura:

| Campo | Valor |
|-------|-------|
| **Name** | MiConsul DB |
| **Host** | `miconsul-db` |
| **Database** | `miconsul_uno` |
| **User** | `miconsul_uno` |
| **Password** | La que pusiste en .env |

5. **"Save"**

---

## 🔧 Comandos Básicos en Terminal

### Ver estado

```bash
# Ver contenedores activos
docker ps

# Ver estado detallado
docker compose ps
```

### Ver logs

```bash
# Logs de MiConsul
docker logs miconsul-app

# Logs de n8n
docker logs n8n

# Logs en tiempo real
docker logs -f n8n
```

### Reiniciar servicios

```bash
# Reiniciar un servicio
docker restart miconsul-app
docker restart n8n

# Reiniciar todos
docker compose restart
```

### Detener e iniciar

```bash
# Detener todo
docker compose down

# Iniciar todo
docker compose up -d
```

### Acceso directo

Puedes crear un **alias** para facilitar comandos:

```bash
# Añadir al archivo ~/.zshrc
echo 'alias miconsul-status="docker ps"' >> ~/.zshrc
echo 'alias miconsul-logs="docker logs -f n8n"' >> ~/.zshrc
source ~/.zshrc

# Ahora usa:
miconsul-status
miconsul-logs
```

---

## 📦 Instalar Primer Workflow

### Importar workflow de ejemplo

1. Ve a **n8n** → **Templates** (o busca en docs/workflows/)
2. Busca un workflow (ej: "Fidelización de Pacientes")
3. Clic en **"Use workflow"**

### Estructura básica de un workflow

```
┌─────────┐     ┌─────────┐     ┌─────────┐
│ Trigger │ ──▶ │  Node   │ ──▶ │ Action  │
└─────────┘     └─────────┘     └─────────┘

Ejemplo:
┌─────────────┐   ┌─────────────┐   ┌─────────────┐
│ Cron (cada) │ ─▶│ MySQL (buscar)│ ─▶│ Email (enviar)│
└─────────────┘   └─────────────┘   └─────────────┘
```

### Activar workflow

1. Clic en **"Active"** (switch azul)
2. Debe mostrar **"Active"** en verde
3. ¡Listo! Se ejecutará automáticamente

---

## 💾 Respaldos (Backups)

### Respaldar base de datos

```bash
# Crear carpeta
mkdir -p ~/Documents/MiConsulApp/backups

# Respaldar MySQL
docker exec miconsul-db mysqldump -u root -pTuPassword miconsul_uno > ~/Documents/MiConsulApp/backups/backup_$(date +%Y%m%d).sql
```

### Respaldar n8n workflows

```bash
# Copiar volumen de n8n
docker run --rm -v n8n_data:/data -v ~/Documents/MiConsulApp/backups:/backup alpine tar czf /backup/n8n_$(date +%Y%m%d).tar.gz /data
```

---

## 🧹 Mantenimiento

### Limpiar recursos

```bash
# Ver uso de recursos
docker stats

# Limpiar contenedores detenidos
docker container prune -f

# Limpiar imágenes sin usar
docker image prune -a -f
```

### Actualizar

```bash
# Ir a carpeta
cd ~/Documents/MiConsulApp

# Detener
docker compose down

# Actualizar código
git pull

# Recrear
docker compose up -d
```

---

## 📊 Panel de Comandos Útiles

Guarda este script para acceso rápido:

```bash
# Crea archivo
nano ~/miconsul.sh
```

Contenido:

```bash
#!/bin/bash

echo "🐳 MiConsul - Panel de Control"
echo "=============================="
echo ""
echo "1. Ver estado"
echo "2. Ver logs de n8n"
echo "3. Reiniciar n8n"
echo "4. Detener todo"
echo "5. Iniciar todo"
echo "6. Salir"
echo ""
read -p "Elige una opción: " opcion

case $opcion in
  1) docker ps ;;
  2) docker logs -f n8n ;;
  3) docker restart n8n ;;
  4) docker compose down ;;
  5) docker compose up -d ;;
  6) exit ;;
esac
```

```bash
# Dar permisos
chmod +x ~/miconsul.sh

# Ejecutar
~/miconsul.sh
```

---

## ✅ Checklist

- [ ] Puedo acceder a MiConsul en localhost:8000
- [ ] Puedo acceder a n8n en localhost:5678
- [ ] Sé cómo ver los logs
- [ ] Sé cómo reiniciar servicios
- [ ] Sé cómo hacer un backup

---

## ❓ Problemas Comunes

### No puedo entrar a MiConsul

```bash
# Verificar logs
docker logs miconsul-app

# Reiniciar
docker restart miconsul-app
```

### n8n muy lento

```bash
# Ver recursos
docker stats

# Aumentar memoria en Docker Desktop → Settings → Resources
```

### Pierdo los datos al reiniciar

**Esto es normal.** Los datos están en volúmenes de Docker.
Para persistir, los volúmenes deben estar configurados (ya lo están).

---

## ⏭️ Próximos Pasos

1. **Explora los 6 workflows esenciales**
2. **Configura Google Calendar**
3. **Integra WhatsApp**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
