<?php
require_once '../config/database.php';
header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $d = json_decode(file_get_contents('php://input'), true);
    $codigo = strtoupper(substr(sha1($d['producto_id'] . time()), 0, 10));
    $stmt = $pdo->prepare("INSERT INTO certificados (producto_id, codigo, estado, fecha_emision) VALUES (?, ?, 'pendiente', NOW())");
    $stmt->execute([$d['producto_id'], $codigo]);
    echo json_encode(['mensaje'=>'Certificado creado','codigo'=>$codigo]);
}

if ($method === 'GET') {
    $stmt = $pdo->query("SELECT c.*, p.nombre AS producto FROM certificados c JOIN productos p ON c.producto_id=p.id");
    echo json_encode($stmt->fetchAll());
}
?>
