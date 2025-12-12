# 🚀 Inicio Rápido - Sistema de Inventario

## ⚡ Instalación en 5 Minutos

### Opción 1: Con XAMPP (Windows)

```bash
# 1. Descargar e instalar XAMPP
https://www.apachefriends.org/

# 2. Copiar proyecto
Copiar carpeta "gestion-inventario" a: C:\xampp\htdocs\

# 3. Iniciar servicios
Abrir XAMPP Control Panel
Iniciar Apache y MySQL

# 4. Crear base de datos
Abrir: http://localhost/phpmyadmin
Crear base de datos: inventario_restaurante
Importar: database/schema.sql

# 5. (Opcional) Cargar datos de ejemplo
Importar: database/datos_ejemplo.sql

# 6. Configurar conexión
Editar: config/database.php
Cambiar credenciales si es necesario

# 7. Abrir sistema
http://localhost/gestion-inventario

# 8. Login
Email: admin@restaurante.com
Password: admin123
```

### Opción 2: Con WAMP (Windows)

```bash
# 1. Descargar e instalar WAMP
https://www.wampserver.com/

# 2. Copiar proyecto
Copiar carpeta a: C:\wamp64\www\gestion-inventario\

# 3. Iniciar WAMP
Clic en icono de WAMP
Esperar a que esté verde

# 4. Crear base de datos
http://localhost/phpmyadmin
Crear: inventario_restaurante
Importar: database/schema.sql

# 5. Abrir sistema
http://localhost/gestion-inventario
```

### Opción 3: Linux (Ubuntu/Debian)

```bash
# 1. Instalar dependencias
sudo apt update
sudo apt install apache2 php8.1 php8.1-mysql mysql-server

# 2. Copiar proyecto
sudo cp -r gestion-inventario /var/www/html/
sudo chown -R www-data:www-data /var/www/html/gestion-inventario

# 3. Crear base de datos
sudo mysql -u root -p
CREATE DATABASE inventario_restaurante;
EXIT;

# 4. Importar schema
sudo mysql -u root -p inventario_restaurante < database/schema.sql

# 5. Configurar permisos
sudo chmod -R 755 /var/www/html/gestion-inventario

# 6. Habilitar mod_rewrite
sudo a2enmod rewrite
sudo systemctl restart apache2

# 7. Abrir sistema
http://localhost/gestion-inventario
```

### Opción 4: macOS

```bash
# 1. Instalar Homebrew (si no está instalado)
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# 2. Instalar PHP y MySQL
brew install php@8.1 mysql

# 3. Iniciar servicios
brew services start php@8.1
brew services start mysql

# 4. Copiar proyecto
sudo cp -r gestion-inventario /Library/WebServer/Documents/

# 5. Crear base de datos
mysql -u root -p
CREATE DATABASE inventario_restaurante;
EXIT;

# 6. Importar schema
mysql -u root -p inventario_restaurante < database/schema.sql

# 7. Abrir sistema
http://localhost/gestion-inventario
```

---

## 🔑 Credenciales por Defecto

### Usuario Administrador
- **Email**: admin@restaurante.com
- **Password**: admin123

### Usuarios de Prueba (si cargaste datos_ejemplo.sql)
- **Gerente**: gerente@restaurante.com / 123456
- **Almacén**: almacen@restaurante.com / 123456
- **Cocina**: cocina@restaurante.com / 123456

⚠️ **IMPORTANTE**: Cambiar todas las contraseñas después del primer acceso.

---

## 📋 Checklist de Instalación

- [ ] Servidor web instalado (Apache/Nginx)
- [ ] PHP 8.0+ instalado
- [ ] MySQL 8.0+ instalado
- [ ] Base de datos creada
- [ ] Schema importado
- [ ] Credenciales configuradas en `config/database.php`
- [ ] Permisos de archivos configurados
- [ ] Sistema accesible en navegador
- [ ] Login exitoso
- [ ] Contraseña de admin cambiada

---

## 🎯 Primeros Pasos Después de Instalar

### 1. Cambiar Contraseña del Administrador
```
1. Login como admin
2. Ir a "Usuarios" en el menú
3. Editar usuario "Administrador"
4. Cambiar contraseña
5. Guardar
```

### 2. Crear Categorías
```
1. Ir a "Categorías"
2. Clic en "+ Nueva Categoría"
3. Agregar: Carnes, Verduras, Lácteos, etc.
```

### 3. Crear Proveedores
```
1. Ir a "Proveedores"
2. Clic en "+ Nuevo Proveedor"
3. Completar datos de contacto
```

### 4. Agregar Productos
```
1. Ir a "Productos"
2. Clic en "+ Nuevo Producto"
3. Completar formulario
4. Asignar categoría y proveedor
```

### 5. Registrar Stock Inicial
```
1. Ir a "Movimientos"
2. Clic en "+ Registrar Movimiento"
3. Seleccionar producto
4. Tipo: "Entrada - Compra"
5. Ingresar cantidad y costo
6. Motivo: "Stock inicial"
```

### 6. Crear Platillos
```
1. Ir a "Platillos"
2. Clic en "+ Nuevo Platillo"
3. Completar datos del platillo
4. Guardar
5. Clic en "Ver Receta"
6. Agregar ingredientes con cantidades
```

### 7. Probar una Venta
```
1. Ir a "Platillos"
2. Seleccionar un platillo
3. Clic en "Vender"
4. Ingresar cantidad de porciones
5. Confirmar
6. Verificar que el stock se descontó
```

---

## 🐛 Solución Rápida de Problemas

### Error: "No se puede conectar a la base de datos"
```
✅ Verificar que MySQL esté corriendo
✅ Verificar credenciales en config/database.php
✅ Verificar que la base de datos exista
```

### Error: "Call to undefined function PDO"
```bash
# Instalar extensión PDO
sudo apt install php8.1-mysql  # Linux
# O habilitar en php.ini (Windows)
extension=pdo_mysql
```

### Error 500 - Internal Server Error
```
✅ Verificar permisos de archivos (755)
✅ Verificar logs de Apache
✅ Habilitar display_errors temporalmente
```

### Página en blanco
```php
// Editar config/config.php temporalmente
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Alertas no se generan
```sql
-- Habilitar eventos en MySQL
SET GLOBAL event_scheduler = ON;
```

---

## 📱 Acceso desde Otros Dispositivos

### En la misma red local

```bash
# 1. Obtener IP del servidor
# Windows
ipconfig

# Linux/Mac
ifconfig

# 2. Acceder desde otro dispositivo
http://192.168.X.X/gestion-inventario
```

---

## 🔧 Configuración Opcional

### Cambiar Zona Horaria
```php
// Editar config/config.php
date_default_timezone_set('America/Mexico_City');
```

### Cambiar URL Base
```php
// Editar config/config.php
define('BASE_URL', 'http://tu-dominio.com');
```

### Agregar Unidades de Medida
```php
// Editar config/config.php
define('UNIDADES_MEDIDA', [
    'kg' => 'Kilogramos',
    'tu_unidad' => 'Tu Descripción',
    // ...
]);
```

---

## 📚 Documentación Completa

Para más información, consulta:

- **README.md** - Documentación general
- **INSTALL.md** - Guía de instalación detallada
- **ARQUITECTURA.md** - Documentación técnica
- **RESUMEN_PROYECTO.md** - Resumen del proyecto

---

## 🎉 ¡Listo!

Tu sistema de inventario está funcionando. Ahora puedes:

✅ Gestionar productos  
✅ Registrar movimientos  
✅ Crear platillos  
✅ Vender platillos  
✅ Ver alertas  
✅ Generar reportes  

**¡Disfruta tu nuevo sistema de inventario!** 🚀

---

## 💡 Consejos

1. **Backup diario**: Configura backup automático de la BD
2. **Usuarios limitados**: Crea usuarios con roles específicos
3. **Stock mínimo**: Configura stock mínimo realista para cada producto
4. **Fechas de caducidad**: Mantén actualizadas las fechas
5. **Motivos claros**: Usa motivos descriptivos en movimientos
6. **Revisa alertas**: Revisa diariamente las alertas
7. **Reportes semanales**: Genera reportes semanales de consumo

---

**¿Necesitas ayuda?** Consulta la documentación o crea un issue en el repositorio.

