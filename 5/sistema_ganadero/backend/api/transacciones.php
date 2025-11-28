<?php
// backend/api/transacciones.php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth/verificar_sesion.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query("SELECT t.*, a.arete AS arete_animal FROM transacciones t JOIN animales a ON t.animal_id = a.id ORDER BY t.fecha_transaccion DESC LIMIT 200");
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($method === 'POST') {
    $d = json_decode(file_get_contents('php://input'), true);
    if (empty($d['animal_id']) || empty($d['tipo']) || empty($d['fecha_transaccion']) || !isset($d['precio']) || empty($d['contraparte'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Campos requeridos faltantes']);
        exit;
    }
    $stmt = $pdo->prepare("INSERT INTO transacciones (animal_id, tipo, fecha_transaccion, precio, contraparte, documento_identidad, telefono, direccion, metodo_pago, observaciones) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $d['animal_id'], $d['tipo'], $d['fecha_transaccion'], $d['precio'], $d['contraparte'],
        $d['documento_identidad'] ?? null, $d['telefono'] ?? null, $d['direccion'] ?? null, $d['metodo_pago'] ?? null, $d['observaciones'] ?? null
    ]);
    echo json_encode(['mensaje' => 'Transacción registrada', 'id' => $pdo->lastInsertId()]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Método no permitido']);
?>
