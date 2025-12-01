# AutoImage Featured Generator Pro

**Versión:** 1.0.0  
**Autor:** Tu Nombre  
**Requiere WordPress:** 5.8 o superior  
**Requiere PHP:** 8.2 o superior  
**Licencia:** GPL v2 or later

## 📝 Descripción

AutoImage Featured Generator Pro es un plugin profesional para WordPress que genera automáticamente imágenes destacadas con inteligencia artificial cuando publicas un post. Las imágenes se modifican automáticamente para evitar que Google las detecte como duplicadas, optimizadas especialmente para Google Discover.

## ✨ Características Principales

### 🤖 Generación con IA
- **Múltiples proveedores soportados:**
  - Stable Diffusion (Stability AI)
  - OpenAI DALL-E 3
  - Replicate
  - HuggingFace
- Generación automática basada en el título del post
- Fallback inteligente con imágenes con degradado

### 🔄 Modificaciones Anti-Duplicación
El plugin aplica automáticamente modificaciones para evitar que Google detecte las imágenes como duplicadas:

- **Efecto espejo horizontal** (50% probabilidad)
- **Rotación leve** (0.5° a 2°)
- **Viñeta/bordes** con sombra suave
- **Textura overlay** (ruido 2-4%)
- **Ajuste de brillo/contraste** mínimo
- **Reescalado** con interpolación

### 🎨 Personalización
- Tamaño configurable (recomendado: 1200x628 para Google Discover)
- Logo personalizado en las imágenes
- Opción para añadir el título del post
- Tres niveles de modificación: Bajo, Medio, Alto

### ⚙️ Configuración Flexible
- Panel de administración intuitivo
- Activar/desactivar IA
- Selección de proveedor de IA
- Configuración de API keys
- Control total sobre las modificaciones

## 📦 Instalación

1. Descarga el archivo `autoimagefeaturedgeneratorpro.zip`
2. Ve a **WordPress Admin → Plugins → Añadir nuevo**
3. Haz clic en **Subir plugin**
4. Selecciona el archivo ZIP descargado
5. Haz clic en **Instalar ahora**
6. Activa el plugin

## 🚀 Configuración

### Paso 1: Obtener API Key

Elige tu proveedor de IA favorito y obtén una API key:

- **Stable Diffusion:** [platform.stability.ai](https://platform.stability.ai/)
- **OpenAI:** [platform.openai.com](https://platform.openai.com/)
- **Replicate:** [replicate.com](https://replicate.com/)
- **HuggingFace:** [huggingface.co/settings/tokens](https://huggingface.co/settings/tokens)

### Paso 2: Configurar el Plugin

1. Ve a **Ajustes → AutoImage Pro**
2. Activa **"Habilitar Generación con IA"**
3. Selecciona tu **Proveedor de IA**
4. Introduce tu **Clave API**
5. Configura las **Modificaciones Anti-Duplicación**
6. Establece el **Tamaño de Imagen** (recomendado: 1200x628)
7. Opcionalmente, sube un **Logo Personalizado**
8. Guarda los cambios

### Paso 3: Usar el Plugin

¡Ya está listo! Ahora cuando publiques un nuevo post:

1. El plugin detectará que no tiene imagen destacada
2. Generará automáticamente una imagen con IA (o fallback)
3. Aplicará las modificaciones anti-duplicación
4. La establecerá como imagen destacada

## 🎯 Configuración Recomendada para Google Discover

```
Tamaño: 1200 x 628 px
Nivel de modificación: Medium o High
Logo: PNG transparente, máx. 200px ancho
Añadir título: Activado (opcional)
```

## 📁 Estructura del Plugin

```
autoimagefeaturedgeneratorpro/
├── autoimagefeaturedgeneratorpro.php (archivo principal)
├── includes/
│   ├── class-image-generator.php (generador de imágenes)
│   ├── class-image-modifier.php (modificaciones anti-duplicación)
│   └── class-ai-connector.php (conexión con APIs de IA)
├── admin/
│   ├── class-admin-settings.php (panel de administración)
│   └── css/
│       └── admin-styles.css (estilos del admin)
└── README.md (este archivo)
```

## 🔧 Requisitos Técnicos

- **WordPress:** 5.8 o superior
- **PHP:** 8.2 o superior
- **Extensiones PHP requeridas:**
  - GD Library o Imagick
  - cURL
  - JSON

## 🛠️ Desarrollo

### Arquitectura

El plugin está construido con programación orientada a objetos siguiendo los estándares de WordPress:

- **Clase Principal:** `AutoImageFeaturedGeneratorPro`
- **Generador:** `AIFGP_Image_Generator`
- **Modificador:** `AIFGP_Image_Modifier`
- **Conector IA:** `AIFGP_AI_Connector`
- **Admin:** `AIFGP_Admin_Settings`

### Hooks Principales

```php
// Generación automática al publicar
add_action('publish_post', [$image_generator, 'generate_featured_image_on_publish'], 10, 2);

// Panel de administración
add_action('admin_menu', [$admin_settings, 'add_admin_menu']);
add_action('admin_init', [$admin_settings, 'register_settings']);
```

## 🐛 Solución de Problemas

### La imagen no se genera

1. Verifica que el directorio `/wp-content/uploads/autoimages/` existe y tiene permisos de escritura
2. Comprueba tu API key en la configuración
3. Revisa los logs de error de PHP/WordPress

### La API de IA falla

- El plugin usará automáticamente el fallback (imagen con degradado)
- Verifica que tu API key es válida y tiene créditos
- Comprueba la conectividad de tu servidor con la API

### Las modificaciones no se aplican

- Verifica que **"Habilitar Modificaciones"** está activado
- Comprueba que PHP tiene GD o Imagick instalado
- Revisa los permisos de los archivos

## 📄 Licencia

Este plugin está licenciado bajo GPL v2 or later.

## 🤝 Soporte

Para reportar bugs o solicitar características:

- Crea un issue en el repositorio del plugin
- Contacta al autor del plugin

## 📊 Changelog

### 1.0.0 (2024)
- Lanzamiento inicial
- Soporte para 4 proveedores de IA
- Sistema de modificaciones anti-duplicación
- Panel de administración completo
- Compatible con Gutenberg y Classic Editor

---

**Desarrollado con ❤️ para la comunidad de WordPress**
