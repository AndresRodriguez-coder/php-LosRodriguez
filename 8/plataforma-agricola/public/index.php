<?php
require_once '../includes/response.php';

$path = $_GET['path'] ?? '';

switch (true) {
  case str_starts_with($path, 'usuarios/'):
    require_once "../modules/$path.php";
    break;

  case str_starts_with($path, 'cursos/'):
    require_once "../modules/$path.php";
    break;

  case str_starts_with($path, 'lecciones/'):
    require_once "../modules/$path.php";
    break;

  case str_starts_with($path, 'evaluaciones/'):
    require_once "../modules/$path.php";
    break;

  default:
    jsonResponse(['error' => 'Ruta no encontrada'], 404);
}
