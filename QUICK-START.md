# 🚀 Guía de Inicio Rápido - AutoImage Featured Generator Pro

## Instalación en 3 Pasos

### 1️⃣ Instalar Plugin
1. Descarga `autoimagefeaturedgeneratorpro.zip`
2. Ve a **WordPress Admin → Plugins → Añadir nuevo → Subir plugin**
3. Selecciona el ZIP y haz clic en **Instalar ahora**
4. Activa el plugin

### 2️⃣ Configurar API (Opcional pero Recomendado)

**Opción A: Usar Stable Diffusion (Recomendado)**
1. Visita: https://platform.stability.ai/
2. Crea una cuenta y obtén tu API key
3. Ve a **WordPress → Ajustes → AutoImage Pro**
4. Selecciona "Stable Diffusion" como proveedor
5. Pega tu API key
6. Guarda los cambios

**Opción B: Usar HuggingFace (Gratis con límites)**
1. Visita: https://huggingface.co/settings/tokens
2. Crea un token de acceso
3. En WordPress: **Ajustes → AutoImage Pro**
4. Selecciona "HuggingFace"
5. Pega tu token
6. Guarda los cambios

**Opción C: Sin API (Solo Fallback)**
- Desactiva "Habilitar Generación con IA"
- El plugin generará imágenes con degradados automáticamente
- ✅ No requiere API key
- ✅ Funciona offline
- ✅ Costo: $0

### 3️⃣ Configurar Tamaño y Modificaciones

```
Configuración Recomendada para Google Discover:
┌─────────────────────────────────────────┐
│ Ancho: 1200 px                          │
│ Alto: 628 px                            │
│ Nivel de modificación: Medium           │
│ Añadir título: ✓ Activado               │
│ Modificaciones anti-duplicación: ✓ Sí   │
└─────────────────────────────────────────┘
```

## 🎯 Uso Diario

### Publicar un Post con Imagen Automática

1. **Crear nuevo post**
   - Ve a **Entradas → Añadir nueva**
   
2. **Escribir contenido**
   - Añade un título descriptivo (ej: "10 Consejos para Marketing Digital")
   - Escribe tu contenido
   
3. **NO añadir imagen destacada**
   - Deja el bloque de imagen destacada vacío
   - El plugin la generará automáticamente
   
4. **Publicar**
   - Haz clic en **Publicar**
   - ✨ ¡La imagen se genera automáticamente!

### Verificar que Funciona

Después de publicar, comprueba:
- ✅ El post tiene una imagen destacada
- ✅ La imagen está en el tamaño configurado
- ✅ El logo aparece (si lo configuraste)
- ✅ La imagen es única (gracias a las modificaciones)

## 🎨 Personalización Rápida

### Añadir Tu Logo

1. Prepara tu logo:
   - Formato: **PNG con fondo transparente**
   - Tamaño: Máximo 200px de ancho
   - Alta resolución

2. Subir:
   - **Ajustes → AutoImage Pro**
   - Busca "Logo Personalizado"
   - Selecciona tu archivo PNG
   - **Guardar Configuración**

3. El logo aparecerá en todas las imágenes futuras

### Cambiar Nivel de Modificación

**Bajo (Modificación Mínima)**
- Solo espejo horizontal
- Cambios sutiles
- Mejor para mantener la imagen original

**Medio (Recomendado) ⭐**
- Espejo + rotación leve
- Viñeta suave
- Ajuste de brillo/contraste
- Perfecto balance entre original y único

**Alto (Máxima Modificación)**
- Todas las anteriores
- + Textura de ruido
- Máxima diferenciación
- Mejor para evitar duplicados

## 🔧 Solución Rápida de Problemas

### ❌ "La imagen no se generó"

**Solución rápida:**
```bash
# Verificar permisos (por SSH)
chmod 755 /path/to/wp-content/uploads/
```

O:
1. Ve a `/wp-content/uploads/` por FTP
2. Crea la carpeta `autoimages` si no existe
3. Dale permisos 755

### ❌ "Error de API"

**Solución:**
1. Verifica tu API key
2. Comprueba que tienes créditos
3. O desactiva la IA y usa solo fallback

### ❌ "El logo no aparece"

**Solución:**
1. Verifica que el archivo es PNG
2. Comprueba que no excede 200px de ancho
3. Vuelve a subirlo en **Ajustes → AutoImage Pro**

## 📊 Comparación de Proveedores de IA

| Proveedor | Costo | Calidad | Velocidad | Recomendado |
|-----------|-------|---------|-----------|-------------|
| **Stable Diffusion** | $10/1000 imgs | ⭐⭐⭐⭐⭐ | Rápida | ✅ Sí |
| **OpenAI DALL-E 3** | $0.04-0.08/img | ⭐⭐⭐⭐⭐ | Media | Profesional |
| **HuggingFace** | Gratis* | ⭐⭐⭐⭐ | Variable | Comenzar |
| **Fallback (Sin IA)** | $0 | ⭐⭐⭐ | Instantánea | Budget |

*Con límites de uso

## 💡 Tips y Trucos

### ✨ Títulos que Generan Mejores Imágenes

**Buenos títulos para IA:**
- ✅ "Los Beneficios del Marketing Digital en 2024"
- ✅ "Cómo Crear una Estrategia de Contenido Efectiva"
- ✅ "10 Herramientas Esenciales para Diseñadores Web"

**Títulos problemáticos:**
- ❌ "Post #123"
- ❌ "Nuevo artículo"
- ❌ "Untitled"

### 🎯 Optimización para Google Discover

1. **Tamaño correcto:** 1200x628 (ratio 1.91:1)
2. **Modificaciones activadas:** Nivel Medium o High
3. **Logo visible:** Ayuda al branding
4. **Título descriptivo:** Para mejor contexto de IA

### 🔄 Regenerar Imagen

Si no te gusta la imagen generada:
1. Elimina la imagen destacada actual
2. Actualiza/republica el post
3. Se generará una nueva imagen automáticamente

### 📁 Ubicación de Imágenes

Todas las imágenes se guardan en:
```
/wp-content/uploads/autoimages/
```

Puedes acceder por FTP para:
- Ver todas las imágenes generadas
- Hacer backup
- Limpiar imágenes antiguas

## 🎓 Casos de Uso Recomendados

### Blog Personal/Profesional
```
Configuración:
- IA: Stable Diffusion o HuggingFace
- Tamaño: 1200x628
- Logo: Tu foto o logo personal
- Modificaciones: Medium
```

### Sitio de Noticias
```
Configuración:
- IA: OpenAI DALL-E 3 (mejor calidad)
- Tamaño: 1200x628
- Logo: Logo del medio
- Modificaciones: High (muchos posts)
```

### Blog de Empresa
```
Configuración:
- IA: Stable Diffusion
- Tamaño: 1200x628
- Logo: Logo corporativo
- Modificaciones: Medium
- Añadir título: Sí
```

### Sitio Multiautor
```
Configuración:
- IA: Fallback + ocasional IA
- Tamaño: 1200x628
- Logo: Logo del sitio
- Modificaciones: High (máxima variación)
```

## 📞 Soporte

- 📖 Documentación completa: Ver `README.md`
- 🔧 Guía de instalación: Ver `INSTALL.md`
- 📝 Historial de cambios: Ver `CHANGELOG.md`

---

## ✅ Checklist Rápido

Antes de empezar a usar el plugin:

- [ ] Plugin instalado y activado
- [ ] API key configurada (o fallback activado)
- [ ] Tamaño establecido: 1200x628
- [ ] Modificaciones activadas: Medium
- [ ] Logo subido (opcional)
- [ ] Post de prueba publicado
- [ ] Imagen destacada generada ✨

---

**¡Listo! Ya puedes empezar a publicar posts con imágenes generadas automáticamente 🚀**

Para más información, consulta el README.md completo.
