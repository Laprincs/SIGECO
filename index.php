<?php
//define('ENVIRONMENT', 'production');
define('ENVIRONMENT', 'development');

/*
 * REPORTE DE ERRORES
 */
switch (ENVIRONMENT) {
	case 'development':
		error_reporting(-1);
		ini_set('display_errors', 1);
		break;

	case 'production':
		ini_set('display_errors', 0);
		break;

	default:
		echo 'El entorno de desarrollo no esta configurado correctamente.';
		exit(1);
}





/*
 * Nombre de la carpeta del sistema
 */
$system_path = 'system';

/*
 * Nombre de la carpeta de la aplicación
 */

$application_folder = 'application';






if (($_temp = realpath($system_path)) !== FALSE) {
	$system_path = $_temp . '/';
}

// Is the system path correct?
if (!is_dir($system_path)) {
	echo 'La ruta de la carpeta de su sistema no parece estar configurada correctamente.';
	exit;
}

if (($_temp = realpath($application_folder)) !== FALSE) {
	$application_folder = $_temp . '/';
}

// Is the system path correct?
if (!is_dir($application_folder)) {
	echo 'La ruta de la carpeta de su aplicación no parece estar configurada correctamente.';
	exit;
}






/******DEFINICION DE CONSTANTES DEL SISTEMA NUCLEO********/
// Ruta al controlador frontal (este archivo)
define('FCPATH', dirname(__FILE__) . '/');
// Ruta a la carpeta del sistema
define('BASEPATH', str_replace('\\', '/', $system_path));
define('APPPATH', str_replace('\\', '/', $application_folder));

$view_folder = APPPATH . 'views';

if (($_temp = realpath($view_folder)) !== FALSE) {
	$view_folder = $_temp . '/';
}

if (!is_dir($view_folder)) {
	echo 'La ruta de su carpeta de vistas no parece estar configurada correctamente.';
	exit;
}

define('VIEWPATH', $view_folder);

/*
 * --------------------------------------------------------------------
 * LOAD THE BOOTSTRAP FILE
 * --------------------------------------------------------------------
 *
 * And away we go...
 */
require_once BASEPATH . 'core/Kernel.php';
