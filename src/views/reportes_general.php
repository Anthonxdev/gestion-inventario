<?php
require '../../config/database.php';

$stmt = $pdo->query("
    SELECT p.*, c.nombre AS categoria_nombre 
    FROM productos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    ORDER BY c.nombre, p.nombre
");
$productos = $stmt->fetchAll();
?>

<h2>Reporte General de Inventario</h2>
<table border="1">
<tr>
    <th>Código</th>
    <th>Nombre</th>
    <th>Categoría</th>
    <th>Stock Actual</th>
    <th>Stock Mínimo</th>
    <th>Precio</th>
</tr>
<?php foreach($productos as $p): ?>
<tr>
    <td><?= $p['codigo'] ?></td>
    <td><?= $p['nombre'] ?></td>
    <td><?= $p['categoria_nombre'] ?></td>
    <td><?= $p['stock_actual'] ?></td>
    <td><?= $p['stock_minimo'] ?></td>
    <td><?= $p['precio'] ?></td>
</tr>
<?php endforeach; ?>
</table>
