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
// 8. LÍNEAS DE INVESTIGACIÓN (NUEVO)
elseif ($ruta === '/lineas') {
    if (!isset($_SESSION['token'])) {
        header('Location: /login');
        exit;
    }
    require_once __DIR__ . '/vistas/lineas_lista.php';
} 
// 9. PÁGINA NO ENCONTRADA

 elseif ($ruta === '/areas') {
    if (!isset($_SESSION['token'])) { header('Location: /login'); exit; }
    require_once __DIR__ . '/vistas/areas_lista.php';
}

elseif ($ruta === '/ods') {
    if (!isset($_SESSION['token'])) { header('Location: /login'); exit; }
    require_once __DIR__ . '/vistas/ods_lista.php';
}
 elseif ($ruta === '/areas_aplicacion') {
    if (!isset($_SESSION['token'])) { header('Location: /login'); exit; }
    require_once __DIR__ . '/vistas/areas_aplicacion_lista.php';
}
elseif ($ruta === '/terminos') {
    if (!isset($_SESSION['token'])) { header('Location: /login'); exit; }
    require_once __DIR__ . '/vistas/terminos_lista.php';
}
elseif ($ruta === '/aliados') {
    if (!isset($_SESSION['token'])) { header('Location: /login'); exit; }
    require_once __DIR__ . '/vistas/aliados_lista.php';
}
elseif ($ruta === '/docentes') {
    if (!isset($_SESSION['token'])) { header('Location: /login'); exit; }
    require_once __DIR__ . '/vistas/docentes_lista.php';
}
elseif (preg_match('/^\/proyectos\/detalle\/(\d+)$/', $ruta, $matches)) {
    if (!isset($_SESSION['token'])) { header('Location: /login'); exit; }
    $_GET['id'] = (int)$matches[1];
    require_once __DIR__ . '/vistas/proyecto_detalle.php';
}
else {
    http_response_code(404);
    echo "Página no encontrada";
}