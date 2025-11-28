<?php
require_once '../config/database.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, productor_id) VALUES (?, ?, ?)");
    $stmt->execute([$data['nombre'], $data['descripcion'], $data['productor_id']]);
    echo json_encode(['mensaje' => 'Producto registrado']);
    exit;
}

if ($method === 'GET') {
    $stmt = $pdo->query("SELECT p.*, u.nombre AS productor FROM productos p JOIN usuarios u ON p.productor_id=u.id");
    echo json_encode($stmt->fetchAll());
    exit;
}
?>
