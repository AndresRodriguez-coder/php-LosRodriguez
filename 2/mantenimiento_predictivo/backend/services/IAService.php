<?php
function predecirFallo($temp, $vib, $pres, $horas) {
    $url = "http://127.0.0.1:8001/predecir";
    $data = json_encode([
        'temperatura' => $temp,
        'vibracion' => $vib,
        'presion' => $pres,
        'horas_operacion' => $horas
    ]);

    $opts = ['http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json",
        'content' => $data
    ]];
    $context = stream_context_create($opts);
    $response = file_get_contents($url, false, $context);
    return json_decode($response, true);
}
?>
