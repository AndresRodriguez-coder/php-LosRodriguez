<?php
// backend/api/usuarios.php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    // Registro
    $d = json_decode(file_get_contents('php://input'), true);
    if (empty($d['nombre']) || empty($d['correo']) || empty($d['password']) || empty($d['tipo'])) {
        http_response_code(400);
        echo json_encode(['error'=>'Campos faltantes']);
        exit;
    }
    // check email exists
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $stmt->execute([$d['correo']]);
    if ($stmt->fetch()) {
        http_response_code(409);
        echo json_encode(['error'=>'Correo ya registrado']);
        exit;
    }
    $hash = hash('sha256', $d['password']);
    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, correo, password, tipo, telefono, direccion) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$d['nombre'],$d['correo'],$hash,$d['tipo'],$d['telefono'] ?? null,$d['direccion'] ?? null]);
    echo json_encode(['mensaje'=>'Usuario registrado','id'=>$pdo->lastInsertId()]);
    exit;
}

if ($method === 'GET') {
    // listar (sin contraseña)
    $stmt = $pdo->query("SELECT id, nombre, correo, tipo, telefono, direccion, creado_en FROM usuarios ORDER BY creado_en DESC");
    echo json_encode($stmt->fetchAll());
    exit;
}

http_response_code(405);
echo json_encode(['error'=>'Método no permitido']);
?>
