<?php
// backend/api/productos.php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth/verificar_sesion.php';

$method = $_SERVER['REQUEST_METHOD'];

// GET: listar productos públicos o por agricultor (?agricultor_id=)
if ($method === 'GET') {
    $ag = $_GET['agricultor_id'] ?? null;
    if ($ag) {
        $stmt = $pdo->prepare("SELECT p.*, u.nombre AS agricultor FROM productos p JOIN usuarios u ON p.agricultor_id=u.id WHERE p.agricultor_id = ? ORDER BY p.creado_en DESC");
        $stmt->execute([$ag]);
    } else {
        $stmt = $pdo->query("SELECT p.*, u.nombre AS agricultor FROM productos p JOIN usuarios u ON p.agricultor_id=u.id WHERE p.publicado = 1 ORDER BY p.creado_en DESC");
    }
    echo json_encode($stmt->fetchAll());
    exit;
}

// POST: crear producto (agricultor)
if ($method === 'POST') {
    $d = json_decode(file_get_contents('php://input'), true);
    // agricultor_id se toma de sesión si el tipo es agricultor
    $agricultor_id = $_SESSION['usuario_tipo'] === 'agricultor' ? $_SESSION['usuario_id'] : ($d['agricultor_id'] ?? null);
    if (!$agricultor_id || empty($d['nombre']) || !isset($d['precio'])) {
        http_response_code(400);
        echo json_encode(['error'=>'Datos requeridos faltantes']);
        exit;
    }
    $stmt = $pdo->prepare("INSERT INTO productos (agricultor_id, nombre, descripcion, precio, stock, foto, publicado) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$agricultor_id, $d['nombre'], $d['descripcion'] ?? null, $d['precio'], $d['stock'] ?? 0, $d['foto'] ?? null, $d['publicado'] ?? 1]);
    echo json_encode(['mensaje'=>'Producto creado','id'=>$pdo->lastInsertId()]);
    exit;
}

// PUT: actualizar producto
if ($method === 'PUT') {
    parse_str(file_get_contents('php://input'), $put);
    if (empty($put['id'])) { http_response_code(400); echo json_encode(['error'=>'ID requerido']); exit; }
    $sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, foto=?, publicado=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$put['nombre'] ?? null, $put['descripcion'] ?? null, $put['precio'] ?? 0, $put['stock'] ?? 0, $put['foto'] ?? null, $put['publicado'] ?? 1, $put['id']]);
    echo json_encode(['mensaje'=>'Producto actualizado']);
    exit;
}

// DELETE: eliminar producto
if ($method === 'DELETE') {
    if (empty($_GET['id'])) { http_response_code(400); echo json_encode(['error'=>'ID requerido']); exit; }
    $stmt = $pdo->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    echo json_encode(['mensaje'=>'Producto eliminado']);
    exit;
}

http_response_code(405);
echo json_encode(['error'=>'Método no permitido']);
?>
