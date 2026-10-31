<?php
require_once __DIR__ . '/../cliente_api.php';

// 1. Verificamos si estamos editando (si viene un ID en la URL)
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$producto_actual = null;

if ($id) {
    // Buscamos los datos actuales del producto
    $res = obtenerProductoPorId($id);
    if ($res['ok']) {
        $producto_actual = $res['datos'];
    } else {
        header('Location: /productos');
        exit;
    }
}

// 2. Traemos las listas para los <select>
$proyectos = obtenerProyectos()['datos']['datos'] ?? [];
$tipos = obtenerTiposProducto()['datos']['datos'] ?? [];

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'titulo' => $_POST['titulo'],
        'proyecto_id' => (int)$_POST['proyecto_id'],
        'tipo_producto_id' => (int)$_POST['tipo_producto_id']
    ];

    // Si hay ID, actualizamos. Si no, creamos.
    if ($id) {
        $resultado = actualizarProducto($id, $datos);
        if ($resultado['codigo'] === 200) {
            $mensaje = '<div class="alert alert-success">¡Producto actualizado con éxito!</div>';
            $producto_actual = $datos; // Actualizamos los datos en pantalla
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
    <title><?= $id ? 'Editar' : 'Nuevo' ?> Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/publico/marca.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4">
        <div class="container d-flex justify-content-between">
            <a class="navbar-brand text-white" href="/">Mapa de Conocimiento</a>
            <div class="d-flex gap-2">
                <a href="/productos" class="btn btn-sm btn-outline-light">Volver a Productos</a>
            </div>
        </div>
    </nav>

    <div class="container" style="max-width: 600px;">
        <!-- El título cambia dinámicamente -->
        <h2><?= $id ? 'Editar Producto' : 'Registrar Nuevo Producto' ?></h2>
        <?= $mensaje ?>
        
        <form method="POST" class="card p-4 shadow-sm bg-white">
            <div class="mb-3">
                <label class="form-label">Título del Producto</label>
                <!-- Aquí mostramos el valor actual si estamos editando -->
                <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($producto_actual['titulo'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Proyecto Asociado</label>
                <select name="proyecto_id" class="form-select" required>
                    <option value="">Seleccione un proyecto...</option>
                    <?php foreach ($proyectos as $p): ?>
                        <!-- Marcamos la opción como 'selected' si coincide con el proyecto actual -->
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
                        <!-- Marcamos la opción como 'selected' si coincide con el tipo actual -->
                        <option value="<?= $t['id'] ?>" <?= (isset($producto_actual['tipo_producto_id']) && $producto_actual['tipo_producto_id'] == $t['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- El botón también cambia -->
            <button type="submit" class="btn btn-primary"><?= $id ? 'Actualizar Producto' : 'Guardar Producto' ?></button>
        </form>
    </div>
</body>
</html>