<?php
class Cilindro extends Model {
    public function __construct() {
        parent::__construct();
    }

    function get_all() {
        $this->sql = "SELECT * FROM jefe_de_familia";
        return $this->findAll();
    }

    function get_empresas() {
        $this->sql = "SELECT id, empresa FROM empresa";
        return $this->findAll();
    }

    function get_tipos_boca() {
        $this->sql = "SELECT id, tipo_de_boca FROM tipo_de_boca";
        return $this->findAll();
    }

    function get_tamanos() {
        $this->sql = "SELECT id, tamano, precio FROM tamano";
        return $this->findAll();
    }

    function get_calles() {
        $this->sql = "SELECT id, nombre_calle FROM calle ORDER BY nombre_calle";
        return $this->findAll();
    }

    function get_jefes_activos() {
        $this->sql = "SELECT id, cedula, nombre, apellido FROM jefe_de_familia WHERE status = 1";
        return $this->findAll();
    }

    function save($data) {
        $this->sql = "INSERT INTO cilindro (empresa, tipo_de_boca, tamano, cantidad, jefe_de_familia_id)
                      VALUES (?, ?, ?, ?, ?)";
        return $this->insert($data);
    }

    function save_multiple($registros) {
        $guardados = 0;
        foreach ($registros as $data) {
            if ($this->save($data)) {
                $guardados++;
            }
        }
        return $guardados;
    }

    function get_cilindros() {
        $this->sql = "SELECT c.id, c.cantidad, c.creado, c.modificado,
                             c.jefe_de_familia_id,
                             e.empresa, tb.tipo_de_boca, t.tamano, t.precio,
                             j.nombre, j.apellido, j.cedula
                      FROM cilindro c
                      LEFT JOIN empresa e ON c.empresa = e.id
                      LEFT JOIN tipo_de_boca tb ON c.tipo_de_boca = tb.id
                      LEFT JOIN tamano t ON c.tamano = t.id
                      LEFT JOIN jefe_de_familia j ON c.jefe_de_familia_id = j.id
                      ORDER BY j.apellido, j.nombre, c.id DESC";
        return $this->findAll();
    }

    function get_cilindros_by_jefe($jefe_id) {
        $this->sql = "SELECT c.id, c.empresa, c.tipo_de_boca, c.tamano, c.cantidad,
                             e.empresa AS nombre_empresa, tb.tipo_de_boca AS nombre_boca, t.tamano AS nombre_tamano
                      FROM cilindro c
                      LEFT JOIN empresa e ON c.empresa = e.id
                      LEFT JOIN tipo_de_boca tb ON c.tipo_de_boca = tb.id
                      LEFT JOIN tamano t ON c.tamano = t.id
                      WHERE jefe_de_familia_id = ?";
        return $this->findAll(["jefe_de_familia_id" => $jefe_id]);
    }

    function get_jefe_by_id($jefe_id) {
        $this->sql = "SELECT * FROM jefe_de_familia WHERE id = ?";
        return $this->findOne(["id" => $jefe_id]);
    }

    function get_cilindro_by_id($id) {
        $this->sql = "SELECT * FROM cilindro WHERE id = ?";
        return $this->findOne(["id" => $id]);
    }

    function update_cilindro($id, $data) {
        $this->sql = "UPDATE cilindro SET empresa = ?, tipo_de_boca = ?, tamano = ?, cantidad = ?
                      WHERE id = ?";
        $data["id"] = $id;
        return $this->update($data);
    }

    function delete_cilindro($id) {
        $this->sql = "DELETE FROM cilindro WHERE id = ?";
        return $this->delete(["id" => $id]);
    }

    function delete_cilindros_by_jefe($jefe_id) {
        $cilindros = $this->get_cilindros_by_jefe($jefe_id);
        $eliminados = 0;
        foreach ($cilindros as $c) {
            if ($this->delete_cilindro($c->id)) {
                $eliminados++;
            }
        }
        return $eliminados;
    }

    function get_bombona_data_by_cedula($cedula) {
        $sql = "SELECT t.id AS bombona_id, t.tamano, t.precio,
                SUM(c.cantidad) AS cantidad
                FROM cilindro c
                JOIN tamano t ON t.id = c.tamano
                WHERE c.jefe_de_familia_id = (SELECT id FROM jefe_de_familia WHERE cedula = ? LIMIT 1)
                GROUP BY t.id, t.tamano, t.precio";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $cedula);
        $stmt->execute();
        $result = $stmt->get_result();
        $stack = [];
        while ($obj = $result->fetch_object()) $stack[] = $obj;
        return $stack;
    }

    function get_bombona_data_by_jefe($jefe_id) {
        $sql = "SELECT t.id AS bombona_id, t.tamano, t.precio,
                SUM(c.cantidad) AS cantidad
                FROM cilindro c
                JOIN tamano t ON t.id = c.tamano
                WHERE c.jefe_de_familia_id = ?
                GROUP BY t.id, t.tamano, t.precio";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $jefe_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stack = [];
        while ($obj = $result->fetch_object()) $stack[] = $obj;
        return $stack;
    }

    function get_stock_tamano($tamano_id, $jefe_id) {
        $sql = "SELECT SUM(c.cantidad) AS cantidad, t.tamano, t.precio
                FROM cilindro c
                JOIN tamano t ON t.id = c.tamano
                WHERE c.tamano = ? AND c.jefe_de_familia_id = ?
                GROUP BY t.id, t.tamano, t.precio";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $tamano_id, $jefe_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) return $result->fetch_object();
        return false;
    }
}