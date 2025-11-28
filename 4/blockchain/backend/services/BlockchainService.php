<?php
// Simula una cadena de bloques local para registrar certificaciones
class BlockchainService {
    private $cadena = [];

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->inicializar();
    }

    private function inicializar() {
        $stmt = $this->pdo->query("SELECT * FROM transacciones ORDER BY id ASC");
        while ($fila = $stmt->fetch()) {
            $this->cadena[] = $fila;
        }
    }

    public function crearBloque($producto_id, $datos) {
        $hash_anterior = count($this->cadena) ? end($this->cadena)['hash_actual'] : '0000';
        $hash_actual = hash('sha256', $hash_anterior . json_encode($datos) . time());

        $sql = "INSERT INTO transacciones (producto_id, hash_anterior, hash_actual, datos)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$producto_id, $hash_anterior, $hash_actual, json_encode($datos)]);

        $bloque = [
            'producto_id' => $producto_id,
            'hash_anterior' => $hash_anterior,
            'hash_actual' => $hash_actual,
            'datos' => $datos
        ];
        $this->cadena[] = $bloque;
        return $bloque;
    }

    public function obtenerCadena() {
        return $this->cadena;
    }

    public function verificarIntegridad() {
        for ($i = 1; $i < count($this->cadena); $i++) {
            $prev = $this->cadena[$i - 1];
            $actual = $this->cadena[$i];
            $hash_calculado = hash('sha256', $prev['hash_actual'] . $actual['datos'] . strtotime($actual['fecha']));
            if ($hash_calculado !== $actual['hash_actual']) {
                return false;
            }
        }
        return true;
    }
}
?>
