<?php
include("secure_area.php");
class JornadaController extends secure_area {
    function __construct() {
        parent::__construct();
        $this->load->model("Jornada");
        $this->load->model("Jefe");
        $this->load->model("Cilindro");
        $this->load->model("Configuracion");
    }

    function gestionar() {
        $data["jornadas"] = $this->Jornada->get_all_jornadas();
        $data["jornada_abierta"] = $this->Jornada->get_jornada_abierta();
        $this->load->view("jornada/gestionar", $data);
    }

    function abrir() {
        $this->verificar_acceso([1, 2, 3]);

        $siguiente = $this->Jornada->get_numero_jornada_actual();
        $numero = $siguiente->siguiente;

        $data = [
            'numero_jornada' => $numero,
            'fecha_apertura' => date('Y-m-d H:i:s'),
            'usuario_id' => $this->session->userdata('user_id'),
            'observaciones' => htmlspecialchars(trim($_POST['observaciones'] ?? ''))
        ];

        if ($this->Jornada->abrir_jornada($data)) {
            registrar_auditoria("abrir", "jornada", null, null, ["numero_jornada" => $numero]);
            $this->session->set_flashdata("success", "Jornada #$numero abierta correctamente!");
        } else {
            $this->session->set_flashdata("error", "No se pudo abrir la jornada");
        }

        redirect("jornada/gestionar");
    }

    function cerrar($id = null) {
        $this->verificar_acceso([1, 2, 3]);

        if ($id == null || !ctype_digit((string)$id)) {
            $this->session->set_flashdata("error", "ID de jornada no válido");
            redirect("jornada/gestionar");
            return;
        }

        $data = [
            'fecha_cierre' => date('Y-m-d H:i:s'),
            'observaciones' => htmlspecialchars(trim($_POST['observaciones'] ?? '')),
            'id' => (int)$id
        ];

        if ($this->Jornada->cerrar_jornada($data)) {
            registrar_auditoria("cerrar", "jornada", (int)$id);
            $this->session->set_flashdata("success", "Jornada cerrada correctamente!");
        } else {
            $this->session->set_flashdata("error", "No se pudo cerrar la jornada");
        }

        redirect("jornada/gestionar");
    }

    function registrar() {
        $jornada = $this->Jornada->get_jornada_abierta();

        if (!$jornada) {
            $this->session->set_flashdata("error", "No hay una jornada abierta. Debe abrir una jornada primero.");
            redirect("jornada/gestionar");
            return;
        }

        $data["jornada"] = $jornada;
        $data["metodos_pago"] = $this->Configuracion->get_metodos_pago();
        $data["jefe_id"] = "";
        $data["cedula"] = "";
        $data["all_jornada"] = [];
        $data["bombona_data"] = [];

        if ($_SERVER['REQUEST_METHOD'] == "POST" && !empty($_POST["cedula"])) {
            $cedula_buscar = trim($_POST["cedula"]);
            $params["cedula"] = $cedula_buscar;
            $persona = $this->Jefe->get_persona_by_cedula($cedula_buscar);
            $data["all_jornada"] = $persona ? [$persona] : [];
            $data["bombona_data"] = $this->Cilindro->get_bombona_data_by_cedula($cedula_buscar);
            $data["cedula"] = $cedula_buscar;

            if ($persona) {
                $data["jefe_id"] = $persona->id;
            }
        }

        $this->load->view("jornada/registrar", $data);
    }

    function save_compra() {
        $jornada = $this->Jornada->get_jornada_abierta();

        if (!$jornada) {
            $this->session->set_flashdata("error", "No hay una jornada abierta");
            redirect("jornada/gestionar");
            return;
        }

        $errors = [];
        $jefe_id = $_POST['jefe_id'] ?? '';
        $bombonas = !empty($_POST['bombona_cantidad']) ? $_POST['bombona_cantidad'] : null;
        $costo_total = $_POST['costo_total'] ?? 0;
        $metodo_pago_id = $_POST['metodo_de_pago'] ?? '';
        $referencia = $_POST['referencia'] ?? "";

        if (empty($jefe_id)) {
            $errors[] = "Debe seleccionar un jefe de familia";
        } else {
            $existe = $this->Jornada->existe_grupo((int)$jefe_id, $jornada->id);
            if ($existe) {
                $errors[] = "Este jefe ya tiene una compra en la Jornada #$jornada->numero_jornada. Edítela desde Detalles.";
            }
        }

        $errors = array_merge($errors, $this->_validar_bombonas($bombonas, $jefe_id, $costo_total, $metodo_pago_id, $referencia));

        if (count($errors) > 0) {
            set_post_data($_POST);
            $this->session->set_flashdata("error", $errors);
            redirect("jornada/registrar");
            return;
        }

        $resultado = $this->_construir_detalle($bombonas, $jefe_id, $jornada->id, $metodo_pago_id, $referencia);

        if ($this->Jornada->save_compra_transaccion($resultado['detalle'], $jornada->id)) {
            registrar_auditoria("crear", "jornada_detalle", null, null, ["jornada" => $jornada->numero_jornada, "jefe_id" => (int)$jefe_id]);
            $this->session->set_flashdata("success", "Compra registrada exitosamente en Jornada #$jornada->numero_jornada!");
        } else {
            $this->session->set_flashdata("error", "No se pudo registrar la compra");
        }

        redirect("jornada/registrar");
    }

    function editar($id = null, $jefe_id = null) {
        if ($id == null || !ctype_digit((string)$id)) {
            redirect("jornada/gestionar");
            return;
        }

        $jornada = $this->Jornada->get_jornada_by_id((int)$id);
        if (!$jornada) {
            $this->session->set_flashdata("error", "Jornada no encontrada");
            redirect("jornada/gestionar");
            return;
        }

        $detalles = $this->Jornada->get_by_jornada((int)$id);

        $jefes_con_compras = [];
        foreach ($detalles as $d) {
            if (!isset($jefes_con_compras[$d->jefe_de_familia_id])) {
                $jefes_con_compras[$d->jefe_de_familia_id] = [
                    'nombre' => $d->nombre,
                    'apellido' => $d->apellido,
                    'cedula' => $d->cedula,
                    'total' => $d->precio,
                    'unidades' => $d->cantidad_compra,
                    'metodo_pago' => $d->metodo_pago ?? '-',
                    'referencia' => $d->referencia ?? '-',
                    'detalle' => json_decode($d->detalle_json, true)
                ];
            }
        }

        $data["jornada"] = $jornada;
        $data["detalles"] = $detalles;
        $data["metodos_pago"] = $this->Configuracion->get_metodos_pago();
        $data["jefes_con_compras"] = $jefes_con_compras;
        $data["jefe"] = null;
        $data["bombona_data"] = [];
        $data["jefe_seleccionado"] = null;
        $data["detalle_grupo"] = null;

        if ($jefe_id && ctype_digit((string)$jefe_id) && isset($jefes_con_compras[(int)$jefe_id])) {
            $data["jefe"] = $this->Jefe->get_info_by_id((int)$jefe_id);
            $data["bombona_data"] = $this->Cilindro->get_bombona_data_by_jefe((int)$jefe_id);
            $data["jefe_seleccionado"] = (int)$jefe_id;

            foreach ($detalles as $d) {
                if ($d->jefe_de_familia_id == $jefe_id) {
                    $data["detalle_grupo"] = $d;
                    break;
                }
            }
        }

        $this->load->view("jornada/editar", $data);
    }

    function save_edicion() {
        $jornada_id = (int)($_POST['jornada_id'] ?? 0);
        $jefe_id = (int)($_POST['jefe_id'] ?? 0);
        $bombonas = !empty($_POST['bombona_cantidad']) ? $_POST['bombona_cantidad'] : null;
        $metodo_pago_id = trim($_POST['metodo_de_pago'] ?? '');
        $referencia = trim($_POST['referencia'] ?? '');
        $costo_total = (float)($_POST['costo_total'] ?? 0);

        $jornada = $this->Jornada->get_jornada_by_id($jornada_id);
        if (!$jornada) {
            $this->session->set_flashdata("error", "Jornada no encontrada");
            redirect("jornada/gestionar");
            return;
        }

        if ($jornada->estado == 'cerrada') {
            $this->session->set_flashdata("error", "No se puede editar una jornada cerrada");
            redirect("jornada/gestionar");
            return;
        }

        $errors = $this->_validar_bombonas($bombonas, $jefe_id, $costo_total, $metodo_pago_id, $referencia);

        if (count($errors) > 0) {
            $this->session->set_flashdata("error", $errors);
            redirect("jornada/editar/" . $jornada_id . "/" . $jefe_id);
            return;
        }

        $resultado = $this->_construir_detalle($bombonas, $jefe_id, $jornada_id, $metodo_pago_id, $referencia);

        if ($this->Jornada->save_edicion_transaccion($jefe_id, $jornada_id, $resultado['detalle'], $metodo_pago_id, $referencia)) {
            registrar_auditoria("actualizar", "jornada_detalle", null, null, ["jornada_id" => $jornada_id, "jefe_id" => $jefe_id]);
            $this->session->set_flashdata("success", "Compra actualizada correctamente!");
        } else {
            $this->session->set_flashdata("error", "No se pudo actualizar la compra");
        }

        redirect("jornada/editar/" . $jornada_id);
    }

    function eliminar_detalle($id = null, $jornada_id = null) {
        if ($id == null || $jornada_id == null || !ctype_digit((string)$id) || !ctype_digit((string)$jornada_id)) {
            redirect("jornada/gestionar");
            return;
        }

        if ($this->Jornada->eliminar_detalle_transaccion((int)$id, (int)$jornada_id)) {
            registrar_auditoria("eliminar", "jornada_detalle", (int)$id, null, ["jornada_id" => (int)$jornada_id]);
            $this->session->set_flashdata("success", "Compra eliminada!");
        } else {
            $this->session->set_flashdata("error", "No se pudo eliminar la compra");
        }

        redirect("jornada/editar/" . $jornada_id);
    }

    function eliminar_compra($jornada_id = null, $jefe_id = null) {
        if ($jornada_id == null || $jefe_id == null || !ctype_digit((string)$jornada_id) || !ctype_digit((string)$jefe_id)) {
            redirect("jornada/gestionar");
            return;
        }

        $jornada = $this->Jornada->get_jornada_by_id((int)$jornada_id);
        if (!$jornada || $jornada->estado == 'cerrada') {
            $this->session->set_flashdata("error", "No se puede eliminar de una jornada cerrada");
            redirect("jornada/gestionar");
            return;
        }

        if ($this->Jornada->eliminar_grupo_transaccion((int)$jefe_id, (int)$jornada_id)) {
            registrar_auditoria("eliminar", "jornada_detalle", null, null, ["jornada_id" => (int)$jornada_id, "jefe_id" => (int)$jefe_id]);
            $this->session->set_flashdata("success", "Compra eliminada!");
        } else {
            $this->session->set_flashdata("error", "No se pudo eliminar la compra");
        }

        redirect("jornada/editar/" . $jornada_id);
    }

    function eliminar_jornada($id = null) {
        if ($id == null || !ctype_digit((string)$id)) {
            redirect("jornada/gestionar");
            return;
        }

        $this->verificar_acceso([1, 2, 3]);

        $jornada = $this->Jornada->get_jornada_by_id((int)$id);
        if (!$jornada) {
            $this->session->set_flashdata("error", "Jornada no encontrada");
            redirect("jornada/gestionar");
            return;
        }

        if ($this->Jornada->eliminar_jornada_transaccion((int)$id)) {
            registrar_auditoria("eliminar", "jornada", (int)$id);
            $this->session->set_flashdata("success", "Jornada #$jornada->numero_jornada eliminada!");
        } else {
            $this->session->set_flashdata("error", "No se pudo eliminar la jornada");
        }

        redirect("jornada/gestionar");
    }

    private function _validar_bombonas($bombonas, $jefe_id, $costo_total, $metodo_pago_id, $referencia) {
        $errors = [];

        if ($bombonas == null) {
            $errors[] = "No se seleccionó ninguna Bombona";
        } else {
            $tieneCantidad = false;
            foreach ($bombonas as $tamano_id => $cantidad) {
                if (!ctype_digit((string)$cantidad) && $cantidad !== '') {
                    $errors[] = "La cantidad del cilindro debe ser un número";
                }
                if (!empty($cantidad) && $cantidad > 0) {
                    $tieneCantidad = true;
                    $stock = $this->Cilindro->get_stock_tamano((int)$tamano_id, (int)$jefe_id);
                    if (!$stock) {
                        $errors[] = "No se encontró el cilindro seleccionado";
                    } elseif ((int)$cantidad > (int)$stock->cantidad) {
                        $errors[] = "No puede comprar más de " . (int)$stock->cantidad . " unidades del tamaño " . $stock->tamano;
                    }
                }
            }
            if (!$tieneCantidad && empty($errors)) {
                $errors[] = "Debe ingresar una cantidad mayor a 0 en al menos una Bombona";
            }
        }

        if (empty($costo_total) || $costo_total <= 0) {
            $errors[] = "El costo total no puede ser 0";
        }

        if (empty($metodo_pago_id)) {
            $errors[] = "Debe seleccionar un método de pago";
        }

        if (!in_array($metodo_pago_id, [1, 4, '1', '4']) && empty($referencia)) {
            $errors[] = "La referencia es obligatoria para este método de pago";
        }

        if (!empty($referencia) && !ctype_digit($referencia)) {
            $errors[] = "La referencia solo debe contener números";
        }

        return $errors;
    }

    private function _construir_detalle($bombonas, $jefe_id, $jornada_id, $metodo_pago_id, $referencia) {
        $items = [];
        $primero = null;
        $total_cantidad = 0;
        $total_precio = 0;

        foreach ($bombonas as $tamano_id => $value) {
            if (!empty($value) && $value > 0) {
                $stock = $this->Cilindro->get_stock_tamano((int)$tamano_id, (int)$jefe_id);
                $items[] = [
                    'tamano_id' => (int)$tamano_id,
                    'tamano' => $stock->tamano,
                    'cantidad' => (int)$value,
                    'precio_unitario' => (float)$stock->precio,
                    'subtotal' => (int)$value * (float)$stock->precio
                ];
                $total_cantidad += (int)$value;
                $total_precio += (int)$value * (float)$stock->precio;
                if ($primero === null) {
                    $primero = $items[count($items) - 1];
                }
            }
        }

        $detalle = [
            'tamano_id' => $primero['tamano_id'],
            'cantidad_compra' => $total_cantidad,
            'precio' => $total_precio,
            'jornada_id' => $jornada_id,
            'jefe_de_familia_id' => $jefe_id,
            'metodo_pago_id' => (int)$metodo_pago_id,
            'referencia' => !empty($referencia) ? $referencia : null,
            'detalle_json' => json_encode($items)
        ];

        return ['detalle' => $detalle, 'items' => $items];
    }
}
