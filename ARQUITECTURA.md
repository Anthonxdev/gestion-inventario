# Arquitectura del Sistema de Inventario

## 📐 Patrón de Diseño: MVC (Model-View-Controller)

El sistema implementa una arquitectura MVC limpia y escalable:

```
┌─────────────────────────────────────────────────────────┐
│                      NAVEGADOR                          │
│                    (Cliente Web)                        │
└────────────────────┬────────────────────────────────────┘
                     │ HTTP Request
                     ▼
┌─────────────────────────────────────────────────────────┐
│                  SERVIDOR WEB                           │
│              (Apache / Nginx)                           │
└────────────────────┬────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────┐
│                   CONTROLADOR                           │
│  (Archivos PHP principales: productos.php, etc.)       │
│                                                         │
│  • Recibe peticiones HTTP                              │
│  • Valida datos de entrada                             │
│  • Invoca modelos                                       │
│  • Prepara datos para vistas                           │
└────────────┬───────────────────────┬────────────────────┘
             │                       │
             ▼                       ▼
┌────────────────────────┐  ┌──────────────────────────┐
│       MODELO           │  │        VISTA             │
│   (models/*.php)       │  │   (views/*.php)          │
│                        │  │                          │
│ • Lógica de negocio    │  │ • Presentación HTML      │
│ • Acceso a datos       │  │ • CSS/JavaScript         │
│ • Validaciones         │  │ • Interfaz de usuario    │
└────────┬───────────────┘  └──────────────────────────┘
         │
         ▼
┌─────────────────────────────────────────────────────────┐
│                  BASE DE DATOS                          │
│                    (MySQL 8+)                           │
│                                                         │
│  • Tablas normalizadas                                  │
│  • Vistas calculadas                                    │
│  • Procedimientos almacenados                           │
│  • Triggers automáticos                                 │
│  • Eventos programados                                  │
└─────────────────────────────────────────────────────────┘
```

## 🏗️ Estructura de Capas

### 1. Capa de Presentación (Views)

**Responsabilidad**: Interfaz de usuario

**Componentes**:
- `views/header.php`: Navegación y estructura común
- `views/footer.php`: Cierre de estructura y scripts
- `assets/css/style.css`: Estilos visuales
- `assets/js/main.js`: Funcionalidad JavaScript

**Características**:
- HTML5 semántico
- CSS3 con variables personalizables
- JavaScript vanilla (sin dependencias)
- Responsive design
- Validación en cliente

### 2. Capa de Lógica de Negocio (Controllers)

**Responsabilidad**: Orquestación y control de flujo

**Archivos principales**:
- `index.php`: Dashboard
- `productos.php`: Gestión de productos
- `movimientos.php`: Registro de movimientos
- `platillos.php`: Gestión de platillos y ventas
- `alertas.php`: Sistema de notificaciones
- `reportes.php`: Generación de reportes

**Flujo típico**:
```php
1. Validar sesión (requireLogin())
2. Verificar permisos (hasPermission())
3. Procesar POST (si existe)
4. Instanciar modelos necesarios
5. Obtener datos
6. Incluir vista con datos
```

### 3. Capa de Acceso a Datos (Models)

**Responsabilidad**: Interacción con base de datos

**Jerarquía**:
```
Model.php (Clase base abstracta)
├── Usuario.php
├── Producto.php
├── Movimiento.php
├── Platillo.php
├── Categoria.php
├── Proveedor.php
└── Alerta.php
```

**Patrón Active Record**:
Cada modelo representa una tabla y encapsula la lógica de acceso a datos.

**Métodos comunes** (heredados de Model.php):
- `getAll()`: Obtener todos los registros
- `getById($id)`: Obtener por ID
- `create($data)`: Crear registro
- `update($id, $data)`: Actualizar registro
- `delete($id)`: Eliminar (soft delete si aplica)
- `count($conditions)`: Contar registros

### 4. Capa de Datos (Database)

**Responsabilidad**: Persistencia y lógica de datos

**Componentes**:

#### Tablas Principales
- `usuarios`: Autenticación y autorización
- `productos`: Catálogo de insumos
- `movimientos`: **TABLA CRÍTICA** - Fuente única de verdad para stock
- `platillos`: Menú del restaurante
- `receta_detalle`: Ingredientes de platillos

#### Vistas Calculadas
```sql
stock_actual
├── Calcula stock en tiempo real
├── Suma movimientos por producto
└── Base para alertas

productos_alerta
├── Filtra productos con stock bajo
└── Usado en dashboard

productos_por_caducar
├── Detecta productos próximos a vencer
└── Rango configurable (7 días)
```

#### Procedimientos Almacenados

**registrar_movimiento()**
```sql
Propósito: Registrar movimiento con validación de stock
Parámetros:
  - producto_id
  - tipo (entrada/salida)
  - cantidad
  - costo_unitario
  - motivo
  - usuario_id
  - platillo_id (opcional)

Lógica:
1. Iniciar transacción
2. Calcular stock actual
3. Validar stock suficiente (salidas)
4. Insertar movimiento
5. Commit o Rollback
```

**vender_platillo()**
```sql
Propósito: Procesar venta y descontar ingredientes
Parámetros:
  - platillo_id
  - cantidad_porciones
  - usuario_id

Lógica:
1. Iniciar transacción
2. Verificar stock de TODOS los ingredientes
3. Si hay stock suficiente:
   - Descontar cada ingrediente
   - Registrar movimientos tipo 'salida_venta'
4. Si falta stock:
   - Rollback
   - Lanzar excepción con detalle
5. Commit
```

#### Triggers

**generar_alertas_stock**
```sql
Evento: AFTER INSERT ON movimientos
Propósito: Crear alertas automáticas

Lógica:
1. Calcular stock actual del producto
2. Eliminar alertas antiguas del mismo tipo
3. Si stock <= 0: Crear alerta 'stock_agotado'
4. Si stock <= stock_minimo: Crear alerta 'stock_bajo'
```

#### Eventos Programados

**verificar_productos_caducar**
```sql
Frecuencia: Diario (1 AM)
Propósito: Detectar productos por caducar

Lógica:
1. Limpiar alertas antiguas de caducidad
2. Buscar productos caducados con stock > 0
3. Crear alertas 'producto_caducado'
4. Buscar productos que caducan en 7 días
5. Crear alertas 'producto_por_caducar'
```

## 🔐 Seguridad

### Autenticación

```php
// Flujo de autenticación
Usuario ingresa credenciales
    ↓
Validación de formato
    ↓
Consulta a BD con prepared statement
    ↓
Verificación de password con password_verify()
    ↓
Creación de sesión segura
    ↓
Almacenamiento de datos en $_SESSION
```

### Autorización

**Sistema de Roles y Permisos**:

```php
ROLES = [
    'administrador' => ['*'],  // Acceso total
    'gerente' => ['productos', 'movimientos', 'platillos', 'reportes', 'alertas'],
    'almacen' => ['productos', 'movimientos', 'alertas'],
    'cocina' => ['platillos', 'vender', 'alertas']
]

// Verificación en cada página
if (!hasPermission('productos')) {
    die('Acceso denegado');
}
```

### Protección contra Ataques

**SQL Injection**:
```php
// ❌ NUNCA hacer esto
$sql = "SELECT * FROM usuarios WHERE email = '$email'";

// ✅ SIEMPRE usar prepared statements
$stmt = $db->prepare("SELECT * FROM usuarios WHERE email = :email");
$stmt->bindValue(':email', $email);
```

**XSS (Cross-Site Scripting)**:
```php
// Sanitización de salida
echo htmlspecialchars($data, ENT_QUOTES, 'UTF-8');

// Función helper
echo sanitize($userInput);
```

**CSRF (Cross-Site Request Forgery)**:
```php
// Validación de origen
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Procesar solo POST del mismo origen
}
```

## 📊 Flujo de Datos Críticos

### Cálculo de Stock

```
┌─────────────────────────────────────────────────┐
│  PRINCIPIO FUNDAMENTAL:                         │
│  Stock = SUM(movimientos.cantidad)              │
│  NUNCA se almacena directamente                 │
└─────────────────────────────────────────────────┘

Ventajas:
✅ Trazabilidad completa
✅ Auditoría total
✅ Imposible manipular sin rastro
✅ Reportes precisos
✅ Integridad garantizada

Flujo:
1. Usuario registra movimiento
2. Procedimiento almacenado valida
3. Se inserta en tabla movimientos
4. Trigger genera alertas si aplica
5. Vista stock_actual recalcula automáticamente
```

### Venta de Platillos

```
Usuario solicita vender platillo
    ↓
Frontend verifica stock (API)
    ↓
Muestra ingredientes faltantes (si aplica)
    ↓
Usuario confirma venta
    ↓
Backend ejecuta vender_platillo()
    ↓
Procedimiento verifica stock de TODOS los ingredientes
    ↓
Si OK: Descuenta ingredientes uno por uno
    ↓
Registra movimientos tipo 'salida_venta'
    ↓
Commit de transacción
    ↓
Stock actualizado automáticamente
```

## 🔄 Patrón Singleton para Conexión

```php
class Database {
    private static $instance = null;
    
    private function __construct() {
        // Conexión PDO
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    // Prevenir clonación y deserialización
    private function __clone() {}
    public function __wakeup() {}
}

// Uso
$db = Database::getInstance()->getConnection();
```

**Ventajas**:
- Una sola conexión por request
- Ahorro de recursos
- Consistencia en transacciones

## 📈 Escalabilidad

### Optimizaciones Implementadas

1. **Índices en BD**:
   - Claves primarias
   - Claves foráneas
   - Índices compuestos para consultas frecuentes

2. **Vistas Materializadas** (simuladas):
   - `stock_actual` se calcula en tiempo real
   - Posibilidad de cachear en Redis (futuro)

3. **Paginación**:
   - Límites en consultas (LIMIT)
   - Preparado para paginación frontend

### Mejoras Futuras

1. **Cache**:
   - Redis para stock_actual
   - Memcached para sesiones

2. **Queue System**:
   - RabbitMQ para procesos pesados
   - Generación de reportes en background

3. **Microservicios**:
   - API REST independiente
   - Servicio de notificaciones separado

## 🧪 Testing

### Estrategia de Pruebas

```
Unit Tests (Modelos)
├── Test de CRUD básico
├── Test de validaciones
└── Test de métodos específicos

Integration Tests (Procedimientos)
├── Test de registrar_movimiento
├── Test de vender_platillo
└── Test de triggers

E2E Tests (Flujos completos)
├── Test de venta completa
├── Test de generación de alertas
└── Test de reportes
```

## 📝 Convenciones de Código

### PHP
- PSR-12 para estilo de código
- Nombres descriptivos en español
- Comentarios en español
- DocBlocks para funciones públicas

### SQL
- Nombres de tablas en plural
- Nombres de columnas en snake_case
- Comentarios explicativos en DDL

### JavaScript
- camelCase para variables
- PascalCase para clases
- Comentarios en español

---

**Documento de Arquitectura v1.0**
*Sistema de Inventario para Restaurante*

