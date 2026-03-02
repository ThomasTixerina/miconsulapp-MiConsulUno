# ☁️ Elegir Proveedor VPS para MiConsul

> **MiConsul - Tu Consultorio Digital**
> 
> Esta guía te ayudará a elegir el mejor proveedor de servidor virtual (VPS) para tu consultorio.
> 
> ⏱️ **Tiempo de lectura:** 10 minutos

---

## 📋 ¿Qué es un VPS?

Un VPS (Virtual Private Server) es una computadora remota que funciona 24/7 en internet. Tu consultorio digital estará ahí, accesible desde cualquier lugar.

```
┌─────────────────────────────────────────────────────────────┐
│                     TU CONSUL EN LA NUBE                     │
│                                                             │
│   📱 Teléfono del paciente                                  │
│        │                                                    │
│        ▼                                                    │
│   🌐 Internet                                              │
│        │                                                    │
│        ▼                                                    │
│   ☁️ Servidor VPS (tu consultorio digital)                  │
│        ├── MiConsul (gestión)                              │
│        ├── n8n (automatizaciones)                          │
│        └── Base de datos                                   │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

---

## 🏆 Comparativa de Proveedores

| Proveedor | Costo | SSD | RAM | Ideal para |
|-----------|-------|-----|-----|------------|
| **Oracle Cloud** | $0/mes | 50GB | 4GB | Gratis, proyectos pequeños |
| **Hetzner** | €4-6/mes | 40GB | 4GB | Mejor precio-calidad |
| **DigitalOcean** | $6-12/mes | 25GB | 1GB | Fácil de usar |
| **AWS EC2** | $10-20/mes | 30GB | 2GB | Gran escala |

---

## 🥇 Oracle Cloud (Recomendado - Gratis)

### Ventajas
- ✅ Completamente **gratis** (Always Free)
- ✅ 2 instancias VPS disponibles
- ✅ 50GB SSD por instancia
- ✅ 4GB RAM por instancia
- ✅ Excelente rendimiento

### Desventajas
- ⚠️ Interfaz compleja para principiantes
- ⚠️ Requiere tarjeta de crédito (para verificación)
- ⚠️ Soporte menos accesible

### Cómo registrarse

1. Ve a **oracle.com/cloud/free**
2. Clic en **"Start for free"**
3. Completa tu email y contraseña
4. Añade método de pago (no cobra, solo verificación)
5. Verifica con código SMS

### Crear servidor

1. Entra al **Oracle Cloud Infrastructure**
2. Ve a **Compute** → **Instances**
3. Clic en **"Create instance"**
4. Configura:
   - **Name**: `miconsul`
   - **Image**: Ubuntu 20.04 o 22.04
   - **Shape**: VM.Standard.E2.1.Micro (Always Free)
   - **SSH Keys**: Genera un par de claves

---

## 🥈 Hetzner (Mejor Precio)

### Ventajas
- ✅ Excelente precio/calidad
- ✅ Servidores potentes
- ✅ SSD NVMe (ultra rápido)
- ✅ Panel simple y fácil

### Desventajas
- ⚠️ Sin opción gratuita
- ⚠️ Soporte en inglés/alemán

### Costos

| Plan | CPU | RAM | SSD | Precio |
|------|-----|-----|-----|--------|
| CPX11 | 2核 | 2GB | 40GB | €4/mes |
| CPX21 | 2核 | 4GB | 80GB | €6/mes |
| CPX31 | 4核 | 8GB | 160GB | €12/mes |

### Cómo registrarse

1. Ve a **hetzner.com**
2. Clic en **"Sign Up"**
3. Verifica email y teléfono
4. Añade método de pago

---

## 🥉 DigitalOcean (Más Fácil)

### Ventajas
- ✅ Interfaz muy intuitiva
- ✅ Documentación excelente
- ✅ Marketplace con apps preinstaladas
- ✅ Slack comunitario activo

### Desventajas
- ⚠️ Más caro que alternativas
- ⚠️ SSD solo 25GB en plan básico

### Costos

| Plan | CPU | RAM | SSD | Precio |
|------|-----|-----|-----|--------|
| Basic | 1核 | 1GB | 25GB | $4/mes |
| Basic | 1核 | 2GB | 50GB | $8/mes |
| Pro | 2核 | 4GB | 80GB | $24/mes |

### Cómo registrarse

1. Ve a **digitalocean.com**
2. Clic en **"Sign Up"**
3. Registrate con GitHub o email
4. Añade método de pago

---

## 📊 AWS EC2 (Para Avanzados)

### Ventajas
- ✅ Infinitud de servicios
- ✅ Muy escalable
- ✅ Gratuito por 1 año (tier gratuito)

### Desventajas
- ⚠️ Curva de aprendizaje alta
- ⚠️ Costos pueden variar
- ⚠️ Configuración compleja

### Tier Gratuito

- 750 horas/mes de t2.micro (1 año)
- 30GB de almacenamiento

---

## 🤔 ¿Cuál elegir?

### Recomendación según tu caso:

| Si... | Elige... |
|-------|----------|
| Quieres probar gratis | **Oracle Cloud** |
| Buscas mejor precio | **Hetzner** |
| Es la primera vez | **DigitalOcean** |
| Tienes experiencia técnica | **AWS EC2** |

---

## ✅ Checklist

- [ ] Elegí un proveedor
- [ ] Creé mi cuenta
- [ ] Verifiqué mi método de pago
- [ ] Tengo mis credenciales SSH

---

## ⏭️ Próximo Paso

Ahora que tienes tu servidor, aprende a conectarte:

**[Ir a: 02_CONECTAR_SERVIDOR.md →](02_CONECTAR_SERVIDOR.md)**

---

*Documento creado para MiConsul - Tu Consultorio Digital*
*Versión 1.0 - 2026*
