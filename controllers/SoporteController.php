<?php
include("secure_area.php");

class SoporteController extends secure_area {

    function index() {
        $this->load->view("soporte/index");
    }

    function enviar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('soporte');
            return;
        }

        csrf_verify();

        $asunto = trim($_POST["asunto"] ?? '');
        $mensaje = trim($_POST["mensaje"] ?? '');

        if (empty($asunto) || empty($mensaje)) {
            $this->session->set_flashdata("error", "Debe completar todos los campos.");
            redirect('soporte');
            return;
        }

        $usuario = $this->User->get_info();
        $nombre = $usuario->nombre . ' ' . $usuario->apellido;
        $correo_usuario = $usuario->correo;
        $rol = $usuario->rol;

        $destino = 'sigeco05@gmail.com';

        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: SIGECO Soporte <{$correo_usuario}>\r\n";
        $headers .= "Reply-To: {$correo_usuario}\r\n";

        $html = $this->_email_template($nombre, $correo_usuario, $rol, $asunto, $mensaje);
        $asunto_full = "SIGECO Soporte: " . $asunto;

        // Verificar conexión a internet
        $conexion = @fsockopen("smtp.gmail.com", 587, $errno, $errstr, 5);
        if (!$conexion) {
            $this->session->set_flashdata("error", "No hay conexión a internet. No se pudo enviar el correo. Verifique su conexión y vuelva a intentar.");
            redirect('soporte');
            return;
        }
        fclose($conexion);

        if (mail($destino, $asunto_full, $html, $headers)) {
            $this->session->set_flashdata("success", "Correo enviado exitosamente. Pronto nos pondremos en contacto.");
        } else {
            $this->session->set_flashdata("error", "Error al enviar el correo. Verifique la configuración de correo del servidor.");
        }

        redirect('soporte');
    }

    private function _email_template($nombre, $correo, $rol, $asunto, $mensaje) {
        return "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <div style='background: #4A285D; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;'>
                <h2 style='margin: 0;'>SIGECO - Soporte</h2>
            </div>
            <div style='padding: 20px; border: 1px solid #e0e0e0; border-top: none; border-radius: 0 0 8px 8px;'>
                <p><strong>De:</strong> {$nombre}</p>
                <p><strong>Correo:</strong> {$correo}</p>
                <p><strong>Rol:</strong> {$rol}</p>
                <hr style='border-color: #E9D8F0;'>
                <p><strong>Asunto:</strong> {$asunto}</p>
                <p><strong>Mensaje:</strong></p>
                <div style='background: #FAF5FC; padding: 15px; border-radius: 6px; border-left: 4px solid #9B72AA;'>
                    " . nl2br(htmlspecialchars($mensaje)) . "
                </div>
            </div>
            <div style='text-align: center; padding: 10px; font-size: 11px; color: #999;'>
                SIGECO - Sistema de Gestion Comunitaria &copy; 2025
            </div>
        </div>";
    }
}
