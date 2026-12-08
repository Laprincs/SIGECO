<?php
include("secure_area.php");
class JefeController extends secure_area
{
    function __construct()
    {
        parent::__construct();
        $this->load->model("Jefe");
    }

    function index()
    {
        $step = isset($_GET['step']) ? (int) $_GET['step'] : null;

        if ($step) {
            $this->verificar_acceso(['1', '3']);
            $data["currentStep"] = $step;
            $data["calles"] = $this->Jefe->get_calles();
            $data["catalogos"] = $this->Jefe->get_catalogos();
            $this->load->view("jefe/index", $data);
        } else {
            $this->verificar_acceso(['1', '2', '3']);
            $data["all_users"] = $this->Jefe->get_all();
            $this->load->view("jefe/lista", $data);
        }
    }

    function carga()
    {
        $this->verificar_acceso(['1', '2', '3']);
        $data["cargas"] = $this->Jefe->get_cargas_by_jefe();
        $this->load->view("jefe/carga", $data);
    }

    function create()
    {
        $this->verificar_acceso(['1', '2', '3']);
        $data["calles"] = $this->Jefe->get_calles();
        $data["catalogos"] = $this->Jefe->get_catalogos();
        if ($this->session->userdata("POST_DATA")) {
            $post = $this->session->userdata("POST_DATA");
            $data["Jefe"] = (object) $post;
            $this->session->unset_userdata("POST_DATA");
        }
        $this->load->view("jefe/index", $data);
    }

    function edit($id = null)
    {
        $this->verificar_acceso(['1', '3']);
        $data["Jefe"] = $this->Jefe->get_info_by_id($id);
        $data["calles"] = $this->Jefe->get_calles();
        $data["catalogos"] = $this->Jefe->get_catalogos();
        $data["cargas"] = $this->Jefe->get_cargas_by_jefe($id);
        $data["currentStep"] = isset($_GET['step']) ? $_GET['step'] : 1;

        if ($this->session->userdata("POST_DATA")) {
            $post = $this->session->userdata("POST_DATA");
            $data["Jefe"] = (object) array_merge((array) $data["Jefe"], $post);
            $this->session->unset_userdata("POST_DATA");
        }

        $this->load->view("jefe/index", $data);
    }

    public function eliminar_carga($id = null)
    {
        $this->verificar_acceso(['1', '3']);
        $data["id"] = $id;

        if ($this->Jefe->delete_carga($data)) {
            registrar_auditoria("eliminar", "carga_familiar", $id);
            $this->session->set_flashdata("success", "Registro eliminado correctamente");
        } else {
            $this->session->set_flashdata("danger", "No se pudo eliminar el registro");
        }

        $step = isset($_GET['step']) ? $_GET['step'] : 1;
        $jefe_id = isset($_GET['jefe_id']) ? $_GET['jefe_id'] : 0;

        redirect("jefe/edit/$jefe_id?step=$step");
    }

    function save()
    {
        $this->verificar_acceso(['1', '2', '3']);

        $errors = array();
        $id = $_POST['id'] ?? null;

        // Capturar y validar datos del jefe
        $data = $this->_capturar_jefe();
        $errors = array_merge($errors, $this->_validar_jefe($data, $id));

        // Capturar y validar cargas familiares
        $cf_nombre = $_POST['cf_nombre'] ?? [];
        $cargas_data = array();
        for ($i = 0; $i < count($cf_nombre); $i++) {
            $carga = $this->_capturar_carga($i);
            $cargas_data[] = $carga;
            $errors = array_merge($errors, $this->_validar_carga($i, $carga));
        }

        // Si hay errores, guardar en sesión y redirigir
        if (count($errors) > 0) {
            set_post_data($data);
            $this->session->set_flashdata("error", $errors);
            redirect($id ? "jefe/edit/$id" : "jefe/create");
        }

        // Guardar jefe
        if ($id == null) {
            $jefe_id = $this->Jefe->save($data);
        } else {
            $data['id'] = $id;
            $this->Jefe->update_jefe($data);
            $jefe_id = $id;
        }

        // Guardar cargas familiares
        $cf_id = $_POST['cf_id'] ?? [];
        $cargas_enviadas = array();
        for ($i = 0; $i < count($cargas_data); $i++) {
            $cargas_data[$i]["jefe_id"] = $jefe_id;
            $carga_id = !empty($cf_id[$i]) ? $cf_id[$i] : null;

            if ($carga_id) {
                $cargas_data[$i]["id"] = $carga_id;
                $this->Jefe->update_carga($cargas_data[$i]);
                $cargas_enviadas[] = $carga_id;
            } else {
                $new_id = $this->Jefe->save_carga_familiar($cargas_data[$i]);
                $cargas_enviadas[] = $new_id;
            }
        }

        $this->session->set_flashdata(
            "success",
            $id ? "El Jefe fue actualizado exitosamente!" : "El Jefe fue creado exitosamente!"
        );
        registrar_auditoria($id ? "actualizar" : "crear", "jefe_de_familia", $jefe_id, null, ["cedula" => $data["cedula"], "nombre" => $data["nombre"]]);
        redirect("jefe");
    }

    function eliminar($id = null)
    {
        $this->verificar_acceso(['1', '3']);
        $data["id"] = $id;

        if ($this->Jefe->delete_status($data)) {
            registrar_auditoria("eliminar", "jefe_de_familia", $id);
            $this->session->set_flashdata("success", "El Jefe fue eliminado exitosamente!");
        } else {
            $this->session->set_flashdata('danger', 'No se pudo borrar el Jefe. Inténtalo de nuevo.');
        }

        redirect("jefe");
    }

    // ==================== MÉTODOS PRIVADOS ====================

    private function _capturar_jefe()
    {
        $fields = [
            "cedula", "nombre", "apellido", "fecha_de_nacimiento", "edad",
            "genero", "telefono", "correo", "calle_id", "numero_de_casa",
            "lider_de_calle", "discapacidad", "estudia", "trabaja",
            "sabe_leer", "sabe_escribir", "codigo_carnet", "serial_carnet"
        ];
        $catalogo_fields = [
            "estado", "municipio", "parroquia", "tipo_discapacidad",
            "nivel_de_estudio", "que_estudia", "ocupacion"
        ];
        $data = array();
        foreach ($fields as $f) {
            $data[$f] = htmlspecialchars(trim($_POST[$f] ?? ''));
        }
        foreach ($catalogo_fields as $f) {
            $v = trim($_POST[$f] ?? '');
            $data[$f . "_id"] = ctype_digit($v) ? $v : null;
        }
        return $data;
    }

    private function _capturar_carga($i)
    {
        $fields = [
            "cedula", "nombre", "apellido", "fecha_de_nacimiento", "edad",
            "genero", "telefono", "correo", "discapacidad",
            "estudia", "sabe_leer", "sabe_escribir", "trabaja"
        ];
        $catalogo_fields = [
            "tipo_discapacidad", "que_estudia", "nivel_de_estudio",
            "ocupacion", "parentesco"
        ];
        $data = array();
        foreach ($fields as $f) {
            $prefix = "cf_" . $f;
            $data[$f] = htmlspecialchars(trim($_POST[$prefix][$i] ?? ''));
        }
        foreach ($catalogo_fields as $f) {
            $v = trim($_POST["cf_" . $f][$i] ?? '');
            $data[$f . "_id"] = ctype_digit($v) ? $v : null;
        }
        $valor = trim($data["cedula"]);
        $data["cedula"] = $valor === '' ? 'Menor' : $valor;
        $data["is_menor"] = ($valor === '');
        return $data;
    }

    private function _validar_jefe($data, $id)
    {
        $errors = array();

        // Cédula duplicada
        if (!empty($data["cedula"])) {
            $existe = $this->Jefe->existe_cedula($data["cedula"], $id);
            if ($existe) {
                $errors[] = "Error Cédula: Ya existe un jefe registrado con esta cédula.";
            }
        }

        // Cédula
        if (empty($data["cedula"])) {
            $errors[] = "Cédula: No puede estar vacía.";
        } elseif (!ctype_digit($data["cedula"])) {
            $errors[] = "Cédula: Solo números.";
        } elseif (strlen($data["cedula"]) < 6) {
            $errors[] = "Cédula: Mínimo 6 dígitos.";
        } elseif (strlen($data["cedula"]) > 8) {
            $errors[] = "Cédula: Máximo 8 dígitos.";
        }

        // Nombre
        if (empty($data["nombre"])) {
            $errors[] = "Nombre: No puede estar vacío.";
        } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $data["nombre"])) {
            $errors[] = "Nombre: Solo letras.";
        } elseif (strlen($data["nombre"]) < 3) {
            $errors[] = "Nombre: Mínimo 3 caracteres.";
        } elseif (strlen($data["nombre"]) > 25) {
            $errors[] = "Nombre: Máximo 25 caracteres.";
        }

        // Apellido
        if (empty($data["apellido"])) {
            $errors[] = "Apellido: No puede estar vacío.";
        } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $data["apellido"])) {
            $errors[] = "Apellido: Solo letras.";
        } elseif (strlen($data["apellido"]) < 3) {
            $errors[] = "Apellido: Mínimo 3 caracteres.";
        } elseif (strlen($data["apellido"]) > 25) {
            $errors[] = "Apellido: Máximo 25 caracteres.";
        }

        // Fecha de nacimiento
        if (empty($data["fecha_de_nacimiento"])) {
            $errors[] = "Fecha de nacimiento: Obligatoria.";
        } else {
            $hoy = date("Y-m-d");
            if ($data["fecha_de_nacimiento"] > $hoy) {
                $errors[] = "Fecha de nacimiento: No puede ser futura.";
            } elseif ($data["fecha_de_nacimiento"] < "1900-01-01") {
                $errors[] = "Fecha de nacimiento: No puede ser tan antigua.";
            }
        }

        // Teléfono
        if (empty($data["telefono"])) {
            $errors[] = "Teléfono: No puede estar vacío.";
        } elseif (!ctype_digit($data["telefono"])) {
            $errors[] = "Teléfono: Solo números.";
        } elseif (strlen($data["telefono"]) != 11) {
            $errors[] = "Teléfono: Debe tener 11 dígitos.";
        }

        // Correo
        if (empty($data["correo"])) {
            $errors[] = "Correo: No puede estar vacío.";
        } elseif (!filter_var($data["correo"], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Correo: Formato inválido.";
        }

        // Género
        if (!in_array($data["genero"], ["Masculino", "Femenino"])) {
            $errors[] = "Género: Seleccione una opción válida.";
        }

        // Dirección
        if ($data["calle_id"] == 0) {
            $errors[] = "Calle: Debe seleccionar una opción.";
        }
        if (empty($data["numero_de_casa"])) {
            $errors[] = "Casa: Debe ingresar el número.";
        }
        if (empty($data["estado_id"])) {
            $errors[] = "Estado: Obligatorio.";
        } elseif (!$this->Jefe->existe_en_catalogo("estado", $data["estado_id"])) {
            $errors[] = "Estado: Seleccione una opción válida.";
        }
        if (empty($data["municipio_id"])) {
            $errors[] = "Municipio: Obligatorio.";
        } elseif (!$this->Jefe->existe_en_catalogo("municipio", $data["municipio_id"])) {
            $errors[] = "Municipio: Seleccione una opción válida.";
        }
        if (empty($data["parroquia_id"])) {
            $errors[] = "Parroquia: Obligatoria.";
        } elseif (!$this->Jefe->existe_en_catalogo("parroquia", $data["parroquia_id"])) {
            $errors[] = "Parroquia: Seleccione una opción válida.";
        }

        // Líder de calle
        if (!in_array($data["lider_de_calle"], ["Sí", "No"])) {
            $errors[] = "Líder de calle: Seleccione una opción.";
        }

        // Discapacidad
        if (!in_array($data["discapacidad"], ["Sí", "No"])) {
            $errors[] = "Discapacidad: Seleccione una opción.";
        }
        if ($data["discapacidad"] == "Sí" && empty($data["tipo_discapacidad_id"])) {
            $errors[] = "Tipo de discapacidad: Obligatorio.";
        }
        if (!empty($data["tipo_discapacidad_id"]) && !$this->Jefe->existe_en_catalogo("tipo_discapacidad", $data["tipo_discapacidad_id"])) {
            $errors[] = "Tipo de discapacidad: Seleccione una opción válida.";
        }

        // Datos académicos
        if (empty($data["nivel_de_estudio_id"])) {
            $errors[] = "Nivel de estudio: Seleccione una opción.";
        } elseif (!$this->Jefe->existe_en_catalogo("nivel_de_estudio", $data["nivel_de_estudio_id"])) {
            $errors[] = "Nivel de estudio: Seleccione una opción válida.";
        }
        if (!in_array($data["estudia"], ["Sí", "No"])) {
            $errors[] = "¿Estudia?: Seleccione una opción.";
        }
        if ($data["estudia"] == "Sí" && empty($data["que_estudia_id"])) {
            $errors[] = "¿Qué estudia?: Obligatorio.";
        }
        if (!empty($data["que_estudia_id"]) && !$this->Jefe->existe_en_catalogo("que_estudia", $data["que_estudia_id"])) {
            $errors[] = "¿Qué estudia?: Seleccione una opción válida.";
        }
        if (!in_array($data["trabaja"], ["Sí", "No"])) {
            $errors[] = "¿Trabaja?: Seleccione una opción.";
        }
        if ($data["trabaja"] == "Sí" && empty($data["ocupacion_id"])) {
            $errors[] = "Ocupación: Obligatorio.";
        }
        if (!empty($data["ocupacion_id"]) && !$this->Jefe->existe_en_catalogo("ocupacion", $data["ocupacion_id"])) {
            $errors[] = "Ocupación: Seleccione una opción válida.";
        }
        if (!in_array($data["sabe_leer"], ["Sí", "No"])) {
            $errors[] = "Sabe leer: Seleccione una opción.";
        }
        if (!in_array($data["sabe_escribir"], ["Sí", "No"])) {
            $errors[] = "Sabe escribir: Seleccione una opción.";
        }

        return $errors;
    }

    private function _validar_carga($i, $carga)
    {
        $errors = array();
        $f = "Carga Fila " . ($i + 1) . ": ";
        $is_menor = $carga["is_menor"];

        // Nombre
        if (empty($carga["nombre"])) {
            $errors[] = $f . "Nombre vacío.";
        } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $carga["nombre"])) {
            $errors[] = $f . "Nombre solo letras y espacios.";
        } elseif (strlen($carga["nombre"]) < 3) {
            $errors[] = $f . "Nombre mínimo 3 caracteres.";
        } elseif (strlen($carga["nombre"]) > 25) {
            $errors[] = $f . "Nombre máximo 25 caracteres.";
        }

        // Apellido
        if (empty($carga["apellido"])) {
            $errors[] = $f . "Apellido vacío.";
        } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $carga["apellido"])) {
            $errors[] = $f . "Apellido solo letras y espacios.";
        } elseif (strlen($carga["apellido"]) < 3) {
            $errors[] = $f . "Apellido mínimo 3 caracteres.";
        } elseif (strlen($carga["apellido"]) > 25) {
            $errors[] = $f . "Apellido máximo 25 caracteres.";
        }

        // Fecha de nacimiento
        if (empty($carga["fecha_de_nacimiento"])) {
            $errors[] = $f . "Fecha de nacimiento obligatoria.";
        } else {
            $hoy = date("Y-m-d");
            if ($carga["fecha_de_nacimiento"] > $hoy) {
                $errors[] = $f . "Fecha no puede ser futura.";
            } elseif ($carga["fecha_de_nacimiento"] < "1900-01-01") {
                $errors[] = $f . "Fecha demasiado antigua.";
            }
        }

        // Edad
        if ($carga["edad"] === '' || !is_numeric($carga["edad"]) || $carga["edad"] < 0 || $carga["edad"] > 120) {
            $errors[] = $f . "Edad inválida.";
        }

        // Parentesco
        if (empty($carga["parentesco_id"])) {
            $errors[] = $f . "Seleccione parentesco.";
        } elseif (!$this->Jefe->existe_en_catalogo("parentesco", $carga["parentesco_id"])) {
            $errors[] = $f . "Seleccione un parentesco válido.";
        }

        // Cédula (solo si NO es menor)
        if (!$is_menor) {
            if (empty($carga["cedula"])) {
                $errors[] = $f . "Cédula obligatoria.";
            } elseif (!ctype_digit($carga["cedula"])) {
                $errors[] = $f . "Cédula solo números.";
            } elseif (strlen($carga["cedula"]) < 6) {
                $errors[] = $f . "Cédula mínimo 6 dígitos.";
            } elseif (strlen($carga["cedula"]) > 8) {
                $errors[] = $f . "Cédula máximo 8 dígitos.";
            }

            // Teléfono
            if (empty($carga["telefono"])) {
                $errors[] = $f . "Teléfono requerido.";
            } elseif (!ctype_digit($carga["telefono"])) {
                $errors[] = $f . "Teléfono solo números.";
            } elseif (strlen($carga["telefono"]) != 11) {
                $errors[] = $f . "Teléfono debe tener 11 dígitos.";
            }

            // Correo
            if (empty($carga["correo"])) {
                $errors[] = $f . "Correo requerido.";
            } elseif (!filter_var($carga["correo"], FILTER_VALIDATE_EMAIL)) {
                $errors[] = $f . "Formato de correo inválido.";
            }
        }

        // Género
        if (!in_array($carga["genero"], ["Masculino", "Femenino"])) {
            $errors[] = $f . "Seleccione género válido.";
        }

        // Discapacidad
        if (!in_array($carga["discapacidad"], ["Sí", "No"])) {
            $errors[] = $f . "Seleccione si posee discapacidad.";
        }
        if ($carga["discapacidad"] == "Sí" && empty($carga["tipo_discapacidad_id"])) {
            $errors[] = $f . "Debe indicar el tipo de discapacidad.";
        }
        if (!empty($carga["tipo_discapacidad_id"]) && !$this->Jefe->existe_en_catalogo("tipo_discapacidad", $carga["tipo_discapacidad_id"])) {
            $errors[] = $f . "Seleccione un tipo de discapacidad válido.";
        }

        // Estudia
        if ($carga["estudia"] == "Sí") {
            if (empty($carga["que_estudia_id"])) {
                $errors[] = $f . "Debe indicar qué estudia.";
            }
            if (empty($carga["nivel_de_estudio_id"])) {
                $errors[] = $f . "Debe seleccionar nivel de estudio.";
            }
            if (!in_array($carga["sabe_leer"], ["Sí", "No"])) {
                $errors[] = $f . "Seleccione si sabe leer.";
            }
            if (!in_array($carga["sabe_escribir"], ["Sí", "No"])) {
                $errors[] = $f . "Seleccione si sabe escribir.";
            }
        }
        if (!empty($carga["que_estudia_id"]) && !$this->Jefe->existe_en_catalogo("que_estudia", $carga["que_estudia_id"])) {
            $errors[] = $f . "Seleccione qué estudia válido.";
        }
        if (!empty($carga["nivel_de_estudio_id"]) && !$this->Jefe->existe_en_catalogo("nivel_de_estudio", $carga["nivel_de_estudio_id"])) {
            $errors[] = $f . "Seleccione un nivel de estudio válido.";
        }

        // Trabajo
        if ($carga["trabaja"] == "Sí" && empty($carga["ocupacion_id"])) {
            $errors[] = $f . "Debe indicar ocupación.";
        }
        if (!empty($carga["ocupacion_id"]) && !$this->Jefe->existe_en_catalogo("ocupacion", $carga["ocupacion_id"])) {
            $errors[] = $f . "Seleccione una ocupación válida.";
        }

        return $errors;
    }
}
