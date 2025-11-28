<?php
header("Content-Type: application/json");
require_once "../config/database.php";

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query("SELECT * FROM equipos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $sql = "INSERT INTO equipos (nombre, tipo, ubicacion, descripcion, fecha_instalacion, estado)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $data['nombre'],
        $data['tipo'],
        $data['ubicacion'],
        $data['descripcion'],
        $data['fecha_instalacion'],
        $data['estado']
    ]);
    echo json_encode(['message' => 'Equipo agregado correctamente']);
}
?>
