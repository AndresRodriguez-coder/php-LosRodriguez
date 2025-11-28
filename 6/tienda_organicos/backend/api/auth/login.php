<?php
// backend/api/auth/login.php
session_start();
require_once __DIR__ . '/../../config/database.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
if (empty($data['correo']) || empty($data['password'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Credenciales requeridas']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = ?");
$stmt->execute([$data['correo']]);
$user = $stmt->fetch();

if ($user && hash('sha256', $data['password']) === $user['password']) {
    $_SESSION['usuario_id'] = $user['id'];
    $_SESSION['usuario_nombre'] = $user['nombre'];
    $_SESSION['usuario_tipo'] = $user['tipo'];
    echo json_encode(['mensaje'=>'Login OK','usuario'=>$user['nombre'],'tipo'=>$user['tipo']]);
} else {
    http_response_code(401);
    echo json_encode(['error'=>'Credenciales inválidas']);
}
?>
