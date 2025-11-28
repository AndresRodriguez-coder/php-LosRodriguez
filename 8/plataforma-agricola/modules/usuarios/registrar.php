<?php
require_once '../../config/database.php';
require_once '../../includes/response.php';
require_once '../../includes/helpers.php';

$nombre = sanitize($_POST['nombre'] ?? '');
$correo = sanitize($_POST['correo'] ?? '');
$password = password_hash($_POST['password'] ?? '', PASSWORD_BCRYPT);
$rol = $_POST['rol'] ?? 'estudiante';

if (!$nombre || !$correo) jsonResponse(['error' => 'Datos incompletos'], 400);

$stmt = $pdo->prepare("INSERT INTO usuarios (nombre, correo, password, rol) VALUES (?,?,?,?)");
$stmt->execute([$nombre, $correo, $password, $rol]);

jsonResponse(['message' => 'Usuario registrado correctamente']);
