<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth/verificar_sesion.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=animales_export_' . date('Ymd_His') . '.csv');

$out = fopen('php://output', 'w');
fputcsv($out, ['Arete','Especie','Raza','Sexo','Fecha Nacimiento','Peso Actual','Activo','Fecha Registro']);

$stmt = $pdo->query("SELECT arete, especie, raza, sexo, fecha_nacimiento, peso_actual, activo, created_at FROM animales ORDER BY arete ASC");
while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($out, [
        $r['arete'], $r['especie'], $r['raza'], $r['sexo'], $r['fecha_nacimiento'],
        $r['peso_actual'], $r['activo'] ? 'SI' : 'NO', $r['created_at']
    ]);
}
fclose($out);
exit;
?>
