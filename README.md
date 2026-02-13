# 🛠️ NahuySan Toolkit & Automation

Este repositorio centraliza una serie de herramientas modulares desarrolladas para optimizar flujos de trabajo en **E-commerce (WooCommerce)** y **Automatización de procesos con Python e IA**. 

---

## 🔌 1. WordPress Tweaks (PHP & JavaScript)
Un plugin modular (`wordpress-tweaks`) para WordPress que añade funcionalidades sin sobrecargar el sistema.

### 🛡️ Módulo de Security Hardening
* **Ocultamiento de versión:** Elimina huellas digitales para evitar escaneos de vulnerabilidades.
* **Desactivación de XML-RPC:** Mitiga ataques de fuerza bruta.
* **Bloqueo de enumeración de usuarios:** Protege las credenciales de administración.
* **Restricción de edición de archivos:** Previene la inyección de código desde el dashboard.

### 🚀 Optimización y UX
* **AJAX Product Filter:** Filtrado de categorías en tiempo real sin recarga de página para WooCommerce.
* **Transfer Discount:** Lógica dinámica para incentivar pagos por transferencia bancaria.
* **Custom Preloader:** Mejora el "Perceived Performance" con una transición de carga profesional.
* **WhatsApp Floating Button:** Punto de contacto directo parametrizable.
* **Random Player:** Reproductor aleatorio de audio vía streaming, ideal para sitios de bandas o portafolios multimedia.

---

## 🐍 2. Automation Scripts (Python)
Scripts de automatización diseñados para la gestión masiva de datos e imágenes.

### 🖼️ IA Image Standardizer (`standardizer.py`)
* **Remoción de fondo:** Utiliza la librería `rembg` (IA) para aislar productos automáticamente.
* **Centrado Matemático:** Algoritmo de recorte inteligente basado en `getbbox` de Pillow.
* **Limpieza de Ruido:** Filtro de umbral de opacidad (Alpha Threshold) para eliminar ruido de fondo.
* **Formatos:** Salida estandarizada a 300 DPI (100mm) en lienzo blanco sólido.

### 📊 Catalog Sorter & Sync (`update-catalog.py`)
* **Data Cleaning:** Procesa listas de precios complejas, normalizando tipos de datos para su uso en aplicaciones web.
* **Generación de JSON:** Convierte hojas de cálculo en estructuras de datos optimizadas para frontend.

### 📸 Photo Organizer (`photo-organizer.py`)
* **Metadata Extractor:** Organiza archivos basados en la fecha de captura real (EXIF - DateTimeOriginal).
* **Backup Estructurado:** Crea jerarquías de carpetas por Año/Mes y renombra archivos de forma única para evitar colisiones.

---

## 🛠️ Tecnologías Utilizadas

* **Backend:** PHP 8.x, Python 3.12.
* **Frontend:** JavaScript (Vanilla & AJAX), CSS3 (Animaciones).
* **IA & Procesamiento:** Rembg (ONNX Runtime), Pillow (Vision).
* **E-commerce:** WooCommerce Hooks & API.

---

## ⚙️ Instalación y Uso

### WordPress
1. Clonar la carpeta `wordpress-tweaks` en `/wp-content/plugins/`.
2. Activar desde el panel de administración.
3. Configurar constantes en el archivo principal (Teléfono, Descuentos, etc.).

### Python Tools
1. Crear entorno virtual: `python -m venv .venv`
2. Instalar dependencias: `pip install -r requirements.txt`
3. Ejecutar scripts: `python name_of_script.py`

---

## 🎓 Sobre el Autor
**Nahuel Sanchez (NahuySan)** Freelance Web Developer | Fotógrafo | Estudiante de Tecnicatura Superior en Automatización y Robótica y Ciberdefensa.  
*Jardín América, Misiones, Argentina.*