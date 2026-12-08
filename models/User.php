<?php
class User extends Model {
    public function __construct() {
        parent::__construct();
    }

    function get_info_by_username($data) {
        $this->sql = "SELECT * FROM usuario WHERE username = ?";
        return $this->findOne($data);
    }

    function existe_cedula($cedula, $exclude_id = null) {
        $this->sql = "SELECT id FROM usuario WHERE cedula = ?";
        $params = array($cedula);
        if ($exclude_id) {
            $this->sql .= " AND id != ?";
            $params[] = $exclude_id;
        }
        $this->sql .= " LIMIT 1";
        $result = $this->findOne($params);
        return !empty($result);
    }

    public function delete_user($data) {
        $this->sql = "DELETE FROM usuario WHERE id = ?";
        return $this->delete($data);
    }

    public function disable_user($data) {
        $this->sql = "UPDATE usuario SET status = 0 WHERE id = ?";
        return $this->update($data);
    }

    function get_all() {
        $this->sql = "SELECT u.id, u.username, u.cedula, u.nombre, u.apellido, u.correo, r.rol, u.status
                      FROM usuario u
                      JOIN rol r ON u.rol = r.id";
        return $this->findAll();
    }

    public function enable_user($data) {
        $this->sql = "UPDATE usuario SET status = 1 WHERE id = ?";
        return $this->update($data);
    }

    function save($data) {
        $data = self::_upperNombreApellido($data);
        $this->sql = "INSERT INTO usuario (username, password, cedula, nombre, apellido, correo, status, force_password_change, rol)
                      VALUES (?, ?, ?, ?, ?, ?, 1, 1, ?)";
        return $this->insert($data);
    }

    function save_update($data) {
        $data = self::_upperNombreApellido($data);
        $this->sql = "UPDATE usuario SET username = ?, password = ?, rol = ?, nombre = ?, apellido = ?,
                      force_password_change = '0', correo = ? WHERE id = ?";
        return $this->update($data);
    }

    private static function _upperNombreApellido($data) {
        foreach (['nombre', 'apellido'] as $k) {
            if (isset($data[$k]) && is_string($data[$k]) && $data[$k] !== '') {
                $data[$k] = mb_strtoupper($data[$k], 'UTF-8');
            }
        }
        return $data;
    }

    function actualizar_password($data) {
        $this->sql = "UPDATE usuario SET password = ? WHERE id = ?";
        return $this->update($data);
    }

    function update_foto($data) {
        $this->sql = "UPDATE usuario SET foto = ? WHERE id = ?";
        return $this->update($data);
    }

    function get_info($id = null) {
        $this->sql = "SELECT * FROM usuario WHERE id = ?";
        if ($id != null) return $this->findOne($id);
        return $this->findOne($this->session->userdata('user_id'));
    }

    function get_preguntas() {
        $this->sql = "SELECT id, pregunta FROM pregunta";
        return $this->findAll();
    }

    function get_roles() {
        $this->sql = "SELECT id, rol FROM rol ORDER BY id";
        return $this->findAll();
    }

    function existe_rol($id) {
        $this->sql = "SELECT id FROM rol WHERE id = ? LIMIT 1";
        return !empty($this->findOne(["id" => $id]));
    }

    function get_respuestas_usuario($usuario_id) {
        $this->sql = "SELECT pregunta_id, respuesta FROM respuesta WHERE usuario_id = ?";
        return $this->findAll(["usuario_id" => $usuario_id]);
    }

    function is_logged_in() {
        return $this->session->userdata('user_id') != false;
    }
}
