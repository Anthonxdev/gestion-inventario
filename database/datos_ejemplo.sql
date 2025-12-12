-- ============================================
-- DATOS DE EJEMPLO PARA PRUEBAS
-- Sistema de Inventario para Restaurante
-- ============================================

USE inventario_restaurante;

-- ============================================
-- USUARIOS ADICIONALES
-- ============================================
-- Todos con password: 123456

INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Juan Pérez', 'gerente@restaurante.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'gerente'),
('María González', 'almacen@restaurante.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'almacen'),
('Carlos Ramírez', 'cocina@restaurante.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cocina');

-- ============================================
-- CATEGORÍAS ADICIONALES
-- ============================================

INSERT INTO categorias (nombre, descripcion) VALUES
('Aceites y Grasas', 'Aceites vegetales, mantequilla, margarina'),
('Frutas', 'Frutas frescas y congeladas'),
('Enlatados', 'Productos enlatados y conservas'),
('Congelados', 'Productos congelados');

-- ============================================
-- PROVEEDORES ADICIONALES
-- ============================================

INSERT INTO proveedores (nombre, contacto, telefono, email, direccion) VALUES
('Frutas y Verduras del Valle', 'Ana López', '555-2345', 'ventas@frutasvalle.com', 'Av. Central 123'),
('Lácteos La Vaca Feliz', 'Roberto Sánchez', '555-3456', 'pedidos@lavacafeliz.com', 'Calle Lechera 45'),
('Abarrotes El Mayorista', 'Laura Martínez', '555-4567', 'contacto@elmayorista.com', 'Zona Industrial 789');

-- ============================================
-- PRODUCTOS DE EJEMPLO
-- ============================================

-- Carnes
INSERT INTO productos (nombre, categoria_id, unidad_medida, stock_minimo, costo_unitario, proveedor_id, fecha_caducidad) VALUES
('Pechuga de Pollo', 1, 'kg', 10, 85.00, 2, DATE_ADD(CURDATE(), INTERVAL 5 DAY)),
('Carne Molida de Res', 1, 'kg', 8, 120.00, 2, DATE_ADD(CURDATE(), INTERVAL 3 DAY)),
('Filete de Pescado', 1, 'kg', 5, 150.00, 2, DATE_ADD(CURDATE(), INTERVAL 2 DAY)),
('Camarones', 1, 'kg', 3, 280.00, 2, DATE_ADD(CURDATE(), INTERVAL 4 DAY));

-- Verduras
INSERT INTO productos (nombre, categoria_id, unidad_medida, stock_minimo, costo_unitario, proveedor_id, fecha_caducidad) VALUES
('Tomate', 2, 'kg', 15, 25.00, 3, DATE_ADD(CURDATE(), INTERVAL 7 DAY)),
('Cebolla', 2, 'kg', 10, 18.00, 3, DATE_ADD(CURDATE(), INTERVAL 14 DAY)),
('Lechuga', 2, 'pza', 20, 12.00, 3, DATE_ADD(CURDATE(), INTERVAL 5 DAY)),
('Zanahoria', 2, 'kg', 8, 15.00, 3, DATE_ADD(CURDATE(), INTERVAL 10 DAY)),
('Papa', 2, 'kg', 20, 22.00, 3, DATE_ADD(CURDATE(), INTERVAL 20 DAY)),
('Aguacate', 2, 'kg', 5, 65.00, 3, DATE_ADD(CURDATE(), INTERVAL 6 DAY));

-- Lácteos
INSERT INTO productos (nombre, categoria_id, unidad_medida, stock_minimo, costo_unitario, proveedor_id, fecha_caducidad) VALUES
('Leche Entera', 3, 'l', 10, 22.00, 4, DATE_ADD(CURDATE(), INTERVAL 8 DAY)),
('Queso Manchego', 3, 'kg', 3, 180.00, 4, DATE_ADD(CURDATE(), INTERVAL 15 DAY)),
('Crema', 3, 'l', 5, 45.00, 4, DATE_ADD(CURDATE(), INTERVAL 10 DAY)),
('Mantequilla', 3, 'kg', 4, 95.00, 4, DATE_ADD(CURDATE(), INTERVAL 30 DAY));

-- Granos
INSERT INTO productos (nombre, categoria_id, unidad_medida, stock_minimo, costo_unitario, proveedor_id) VALUES
('Arroz Blanco', 4, 'kg', 25, 18.00, 5),
('Frijol Negro', 4, 'kg', 15, 28.00, 5),
('Pasta Espagueti', 4, 'kg', 10, 32.00, 5),
('Harina de Trigo', 4, 'kg', 20, 15.00, 5);

-- Condimentos
INSERT INTO productos (nombre, categoria_id, unidad_medida, stock_minimo, costo_unitario, proveedor_id) VALUES
('Sal', 5, 'kg', 5, 8.00, 5),
('Pimienta Negra', 5, 'kg', 2, 120.00, 5),
('Aceite Vegetal', 5, 'l', 8, 35.00, 5),
('Salsa de Tomate', 5, 'l', 6, 28.00, 5),
('Mayonesa', 5, 'l', 5, 42.00, 5);

-- Bebidas
INSERT INTO productos (nombre, categoria_id, unidad_medida, stock_minimo, costo_unitario, proveedor_id) VALUES
('Refresco Cola', 6, 'l', 30, 18.00, 1),
('Agua Natural', 6, 'l', 50, 8.00, 1),
('Jugo de Naranja', 6, 'l', 15, 25.00, 1);

-- Panadería
INSERT INTO productos (nombre, categoria_id, unidad_medida, stock_minimo, costo_unitario, proveedor_id, fecha_caducidad) VALUES
('Pan Blanco', 7, 'pza', 40, 3.50, 1, DATE_ADD(CURDATE(), INTERVAL 2 DAY)),
('Tortillas de Maíz', 7, 'kg', 20, 18.00, 1, DATE_ADD(CURDATE(), INTERVAL 3 DAY)),
('Pan Integral', 7, 'pza', 20, 5.00, 1, DATE_ADD(CURDATE(), INTERVAL 2 DAY));

-- ============================================
-- MOVIMIENTOS INICIALES (STOCK INICIAL)
-- ============================================

-- Entradas de compra para tener stock inicial
INSERT INTO movimientos (producto_id, tipo, cantidad, costo_unitario, motivo, usuario_id, fecha) VALUES
-- Carnes
(1, 'entrada_compra', 25, 85.00, 'Compra inicial de inventario', 1, NOW()),
(2, 'entrada_compra', 20, 120.00, 'Compra inicial de inventario', 1, NOW()),
(3, 'entrada_compra', 15, 150.00, 'Compra inicial de inventario', 1, NOW()),
(4, 'entrada_compra', 10, 280.00, 'Compra inicial de inventario', 1, NOW()),

-- Verduras
(5, 'entrada_compra', 30, 25.00, 'Compra inicial de inventario', 1, NOW()),
(6, 'entrada_compra', 25, 18.00, 'Compra inicial de inventario', 1, NOW()),
(7, 'entrada_compra', 50, 12.00, 'Compra inicial de inventario', 1, NOW()),
(8, 'entrada_compra', 20, 15.00, 'Compra inicial de inventario', 1, NOW()),
(9, 'entrada_compra', 40, 22.00, 'Compra inicial de inventario', 1, NOW()),
(10, 'entrada_compra', 15, 65.00, 'Compra inicial de inventario', 1, NOW()),

-- Lácteos
(11, 'entrada_compra', 20, 22.00, 'Compra inicial de inventario', 1, NOW()),
(12, 'entrada_compra', 8, 180.00, 'Compra inicial de inventario', 1, NOW()),
(13, 'entrada_compra', 12, 45.00, 'Compra inicial de inventario', 1, NOW()),
(14, 'entrada_compra', 10, 95.00, 'Compra inicial de inventario', 1, NOW()),

-- Granos
(15, 'entrada_compra', 50, 18.00, 'Compra inicial de inventario', 1, NOW()),
(16, 'entrada_compra', 30, 28.00, 'Compra inicial de inventario', 1, NOW()),
(17, 'entrada_compra', 25, 32.00, 'Compra inicial de inventario', 1, NOW()),
(18, 'entrada_compra', 40, 15.00, 'Compra inicial de inventario', 1, NOW()),

-- Condimentos
(19, 'entrada_compra', 15, 8.00, 'Compra inicial de inventario', 1, NOW()),
(20, 'entrada_compra', 5, 120.00, 'Compra inicial de inventario', 1, NOW()),
(21, 'entrada_compra', 20, 35.00, 'Compra inicial de inventario', 1, NOW()),
(22, 'entrada_compra', 15, 28.00, 'Compra inicial de inventario', 1, NOW()),
(23, 'entrada_compra', 12, 42.00, 'Compra inicial de inventario', 1, NOW()),

-- Bebidas
(24, 'entrada_compra', 60, 18.00, 'Compra inicial de inventario', 1, NOW()),
(25, 'entrada_compra', 100, 8.00, 'Compra inicial de inventario', 1, NOW()),
(26, 'entrada_compra', 30, 25.00, 'Compra inicial de inventario', 1, NOW()),

-- Panadería
(27, 'entrada_compra', 80, 3.50, 'Compra inicial de inventario', 1, NOW()),
(28, 'entrada_compra', 40, 18.00, 'Compra inicial de inventario', 1, NOW()),
(29, 'entrada_compra', 50, 5.00, 'Compra inicial de inventario', 1, NOW());

-- ============================================
-- PLATILLOS DE EJEMPLO
-- ============================================

INSERT INTO platillos (nombre, descripcion, precio_venta, porciones) VALUES
('Ensalada César', 'Lechuga fresca con aderezo césar, crutones y queso parmesano', 85.00, 1),
('Pechuga a la Plancha', 'Pechuga de pollo a la plancha con verduras al vapor', 120.00, 1),
('Pasta Alfredo', 'Pasta en salsa cremosa con queso y especias', 95.00, 1),
('Hamburguesa Clásica', 'Hamburguesa de carne con queso, lechuga, tomate y papas', 110.00, 1),
('Tacos de Pescado', 'Tres tacos de pescado empanizado con ensalada', 95.00, 3);

-- ============================================
-- RECETAS (INGREDIENTES DE PLATILLOS)
-- ============================================

-- Ensalada César
INSERT INTO receta_detalle (platillo_id, producto_id, cantidad_necesaria, unidad) VALUES
(1, 7, 1, 'pza'),      -- Lechuga
(1, 12, 0.05, 'kg'),   -- Queso
(1, 23, 0.02, 'l');    -- Mayonesa

-- Pechuga a la Plancha
INSERT INTO receta_detalle (platillo_id, producto_id, cantidad_necesaria, unidad) VALUES
(2, 1, 0.25, 'kg'),    -- Pechuga de pollo
(2, 8, 0.1, 'kg'),     -- Zanahoria
(2, 21, 0.02, 'l'),    -- Aceite
(2, 19, 0.005, 'kg');  -- Sal

-- Pasta Alfredo
INSERT INTO receta_detalle (platillo_id, producto_id, cantidad_necesaria, unidad) VALUES
(3, 17, 0.15, 'kg'),   -- Pasta
(3, 13, 0.1, 'l'),     -- Crema
(3, 12, 0.05, 'kg'),   -- Queso
(3, 14, 0.02, 'kg');   -- Mantequilla

-- Hamburguesa Clásica
INSERT INTO receta_detalle (platillo_id, producto_id, cantidad_necesaria, unidad) VALUES
(4, 2, 0.15, 'kg'),    -- Carne molida
(4, 27, 1, 'pza'),     -- Pan
(4, 12, 0.03, 'kg'),   -- Queso
(4, 7, 0.5, 'pza'),    -- Lechuga
(4, 5, 0.05, 'kg'),    -- Tomate
(4, 9, 0.15, 'kg');    -- Papa

-- Tacos de Pescado
INSERT INTO receta_detalle (platillo_id, producto_id, cantidad_necesaria, unidad) VALUES
(5, 3, 0.2, 'kg'),     -- Pescado
(5, 28, 0.1, 'kg'),    -- Tortillas
(5, 7, 0.3, 'pza'),    -- Lechuga
(5, 5, 0.05, 'kg');    -- Tomate

-- ============================================
-- FIN DE DATOS DE EJEMPLO
-- ============================================

