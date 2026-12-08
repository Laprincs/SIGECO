<?php
if (!function_exists('cargar_config_firmas')) {
    function cargar_config_firmas() {
        $defaults = [
            'firma1' => 'assets/img/firma1.jpg',
            'firma2' => 'assets/img/firma2.jpg',
            'sello'  => 'assets/img/sello.jpg',
            'cargo1' => 'Vocera Educación y Formación',
            'cargo2' => 'Vocero Administración Financiera',
        ];
        $archivo = APPPATH . 'config/firmas.php';
        if (file_exists($archivo)) {
            $content = file_get_contents($archivo);
            if (preg_match("/'firma1'\s*=>\s*'([^']+)'/", $content, $m)) $defaults['firma1'] = $m[1];
            if (preg_match("/'firma2'\s*=>\s*'([^']+)'/", $content, $m)) $defaults['firma2'] = $m[1];
            if (preg_match("/'sello'\s*=>\s*'([^']+)'/", $content, $m)) $defaults['sello'] = $m[1];
            if (preg_match("/'cargo1'\s*=>\s*'((?:[^'\\\\]|\\\\.)*)'/", $content, $m)) $defaults['cargo1'] = stripcslashes($m[1]);
            if (preg_match("/'cargo2'\s*=>\s*'((?:[^'\\\\]|\\\\.)*)'/", $content, $m)) $defaults['cargo2'] = stripcslashes($m[1]);
        }
        return $defaults;
    }
}

if (!function_exists('cargar_config_consejo')) {
    function cargar_config_consejo() {
        $defaults = [
            'nombre' => 'Consejo Comunal Guaiqueries II',
            'rif' => 'C-29930301-1',
            'parroquia' => 'Altagracia de Orituco',
            'municipio' => 'José Tadeo Monagas',
            'estado' => 'Guárico',
            'logo' => 'assets/img/logo.png',
        ];
        $archivo = APPPATH . 'config/consejo.php';
        if (file_exists($archivo)) {
            include $archivo;
            if (isset($consejo_config)) $defaults = array_merge($defaults, $consejo_config);
        }
        return $defaults;
    }
}
