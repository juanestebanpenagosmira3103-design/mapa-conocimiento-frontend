<?php
require_once __DIR__ . '/../cliente_api.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$producto_actual = null;

if ($id) {
    $res = obtenerProductoPorId($id);
    if ($res['ok']) {
        $producto_actual = $res['datos'];
    } else {
        header('Location: /productos');
        exit;
    }
}

$proyectos = obtenerProyectos()['datos']['datos'] ?? [];
$tipos = obtenerTiposProducto()['datos']['datos'] ?? [];

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'titulo' => $_POST['titulo'],
        'proyecto_id' => (int)$_POST['proyecto_id'],
        'tipo_producto_id' => (int)$_POST['tipo_producto_id']
    ];

    if ($id) {
        $resultado = actualizarProducto($id, $datos);
        if ($resultado['codigo'] === 200) {
            $mensaje = '<div class="alert alert-success">¡Producto actualizado con éxito!</div>';
            $producto_actual = $datos; 
        } else {
            $mensaje = '<div class="alert alert-danger">Error al actualizar.</div>';
        }
    } else {
        $resultado = crearProducto($datos);
        if ($resultado['codigo'] === 201) {
            $mensaje = '<div class="alert alert-success">¡Producto creado con éxito!</div>';
        } elseif ($resultado['codigo'] === 409) {
            $mensaje = '<div class="alert alert-danger">Error 409: Conflicto.</div>';
        } else {
            $mensaje = '<div class="alert alert-warning">Error inesperado.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $id ? 'Editar' : 'Nuevo' ?> Producto - UMV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/publico/marca.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4" style="background-color: #1F5E4C;">
        <div class="container-fluid d-flex justify-content-between flex-wrap gap-2">
            <a class="navbar-brand text-white fw-bold" href="/">Mapa de Conocimiento</a>
            
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="/" class="btn btn-sm btn-light">Proyectos</a>
                <a href="/productos" class="btn btn-sm btn-light">Productos</a>
                <a href="/lineas" class="btn btn-sm btn-light">Líneas</a>
                <a href="/areas" class="btn btn-sm btn-light">Áreas Conoc.</a>
                <a href="/areas_aplicacion" class="btn btn-sm btn-light">Áreas Aplic.</a>
                <a href="/terminos" class="btn btn-sm btn-light">Términos</a>
                <a href="/aliados" class="btn btn-sm btn-light">Aliados</a>
                <a href="/ods" class="btn btn-sm btn-light">ODS</a>
                <a href="/docentes" class="btn btn-sm btn-light">Docentes</a>
                <a href="/roles" class="btn btn-sm btn-light">Roles</a>
                <a href="/usuarios" class="btn btn-sm btn-light">Usuarios</a>

                <?php if (isset($_SESSION['usuario'])): ?>
                    <span class="text-white ms-2 me-2 d-none d-md-inline">
                        <strong><?= htmlspecialchars($_SESSION['usuario']) ?></strong> 
                    </span>
                    <a href="/logout" class="btn btn-sm btn-danger">Salir</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container" style="max-width: 600px;">
        <h2><?= $id ? 'Editar Producto' : 'Registrar Nuevo Producto' ?></h2>
        <?= $mensaje ?>
        
        <form method="POST" class="card p-4 shadow-sm bg-white">
            <div class="mb-3">
                <label class="form-label">Título del Producto</label>
                <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($producto_actual['titulo'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Proyecto Asociado</label>
                <select name="proyecto_id" class="form-select" required>
                    <option value="">Seleccione un proyecto...</option>
                    <?php foreach ($proyectos as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= (isset($producto_actual['proyecto_id']) && $producto_actual['proyecto_id'] == $p['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['titulo']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo de Producto</label>
                <select name="tipo_producto_id" class="form-select" required>
                    <option value="">Seleccione un tipo...</option>
                    <?php foreach ($tipos as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= (isset($producto_actual['tipo_producto_id']) && $producto_actual['tipo_producto_id'] == $t['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary"><?= $id ? 'Actualizar Producto' : 'Guardar Producto' ?></button>
        </form>
    </div>
</body>
</html>