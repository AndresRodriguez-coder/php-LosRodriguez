<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
verificar_sesion();

// Obtener estadísticas de rendimiento por máquina
$stmt = $pdo->query("
SELECT
    m.id,
    CONCAT(m.marca, ' ', m.modelo) AS maquina,
    m.tipo,
    COUNT(c.id) AS total_cargas,
    SUM(c.cantidad_litros) AS total_litros,
    SUM(c.costo_total) AS total_costo,
    AVG(
        CASE
            WHEN c.horas_uso_fin IS NOT NULL AND c.horas_uso_fin > c.horas_uso_inicio
            THEN c.cantidad_litros / (c.horas_uso_fin - c.horas_uso_inicio)
            ELSE NULL
        END
    ) AS rendimiento_promedio,
    AVG(
        CASE
            WHEN c.horas_uso_fin IS NOT NULL AND c.horas_uso_fin > c.horas_uso_inicio
            THEN c.costo_total / (c.horas_uso_fin - c.horas_uso_inicio)
            ELSE NULL
        END
    ) AS costo_promedio_hora,
    MAX(c.fecha) AS ultima_carga
FROM maquinaria m
LEFT JOIN combustible c ON m.id = c.maquinaria_id
WHERE m.estado != 'baja_tecnica'
GROUP BY m.id
HAVING total_cargas > 0
ORDER BY rendimiento_promedio DESC
");
$analisis = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener alertas de consumo excesivo
$stmt_alertas = $pdo->query("
SELECT
    m.id,
    CONCAT(m.marca, ' ', m.modelo) AS maquina,
    AVG(c.cantidad_litros / (c.horas_uso_fin - c.horas_uso_inicio)) AS rendimiento_actual,
    (
        SELECT AVG(c2.cantidad_litros / (c2.horas_uso_fin - c2.horas_uso_inicio))
        FROM combustible c2
        WHERE c2.maquinaria_id = m.id
        AND c2.fecha >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        AND c2.horas_uso_fin IS NOT NULL
        AND c2.horas_uso_fin > c2.horas_uso_inicio
    ) AS rendimiento_historico
FROM maquinaria m
JOIN combustible c ON m.id = c.maquinaria_id
WHERE c.fecha >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
AND c.horas_uso_fin IS NOT NULL
AND c.horas_uso_fin > c.horas_uso_inicio
GROUP BY m.id
HAVING rendimiento_actual > rendimiento_historico * 1.2
");
$alertas_consumo = $stmt_alertas->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Análisis de Rendimiento - Combustible</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4 text-center">Análisis de Rendimiento de Combustible</h2>

    <!-- Tabla de rendimiento -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Estadísticas por Máquina</div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Máquina</th>
                        <th>Tipo</th>
                        <th>Total Cargas</th>
                        <th>Total Litros</th>
                        <th>Total Costo ($)</th>
                        <th>Rendimiento Promedio (L/H)</th>
                        <th>Costo Promedio por Hora ($)</th>
                        <th>Última Carga</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($analisis as $fila): ?>
                        <tr>
                            <td><?= htmlspecialchars($fila['maquina']) ?></td>
                            <td><?= htmlspecialchars($fila['tipo']) ?></td>
                            <td><?= $fila['total_cargas'] ?></td>
                            <td><?= number_format($fila['total_litros'], 2) ?></td>
                            <td><?= number_format($fila['total_costo'], 2) ?></td>
                            <td><?= number_format($fila['rendimiento_promedio'], 2) ?></td>
                            <td><?= number_format($fila['costo_promedio_hora'], 2) ?></td>
                            <td><?= htmlspecialchars($fila['ultima_carga']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Gráfico de rendimiento -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">Gráfico de Rendimiento Promedio</div>
        <div class="card-body">
            <canvas id="graficoRendimiento"></canvas>
        </div>
    </div>

    <!-- Alertas -->
    <div class="card">
        <div class="card-header bg-danger text-white">Alertas de Consumo Excesivo</div>
        <div class="card-body">
            <?php if (count($alertas_consumo) > 0): ?>
                <ul class="list-group">
                    <?php foreach ($alertas_consumo as $alerta): ?>
                        <li class="list-group-item">
                            ⚠️ <strong><?= htmlspecialchars($alerta['maquina']) ?></strong> presenta un consumo
                            un <strong>20% mayor</strong> al promedio histórico (actual: 
                            <?= number_format($alerta['rendimiento_actual'], 2) ?> L/h vs histórico: 
                            <?= number_format($alerta['rendimiento_historico'], 2) ?> L/h)
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-success">✅ No hay alertas de consumo excesivo.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Script del gráfico -->
<script>
const ctx = document.getElementById('graficoRendimiento');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($analisis, 'maquina')) ?>,
        datasets: [{
            label: 'Rendimiento Promedio (L/H)',
            data: <?= json_encode(array_column($analisis, 'rendimiento_promedio')) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.7)',
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            title: { display: true, text: 'Rendimiento Promedio por Máquina' }
        }
    }
});
</script>
</body>
</html>
