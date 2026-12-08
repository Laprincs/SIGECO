<?php
include("secure_area.php");

class UserController extends secure_area
{
    function __construct()
    {
        parent::__construct();
        $this->load->model("Respuesta");
    }

    function index()
    {

        $this->verificar_acceso(['1', '3']);
        $data["all_users"] = $this->User->get_all();
        $this->load->view("usuario/lista", $data);
    }

    function create()
    {

        $this->verificar_acceso(['1', '3']);
        $data = [];
        $data["roles"] = $this->User->get_roles();
        if ($this->session->userdata("POST_DATA")) {
            $post = $this->session->userdata("POST_DATA");
            $data = array_merge($data, $post);
            $data["Usuario"] = (object) $post;
            $this->session->unset_userdata("POST_DATA");
        }
        $this->load->view("usuario/index", $data);
    }

    function edit($id = null)
    {

        $this->verificar_acceso(['1', '3']);
        $data["Usuario"] = $this->User->get_info($id);
        $data["roles"] = $this->User->get_roles();
        if ($this->session->userdata("POST_DATA")) {
            $post = $this->session->userdata("POST_DATA");
            $data["Usuario"] = (object) array_merge((array) $data["Usuario"], $post);
            $data = array_merge($data, $post);
            $this->session->unset_userdata("POST_DATA");
        }
        $this->load->view("usuario/index", $data);
    }
    public function delete($id = null)
    {
        $this->verificar_acceso(['1', '3']);
        $data["id"] = $id;

        if ($this->User->delete_user($data)) {
            registrar_auditoria("eliminar", "usuario", $id);
            $this->session->set_flashdata("success", "Usuario eliminado permanentemente");
        } else {
            $this->session->set_flashdata("danger", "No se pudo eliminar el usuario");
        }

        redirect("user");
    }

    public function disable($id = null)
    {
        $this->verificar_acceso(['1', '3']);
        $data["id"] = $id;

        if ($this->User->disable_user($data)) {
            registrar_auditoria("desactivar", "usuario", $id);
            $this->session->set_flashdata("success", "Usuario desactivado correctamente");
        } else {
            $this->session->set_flashdata("danger", "No se pudo desactivar el usuario");
        }

        redirect("user");
    }

    public function enable($id = null)
    {
        $this->verificar_acceso(['1', '3']);
        $data["id"] = $id;

        if ($this->User->enable_user($data)) {
            registrar_auditoria("activar", "usuario", $id);
            $this->session->set_flashdata("success", "Usuario activado correctamente");
        } else {
            $this->session->set_flashdata("danger", "No se pudo activar el usuario");
        }

        redirect("user");
    }


    function perfil()
    {

        $data = $this->User->get_info();
        $usuario_id = $this->session->userdata('user_id');

        $data->preguntas = $this->User->get_preguntas();
        $data->respuestas = $this->User->get_respuestas_usuario($usuario_id);

        $this->load->view("usuario/perfil", $data);
    }
    public function update_personal($id)
    {
        // Verificar que solo el propio usuario o un admin pueda editar
        $usuario_id = $this->session->userdata('user_id');
        $rol = $this->session->userdata('rol');
        if (!in_array($rol, ['1', '3']) && $usuario_id != $id) {
            $this->mostrar_error_acceso();
        }

        $usuario = $this->User->get_info($id);


        $data = [
            'id' => $id,
            'nombre' => $_POST['nombre'],
            'apellido' => $_POST['apellido'],
            'correo' => $_POST['correo'],
            'username' => $usuario->username,
            'password' => $usuario->password,
            'rol' => $usuario->rol,
        ];

        if ($this->User->save_update($data)) {
            registrar_auditoria("actualizar", "usuario", $id, null, ["campo" => "datos_personales", "username" => $usuario->username]);
            $this->session->set_flashdata('success', 'Información personal actualizada correctamente.');
        } else {
            $this->session->set_flashdata('error', 'No se actualizó la información.');
        }

        redirect('user/perfil/' . $id);
    }

    public function update_password($id)
    {
        // Verificar que solo el propio usuario o un admin pueda cambiar contraseña
        $usuario_id = $this->session->userdata('user_id');
        $rol = $this->session->userdata('rol');
        if (!in_array($rol, ['1', '3']) && $usuario_id != $id) {
            $this->mostrar_error_acceso();
        }

        if (empty($_POST['password_actual']) || empty($_POST['password_nueva']) || empty($_POST['re_password'])) {
            $this->session->set_flashdata('error', 'Debe llenar todos los campos.');
            redirect("user/perfil/" . $id);
            return;
        }


        $usuario = $this->User->get_info($id);

        if (!$usuario) {
            $this->session->set_flashdata('error', 'Usuario no encontrado.');
            redirect("user/perfil/" . $id);
            return;
        }


        if (!password_verify($_POST['password_actual'], $usuario->password)) {
            $this->session->set_flashdata('error', 'La contraseña actual no es correcta.');
            redirect("user/perfil/" . $id);
            return;
        }


        if ($_POST['password_nueva'] !== $_POST['re_password']) {
            $this->session->set_flashdata('error', 'Las contraseñas nuevas no coinciden.');
            redirect("user/perfil/" . $id);
            return;
        }


        if (strlen($_POST['password_nueva']) < 8) {
            $this->session->set_flashdata('error', 'La nueva contraseña debe tener al menos 8 caracteres.');
            redirect("user/perfil/" . $id);
            return;
        }


        $hash = password_hash($_POST['password_nueva'], PASSWORD_BCRYPT);
        $data = [
            'password' => $hash,
            'id' => $id
        ];

        $ok = $this->User->actualizar_password($data);

        if ($ok) {
            registrar_auditoria("cambiar_password", "usuario", $id, null, ["username" => $usuario->username]);
            $this->session->set_flashdata('success', 'Contraseña actualizada correctamente.');
        } else {
            $this->session->set_flashdata('error', 'No se pudo actualizar la contraseña.');
        }

        redirect("user/perfil/" . $id);
    }



    public function update_security($id = null)
    {
        $usuario_id = $this->session->userdata('user_id');

        // Verificar que solo el propio usuario o un admin pueda editar
        $rol = $this->session->userdata('rol');
        if (!in_array($rol, ['1', '3']) && $usuario_id != $id) {
            $this->mostrar_error_acceso();
        }

        // Asegurarse de que hay datos
        if (empty($_POST['pregunta']) || empty($_POST['respuesta'])) {
            $this->session->set_flashdata('error', ['¡Error! Debe llenar todas las preguntas y respuestas.']);
            redirect('user/perfil/' . $id);
        }

        $preguntas = $_POST['pregunta'];
        $respuestas = $_POST['respuesta'];

        // Primero eliminamos las respuestas existentes de este usuario
        $this->Respuesta->eliminar(['usuario_id' => $id]);

        // Guardamos las nuevas respuestas
        foreach ($preguntas as $key => $pregunta_id) {
            $data = [
                'usuario_id' => $id,
                'pregunta_id' => $pregunta_id,
                'respuesta' => password_hash($respuestas[$key], PASSWORD_BCRYPT)
            ];
            $this->Respuesta->save($data);
        }

        $this->session->set_flashdata('success', 'Preguntas de seguridad actualizadas correctamente.');
        registrar_auditoria("actualizar_seguridad", "usuario", $id, null, ["campo" => "preguntas_seguridad", "cantidad" => count($preguntas)]);
        redirect('user/perfil/' . $id);
    }



    public function update_foto($id)
    {
        $usuario_id = $this->session->userdata('user_id');
        $rol = $this->session->userdata('rol');

        // Solo admin o el mismo usuario puede actualizar la foto
        if (!in_array($rol, ['1', '3']) && $usuario_id != $id) {
            $this->mostrar_error_acceso();
        }

        if (!empty($_FILES['foto']['name'])) {
            // Crear carpeta uploads si no existe
            $upload_path = './uploads/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }

            // Validar que sea una imagen
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
            $file_type = $_FILES['foto']['type'];
            
            if (!in_array($file_type, $allowed_types)) {
                $this->session->set_flashdata('error', 'Solo se permiten archivos JPG o PNG');
                redirect('user/perfil/' . $id);
                return;
            }

            // Validar tamaño (2MB máximo)
            if ($_FILES['foto']['size'] > 2097152) {
                $this->session->set_flashdata('error', 'La imagen no debe superar 2MB');
                redirect('user/perfil/' . $id);
                return;
            }

            // Generar nombre único
            $extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $foto = 'perfil_' . $id . '_' . time() . '.' . $extension;
            $destino = $upload_path . $foto;

            // Eliminar foto anterior si existe
            $usuario_actual = $this->User->get_info($id);
            if (!empty($usuario_actual->foto)) {
                $foto_anterior = $upload_path . $usuario_actual->foto;
                if (file_exists($foto_anterior)) {
                    unlink($foto_anterior);
                }
            }

            // Mover archivo
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $destino)) {
                $this->User->update_foto(['id' => $id, 'foto' => $foto]);
                registrar_auditoria("actualizar_foto", "usuario", $id, null, ["archivo" => $foto]);
                $this->session->set_flashdata('success', 'Foto actualizada correctamente');
            } else {
                $this->session->set_flashdata('error', 'Error al guardar la imagen');
            }
        }
        redirect('user/perfil/' . $id);
    }

    public function delete_foto($id)
    {
        $usuario_id = $this->session->userdata('user_id');
        $rol = $this->session->userdata('rol');

        // Solo admin o el mismo usuario puede eliminar la foto
        if (!in_array($rol, ['1', '3']) && $usuario_id != $id) {
            $this->mostrar_error_acceso();
        }

        $usuario = $this->User->get_info($id);
        
        if (!empty($usuario->foto)) {
            $foto_path = './uploads/' . $usuario->foto;
            
            // Eliminar archivo físico
            if (file_exists($foto_path)) {
                unlink($foto_path);
            }
            
            // Eliminar de la base de datos
            $this->User->update_foto(['id' => $id, 'foto' => '']);
            registrar_auditoria("eliminar_foto", "usuario", $id);

            $this->session->set_flashdata('success', 'Foto eliminada correctamente');
        }

        redirect('user/perfil/' . $id);
    }


    function save($id = null)
    {

        $usuario_id = $this->session->userdata('user_id');
        $rol = $this->session->userdata('rol');

        // Reglas de acceso
        if ($id === null && !in_array($rol, ['1', '3'])) {
            $this->mostrar_error_acceso();
        }
        if ($id !== null && !in_array($rol, ['1', '3']) && $usuario_id != $id) {
            $this->mostrar_error_acceso();
        }


        $errors = [];

        $data["username"] = htmlspecialchars(trim($_POST["username"]), ENT_QUOTES, 'UTF-8');
        $data["cedula"] = htmlspecialchars(trim($_POST["cedula"]), ENT_QUOTES, 'UTF-8');
        $data["nombre"] = htmlspecialchars(trim($_POST["nombre"]), ENT_QUOTES, 'UTF-8');
        $data["apellido"] = htmlspecialchars(trim($_POST["apellido"]), ENT_QUOTES, 'UTF-8');
        $data["correo"] = htmlspecialchars(trim($_POST["correo"]), ENT_QUOTES, 'UTF-8');
        $data["rol"] = intval($_POST["rol"]);
        $data["password"] = trim($_POST["password"]);
        $data["re_password"] = trim($_POST["re_password"]);
        $data["pregunta"] = isset($_POST["pregunta"]) ? array_map('intval', $_POST["pregunta"]) : [];
        $data["respuesta"] = isset($_POST["respuesta"]) ? array_map(function ($r) {
            return htmlspecialchars(trim($r), ENT_QUOTES, 'UTF-8');
        }, $_POST["respuesta"]) : [];




        if (empty($data["cedula"]))
            $errors[] = "No se aceptan campos en blanco en Cédula";
        if (!is_numeric($data["cedula"]))
            $errors[] = "No se aceptan carácteres en Cédula";
        if (strlen($data["cedula"]) < 6)
            $errors[] = "Mínimo 6 dígitos en Cédula";
        if (strlen($data["cedula"]) > 8)
            $errors[] = "Máximo 8 dígitos en Cédula";

        if (empty($data["nombre"]))
            $errors[] = "No se aceptan campos en blanco en nombre";
        if (is_numeric($data["nombre"]))
            $errors[] = "No se aceptan números en Nombre";
        if (strlen($data["nombre"]) < 3)
            $errors[] = "Mínimo 3 carácteres en Nombre";
        if (strlen($data["nombre"]) > 25)
            $errors[] = "Máximo 25 caráteres en Nombre";

        if (empty($data["apellido"]))
            $errors[] = "No se aceptan campos en blanco en apellido";
        if (is_numeric($data["apellido"]))
            $errors[] = "No se aceptan números en Apellido";
        if (strlen($data["apellido"]) < 3)
            $errors[] = "Mínimo 3 carácteres en Apellido";
        if (strlen($data["apellido"]) > 25)
            $errors[] = "Máximo 25 caráteres en Apellido";

        if (empty($data["username"]))
            $errors[] = "No se aceptan campos en blanco en usuario";
        if (strlen($data["username"]) < 3)
            $errors[] = "Mínimo 3 carácteres en Usuario";

        if (!$this->User->existe_rol($data["rol"]))
            $errors[] = "Seleccione un tipo de usuario";

        // Validación de contraseña: requerida solo al crear
        if ($id == null) {
            if (empty($data["password"]))
                $errors[] = "No se aceptan campos en blanco en contraseña";
        }

        if (!empty($data["password"])) {
            if (strlen($data["password"]) < 8)
                $errors[] = "Mínimo 8 carácteres en Contraseña";
            if (strlen($data["password"]) > 16)
                $errors[] = "Máximo 16 carácteres en Contraseña";
            if (!preg_match('/[A-Z]/', $data["password"]))
                $errors[] = "La contraseña debe contener al menos una letra mayúscula";
            if (!preg_match('/[a-z]/', $data["password"]))
                $errors[] = "La contraseña debe contener al menos una letra minúscula";
            if (!preg_match('/[0-9]/', $data["password"]))
                $errors[] = "La contraseña debe contener al menos un número";
            if (!preg_match('/[\W]/', $data["password"]))
                $errors[] = "La contraseña debe contener al menos un carácter especial";
        }

        if ($id != null) {
            foreach ($data['pregunta'] as $value) {
                if ($value == 0) {
                    $errors[] = "Falta una pregunta por seleccionar";
                    break;
                }
            }
            if (!empty($data["password"]) && $data['password'] !== $data['re_password']) {
                $errors[] = "Las contraseñas no coinciden";
            }
        }

        if (!empty($data["cedula"]) && $this->User->existe_cedula($data["cedula"], $id)) {
            $errors[] = "La Cédula ya está registrada en el sistema.";
        }

        if (count($errors) > 0) {
            set_post_data($data);
            $this->session->set_flashdata("error", $errors);
            redirect($id != null ? "user/edit/$id" : "user/create");
        }

        // Solo hashear si se proporcionó contraseña
        if (!empty($data["password"])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        } else {
            unset($data['password']);
        }

        if ($id == null) {
            if ($this->User->save($data)) {
                registrar_auditoria("crear", "usuario", null, null, ["username" => $data["username"]]);
                $this->session->set_flashdata("success", "El usuario fue creado exitosamente!");
            }
        } else {
            $data['id'] = $id;
            if ($this->User->save_update($data)) {
                registrar_auditoria("actualizar", "usuario", $id, null, ["username" => $data["username"]]);
                $respuesta = $this->Respuesta->get_info_by_user_id(["usuario_id" => $data['id']]);
                if (!empty($respuesta)) {
                    $this->Respuesta->eliminar(['usuario_id' => $data['id']]);
                }
                foreach ($data["pregunta"] as $key => $pregunta_id) {
                    $res_data["pregunta_id"] = $pregunta_id;
                    $res_data['respuesta'] = password_hash($data['respuesta'][$key], PASSWORD_BCRYPT);
                    $res_data['usuario_id'] = $data['id_usuario'] = $data['id'];
                    $this->Respuesta->save($res_data);
                }
                $this->session->set_flashdata("success", "Datos del usuario actualizados exitosamente!");
            }
        }
        redirect("user");
    }

    function cerrar_sesion()
    {
        registrar_auditoria("logout", "usuario", $this->session->userdata('user_id'));
        $this->session->sess_destroy();
        redirect("login");
    }

    function cerrar_sesion_inactividad()
    {
        registrar_auditoria("logout_inactividad", "usuario", $this->session->userdata('user_id'));
        $this->session->sess_destroy();
        redirect("login");
    }

    function activar_sesion()
    {
        $this->session->set_userdata('last_activity', time());
    }

    function auditoria()
    {
        $this->verificar_acceso(['3']);
        $this->load->model("Auditoria");
        $data["registros"] = $this->Auditoria->get_all(200);
        $this->load->view("usuario/auditoria", $data);
    }

    function eliminar_auditoria($id = null)
    {
        $this->verificar_acceso(['3']);
        $this->load->model("Auditoria");

        if ($this->Auditoria->delete_registro(["id" => $id])) {
            registrar_auditoria("eliminar", "auditoria", $id);
            $this->session->set_flashdata("success", "Registro de auditoria eliminado");
        } else {
            $this->session->set_flashdata("danger", "No se pudo eliminar el registro");
        }
        redirect("user/auditoria");
    }

    function limpiar_auditoria()
    {
        $this->verificar_acceso(['3']);
        if (($_SERVER["REQUEST_METHOD"] ?? "GET") !== "POST") {
            redirect("user/auditoria");
            return;
        }
        $this->load->model("Auditoria");
        $total = $this->Auditoria->limpiar_todo();
        registrar_auditoria("limpiar_historial", "auditoria", null, null, ["eliminados" => $total]);
        $this->session->set_flashdata("success", "Historial eliminado ({$total} registro(s)). Se guardó una única entrada con esta limpieza.");
        redirect("user/auditoria");
    }
}