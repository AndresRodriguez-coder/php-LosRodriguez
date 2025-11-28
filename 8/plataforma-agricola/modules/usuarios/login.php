<?php
require_once '../../config/database.php';
require_once '../../includes/response.php';
session_start();

$correo = $_POST['correo'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = ?");
$stmt->execute([$correo]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuario && password_verify($password, $usuario['password'])) {
  $_SESSION['usuario_id'] = $usuario['id'];
  $_SESSION['rol'] = $usuario['rol'];
  jsonResponse(['message' => 'Inicio de sesión correcto', 'usuario' => $usuario]);
} else {
  jsonResponse(['error' => 'Credenciales incorrectas'], 401);
}
