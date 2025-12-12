<?php
/**
 * Configuración general del sistema
 * Sistema de Inventario para Restaurante
 */

// Configuración de sesión
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Cambiar a 1 en producción con HTTPS
session_start();

// Zona horaria
date_default_timezone_set('America/Mexico_City');

// Configuración de errores (cambiar en producción)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Rutas del sistema
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', 'http://localhost/gestion-inventario');

// Configuración de la aplicación
define('APP_NAME', 'Sistema de Inventario');
define('APP_VERSION', '1.0.0');

// Roles del sistema
define('ROLES', [
    'administrador' => 'Administrador',
    'cocina' => 'Cocina',
    'almacen' => 'Almacén',
    'gerente' => 'Gerente'
]);

// Permisos por rol
define('PERMISOS', [
    'administrador' => ['*'], // Acceso total
    'gerente' => ['productos', 'movimientos', 'platillos', 'reportes', 'alertas'],
    'almacen' => ['productos', 'movimientos', 'alertas'],
    'cocina' => ['platillos', 'vender', 'alertas']
]);

// Tipos de movimientos
define('TIPOS_MOVIMIENTO', [
    'entrada_compra' => 'Compra',
    'entrada_devolucion' => 'Devolución',
    'salida_consumo' => 'Consumo en cocina',
    'salida_merma' => 'Merma',
    'salida_ajuste' => 'Ajuste de inventario',
    'salida_venta' => 'Venta de platillo'
]);

// Unidades de medida
define('UNIDADES_MEDIDA', [
    'kg' => 'Kilogramos',
    'g' => 'Gramos',
    'l' => 'Litros',
    'ml' => 'Mililitros',
    'unidad' => 'Unidades',
    'pza' => 'Piezas',
    'caja' => 'Cajas',
    'paquete' => 'Paquetes'
]);

// Autoload de clases
spl_autoload_register(function ($class) {
    $directories = [
        BASE_PATH . '/models/',
        BASE_PATH . '/controllers/',
        BASE_PATH . '/helpers/'
    ];
    
    foreach ($directories as $directory) {
        $file = $directory . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Incluir base de datos
require_once BASE_PATH . '/config/database.php';

/**
 * Función helper para redireccionar
 */
function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit;
}

/**
 * Función helper para sanitizar entrada
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Función helper para validar sesión
 */
function requireLogin() {
    if (!isset($_SESSION['usuario_id'])) {
        redirect('/login.php');
    }
}

/**
 * Función helper para verificar permisos
 */
function hasPermission($modulo) {
    if (!isset($_SESSION['rol'])) {
        return false;
    }
    
    $rol = $_SESSION['rol'];
    
    // Administrador tiene acceso total
    if ($rol === 'administrador') {
        return true;
    }
    
    // Verificar permisos específicos
    if (isset(PERMISOS[$rol])) {
        return in_array($modulo, PERMISOS[$rol]);
    }
    
    return false;
}

/**
 * Función helper para formatear moneda
 */
function formatMoney($amount) {
    return '$' . number_format($amount, 2, '.', ',');
}

/**
 * Función helper para formatear fecha
 */
function formatDate($date) {
    return date('d/m/Y', strtotime($date));
}

/**
 * Función helper para formatear fecha y hora
 */
function formatDateTime($datetime) {
    return date('d/m/Y H:i', strtotime($datetime));
}

