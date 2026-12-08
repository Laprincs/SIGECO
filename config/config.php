<?php
if (file_exists(FCPATH . '.env')) {
    require_once FCPATH . 'application/helpers/auxiliar_helper.php';
    load_env();
}

$base_url = '';
// The regular expression is only a basic validation for a valid "Host" header.
// It's not exhaustive, only checks for valid characters.
if (isset($_SERVER['HTTP_HOST']) && preg_match('/^((\[[0-9a-f:]+\])|(\d{1,3}(\.\d{1,3}){3})|[a-z0-9\-\.]+)(:\d+)?$/i', $_SERVER['HTTP_HOST'])) {
	$base_url = (is_https() ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST']
		. substr($_SERVER['SCRIPT_NAME'], 0, strpos($_SERVER['SCRIPT_NAME'], basename($_SERVER['SCRIPT_FILENAME'])));
}

$config['base_url'] = $base_url;

$config['default_controller'] = "home";

$config['index_page'] = 'index.php';

$config['charset'] = 'UTF-8';

/**configuración de la base de datos */
$config['host'] = env('DB_HOST', 'localhost');

$config['database'] = env('DB_NAME', 'sigeco');

$config['user'] = env('DB_USER', 'root');

$config['password'] = env('DB_PASS', '');
