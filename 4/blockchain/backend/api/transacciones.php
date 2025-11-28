<?php
require_once '../config/database.php';
require_once '../services/BlockchainService.php';

$method = $_SERVER['REQUEST_METHOD'];
header("Content-Type: application/json");

$blockchain = new BlockchainService($pdo);

if ($method === 'POST') {
    $d = json_decode(file_get_contents('php://input'), true);
    $bloque = $blockchain->crearBloque($d['producto_id'], $d['datos']);
    echo json_encode(['mensaje' => 'Transacción añadida', 'bloque' => $bloque]);
    exit;
}

if ($method === 'GET') {
    echo json_encode($blockchain->obtenerCadena());
    exit;
}
?>
