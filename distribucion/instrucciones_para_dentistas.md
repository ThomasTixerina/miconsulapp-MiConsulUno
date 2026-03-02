# 📋 Instrucciones para Dentistas: Cómo Instalar MiConsulUno

## ¡Hola Dentista! 👋

MiConsulUno es tu consultorio digital. Te ayuda a gestionar pacientes, citas, tratamientos y más. Con n8n, automatiza recordatorios y reportes. Sigue estos pasos simples y tendrás todo funcionando en 30 minutos.

---

## 🚀 Paso 1: Lo que Necesitas

- **Computadora**: Windows, Mac o Linux
- **Internet**: Conexión estable
- **Espacio**: 5GB libres en disco
- **Tiempo**: 30 minutos

**No necesitas ser experto en tecnología.** Si algo no sale, lee las soluciones al final.

---

## 📥 Paso 2: Descargar MiConsulUno

1. Abre tu navegador (Chrome, Edge, Safari, etc.)
2. Ve a esta página: **<https://github.com/MiConsulApp/MiConsulUno>**
3. Haz clic en el botón verde **"Code"**
4. Selecciona **"Download ZIP"**
5. Espera a que se descargue (es un archivo pequeño, ~50MB)

### ¿Dónde se guardó?

- **Windows**: Carpeta "Descargas"
- **Mac**: Carpeta "Descargas"
- **Linux**: Carpeta "Descargas" o "Downloads"

---

## 📂 Paso 3: Extraer el Archivo

1. Busca el archivo descargado: `MiConsulUno-main.zip`
2. Haz clic derecho sobre él
3. Selecciona **"Extraer aquí"** o **"Extraer todo"**
4. Se creará una carpeta llamada `MiConsulUno-main`

### ¿Qué contiene la carpeta?

- `install.sh` o `install.bat`: Script de instalación
- `docker-compose.yml`: Configuración
- `docs/`: Guías detalladas
- `distribucion/`: Todo lo necesario

---

## ⚙️ Paso 4: Instalar Docker Desktop

Docker es como una "caja mágica" que hace funcionar MiConsul.

### Para Windows

1. Ve a: **<https://www.docker.com/products/docker-desktop>**
2. Descarga **"Docker Desktop for Windows"**
3. Instala como cualquier programa (siguiente, siguiente...)
4. Reinicia tu computadora si te lo pide

### Para Mac

1. Ve a: **<https://www.docker.com/products/docker-desktop>**
2. Descarga **"Docker Desktop for Mac"**
3. Arrastra Docker a la carpeta "Aplicaciones"
4. Abre Docker desde Aplicaciones

### Para Linux

1. En terminal: `sudo apt update && sudo apt install docker.io`
2. Instala Docker Compose: `sudo apt install docker-compose`

**Verifica:** Abre Docker Desktop. Debería decir "Docker is running".

---

## ▶️ Paso 5: Instalar MiConsulUno

### Abre la Terminal o CMD

- **Windows**: Presiona Win + R, escribe `cmd`, Enter
- **Mac**: Presiona Cmd + Espacio, escribe "Terminal", Enter
- **Linux**: Busca "Terminal" en el menú

### Ve a la carpeta

```bash
cd Descargas/MiConsulUno-main/distribucion
```

### Ejecuta la instalación

**Windows:**

```bash
install.bat
```

**Linux/Mac:**

```bash
chmod +x install.sh
./install.sh
```

El script te preguntará:

- Nombre de tu clínica (ej: "Consultorio Dental Smile")
- Tu email (para acceder a n8n)
- Puertos (deja los que propone: 8000 y 5678)

**Espera:** La primera vez tarda 5-10 minutos descargando imágenes.

---

## ✅ Paso 6: Verificar que Funciona

1. Abre tu navegador
2. Ve a: **<http://localhost:8000>**
3. Deberías ver la pantalla de login de MiConsul
4. Usuario: `admin`
5. Contraseña: `admin` (cámbiala inmediatamente!)

**Si no carga:** Espera 2 minutos más y recarga la página.

### También n8n

1. Ve a: **<http://localhost:5678>**
2. Login con tu email y la contraseña que pusiste

---

## 🦷 Paso 7: Primer Uso de MiConsul

### Agregar tu primer paciente

1. En MiConsul (localhost:8000), haz clic en **"Pacientes"**
2. Clic en **"+"** (agregar)
3. Llena: Nombre, Apellido, Teléfono, Email
4. **"Guardar"**

### Configurar n8n (automatizaciones)

1. En n8n (localhost:5678), ve a **"Templates"**
2. Busca "Fidelización de Pacientes"
3. Clic en **"Use workflow"**
4. Configura tus credenciales (email, WhatsApp si tienes)
5. Activa el workflow

---

## 🔧 Comandos Útiles Diarios

### Ver si todo está corriendo

```bash
docker ps
```

### Reiniciar MiConsul

```bash
docker restart miconsul-app
```

### Detener todo

```bash
docker compose down
```

### Iniciar todo

```bash
docker compose up -d
```

### Ver logs si hay problemas

```bash
docker logs miconsul-app
```

---

## 🚨 Problemas Comunes y Soluciones

### "Docker no está corriendo"

- Abre Docker Desktop
- Espera a que diga "Docker is running"
- Reinicia si es necesario

### "Puerto 8000 ocupado"

- Cambia el puerto en `.env`: APP_PORT=8001
- Reinicia: `docker compose restart`

### "No puedo acceder a localhost:8000"

- Verifica que Docker esté corriendo
- Espera 5 minutos después de instalar
- Prueba con otra pestaña del navegador

### "Error de memoria"

- En Docker Desktop: Settings → Resources → Memory → Sube a 4GB

### "Contraseña olvidada"

- Ve a la carpeta distribucion
- Edita `.env` y cambia las contraseñas
- Reinicia: `docker compose restart`

### Si nada funciona

1. Cierra Docker Desktop
2. Espera 10 segundos
3. Ábrelo de nuevo
4. Ejecuta: `docker compose down && docker compose up -d`

---

## 📞 Soporte

Si tienes problemas:

1. Revisa esta guía otra vez
2. Lee `docs/FAQ.md` en la carpeta descargada
3. Contacta soporte: [tu-email@clinica.com]

**¡Felicitaciones!** Ahora tienes un consultorio digital moderno con automatizaciones. Tus pacientes te amarán por los recordatorios automáticos. 😊

---

*Versión 1.0 - Para Dentistas*
*Creado específicamente para que cualquier dentista pueda instalar MiConsulUno sin ayuda técnica.*