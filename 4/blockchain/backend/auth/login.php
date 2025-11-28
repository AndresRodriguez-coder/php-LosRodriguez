<?php
// backend/auth/login.php
session_start();
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
if (empty($data['correo']) || empty($data['password'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Credenciales faltantes']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = ?");
$stmt->execute([$data['correo']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && hash('sha256', $data['password']) === $user['password']) {
    $_SESSION['usuario_id'] = $user['id'];
    $_SESSION['nombre'] = $user['nombre'];
    $_SESSION['rol'] = $user['rol'];
    echo json_encode(['mensaje' => 'Login exitoso', 'usuario' => $user['nombre'], 'rol' => $user['rol']]);
} else {
    http_response_code(401);
    echo json_encode(['error' => 'Credenciales inválidas']);
}
?>
