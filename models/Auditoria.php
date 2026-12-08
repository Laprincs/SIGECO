<?php
class Auditoria extends Model {
    public function __construct() {
        parent::__construct();
    }

    function registrar($data) {
        $this->sql = "INSERT INTO auditoria (usuario_id, accion, tabla, registro_id, datos_antiguos, datos_nuevos, ip, fecha)
                      VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        return $this->insert($data);
    }

    function get_all($limit = 100) {
        $this->sql = "SELECT a.*, u.nombre, u.apellido, u.username
                      FROM auditoria a
                      LEFT JOIN usuario u ON a.usuario_id = u.id
                      ORDER BY a.fecha DESC
                      LIMIT $limit";
        return $this->findAll();
    }

    function get_by_tabla($tabla, $limit = 50) {
        $this->sql = "SELECT a.*, u.nombre, u.apellido
                      FROM auditoria a
                      LEFT JOIN usuario u ON a.usuario_id = u.id
                      WHERE a.tabla = ?
                      ORDER BY a.fecha DESC
                      LIMIT $limit";
        return $this->findOne(["tabla" => $tabla]);
    }

    function get_by_usuario($usuario_id, $limit = 50) {
        $this->sql = "SELECT a.*, u.nombre, u.apellido
                      FROM auditoria a
                      LEFT JOIN usuario u ON a.usuario_id = u.id
                      WHERE a.usuario_id = ?
                      ORDER BY a.fecha DESC
                      LIMIT $limit";
        return $this->findOne(["usuario_id" => $usuario_id]);
    }

    function count_total() {
        $this->sql = "SELECT COUNT(*) as total FROM auditoria";
        $result = $this->findOne();
        return $result ? $result->total : 0;
    }

    function delete_registro($data) {
        $this->sql = "DELETE FROM auditoria WHERE id = ?";
        return parent::delete($data);
    }

    function limpiar_todo() {
        $total = $this->count_total();
        $this->db->query("DELETE FROM auditoria");
        return $total;
    }
}
