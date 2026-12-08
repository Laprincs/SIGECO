<?php
class secure_area extends Controller {
    function __construct() {
        parent::__construct();
        $this->load->library("Session");
        $this->load->helper(array("url", "auxiliar"));
        $this->load->model("User");

        // Si no está logueado, redirigir al login
        if (!$this->User->is_logged_in()) {
            redirect('login');
        }

        /** Cargar info del usuario actual */
        $data["user_info"] = $this->User->get_info();

        if (!$data["user_info"]) {
            $this->session->sess_destroy();
            redirect('login');
            exit;
        }

        // Modo mantenimiento: solo las desarrolladoras pueden entrar
        // (se permite cerrar sesión para poder salir de la pantalla de mantenimiento)
        if (file_exists(FCPATH . "maintenance.flag") && (int) $data["user_info"]->rol !== 3) {
            // rsegments es 1-indexado: [1] = controlador, [2] = método
            $metodo_actual = strtolower($this->uri->rsegments[2] ?? "");
            if ($metodo_actual !== "cerrar_sesion") {
                $this->load->view("mantenimiento");
                exit;
            }
        }

        // Verificar inactividad (15 minutos)
        $last_activity = $this->session->userdata('last_activity');
        if ($last_activity && (time() - $last_activity) > 300) {
            $this->session->sess_destroy();
            redirect('login');
            exit;
        }
        $this->session->set_userdata('last_activity', time());
        if (!$this->session->userdata('rol') && isset($data["user_info"]->rol)) {
            $this->session->set_userdata('rol', $data["user_info"]->rol);
        }
 
      

        /** Validación: cambio de contraseña obligatorio */
        if ($data["user_info"]->force_password_change) {
            $this->session->set_flashdata(
                "warning",
                "Por favor ingresa a tu <a href=" . site_url("user/perfil") . ">Perfil</a> y actualiza tu contraseña y establece preguntas de seguridad."
            );
        }

        $this->load->vars($data);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();
        }

        // Respaldo automático cada 24 horas
        $this->_verificar_respaldo_automatico();
    }

    private function _verificar_respaldo_automatico() {
        $marker = FCPATH . 'backup/.last_auto_backup';

        if (file_exists($marker)) {
            $last_backup = (int) file_get_contents($marker);
            if ((time() - $last_backup) < 604800) {
                return;
            }
        }

        file_put_contents($marker, time());

        $database = $this->config->item("database");
        $user = $this->config->item("user");
        $password = $this->config->item("password");
        $host = $this->config->item("host");

        $fecha = date("Y-m-d-H_i_s");
        $nombre_archivo = "auto_backup_" . $fecha;
        $path = FCPATH . 'backup/' . $nombre_archivo . '.sql';

        if (!is_dir(FCPATH . 'backup')) {
            mkdir(FCPATH . 'backup', 0755, true);
        }

        $pass_flag = !empty($password) ? "-p" . $password : "";
        $command = "C:\\xampp\\mysql\\bin\\mysqldump --opt -h{$host} -u{$user} {$pass_flag} {$database} > {$path} 2>&1";

        exec($command, $output, $worked);

        if ($worked === 0) {
            $this->load->model("Respaldo");
            $this->Respaldo->save_backup_data(array(
                "usuario_id" => $this->session->userdata('user_id'),
                "navegador" => "Auto-Backup",
                "url" => 'backup/' . $nombre_archivo . '.sql',
                "fecha_registro" => $fecha
            ));
        }
    }

    /**
     * Verifica que el rol del usuario actual tenga acceso
     * @param array $roles_permitidos
     */
    protected function verificar_acceso($roles_permitidos = []) {
        $usuario = $this->User->get_info();

        if (!in_array($usuario->rol, $roles_permitidos)) {
            $this->mostrar_error_acceso();
        }
    }

    /**
     * Muestra mensaje de acceso denegado con redirección elegante
     */
    protected function mostrar_error_acceso() {
        $this->load->view("parcial/error_acceso");
        exit;
    }
}