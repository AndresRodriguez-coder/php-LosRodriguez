<?php
// includes/verificar_sesion.php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function verificar_sesion() {
    // Si no hay usuario en sesión, redirigir a la página de login usando ruta absoluta basada en DOCUMENT_ROOT
    if (!isset($_SESSION['usuario'])) {
        $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], DIRECTORY_SEPARATOR);

        // Candidate URLs (URL path => filesystem path)
        $candidates = [
            // Prefer the project's principal.php (login form)
            '/proyecto_maquinaria/principal.php' => $docRoot . '/proyecto_maquinaria/principal.php',
            '/proyecto_maquinaria/login.php' => $docRoot . '/proyecto_maquinaria/login.php',
            '/login.php' => $docRoot . '/login.php',
            // login.php relative to the entry script directory
            dirname($_SERVER['SCRIPT_NAME']) . '/login.php' => $docRoot . dirname($_SERVER['SCRIPT_NAME']) . '/login.php',
        ];

        $found = false;
        foreach ($candidates as $urlPath => $fsPath) {
            // Normalize path
            $fsPath = str_replace(['\\', "//"], DIRECTORY_SEPARATOR, $fsPath);
            if (file_exists($fsPath)) {
                header('Location: ' . $urlPath);
                $found = true;
                break;
            }
        }

        if (!$found) {
            // Fallback a una ruta relativa que probablemente funcione desde includes/
            header('Location: ../login.php');
        }
        exit();
    }
}
?>
