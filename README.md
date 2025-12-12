# Sistema de Inventario para Restaurante

Sistema completo de gestión de inventario diseñado específicamente para restaurantes, con control de productos, movimientos, recetas, alertas automáticas y reportes.

## 🎯 Características Principales

### ✅ Gestión de Productos
- CRUD completo de productos e insumos
- Campos: nombre, categoría, unidad de medida, stock actual, stock mínimo, costo unitario, proveedor, fecha de caducidad
- Validaciones en frontend y backend
- Búsqueda y filtros avanzados

### 📊 Movimientos de Inventario
- **Entradas**: Compras, devoluciones
- **Salidas**: Consumo en cocina, mermas, ajustes, ventas
- Registro obligatorio de: tipo, cantidad, fecha, usuario y motivo
- **El stock se calcula ÚNICAMENTE a partir de movimientos** (integridad garantizada)
- Validación automática de stock disponible

### 🍽️ Recetas y Platillos
- CRUD de platillos del menú
- Asociación de ingredientes con cantidades exactas
- Descuento automático de ingredientes al registrar ventas
- Validación de stock antes de permitir ventas
- Prevención de ventas sin stock suficiente

### 🔔 Alertas Automáticas
- Stock bajo (cuando alcanza el mínimo configurado)
- Producto agotado
- Producto próximo a caducar (7 días)
- Producto caducado
- Sistema de notificaciones en tiempo real

### 👥 Usuarios y Roles
- **Administrador**: Acceso total al sistema
- **Gerente**: Productos, movimientos, platillos, reportes, alertas
- **Almacén**: Productos, movimientos, alertas
- **Cocina**: Platillos, ventas, alertas
- Control de permisos por módulo

### 📈 Reportes
- Consumo por rango de fechas
- Productos más utilizados (Top 10)
- Detalle de mermas
- Costo total del inventario
- Resumen por tipo de movimiento

## 🛠️ Stack Tecnológico

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Backend**: PHP 8+
- **Base de Datos**: MySQL 8+
- **Arquitectura**: MVC (Model-View-Controller)

## 📁 Estructura del Proyecto

```
gestion-inventario/
├── api/                          # Endpoints API
│   ├── get_receta.php
│   └── verificar_stock_platillo.php
├── assets/                       # Recursos estáticos
│   ├── css/
│   │   └── style.css            # Estilos principales
│   └── js/
│       └── main.js              # JavaScript principal
├── config/                       # Configuración
│   ├── config.php               # Configuración general
│   └── database.php             # Conexión a BD
├── database/                     # Base de datos
│   └── schema.sql               # Script de creación
├── models/                       # Modelos (Capa de datos)
│   ├── Model.php                # Modelo base
│   ├── Usuario.php
│   ├── Producto.php
│   ├── Movimiento.php
│   ├── Platillo.php
│   ├── Categoria.php
│   ├── Proveedor.php
│   └── Alerta.php
├── views/                        # Vistas parciales
│   ├── header.php
│   └── footer.php
├── index.php                     # Dashboard
├── login.php                     # Inicio de sesión
├── logout.php                    # Cerrar sesión
├── productos.php                 # Gestión de productos
├── movimientos.php               # Movimientos de inventario
├── platillos.php                 # Platillos y ventas
├── alertas.php                   # Sistema de alertas
├── reportes.php                  # Reportes
├── categorias.php                # Gestión de categorías
├── proveedores.php               # Gestión de proveedores
└── README.md                     # Este archivo
```

## 🚀 Instalación

### Requisitos Previos

- PHP 8.0 o superior
- MySQL 8.0 o superior
- Servidor web (Apache/Nginx)
- Extensiones PHP: PDO, pdo_mysql

### Paso 1: Clonar o descargar el proyecto

```bash
git clone <url-del-repositorio>
cd gestion-inventario
```

### Paso 2: Configurar la base de datos

1. Crear la base de datos:

```bash
mysql -u root -p < database/schema.sql
```

O manualmente:
- Abrir phpMyAdmin o cliente MySQL
- Importar el archivo `database/schema.sql`

2. Configurar credenciales en `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'inventario_restaurante');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');
```

### Paso 3: Configurar el servidor web

#### Apache (.htaccess ya incluido)

Asegúrate de que `mod_rewrite` esté habilitado.

#### Nginx

```nginx
server {
    listen 80;
    server_name tu-dominio.com;
    root /ruta/al/proyecto/gestion-inventario;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
    }
}
```

### Paso 4: Configurar permisos

```bash
chmod -R 755 .
chmod -R 777 assets/  # Si se suben archivos
```

### Paso 5: Acceder al sistema

1. Abrir en navegador: `http://localhost/gestion-inventario`
2. Credenciales por defecto:
   - **Email**: admin@restaurante.com
   - **Password**: admin123

⚠️ **IMPORTANTE**: Cambiar la contraseña del administrador después del primer acceso.

## 📖 Uso del Sistema

### 1. Gestión de Productos

1. Ir a **Productos** en el menú
2. Clic en **+ Nuevo Producto**
3. Completar formulario:
   - Nombre del producto
   - Categoría
   - Unidad de medida
   - Stock mínimo (para alertas)
   - Costo unitario
   - Proveedor (opcional)
   - Fecha de caducidad (opcional)
4. Guardar

### 2. Registrar Movimientos

1. Ir a **Movimientos**
2. Clic en **+ Registrar Movimiento**
3. Seleccionar:
   - Producto
   - Tipo de movimiento (entrada/salida)
   - Cantidad
   - Costo unitario
   - Motivo detallado
4. El sistema valida automáticamente el stock disponible
5. Guardar

### 3. Crear Platillos y Recetas

1. Ir a **Platillos**
2. Clic en **+ Nuevo Platillo**
3. Ingresar nombre, descripción, precio y porciones
4. Guardar
5. Clic en **Ver Receta**
6. Agregar ingredientes con cantidades exactas
7. El sistema calculará automáticamente si hay stock suficiente

### 4. Vender Platillos

1. Ir a **Platillos**
2. Seleccionar platillo
3. Clic en **Vender**
4. Ingresar cantidad de porciones
5. El sistema verifica stock automáticamente
6. Si hay stock suficiente, confirmar venta
7. Los ingredientes se descontarán automáticamente del inventario

### 5. Consultar Reportes

1. Ir a **Reportes**
2. Seleccionar rango de fechas
3. Ver:
   - Valor total del inventario
   - Mermas del período
   - Productos más consumidos
   - Resumen por tipo de movimiento

## 🔐 Seguridad

### Implementaciones de Seguridad

✅ **Prepared Statements**: Todas las consultas SQL usan PDO con parámetros preparados
✅ **Sanitización**: Función `sanitize()` para limpiar inputs
✅ **Validación**: Validaciones en frontend y backend
✅ **Sesiones seguras**: Configuración de cookies HTTP-only
✅ **Control de acceso**: Sistema de roles y permisos
✅ **Passwords**: Hash con bcrypt (PASSWORD_BCRYPT)

### Recomendaciones para Producción

1. **Cambiar credenciales de BD**
2. **Habilitar HTTPS**
3. **Configurar `session.cookie_secure = 1`**
4. **Deshabilitar `display_errors`**
5. **Configurar logs de errores**
6. **Backup automático de BD**
7. **Actualizar contraseñas por defecto**

## 🗄️ Base de Datos

### Diseño Normalizado

El sistema usa una base de datos normalizada con las siguientes tablas principales:

- **usuarios**: Gestión de usuarios y autenticación
- **categorias**: Clasificación de productos
- **proveedores**: Información de proveedores
- **productos**: Catálogo de productos e insumos
- **movimientos**: Registro de entradas y salidas (CRÍTICO para cálculo de stock)
- **platillos**: Menú del restaurante
- **receta_detalle**: Ingredientes de cada platillo
- **alertas**: Sistema de notificaciones

### Vistas

- **stock_actual**: Calcula stock en tiempo real desde movimientos
- **productos_alerta**: Productos con stock bajo o agotado
- **productos_por_caducar**: Productos próximos a caducar

### Procedimientos Almacenados

- **registrar_movimiento**: Valida y registra movimientos con control de stock
- **vender_platillo**: Procesa venta y descuenta ingredientes automáticamente

### Triggers

- **generar_alertas_stock**: Crea alertas automáticas después de cada movimiento

### Eventos

- **verificar_productos_caducar**: Ejecuta diariamente para detectar productos por caducar

## 🔄 Lógica de Inventario

### Principio Fundamental

**El stock NUNCA se almacena directamente. Se calcula en tiempo real sumando todos los movimientos.**

```sql
Stock Actual = SUM(movimientos.cantidad) WHERE producto_id = X
```

### Ventajas de este Enfoque

✅ **Trazabilidad completa**: Historial de cada cambio
✅ **Auditoría**: Imposible modificar stock sin dejar rastro
✅ **Integridad**: No hay inconsistencias entre stock y movimientos
✅ **Reportes precisos**: Datos exactos para análisis

### Tipos de Movimientos

**Entradas** (cantidad positiva):
- `entrada_compra`: Compra a proveedor
- `entrada_devolucion`: Devolución de cocina

**Salidas** (cantidad negativa):
- `salida_consumo`: Uso en cocina
- `salida_merma`: Producto dañado/vencido
- `salida_ajuste`: Corrección de inventario
- `salida_venta`: Venta de platillo (automático)

## 🎨 Personalización

### Cambiar colores

Editar `assets/css/style.css`:

```css
:root {
    --primary-color: #2563eb;  /* Color principal */
    --success-color: #10b981;  /* Color de éxito */
    --danger-color: #ef4444;   /* Color de peligro */
    /* ... */
}
```

### Agregar unidades de medida

Editar `config/config.php`:

```php
define('UNIDADES_MEDIDA', [
    'kg' => 'Kilogramos',
    'tu_unidad' => 'Tu Descripción',
    // ...
]);
```

## 🐛 Solución de Problemas

### Error de conexión a BD

```
Error al conectar con la base de datos
```

**Solución**: Verificar credenciales en `config/database.php`

### Stock insuficiente

```
Stock insuficiente para realizar esta operación
```

**Solución**: Registrar entrada de producto antes de la salida

### Alertas no se generan

**Solución**: Verificar que el evento MySQL esté activo:

```sql
SET GLOBAL event_scheduler = ON;
```

## 📊 Mejoras Futuras Sugeridas

### Corto Plazo
- [ ] Exportar reportes a PDF/Excel
- [ ] Gráficas de consumo
- [ ] Notificaciones por email
- [ ] Código de barras para productos
- [ ] App móvil para registro rápido

### Mediano Plazo
- [ ] Integración con punto de venta (POS)
- [ ] Predicción de demanda con IA
- [ ] Multi-sucursal
- [ ] API REST para integraciones
- [ ] Dashboard en tiempo real con WebSockets

### Largo Plazo
- [ ] Sistema de compras automáticas
- [ ] Integración con proveedores
- [ ] Análisis de rentabilidad por platillo
- [ ] Optimización de recetas por costo
- [ ] Sistema de pedidos en línea

## 📝 Licencia

Este proyecto es de código abierto y está disponible bajo la licencia MIT.

## 👨‍💻 Soporte

Para reportar bugs o solicitar funcionalidades, crear un issue en el repositorio.

---

**Desarrollado con ❤️ para la industria restaurantera**

