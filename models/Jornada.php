<?php
class Jornada extends Model {
    public function __construct() {
        parent::__construct();
    }

    // ==================== JORNADA ====================

    function get_jornada_abierta() {
        $this->sql = "SELECT * FROM jornada WHERE estado = 'abierta' ORDER BY fecha_apertura DESC LIMIT 1";
        return $this->findOne();
    }

    function get_jornada_by_id($id) {
        $sql = "SELECT j.*, CONCAT(u.nombre, ' ', u.apellido) AS usuario_nombre
                FROM jornada j
                LEFT JOIN usuario u ON u.id = j.usuario_id
                WHERE j.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) return $result->fetch_object();
        return false;
    }

    function get_numero_jornada_actual() {
        $this->sql = "SELECT COALESCE(MAX(numero_jornada), 0) + 1 AS siguiente FROM jornada";
        return $this->findOne();
    }

    function get_all_jornadas($params = []) {
        $sql = "SELECT j.*,
                (SELECT COUNT(*) FROM jornada_detalle WHERE jornada_id = j.id) AS total_detalles,
                (SELECT COALESCE(SUM(cantidad_compra), 0) FROM jornada_detalle WHERE jornada_id = j.id) AS total_unidades,
                CONCAT(u.nombre, ' ', u.apellido) AS usuario_nombre
                FROM jornada j
                LEFT JOIN usuario u ON u.id = j.usuario_id";

        $conditions = [];
        $values = [];
        $types = "";

        if (!empty($params["fecha_in"])) {
            $conditions[] = "j.fecha_registro >= ?";
            $values[] = $params["fecha_in"];
            $types .= "s";
        }
        if (!empty($params["fecha_out"])) {
            $conditions[] = "j.fecha_registro <= ?";
            $values[] = $params["fecha_out"];
            $types .= "s";
        }
        if (!empty($params["estado"])) {
            $conditions[] = "j.estado = ?";
            $values[] = $params["estado"];
            $types .= "s";
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        $sql .= " ORDER BY j.numero_jornada DESC";

        $stmt = $this->db->prepare($sql);
        if (!empty($values)) $stmt->bind_param($types, ...$values);
        $stmt->execute();
        $result = $stmt->get_result();

        $stack = [];
        while ($obj = $result->fetch_object()) $stack[] = $obj;
        return $stack;
    }

    function abrir_jornada($data) {
        $this->sql = "INSERT INTO jornada (numero_jornada, fecha_apertura, estado, usuario_id, observaciones)
                      VALUES (?, ?, 'abierta', ?, ?)";
        return $this->insert($data);
    }

    function cerrar_jornada($data) {
        $this->sql = "UPDATE jornada SET estado = 'cerrada', fecha_cierre = ?, observaciones = ? WHERE id = ?";
        return $this->update($data);
    }

    function actualizar_costo_total($jornada_id, $total) {
        $sql = "UPDATE jornada SET costo_total = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("di", $total, $jornada_id);
        $stmt->execute();
        return $stmt->affected_rows;
    }

    function delete_jornada($id) {
        $sql = "DELETE FROM jornada WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ==================== DETALLE ====================

    function get_by_jornada($jornada_id) {
        $sql = "SELECT jd.*, t.tamano, t.precio AS precio_lista,
                jf.nombre, jf.apellido, jf.cedula,
                mp.metodo_pago
                FROM jornada_detalle jd
                JOIN tamano t ON t.id = jd.tamano_id
                JOIN jefe_de_familia jf ON jf.id = jd.jefe_de_familia_id
                LEFT JOIN metodo_de_pago mp ON mp.id = jd.metodo_pago_id
                WHERE jd.jornada_id = ?
                ORDER BY jd.fecha_registro DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $jornada_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stack = [];
        while ($obj = $result->fetch_object()) $stack[] = $obj;
        return $stack;
    }

    function save_detalle($data) {
        $this->sql = "INSERT INTO jornada_detalle (tamano_id, cantidad_compra, precio, jornada_id, jefe_de_familia_id, metodo_pago_id, referencia, detalle_json)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        return $this->insert($data);
    }

    function existe_grupo($jefe_id, $jornada_id) {
        $sql = "SELECT id FROM jornada_detalle WHERE jefe_de_familia_id = ? AND jornada_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $jefe_id, $jornada_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) return $result->fetch_object()->id;
        return false;
    }

    function delete_detalle($data) {
        $this->sql = "DELETE FROM jornada_detalle WHERE id = ?";
        return parent::delete($data);
    }

    function get_total_by_jornada($jornada_id) {
        $sql = "SELECT COALESCE(SUM(precio), 0) AS total,
                       COALESCE(SUM(cantidad_compra), 0) AS total_unidades
                FROM jornada_detalle WHERE jornada_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $jornada_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) return $result->fetch_object();
        return (object)['total' => 0, 'total_unidades' => 0];
    }

    function delete_by_jefe_jornada($jefe_id, $jornada_id) {
        $sql = "DELETE FROM jornada_detalle WHERE jefe_de_familia_id = ? AND jornada_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $jefe_id, $jornada_id);
        return $stmt->execute();
    }

    function delete_by_jornada($jornada_id) {
        $sql = "DELETE FROM jornada_detalle WHERE jornada_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $jornada_id);
        return $stmt->execute();
    }

    // ==================== TRANSACCIONES ====================

    function save_compra_transaccion($detalle, $jornada_id) {
        $this->db->begin_transaction();
        try {
            $this->sql = "INSERT INTO jornada_detalle (tamano_id, cantidad_compra, precio, jornada_id, jefe_de_familia_id, metodo_pago_id, referencia, detalle_json)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $this->insert($detalle);

            $total = $this->get_total_by_jornada($jornada_id);
            $this->actualizar_costo_total($jornada_id, $total->total ?? 0);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    function save_edicion_transaccion($jefe_id, $jornada_id, $detalle, $metodo_pago_id, $referencia) {
        $this->db->begin_transaction();
        try {
            $this->delete_by_jefe_jornada($jefe_id, $jornada_id);

            $this->sql = "INSERT INTO jornada_detalle (tamano_id, cantidad_compra, precio, jornada_id, jefe_de_familia_id, metodo_pago_id, referencia, detalle_json)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $this->insert($detalle);

            $total = $this->get_total_by_jornada($jornada_id);
            $this->actualizar_costo_total($jornada_id, $total->total ?? 0);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    function eliminar_detalle_transaccion($detalle_id, $jornada_id) {
        $this->db->begin_transaction();
        try {
            $this->delete_detalle(["id" => $detalle_id]);

            $total = $this->get_total_by_jornada($jornada_id);
            $this->actualizar_costo_total($jornada_id, $total->total ?? 0);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    function eliminar_grupo_transaccion($jefe_id, $jornada_id) {
        $this->db->begin_transaction();
        try {
            $this->delete_by_jefe_jornada($jefe_id, $jornada_id);

            $total = $this->get_total_by_jornada($jornada_id);
            $this->actualizar_costo_total($jornada_id, $total->total ?? 0);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    function eliminar_jornada_transaccion($jornada_id) {
        $this->db->begin_transaction();
        try {
            $this->delete_by_jornada($jornada_id);
            $this->delete_jornada($jornada_id);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    // ==================== REPORTES ====================

    function get_all_report($params = []) {
        $sql = "SELECT c.id AS cilindro_id, e.empresa, tb.tipo_de_boca, t.tamano,
                t.precio AS precio_lista, c.cantidad AS stock_actual,
                jf.nombre AS jefe_nombre, jf.apellido AS jefe_apellido,
                jf.cedula AS jefe_cedula, cl.nombre_calle, cl.id AS calle_id
                FROM cilindro c
                JOIN empresa e ON e.id = c.empresa
                JOIN tipo_de_boca tb ON tb.id = c.tipo_de_boca
                JOIN tamano t ON t.id = c.tamano
                JOIN jefe_de_familia jf ON jf.id = c.jefe_de_familia_id
                JOIN calle cl ON cl.id = jf.calle_id";

        $conditions = [];
        $values = [];
        $types = "";

        if (!empty($params["empresa"])) {
            $conditions[] = "e.id = ?";
            $values[] = $params["empresa"];
            $types .= "s";
        }
        if (!empty($params["tamano"])) {
            $conditions[] = "t.id = ?";
            $values[] = $params["tamano"];
            $types .= "s";
        }
        if (!empty($params["calle"])) {
            $conditions[] = "cl.id = ?";
            $values[] = $params["calle"];
            $types .= "s";
        }
        if (!empty($params["jefe"])) {
            $conditions[] = "(jf.nombre LIKE ? OR jf.cedula LIKE ?)";
            $values[] = "%" . $params["jefe"] . "%";
            $values[] = "%" . $params["jefe"] . "%";
            $types .= "ss";
        }
        if (!empty($params["stock_bajo"])) {
            $conditions[] = "c.cantidad <= ?";
            $values[] = (int)$params["stock_bajo"];
            $types .= "i";
        }

        if (!empty($conditions)) $sql .= " WHERE " . implode(" AND ", $conditions);
        $sql .= " ORDER BY e.empresa, t.tamano";

        $stmt = $this->db->prepare($sql);
        if (!empty($values)) $stmt->bind_param($types, ...$values);
        $stmt->execute();
        $result = $stmt->get_result();

        $stack = [];
        while ($obj = $result->fetch_object()) $stack[] = $obj;
        return $stack;
    }

    function get_all_report_agrupado($params = []) {
        $cilindros = $this->get_all_report($params);

        $this->sql = "SELECT empresa FROM empresa";
        $empresas_raw = $this->findAll();
        $empresas = array_map(function($e) { return $e->empresa; }, $empresas_raw);

        $this->sql = "SELECT tamano FROM tamano";
        $tamanos_raw = $this->findAll();
        $tamanos = array_map(function($t) { return trim($t->tamano); }, $tamanos_raw);

        $orden = ['Pequeña', 'Regular', 'Mediana', 'Grande'];
        $tamanos_ordenados = [];
        foreach ($orden as $o) {
            foreach ($tamanos as $t) {
                if (strcasecmp($t, $o) === 0) $tamanos_ordenados[] = $t;
            }
        }
        sort($empresas);

        $columnas_todas = [];
        foreach ($tamanos_ordenados as $tam) {
            foreach ($empresas as $emp) {
                $columnas_todas[] = $tam . '|' . $emp;
            }
        }

        $jefes = [];
        foreach ($cilindros as $c) {
            $jefe_id = $c->jefe_cedula;
            $col_key = $c->tamano . '|' . $c->empresa;
            if (!isset($jefes[$jefe_id])) {
                $jefes[$jefe_id] = (object)[
                    'jefe_nombre'   => $c->jefe_nombre,
                    'jefe_apellido' => $c->jefe_apellido,
                    'jefe_cedula'   => $c->jefe_cedula,
                    'nombre_calle'  => $c->nombre_calle,
                    'datos'         => array_fill_keys($columnas_todas, 0),
                    'stock_total'   => 0,
                ];
            }
            $jefes[$jefe_id]->datos[$col_key] = (int)$c->stock_actual;
            $jefes[$jefe_id]->stock_total += (int)$c->stock_actual;
        }

        return [
            'jefes'    => array_values($jefes),
            'columnas' => $columnas_todas,
            'tamanos'  => $tamanos_ordenados,
            'empresas' => $empresas,
        ];
    }

    function get_reporte_unificado($params = []) {
        $sql = "SELECT jd.*, jf.cedula, jf.nombre, jf.apellido, cl.nombre_calle,
                mp.metodo_pago, j.numero_jornada, j.fecha_apertura, j.fecha_cierre, j.estado, j.costo_total
                FROM jornada_detalle jd
                JOIN jornada j ON j.id = jd.jornada_id
                JOIN jefe_de_familia jf ON jf.id = jd.jefe_de_familia_id
                JOIN calle cl ON cl.id = jf.calle_id
                LEFT JOIN metodo_de_pago mp ON mp.id = jd.metodo_pago_id";

        $conditions = [];
        $values = [];
        $types = "";

        if (!empty($params["jornada_id"])) {
            $conditions[] = "jd.jornada_id = ?";
            $values[] = $params["jornada_id"];
            $types .= "i";
        }
        if (!empty($params["jefe"])) {
            $conditions[] = "(jf.nombre LIKE ? OR jf.cedula LIKE ?)";
            $values[] = "%" . $params["jefe"] . "%";
            $values[] = "%" . $params["jefe"] . "%";
            $types .= "ss";
        }
        if (!empty($params["fecha_in"])) {
            $conditions[] = "j.fecha_apertura >= ?";
            $values[] = $params["fecha_in"] . " 00:00:00";
            $types .= "s";
        }
        if (!empty($params["fecha_out"])) {
            $conditions[] = "j.fecha_apertura <= ?";
            $values[] = $params["fecha_out"] . " 23:59:59";
            $types .= "s";
        }
        if (!empty($params["metodo_pago"])) {
            $conditions[] = "jd.metodo_pago_id = ?";
            $values[] = $params["metodo_pago"];
            $types .= "i";
        }

        if (!empty($conditions)) $sql .= " WHERE " . implode(" AND ", $conditions);
        $sql .= " ORDER BY j.fecha_apertura DESC, jf.nombre";

        $stmt = $this->db->prepare($sql);
        if (!empty($values)) $stmt->bind_param($types, ...$values);
        $stmt->execute();
        $result = $stmt->get_result();

        $stack = [];
        while ($obj = $result->fetch_object()) $stack[] = $obj;
        return $stack;
    }

    function get_lista_jornadas($params = []) {
        $sql = "SELECT jd.*, jf.cedula, jf.nombre, jf.apellido,
                calle.nombre_calle, mp.metodo_pago,
                j.numero_jornada, j.estado, j.fecha_apertura, j.fecha_cierre, j.costo_total
                FROM jornada_detalle jd
                JOIN jornada j ON (jd.jornada_id = j.id)
                JOIN jefe_de_familia jf ON (jd.jefe_de_familia_id = jf.id)
                JOIN calle ON (jf.calle_id = calle.id)
                JOIN metodo_de_pago mp ON (jd.metodo_pago_id = mp.id)
                JOIN tamano ON (jd.tamano_id = tamano.id)";

        $where = [];
        $types = "";
        $values = [];

        if (!empty($params["cedula"]) && empty($params["nombre"]) && empty($params["fecha_in"]) && empty($params["fecha_out"])) {
            $where[] = "jf.cedula LIKE ?";
            $types .= "s";
            $values[] = "%" . $params["cedula"];
        }
        if (empty($params["cedula"]) && !empty($params["nombre"]) && empty($params["fecha_in"]) && empty($params["fecha_out"])) {
            $where[] = "jf.nombre LIKE ?";
            $types .= "s";
            $values[] = "%" . $params["nombre"];
        }
        if (empty($params["cedula"]) && !empty($params["fecha_in"]) && !empty($params["fecha_out"])) {
            $where[] = "j.fecha_registro BETWEEN ? AND ?";
            $types .= "ss";
            $values[] = $params["fecha_in"];
            $values[] = $params["fecha_out"];
        }
        if (!empty($params["cedula"]) && !empty($params["fecha_in"]) && !empty($params["fecha_out"])) {
            $where[] = "jf.cedula LIKE ?";
            $where[] = "j.fecha_registro BETWEEN ? AND ?";
            $types .= "sss";
            $values[] = "%" . $params["cedula"];
            $values[] = $params["fecha_in"];
            $values[] = $params["fecha_out"];
        }
        if (!empty($params["nombre"]) && !empty($params["fecha_in"]) && !empty($params["fecha_out"])) {
            $where[] = "jf.nombre LIKE ?";
            $where[] = "j.fecha_registro BETWEEN ? AND ?";
            $types .= "sss";
            $values[] = "%" . $params["nombre"];
            $values[] = $params["fecha_in"];
            $values[] = $params["fecha_out"];
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        $sql .= " ORDER BY j.numero_jornada DESC, jf.nombre";

        $stmt = $this->db->prepare($sql);
        if (!empty($values)) $stmt->bind_param($types, ...$values);
        $stmt->execute();
        $result = $stmt->get_result();

        $stack = [];
        while ($obj = $result->fetch_object()) $stack[] = $obj;
        return $stack;
    }
}
