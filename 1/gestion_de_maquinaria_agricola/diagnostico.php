<?php
// diagnostico.php - Página de diagnóstico local (no exponer en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h2>PHP Info</h2>";
phpinfo();

echo "<h2>Estado de sesión & PDO</h2>";
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
echo '<pre>SESSION: ' . htmlspecialchars(print_r($_SESSION, true)) . '</pre>';

// Intentar conectar con config/db.php si existe
if (file_exists(__DIR__ . '/config/db.php')) {
    require_once __DIR__ . '/config/db.php';
    if (isset($pdo) && $pdo) {
        try {
            $stmt = $pdo->query("SELECT NOW() as ahora");
            $r = $stmt->fetch();
            echo '<p>PDO conectado correctamente. NOW(): ' . htmlspecialchars($r['ahora']) . '</p>';
        } catch (Exception $e) {
            echo '<p>Error en consulta PDO: ' . htmlspecialchars($e->getMessage()) . '</p>';
        }
    } else {
        echo '<p>No se pudo inicializar $pdo. Revisa config/db.php</p>';
    }
} else {
    echo '<p>config/db.php no encontrado.</p>';
}

?>
