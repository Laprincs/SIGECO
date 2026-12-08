<?php
class Configuracion extends Model {
    public function __construct() {
        parent::__construct();
    }

    function get_info_by_id($data) {
        $this->sql = "SELECT * FROM tamano WHERE id = ?";
        return $this->findOne($data);
    }

    function get_all() {
        $this->sql = "SELECT * FROM tamano";
        return $this->findAll();
    }

    function get_all2() {
        $this->sql = "SELECT * FROM metodo_de_pago";
        return $this->findAll();
    }

    function agregar_metodo($data) {
        $this->sql = "INSERT INTO metodo_de_pago (metodo_pago) VALUES (?)";
        return $this->insert($data);
    }

    function save_update($data) {
        $this->sql = "UPDATE tamano SET tamano = ?, precio = ? WHERE id = ?";
        return $this->update($data);
    }

    function delete_tamano($data) {
        $this->sql = "DELETE FROM tamano WHERE id = ?";
        return parent::delete($data);
    }

    function delete_metodo($data) {
        $this->sql = "DELETE FROM metodo_de_pago WHERE id = ?";
        return parent::delete($data);
    }

    function get_metodos_pago() {
        $this->sql = "SELECT id, metodo_pago FROM metodo_de_pago";
        return $this->findAll();
    }
}