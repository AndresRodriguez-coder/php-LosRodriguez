<?php
require_once '../config/database.php';
require_once '../auth/verificar_sesion.php';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=reporte_clima.csv');
$out = fopen('php://output','w');
fputcsv($out, ['recorded_at','latitude','longitude','temperature','humidity','weather_condition']);
$stmt = $pdo->query("SELECT recorded_at,latitude,longitude,temperature,humidity,weather_condition FROM weather_data ORDER BY recorded_at DESC");
while($r=$stmt->fetch(PDO::FETCH_ASSOC)) fputcsv($out, $r);
fclose($out);
