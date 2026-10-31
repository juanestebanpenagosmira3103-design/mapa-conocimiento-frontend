<?php
declare(strict_types=1);

session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/cliente_api.php';

$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 1. RUTA PRINCIPAL (Protegida)
if ($ruta === '/' || $ruta === '/proyectos') {
    if (!isset($_SESSION['token'])) {
        header('Location: /login');
        exit;
    }
    require_once __DIR__ . '/vistas/lista.php';
} 
// 2. LOGIN
elseif ($ruta === '/login') {
    if (isset($_SESSION['token'])) {
        header('Location: /');
        exit;
    }
    require_once __DIR__ . '/vistas/login.php';
} 
// 3. LOGOUT
elseif ($ruta === '/logout') {
    session_destroy();
    header('Location: /login');
    exit;
} 
// 4. LISTA DE PRODUCTOS
elseif ($ruta === '/productos') {
    if (!isset($_SESSION['token'])) {
        header('Location: /login');
        exit;
    }
    require_once __DIR__ . '/vistas/productos_lista.php';
} 
// 5. CREAR PRODUCTO
elseif ($ruta === '/productos/crear') {
    if (!isset($_SESSION['token'])) {
        header('Location: /login');
        exit;
    }
    require_once __DIR__ . '/vistas/producto_form.php';
} 

// 6. EDITAR PRODUCTO
elseif (preg_match('/^\/productos\/editar\/(\d+)$/', $ruta, $matches)) {
    if (!isset($_SESSION['token'])) {
        header('Location: /login');
        exit;
    }
    // Le pasamos el ID a la vista
    $_GET['id'] = (int)$matches[1];
    require_once __DIR__ . '/vistas/producto_form.php';
}


// 7. ELIMINAR PRODUCTO
elseif ($ruta === '/productos/eliminar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_SESSION['token'])) {
        eliminarProducto((int)$_POST['id']);
    }
    header('Location: /productos');
    exit;
} 
// 8. 404
else {
    http_response_code(404);
    echo "Página no encontrada";
}