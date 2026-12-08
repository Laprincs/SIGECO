<?php
class Respuesta extends Model {
    public function __construct() {
        parent::__construct();
    }

    function get_info_by_user_id($data) {
        $this->sql = "SELECT pregunta.id AS pregunta_id, respuesta.id AS respuesta_id, pregunta.*, respuesta.*
                      FROM respuesta
                      JOIN pregunta ON respuesta.pregunta_id = pregunta.id
                      WHERE usuario_id = ?";
        return $this->findAll($data);
    }

    function save($data) {
        $this->sql = "INSERT INTO respuesta (pregunta_id, usuario_id, respuesta) VALUES (?, ?, ?)";
        return $this->insert($data);
    }

    function eliminar($data) {
        $this->sql = "DELETE FROM respuesta WHERE usuario_id = ?";
        return $this->delete($data);
    }
}