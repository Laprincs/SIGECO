<?php
class Reporte extends Model {
    public function __construct() {
        parent::__construct();
    }

    function get_all_personas() {
        $this->sql = "
            SELECT CONCAT('j-', id) AS id, cedula, nombre, apellido, 'Jefe' AS tipo FROM jefe_de_familia
            UNION ALL
            SELECT CONCAT('c-', id) AS id, cedula, nombre, apellido, 'Carga' AS tipo FROM carga_familiar
            ORDER BY nombre ASC
        ";
        return $this->findAll();
    }

    function get_persona_por_id($id) {
        if (strpos($id, 'j-') === 0) {
            $real_id = (int) substr($id, 2);
            // Esquema nuevo: la calle vive en tabla `calle` (FK calle_id) -> exponer ->calle
            $this->sql = "SELECT j.*, COALESCE(c.nombre_calle, '') AS calle
                          FROM jefe_de_familia j
                          LEFT JOIN calle c ON c.id = j.calle_id
                          WHERE j.id = ?";
            $persona = $this->findOne(["j.id" => $real_id]);
            if ($persona) {
                $persona->tipo_persona = "Jefe";
                return $persona;
            }
        }

        if (strpos($id, 'c-') === 0) {
            $real_id = (int) substr($id, 2);
            // carga_familiar no tiene calle propia: tomarla (y la casa) del jefe
            $this->sql = "SELECT cf.*,
                                 COALESCE(c.nombre_calle, '') AS calle,
                                 COALESCE(jf.numero_de_casa, '') AS numero_de_casa
                          FROM carga_familiar cf
                          LEFT JOIN jefe_de_familia jf ON jf.id = cf.jefe_id
                          LEFT JOIN calle c ON c.id = jf.calle_id
                          WHERE cf.id = ?";
            $persona = $this->findOne(["cf.id" => $real_id]);
            if ($persona) {
                $persona->tipo_persona = "Carga";
                return $persona;
            }
        }

        return null;
    }
}