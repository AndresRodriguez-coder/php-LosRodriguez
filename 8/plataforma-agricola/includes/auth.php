<?php
session_start();

function verificarSesion() {
  if (!isset($_SESSION['usuario_id'])) {
    jsonResponse(['error' => 'No autorizado'], 401);
  }
}
