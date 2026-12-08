<?php
include("secure_area.php");
class HomeController extends secure_area {
    function __construct() {
        parent::__construct();
        $this->load->model("HomeStats");
        $this->load->model("Jornada");
    }

    function index() {
        $data["total_usuarios"] = $this->HomeStats->count_table("usuario");
        $data["total_jefes"] = $this->HomeStats->count_table("jefe_de_familia");
        $data["total_cargas"] = $this->HomeStats->count_table("carga_familiar");
        $data["total_cilindros"] = $this->HomeStats->count_table("cilindro");
        $data["total_jornadas"] = $this->HomeStats->count_table("jornada");

        $data["jornada_abierta"] = $this->Jornada->get_jornada_abierta();
        $data["ventas_hoy"] = $this->HomeStats->ventas_hoy();
        $data["ventas_mes"] = $this->HomeStats->ventas_mes();

        $this->load->view("home", $data);
    }
}
