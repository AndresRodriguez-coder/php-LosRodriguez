<?php
function obtener_alertas_mantenimiento($pdo) {
    // Consulta para obtener máquinas que necesitan mantenimiento
    $stmt = $pdo->prepare("
        SELECT
            m.id, m.tipo, m.marca, m.modelo, m.horas_uso,
            COALESCE(MAX(man.fecha_realizado), m.fecha_registro) as ultimo_mantenimiento,
            -- Calcular días desde último mantenimiento
            DATEDIFF(CURDATE(), COALESCE(MAX(man.fecha_realizado), m.fecha_registro)) as dias_sin_mantenimiento,
            -- Determinar tipo de alerta
            CASE
                WHEN m.horas_uso % 500 = 0 AND m.horas_uso > 0 THEN 'SERVICIO_MAYOR'
                WHEN m.horas_uso % 250 = 0 AND m.horas_uso > 0 THEN 'SERVICIO_MENOR'
                WHEN DATEDIFF(CURDATE(), COALESCE(MAX(man.fecha_realizado), m.fecha_registro)) >= 365 THEN 'REVISION_TECNICA'
                WHEN DATEDIFF(CURDATE(), COALESCE(MAX(man.fecha_realizado), m.fecha_registro)) >= 90 THEN 'REVISION_PREVENTIVA'
                ELSE NULL
            END as tipo_alerta,
            -- Nivel de urgencia
            CASE
                WHEN DATEDIFF(CURDATE(), COALESCE(MAX(man.fecha_realizado), m.fecha_registro)) >= 365 THEN 'CRITICO'
                WHEN DATEDIFF(CURDATE(), COALESCE(MAX(man.fecha_realizado), m.fecha_registro)) >= 180 THEN 'ALTO'
                WHEN DATEDIFF(CURDATE(), COALESCE(MAX(man.fecha_realizado), m.fecha_registro)) >= 90 THEN 'MEDIO'
                ELSE 'BAJO'
            END as urgencia
        FROM maquinaria m
        LEFT JOIN mantenimientos man ON m.id = man.maquinaria_id
        WHERE m.estado != 'baja_tecnica'
        GROUP BY m.id
        HAVING tipo_alerta IS NOT NULL
        ORDER BY urgencia DESC, dias_sin_mantenimiento DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

function mostrar_alertas($alertas) {
    if (empty($alertas)) {
        echo '<div class="alert alert-success text-center">✅ No hay alertas de mantenimiento pendientes.</div>';
        return;
    }

    echo '<div class="alert alert-warning"><h5 class="mb-3">⚠️ Alertas de mantenimiento detectadas:</h5><ul class="list-group">';
    
    foreach ($alertas as $a) {
        echo '<li class="list-group-item d-flex justify-content-between align-items-center">';
        echo "<strong>{$a['tipo']} {$a['marca']} {$a['modelo']}</strong>";
        echo "<span class='badge bg-danger'>{$a['tipo_alerta']} ({$a['urgencia']})</span>";
        echo '</li>';
    }

    echo '</ul></div>';
}
?>
