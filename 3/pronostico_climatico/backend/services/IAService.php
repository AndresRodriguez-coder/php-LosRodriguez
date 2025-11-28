<?php
function predecirTemperaturaSiguiente($temperature, $humidity, $wind_speed, $precipitation) {
    $url = "http://127.0.0.1:8001/predict_temp";
    $data = json_encode([
        'temperature' => $temperature,
        'humidity' => $humidity,
        'wind_speed' => $wind_speed,
        'precipitation' => $precipitation
    ]);
    $opts = ['http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json\r\n",
        'content' => $data,
        'timeout' => 5
    ]];
    $context = stream_context_create($opts);
    $resp = @file_get_contents($url, false, $context);
    if ($resp === false) return null;
    return json_decode($resp, true);
}
