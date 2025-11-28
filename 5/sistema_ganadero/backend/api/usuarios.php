<?php
// backend/api/usuarios.php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth/verificar_sesion.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query("SELECT id, nombre, email, rol, telefono, activo, created_at FROM usuarios ORDER BY created_at DESC");
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($method === 'POST') {
    $d = json_decode(file_get_contents('php://input'), true);
    if (empty($d['nombre']) || empty($d['email']) || empty($d['password']) || empty($d['rol'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Campos requeridos faltantes']);
        exit;
    }
    $hash = hash('sha256', $d['password']);
    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol, telefono) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$d['nombre'], $d['email'], $hash, $d['rol'], $d['telefono'] ?? null]);
    http_response_code(201);
    echo json_encode(['mensaje' => 'Usuario creado', 'id' => $pdo->lastInsertId()]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Método no permitido']);
?>
