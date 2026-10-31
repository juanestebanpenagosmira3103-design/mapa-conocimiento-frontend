<?php
declare(strict_types=1);

session_start(); // <--- AGREGA ESTA LÍNEA
ini_set('display_errors', 1);

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/cliente_api.php'; 

$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($ruta === '/' || $ruta === '/proyectos') {
    require_once __DIR__ . '/vistas/lista.php';
} elseif ($ruta === '/login') { // <--- NUEVA RUTA
    require_once __DIR__ . '/vistas/login.php';
} elseif ($ruta === '/productos/crear') {
    require_once __DIR__ . '/vistas/producto_form.php';
} else {
    http_response_code(404);
    echo "Página no encontrada";
}