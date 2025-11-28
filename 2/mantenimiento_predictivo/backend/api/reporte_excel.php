<?php
require_once '../config/database.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=reporte_mantenimiento.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['Equipo', 'Tipo', 'Mensaje', 'Nivel', 'Fecha']);

$stmt = $pdo->query("
    SELECT e.nombre AS equipo, a.tipo, a.mensaje, a.nivel, a.created_at
    FROM alertas a
    JOIN equipos e ON e.id = a.equipo_id
    ORDER BY a.created_at DESC
");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}
fclose($output);
?>
