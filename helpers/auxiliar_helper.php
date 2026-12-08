<?php
function debug($variable) {
    echo "<pre class ='debug_pre'>";
    if (is_array($variable) || is_object($variable)) {
        echo is_array($variable) ? " Array" : " Object";
        echo "<pre class ='inner_pre'>";
        echo "(";
        ciclo($variable);
        echo ")";
        echo "</pre>";
    } else {
        print_r($variable);
    }
    echo "</pre>";
}

function ciclo($iterar) {
    echo "<pre class ='inner_pre'>";
    foreach ($iterar as $clave => $valor) {
        if (is_array($valor) || is_object($valor)) {
            echo "<span class='debug_pre_brace'>[</span><span class='debug_pre_key'>$clave</span><span class='debug_pre_brace'>]</span> =>";
            echo is_array($valor) ? " Array" : " Object";
            echo "<pre class ='inner_pre'>";
            echo "(";
            ciclo($valor);
            echo ")";
            echo "</pre>";
        } else {
            echo "<span class='debug_pre_brace'>[</span><span class='debug_pre_key'>$clave</span><span class='debug_pre_brace'>]</span> => $valor <br>";
        }
    }
    echo "</pre>";
}

function forceDebug($variable) {
    echo "<pre class ='debug_pre'>";
    print_r($variable);
    echo "</pre>";
}

function d($var) {
    echo '  <link href="' . base_url("assets/css/personalizado.css?v=" . APPLICATION_VERSION) . '" rel="stylesheet">';
    debug($var);
}

function dd($var) {
    echo '  <link href="' . base_url("assets/css/personalizado.css?v=" . APPLICATION_VERSION) . '" rel="stylesheet">';
    debug($var);
    exit();
}

function set_post_data($data) {
    get_instance()->session->set_userdata("POST_DATA", $data);
}

function formatDateDiff($start, $end = null) {
    if (!($start instanceof DateTime)) {
        $start = new DateTime($start);
    }

    if ($end === null) {
        $end = new DateTime();
    }

    if (!($end instanceof DateTime)) {
        $end = new DateTime($end);
    }

    $interval = $end->diff($start);
    $doPlural = function ($nb, $str) {
        return $nb > 1 ? $str . 's' : $str;
    }; // adds plurals
    $doPluralMes = function ($nb, $str) {
        return $nb > 1 ? $str . 'es' : $str;
    }; // adds plurals

    $format = array();
    if ($interval->y !== 0) {
        $format[] = "%y " . $doPlural($interval->y, "año");
    }
    if ($interval->m !== 0) {
        $format[] = "%m " . $doPluralMes($interval->m, "mes");
    }
    if ($interval->d !== 0) {
        $format[] = "%d " . $doPlural($interval->d, "dia");
    }
    if ($interval->h !== 0) {
        $format[] = "%h " . $doPlural($interval->h, "hora");
    }
    if ($interval->i !== 0) {
        $format[] = "%i " . $doPlural($interval->i, "minuto");
    }
    if ($interval->s !== 0) {
        if (!count($format)) {
            return "menos de un minuto";
        } else {
            $format[] = "%s " . $doPlural($interval->s, "segundo");
        }
    }
    if ($interval->s === 0) {
        return "justo en este momento";
    }

    // We use the two biggest parts
    if (count($format) > 1) {
        $format = array_shift($format) . " y " . array_shift($format);
    } else {
        $format = array_pop($format);
    }

    // Prepend 'since ' or whatever you like
    return $interval->format($format);
}

function csrf_token() {
    $ci = get_instance();
    if (!$ci->session->userdata('csrf_token')) {
        $ci->session->set_userdata('csrf_token', bin2hex(random_bytes(32)));
    }
    return $ci->session->userdata('csrf_token');
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_verify() {
    $ci = get_instance();
    $token = $_POST['csrf_token'] ?? null;
    $session_token = $ci->session->userdata('csrf_token');

    if (empty($token) || $token !== $session_token) {
        http_response_code(403);
        echo 'Token de seguridad inválido. Por favor, intente nuevamente.';
        exit;
    }
}

function load_env($path = null) {
    if ($path === null) {
        $path = FCPATH . '.env';
    }

    if (!file_exists($path)) {
        return false;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        if (strpos($line, '=') === false) {
            continue;
        }

        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);

        if (!array_key_exists($name, $_ENV)) {
            putenv("$name=$value");
            $_ENV[$name] = $value;
        }
    }
    return true;
}

function env($key, $default = null) {
    $value = getenv($key);
    if ($value === false) {
        return $default;
    }
    return $value;
}

function registrar_auditoria($accion, $tabla, $registro_id = null, $datos_antiguos = null, $datos_nuevos = null, $usuario_id = null) {
    $ci = get_instance();
    $ci->load->model("Auditoria");

    if ($usuario_id === null) {
        $usuario_id = $ci->session->userdata("user_id");
    }
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

    $data = array(
        "usuario_id" => $usuario_id,
        "accion" => $accion,
        "tabla" => $tabla,
        "registro_id" => $registro_id,
        "datos_antiguos" => is_array($datos_antiguos) ? json_encode($datos_antiguos) : $datos_antiguos,
        "datos_nuevos" => is_array($datos_nuevos) ? json_encode($datos_nuevos) : $datos_nuevos,
        "ip" => $ip
    );

    return $ci->Auditoria->registrar($data);
}

function e($text) {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function nombre_rol($rol) {
    $roles = [1 => 'Administrador', 2 => 'Usuario', 3 => 'Desarrollador'];
    return $roles[(int)$rol] ?? 'Desconocido';
}
