<?php
// maquinaria/index.php
require_once '../includes/auth.php';
require_once '../config/database.php';
verificar_sesion(); // Verificar que el usuario esté logueado
// Obtener todas las máquinas
$stmt = $pdo->prepare("
SELECT
id, tipo, marca, modelo, año,
numero_serie, horas_uso, estado,
DATE_FORMAT(fecha_registro, '%d/%m/%Y') as fecha_registro
FROM maquinaria
ORDER BY fecha_registro DESC
");
$stmt->execute();
$maquinas = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <title>Gestión de Maquinaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Gestión de Maquinaria</h2>