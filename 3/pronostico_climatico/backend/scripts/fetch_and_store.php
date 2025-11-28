<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../services/WeatherService.php';

$coords = [
    ['lat'=>4.6097,'lon'=>-74.0817],
    ['lat'=>6.2442,'lon'=>-75.5812], 
];

$ws = new WeatherService();

foreach($coords as $c) {
    $raw = $ws->fetchCurrent($c['lat'],$c['lon']);
    $proc = $ws->process($raw);
    if ($proc) {
        $stmt = $pdo->prepare("INSERT INTO weather_data (latitude, longitude, temperature, humidity, wind_speed, precipitation, weather_condition, recorded_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$proc['latitude'],$proc['longitude'],$proc['temperature'],$proc['humidity'],$proc['wind_speed'],$proc['precipitation'],$proc['weather_condition'],$proc['recorded_at']]);
        echo "Guardado: {$c['lat']},{$c['lon']} \n";
    } else {
        echo "Fallo fetch: {$c['lat']},{$c['lon']}\n";
    }
}
