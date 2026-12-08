<?php
include("secure_area.php");
class CartaController extends secure_area {

    function __construct() {
        parent::__construct();
        $this->load->model("Reporte");
        $this->load->helper("reporte");
    }

    function index() {
        $this->load->model("Jefe");
        $data["personas"] = $this->Reporte->get_all_personas();
        $data["calles"] = $this->Jefe->get_calles();
        $this->load->view("report/form/reporte_cartas", $data);
    }

    function generar() {
        $tipo = $_POST["tipo_carta"] ?? "";
        $persona_id = $_POST["persona_id"] ?? "";

        if ($tipo == "" || $persona_id == "") {
            $this->session->set_flashdata('danger', 'Debe seleccionar el tipo de carta y la persona.');
            redirect("carta");
        }

        $persona = $this->Reporte->get_persona_por_id($persona_id);
        if (!$persona) {
            $this->session->set_flashdata('danger', 'No se encontraron datos de la persona seleccionada.');
            redirect("carta");
        }

        $data["persona"] = $persona;
        $firmas_cfg = cargar_config_firmas();
        $data["firma1"] = FCPATH . $firmas_cfg['firma1'];
        $data["firma2"] = FCPATH . $firmas_cfg['firma2'];
        $data["sello_img"] = FCPATH . $firmas_cfg['sello'];
        $data["cargo1"] = $firmas_cfg['cargo1'];
        $data["cargo2"] = $firmas_cfg['cargo2'];
        $data["consejo"] = cargar_config_consejo();

        $this->_generar_pdf($tipo, $persona, $data);
    }

    function previsualizar() {
        $tipo = $_POST["tipo_carta"] ?? "";
        $persona_id = $_POST["persona_id"] ?? "";

        if ($tipo == "" || $persona_id == "") {
            echo json_encode(["error" => "Faltan datos"]);
            return;
        }

        $persona = $this->Reporte->get_persona_por_id($persona_id);
        if (!$persona) {
            echo json_encode(["error" => "Persona no encontrada"]);
            return;
        }

        $data["persona"] = $persona;
        $firmas = cargar_config_firmas();
        $data["firma1"] = base_url($firmas['firma1']);
        $data["firma2"] = base_url($firmas['firma2']);
        $data["sello_img"] = base_url($firmas['sello']);
        $data["cargo1"] = $firmas['cargo1'];
        $data["cargo2"] = $firmas['cargo2'];
        $data["consejo"] = cargar_config_consejo();

        $vista = $this->_get_vista_tipo($tipo, $persona);
        if (!$vista) {
            echo json_encode(["error" => "Tipo no válido"]);
            return;
        }

        ob_start();
        $this->load->view($vista, $data);
        $html = ob_get_clean();

        $html = preg_replace('/<page[^>]*>/', '<div class="preview-page">', $html);
        $html = str_replace('</page>', '</div>', $html);
        $html = preg_replace('/<page_header>.*?<\/page_header>/s', '', $html);
        $html = preg_replace('/<page_footer>.*?<\/page_footer>/s', '', $html);

        // Vista previa compacta: firmas junto al texto (el PDF mantiene las firmas al pie)
        $html = preg_replace('/<div style="position: absolute;[^"]*page-break-inside: avoid;">/', '<div style="margin-top:10px; page-break-inside: avoid;">', $html);

        echo $html;
    }

    private function _get_vista_tipo($tipo, &$persona) {
        $map = [
            "residencia" => "report/pdf/cartas/constancia_residencia",
            "conducta" => "report/pdf/cartas/certificacion_conducta",
            "fe_de_vida" => "report/pdf/cartas/fe_de_vida",
            "permiso_evento" => "report/pdf/cartas/permiso_de_evento_comunitario",
        ];

        if (!isset($map[$tipo])) return null;

        $this->_set_post_fields($tipo, $persona);
        return $map[$tipo];
    }

    private function _set_post_fields($tipo, &$persona) {
        $fields = [
            "residencia" => ["desde_hace"],
            "conducta" => ["conducta", "para_tramites"],
            "permiso_evento" => ["evento", "motivo", "dia", "mes_evento", "anio", "calle_evento", "hora_inicio", "hora_fin"],
        ];

        if (isset($fields[$tipo])) {
            foreach ($fields[$tipo] as $field) {
                $persona->$field = $_POST[$field] ?? '';
            }
        }
    }

    private function _generar_pdf($tipo, $persona, $data) {
        $vista = $this->_get_vista_tipo($tipo, $persona);
        if (!$vista) {
            show_error("Tipo de carta no válido.");
            return;
        }

        $this->load->library("ReportePdf");
        $this->reportepdf->view($vista, $data);
        $this->reportepdf->set_parameters("P", "A4");

        $nombres = [
            "residencia" => "Constancia_de_Residencia",
            "conducta" => "Certificacion_de_Conducta",
            "fe_de_vida" => "Fe_de_Vida",
            "permiso_evento" => "Permiso_de_Evento",
        ];

        $this->reportepdf->generatePDF($nombres[$tipo] . ".pdf", "D");
    }
}
