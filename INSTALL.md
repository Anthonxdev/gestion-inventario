# Guía de Instalación - Sistema de Inventario

## 📋 Requisitos del Sistema

### Servidor
- **PHP**: 8.0 o superior
- **MySQL**: 8.0 o superior
- **Servidor Web**: Apache 2.4+ o Nginx 1.18+
- **Memoria**: Mínimo 512MB RAM
- **Espacio**: Mínimo 100MB

### Extensiones PHP Requeridas
- PDO
- pdo_mysql
- mbstring
- json
- session

### Verificar Extensiones

```bash
php -m | grep -E 'PDO|pdo_mysql|mbstring|json|session'
```

## 🚀 Instalación Paso a Paso

### 1. Preparar el Entorno

#### En Windows (XAMPP/WAMP)

1. Descargar e instalar XAMPP: https://www.apachefriends.org/
2. Iniciar Apache y MySQL desde el panel de control
3. Copiar el proyecto a `C:\xampp\htdocs\gestion-inventario`

#### En Linux (Ubuntu/Debian)

```bash
# Instalar Apache, PHP y MySQL
sudo apt update
sudo apt install apache2 php8.1 php8.1-mysql mysql-server

# Habilitar módulos necesarios
sudo a2enmod rewrite
sudo systemctl restart apache2

# Copiar proyecto
sudo cp -r gestion-inventario /var/www/html/
sudo chown -R www-data:www-data /var/www/html/gestion-inventario
```

#### En macOS

```bash
# Instalar Homebrew si no está instalado
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Instalar PHP y MySQL
brew install php@8.1 mysql

# Iniciar servicios
brew services start php@8.1
brew services start mysql

# Copiar proyecto
sudo cp -r gestion-inventario /Library/WebServer/Documents/
```

### 2. Configurar Base de Datos

#### Opción A: Línea de Comandos

```bash
# Conectar a MySQL
mysql -u root -p

# Crear base de datos
CREATE DATABASE inventario_restaurante CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Crear usuario (recomendado para producción)
CREATE USER 'inventario_user'@'localhost' IDENTIFIED BY 'tu_password_seguro';
GRANT ALL PRIVILEGES ON inventario_restaurante.* TO 'inventario_user'@'localhost';
FLUSH PRIVILEGES;

# Salir
EXIT;

# Importar schema
mysql -u root -p inventario_restaurante < database/schema.sql
```

#### Opción B: phpMyAdmin

1. Abrir phpMyAdmin: http://localhost/phpmyadmin
2. Clic en "Nueva" base de datos
3. Nombre: `inventario_restaurante`
4. Cotejamiento: `utf8mb4_unicode_ci`
5. Clic en "Importar"
6. Seleccionar archivo `database/schema.sql`
7. Clic en "Continuar"

### 3. Configurar Aplicación

#### Editar config/database.php

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'inventario_restaurante');
define('DB_USER', 'inventario_user');  // o 'root' en desarrollo
define('DB_PASS', 'tu_password_seguro');
define('DB_CHARSET', 'utf8mb4');
```

#### Editar config/config.php

```php
// Cambiar BASE_URL según tu configuración
define('BASE_URL', 'http://localhost/gestion-inventario');

// En producción, cambiar a:
// define('BASE_URL', 'https://tu-dominio.com');

// Deshabilitar errores en producción
// error_reporting(0);
// ini_set('display_errors', 0);
```

### 4. Configurar Permisos

#### Linux/macOS

```bash
cd /var/www/html/gestion-inventario  # o tu ruta

# Permisos de lectura/ejecución
sudo chmod -R 755 .

# Si necesitas subir archivos (futuro)
sudo chmod -R 777 assets/uploads
```

#### Windows

No requiere configuración especial de permisos.

### 5. Configurar Servidor Web

#### Apache

El archivo `.htaccess` ya está incluido. Solo asegúrate de que `mod_rewrite` esté habilitado:

```bash
# Linux
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### Nginx

Crear archivo de configuración `/etc/nginx/sites-available/inventario`:

```nginx
server {
    listen 80;
    server_name tu-dominio.com;
    root /var/www/html/gestion-inventario;
    index index.php;

    # Logs
    access_log /var/log/nginx/inventario-access.log;
    error_log /var/log/nginx/inventario-error.log;

    # Seguridad
    location ~ /\. {
        deny all;
    }

    location ~ ^/(config|database)/ {
        deny all;
    }

    # PHP
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Archivos estáticos
    location ~* \.(jpg|jpeg|png|gif|ico|css|js)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

Habilitar sitio:

```bash
sudo ln -s /etc/nginx/sites-available/inventario /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### 6. Verificar Instalación

1. Abrir navegador
2. Ir a: `http://localhost/gestion-inventario`
3. Deberías ver la página de login

**Credenciales por defecto:**
- Email: `admin@restaurante.com`
- Password: `admin123`

### 7. Configuración Post-Instalación

#### Cambiar Contraseña del Administrador

1. Iniciar sesión
2. Ir a Usuarios
3. Editar usuario administrador
4. Cambiar contraseña
5. Guardar

#### Habilitar Eventos MySQL

Los eventos automáticos (alertas de caducidad) requieren:

```sql
SET GLOBAL event_scheduler = ON;
```

Para hacerlo permanente, editar `my.cnf` o `my.ini`:

```ini
[mysqld]
event_scheduler = ON
```

#### Configurar Zona Horaria

Editar `config/config.php`:

```php
date_default_timezone_set('America/Mexico_City');  // Cambiar según tu zona
```

## 🔒 Seguridad en Producción

### 1. HTTPS

```bash
# Instalar Certbot (Let's Encrypt)
sudo apt install certbot python3-certbot-apache

# Obtener certificado
sudo certbot --apache -d tu-dominio.com
```

### 2. Configuración PHP

Editar `php.ini`:

```ini
display_errors = Off
log_errors = On
error_log = /var/log/php/error.log
session.cookie_httponly = 1
session.cookie_secure = 1  # Solo con HTTPS
session.use_only_cookies = 1
```

### 3. Firewall

```bash
# UFW (Ubuntu)
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
```

### 4. Backup Automático

Crear script `/usr/local/bin/backup-inventario.sh`:

```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/inventario"
mkdir -p $BACKUP_DIR

# Backup de base de datos
mysqldump -u inventario_user -p'password' inventario_restaurante > $BACKUP_DIR/db_$DATE.sql

# Backup de archivos
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/html/gestion-inventario

# Eliminar backups antiguos (más de 30 días)
find $BACKUP_DIR -type f -mtime +30 -delete
```

Agregar a crontab:

```bash
sudo crontab -e

# Backup diario a las 2 AM
0 2 * * * /usr/local/bin/backup-inventario.sh
```

## 🐛 Solución de Problemas

### Error: "Call to undefined function PDO"

```bash
# Instalar extensión PDO
sudo apt install php8.1-mysql
sudo systemctl restart apache2
```

### Error: "Access denied for user"

Verificar credenciales en `config/database.php` y permisos del usuario MySQL.

### Error 500 - Internal Server Error

1. Verificar logs de Apache: `tail -f /var/log/apache2/error.log`
2. Verificar permisos de archivos
3. Verificar sintaxis PHP: `php -l archivo.php`

### Página en blanco

1. Habilitar errores temporalmente en `config/config.php`:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```
2. Revisar logs de PHP

### Alertas no funcionan

```sql
-- Verificar eventos
SHOW EVENTS;

-- Habilitar scheduler
SET GLOBAL event_scheduler = ON;
```

## 📞 Soporte

Si encuentras problemas durante la instalación:

1. Revisar logs del servidor
2. Verificar requisitos del sistema
3. Consultar la documentación en README.md
4. Crear un issue en el repositorio

---

**¡Instalación completada! 🎉**

Ahora puedes comenzar a usar el sistema de inventario.

