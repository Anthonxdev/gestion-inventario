-- ============================================
-- SISTEMA DE INVENTARIO PARA RESTAURANTE
-- Base de datos MySQL 8+
-- ============================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS inventario_restaurante 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE inventario_restaurante;

-- ============================================
-- TABLA: usuarios
-- Gestión de usuarios del sistema con roles
-- ============================================
CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('administrador', 'cocina', 'almacen', 'gerente') NOT NULL DEFAULT 'cocina',
    activo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_rol (rol),
    INDEX idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: categorias
-- Clasificación de productos
-- ============================================
CREATE TABLE categorias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    activo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre),
    INDEX idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: proveedores
-- Gestión de proveedores
-- ============================================
CREATE TABLE proveedores (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    contacto VARCHAR(100),
    telefono VARCHAR(20),
    email VARCHAR(100),
    direccion TEXT,
    activo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre),
    INDEX idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: productos
-- Catálogo de productos e insumos
-- ============================================
CREATE TABLE productos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    categoria_id INT UNSIGNED NOT NULL,
    unidad_medida VARCHAR(20) NOT NULL COMMENT 'kg, litros, unidades, etc.',
    stock_minimo DECIMAL(10,3) NOT NULL DEFAULT 0,
    costo_unitario DECIMAL(10,2) NOT NULL DEFAULT 0,
    proveedor_id INT UNSIGNED,
    fecha_caducidad DATE NULL,
    activo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT,
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id) ON DELETE SET NULL,
    INDEX idx_nombre (nombre),
    INDEX idx_categoria (categoria_id),
    INDEX idx_proveedor (proveedor_id),
    INDEX idx_activo (activo),
    INDEX idx_fecha_caducidad (fecha_caducidad)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: movimientos
-- Registro de entradas y salidas de inventario
-- CRÍTICO: El stock se calcula SOLO desde aquí
-- ============================================
CREATE TABLE movimientos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    producto_id INT UNSIGNED NOT NULL,
    tipo ENUM('entrada_compra', 'entrada_devolucion', 'salida_consumo', 'salida_merma', 'salida_ajuste', 'salida_venta') NOT NULL,
    cantidad DECIMAL(10,3) NOT NULL COMMENT 'Positivo para entradas, negativo para salidas',
    costo_unitario DECIMAL(10,2) NOT NULL DEFAULT 0,
    motivo TEXT NOT NULL,
    usuario_id INT UNSIGNED NOT NULL,
    platillo_id INT UNSIGNED NULL COMMENT 'Si es salida por venta de platillo',
    fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE RESTRICT,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE RESTRICT,
    INDEX idx_producto (producto_id),
    INDEX idx_tipo (tipo),
    INDEX idx_fecha (fecha),
    INDEX idx_usuario (usuario_id),
    INDEX idx_platillo (platillo_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: platillos
-- Catálogo de platillos del menú
-- ============================================
CREATE TABLE platillos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio_venta DECIMAL(10,2) NOT NULL DEFAULT 0,
    porciones INT UNSIGNED DEFAULT 1 COMMENT 'Número de porciones que rinde',
    activo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre),
    INDEX idx_activo (activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: receta_detalle
-- Ingredientes necesarios para cada platillo
-- ============================================
CREATE TABLE receta_detalle (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    platillo_id INT UNSIGNED NOT NULL,
    producto_id INT UNSIGNED NOT NULL,
    cantidad_necesaria DECIMAL(10,3) NOT NULL COMMENT 'Cantidad por porción',
    unidad VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (platillo_id) REFERENCES platillos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE RESTRICT,
    UNIQUE KEY unique_platillo_producto (platillo_id, producto_id),
    INDEX idx_platillo (platillo_id),
    INDEX idx_producto (producto_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: alertas
-- Sistema de notificaciones automáticas
-- ============================================
CREATE TABLE alertas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('stock_bajo', 'stock_agotado', 'producto_caducado', 'producto_por_caducar') NOT NULL,
    producto_id INT UNSIGNED NOT NULL,
    mensaje TEXT NOT NULL,
    leida BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
    INDEX idx_tipo (tipo),
    INDEX idx_producto (producto_id),
    INDEX idx_leida (leida),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- VISTA: stock_actual
-- Calcula el stock actual de cada producto
-- basado ÚNICAMENTE en movimientos
-- ============================================
CREATE OR REPLACE VIEW stock_actual AS
SELECT
    p.id AS producto_id,
    p.nombre,
    p.unidad_medida,
    p.stock_minimo,
    p.costo_unitario,
    COALESCE(SUM(m.cantidad), 0) AS stock_disponible,
    p.fecha_caducidad,
    p.activo
FROM productos p
LEFT JOIN movimientos m ON p.id = m.producto_id
WHERE p.activo = TRUE
GROUP BY p.id, p.nombre, p.unidad_medida, p.stock_minimo, p.costo_unitario, p.fecha_caducidad, p.activo;

-- ============================================
-- VISTA: productos_alerta
-- Productos con stock bajo o agotado
-- ============================================
CREATE OR REPLACE VIEW productos_alerta AS
SELECT
    sa.*,
    CASE
        WHEN sa.stock_disponible <= 0 THEN 'agotado'
        WHEN sa.stock_disponible <= sa.stock_minimo THEN 'stock_bajo'
        ELSE 'normal'
    END AS estado_stock
FROM stock_actual sa
WHERE sa.stock_disponible <= sa.stock_minimo;

-- ============================================
-- VISTA: productos_por_caducar
-- Productos que caducan en los próximos 7 días
-- ============================================
CREATE OR REPLACE VIEW productos_por_caducar AS
SELECT
    p.id,
    p.nombre,
    p.fecha_caducidad,
    DATEDIFF(p.fecha_caducidad, CURDATE()) AS dias_restantes,
    sa.stock_disponible
FROM productos p
INNER JOIN stock_actual sa ON p.id = sa.producto_id
WHERE p.fecha_caducidad IS NOT NULL
  AND p.fecha_caducidad BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
  AND sa.stock_disponible > 0
  AND p.activo = TRUE;

-- ============================================
-- PROCEDIMIENTO: registrar_movimiento
-- Registra un movimiento y valida stock
-- ============================================
DELIMITER //

CREATE PROCEDURE registrar_movimiento(
    IN p_producto_id INT UNSIGNED,
    IN p_tipo VARCHAR(50),
    IN p_cantidad DECIMAL(10,3),
    IN p_costo_unitario DECIMAL(10,2),
    IN p_motivo TEXT,
    IN p_usuario_id INT UNSIGNED,
    IN p_platillo_id INT UNSIGNED
)
BEGIN
    DECLARE v_stock_actual DECIMAL(10,3);
    DECLARE v_cantidad_final DECIMAL(10,3);

    -- Iniciar transacción
    START TRANSACTION;

    -- Obtener stock actual
    SELECT COALESCE(SUM(cantidad), 0) INTO v_stock_actual
    FROM movimientos
    WHERE producto_id = p_producto_id;

    -- Determinar cantidad según tipo de movimiento
    IF p_tipo IN ('entrada_compra', 'entrada_devolucion') THEN
        SET v_cantidad_final = ABS(p_cantidad);
    ELSE
        SET v_cantidad_final = -ABS(p_cantidad);
    END IF;

    -- Validar que no quede stock negativo
    IF (v_stock_actual + v_cantidad_final) < 0 THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Stock insuficiente para realizar esta operación';
    END IF;

    -- Insertar movimiento
    INSERT INTO movimientos (
        producto_id, tipo, cantidad, costo_unitario,
        motivo, usuario_id, platillo_id, fecha
    ) VALUES (
        p_producto_id, p_tipo, v_cantidad_final, p_costo_unitario,
        p_motivo, p_usuario_id, p_platillo_id, NOW()
    );

    COMMIT;
END //

DELIMITER ;

-- ============================================
-- PROCEDIMIENTO: vender_platillo
-- Registra venta y descuenta ingredientes
-- ============================================
DELIMITER //

CREATE PROCEDURE vender_platillo(
    IN p_platillo_id INT UNSIGNED,
    IN p_cantidad_porciones INT,
    IN p_usuario_id INT UNSIGNED
)
BEGIN
    DECLARE v_producto_id INT UNSIGNED;
    DECLARE v_cantidad_necesaria DECIMAL(10,3);
    DECLARE v_stock_disponible DECIMAL(10,3);
    DECLARE v_nombre_producto VARCHAR(150);
    DECLARE done INT DEFAULT FALSE;

    -- Cursor para recorrer ingredientes
    DECLARE cur_ingredientes CURSOR FOR
        SELECT producto_id, cantidad_necesaria
        FROM receta_detalle
        WHERE platillo_id = p_platillo_id;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

    START TRANSACTION;

    -- Validar que el platillo existe y está activo
    IF NOT EXISTS (SELECT 1 FROM platillos WHERE id = p_platillo_id AND activo = TRUE) THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Platillo no encontrado o inactivo';
    END IF;

    -- Verificar stock de todos los ingredientes ANTES de descontar
    OPEN cur_ingredientes;

    check_loop: LOOP
        FETCH cur_ingredientes INTO v_producto_id, v_cantidad_necesaria;
        IF done THEN
            LEAVE check_loop;
        END IF;

        -- Obtener stock actual del producto
        SELECT COALESCE(SUM(cantidad), 0) INTO v_stock_disponible
        FROM movimientos
        WHERE producto_id = v_producto_id;

        -- Validar stock suficiente
        IF v_stock_disponible < (v_cantidad_necesaria * p_cantidad_porciones) THEN
            SELECT nombre INTO v_nombre_producto FROM productos WHERE id = v_producto_id;
            ROLLBACK;
            SET @error_msg = CONCAT('Stock insuficiente de: ', v_nombre_producto);
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = @error_msg;
        END IF;
    END LOOP;

    CLOSE cur_ingredientes;

    -- Si llegamos aquí, hay stock suficiente. Descontar ingredientes
    SET done = FALSE;
    OPEN cur_ingredientes;

    descuento_loop: LOOP
        FETCH cur_ingredientes INTO v_producto_id, v_cantidad_necesaria;
        IF done THEN
            LEAVE descuento_loop;
        END IF;

        -- Registrar salida por venta
        INSERT INTO movimientos (
            producto_id, tipo, cantidad, costo_unitario,
            motivo, usuario_id, platillo_id, fecha
        )
        SELECT
            v_producto_id,
            'salida_venta',
            -(v_cantidad_necesaria * p_cantidad_porciones),
            costo_unitario,
            CONCAT('Venta de platillo: ', (SELECT nombre FROM platillos WHERE id = p_platillo_id)),
            p_usuario_id,
            p_platillo_id,
            NOW()
        FROM productos
        WHERE id = v_producto_id;
    END LOOP;

    CLOSE cur_ingredientes;

    COMMIT;
END //

DELIMITER ;

-- ============================================
-- TRIGGER: generar_alertas_stock
-- Genera alertas automáticas después de movimientos
-- ============================================
DELIMITER //

CREATE TRIGGER generar_alertas_stock AFTER INSERT ON movimientos
FOR EACH ROW
BEGIN
    DECLARE v_stock_actual DECIMAL(10,3);
    DECLARE v_stock_minimo DECIMAL(10,3);
    DECLARE v_nombre_producto VARCHAR(150);

    -- Calcular stock actual
    SELECT COALESCE(SUM(cantidad), 0) INTO v_stock_actual
    FROM movimientos
    WHERE producto_id = NEW.producto_id;

    -- Obtener datos del producto
    SELECT stock_minimo, nombre INTO v_stock_minimo, v_nombre_producto
    FROM productos
    WHERE id = NEW.producto_id;

    -- Eliminar alertas antiguas del mismo tipo para este producto
    DELETE FROM alertas
    WHERE producto_id = NEW.producto_id
      AND tipo IN ('stock_bajo', 'stock_agotado');

    -- Generar alerta si stock agotado
    IF v_stock_actual <= 0 THEN
        INSERT INTO alertas (tipo, producto_id, mensaje)
        VALUES ('stock_agotado', NEW.producto_id,
                CONCAT('AGOTADO: ', v_nombre_producto, ' - Stock: 0'));

    -- Generar alerta si stock bajo
    ELSEIF v_stock_actual <= v_stock_minimo THEN
        INSERT INTO alertas (tipo, producto_id, mensaje)
        VALUES ('stock_bajo', NEW.producto_id,
                CONCAT('Stock bajo: ', v_nombre_producto, ' - Disponible: ', v_stock_actual, ' ',
                       (SELECT unidad_medida FROM productos WHERE id = NEW.producto_id)));
    END IF;
END //

DELIMITER ;

-- ============================================
-- EVENTO: verificar_productos_caducar
-- Ejecuta diariamente para detectar productos por caducar
-- ============================================
SET GLOBAL event_scheduler = ON;

DELIMITER //

CREATE EVENT IF NOT EXISTS verificar_productos_caducar
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_DATE + INTERVAL 1 DAY
DO
BEGIN
    -- Limpiar alertas antiguas de caducidad
    DELETE FROM alertas
    WHERE tipo IN ('producto_caducado', 'producto_por_caducar')
      AND created_at < DATE_SUB(NOW(), INTERVAL 1 DAY);

    -- Generar alertas para productos caducados
    INSERT INTO alertas (tipo, producto_id, mensaje)
    SELECT
        'producto_caducado',
        p.id,
        CONCAT('CADUCADO: ', p.nombre, ' - Fecha: ', p.fecha_caducidad)
    FROM productos p
    INNER JOIN stock_actual sa ON p.id = sa.producto_id
    WHERE p.fecha_caducidad < CURDATE()
      AND sa.stock_disponible > 0
      AND p.activo = TRUE
      AND NOT EXISTS (
          SELECT 1 FROM alertas a
          WHERE a.producto_id = p.id
            AND a.tipo = 'producto_caducado'
            AND DATE(a.created_at) = CURDATE()
      );

    -- Generar alertas para productos por caducar (próximos 7 días)
    INSERT INTO alertas (tipo, producto_id, mensaje)
    SELECT
        'producto_por_caducar',
        p.id,
        CONCAT('Caduca pronto: ', p.nombre, ' - Fecha: ', p.fecha_caducidad,
               ' (', DATEDIFF(p.fecha_caducidad, CURDATE()), ' días)')
    FROM productos p
    INNER JOIN stock_actual sa ON p.id = sa.producto_id
    WHERE p.fecha_caducidad BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
      AND sa.stock_disponible > 0
      AND p.activo = TRUE
      AND NOT EXISTS (
          SELECT 1 FROM alertas a
          WHERE a.producto_id = p.id
            AND a.tipo = 'producto_por_caducar'
            AND DATE(a.created_at) = CURDATE()
      );
END //

DELIMITER ;

-- ============================================
-- DATOS INICIALES
-- ============================================

-- Usuario administrador por defecto
-- Password: admin123 (hash bcrypt)
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Administrador', 'admin@restaurante.com', '$2y$10$fxlEv/8OS.EMsaXYWKI9searFF1k7fgkc2teuIB1q5KwSu.1E/K32', 'administrador');

-- Categorías básicas
INSERT INTO categorias (nombre, descripcion) VALUES
('Carnes', 'Carnes rojas, pollo, pescado'),
('Verduras', 'Verduras y hortalizas frescas'),
('Lácteos', 'Leche, quesos, cremas'),
('Granos', 'Arroz, pasta, legumbres'),
('Condimentos', 'Especias, salsas, aderezos'),
('Bebidas', 'Refrescos, jugos, agua'),
('Panadería', 'Pan, tortillas, harinas');

-- Proveedor ejemplo
INSERT INTO proveedores (nombre, contacto, telefono, email) VALUES
('Distribuidora Central', 'Juan Pérez', '555-1234', 'ventas@distribuidora.com'),
('Carnes Premium', 'María González', '555-5678', 'pedidos@carnespremium.com');

-- ============================================
-- ÍNDICES ADICIONALES PARA OPTIMIZACIÓN
-- ============================================

-- Índice compuesto para consultas de reportes
CREATE INDEX idx_movimientos_fecha_tipo ON movimientos(fecha, tipo);
CREATE INDEX idx_movimientos_producto_fecha ON movimientos(producto_id, fecha);

-- ============================================
-- FIN DEL SCRIPT
-- ============================================

