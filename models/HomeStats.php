<?php
class HomeStats extends Model {
    public function __construct() {
        parent::__construct();
    }

    function count_table($table) {
        $result = $this->db->query("SELECT COUNT(*) AS total FROM {$table}");
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }

    function ventas_hoy() {
        $result = $this->db->query("SELECT COALESCE(SUM(jd.precio), 0) AS total
            FROM jornada_detalle jd
            JOIN jornada j ON j.id = jd.jornada_id
            WHERE DATE(j.fecha_apertura) = CURDATE()");
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }

    function ventas_mes() {
        $result = $this->db->query("SELECT COALESCE(SUM(jd.precio), 0) AS total
            FROM jornada_detalle jd
            JOIN jornada j ON j.id = jd.jornada_id
            WHERE MONTH(j.fecha_apertura) = MONTH(CURDATE())
            AND YEAR(j.fecha_apertura) = YEAR(CURDATE())");
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }
}
