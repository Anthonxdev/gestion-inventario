<?php
require_once __DIR__ . '/../../config/database.php';

// Obtener lista de productos con su categoría
$query = $pdo->query("
    SELECT p.id, p.codigo, p.nombre, p.precio, p.stock_minimo, 
           c.nombre AS categoria
    FROM productos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    ORDER BY p.nombre ASC
");

$productos = $query->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Productos</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>

<div class="header">Listado de Productos</div>

<div class="container">

    <a href="productos_form.php" class="btn">➕ Registrar Producto</a>
    <a href="../../index.php" class="btn" style="background:#555;">⬅ Volver</a>

    <h2>Productos Registrados</h2>

    <table class="table">
        <thead>
            <tr>
                <th>Código</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock Mínimo</th>
                <th>Acción</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($productos) === 0): ?>
                <tr>
                    <td colspan="6" style="text-align:center; color:#555;">
                        No hay productos registrados.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($productos as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['codigo']) ?></td>
                        <td><?= htmlspecialchars($p['nombre']) ?></td>
                        <td><?= htmlspecialchars($p['categoria'] ?: 'Sin categoría') ?></td>
                        <td>$<?= number_format($p['precio'], 2) ?></td>
                        <td><?= $p['stock_minimo'] ?></td>
                        <td>
                            <a class="btn" href="productos_form.php?id=<?= $p['id'] ?>">✏ Editar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>

    </table>

</div>

</body>
</html>


