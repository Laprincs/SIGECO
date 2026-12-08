<?php
class RateLimit extends Model {
    public function __construct() {
        parent::__construct();
    }

    public function verificar($clave) {
        $this->limpiar_viejos();

        $stmt = $this->db->prepare("SELECT intentos, bloqueado_hasta FROM rate_limit WHERE clave = ?");
        $stmt->bind_param("s", $clave);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_object();
        $stmt->close();

        if (!$row) {
            return ["bloqueado" => false, "intentos" => 0, "segundos" => 0, "restantes" => 0];
        }

        $ahora = time();

        if ($row->bloqueado_hasta && $row->bloqueado_hasta > $ahora) {
            return ["bloqueado" => true, "intentos" => $row->intentos, "segundos" => $row->bloqueado_hasta - $ahora, "restantes" => 0];
        }

        if ($row->bloqueado_hasta && $row->bloqueado_hasta <= $ahora) {
            $this->limpiar($clave);
            return ["bloqueado" => false, "intentos" => 0, "segundos" => 0, "restantes" => 0];
        }

        return ["bloqueado" => false, "intentos" => $row->intentos, "segundos" => 0, "restantes" => 0];
    }

    public function registrar_fallo($clave, $max_intentos, $bloqueo_segundos) {
        $ahora = time();

        $stmt = $this->db->prepare(
            "INSERT INTO rate_limit (clave, intentos, bloqueado_hasta, actualizado)
             VALUES (?, 1, NULL, ?)
             ON DUPLICATE KEY UPDATE intentos = intentos + 1, actualizado = VALUES(actualizado)"
        );
        $stmt->bind_param("si", $clave, $ahora);
        $stmt->execute();
        $stmt->close();

        $stmt = $this->db->prepare("SELECT intentos FROM rate_limit WHERE clave = ?");
        $stmt->bind_param("s", $clave);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_object();
        $stmt->close();

        $intentos = $row ? (int)$row->intentos : 1;
        $restantes = $max_intentos - $intentos;

        if ($intentos >= $max_intentos) {
            $hasta = $ahora + $bloqueo_segundos;
            $stmt = $this->db->prepare(
                "UPDATE rate_limit SET bloqueado_hasta = ?, intentos = 0, actualizado = ?
                 WHERE clave = ? AND (bloqueado_hasta IS NULL OR bloqueado_hasta <= ?)"
            );
            $stmt->bind_param("iisi", $hasta, $ahora, $clave, $ahora);
            $stmt->execute();
            $stmt->close();

            return ["bloqueado" => true, "intentos" => $intentos, "segundos" => $bloqueo_segundos, "restantes" => 0];
        }

        return ["bloqueado" => false, "intentos" => $intentos, "segundos" => 0, "restantes" => $restantes];
    }

    public function limpiar($clave) {
        $stmt = $this->db->prepare("DELETE FROM rate_limit WHERE clave = ?");
        $stmt->bind_param("s", $clave);
        $stmt->execute();
        $stmt->close();
    }

    public function listar() {
        $result = $this->db->query("SELECT * FROM rate_limit ORDER BY actualizado DESC");
        $stack = array();
        while ($obj = $result->fetch_object()) {
            $stack[] = $obj;
        }
        return $stack;
    }

    public function limpiar_todos() {
        $this->db->query("DELETE FROM rate_limit");
        return $this->db->affected_rows;
    }

    private function limpiar_viejos() {
        $limite = time() - 86400;
        $stmt = $this->db->prepare(
            "DELETE FROM rate_limit WHERE actualizado < ? AND (bloqueado_hasta IS NULL OR bloqueado_hasta <= ?)"
        );
        $stmt->bind_param("ii", $limite, $limite);
        $stmt->execute();
        $stmt->close();
    }
}
