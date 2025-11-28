<?php
require_once __DIR__ . '/config/db.php';

function login($email, $password, $pdo) {
    try {
        if (!$pdo) return false;

        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($password, $usuario['contrasena'])) {
            if (session_status() !== PHP_SESSION_ACTIVE) session_start();
            $_SESSION['usuario'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];
            return true;
        }
        return false;
    } catch (PDOException $e) {
       
        return false;
    }
}

?>
