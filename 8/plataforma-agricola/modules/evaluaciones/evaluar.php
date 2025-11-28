<?php
require_once '../../config/database.php';
require_once '../../includes/response.php';
$curso = $_POST['curso_id'] ?? 0;
$respuestas = $_POST['respuestas'] ?? [];

$stmt = $pdo->prepare("SELECT id, respuesta_correcta FROM evaluaciones WHERE curso_id = ?");
$stmt->execute([$curso]);
$preguntas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$correctas = 0;
foreach ($preguntas as $index => $p) {
  if (isset($respuestas[$index]) && $respuestas[$index] == $p['respuesta_correcta']) {
    $correctas++;
  }
}
jsonResponse(['correctas' => $correctas, 'total' => count($preguntas)]);
