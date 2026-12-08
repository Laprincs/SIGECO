<?php
class Respaldo extends Model {
    public function __construct() {
        parent::__construct();
    }


    function get_all() {
        $this->sql = "SELECT respaldo.id AS id_respaldo, respaldo.*, usuario.* FROM respaldo JOIN usuario ON (respaldo.usuario_id = usuario.id) ORDER BY fecha_registro DESC";
        return $this->findAll();
    }

    function save_backup_data($data) {
        $this->sql = "INSERT INTO `respaldo`(`id`, `usuario_id`, `navegador`,`fecha_registro`, `url`) VALUES (null,?,?,?,?)";
        return $this->insert($data);
    }

    function delete_backup($data) {
        $this->sql = "DELETE FROM respaldo WHERE id = ?";
        return parent::delete($data);
    }

    function get_backup_by_id($id) {
        $sql = "SELECT * FROM respaldo WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) return $result->fetch_object();
        return null;
    }
}
