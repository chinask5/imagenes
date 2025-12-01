# Guía de Instalación - AutoImage Featured Generator Pro

## 🚀 Instalación Rápida

### Método 1: Instalación desde WordPress Admin (Recomendado)

1. **Descargar el plugin**
   - Descarga el archivo `autoimagefeaturedgeneratorpro.zip`

2. **Subir a WordPress**
   - Ve a tu panel de WordPress
   - Navega a **Plugins → Añadir nuevo**
   - Haz clic en **Subir plugin** (botón en la parte superior)
   - Selecciona el archivo `autoimagefeaturedgeneratorpro.zip`
   - Haz clic en **Instalar ahora**

3. **Activar el plugin**
   - Una vez instalado, haz clic en **Activar plugin**
   - El plugin creará automáticamente el directorio necesario

### Método 2: Instalación Manual vía FTP

1. **Descomprimir el archivo**
   - Descomprime `autoimagefeaturedgeneratorpro.zip` en tu computadora

2. **Subir por FTP**
   - Conecta a tu servidor por FTP
   - Navega a `/wp-content/plugins/`
   - Sube la carpeta `autoimagefeaturedgeneratorpro` completa

3. **Activar desde WordPress**
   - Ve a **Plugins** en tu panel de WordPress
   - Busca **AutoImage Featured Generator Pro**
   - Haz clic en **Activar**

### Método 3: Instalación vía WP-CLI

```bash
wp plugin install autoimagefeaturedgeneratorpro.zip --activate
```

## ⚙️ Configuración Inicial

### Paso 1: Verificar Requisitos

Asegúrate de que tu servidor cumple con:

- ✅ WordPress 5.8 o superior
- ✅ PHP 8.2 o superior
- ✅ Extensión GD o Imagick habilitada
- ✅ Extensión cURL habilitada
- ✅ Permisos de escritura en `/wp-content/uploads/`

### Paso 2: Configurar API de IA

1. **Elegir proveedor de IA**
   
   Selecciona uno de los siguientes proveedores y obtén tu API key:

   - **Stable Diffusion** (Recomendado)
     - URL: https://platform.stability.ai/
     - Costo: Desde $10 por ~1000 imágenes
     - Calidad: Excelente
   
   - **OpenAI DALL-E 3**
     - URL: https://platform.openai.com/
     - Costo: $0.040-$0.080 por imagen
     - Calidad: Muy alta
   
   - **Replicate**
     - URL: https://replicate.com/
     - Costo: Varía según el modelo
     - Calidad: Variable
   
   - **HuggingFace**
     - URL: https://huggingface.co/settings/tokens
     - Costo: Gratis (con límites)
     - Calidad: Buena

2. **Configurar en WordPress**
   
   - Ve a **Ajustes → AutoImage Pro**
   - Activa **"Habilitar Generación con IA"**
   - Selecciona tu **Proveedor de IA**
   - Introduce tu **Clave API**
   - Haz clic en **Guardar Configuración**

### Paso 3: Configurar Modificaciones Anti-Duplicación

1. **Activar modificaciones**
   - En **Ajustes → AutoImage Pro**
   - Marca **"Aplicar modificaciones anti-duplicación"**
   
2. **Seleccionar nivel**
   - **Bajo:** Solo espejo horizontal (modificación mínima)
   - **Medio:** Espejo + rotación + viñeta + brillo (recomendado)
   - **Alto:** Todas las modificaciones incluyendo ruido

### Paso 4: Configurar Tamaño de Imagen

Para Google Discover, usa la configuración recomendada:

- **Ancho:** 1200 px
- **Alto:** 628 px

Esto cumple con los requisitos de Google para imágenes destacadas.

### Paso 5: Subir Logo (Opcional)

1. Prepara tu logo:
   - Formato: PNG con transparencia
   - Tamaño máximo: 200px de ancho
   - Optimizado y de alta calidad

2. Sube el logo:
   - En **Ajustes → AutoImage Pro**
   - Sección **"Logo Personalizado"**
   - Selecciona tu archivo PNG
   - Guarda los cambios

## 🧪 Prueba del Plugin

### Crear un Post de Prueba

1. Ve a **Entradas → Añadir nueva**
2. Escribe un título descriptivo (ej: "Los Beneficios del Marketing Digital")
3. Añade algo de contenido
4. **NO añadas una imagen destacada manualmente**
5. Haz clic en **Publicar**

### Verificar Funcionamiento

Después de publicar, verifica:

- ✅ La imagen destacada se generó automáticamente
- ✅ La imagen tiene el tamaño correcto (1200x628)
- ✅ El logo aparece en la imagen (si lo configuraste)
- ✅ La imagen está en `/wp-content/uploads/autoimages/`

## 🔍 Verificar Permisos de Directorio

Si la imagen no se genera, verifica los permisos:

```bash
# Por SSH/Terminal
chmod 755 /ruta/a/wp-content/uploads/
chmod 755 /ruta/a/wp-content/uploads/autoimages/
```

O por FTP:
- Clic derecho en la carpeta `uploads`
- Propiedades/Permisos
- Establecer en 755 o 775

## 🛠️ Solución de Problemas Comunes

### Problema: "No se pudo generar la imagen"

**Solución:**
1. Verifica los permisos del directorio `uploads`
2. Comprueba que GD o Imagick está instalado:
   ```bash
   php -m | grep -i gd
   php -m | grep -i imagick
   ```
3. Revisa los logs de error de PHP

### Problema: "Error de API"

**Solución:**
1. Verifica que la API key es correcta
2. Comprueba que tienes créditos en tu cuenta de IA
3. Prueba con otro proveedor de IA
4. El plugin usará automáticamente el fallback si la API falla

### Problema: "La imagen no tiene el logo"

**Solución:**
1. Verifica que el logo se subió correctamente
2. Comprueba que el archivo es PNG válido
3. Asegúrate de que el logo no es demasiado grande

### Problema: "Modificaciones no se aplican"

**Solución:**
1. Activa **"Habilitar Modificaciones"** en ajustes
2. Verifica que GD o Imagick está disponible
3. Prueba con nivel de modificación "Bajo" primero

## 📞 Soporte Adicional

Si tienes problemas adicionales:

1. **Revisa el README.md** para más información
2. **Activa el debug de WordPress:**
   ```php
   // En wp-config.php
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   ```
3. **Revisa los logs:** `/wp-content/debug.log`
4. **Contacta al soporte** del plugin

## ✅ Checklist de Instalación Completa

- [ ] Plugin instalado y activado
- [ ] Directorio `/autoimages/` creado con permisos correctos
- [ ] API key configurada (o fallback activado)
- [ ] Modificaciones anti-duplicación configuradas
- [ ] Tamaño de imagen establecido (1200x628)
- [ ] Logo subido (opcional)
- [ ] Post de prueba publicado exitosamente
- [ ] Imagen destacada generada automáticamente

---

**¡Felicidades! Tu plugin está listo para usar 🎉**
