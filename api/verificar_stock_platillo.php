<?php
/**
 * API: Verificar stock disponible para un platillo
 */

require_once __DIR__ . '/../config/config.php';
requireLogin();

header('Content-Type: application/json');

$id = (int)($_GET['id'] ?? 0);
$porciones = (int)($_GET['porciones'] ?? 1);

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
    exit;
}

$platilloModel = new Platillo();
$platillo = $platilloModel->getById($id);

if (!$platillo) {
    echo json_encode(['success' => false, 'message' => 'Platillo no encontrado']);
    exit;
}

$verificacion = $platilloModel->verificarStock($id, $porciones);

echo json_encode([
    'success' => true,
    'platillo' => $platillo,
    'verificacion' => $verificacion
]);

