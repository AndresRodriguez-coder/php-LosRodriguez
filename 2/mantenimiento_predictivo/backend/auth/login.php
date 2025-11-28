<?php
session_start();
require_once '../config/database.php';

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['correo']) || empty($data['password'])) {
    echo json_encode(['error' => 'Faltan credenciales']);
    exit;
}

$sql = "SELECT * FROM usuarios WHERE correo = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$data['correo']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuario && hash('sha256', $data['password']) === $usuario['password']) {
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['nombre'] = $usuario['nombre'];
    $_SESSION['rol'] = $usuario['rol'];
    echo json_encode(['mensaje' => 'Login exitoso', 'usuario' => $usuario['nombre']]);
} else {
    http_response_code(401);
    echo json_encode(['error' => 'Credenciales incorrectas']);
}
?>
