<?php
// backend/api/tratamientos.php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth/verificar_sesion.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $animal_id = $_GET['animal_id'] ?? null;
    if ($animal_id) {
        $stmt = $pdo->prepare("SELECT * FROM tratamientos WHERE animal_id = ? ORDER BY fecha_aplicacion DESC");
        $stmt->execute([$animal_id]);
        echo json_encode($stmt->fetchAll());
        exit;
    } else {
        $stmt = $pdo->query("SELECT * FROM tratamientos ORDER BY fecha_aplicacion DESC LIMIT 200");
        echo json_encode($stmt->fetchAll());
        exit;
    }
}

if ($method === 'POST') {
    $d = json_decode(file_get_contents('php://input'), true);
    if (empty($d['animal_id']) || empty($d['tipo_tratamiento']) || empty($d['producto']) || empty($d['dosis']) || empty($d['fecha_aplicacion']) || empty($d['veterinario'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Campos requeridos faltantes']);
        exit;
    }
    $stmt = $pdo->prepare("INSERT INTO tratamientos (animal_id, tipo_tratamiento, producto, dosis, fecha_aplicacion, veterinario, observaciones, costo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $d['animal_id'], $d['tipo_tratamiento'], $d['producto'], $d['dosis'],
        $d['fecha_aplicacion'], $d['veterinario'], $d['observaciones'] ?? null, $d['costo'] ?? null
    ]);
    echo json_encode(['mensaje' => 'Tratamiento registrado', 'id' => $pdo->lastInsertId()]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Método no permitido']);
?>
