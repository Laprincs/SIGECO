<?php
class LoginController extends Controller {
    function __construct() {
        parent::__construct();
        $this->load->library("Session");
        $this->load->helper("url");
        $this->load->helper("auxiliar");
        $this->load->Model("User");
        $this->load->Model("RateLimit");

        if ($this->User->is_logged_in()) {
            redirect('home');
        }
    }

    function index() {
        $this->load->view("login/index");
    }
    
    function iniciar_sesion() {
        csrf_verify();

        $username = isset($_POST["username"]) ? trim($_POST["username"]) : '';
        $pass = isset($_POST["password"]) ? $_POST["password"] : '';
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        // Bloqueo por IP (10 fallos desde la misma red -> 15 min)
        $ip_estado = $this->RateLimit->verificar("login:ip:" . $ip);
        if ($ip_estado["bloqueado"]) {
            $minutos = ceil($ip_estado["segundos"] / 60);
            $this->session->set_flashdata("error", "Demasiados intentos fallidos desde esta red. Espere {$minutos} minuto(s).");
            redirect("login");
            exit;
        }

        // Bloqueo por usuario (5 fallos -> 5 min)
        $user_estado = $this->RateLimit->verificar("login:user:" . $username);
        if ($user_estado["bloqueado"]) {
            $minutos = ceil($user_estado["segundos"] / 60);
            $this->session->set_flashdata("error", "Demasiados intentos fallidos para este usuario. Espere {$minutos} minuto(s).");
            redirect("login");
            exit;
        }

        $user_info = $this->User->get_info_by_username(["username" => $username]);

        if ($user_info) {
            if (!$user_info->status) {
                $this->session->set_flashdata("error", "Este usuario esta inactivo!");
                redirect("login");
                exit;
            }

            if (!password_verify($pass, $user_info->password)) {
                $this->_registrar_intento_fallido($username, "Contraseña incorrecta");
                redirect("login");
                exit;
            }

            // Login exitoso — limpiar intentos de este usuario
            $this->RateLimit->limpiar("login:user:" . $username);
            $this->session->set_userdata('user_id', $user_info->id);
            $this->session->set_userdata('last_activity', time());
            session_regenerate_id(true);
            registrar_auditoria("login", "usuario", $user_info->id);
            redirect("home");
            exit;
        }

        $this->_registrar_intento_fallido($username, "El usuario no existe en el sistema");
        redirect("login");
        exit;
    }

    private function _registrar_intento_fallido($username, $mensaje = "Contraseña incorrecta") {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $ip_result = $this->RateLimit->registrar_fallo("login:ip:" . $ip, 10, 900);
        $user_result = $this->RateLimit->registrar_fallo("login:user:" . $username, 5, 300);

        if ($ip_result["bloqueado"]) {
            $this->session->set_flashdata("error", "Demasiados intentos fallidos desde esta red. Bloqueado por 15 minutos.");
        } elseif ($user_result["bloqueado"]) {
            $this->session->set_flashdata("error", "Demasiados intentos fallidos para este usuario. Bloqueado por 5 minutos.");
        } else {
            $this->session->set_flashdata("error", $mensaje . ". Le quedan {$user_result["restantes"]} intento(s).");
        }
    }
}
