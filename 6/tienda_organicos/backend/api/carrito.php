<?php
// backend/api/carrito.php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth/verificar_sesion.php';

$usuario_id = $_SESSION['usuario_id'];
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->prepare("SELECT c.*, p.nombre, p.precio, p.foto FROM carrito_items c JOIN productos p ON c.producto_id = p.id WHERE c.usuario_id = ?");
    $stmt->execute([$usuario_id]);
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($method === 'POST') {
    $d = json_decode(file_get_contents('php://input'), true);
    if (empty($d['producto_id']) || empty($d['cantidad'])) { http_response_code(400); echo json_encode(['error'=>'Datos faltantes']); exit; }
    // si ya existe, actualizar cantidad
    $stmt = $pdo->prepare("SELECT id, cantidad FROM carrito_items WHERE usuario_id = ? AND producto_id = ?");
    $stmt->execute([$usuario_id, $d['producto_id']]);
    $row = $stmt->fetch();
    if ($row) {
        $nueva = $row['cantidad'] + (int)$d['cantidad'];
        $u = $pdo->prepare("UPDATE carrito_items SET cantidad = ? WHERE id = ?");
        $u->execute([$nueva, $row['id']]);
        echo json_encode(['mensaje'=>'Cantidad actualizada']);
    } else {
        $ins = $pdo->prepare("INSERT INTO carrito_items (usuario_id, producto_id, cantidad) VALUES (?, ?, ?)");
        $ins->execute([$usuario_id, $d['producto_id'], $d['cantidad']]);
        echo json_encode(['mensaje'=>'Producto agregado al carrito']);
    }
    exit;
}

if ($method === 'PUT') {
    parse_str(file_get_contents('php://input'), $put);
    if (empty($put['id']) || !isset($put['cantidad'])) { http_response_code(400); echo json_encode(['error'=>'Datos faltantes']); exit; }
    $stmt = $pdo->prepare("UPDATE carrito_items SET cantidad = ? WHERE id = ?");
    $stmt->execute([(int)$put['cantidad'], $put['id']]);
    echo json_encode(['mensaje'=>'Carrito actualizado']);
    exit;
}

if ($method === 'DELETE') {
    if (empty($_GET['id'])) { http_response_code(400); echo json_encode(['error'=>'ID requerido']); exit; }
    $stmt = $pdo->prepare("DELETE FROM carrito_items WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    echo json_encode(['mensaje'=>'Item eliminado del carrito']);
    exit;
}

http_response_code(405);
echo json_encode(['error'=>'Método no permitido']);
?>
