<?php

header("Content-Type: application/json");
require_once "../config/database.php";
require_once "../services/WeatherService.php";
require_once "../auth/verificar_sesion.php"; 

$method = $_SERVER['REQUEST_METHOD'];
$service = new WeatherService();

if ($method === 'POST') {
   
    $d = json_decode(file_get_contents('php://input'), true);
    $sql = "INSERT INTO weather_data (latitude, longitude, temperature, humidity, wind_speed, precipitation, weather_condition, recorded_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $d['latitude'], $d['longitude'], $d['temperature'], $d['humidity'],
        $d['wind_speed'], $d['precipitation'], $d['weather_condition'], $d['recorded_at']
    ]);
    echo json_encode(['message'=>'Dato meteorológico guardado', 'id' => $pdo->lastInsertId()]);
    exit;
}

if ($method === 'GET') {
    // Parámetros opcionales: lat, lon, limit
    $lat = $_GET['lat'] ?? null;
    $lon = $_GET['lon'] ?? null;
    $limit = intval($_GET['limit'] ?? 50);

    if ($lat && $lon) {
        $stmt = $pdo->prepare("SELECT * FROM weather_data WHERE latitude = ? AND longitude = ? ORDER BY recorded_at DESC LIMIT ?");
        $stmt->execute([$lat, $lon, $limit]);
    } else {
        $stmt = $pdo->query("SELECT * FROM weather_data ORDER BY recorded_at DESC LIMIT " . $limit);
    }
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($rows);
    exit;
}

// Endpoint to fetch live from OpenWeather and save
// GET ?fetch_live=1&lat=...&lon=...
if (isset($_GET['fetch_live']) && $_GET['fetch_live'] == '1') {
    $lat = $_GET['lat']; $lon = $_GET['lon'];
    $raw = $service->fetchCurrent($lat, $lon);
    $proc = $service->process($raw);
    if ($proc) {
        // guardar
        $stmt = $pdo->prepare("INSERT INTO weather_data (latitude, longitude, temperature, humidity, wind_speed, precipitation, weather_condition, recorded_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $proc['latitude'],$proc['longitude'],$proc['temperature'],$proc['humidity'],
            $proc['wind_speed'],$proc['precipitation'],$proc['weather_condition'],$proc['recorded_at']
        ]);
        echo json_encode(['message'=>'Datos live guardados','data'=>$proc]);
    } else {
        http_response_code(500);
        echo json_encode(['error'=>'No se pudo obtener datos live']);
    }
}
?>
