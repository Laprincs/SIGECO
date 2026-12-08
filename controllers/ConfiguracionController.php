<?php
include("secure_area.php");
class ConfiguracionController extends secure_area {
    function __construct() {
        parent::__construct();
        $this->load->library("Session");
        $this->load->helper("url");
        $this->load->helper("auxiliar");
        $this->load->helper("reporte");
        $this->load->model("Configuracion");
    }

    function agregar() {
        $data = [];
        if ($this->session->userdata("POST_DATA")) {
            $data["Ajuste"] = (object) $this->session->userdata("POST_DATA");
            $this->session->unset_userdata("POST_DATA");
        }
        $this->load->view("configuracion/agregar", $data);
    }

    function index() {
        $this->verificar_acceso(['1', '3']);
        $this->load->view("configuracion/index");
    }

    function cilindros() {
        $this->verificar_acceso(['1', '3']);
        $data["all_cilindros"] = $this->Configuracion->get_all();
        $this->load->view("configuracion/cilindros", $data);
    }

    function metodos() {
        $this->verificar_acceso(['1', '3']);
        $data["all_metodos"] = $this->Configuracion->get_all2();
        $this->load->view("configuracion/metodos", $data);
    }

    function firmas() {
        $this->verificar_acceso(['1', '3']);
        $data["firmas"] = cargar_config_firmas();
        $this->load->view("configuracion/firmas", $data);
    }

    function save_cargos() {
        $this->verificar_acceso(['1', '3']);
        csrf_verify();

        $campos = [
            'cargo1' => 'El cargo de la firma 1',
            'cargo2' => 'El cargo de la firma 2',
        ];

        $nuevos = [];
        $errors = [];
        foreach ($campos as $campo => $etiqueta) {
            // Cada tarjeta envía solo su propio campo
            if (!isset($_POST[$campo])) continue;

            $valor = trim($_POST[$campo]);
            if ($valor === '') {
                $errors[] = $etiqueta . " es obligatorio.";
                continue;
            }
            if (mb_strlen($valor) > 60) {
                $errors[] = $etiqueta . " no puede superar 60 caracteres.";
                continue;
            }
            $nuevos[$campo] = $valor;
        }

        if (count($nuevos) === 0) {
            $errors[] = "No se recibió ningún cargo para guardar.";
        }

        if (count($errors) > 0) {
            $this->session->set_flashdata("error", implode("<br>", $errors));
            redirect("configuracion/firmas");
            return;
        }

        $config = cargar_config_firmas();
        $antes = [];
        foreach ($nuevos as $campo => $valor) {
            $antes[$campo] = $config[$campo];
            $config[$campo] = $valor;
        }

        $contenido = "<?php\n\$firmas_config = " . var_export($config, true) . ";\n";
        file_put_contents(APPPATH . 'config/firmas.php', $contenido);

        registrar_auditoria("actualizar", "firmas", null, $antes, $nuevos);
        $this->session->set_flashdata("success", "Cargo actualizado correctamente.");
        redirect("configuracion/firmas");
    }

    // -----------------------------------------------------------------------
    // CONSEJO COMUNAL
    // -----------------------------------------------------------------------
    function consejo() {
        $this->verificar_acceso(['1', '3']);
        $this->load->model("Jefe");
        $data["consejo"] = cargar_config_consejo();
        $data["catalogos"] = [
            "parroquia" => $this->Jefe->get_catalogo("parroquia"),
            "municipio" => $this->Jefe->get_catalogo("municipio"),
            "estado" => $this->Jefe->get_catalogo("estado"),
        ];
        $this->load->view("configuracion/consejo", $data);
    }

    function save_consejo() {
        $this->verificar_acceso(['1', '3']);
        $this->load->model("Jefe");
        $data = [
            'nombre'    => trim($_POST['nombre'] ?? ''),
            'rif'       => trim($_POST['rif'] ?? ''),
        ];

        $errors = [];
        if (empty($data['nombre'])) $errors[] = "El nombre es obligatorio.";
        if (empty($data['rif'])) $errors[] = "El RIF es obligatorio.";

        // Los selects envían ids: se resuelven al texto canónico del catálogo
        $etiquetas = ['parroquia' => 'La parroquia', 'municipio' => 'El municipio', 'estado' => 'El estado'];
        foreach ($etiquetas as $tabla => $etiqueta) {
            $id = trim($_POST[$tabla] ?? '');
            if ($id === '') {
                $errors[] = $etiqueta . " es obligator" . ($tabla == 'parroquia' ? 'ia.' : 'o.');
                continue;
            }
            $valor = null;
            if (ctype_digit($id)) {
                foreach ($this->Jefe->get_catalogo($tabla) as $op) {
                    if ($op->id == $id) { $valor = $op->valor; break; }
                }
            }
            if ($valor === null) {
                $errors[] = $etiqueta . ": Seleccione una opción válida.";
            } else {
                $data[$tabla] = $valor;
            }
        }

        if (count($errors) > 0) {
            $this->session->set_flashdata("error", implode("<br>", $errors));
            redirect("configuracion/consejo");
            return;
        }

        $config = cargar_config_consejo();
        $data['logo'] = $config['logo'];
        $contenido = "<?php\n\$consejo_config = " . var_export($data, true) . ";\n";
        file_put_contents(APPPATH . 'config/consejo.php', $contenido);

        registrar_auditoria("actualizar", "consejo_comunal", null, null, ["nombre" => $data['nombre'], "rif" => $data['rif']]);
        $this->session->set_flashdata("success", "Datos del consejo actualizados.");
        redirect("configuracion/consejo");
    }

    function upload_logo() {
        $this->verificar_acceso(['1', '3']);

        if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
            $this->session->set_flashdata('error', 'Seleccione un archivo válido.');
            redirect('configuracion/consejo');
            return;
        }

        $file = $_FILES['imagen'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (!in_array($ext, $allowed)) {
            $this->session->set_flashdata('error', 'Solo se permiten archivos JPG, JPEG o PNG.');
            redirect('configuracion/consejo');
            return;
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            $this->session->set_flashdata('error', 'El archivo no puede superar 2MB.');
            redirect('configuracion/consejo');
            return;
        }

        if ($ext === 'jpg' || $ext === 'jpeg') {
            $src = imagecreatefromjpeg($file['tmp_name']);
        } else {
            $src = imagecreatefrompng($file['tmp_name']);
        }

        if (!$src) {
            $this->session->set_flashdata('error', 'No se pudo procesar la imagen.');
            redirect('configuracion/consejo');
            return;
        }

        $max_w = 400;
        $max_h = 200;
        $orig_w = imagesx($src);
        $orig_h = imagesy($src);
        $ratio = min($max_w / $orig_w, $max_h / $orig_h);
        $new_w = (int)($orig_w * $ratio);
        $new_h = (int)($orig_h * $ratio);

        $dst = imagecreatetruecolor($new_w, $new_h);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_w, $new_h, $orig_w, $orig_h);

        $dir = FCPATH . 'assets/img/';
        $backup_dir = FCPATH . 'assets/img/backups/';
        $nombre = 'logo.png';
        $nombre_backup = 'logo_original.png';

        if (!is_dir($dir)) mkdir($dir, 0755, true);
        if (!is_dir($backup_dir)) mkdir($backup_dir, 0755, true);

        if (!file_exists($backup_dir . $nombre_backup) && file_exists($dir . $nombre)) {
            copy($dir . $nombre, $backup_dir . $nombre_backup);
        }

        $ok = imagepng($dst, $dir . $nombre);

        imagedestroy($src);
        imagedestroy($dst);

        if ($ok) {
            $config = cargar_config_consejo();
            $config['logo'] = 'assets/img/' . $nombre;
            $contenido = "<?php\n\$consejo_config = " . var_export($config, true) . ";\n";
            file_put_contents(APPPATH . 'config/consejo.php', $contenido);
            registrar_auditoria("actualizar", "logo", null, null, ["accion" => "subir"]);
            $this->session->set_flashdata('success', 'Logo subido exitosamente.');
        } else {
            $this->session->set_flashdata('error', 'Error al guardar el logo.');
        }

        redirect('configuracion/consejo');
    }

    function delete_logo() {
        $this->verificar_acceso(['1', '3']);
        $defaults = 'assets/img/logo.png';
        $backup_dir = FCPATH . 'assets/img/backups/';
        $nombre_backup = 'logo_original.png';
        $destino = FCPATH . $defaults;

        if (file_exists($backup_dir . $nombre_backup)) {
            copy($backup_dir . $nombre_backup, $destino);
        }

        $config = cargar_config_consejo();
        $config['logo'] = $defaults;
        $contenido = "<?php\n\$consejo_config = " . var_export($config, true) . ";\n";
        file_put_contents(APPPATH . 'config/consejo.php', $contenido);

        registrar_auditoria("actualizar", "logo", null, null, ["accion" => "restablecer"]);
        $this->session->set_flashdata('success', 'Logo restablecido a la imagen original.');
        redirect('configuracion/consejo');
    }

    function agregar_metodo($id = NULL) {
    $data["id"] = $id;
    $data["metodo_pago"] = trim($_POST["metodo_pago"]); // quitar espacios al inicio/final

    $errors = [];

    // Validaciones Metodo de Pago
    if (empty($data["metodo_pago"])) {
        $errors[] = "El campo Método de Pago es obligatorio.";
    } elseif (strlen($data["metodo_pago"]) > 50) {
        $errors[] = "El campo Método de Pago no puede tener más de 50 caracteres.";
    } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ0-9\s]+$/u", $data["metodo_pago"])) {
        $errors[] = "El campo Método de Pago solo puede contener letras, números y espacios.";
    }

    // Si hay errores, redirige al formulario agregar() con los datos
    if (count($errors) > 0) {
        $this->session->set_flashdata("error", implode("<br>", $errors));
        set_post_data($data);
        redirect("configuracion/agregar" . ($id ? "/".$id : ""));
        return;
    }
    // Guardar datos
        if ($this->Configuracion->agregar_metodo($data)) {
            registrar_auditoria($id ? "actualizar" : "crear", "metodo_de_pago", $id, null, ["metodo_pago" => $data["metodo_pago"]]);
            $this->session->set_flashdata("success", "Datos registrados exitosamente!");
            redirect("configuracion/metodos");
        } else {
            $this->session->set_flashdata("error", "Los Datos no fueron registrados!");
            redirect("configuracion/agregar" . ($id ? "/".$id : ""));
        }
}


  function save($id = NULL) {
    $data["id"] = $id;
    $data["tamano"] = trim($_POST["tamano"]);
    $data["precio"] = trim($_POST["precio"]);

    $errors = [];

    // Validaciones Tamaño
    if (empty($data["tamano"])) {
        $errors[] = "El campo Tamaño es obligatorio.";
    } elseif (strlen($data["tamano"]) > 10) {
        $errors[] = "El campo Tamaño no puede tener más de 10 caracteres.";
    } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ]+(?: [a-zA-ZáéíóúÁÉÍÓÚñÑ]+)*$/u", $data["tamano"])) {
        $errors[] = "El campo Tamaño solo puede contener letras y un único espacio entre palabras.";
    }

    // Validaciones Precio
    if (empty($data["precio"])) {
        $errors[] = "El campo Precio es obligatorio.";
    } elseif (!is_numeric($data["precio"]) || $data["precio"] <= 0) {
        $errors[] = "El campo Precio debe ser un número mayor a 0.";
    } elseif (strlen((string)(int)$data["precio"]) > 6) {
        $errors[] = "El campo Precio no puede tener más de 6 dígitos.";
    }

    // Si hay errores, redirige al mismo edit() con los datos
    if (count($errors) > 0) {
        $this->session->set_flashdata("error", implode("<br>", $errors));
        set_post_data($data);
        redirect($id != null ? "configuracion/edit/".$id : "configuracion/agregar");
        return;
    }

    // Guardar datos sin importar si cambiaron o no
    if ($this->Configuracion->save_update($data)) {
        registrar_auditoria($id ? "actualizar" : "crear", "tamano", $id, null, ["tamano" => $data["tamano"], "precio" => $data["precio"]]);
        $this->session->set_flashdata("success", "Datos actualizados exitosamente!");
        redirect("configuracion/cilindros");
    } else {
        $this->session->set_flashdata("error", "Los datos no fueron actualizados!");
        redirect("configuracion/cilindros");
    }
}




    function edit($id = null) {
        $data["Ajuste"] = $this->Configuracion->get_info_by_id($id);
        if ($this->session->userdata("POST_DATA")) {
            $post = $this->session->userdata("POST_DATA");
            $data["Ajuste"] = (object) array_merge((array) $data["Ajuste"], $post);
            $this->session->unset_userdata("POST_DATA");
        }
        $this->load->view("configuracion/editar", $data);
    }

    function delete_tamano($id) {
        $this->verificar_acceso(['1', '3']);
        if ($this->Configuracion->delete_tamano(["id" => $id])) {
            registrar_auditoria("eliminar", "tamano", $id);
            $this->session->set_flashdata("success", "Tamaño eliminado exitosamente.");
        } else {
            $this->session->set_flashdata("error", "No se pudo eliminar el tamaño.");
        }
        redirect("configuracion/cilindros");
    }

    function delete_metodo($id) {
        $this->verificar_acceso(['1', '3']);
        if ($this->Configuracion->delete_metodo(["id" => $id])) {
            registrar_auditoria("eliminar", "metodo_de_pago", $id);
            $this->session->set_flashdata("success", "Método de pago eliminado exitosamente.");
        } else {
            $this->session->set_flashdata("error", "No se pudo eliminar el método de pago.");
        }
        redirect("configuracion/metodos");
    }

    // -----------------------------------------------------------------------
    // FIRMAS Y SELLO
    // -----------------------------------------------------------------------
    function upload_firma() {
        $tipo = $_POST['tipo'] ?? '';
        if (!in_array($tipo, ['firma1', 'firma2', 'sello'])) {
            $this->session->set_flashdata('error', 'Tipo no válido.');
            redirect('configuracion/firmas');
            return;
        }

        if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
            $this->session->set_flashdata('error', 'Seleccione un archivo válido.');
            redirect('configuracion/firmas');
            return;
        }

        $file = $_FILES['imagen'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (!in_array($ext, $allowed)) {
            $this->session->set_flashdata('error', 'Solo se permiten archivos JPG, JPEG o PNG.');
            redirect('configuracion/firmas');
            return;
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            $this->session->set_flashdata('error', 'El archivo no puede superar 2MB.');
            redirect('configuracion/firmas');
            return;
        }

        $max_w = 500;
        $max_h = 300;

        if ($ext === 'jpg' || $ext === 'jpeg') {
            $src = imagecreatefromjpeg($file['tmp_name']);
        } else {
            $src = imagecreatefrompng($file['tmp_name']);
        }

        if (!$src) {
            $this->session->set_flashdata('error', 'No se pudo procesar la imagen.');
            redirect('configuracion/firmas');
            return;
        }

        $orig_w = imagesx($src);
        $orig_h = imagesy($src);

        $ratio = min($max_w / $orig_w, $max_h / $orig_h);
        $new_w = (int)($orig_w * $ratio);
        $new_h = (int)($orig_h * $ratio);

        $dst = imagecreatetruecolor($new_w, $new_h);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_w, $new_h, $orig_w, $orig_h);

        $dir = FCPATH . 'assets/img/';
        $backup_dir = FCPATH . 'assets/img/backups/';
        $nombre = $tipo . '.jpg';
        $nombre_backup = $tipo . '_original.jpg';

        if (!is_dir($dir)) mkdir($dir, 0755, true);
        if (!is_dir($backup_dir)) mkdir($backup_dir, 0755, true);

        if (!file_exists($backup_dir . $nombre_backup) && file_exists($dir . $nombre)) {
            copy($dir . $nombre, $backup_dir . $nombre_backup);
        }

        $ok = imagejpeg($dst, $dir . $nombre, 90);

        imagedestroy($src);
        imagedestroy($dst);

        if ($ok) {
            $this->actualizar_config_firmas($tipo, 'assets/img/' . $nombre);
            registrar_auditoria("actualizar", "firma", null, null, ["tipo" => $tipo, "accion" => "subir"]);
            $this->session->set_flashdata('success', ucfirst($tipo) . ' subido y redimensionado exitosamente.');
        } else {
            $this->session->set_flashdata('error', 'Error al guardar la imagen.');
        }

        redirect('configuracion/firmas');
    }

    function delete_firma() {
        $tipo = $_POST['tipo'] ?? '';
        if (!in_array($tipo, ['firma1', 'firma2', 'sello'])) {
            $this->session->set_flashdata('error', 'Tipo no válido.');
            redirect('configuracion/firmas');
            return;
        }

        $defaults = ['firma1' => 'assets/img/firma1.jpg', 'firma2' => 'assets/img/firma2.jpg', 'sello' => 'assets/img/sello.jpg'];
        $backup_dir = FCPATH . 'assets/img/backups/';
        $nombre = $tipo . '.jpg';
        $nombre_backup = $tipo . '_original.jpg';
        $destino = FCPATH . $defaults[$tipo];

        if (file_exists($backup_dir . $nombre_backup)) {
            copy($backup_dir . $nombre_backup, $destino);
        }

        $this->actualizar_config_firmas($tipo, $defaults[$tipo]);
        registrar_auditoria("actualizar", "firma", null, null, ["tipo" => $tipo, "accion" => "restablecer"]);
        $this->session->set_flashdata('success', ucfirst($tipo) . ' restablecido a la imagen original.');
        redirect('configuracion/firmas');
    }

    private function actualizar_config_firmas($tipo, $ruta) {
        $config = cargar_config_firmas();
        $config[$tipo] = $ruta;
        $contenido = "<?php\n\$firmas_config = " . var_export($config, true) . ";\n";
        file_put_contents(APPPATH . 'config/firmas.php', $contenido);
    }
}