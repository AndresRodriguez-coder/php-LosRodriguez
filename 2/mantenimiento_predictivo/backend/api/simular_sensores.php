<?php
require_once "../config/database.php";
require_once "../services/IAService.php";

date_default_timezone_set('America/Bogota');

// Obtener sensores
$sensores = $pdo->query("SELECT * FROM sensores")->fetchAll(PDO::FETCH_ASSOC);

foreach ($sensores as $sensor) {
    // Generar valor aleatorio según tipo
    switch ($sensor['tipo']) {
        case 'temperatura':
            $valor = rand(20, 90);
            break;
        case 'vibracion':
            $valor = rand(0, 100);
            break;
        case 'presion':
            $valor = rand(1, 10);
            break;
        default:
            $valor = rand(0, 50);
    }

    // Evaluar estado
    $estado = ($valor > $sensor['limite_alerta']) ? 'crítico' : 'normal';

    // Guardar lectura
    $sql = "INSERT INTO lecturas (sensor_id, valor, timestamp, estado) VALUES (?, ?, NOW(), ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$sensor['id'], $valor, $estado]);

    // Si crítico → usar IA
    if ($estado === 'crítico') {
        $prob = predecirFallo($valor, rand(10, 50), rand(1, 10), rand(100, 3000));
        $nivel = $prob['nivel_riesgo'];
        $prob_fallo = $prob['probabilidad_fallo'];

        // Insertar alerta
        $alerta = $pdo->prepare("INSERT INTO alertas (equipo_id, tipo, mensaje, nivel) VALUES (?, ?, ?, ?)");
        $alerta->execute([
            $sensor['equipo_id'],
            'predictivo',
            "Riesgo de fallo del {$prob_fallo}% en sensor {$sensor['tipo']}",
            $nivel
        ]);
    }
}

echo json_encode(['mensaje' => 'Simulación ejecutada correctamente']);
?>
