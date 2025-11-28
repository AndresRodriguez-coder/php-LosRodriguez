<?php
require_once '../../config/database.php';
require_once '../../includes/response.php';
require_once '../../includes/auth.php';
verificarSesion();

$stmt = $pdo->query("SELECT id, nombre, correo, rol, creado_en FROM usuarios");
jsonResponse($stmt->fetchAll(PDO::FETCH_ASSOC));
