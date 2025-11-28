<?php
// maquinaria/crear.php
require_once '../includes/auth.php';
require_once '../config/database.php';
verificar_sesion();

if ($_POST) {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO maquinaria
            (tipo, marca, modelo, año, numero_serie, horas_uso, estado, fecha_registro)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        $resultado = $stmt->execute([
            $_POST['tipo'],
            $_POST['marca'],
            $_POST['modelo'],
            $_POST['año'],
            $_POST['numero_serie'],
            $_POST['horas_uso'],
            $_POST['estado']
        ]);

        if ($resultado) {
            $mensaje = "✅ Maquinaria registrada exitosamente.";
        } else {
            $error = "⚠️ Error al registrar la maquinaria.";
        }

    } catch (PDOException $e) {
        $error = "Error en la base de datos: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Maquinaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4">Registrar Nueva Maquinaria</h2>

    <?php if (isset($mensaje)): ?>
        <div class="alert alert-success"><?= $mensaje ?></div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo</label>
            <input type="text" class="form-control" name="tipo" required>
        </div>

        <div class="mb-3">
            <label for="marca" class="form-label">Marca</label>
            <input type="text" class="form-control" name="marca" required>
        </div>

        <div class="mb-3">
            <label for="modelo" class="form-label">Modelo</label>
            <input type="text" class="form-control" name="modelo" required>
        </div>

        <div class="mb-3">
            <label for="año" class="form-label">Año</label>
            <input type="number" class="form-control" name="año" min="1900" max="2100" required>
        </div>

        <div class="mb-3">
            <label for="numero_serie" class="form-label">Número de Serie</label>
            <input type="text" class="form-control" name="numero_serie" required>
        </div>

        <div class="mb-3">
            <label for="horas_uso" class="form-label">Horas de Uso</label>
            <input type="number" class="form-control" name="horas_uso" min="0">
        </div>

        <div class="mb-3">
            <label for="estado" class="form-label">Estado</label>
            <select class="form-select" name="estado" required>
                <option value="">Seleccione...</option>
                <option value="Disponible">Disponible</option>
                <option value="En mantenimiento">En mantenimiento</option>
                <option value="Ocupada">Ocupada</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
</body>
</html>
