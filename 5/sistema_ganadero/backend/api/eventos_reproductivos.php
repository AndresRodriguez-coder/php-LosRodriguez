<?php
// backend/api/eventos_reproductivos.php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth/verificar_sesion.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $animal_id = $_GET['animal_id'] ?? null;
    if ($animal_id) {
        $stmt = $pdo->prepare("SELECT * FROM eventos_reproductivos WHERE animal_id = ? ORDER BY fecha_evento DESC");
        $stmt->execute([$animal_id]);
        echo json_encode($stmt->fetchAll());
        exit;
    } else {
        $stmt = $pdo->query("SELECT * FROM eventos_reproductivos ORDER BY fecha_evento DESC LIMIT 200");
        echo json_encode($stmt->fetchAll());
        exit;
    }
}

if ($method === 'POST') {
    $d = json_decode(file_get_contents('php://input'), true);
    if (empty($d['animal_id']) || empty($d['tipo_evento']) || empty($d['fecha_evento'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Campos requeridos faltantes']);
        exit;
    }

    // calcular fecha esperada de parto si es monta y especie bovino (ejemplo)
    $fecha_esperada = null;
    if ($d['tipo_evento'] === 'monta' && !empty($d['especie']) && strtolower($d['especie']) === 'bovino') {
        $fecha_esperada = date('Y-m-d', strtotime($d['fecha_evento'] . ' + 283 days'));
    } elseif (!empty($d['fecha_esperada_parto'])) {
        $fecha_esperada = $d['fecha_esperada_parto'];
    }

    $stmt = $pdo->prepare("INSERT INTO eventos_reproductivos (animal_id, tipo_evento, fecha_evento, toro_id, observaciones, fecha_esperada_parto, resultado) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $d['animal_id'], $d['tipo_evento'], $d['fecha_evento'],
        $d['toro_id'] ?? null, $d['observaciones'] ?? null, $fecha_esperada, $d['resultado'] ?? null
    ]);
    echo json_encode(['mensaje' => 'Evento reproductivo registrado', 'id' => $pdo->lastInsertId(), 'fecha_esperada_parto' => $fecha_esperada]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Método no permitido']);
?>
