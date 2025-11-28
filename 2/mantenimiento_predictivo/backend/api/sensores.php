<?php
header("Content-Type: application/json");
require_once "../config/database.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    case 'GET':
        // Obtener todos los sensores con su equipo asociado
        $query = "SELECT s.*, e.nombre AS equipo_nombre 
                  FROM sensores s 
                  JOIN equipos e ON e.id = s.equipo_id";
        $stmt = $pdo->query($query);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'POST':
        // Crear nuevo sensor
        $data = json_decode(file_get_contents("php://input"), true);
        $sql = "INSERT INTO sensores (equipo_id, tipo, limite_alerta) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$data['equipo_id'], $data['tipo'], $data['limite_alerta']]);
        echo json_encode(['mensaje' => 'Sensor registrado con éxito']);
        break;

    case 'DELETE':
        // Eliminar sensor
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'ID de sensor requerido']);
            exit;
        }
        $id = $_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM sensores WHERE id=?");
        $stmt->execute([$id]);
        echo json_encode(['mensaje' => 'Sensor eliminado']);
        break;
}
?>
