<?php
// backend/api/auth/logout.php
session_start();
session_destroy();
echo json_encode(['mensaje' => 'Sesión cerrada']);
?>
