<?php

require_once __DIR__ . '/../cliente_api.php';
$proyectos_res = obtenerProyectos();
$tipos_res = obtenerTiposProducto();

$proyectos = $proyectos_res['datos']['datos'] ?? [];
$tipos = $tipos_res['datos']['datos'] ?? []; 


$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = crearProducto([
        'titulo' => $_POST['titulo'],
        'proyecto_id' => (int)$_POST['proyecto_id'],
        'tipo_producto_id' => (int)$_POST['tipo_producto_id']
    ]);

    
    if ($resultado['codigo'] === 201) {
        $mensaje = '<div class="alert alert-success">¡Producto creado con éxito!</div>';
    } elseif ($resultado['codigo'] === 409) {
        $mensaje = '<div class="alert alert-danger"><strong>Error 409:</strong> ' . htmlspecialchars($resultado['datos']['detalle']) . '</div>';
    } else {
        $mensaje = '<div class="alert alert-warning">Error inesperado al crear.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/publico/marca.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">Mapa de Conocimiento</a>
        </div>
    </nav>

    <div class="container" style="max-width: 600px;">
        <h2>Registrar Nuevo Producto</h2>
        <?= $mensaje ?>
        
        <form method="POST" class="card p-4 shadow-sm bg-white">
            <div class="mb-3">
                <label class="form-label">Título del Producto</label>
                <input type="text" name="titulo" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Proyecto Asociado</label>
                <select name="proyecto_id" class="form-select" required>
                    <option value="">Seleccione un proyecto...</option>
                    <?php foreach ($proyectos as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['titulo']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo de Producto</label>
                <select name="tipo_producto_id" class="form-select" required>
                    <option value="">Seleccione un tipo...</option>
                    <?php foreach ($tipos as $t): ?>
                        <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Guardar Producto</button>
            <a href="/" class="btn btn-secondary mt-2">Volver al inicio</a>
        </form>
    </div>
</body>
</html>