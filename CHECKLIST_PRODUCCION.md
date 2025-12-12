# ✅ Checklist para Despliegue en Producción

## 🔐 Seguridad

### Configuración de PHP
- [ ] Deshabilitar `display_errors` en `php.ini`
  ```ini
  display_errors = Off
  log_errors = On
  error_log = /var/log/php/error.log
  ```

- [ ] Configurar sesiones seguras en `php.ini`
  ```ini
  session.cookie_httponly = 1
  session.cookie_secure = 1  # Solo con HTTPS
  session.use_only_cookies = 1
  session.cookie_samesite = "Strict"
  ```

- [ ] Limitar tamaño de uploads
  ```ini
  upload_max_filesize = 10M
  post_max_size = 10M
  ```

### Configuración de Base de Datos
- [ ] Crear usuario específico para la aplicación (no usar root)
  ```sql
  CREATE USER 'inventario_user'@'localhost' IDENTIFIED BY 'password_seguro_aqui';
  GRANT ALL PRIVILEGES ON inventario_restaurante.* TO 'inventario_user'@'localhost';
  FLUSH PRIVILEGES;
  ```

- [ ] Actualizar credenciales en `config/database.php`
  ```php
  define('DB_USER', 'inventario_user');
  define('DB_PASS', 'password_seguro_aqui');
  ```

- [ ] Habilitar eventos de MySQL
  ```sql
  SET GLOBAL event_scheduler = ON;
  ```

- [ ] Configurar eventos permanentes en `my.cnf`
  ```ini
  [mysqld]
  event_scheduler = ON
  ```

### Contraseñas y Usuarios
- [ ] Cambiar contraseña del usuario administrador
- [ ] Eliminar usuarios de prueba (si se cargaron datos de ejemplo)
- [ ] Crear usuarios reales con roles apropiados
- [ ] Usar contraseñas fuertes (mínimo 12 caracteres)

### HTTPS
- [ ] Obtener certificado SSL (Let's Encrypt recomendado)
  ```bash
  sudo apt install certbot python3-certbot-apache
  sudo certbot --apache -d tu-dominio.com
  ```

- [ ] Forzar redirección a HTTPS en `.htaccess`
  ```apache
  RewriteCond %{HTTPS} off
  RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
  ```

- [ ] Actualizar `BASE_URL` en `config/config.php`
  ```php
  define('BASE_URL', 'https://tu-dominio.com');
  ```

### Archivos y Permisos
- [ ] Configurar permisos correctos
  ```bash
  sudo chmod -R 755 /var/www/html/gestion-inventario
  sudo chown -R www-data:www-data /var/www/html/gestion-inventario
  ```

- [ ] Proteger archivos de configuración
  ```bash
  sudo chmod 600 config/database.php
  ```

- [ ] Verificar que `.htaccess` esté activo
- [ ] Bloquear acceso a carpetas sensibles (config, database)

---

## 🗄️ Base de Datos

### Optimización
- [ ] Verificar índices en tablas principales
- [ ] Analizar y optimizar tablas
  ```sql
  ANALYZE TABLE productos, movimientos, platillos;
  OPTIMIZE TABLE productos, movimientos, platillos;
  ```

### Backup
- [ ] Configurar backup automático diario
  ```bash
  # Crear script /usr/local/bin/backup-inventario.sh
  # Ver INSTALL.md para script completo
  ```

- [ ] Agregar a crontab
  ```bash
  0 2 * * * /usr/local/bin/backup-inventario.sh
  ```

- [ ] Probar restauración de backup
- [ ] Configurar almacenamiento externo de backups

### Monitoreo
- [ ] Configurar logs de MySQL
- [ ] Monitorear tamaño de base de datos
- [ ] Configurar alertas de espacio en disco

---

## 🌐 Servidor Web

### Apache
- [ ] Habilitar módulos necesarios
  ```bash
  sudo a2enmod rewrite
  sudo a2enmod headers
  sudo a2enmod deflate
  sudo a2enmod expires
  ```

- [ ] Configurar VirtualHost
- [ ] Reiniciar Apache
  ```bash
  sudo systemctl restart apache2
  ```

### Nginx (si aplica)
- [ ] Configurar archivo de sitio
- [ ] Probar configuración
  ```bash
  sudo nginx -t
  ```
- [ ] Reiniciar Nginx
  ```bash
  sudo systemctl restart nginx
  ```

### Firewall
- [ ] Configurar UFW (Ubuntu)
  ```bash
  sudo ufw allow 80/tcp
  sudo ufw allow 443/tcp
  sudo ufw enable
  ```

- [ ] Cerrar puertos innecesarios
- [ ] Configurar fail2ban (opcional)

---

## 📊 Rendimiento

### PHP
- [ ] Habilitar OPcache
  ```ini
  opcache.enable=1
  opcache.memory_consumption=128
  opcache.max_accelerated_files=10000
  ```

### Apache/Nginx
- [ ] Habilitar compresión GZIP
- [ ] Configurar cache de archivos estáticos
- [ ] Configurar KeepAlive

### Base de Datos
- [ ] Ajustar `innodb_buffer_pool_size`
- [ ] Configurar `query_cache_size` (si aplica)
- [ ] Monitorear slow queries

---

## 📝 Configuración de la Aplicación

### config/config.php
- [ ] Actualizar `BASE_URL`
- [ ] Configurar zona horaria correcta
- [ ] Deshabilitar errores en pantalla
  ```php
  error_reporting(0);
  ini_set('display_errors', 0);
  ```

### config/database.php
- [ ] Actualizar credenciales de producción
- [ ] Verificar charset UTF-8

---

## 🧪 Pruebas

### Funcionalidad
- [ ] Probar login/logout
- [ ] Crear producto de prueba
- [ ] Registrar movimiento de prueba
- [ ] Crear platillo de prueba
- [ ] Vender platillo de prueba
- [ ] Verificar generación de alertas
- [ ] Generar reporte de prueba
- [ ] Probar todos los roles de usuario

### Seguridad
- [ ] Intentar SQL injection
- [ ] Intentar XSS
- [ ] Verificar sesiones expiran
- [ ] Verificar control de acceso por rol
- [ ] Probar con navegador en modo incógnito

### Rendimiento
- [ ] Probar con 100+ productos
- [ ] Probar con 1000+ movimientos
- [ ] Medir tiempo de carga de reportes
- [ ] Verificar uso de memoria

---

## 📱 Compatibilidad

### Navegadores
- [ ] Chrome/Edge (última versión)
- [ ] Firefox (última versión)
- [ ] Safari (última versión)
- [ ] Navegadores móviles

### Dispositivos
- [ ] Desktop (1920x1080)
- [ ] Laptop (1366x768)
- [ ] Tablet (768x1024)
- [ ] Móvil (375x667)

---

## 📋 Documentación

### Para Usuarios
- [ ] Manual de usuario creado
- [ ] Capacitación realizada
- [ ] Credenciales entregadas
- [ ] Contacto de soporte definido

### Para Administradores
- [ ] Documentación de instalación
- [ ] Procedimientos de backup
- [ ] Procedimientos de restauración
- [ ] Contactos de emergencia

---

## 🔄 Mantenimiento

### Diario
- [ ] Revisar logs de errores
- [ ] Verificar backup automático
- [ ] Revisar alertas del sistema

### Semanal
- [ ] Generar reporte de consumo
- [ ] Revisar productos por caducar
- [ ] Verificar espacio en disco

### Mensual
- [ ] Optimizar base de datos
- [ ] Revisar usuarios activos
- [ ] Actualizar contraseñas (si aplica)
- [ ] Revisar logs de acceso

### Trimestral
- [ ] Actualizar PHP/MySQL (si hay parches)
- [ ] Revisar y actualizar documentación
- [ ] Capacitación de refuerzo

---

## 🚨 Plan de Contingencia

### Backup
- [ ] Ubicación de backups documentada
- [ ] Procedimiento de restauración probado
- [ ] Backup offsite configurado

### Contactos
- [ ] Desarrollador: _______________
- [ ] Administrador de sistemas: _______________
- [ ] Proveedor de hosting: _______________

### Procedimientos de Emergencia
- [ ] Qué hacer si el sitio está caído
- [ ] Qué hacer si la BD está corrupta
- [ ] Qué hacer si hay un ataque de seguridad

---

## ✅ Verificación Final

### Antes de Lanzar
- [ ] Todos los items de seguridad completados
- [ ] Backup automático funcionando
- [ ] HTTPS configurado y funcionando
- [ ] Todas las pruebas pasadas
- [ ] Documentación completa
- [ ] Usuarios capacitados
- [ ] Plan de contingencia en su lugar

### Día del Lanzamiento
- [ ] Backup manual antes de lanzar
- [ ] Monitorear logs durante las primeras horas
- [ ] Estar disponible para soporte
- [ ] Verificar que todo funciona correctamente

### Post-Lanzamiento
- [ ] Recopilar feedback de usuarios
- [ ] Documentar problemas encontrados
- [ ] Planificar mejoras futuras

---

## 📊 Métricas a Monitorear

- [ ] Tiempo de respuesta del servidor
- [ ] Uso de CPU y memoria
- [ ] Espacio en disco
- [ ] Tamaño de base de datos
- [ ] Número de usuarios activos
- [ ] Errores en logs
- [ ] Tiempo de carga de páginas

---

**Fecha de revisión**: _______________  
**Revisado por**: _______________  
**Aprobado por**: _______________  

---

**¡Sistema listo para producción!** 🚀

