<?php
/**
 * API: Obtener receta de un platillo
 */

require_once __DIR__ . '/../config/config.php';
requireLogin();

header('Content-Type: application/json');

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

$platilloModel = new Platillo();
$platillo = $platilloModel->getWithIngredientes($id);

if (!$platillo) {
    echo json_encode(['success' => false, 'message' => 'Platillo no encontrado']);
    exit;
}

echo json_encode([
    'success' => true,
    'platillo' => $platillo
]);

