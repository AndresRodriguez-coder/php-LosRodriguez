<?php
header("Content-Type: application/json");
require_once "../config/database.php";

$stmt = $pdo->query("
    SELECT a.*, e.nombre AS equipo_nombre
    FROM alertas a
    JOIN equipos e ON e.id = a.equipo_id
    ORDER BY a.created_at DESC
    LIMIT 20
");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
