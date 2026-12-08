<?php
class Jefe extends Model {
    public function __construct() {
        parent::__construct();
    }

    function get_info_by_id($data) {
        $this->sql = "SELECT * FROM jefe_de_familia WHERE id = ?";
        return $this->findOne($data);
    }

    function get_cargas_by_jefe($jefe_id = null) {
        $sql = "SELECT cf.id, cf.cedula, cf.nombre, cf.apellido,
                      cf.nombre AS nombre_carga, cf.apellido AS apellido_carga,
                      cf.fecha_de_nacimiento, cf.edad, cf.genero, cf.telefono, cf.correo,
                      cf.discapacidad, cf.tipo_discapacidad_id, cf.estudia, cf.que_estudia_id,
                      cf.nivel_de_estudio_id, cf.sabe_leer, cf.sabe_escribir, cf.trabaja,
                      cf.ocupacion_id, cf.parentesco_id, p.valor AS parentesco,
                      j.nombre AS nombre_jefe, j.apellido AS apellido_jefe
                      FROM carga_familiar cf
                      JOIN jefe_de_familia j ON cf.jefe_id = j.id
                      LEFT JOIN parentesco p ON p.id = cf.parentesco_id";
        if ($jefe_id) {
            $sql .= " WHERE cf.jefe_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("i", $jefe_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $stack = [];
            while ($obj = $result->fetch_object()) $stack[] = $obj;
            return $stack;
        }
        $this->sql = $sql;
        return $this->findAll();
    }

    function get_all() {
        $this->sql = "SELECT j.id, j.cedula, j.nombre, j.apellido, j.genero, j.fecha_de_nacimiento,
                      j.telefono, j.correo, j.numero_de_casa,
                      j.lider_de_calle, j.discapacidad,
                      j.sabe_leer, j.sabe_escribir, c.nombre_calle
                      FROM jefe_de_familia j
                      JOIN calle c ON j.calle_id = c.id
                      WHERE j.status = 1";
        return $this->findAll();
    }

    function delete_status($data) {
        $this->sql = "UPDATE jefe_de_familia SET status = 0 WHERE id = ?";
        return $this->update($data);
    }

    function save($data) {
        $data = self::_upperNombreApellido($data);
        $this->sql = "INSERT INTO jefe_de_familia (
            cedula, nombre, apellido, fecha_de_nacimiento, edad, genero, telefono, correo,
            calle_id, numero_de_casa, estado_id, municipio_id, parroquia_id, lider_de_calle,
            discapacidad, tipo_discapacidad_id, nivel_de_estudio_id, estudia, que_estudia_id, trabaja, ocupacion_id,
            sabe_leer, sabe_escribir, codigo_carnet, serial_carnet, status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";
        return $this->insert($data);
    }

    function save_carga_familiar($data) {
        $jefe_id = isset($data["jefe_id"]) ? $data["jefe_id"] : null;
        if (!$jefe_id) return false;

        $data = self::_upperNombreApellido($data);
        $this->sql = "INSERT INTO carga_familiar (
            jefe_id, cedula, nombre, apellido, fecha_de_nacimiento, edad, genero, telefono, correo,
            discapacidad, tipo_discapacidad_id, estudia, que_estudia_id, nivel_de_estudio_id, sabe_leer,
            sabe_escribir, trabaja, ocupacion_id, parentesco_id
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        return $this->insert($data);
    }

    public function update_jefe($data) {
        $data = self::_upperNombreApellido($data);
        $this->sql = "UPDATE jefe_de_familia SET
        cedula = ?, nombre = ?, apellido = ?, fecha_de_nacimiento = ?, edad = ?,
        genero = ?, telefono = ?, correo = ?, calle_id = ?, numero_de_casa = ?,
        estado_id = ?, municipio_id = ?, parroquia_id = ?, lider_de_calle = ?,
        discapacidad = ?, tipo_discapacidad_id = ?, nivel_de_estudio_id = ?,
        sabe_leer = ?, sabe_escribir = ?, estudia = ?, que_estudia_id = ?,
        trabaja = ?, ocupacion_id = ?, codigo_carnet = ?, serial_carnet = ?
        WHERE id = ?";
        return $this->update($data);
    }

    public function update_carga($data) {
        $data = self::_upperNombreApellido($data);
        $this->sql = "UPDATE carga_familiar SET
        nombre = ?, apellido = ?, cedula = ?, fecha_de_nacimiento = ?, edad = ?,
        genero = ?, telefono = ?, correo = ?, discapacidad = ?, tipo_discapacidad_id = ?,
        estudia = ?, que_estudia_id = ?, nivel_de_estudio_id = ?, sabe_leer = ?,
        sabe_escribir = ?, trabaja = ?, ocupacion_id = ?, parentesco_id = ?
        WHERE id = ?";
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

    public function delete_carga($data) {
        $this->sql = "DELETE FROM carga_familiar WHERE id = ?";
        return $this->delete($data);
    }

    function get_calles() {
        $this->sql = "SELECT * FROM calle";
        return $this->findAll();
    }

    function get_all_calles() {
        $this->sql = "SELECT id, nombre_calle FROM calle";
        return $this->findAll();
    }

    private function _tablas_catalogo() {
        return ["estado", "municipio", "parroquia", "parentesco", "nivel_de_estudio",
                "tipo_discapacidad", "ocupacion", "que_estudia"];
    }

    function get_catalogo($tabla) {
        if (!in_array($tabla, $this->_tablas_catalogo(), true)) return [];
        $this->sql = "SELECT id, valor, grupo, grupo_orden FROM $tabla ORDER BY grupo_orden, valor";
        return $this->findAll() ?: [];
    }

    /**
     * Agrupa un catalogo por la columna `grupo` para renderizar
     * <optgroup> en los select. Los registros sin grupo (o todas
     * las tablas que no usan grupos) quedan en un unico bloque
     * sin encabezado, conservando el orden en que llegaron.
     */
    function agrupar_catalogo($catalogo) {
        $grupos = [];
        foreach ($catalogo as $op) {
            $clave = (!empty($op->grupo)) ? $op->grupo : '';
            if (!isset($grupos[$clave])) $grupos[$clave] = [];
            $grupos[$clave][] = $op;
        }
        return $grupos;
    }

    function get_catalogos() {
        $catalogos = [];
        foreach ($this->_tablas_catalogo() as $tabla) {
            $catalogos[$tabla] = $this->get_catalogo($tabla);
        }
        return $catalogos;
    }

    function existe_en_catalogo($tabla, $id) {
        if (!in_array($tabla, $this->_tablas_catalogo(), true)) return false;
        if ($id === null || $id === '' || !ctype_digit((string) $id)) return false;
        $this->sql = "SELECT id FROM $tabla WHERE id = ? LIMIT 1";
        return !empty($this->findOne(["id" => $id]));
    }

    function existe_cedula($cedula, $exclude_id = null) {
        $this->sql = "SELECT id FROM jefe_de_familia WHERE cedula = ?";
        $params = array($cedula);
        if ($exclude_id) {
            $this->sql .= " AND id != ?";
            $params[] = $exclude_id;
        }
        $this->sql .= " LIMIT 1";
        $result = $this->findOne($params);
        return !empty($result);
    }

    function get_persona_by_cedula($cedula) {
        $this->sql = "SELECT * FROM jefe_de_familia WHERE cedula = ?";
        return $this->findOne(["cedula" => $cedula]);
    }

    function get_filtered_jefes($params) {
        $cedula       = $params["cedula"] ?? "";
        $calle        = $params["calle"] ?? "";
        $genero       = $params["genero"] ?? "";
        $discapacidad = $params["discapacidad"] ?? "";
        $edad_min     = $params["edad_min"] ?? "";
        $edad_max     = $params["edad_max"] ?? "";
        $tipo_persona = $params["tipo_persona"] ?? "";
        $estudia      = $params["estudia"] ?? "";
        $trabaja      = $params["trabaja"] ?? "";

        $where_jf = [];
        $where_cf = [];
        $values = [];
        $types = "";

        if ($cedula !== "") {
            $where_jf[] = "jf.cedula LIKE ?";
            $where_cf[] = "cf.cedula LIKE ?";
            $values[] = "%" . $cedula . "%";
            $values[] = "%" . $cedula . "%";
            $types .= "ss";
        }
        if ($calle !== "") {
            $where_jf[] = "jf.calle_id = ?";
            $where_cf[] = "jf.calle_id = ?";
            $values[] = intval($calle);
            $values[] = intval($calle);
            $types .= "ii";
        }
        if ($genero !== "") {
            $where_jf[] = "jf.genero = ?";
            $where_cf[] = "cf.genero = ?";
            $values[] = $genero;
            $values[] = $genero;
            $types .= "ss";
        }
        if ($discapacidad !== "") {
            $where_jf[] = "jf.discapacidad = ?";
            $where_cf[] = "cf.discapacidad = ?";
            $values[] = $discapacidad;
            $values[] = $discapacidad;
            $types .= "ss";
        }
        if ($edad_min !== "") {
            $where_jf[] = "jf.edad >= ?";
            $where_cf[] = "cf.edad >= ?";
            $values[] = intval($edad_min);
            $values[] = intval($edad_min);
            $types .= "ii";
        }
        if ($edad_max !== "") {
            $where_jf[] = "jf.edad <= ?";
            $where_cf[] = "cf.edad <= ?";
            $values[] = intval($edad_max);
            $values[] = intval($edad_max);
            $types .= "ii";
        }
        if ($estudia !== "") {
            $where_jf[] = "jf.estudia = ?";
            $where_cf[] = "cf.estudia = ?";
            $values[] = $estudia;
            $values[] = $estudia;
            $types .= "ss";
        }
        if ($trabaja !== "") {
            $where_jf[] = "jf.trabaja = ?";
            $where_cf[] = "cf.trabaja = ?";
            $values[] = $trabaja;
            $values[] = $trabaja;
            $types .= "ss";
        }
        if ($tipo_persona === "jefe") {
            $where_cf[] = "0=1";
        } elseif ($tipo_persona === "carga") {
            $where_jf[] = "0=1";
        } elseif ($tipo_persona === "lider") {
            $where_jf[] = "jf.lider_de_calle = 1";
            $where_cf[] = "0=1";
        }

        $w_jf = count($where_jf) ? "WHERE " . implode(" AND ", $where_jf) : "";
        $w_cf = count($where_cf) ? "WHERE " . implode(" AND ", $where_cf) : "";

        $sql = "
            SELECT jf.id AS jefe_id, jf.cedula, jf.nombre, jf.apellido, jf.fecha_de_nacimiento,
                   jf.edad, jf.genero, jf.telefono, jf.correo,
                   e.valor AS estado, m.valor AS municipio, p.valor AS parroquia,
                   c.nombre_calle, jf.codigo_carnet, jf.serial_carnet, jf.lider_de_calle,
                   jf.discapacidad, ne.valor AS nivel_de_estudio, jf.estudia,
                   q.valor AS que_estudia, jf.trabaja, o.valor AS ocupacion,
                   jf.sabe_leer, jf.sabe_escribir,
                   NULL AS parentesco, 'Jefe' AS tipo_persona, IFNULL(tc.total, 0) AS total_carga
            FROM jefe_de_familia jf
            LEFT JOIN calle c ON jf.calle_id = c.id
            LEFT JOIN estado e ON e.id = jf.estado_id
            LEFT JOIN municipio m ON m.id = jf.municipio_id
            LEFT JOIN parroquia p ON p.id = jf.parroquia_id
            LEFT JOIN nivel_de_estudio ne ON ne.id = jf.nivel_de_estudio_id
            LEFT JOIN que_estudia q ON q.id = jf.que_estudia_id
            LEFT JOIN ocupacion o ON o.id = jf.ocupacion_id
            LEFT JOIN (SELECT jefe_id, COUNT(*) AS total FROM carga_familiar GROUP BY jefe_id) tc ON tc.jefe_id = jf.id
            $w_jf

            UNION ALL

            SELECT cf.jefe_id, cf.cedula, cf.nombre, cf.apellido, cf.fecha_de_nacimiento,
                   cf.edad, cf.genero, cf.telefono, cf.correo,
                   e.valor, m.valor, p.valor,
                   c.nombre_calle, jf.codigo_carnet, jf.serial_carnet, jf.lider_de_calle,
                   cf.discapacidad, cne.valor, cf.estudia, cq.valor, cf.trabaja, co.valor,
                   cf.sabe_leer, cf.sabe_escribir,
                   cp.valor AS parentesco, 'Carga' AS tipo_persona, 0 AS total_carga
            FROM carga_familiar cf
            INNER JOIN jefe_de_familia jf ON cf.jefe_id = jf.id
            LEFT JOIN calle c ON jf.calle_id = c.id
            LEFT JOIN estado e ON e.id = jf.estado_id
            LEFT JOIN municipio m ON m.id = jf.municipio_id
            LEFT JOIN parroquia p ON p.id = jf.parroquia_id
            LEFT JOIN nivel_de_estudio cne ON cne.id = cf.nivel_de_estudio_id
            LEFT JOIN que_estudia cq ON cq.id = cf.que_estudia_id
            LEFT JOIN ocupacion co ON co.id = cf.ocupacion_id
            LEFT JOIN parentesco cp ON cp.id = cf.parentesco_id
            $w_cf
            ORDER BY jefe_id, tipo_persona DESC";

        if (!empty($values)) {
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param($types, ...$values);
            $stmt->execute();
            $result = $stmt->get_result();
            $stack = [];
            while ($obj = $result->fetch_object()) $stack[] = $obj;
            return $stack;
        }
        $this->sql = $sql;
        return $this->findAll() ?: [];
    }
}