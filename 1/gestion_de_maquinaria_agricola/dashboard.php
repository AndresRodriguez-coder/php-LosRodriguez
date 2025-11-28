<?php
// dashboard.php - Página principal del sistema (rutas absolutas)

// Mostrar errores en desarrollo (deshabilitar en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config/db.php';

// incluir verificar_sesion (si falta, detener con mensaje claro)
if (file_exists(__DIR__ . '/includes/verificar_sesion.php')) {
    require_once __DIR__ . '/includes/verificar_sesion.php';
} else {
    die('Falta el archivo includes/verificar_sesion.php');
}

// incluir módulo de alertas si existe, si no proporcionar funciones vacías para que la página cargue
if (file_exists(__DIR__ . '/includes/alertas_mantenimiento.php')) {
    require_once __DIR__ . '/includes/alertas_mantenimiento.php';
} else {
    function obtener_alertas_mantenimiento($pdo) { return []; }
    function mostrar_alertas($alertas) { echo '<div class="alert alert-warning">Módulo de alertas no encontrado.</div>'; }
}

// Verificar sesión de usuario (redirecciona a login si no hay sesión)
verificar_sesion();

// Verificar que $pdo exista y esté conectado antes de hacer consultas
if (!isset($pdo) || !$pdo) {
    die('<div style="padding:20px; font-family:Arial">Error: No hay conexión a la base de datos. Revisa config/db.php</div>');
}

$stmt = $pdo->query("
SELECT
    COUNT(*) as total_maquinas,
    SUM(CASE WHEN estado = 'disponible' THEN 1 ELSE 0 END) as disponibles,
    SUM(CASE WHEN estado = 'alquilado' THEN 1 ELSE 0 END) as alquiladas,
    SUM(CASE WHEN estado = 'en_mantenimiento' THEN 1 ELSE 0 END) as en_mantenimiento
FROM maquinaria
");
$stats = $stmt->fetch();

// Obtener alertas de mantenimiento
$alertas = obtener_alertas_mantenimiento($pdo);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sistema de Maquinaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">🚜 Sistema de Maquinaria</a>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4">Panel de Control</h2>

    <!-- Estadísticas generales -->
    <div class="row text-center mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Máquinas</h5>
                    <p class="card-text fs-4"><?= $stats['total_maquinas'] ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Disponibles</h5>
                    <p class="card-text fs-4"><?= $stats['disponibles'] ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Alquiladas</h5>
                    <p class="card-text fs-4"><?= $stats['alquiladas'] ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">En Mantenimiento</h5>
                    <p class="card-text fs-4"><?= $stats['en_mantenimiento'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertas de mantenimiento -->
    <div class="mt-4">
        <h4>Alertas de Mantenimiento</h4>
        <?php mostrar_alertas($alertas); ?>
    </div>
</div>

</body>
</html>
