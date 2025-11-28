<?php
session_start();
require_once '../config/database.php';
header("Content-Type: application/json");
$data = json_decode(file_get_contents('php://input'), true);
if(empty($data['correo']) || empty($data['password'])) { http_response_code(400); echo json_encode(['error'=>'Credenciales faltantes']); exit; }

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo=?");
$stmt->execute([$data['correo']]);
$user = $stmt->fetch();

if($user && hash('sha256',$data['password']) === $user['password']){
    $_SESSION['usuario_id'] = $user['id'];
    $_SESSION['nombre'] = $user['nombre'];
    $_SESSION['rol'] = $user['rol'];
    echo json_encode(['mensaje'=>'Login OK','usuario'=>$user['nombre']]);
} else {
    http_response_code(401); echo json_encode(['error'=>'Credenciales incorrectas']);
}
