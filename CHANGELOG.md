# Changelog - AutoImage Featured Generator Pro

Todos los cambios notables en este proyecto serán documentados en este archivo.

El formato está basado en [Keep a Changelog](https://keepachangelog.com/es-ES/1.0.0/),
y este proyecto adhiere a [Versionado Semántico](https://semver.org/lang/es/).

## [1.0.0] - 2024-01-15

### ✨ Añadido

#### Funcionalidades Principales
- Generación automática de imágenes destacadas al publicar posts
- Integración con múltiples proveedores de IA:
  - Stable Diffusion (Stability AI)
  - OpenAI DALL-E 3
  - Replicate
  - HuggingFace Inference API
- Sistema de fallback inteligente con degradados personalizados
- Hook `publish_post` para generación automática

#### Sistema Anti-Duplicación
- Efecto espejo horizontal aleatorio (50% probabilidad)
- Rotación leve configurable (0.5° a 2°)
- Viñeta/bordes con degradado suave
- Capa de textura con ruido (2-4%)
- Ajuste automático de brillo/contraste
- Tres niveles de modificación: Bajo, Medio, Alto

#### Panel de Administración
- Interfaz completa en **Ajustes → AutoImage Pro**
- Configuración de proveedores de IA
- Gestión de API keys
- Control de modificaciones anti-duplicación
- Configuración de dimensiones de imagen
- Sistema de subida de logo personalizado
- Estilos CSS personalizados para el admin

#### Personalización de Imágenes
- Tamaño de imagen configurable (ancho y alto)
- Opción para incluir/excluir título del post
- Soporte para logo personalizado
- Logo por defecto desde `/wp-content/uploads/logo.png`
- Redimensionamiento automático de logos grandes

#### Sistema de Archivos
- Directorio dedicado: `/wp-content/uploads/autoimages/`
- Creación automática de directorios en activación
- Nombres de archivo únicos con timestamp
- Limpieza automática de archivos temporales

#### Compatibilidad
- Compatible con Gutenberg Editor
- Compatible con Classic Editor
- Soporte para revisiones de posts
- Prevención de generación en posts con imagen destacada existente

#### Seguridad
- Verificación de permisos de usuario
- Sanitización de entradas de formulario
- Nonces para formularios del admin
- Validación de tipos de archivo para logos
- Protección contra acceso directo a archivos PHP

#### Documentación
- README.md completo en español
- INSTALL.md con guía detallada de instalación
- CHANGELOG.md para seguimiento de versiones
- Comentarios extensivos en el código
- Documentación inline de funciones y clases

### 🏗️ Arquitectura

#### Clases Principales
- `AutoImageFeaturedGeneratorPro` - Clase principal y orquestador
- `AIFGP_Image_Generator` - Generación de imágenes
- `AIFGP_Image_Modifier` - Modificaciones anti-duplicación
- `AIFGP_AI_Connector` - Conexión con APIs de IA
- `AIFGP_Admin_Settings` - Panel de administración

#### Estructura de Archivos
```
autoimagefeaturedgeneratorpro/
├── autoimagefeaturedgeneratorpro.php
├── includes/
│   ├── class-image-generator.php
│   ├── class-image-modifier.php
│   └── class-ai-connector.php
├── admin/
│   ├── class-admin-settings.php
│   └── css/
│       └── admin-styles.css
├── README.md
├── INSTALL.md
├── CHANGELOG.md
├── LICENSE.txt
└── .gitignore
```

### 🔧 Requisitos Técnicos
- WordPress 5.8+
- PHP 8.2+
- Extensión GD o Imagick
- Extensión cURL
- Extensión JSON
- Permisos de escritura en `/wp-content/uploads/`

### 🎨 Características de Diseño
- Interfaz de administración moderna con gradientes
- Diseño responsive para móviles y tablets
- Iconos emoji para mejor UX
- Mensajes de ayuda contextuales
- Estilos consistentes con WordPress

### 📝 Opciones de Configuración

#### Opciones Guardadas
- `aifgp_enable_ai` - Habilitar/deshabilitar IA
- `aifgp_api_key` - Clave API del proveedor
- `aifgp_api_provider` - Proveedor seleccionado
- `aifgp_enable_modifications` - Activar modificaciones
- `aifgp_modification_level` - Nivel de modificación
- `aifgp_image_width` - Ancho de imagen
- `aifgp_image_height` - Alto de imagen
- `aifgp_add_title` - Añadir título a imagen
- `aifgp_logo_path` - Ruta del logo personalizado

### 🔐 Seguridad Implementada
- Verificación `if (!defined('ABSPATH'))` en todos los archivos
- Uso de `wp_remote_post()` en lugar de cURL directo
- Sanitización con `sanitize_text_field()`
- Escape de salida con `esc_html()`, `esc_attr()`, `esc_url()`
- Verificación de nonces en formularios
- Verificación de capacidades de usuario

### 🚀 Optimizaciones
- Carga condicional de scripts del admin
- Generación solo para posts sin imagen destacada
- Prevención de procesamiento en revisiones
- Uso eficiente de recursos de imagen
- Limpieza de recursos con `imagedestroy()`

### 📊 Logs y Debugging
- Registro de errores con `error_log()`
- Mensajes descriptivos de error
- Información de debugging para desarrolladores

---

## [Próximas Versiones]

### Planificado para v1.1.0
- [ ] Soporte para custom post types
- [ ] Integración con más proveedores de IA
- [ ] Sistema de plantillas para imágenes
- [ ] Bulk generation para posts existentes
- [ ] Cache de imágenes generadas
- [ ] Estadísticas de uso
- [ ] Exportación de configuración

### Considerado para v2.0.0
- [ ] Editor visual de imágenes
- [ ] A/B testing de imágenes
- [ ] Integración con analytics
- [ ] Soporte multiidioma completo
- [ ] API REST para integraciones
- [ ] Webhook notifications

---

**Leyenda:**
- ✨ Añadido - Nuevas características
- 🔧 Cambiado - Cambios en funcionalidad existente
- 🐛 Corregido - Bugs corregidos
- 🗑️ Eliminado - Características removidas
- 🔒 Seguridad - Parches de seguridad
- 📝 Documentación - Solo cambios en docs

---

**Contribuciones:** Las contribuciones son bienvenidas. Por favor, abre un issue primero para discutir los cambios propuestos.

**Licencia:** GPL v2 or later
