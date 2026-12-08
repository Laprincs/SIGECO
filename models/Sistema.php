<?php
class Sistema extends Model {
    public function __construct() {
        parent::__construct();
    }

    public function info_bd() {
        $info = ["version" => "", "tamano" => 0];

        $res = $this->db->query("SELECT VERSION() AS v");
        if ($row = $res->fetch_object()) {
            $info["version"] = $row->v;
        }

        $nombre = $this->I->config->item("database");

        $res = $this->db->query(
            "SELECT ROUND(COALESCE(SUM(data_length + index_length), 0) / 1024 / 1024, 2) AS tamano
             FROM information_schema.tables
             WHERE table_schema = '" . $this->db->real_escape_string($nombre) . "'"
        );
        if ($row = $res->fetch_object()) {
            $info["tamano"] = (float)$row->tamano;
        }

        return $info;
    }
}
