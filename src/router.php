<?php
// Les chemins relatifs (require, render) partent toujours de src/
chdir(__DIR__);

// Serveur intégré PHP : les fichiers existants (assets) sont servis tels quels
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (PHP_SAPI === 'cli-server' && $path !== '/' && is_file(__DIR__ . $path)) {
	return false;
}

require 'utils/utils.php';
require 'utils/splAutoload.php';


if ($path == '/') {
	require 'controllers/indexController.php';
} else {
	$path = explode('/', $path)[1];

	$controlleur = 'controllers/' . $path . 'Controller.php';

	if (file_exists($controlleur)) {
		require $controlleur;
	} else {
		require 'views/404.php';
	}
}
