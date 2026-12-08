<?php
include("secure_area.php");
class CilindroController extends secure_area {
    function __construct() {
        parent::__construct();
        $this->load->library("Session");
        $this->load->helper("url");
        $this->load->helper("auxiliar");
        $this->load->model("Cilindro");
    }
    // Auditoría: Se agregan datos de referencia (combos) para eliminar consultas SQL directas en la vista
    function index() {
        $this->session->unset_userdata("POST_DATA");
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
        header("Expires: 0");
        $data["all_users"] = $this->Cilindro->get_all();
        $data["empresas"] = $this->Cilindro->get_empresas();
        $data["tipos_boca"] = $this->Cilindro->get_tipos_boca();
        $data["tamanos"] = $this->Cilindro->get_tamanos();
        $data["jefes"] = $this->Cilindro->get_jefes_activos();
        $this->load->view("cilindro/index", $data);
    }

    // Auditoría: Se agregan datos de referencia para el formulario de creación
    function create() {
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
        header("Expires: 0");
        $data["empresas"] = $this->Cilindro->get_empresas();
        $data["tipos_boca"] = $this->Cilindro->get_tipos_boca();
        $data["tamanos"] = $this->Cilindro->get_tamanos();
        $data["jefes"] = $this->Cilindro->get_jefes_activos();
        if ($this->session->userdata("POST_DATA")) {
            $post = $this->session->userdata("POST_DATA");
            $data = array_merge($data, $post);
        }
        $this->session->unset_userdata("POST_DATA");
        $this->load->view("cilindro/index", $data);
    }

   
    function save($id = null) {
        $this->verificar_acceso([1, 3]);
        $jefe_id = $_POST["jefe_de_familia"];
        $empresas = $_POST["empresa"];
        $tipos = $_POST["tipo_de_boca"];
        $tamanos = $_POST["tamano"];
        $cantidades = $_POST["cantidad"];

        if (empty($jefe_id)) {
            $this->session->set_flashdata("error", "Debe seleccionar un Jefe de Familia.");
            redirect("cilindro/create");
        }

        $errors = array();
        $registros = array();
        for ($i = 0; $i < count($empresas); $i++) {
            if (empty($empresas[$i]) || empty($tipos[$i]) || empty($tamanos[$i]) || empty($cantidades[$i])) {
                $errors[] = "Fila " . ($i + 1) . ": Todos los campos son obligatorios.";
                continue;
            }
            $key = $empresas[$i] . "-" . $tipos[$i] . "-" . $tamanos[$i];
            $duplicado = false;
            foreach ($registros as $r) {
                if ($key === $r["empresa"] . "-" . $r["tipo_de_boca"] . "-" . $r["tamano"]) {
                    $errors[] = "Fila " . ($i + 1) . ": Ya existe un cilindro con la misma empresa, tipo de boca y tamaño.";
                    $duplicado = true;
                    break;
                }
            }
            if ($duplicado) continue;
            $registros[] = array(
                "empresa"            => $empresas[$i],
                "tipo_de_boca"       => $tipos[$i],
                "tamano"             => $tamanos[$i],
                "cantidad"           => $cantidades[$i],
                "jefe_de_familia_id" => $jefe_id,
            );
        }

        if (count($errors) > 0) {
            set_post_data($_POST);
            $this->session->set_flashdata("error", $errors);
            redirect("cilindro/create");
        }

        if (empty($registros)) {
            set_post_data($_POST);
            $this->session->set_flashdata("error", "Debe agregar al menos un cilindro.");
            redirect("cilindro/create");
        }

        $guardados = $this->Cilindro->save_multiple($registros);
        if ($guardados > 0) {
            registrar_auditoria("crear", "cilindro", null, null, ["jefe_id" => (int)$jefe_id, "cantidad" => $guardados]);
            $this->session->set_flashdata("success", $guardados . " cilindro(s) registrado(s) exitosamente!");
        } else {
            $this->session->set_flashdata("danger", "Registro Fallido!");
        }

        redirect("cilindro/listar");
    }

    function listar() {
        $por_pagina = 6;
        $pagina = max(1, (int)($_GET['pagina'] ?? 1));

        $cilindros = $this->Cilindro->get_cilindros();
        $agrupados = array();
        foreach ($cilindros as $c) {
            $key = $c->jefe_de_familia_id;
            if (!isset($agrupados[$key])) {
                $agrupados[$key] = (object) array(
                    "jefe_id"    => $c->jefe_de_familia_id,
                    "nombre"     => $c->nombre,
                    "apellido"   => $c->apellido,
                    "cedula"     => $c->cedula,
                    "cilindros"  => array(),
                    "total_cant" => 0,
                );
            }
            $agrupados[$key]->cilindros[] = $c;
            $agrupados[$key]->total_cant += (int) $c->cantidad;
        }

        $agrupados = array_values($agrupados);
        $total = count($agrupados);
        $total_paginas = max(1, ceil($total / $por_pagina));
        $pagina = min($pagina, $total_paginas);
        $agrupados = array_slice($agrupados, ($pagina - 1) * $por_pagina, $por_pagina);

        $data["agrupados"] = $agrupados;
        $data["pagina"] = $pagina;
        $data["total_paginas"] = $total_paginas;
        $this->load->view("cilindro/listar", $data);
    }

    function editar($id) {
        $cilindro = $this->Cilindro->get_cilindro_by_id($id);
        if (!$cilindro) {
            $this->session->set_flashdata("error", "Cilindro no encontrado.");
            redirect("cilindro/listar");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();
            $data["empresa"] = $_POST["empresa"];
            $data["tipo_de_boca"] = $_POST["tipo_de_boca"];
            $data["tamano"] = $_POST["tamano"];
            $data["cantidad"] = $_POST["cantidad"];
            $data["jefe_de_familia_id"] = $_POST["jefe_de_familia"];

            $errors = array();
            if (empty($data["empresa"])) $errors[] = "Empresa es requerida";
            if (empty($data["tipo_de_boca"])) $errors[] = "Tipo de boca es requerido";
            if (empty($data["tamano"])) $errors[] = "Tamaño es requerido";
            if (empty($data["cantidad"])) $errors[] = "Cantidad es requerida";

            if (count($errors) > 0) {
                $this->session->set_flashdata("error", $errors);
                redirect("cilindro/editar/" . $id);
            }

            if ($this->Cilindro->update_cilindro($id, $data)) {
                registrar_auditoria("actualizar", "cilindro", $id, null, ["empresa" => $data["empresa"], "jefe_id" => (int)$data["jefe_de_familia_id"]]);
                $this->session->set_flashdata("success", "Cilindro actualizado exitosamente!");
            } else {
                $this->session->set_flashdata("error", "No se pudo actualizar el cilindro.");
            }
            redirect("cilindro/listar");
        }

        $data["cilindro"] = $cilindro;
        $data["empresas"] = $this->Cilindro->get_empresas();
        $data["tipos_boca"] = $this->Cilindro->get_tipos_boca();
        $data["tamanos"] = $this->Cilindro->get_tamanos();
        $data["jefes"] = $this->Cilindro->get_jefes_activos();
        $this->load->view("cilindro/editar", $data);
    }

    function eliminar($id) {
        if ($this->Cilindro->delete_cilindro($id)) {
            registrar_auditoria("eliminar", "cilindro", $id);
            $this->session->set_flashdata("success", "Cilindro eliminado exitosamente!");
        } else {
            $this->session->set_flashdata("error", "No se pudo eliminar el cilindro.");
        }
        redirect("cilindro/listar");
    }

    function eliminar_jefe($jefe_id) {
        $eliminados = $this->Cilindro->delete_cilindros_by_jefe($jefe_id);
        if ($eliminados > 0) {
            registrar_auditoria("eliminar", "cilindro", null, null, ["jefe_id" => (int)$jefe_id, "cantidad" => $eliminados]);
            $this->session->set_flashdata("success", $eliminados . " cilindro(s) eliminado(s) exitosamente!");
        } else {
            $this->session->set_flashdata("error", "No se encontraron cilindros para eliminar.");
        }
        redirect("cilindro/listar");
    }

    function editar_jefe($jefe_id) {
        $jefe = $this->Cilindro->get_jefe_by_id($jefe_id);
        if (!$jefe) {
            $this->session->set_flashdata("error", "Jefe no encontrado.");
            redirect("cilindro/listar");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();
            $empresas = $_POST["empresa"];
            $tipos = $_POST["tipo_de_boca"];
            $tamanos = $_POST["tamano"];
            $cantidades = $_POST["cantidad"];
            $ids = $_POST["cilindro_id"];

            // IDs originales antes de guardar
            $cilindros_orig = $this->Cilindro->get_cilindros_by_jefe($jefe_id);
            $ids_originales = array();
            foreach ($cilindros_orig as $c) {
                $ids_originales[] = $c->id;
            }

            $errors = array();
            $actualizados = 0;
            $nuevos = 0;
            $mantenidos = array();

            for ($i = 0; $i < count($empresas); $i++) {
                if (empty($empresas[$i]) || empty($tipos[$i]) || empty($tamanos[$i]) || empty($cantidades[$i])) {
                    $errors[] = "Fila " . ($i + 1) . ": Todos los campos son obligatorios.";
                    continue;
                }
                $data = array(
                    "empresa"      => $empresas[$i],
                    "tipo_de_boca" => $tipos[$i],
                    "tamano"       => $tamanos[$i],
                    "cantidad"     => $cantidades[$i],
                );
                if (!empty($ids[$i]) && $ids[$i] > 0) {
                    $this->Cilindro->update_cilindro($ids[$i], $data);
                    $mantenidos[] = (int)$ids[$i];
                    $actualizados++;
                } else {
                    $data["jefe_de_familia_id"] = $jefe_id;
                    $this->Cilindro->save($data);
                    $nuevos++;
                }
            }

            // Eliminar cilindros que ya no están en el formulario
            $eliminados = 0;
            foreach ($ids_originales as $id_orig) {
                if (!in_array($id_orig, $mantenidos)) {
                    $this->Cilindro->delete_cilindro($id_orig);
                    $eliminados++;
                }
            }

            if (count($errors) > 0) {
                $this->session->set_flashdata("error", $errors);
            } else {
                $msg = "";
                if ($actualizados > 0) $msg .= $actualizados . " actualizado(s). ";
                if ($nuevos > 0) $msg .= $nuevos . " nuevo(s). ";
                if ($eliminados > 0) $msg .= $eliminados . " eliminado(s). ";
                $this->session->set_flashdata("success", "Guardado: " . trim($msg));
                registrar_auditoria("actualizar", "cilindro", null, null, ["jefe_id" => (int)$jefe_id, "actualizados" => $actualizados, "nuevos" => $nuevos, "eliminados" => $eliminados]);
            }
            redirect("cilindro/editar_jefe/" . $jefe_id);
        }

        $data["jefe"] = $jefe;
        $data["cilindros"] = $this->Cilindro->get_cilindros_by_jefe($jefe_id);
        $data["empresas"] = $this->Cilindro->get_empresas();
        $data["tipos_boca"] = $this->Cilindro->get_tipos_boca();
        $data["tamanos"] = $this->Cilindro->get_tamanos();
        $this->load->view("cilindro/editar_jefe", $data);
    }
}