<?php
require  './application/vendor/autoload.php';

use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;

class ReportePdf {
    var $CI;
    var $data;
    var $view;
    var $html2pdf;

    function __construct() {
        $this->CI = &get_instance();
    }

    function set_parameters($orientation = "P", $format = "A4", $lang = "es", $unicode = true, $encoding = "UTF-8", $margins = array(5, 5, 5, 8), $pdfa = false) {
        $this->html2pdf = new Html2Pdf($orientation, $format, $lang, $unicode, $encoding, $margins, $pdfa);
    }

    function view($vista, $datos = null) {
        $this->view = $vista;
        $this->data = $datos;
    }

    function generatePDF($text, $modes = "I") {
        try {
            ob_start();

            $this->CI->load->view($this->view, $this->data);

            $content = ob_get_clean();
            $this->html2pdf->pdf->SetDisplayMode('fullpage');
            // Liberar el lock de sesión antes de renderizar: generar PDF puede
            // tardar y no se usa la sesión; así no bloquea otras peticiones.
            if (function_exists('session_status') && session_status() === PHP_SESSION_ACTIVE) {
                session_write_close();
            }
            $this->html2pdf->writeHTML($content);
            $this->html2pdf->output($text, $modes);
        } catch (Html2PdfException $e) {
            $this->html2pdf->clean();
            $formatter = new ExceptionFormatter($e);
            echo $formatter->getHtmlMessage();
        }
    }
}
