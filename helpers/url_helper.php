<?php

if (!function_exists('site_url')) {

	function site_url($uri = '', $protocol = NULL) {
		return get_instance()->config->site_url($uri, $protocol);
	}
}


if (!function_exists('base_url')) {

	function base_url($uri = '', $protocol = NULL) {
		return get_instance()->config->base_url($uri, $protocol);
	}
}


if (!function_exists('current_url')) {

	function current_url() {
		$CI = &get_instance();
		return $CI->config->site_url($CI->uri->uri_string());
	}
}


if (!function_exists('uri_string')) {
	function uri_string() {
		return get_instance()->uri->uri_string();
	}
}

if (!function_exists('index_page')) {

	function index_page() {
		return get_instance()->config->item('index_page');
	}
}


if (!function_exists('prep_url')) {

	function prep_url($str = '') {
		if ($str === 'http://' or $str === '') {
			return '';
		}

		$url = parse_url($str);

		if (!$url or !isset($url['scheme'])) {
			return 'http://' . $str;
		}

		return $str;
	}
}

if (!function_exists('redirect')) {
	function redirect($uri = '', $method = 'auto', $code = NULL) {
		if (!preg_match('#^(\w+:)?//#i', $uri)) {
			$uri = site_url($uri);
		}

		// IIS environment likely? Use 'refresh' for better compatibility
		if ($method === 'auto' && isset($_SERVER['SERVER_SOFTWARE']) && strpos($_SERVER['SERVER_SOFTWARE'], 'Microsoft-IIS') !== FALSE) {
			$method = 'refresh';
		} elseif ($method !== 'refresh' && (empty($code) or !is_numeric($code))) {
			if (isset($_SERVER['SERVER_PROTOCOL'], $_SERVER['REQUEST_METHOD']) && $_SERVER['SERVER_PROTOCOL'] === 'HTTP/1.1') {
				$code = ($_SERVER['REQUEST_METHOD'] !== 'GET')
					? 303	// reference: http://en.wikipedia.org/wiki/Post/Redirect/Get
					: 307;
			} else {
				$code = 302;
			}
		}

		switch ($method) {
			case 'refresh':
				header('Refresh:0;url=' . $uri);
				break;
			default:
				header('Location: ' . $uri, TRUE, $code);
				break;
		}
		exit;
	}
}
