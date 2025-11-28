<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/login.php';

// --- Comprobación de conexión ---
$conexionExitosa = false;
if (isset($pdo) && $pdo) {
    $conexionExitosa = true;
} else {
    $errorConexion = isset($error) ? $error : 'PDO no inicializado.';
}

// --- Proceso de login ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (login($email, $password, $pdo)) {
        header('Location: dashboard.php');
        exit();
    } else {
        $error = "Email o contraseña incorrectos";
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Maquinaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <!-- Estado de conexión -->
            <?php if ($conexionExitosa): ?>
                <div class="alert alert-success text-center">
                    ✅ Conexión exitosa a la base de datos
                </div>
            <?php else: ?>
                <div class="alert alert-danger text-center">
                    ❌ Error en la conexión: <?= isset($errorConexion) ? htmlspecialchars($errorConexion) : 'No se pudo conectar.' ?>
                </div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-body">
                    <h3 class="card-title text-center mb-4">Iniciar Sesión</h3>

                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger text-center">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" id="email" name="email" required placeholder="ejemplo@correo.com">
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Ingresar</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
