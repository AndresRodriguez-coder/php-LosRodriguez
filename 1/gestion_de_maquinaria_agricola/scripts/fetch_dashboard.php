<?php
$opts = ['http' => ['method' => 'GET', 'ignore_errors' => true]];
$ctx = stream_context_create($opts);
$body = file_get_contents('http://localhost/proyecto_maquinaria/dashboard.php', false, $ctx);
$headers = isset($http_response_header) ? implode("\n", $http_response_header) : '';
file_put_contents(__DIR__ . '/dashboard_response.txt', "HEADERS:\n" . $headers . "\n\nBODY_LEN:" . strlen($body) . "\n\nBODY:\n" . $body);
echo "saved\n";
