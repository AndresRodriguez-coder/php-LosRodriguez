<?php
$host = 'localhost';
$dbname = 'maquinaria_agricola';
$username = 'root';
$password = '';

$conexionExitosa = false;
$error = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexionExitosa = true;
} catch (PDOException $e) {
    $pdo = null;
    $error = $e->getMessage();
}
?>