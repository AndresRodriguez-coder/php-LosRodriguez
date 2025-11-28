<?php
// backend/api/pago.php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth/verificar_sesion.php';

$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Método no permitido']); exit; }

$d = json_decode(file_get_contents('php://input'), true);
if (empty($d['pedido_id']) || empty($d['monto'])) { http_response_code(400); echo json_encode(['error'=>'Datos faltantes']); exit; }

// aquí podrías integrar pasarela real (Stripe, PayU, etc.). Este es un simulador:
$pedido_id = (int)$d['pedido_id'];
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
$stmt->execute([$pedido_id]);
$pedido = $stmt->fetch();
if (!$pedido) { http_response_code(404); echo json_encode(['error'=>'Pedido no encontrado']); exit; }

// marcar como pagado
$u = $pdo->prepare("UPDATE pedidos SET estado = 'pagado', metodo_pago = ? WHERE id = ?");
$u->execute([$d['metodo'] ?? 'simulado', $pedido_id]);

echo json_encode(['mensaje'=>'Pago simulado exitoso','pedido_id'=>$pedido_id]);
?>
