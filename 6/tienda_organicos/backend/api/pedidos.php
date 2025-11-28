<?php
// backend/api/pedidos.php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth/verificar_sesion.php';
require_once __DIR__ . '/../services/MailService.php';

$usuario_id = $_SESSION['usuario_id'];
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY creado_en DESC");
    $stmt->execute([$usuario_id]);
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($method === 'POST') {
    // Crear pedido: calcula total desde carrito, vacía carrito, crea items
    $d = json_decode(file_get_contents('php://input'), true);
    $direccion = $d['direccion'] ?? null;
    $metodo_pago = $d['metodo_pago'] ?? 'pendiente';

    // obtener carrito
    $stmt = $pdo->prepare("SELECT c.*, p.precio FROM carrito_items c JOIN productos p ON c.producto_id = p.id WHERE c.usuario_id = ?");
    $stmt->execute([$usuario_id]);
    $items = $stmt->fetchAll();
    if (!$items) { http_response_code(400); echo json_encode(['error'=>'Carrito vacío']); exit; }

    $total = 0;
    foreach ($items as $it) $total += $it['cantidad'] * $it['precio'];

    // crear pedido
    $ins = $pdo->prepare("INSERT INTO pedidos (usuario_id, total, estado, direccion_envio, metodo_pago) VALUES (?, ?, 'pendiente', ?, ?)");
    $ins->execute([$usuario_id, $total, $direccion, $metodo_pago]);
    $pedido_id = $pdo->lastInsertId();

    // insertar items
    $insItem = $pdo->prepare("INSERT INTO pedido_items (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
    foreach ($items as $it) {
        $insItem->execute([$pedido_id, $it['producto_id'], $it['cantidad'], $it['precio']]);
    }

    // vaciar carrito
    $del = $pdo->prepare("DELETE FROM carrito_items WHERE usuario_id = ?");
    $del->execute([$usuario_id]);

    // enviar correo al usuario (opcional)
    $mail = new MailService();
    $userStmt = $pdo->prepare("SELECT correo, nombre FROM usuarios WHERE id = ?");
    $userStmt->execute([$usuario_id]);
    $user = $userStmt->fetch();
    if ($user) {
        $subject = "Pedido creado #{$pedido_id}";
        $body = "Hola {$user['nombre']},<br><br>Tu pedido #{$pedido_id} fue creado. Total: {$total}.<br>Pronto recibirás información de envío.";
        $mail->send($user['correo'], $user['nombre'], $subject, $body);
    }

    echo json_encode(['mensaje'=>'Pedido creado','pedido_id'=>$pedido_id]);
    exit;
}

http_response_code(405);
echo json_encode(['error'=>'Método no permitido']);
?>
