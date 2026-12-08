<?php
class RecuperarController extends Controller {
    function __construct() {
        parent::__construct();
        $this->load->library("Session");
        $this->load->helper("url");
        $this->load->helper("auxiliar");
        $this->load->Model("User");
        $this->load->Model("Respuesta");
        $this->load->Model("RateLimit");
    }

    private function _get_ip() {
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    private function _check_rate_limit() {
        $key = "recuperar:ip:" . $this->_get_ip();
        $estado = $this->RateLimit->verificar($key);

        if ($estado["bloqueado"]) {
            $resta = $estado["segundos"];
            $min = floor($resta / 60);
            $sec = $resta % 60;
            $this->session->set_flashdata("error", "Demasiados intentos. Espere {$min}m {$sec}s.");
            redirect("recuperar/index");
            return false;
        }

        return true;
    }

    private function _add_rate_attempt() {
        $key = "recuperar:ip:" . $this->_get_ip();
        $this->RateLimit->registrar_fallo($key, 5, 900);
    }

    function index() {
        $this->session->unset_userdata('recuperar_user_id');
        $this->session->unset_userdata('recuperar_codigo');
        $this->session->unset_userdata('recuperar_codigo_tiempo');
        $this->session->unset_userdata('recuperar_codigo_correo');
        $this->session->unset_userdata('recuperar_intentos');
        $this->load->view("recuperar/index");
    }

    function metodo() {
        $id_user = $this->session->userdata('recuperar_user_id');
        if (!$id_user) {
            $this->session->set_flashdata("error", "Sesión expirada. Inicie el proceso nuevamente.");
            redirect("recuperar/index");
            return;
        }
        $this->load->view("recuperar/metodo");
    }

    function codigo() {
        $correo = $this->session->userdata('recuperar_codigo_correo') ?? '';
        $tiempo = $this->session->userdata('recuperar_codigo_tiempo') ?? time();
        $expires_at = $tiempo + 300;
        $this->load->view("recuperar/codigo", ['correo' => $correo, 'expires_at' => $expires_at]);
    }

    function validar_usuario() {
        csrf_verify();

        if (!$this->_check_rate_limit()) return;

        $identidad = trim($_POST["username"] ?? "");

        if (empty($identidad)) {
            $this->session->set_flashdata("error", "El usuario es requerido");
            redirect("recuperar/index");
            return;
        }

        $user_info = $this->User->get_info_by_username(["username" => $identidad]);
        if (!$user_info) {
            $this->_add_rate_attempt();
            $this->session->set_flashdata("error", "El usuario no existe en el sistema");
            redirect("recuperar/index");
            return;
        }

        if ($user_info->status == 0) {
            $this->session->set_flashdata("error", "Esta cuenta está deshabilitada. Contacte al administrador.");
            redirect("recuperar/index");
            return;
        }

        $id_user = $user_info->id;
        $this->session->set_userdata('recuperar_user_id', $id_user);
        $this->session->set_userdata('recuperar_intentos', 0);

        $preguntas = $this->Respuesta->get_info_by_user_id(["usuario_id" => $id_user]);

        if (count($preguntas) > 0) {
            $this->load->view("recuperar/metodo");
        } else {
            $correo = $user_info->correo ?? '';
            if (empty($correo)) {
                $this->session->set_flashdata("error", "No hay correo registrado. Contacte al administrador.");
                $this->session->unset_userdata('recuperar_user_id');
                redirect("recuperar/index");
                return;
            }

            if ($this->_generar_y_enviar_codigo($correo, $user_info->nombre)) {
                $this->session->set_flashdata("success", "Código enviado a su correo electrónico. Revise su bandeja de entrada.");
                redirect("recuperar/codigo");
            } else {
                $this->session->unset_userdata('recuperar_user_id');
                $this->session->set_flashdata("error", "No se pudo enviar el correo. Verifique su conexión a internet e inténtelo nuevamente.");
                redirect("recuperar/index");
            }
        }
    }

    function elegir_preguntas() {
        csrf_verify();
        $id_user = $this->session->userdata('recuperar_user_id');
        if (!$id_user) {
            $this->session->set_flashdata("error", "Sesión expirada. Inicie el proceso nuevamente.");
            redirect("recuperar/index");
            return;
        }

        $preguntas = $this->Respuesta->get_info_by_user_id(["usuario_id" => $id_user]);
        if (count($preguntas) == 0) {
            $this->session->set_flashdata("error", "Este usuario no tiene preguntas de seguridad configuradas.");
            redirect("recuperar/index");
            return;
        }

        $this->session->set_userdata('recuperar_intentos', 0);
        $this->load->view("recuperar/pregunta", ["preguntas" => $preguntas]);
    }

    function elegir_correo() {
        csrf_verify();
        $id_user = $this->session->userdata('recuperar_user_id');
        if (!$id_user) {
            $this->session->set_flashdata("error", "Sesión expirada. Inicie el proceso nuevamente.");
            redirect("recuperar/index");
            return;
        }

        $user_info = $this->User->get_info(["id" => $id_user]);
        if (!$user_info || $user_info->status == 0) {
            $this->session->unset_userdata('recuperar_user_id');
            $this->session->set_flashdata("error", "Cuenta no válida. Inicie el proceso nuevamente.");
            redirect("recuperar/index");
            return;
        }

        $correo = $user_info->correo ?? '';
        if (empty($correo)) {
            $this->session->unset_userdata('recuperar_user_id');
            $this->session->set_flashdata("error", "No hay correo registrado. Contacte al administrador.");
            redirect("recuperar/index");
            return;
        }

        if ($this->_generar_y_enviar_codigo($correo, $user_info->nombre)) {
            $this->session->set_flashdata("success", "Código enviado a su correo electrónico. Revise su bandeja de entrada.");
            redirect("recuperar/codigo");
        } else {
            $this->session->set_flashdata("error", "No se pudo enviar el correo. Verifique su conexión a internet e inténtelo nuevamente.");
            redirect("recuperar/metodo");
        }
    }

    function validar_codigo() {
        csrf_verify();
        $id_user = $this->session->userdata('recuperar_user_id');
        if (!$id_user) {
            $this->session->set_flashdata("error", "Sesión expirada. Inicie el proceso nuevamente.");
            redirect("recuperar/index");
            return;
        }

        $codigo_post = trim($_POST["codigo"] ?? "");
        $codigo_sesion = $this->session->userdata('recuperar_codigo');
        $tiempo_sesion = $this->session->userdata('recuperar_codigo_tiempo');

        if (empty($codigo_post)) {
            $this->session->set_flashdata("error", "El código es requerido.");
            redirect("recuperar/codigo");
            return;
        }

        if (!$tiempo_sesion || (time() - $tiempo_sesion) > 300) {
            $this->session->unset_userdata('recuperar_codigo');
            $this->session->unset_userdata('recuperar_codigo_tiempo');
            $this->session->unset_userdata('recuperar_codigo_correo');
            $this->session->unset_userdata('recuperar_user_id');
            $this->session->set_flashdata("error", "El código expiró. Inicie el proceso nuevamente.");
            redirect("recuperar/index");
            return;
        }

        if ($codigo_post !== $codigo_sesion) {
            $this->_add_rate_attempt();
            $this->session->set_flashdata("error", "El código es incorrecto.");
            redirect("recuperar/codigo");
            return;
        }

        $this->session->unset_userdata('recuperar_codigo');
        $this->session->unset_userdata('recuperar_codigo_tiempo');
        $this->session->unset_userdata('recuperar_codigo_correo');
        $this->session->unset_userdata('recuperar_intentos');

        $this->load->view("recuperar/password", ['user_id' => $id_user]);
    }

    function reenviar_codigo() {
        $id_user = $this->session->userdata('recuperar_user_id');
        if (!$id_user) {
            $this->session->set_flashdata("error", "Sesión expirada. Inicie el proceso nuevamente.");
            redirect("recuperar/index");
            return;
        }

        $user_info = $this->User->get_info(["id" => $id_user]);
        if (!$user_info) {
            $this->session->unset_userdata('recuperar_user_id');
            $this->session->set_flashdata("error", "Usuario no encontrado.");
            redirect("recuperar/index");
            return;
        }

        $correo = $user_info->correo ?? '';
        if (empty($correo)) {
            $this->session->set_flashdata("error", "No hay correo registrado. Contacte al administrador.");
            $this->session->unset_userdata('recuperar_user_id');
            redirect("recuperar/index");
            return;
        }

        if ($this->_generar_y_enviar_codigo($correo, $user_info->nombre)) {
            $this->session->set_flashdata("success", "Se envió un nuevo código a su correo electrónico.");
            redirect("recuperar/codigo");
        } else {
            $this->session->set_flashdata("error", "No se pudo enviar el correo. Verifique su conexión a internet e inténtelo nuevamente.");
            redirect("recuperar/codigo");
        }
    }

    function password() {
        csrf_verify();
        $id_user = $this->session->userdata('recuperar_user_id');
        if (!$id_user) {
            $this->session->set_flashdata("error", "Sesión expirada. Inicie el proceso nuevamente.");
            redirect("recuperar/index");
            return;
        }

        $intentos = $this->session->userdata('recuperar_intentos') ?? 0;
        if ($intentos >= 3) {
            $this->session->unset_userdata('recuperar_user_id');
            $this->session->unset_userdata('recuperar_intentos');
            $this->session->set_flashdata("error", "Demasiados intentos fallidos. Inicie el proceso nuevamente.");
            redirect("recuperar/index");
            return;
        }

        $respuesta_field = $this->Respuesta->get_info_by_user_id(["usuario_id" => $id_user]);
        $respuesta_post = $_POST['respuesta'] ?? [];

        foreach ($respuesta_field as $value) {
            if (!isset($respuesta_post[$value->pregunta_id]) || !password_verify($respuesta_post[$value->pregunta_id], $value->respuesta)) {
                $intentos++;
                $this->session->set_userdata('recuperar_intentos', $intentos);
                $restantes = 3 - $intentos;
                if ($restantes > 0) {
                    $this->session->set_flashdata("error", "Las respuestas son incorrectas. Le quedan {$restantes} intento(s).");
                    $data = ["preguntas" => $this->Respuesta->get_info_by_user_id(["usuario_id" => $id_user])];
                    $this->load->view("recuperar/pregunta", $data);
                } else {
                    $this->session->set_flashdata("error", "Demasiados intentos fallidos. Inicie el proceso nuevamente.");
                    $this->session->unset_userdata('recuperar_user_id');
                    $this->session->unset_userdata('recuperar_intentos');
                    redirect("recuperar/index");
                }
                return;
            }
        }

        $this->session->unset_userdata('recuperar_intentos');

        $user_info = $this->User->get_info(["id" => $id_user]);
        $this->load->view("recuperar/password", ['user_id' => $id_user, 'user_info' => $user_info]);
    }

    function password_form() {
        $user_id = $this->session->userdata('recuperar_user_id');
        if (!$user_id) {
            $this->session->set_flashdata("error", "Sesión expirada. Inicie el proceso nuevamente.");
            redirect("recuperar/index");
            return;
        }
        $this->load->view("recuperar/password", ['user_id' => $user_id]);
    }

    function update_password() {
        csrf_verify();
        $user_id = $this->session->userdata('recuperar_user_id');
        if (!$user_id) {
            $this->session->set_flashdata("error", "Sesión expirada. Inicie el proceso nuevamente.");
            redirect("recuperar/index");
            return;
        }

        $pass    = $_POST['password'] ?? '';
        $re_pass = $_POST['re_password'] ?? '';
        $errors  = [];

        if (empty($pass) || empty($re_pass)) {
            $errors[] = "No se aceptan campos en blanco en contraseña.";
        } elseif ($pass !== $re_pass) {
            $errors[] = "Las contraseñas no coinciden.";
        } elseif (strlen($pass) < 8) {
            $errors[] = "Mínimo 8 carácteres en Contraseña.";
        } elseif (strlen($pass) > 16) {
            $errors[] = "Máximo 16 carácteres en Contraseña.";
        } elseif (!preg_match('/[A-Z]/', $pass)) {
            $errors[] = "La contraseña debe contener al menos una letra mayúscula.";
        } elseif (!preg_match('/[a-z]/', $pass)) {
            $errors[] = "La contraseña debe contener al menos una letra minúscula.";
        } elseif (!preg_match('/[0-9]/', $pass)) {
            $errors[] = "La contraseña debe contener al menos un número.";
        } elseif (!preg_match('/[\W]/', $pass)) {
            $errors[] = "La contraseña debe contener al menos un carácter especial.";
        }

        if (count($errors) > 0) {
            $this->session->set_flashdata("error", $errors);
            redirect("recuperar/password_form");
            return;
        }

        $user_info = $this->User->get_info(["id" => $user_id]);
        if ($user_info && password_verify($pass, $user_info->password)) {
            $this->session->set_flashdata("error", "La nueva contraseña no puede ser igual a la actual.");
            redirect("recuperar/password_form");
            return;
        }

        $data = [
            'password' => password_hash($pass, PASSWORD_BCRYPT),
            'id'       => $user_id
        ];

        if ($this->User->actualizar_password($data)) {
            registrar_auditoria("cambiar_password", "usuario", $user_id, null, ["origen" => "recuperacion_password"], $user_id);
            $this->session->unset_userdata('recuperar_user_id');
            $this->session->set_flashdata("success", "¡La contraseña fue actualizada exitosamente!");
            redirect("login/index");
        } else {
            $this->session->set_flashdata("error", ["Error al actualizar la contraseña. Inténtelo nuevamente."]);
            redirect("recuperar/password_form");
        }
    }

    private function _generar_y_enviar_codigo($correo, $nombre) {
        // Verificar conexión a internet antes de enviar
        $conexion = @fsockopen("smtp.gmail.com", 587, $errno, $errstr, 5);
        if (!$conexion) {
            return false;
        }
        fclose($conexion);

        $codigo = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $this->session->set_userdata('recuperar_codigo', $codigo);
        $this->session->set_userdata('recuperar_codigo_tiempo', time());
        $this->session->set_userdata('recuperar_codigo_correo', $correo);

        $asunto = "SIGECO - Código de Recuperación de Contraseña";
        $nl = "\r\n";

        $html = "<div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;'>";
        $html .= "<div style='background:#4A285D;color:white;padding:20px;text-align:center;border-radius:8px 8px 0 0;'>";
        $html .= "<h2 style='margin:0;'>SIGECO - Recuperación de Contraseña</h2></div>";
        $html .= "<div style='padding:20px;border:1px solid #e0e0e0;border-top:none;border-radius:0 0 8px 8px;'>";
        $html .= "<p>Hola <strong>" . htmlspecialchars($nombre) . "</strong>,</p>";
        $html .= "<p>Recibimos una solicitud para recuperar tu contraseña.</p>";
        $html .= "<p>Tu código de verificación es:</p>";
        $html .= "<div style='background:#F5EFF8;border:2px dashed #9B72AA;border-radius:8px;padding:15px;text-align:center;margin:20px 0;'>";
        $html .= "<span style='font-size:28px;font-weight:bold;color:#4A285D;letter-spacing:8px;'>" . $codigo . "</span></div>";
        $html .= "<p style='color:#999;font-size:12px;'>Este código expira en <strong>5 minutos</strong>.</p>";
        $html .= "<p style='color:#999;font-size:12px;'>Si no solicitaste este cambio, ignore este mensaje.</p>";
        $html .= "</div>";
        $html .= "<div style='text-align:center;padding:10px;font-size:11px;color:#999;'>";
        $html .= "SIGECO - Sistema de Gestión Comunitaria &copy; 2025</div></div>";

        $headers = "MIME-Version: 1.0" . $nl;
        $headers .= "Content-Type: text/html; charset=UTF-8" . $nl;
        $headers .= "From: SIGECO <sigeco05@gmail.com>" . $nl;
        $headers .= "Reply-To: sigeco05@gmail.com" . $nl;

        return @mail($correo, $asunto, $html, $headers);
    }
}
