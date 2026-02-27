# 💰 Modelo de Negocio: Freemium

> **MiConsulApp - Tu Consultorio Digital**
> 
> Esta guía explica el modelo Freemium: gratis para usar en local, con servicios opcionales pagos para cloud y soporte.

---

## 📋 Resumen del Modelo

| Aspecto | Detalle |
|---------|---------|
| **Costo base** | $0 (Gratis) |
| **Versión local** | Completamente gratis |
| **Servicios cloud** | Desde $5/mes |
| **Soporte** | Básico (gratis), Premium (pago) |
| **Actualizaciones** | Automáticas en cloud |

---

## 🤔 ¿Qué significa "Freemium"?

### Definición Simple

**Freemium** = "Free" (Gratis) + "Premium" (Pago)

Es un modelo donde usas el software **gratuitamente**, pero ciertos servicios o funcionalidades tienen costo adicional.

### Analogía: Netflix

```
┌─────────────────────────────────────────────────────────────┐
│                    MODELO FREEMIUM                         │
│                                                             │
│  ┌─────────────────┐         ┌─────────────────┐           │
│  │   VERSIÓN      │         │   VERSIÓN       │           │
│  │   FREE         │         │   PREMIUM       │           │
│  │                │         │                 │           │
│  │  🎬 Películas  │         │  🎬 + Nuevas    │           │
│  │     básicas    │         │  🎬 + Sin comerciales│        │
│  │                │         │  📱 + Offline    │           │
│  │   $0/mes       │         │   $150/mes      │           │
│  └─────────────────┘         └─────────────────┘           │
│         ↑                              ↑                  │
│    Versión básica                 Mejores características│
└─────────────────────────────────────────────────────────────┘
```

---

## 🎁 ¿Qué incluye la versión gratuita?

### Local (Tu Computadora)

| Componente | Incluido |
|------------|----------|
| **MiConsulApp completo** | ✅ |
| **Base de datos MySQL** | ✅ |
| **Docker** | ✅ |
| **Soporte comunitario** | ✅ |
| **Documentación** | ✅ |

### Funcionalidades Gratuitas

```
┌─────────────────────────────────────────────────────────────┐
│            VERSION FREE - INCLUIDO                          │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ✅ Gestión completa de pacientes                          │
│  ✅ Citas y agenda                                         │
│  ✅ Caja y pagos                                           │
│  ✅ Inventario                                             │
│  ✅ Doctores y personal                                    │
│  ✅ Reportes básicos                                       │
│  ✅ Instalación en tu computadora                          │
│  ✅ Actualizaciones manuales                               │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

---

## 💳 Servicios Premium (Opcionales)

### Cloud Hosting

| Plan | Precio | Qué incluye |
|------|--------|-------------|
| **Starter** | $5/mes | Hosting básico, 1 usuario |
| **Professional** | $15/mes | Hosting + dominio propio |
| **Enterprise** | $35/mes | Hosting + múltiples doctores |

### Soporte Técnico

| Servicio | Precio | Qué incluye |
|----------|--------|-------------|
| **Básico** | $0 | Foro comunitario |
| **Email** | $20/mes | Soporte por email, 48h respuesta |
| **Priority** | $50/mes | Soporte telefónico, 4h respuesta |
| **Completo** | $100/mes | Instalación, configuración, mantenimiento |

### Servicios Adicionales

| Servicio | Precio | Descripción |
|----------|--------|-------------|
| **Dominio personalizado** | $10/año | Tu dominio (ej: miconsulapp.com) |
| **WhatsApp Business** | $15/mes | Envío de recordatorios |
| **Respaldos automáticos** | $5/mes | Backup diario en la nube |
| **Capacitación** | $50/una vez | 2 horas de entrenamiento |

---

## 💰 Tabla de Costos Freemium

### Escenario 1: Solo Uso Local (Gratis)

| Concepto | Costo |
|----------|-------|
| MiConsulApp | $0 |
| Docker | $0 |
| Tu computadora | $0 |
| **TOTAL** | **$0/mes** |

### Escenario 2: Cloud Básico ($5/mes)

| Concepto | Costo |
|----------|-------|
| MiConsulApp | $0 |
| Railway Starter | $5 |
| **TOTAL** | **$5/mes** |

### Escenario 3: Cloud Completo ($25/mes)

| Concepto | Costo |
|----------|-------|
| MiConsulApp | $0 |
| Railway Professional | $15 |
| Dominio propio | $0.83 |
| Soporte email | $20 |
| **TOTAL** | **$36/mes** |

### Escenario 4: Todo Incluido ($60/mes)

| Concepto | Costo |
|----------|-------|
| MiConsulApp | $0 |
| Railway Enterprise | $35 |
| Dominio propio | $0.83 |
| Soporte priority | $50 |
| WhatsApp | $15 |
| **TOTAL** | **$101/mes** |

---

## ☁️ Servicios Cloud Recomendados

### Railway (Más Fácil)

| Plan | RAM | Disco | Precio |
|------|-----|-------|--------|
| **Starter** | 512MB | 200MB | $5/mes |
| **Pro** | 2GB | 2GB | $15/mes |

**Ventajas:**
- ✅ Despliegue con un clic
- ✅ MySQL incluido
- ✅ SSL automático
- ✅ Muy fácil de usar

### Render

| Plan | RAM | Disco | Precio |
|------|-----|-------|--------|
| **Free** | 512MB | 1GB | $0/mes |
| **Starter** | 512MB | 1GB | $7/mes |
| **Pro** | 2GB | 10GB | $25/mes |

### DigitalOcean

| Plan | RAM | CPU | Disco | Precio |
|------|-----|-----|-------|--------|
| **Basic** | 1GB | 1核 | 25GB | $4/mes |
| **Standard** | 2GB | 2核 | 50GB | $12/mes |

---

## 🔄 Comparación: Free vs Premium

| Característica | Free | Premium |
|----------------|------|---------|
| **Instalación** | Manual | Asistida |
| **Ubicación** | Tu PC | Cloud |
| **Acceso desde celular** | ❌ | ✅ |
| **Dominio propio** | ❌ | ✅ |
| **SSL** | Manual | Automático |
| **Backups** | Manual | Automático |
| **Soporte** | Comunidad | Email/Priority |
| **WhatsApp** | ❌ | ✅ |
| **Actualizaciones** | Manual | Automático |

---

## 🎯 ¿Para quién es ideal Ideal para:

| Per?

###fil | Por qué |
|--------|---------|
| **Consultorios nuevos** | Empiezan gratis, escalan después |
| **Dentistas que aprenden** | Versión free para practicar |
| **Clínicas pequeñas** | $5/mes es muy accesible |
| **Multi-consultorio** | Plan profesional multiples usuarios |

### Quizás no sea ideal para:

| Perfil | Por qué |
|--------|---------|
| **Totalmente sin internet** | Solo versión local |
| **Presupuesto muy limitado** | $5/mes puede ser mucho |
| **No necesita acceder remotamente** | Versión local es suficiente |

---

## ✅ Checklist: ¿Es para ti?

Responde estas preguntas:

- [ ] ¿Quiero empezar gratis y pagar solo si necesito más?
- [ ] ¿Acepto pagar por servicios cloud confiables?
- [ ] ¿Quiero poder acceder desde mi celular?
- [ ] ¿Prefiero que alguien más mantenga el sistema?
- [ ] ¿Me interesa el soporte técnico profesional?

**Si respondiste "sí" a 3+ preguntas → Freemium es para ti!**

---

## 📚 Siguiente Paso

**[Ver SaaS →](03_SAAS.md)** | **[Ver Licencia →](04_LICENCIA_COMERCIAL.md)**

---

*Documento creado para MiConsulApp - Tu Consultorio Digital*
*Versión 1.0 - 2026*
