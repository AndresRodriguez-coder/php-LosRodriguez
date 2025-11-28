<?php
// backend/api/animales.php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth/verificar_sesion.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // filtros opcionales: arete, especie, activo
    $params = [];
    $sql = "SELECT a.*, p.nombre AS padre_nombre, m.nombre AS madre_nombre
            FROM animales a
            LEFT JOIN animales p ON a.padre_id = p.id
            LEFT JOIN animales m ON a.madre_id = m.id
            WHERE 1=1";

    if (!empty($_GET['arete'])) {
        $sql .= " AND a.arete LIKE ?";
        $params[] = '%' . $_GET['arete'] . '%';
    }
    if (!empty($_GET['especie'])) {
        $sql .= " AND a.especie = ?";
        $params[] = $_GET['especie'];
    }
    if (isset($_GET['activo'])) {
        $sql .= " AND a.activo = ?";
        $params[] = $_GET['activo'] ? 1 : 0;
    }

    $sql .= " ORDER BY a.arete ASC LIMIT 200";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    // validaciones básicas
    if (empty($data['arete']) || empty($data['especie']) || empty($data['raza']) || empty($data['sexo']) || empty($data['fecha_nacimiento'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Campos requeridos faltantes']);
        exit;
    }
    $sql = "INSERT INTO animales (arete, especie, raza, sexo, fecha_nacimiento, peso_actual, foto, padre_id, madre_id, activo)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $data['arete'],
        $data['especie'],
        $data['raza'],
        $data['sexo'],
        $data['fecha_nacimiento'],
        $data['peso_actual'] ?? null,
        $data['foto'] ?? null,
        $data['padre_id'] ?? null,
        $data['madre_id'] ?? null,
        isset($data['activo']) ? (int)$data['activo'] : 1
    ]);
    echo json_encode(['mensaje' => 'Animal registrado', 'id' => $pdo->lastInsertId()]);
    exit;
}

if ($method === 'PUT') {
    // actualizar
    parse_str(file_get_contents('php://input'), $put);
    if (empty($put['id'])) { http_response_code(400); echo json_encode(['error'=>'ID requerido']); exit; }
    $sql = "UPDATE animales SET arete=?, especie=?, raza=?, sexo=?, fecha_nacimiento=?, peso_actual=?, foto=?, padre_id=?, madre_id=?, activo=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $put['arete'] ?? null,
        $put['especie'] ?? null,
        $put['raza'] ?? null,
        $put['sexo'] ?? null,
        $put['fecha_nacimiento'] ?? null,
        $put['peso_actual'] ?? null,
        $put['foto'] ?? null,
        $put['padre_id'] ?? null,
        $put['madre_id'] ?? null,
        isset($put['activo']) ? (int)$put['activo'] : 1,
        $put['id']
    ]);
    echo json_encode(['mensaje' => 'Animal actualizado']);
    exit;
}

if ($method === 'DELETE') {
    if (empty($_GET['id'])) { http_response_code(400); echo json_encode(['error'=>'ID requerido']); exit; }
    $stmt = $pdo->prepare("DELETE FROM animales WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    echo json_encode(['mensaje' => 'Animal eliminado']);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Método no permitido']);
?>
