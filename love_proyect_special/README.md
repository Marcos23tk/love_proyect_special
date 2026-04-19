# Amor Eterno 💝

Una aplicación web romántica completa construida con PHP, JavaScript, CSS y HTML5. Diseñada para crear momentos especiales y guardar recuerdos inolvidables.

## ✨ Características

- **Mensajes de Amor**: Crea y guarda mensajes personalizados con diferentes tipos (amor, gratitud, promesas, sueños)
- **Galería de Fotos**: Sube y organiza fotos especiales con categorías personalizadas
- **Recuerdos**: Guarda momentos importantes con fechas, lugares y emociones
- **Sorpresa Especial**: Descubre contenido personalizado basado en tus datos
- **Interfaz Animada**: Animaciones suaves y efectos visuales románticos
- **Responsive Design**: Funciona perfectamente en dispositivos móviles y desktop
- **Base de Datos MySQL**: Almacenamiento persistente de todos tus datos
- **API REST**: Backend robusto para todas las operaciones

## 🚀 Instalación Rápida

### Prerrequisitos

- **PHP 7.4+** con extensiones: PDO, PDO_MySQL, GD
- **MySQL 5.7+** o **MariaDB 10.0+**
- **Servidor web** (Apache/Nginx) o PHP built-in server
- **Git** (opcional, para clonar el repositorio)

### Pasos de Instalación

1. **Descarga el proyecto**
   ```bash
   git clone https://github.com/tu-usuario/amor-eterno.git
   cd amor-eterno
   ```

2. **Configura permisos**
   ```bash
   chmod 755 php/
   chmod 755 uploads/
   chmod 755 backups/
   ```

3. **Instalación automática**
   - Abre tu navegador y ve a: `http://tu-servidor/php/install.php`
   - Completa el formulario con tus datos de base de datos
   - La aplicación se configurará automáticamente

4. **Verificación**
   - Ve a `http://tu-servidor/index.html`
   - ¡Tu aplicación de amor está lista!

## 📁 Estructura del Proyecto

```
amor-eterno/
├── index.html              # Página principal
├── styles.css              # Estilos CSS principales
├── animations.css          # Animaciones y efectos
├── main.js                 # Lógica JavaScript principal
├── php/                    # Backend PHP
│   ├── config.php          # Configuración general
│   ├── Database.php        # Clase de base de datos
│   ├── api.php             # API REST endpoints
│   ├── utils.php           # Funciones auxiliares
│   ├── install.php         # Script de instalación
│   └── db_config.php       # Configuración de BD (generado)
├── uploads/                # Archivos subidos
├── backups/                # Respaldos de datos
└── README.md              # Esta documentación
```

## 🛠️ Configuración Manual

Si prefieres configurar manualmente:

### 1. Base de Datos

```sql
CREATE DATABASE amor_eterno CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Archivo de Configuración

Crea `php/db_config.php`:

```php
<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'amor_eterno');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');
define('DB_CHARSET', 'utf8mb4');
define('INSTALLED', true);
?>
```

### 3. Ejecutar SQL

Ejecuta el contenido de `database_schema.sql` en tu base de datos.

## 🎨 Personalización

### Colores del Tema

Edita las variables CSS en `styles.css`:

```css
:root {
    --primary-color: #ff1493;
    --secondary-color: #ff69b4;
    --accent-color: #ffb6c1;
    --background-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
```

### Configuración de la App

Modifica `php/config.php` para cambiar:

- Nombre de la aplicación
- Límites de archivos
- Configuraciones de seguridad
- Mensajes de éxito/error

## 📱 Uso de la Aplicación

### Mensajes
- Haz clic en "Mensajes" en la navegación
- Selecciona el tipo de mensaje
- Escribe tu mensaje y guárdalo
- Marca como favorito los mensajes especiales

### Galería
- Ve a la sección "Galería"
- Sube fotos con descripciones
- Organiza por categorías
- Visualiza en modo fullscreen

### Recuerdos
- Accede a "Recuerdos"
- Crea entradas con fechas y detalles
- Asocia fotos a los recuerdos
- Registra emociones y lugares

### Sorpresa
- Haz clic en "Sorpresa" para contenido personalizado
- Basado en tus mensajes, fotos y recuerdos
- Incluye estadísticas y mensajes especiales

## 🔧 API Endpoints

### Mensajes
- `POST /php/api.php?action=save_message` - Guardar mensaje
- `GET /php/api.php?action=get_messages` - Obtener mensajes

### Fotos
- `POST /php/api.php?action=upload_photo` - Subir foto
- `GET /php/api.php?action=get_photos` - Obtener fotos

### Recuerdos
- `POST /php/api.php?action=save_memory` - Guardar recuerdo
- `GET /php/api.php?action=get_memories` - Obtener recuerdos

### Sistema
- `GET /php/api.php?action=get_stats` - Estadísticas
- `GET /php/api.php?action=reveal_surprise` - Sorpresa especial

## 🔒 Seguridad

- Validación de entrada en todos los endpoints
- Sanitización de datos
- Protección CSRF
- Validación de tipos de archivo
- Límites de tamaño de archivo
- Logging de actividades

## 📊 Base de Datos

### Tablas Principales

- **messages**: Mensajes de amor con tipos y estados de ánimo
- **photos**: Galería de fotos con metadatos
- **memories**: Recuerdos con detalles completos
- **settings**: Configuraciones de la aplicación
- **activity_log**: Registro de actividades

## 🚀 Despliegue

### Producción

1. **Servidor web**: Apache/Nginx con PHP-FPM
2. **SSL**: Configura HTTPS
3. **Backup**: Programa respaldos automáticos
4. **Monitoreo**: Configura logging y alertas

### Docker (Opcional)

```dockerfile
FROM php:8.1-apache
COPY . /var/www/html/
RUN docker-php-ext-install pdo pdo_mysql
EXPOSE 80
```

## 🐛 Solución de Problemas

### Problemas Comunes

1. **Error de conexión a BD**
   - Verifica credenciales en `db_config.php`
   - Asegúrate que MySQL esté ejecutándose

2. **No se suben archivos**
   - Verifica permisos de `uploads/`
   - Revisa límites de PHP en `php.ini`

3. **Animaciones no funcionan**
   - Verifica que JavaScript esté habilitado
   - Revisa consola del navegador por errores

## 🤝 Contribuir

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT - ver el archivo [LICENSE](LICENSE) para más detalles.

## 🙏 Agradecimientos

- Inspirado en el amor verdadero y las relaciones especiales
- Construido con tecnologías web modernas
- Diseñado para crear momentos inolvidables

---

**¿Necesitas ayuda?** Abre un issue en GitHub o contacta al desarrollador.

¡Que esta aplicación llene tu vida de amor y felicidad! 💕