<?php
// includes/sincronizacion.php
require_once '../config/sqlite_config.php'; // Aquí debe estar definida la clase SQLiteManager

class SincronizadorDatos {
    private $sqlite;
    private $mysql;
    private $log = [];

    public function __construct($mysql_pdo) {
        $this->sqlite = new SQLiteManager($mysql_pdo);
        $this->mysql = $mysql_pdo;
    }

    /**
     * Sincroniza todos los datos locales con el servidor
     */
    public function sincronizarTodo() {
        try {
            // 1️⃣ Verificar conexión
            if (!$this->sqlite->verificarConexionInternet()) {
                throw new Exception("No hay conexión a internet. No se puede sincronizar.");
            }

            $this->log[] = "Iniciando sincronización general...";

            // 2️⃣ Sincronizar maquinaria
            $this->sincronizarTabla('maquinaria_local', 'maquinaria');

            // 3️⃣ Sincronizar combustible
            $this->sincronizarTabla('combustible_local', 'combustible');

            // 4️⃣ Sincronizar mantenimientos
            $this->sincronizarTabla('mantenimientos_local', 'mantenimientos');

            $this->log[] = "✅ Sincronización completada correctamente.";

        } catch (Exception $e) {
            $this->log[] = "❌ Error general: " . $e->getMessage();
        }

        // Mostrar log
        return $this->log;
    }

    /**
     * Sincroniza una tabla específica de SQLite con su equivalente en MySQL
     */
    private function sincronizarTabla($tabla_local, $tabla_servidor) {
        $sqlite_conn = $this->sqlite->obtenerConexionSQLite();

        // 1️⃣ Obtener registros no sincronizados
        $stmt = $sqlite_conn->prepare("SELECT * FROM $tabla_local WHERE sincronizado = 0");
        $stmt->execute();
        $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($registros) === 0) {
            $this->log[] = "Tabla '$tabla_local': no hay registros pendientes.";
            return;
        }

        $this->log[] = "Tabla '$tabla_local': sincronizando " . count($registros) . " registros...";

        foreach ($registros as $r) {
            try {
                switch ($r['accion']) {
                    case 'INSERT':
                        $this->insertarEnServidor($tabla_servidor, $r);
                        break;
                    case 'UPDATE':
                        $this->actualizarEnServidor($tabla_servidor, $r);
                        break;
                    case 'DELETE':
                        $this->eliminarEnServidor($tabla_servidor, $r);
                        break;
                }

                // Marcar registro como sincronizado
                $upd = $sqlite_conn->prepare("UPDATE $tabla_local SET sincronizado = 1, fecha_modificacion = CURRENT_TIMESTAMP WHERE id = ?");
                $upd->execute([$r['id']]);

                $this->registrarLogSync($tabla_local, $r['id'], $r['accion'], "OK");

            } catch (Exception $e) {
                $this->registrarLogSync($tabla_local, $r['id'], $r['accion'], "ERROR", $e->getMessage());
                $this->log[] = "❌ Error en $tabla_local ID {$r['id']}: " . $e->getMessage();
            }
        }
    }

    /**
     * Inserta un registro en el servidor
     */
    private function insertarEnServidor($tabla_servidor, $data) {
        // Quitar campos que no existen en la tabla remota
        unset($data['id'], $data['sincronizado'], $data['accion'], $data['fecha_modificacion'], $data['fecha_registro']);
        $campos = array_keys($data);
        $placeholders = array_map(fn($c) => ":$c", $campos);

        $sql = "INSERT INTO $tabla_servidor (" . implode(',', $campos) . ")
                VALUES (" . implode(',', $placeholders) . ")";
        $stmt = $this->mysql->prepare($sql);
        $stmt->execute($data);
    }

    /**
     * Actualiza un registro existente en el servidor
     */
    private function actualizarEnServidor($tabla_servidor, $data) {
        if (empty($data['id_servidor'])) {
            throw new Exception("No se puede actualizar: falta id_servidor.");
        }

        unset($data['id'], $data['sincronizado'], $data['accion'], $data['fecha_modificacion'], $data['fecha_registro']);
        $id_servidor = $data['id_servidor'];
        unset($data['id_servidor']);

        $campos = array_keys($data);
        $set = implode(', ', array_map(fn($c) => "$c = :$c", $campos));

        $sql = "UPDATE $tabla_servidor SET $set WHERE id = :id";
        $stmt = $this->mysql->prepare($sql);
        $data['id'] = $id_servidor;
        $stmt->execute($data);
    }

    /**
     * Elimina un registro en el servidor
     */
    private function eliminarEnServidor($tabla_servidor, $data) {
        if (empty($data['id_servidor'])) {
            throw new Exception("No se puede eliminar: falta id_servidor.");
        }
        $sql = "DELETE FROM $tabla_servidor WHERE id = ?";
        $stmt = $this->mysql->prepare($sql);
        $stmt->execute([$data['id_servidor']]);
    }

    /**
     * Registra los resultados de sincronización en SQLite (tabla sync_log)
     */
    private function registrarLogSync($tabla, $registro_id, $accion, $resultado, $error = null) {
        $sqlite_conn = $this->sqlite->obtenerConexionSQLite();
        $stmt = $sqlite_conn->prepare("
            INSERT INTO sync_log (tabla, registro_id, accion, resultado, error_message)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$tabla, $registro_id, $accion, $resultado, $error]);
    }
}
?>
