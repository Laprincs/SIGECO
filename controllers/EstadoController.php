<?php
include("secure_area.php");

class EstadoController extends secure_area {
    function __construct() {
        parent::__construct();
        $this->verificar_acceso(['3']);
        $this->load->model("RateLimit");
        $this->load->model("Sistema");
    }

    function index() {
        $data["info"] = $this->_recopilar_estado();
        // Solo bloqueos activos (aún no vencidos) para no mostrar ruido
        $data["bloqueos"] = array_values(array_filter($this->RateLimit->listar(), function ($b) {
            return !empty($b->bloqueado_hasta) && (int) $b->bloqueado_hasta > time();
        }));
        $data["mantenimiento_activo"] = file_exists($this->_flag_mantenimiento());
        $this->load->view("estado/index", $data);
    }

    private function _requerir_post() {
        if (($_SERVER["REQUEST_METHOD"] ?? "GET") !== "POST") {
            redirect("estado");
            exit;
        }
    }

    function desbloquear() {
        $this->_requerir_post();
        $clave = trim($_POST["clave"] ?? "");
        if ($clave !== "") {
            $this->RateLimit->limpiar($clave);
            registrar_auditoria("desbloquear", "rate_limit", null, null, ["clave" => $clave]);
            $this->session->set_flashdata("success", "Se desbloqueó: " . e($clave));
        }
        redirect("estado");
    }

    function desbloquear_todo() {
        $this->_requerir_post();
        $total = $this->RateLimit->limpiar_todos();
        registrar_auditoria("desbloquear_todo", "rate_limit", null, null, ["eliminados" => $total]);
        $this->session->set_flashdata("success", "Se limpiaron {$total} registro(s) de bloqueo.");
        redirect("estado");
    }

    function probar_correo() {
        $this->_requerir_post();
        $correo = trim($_POST["correo"] ?? "");

        if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata("error", "Ingrese un correo electrónico válido.");
            redirect("estado");
            return;
        }

        $conexion = @fsockopen("smtp.gmail.com", 587, $errno, $errstr, 5);
        if (!$conexion) {
            $this->session->set_flashdata("error", "No hay conexión a internet. No se pudo enviar el correo.");
            redirect("estado");
            return;
        }
        fclose($conexion);

        $nl = "\r\n";
        $asunto = "SIGECO - Prueba de correo (Panel de Estado)";
        $html = "<div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;'>";
        $html .= "<div style='background:#4A285D;color:white;padding:20px;text-align:center;border-radius:8px 8px 0 0;'>";
        $html .= "<h2 style='margin:0;'>SIGECO - Prueba de correo</h2></div>";
        $html .= "<div style='padding:20px;border:1px solid #e0e0e0;border-top:none;border-radius:0 0 8px 8px;'>";
        $html .= "<p>Este es un correo de prueba enviado desde el <strong>Panel de Estado del Sistema</strong>.</p>";
        $html .= "<p>Si lo está leyendo, el envío de correos funciona correctamente.</p>";
        $html .= "<p style='color:#999;font-size:12px;'>" . date("d/m/Y H:i:s") . "</p></div></div>";

        $headers = "MIME-Version: 1.0" . $nl;
        $headers .= "Content-Type: text/html; charset=UTF-8" . $nl;
        $headers .= "From: SIGECO <sigeco05@gmail.com>" . $nl;
        $headers .= "Reply-To: sigeco05@gmail.com" . $nl;

        if (@mail($correo, $asunto, $html, $headers)) {
            registrar_auditoria("probar_correo", "sistema", null, null, ["correo" => $correo]);
            $this->session->set_flashdata("success", "Correo de prueba enviado a " . e($correo) . ".");
        } else {
            $this->session->set_flashdata("error", "El servidor no permitió enviar el correo. Verifique la configuración de correo del servidor.");
        }
        redirect("estado");
    }

    function mantenimiento() {
        $this->_requerir_post();
        $flag = $this->_flag_mantenimiento();

        if (file_exists($flag)) {
            unlink($flag);
            registrar_auditoria("mantenimiento_off", "sistema");
            $this->session->set_flashdata("success", "Modo mantenimiento desactivado. El sistema vuelve a estar disponible.");
        } else {
            file_put_contents($flag, time());
            registrar_auditoria("mantenimiento_on", "sistema");
            $this->session->set_flashdata("success", "Modo mantenimiento activado. Solo las desarrolladoras pueden entrar.");
        }
        redirect("estado");
    }

    private function _flag_mantenimiento() {
        return FCPATH . "maintenance.flag";
    }

    private function _recopilar_estado() {
        $info = [];
        $info["php"] = PHP_VERSION;
        $info["servidor"] = $_SERVER["SERVER_SOFTWARE"] ?? "N/A";
        $bd = $this->Sistema->info_bd();
        $info["mysql"] = $bd["version"];
        $info["db_nombre"] = $this->config->item("database");
        $info["db_tamano"] = $bd["tamano"];

        $marker = FCPATH . "backup/.last_auto_backup";
        $info["ultima_copia"] = file_exists($marker)
            ? date("d/m/Y H:i", (int) file_get_contents($marker))
            : "Nunca se ha generado";

        $conexion = @fsockopen("smtp.gmail.com", 587, $errno, $errstr, 3);
        $info["internet"] = (bool) $conexion;
        if ($conexion) {
            fclose($conexion);
        }

        return $info;
    }
}
