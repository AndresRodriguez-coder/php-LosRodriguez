<?php
require_once '../../config/database.php';
require_once '../../includes/response.php';
$id = $_GET['curso_id'] ?? null;
if (!$id) jsonResponse(['error' => 'Falta curso_id'], 400);
$stmt = $pdo->prepare("SELECT * FROM lecciones WHERE curso_id = ?");
$stmt->execute([$id]);
jsonResponse($stmt->fetchAll(PDO::FETCH_ASSOC));
