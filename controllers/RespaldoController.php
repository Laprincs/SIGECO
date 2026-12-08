<?php
include("secure_area.php");
class RespaldoController extends secure_area {
    function __construct() {
        parent::__construct();
        $this->load->model("Respaldo");
    }

    function index() {
        $this->verificar_acceso(['1', '3']);
        $data["all_backup"] = $this->Respaldo->get_all();
        $this->load->view("respaldo/respaldo_list", $data);
    }

    function generar_respaldo() {
        $this->verificar_acceso(['1', '3']);

        $database = $this->config->item("database");
        $user = $this->config->item("user");
        $password = $this->config->item("password");
        $host = $this->config->item("host");

        $fecha = date("Y-m-d-H_i_s");
        $nombre_archivo = "database_backup_" . $fecha;
        $user_agent = $_SERVER['HTTP_USER_AGENT'];
        $path = 'backup/' . $nombre_archivo . '.sql';

        $pass_flag = !empty($password) ? "-p" . $password : "";
        $command = "C:\\xampp\\mysql\\bin\\mysqldump --opt -h{$host} -u{$user} {$pass_flag} {$database} > {$path}";

        $output = array();
        exec($command, $output, $worked);

        $data['usuario_id'] = $this->session->userdata('user_id');
        $data['navegador'] = $user_agent;
        $data['url'] = $path;
        $data['fecha_registro'] = $fecha;

        switch ($worked) {
            case 0:
                $this->session->set_flashdata("success", "El respaldo se ha realizado con éxito");
                $this->Respaldo->save_backup_data($data);
                registrar_auditoria("respaldo", "respaldo", null, null, ["archivo" => $path]);
                break;
            case 1:
                $this->session->set_flashdata("error", "Se ha producido un error al generar el respaldo.");
                break;
            case 2:
                $this->session->set_flashdata("error", "Se ha producido un error de conexión a la base de datos.");
                break;
        }
        redirect("respaldo");
    }

    private function _enviar_respaldo_email($file_path, $nombre_archivo) {
        $destino = 'sigeco05@gmail.com';
        $asunto = "SIGECO - Respaldo: {$nombre_archivo}";

        $boundary = md5(time());
        $nl = "\r\n";

        $headers = "MIME-Version: 1.0" . $nl;
        $headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"" . $nl;
        $headers .= "From: SIGECO Respaldo <sigeco05@gmail.com>" . $nl;
        $headers .= "Reply-To: sigeco05@gmail.com" . $nl;

        $html = "<div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;'>";
        $html .= "<div style='background:#4A285D;color:white;padding:20px;text-align:center;border-radius:8px 8px 0 0;'>";
        $html .= "<h2 style='margin:0;'>SIGECO - Respaldo de Base de Datos</h2></div>";
        $html .= "<div style='padding:20px;border:1px solid #e0e0e0;border-top:none;border-radius:0 0 8px 8px;'>";
        $html .= "<p><strong>Archivo:</strong> {$nombre_archivo}</p>";
        $html .= "<p><strong>Fecha:</strong> " . date('d/m/Y H:i:s') . "</p>";
        $html .= "<p><strong>Tamaño:</strong> " . number_format(filesize($file_path) / 1024, 2) . " KB</p>";
        $html .= "<hr style='border-color:#E9D8F0;'>";
        $html .= "<p>Adjunto encontrarás el archivo SQL del respaldo de la base de datos.</p>";
        $html .= "</div>";
        $html .= "<div style='text-align:center;padding:10px;font-size:11px;color:#999;'>";
        $html .= "SIGECO - Sistema de Gestión Comunitaria &copy; 2025</div></div>";

        $sql_content = file_get_contents($file_path);
        $sql_base64 = chunk_split(base64_encode($sql_content));

        $body = "--{$boundary}" . $nl;
        $body .= "Content-Type: text/html; charset=UTF-8" . $nl;
        $body .= "Content-Transfer-Encoding: 7bit" . $nl;
        $body .= $nl;
        $body .= $html . $nl;
        $body .= "--{$boundary}" . $nl;
        $body .= "Content-Type: application/octet-stream; name=\"{$nombre_archivo}\"" . $nl;
        $body .= "Content-Transfer-Encoding: base64" . $nl;
        $body .= "Content-Disposition: attachment; filename=\"{$nombre_archivo}\"" . $nl;
        $body .= $nl;
        $body .= $sql_base64;
        $body .= "--{$boundary}--" . $nl;

        return mail($destino, $asunto, $body, $headers);
    }

    function eliminar($id = null) {
        $this->verificar_acceso(['3']);

        $data["id"] = $id;
        if ($this->Respaldo->delete_backup($data)) {
            registrar_auditoria("eliminar", "respaldo", $id);
            $this->session->set_flashdata("success", "Respaldo eliminado correctamente");
        } else {
            $this->session->set_flashdata("danger", "No se pudo eliminar el respaldo");
        }
        redirect("respaldo");
    }

    function enviar_respaldo($id = null) {
        $this->verificar_acceso(['1', '3']);

        if (!$id) {
            $this->session->set_flashdata("error", "ID de respaldo inválido");
            redirect("respaldo");
            return;
        }

        $backup = $this->Respaldo->get_backup_by_id($id);
        if (!$backup) {
            $this->session->set_flashdata("error", "Respaldo no encontrado");
            redirect("respaldo");
            return;
        }

        $file_path = FCPATH . $backup->url;
        if (!file_exists($file_path)) {
            $this->session->set_flashdata("error", "Archivo de respaldo no encontrado");
            redirect("respaldo");
            return;
        }

        $conexion = @fsockopen("smtp.gmail.com", 587, $errno, $errstr, 5);
        if (!$conexion) {
            $this->session->set_flashdata("error", "No hay conexión a internet. No se pudo enviar el correo.");
            redirect("respaldo");
            return;
        }
        fclose($conexion);

        $nombre_archivo = basename($backup->url);
        if ($this->_enviar_respaldo_email($file_path, $nombre_archivo)) {
            $this->session->set_flashdata("success", "Respaldo enviado por correo exitosamente a sigeco05@gmail.com");
            registrar_auditoria("respaldo", "enviar_email", null, null, ["archivo" => $nombre_archivo]);
        } else {
            $this->session->set_flashdata("error", "Error al enviar el correo. Verifique la configuración del servidor.");
        }

        redirect("respaldo");
    }

    function restaurar($id = null) {
        $this->verificar_acceso(['3']);

        if (!$id) {
            $this->session->set_flashdata("error", "ID de respaldo inválido");
            redirect("respaldo");
            return;
        }

        $backup = $this->Respaldo->get_backup_by_id($id);
        if (!$backup) {
            $this->session->set_flashdata("error", "Respaldo no encontrado");
            redirect("respaldo");
            return;
        }

        $file_path = FCPATH . $backup->url;
        if (!file_exists($file_path)) {
            $this->session->set_flashdata("error", "Archivo de respaldo no encontrado: " . $backup->url);
            redirect("respaldo");
            return;
        }

        $this->_ejecutar_restauracion($file_path, basename($backup->url));
        registrar_auditoria("respaldo", "restaurar", null, null, ["archivo" => $backup->url, "backup_id" => $id]);
        redirect("respaldo");
    }

    function restaurar_archivo() {
        $this->verificar_acceso(['3']);

        if (!isset($_FILES['archivo_sql']) || $_FILES['archivo_sql']['error'] !== UPLOAD_ERR_OK) {
            $this->session->set_flashdata("error", "No se pudo subir el archivo");
            redirect("respaldo");
            return;
        }

        $file = $_FILES['archivo_sql'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($extension !== 'sql') {
            $this->session->set_flashdata("error", "El archivo debe ser .sql");
            redirect("respaldo");
            return;
        }

        if ($file['size'] > 50 * 1024 * 1024) {
            $this->session->set_flashdata("error", "El archivo no puede superar 50 MB");
            redirect("respaldo");
            return;
        }

        $destino = FCPATH . "backup/" . $file['name'];
        if (!move_uploaded_file($file['tmp_name'], $destino)) {
            $this->session->set_flashdata("error", "No se pudo guardar el archivo subido");
            redirect("respaldo");
            return;
        }

        $this->_ejecutar_restauracion($destino, $file['name']);
        registrar_auditoria("respaldo", "restaurar_subido", null, null, ["archivo_original" => $file['name'], "tamano" => $file['size']]);
        redirect("respaldo");
    }

    private function _ejecutar_restauracion($file_path, $nombre) {
        $database = $this->config->item("database");
        $user = $this->config->item("user");
        $password = $this->config->item("password");
        $host = $this->config->item("host");

        $pass_flag = !empty($password) ? "-p" . $password : "";

        // Paso 1: Dropear y recrear la BD
        $drop_sql = "DROP DATABASE IF EXISTS `{$database}`; CREATE DATABASE `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;";
        $drop_cmd = "C:\\xampp\\mysql\\bin\\mysql.exe -h{$host} -u{$user} {$pass_flag}";

        $descriptors = [
            0 => ["pipe", "r"],
            1 => ["pipe", "w"],
            2 => ["pipe", "w"],
        ];

        $process = proc_open($drop_cmd, $descriptors, $pipes);
        if (is_resource($process)) {
            fwrite($pipes[0], $drop_sql);
            fclose($pipes[0]);
            fclose($pipes[1]);
            $stderr = stream_get_contents($pipes[2]);
            fclose($pipes[2]);
            $drop_result = proc_close($process);

            if ($drop_result !== 0) {
                $this->session->set_flashdata("error", "Error al preparar la base de datos: " . $stderr);
                return;
            }
        }

        // Paso 2: Importar el SQL via stdin
        $cmd = "C:\\xampp\\mysql\\bin\\mysql.exe -h{$host} -u{$user} {$pass_flag} {$database}";

        $process = proc_open($cmd, $descriptors, $pipes);

        if (is_resource($process)) {
            fwrite($pipes[0], file_get_contents($file_path));
            fclose($pipes[0]);

            $stdout = stream_get_contents($pipes[1]);
            fclose($pipes[1]);

            $stderr = stream_get_contents($pipes[2]);
            fclose($pipes[2]);

            $exit_code = proc_close($process);

            if ($exit_code === 0) {
                $this->session->set_flashdata("success", "Base de datos restaurada correctamente desde: " . $nombre);
            } else {
                $error = !empty($stderr) ? $stderr : $stdout;
                $this->session->set_flashdata("error", "Error al restaurar: " . $error);
            }
        } else {
            $this->session->set_flashdata("error", "No se pudo ejecutar el comando de restauración");
        }
    }
}
