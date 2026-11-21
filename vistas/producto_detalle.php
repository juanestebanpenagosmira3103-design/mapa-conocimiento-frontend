<?php
require_once __DIR__ . '/../cliente_api.php';

$producto_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$res = obtenerProductoPorId($producto_id);
$producto = $res['datos'] ?? null;

if (!$producto) {
    header('Location: /productos');
    exit;
}

$docentes_asignados = obtenerDocentesDeProducto($producto_id);
$todos_docentes = obtenerDocentes()['datos']['datos'] ?? [];

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['docente_cedula'])) {
    if (agregarDocenteAProducto($producto_id, (int)$_POST['docente_cedula'])) {
        $mensaje = '<div class="alert alert-success">Docente agregado como autor.</div>';
        $docentes_asignados = obtenerDocentesDeProducto($producto_id);
    } else {
        $mensaje = '<div class="alert alert-warning">Ese docente ya es autor de este producto.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Producto - UMV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/publico/marca.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4" style="background-color: #1F5E4C;">
        <div class="container-fluid d-flex justify-content-between">
            <a class="navbar-brand text-white fw-bold" href="/">Mapa de Conocimiento</a>
            <a href="/productos" class="btn btn-sm btn-light">Volver a Productos</a>
        </div>
    </nav>

    <div class="container">
        <h2 class="mb-2"><?= htmlspecialchars($producto['titulo'] ?? '') ?></h2>
        <p class="text-muted mb-4">Proyecto: <?= htmlspecialchars($producto['proyecto_titulo'] ?? '') ?> | Tipo: <?= htmlspecialchars($producto['tipo_nombre'] ?? '') ?></p>
        
        <?= $mensaje ?>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">Autores del Producto (Docentes)</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr><th>Cédula</th><th>Nombre Completo</th><th>Estado</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($docentes_asignados)): ?>
                            <tr><td colspan="3" class="text-center">No hay autores asignados a este producto.</td></tr>
                        <?php else: ?>
                            <?php foreach ($docentes_asignados as $d): ?>
                                <tr>
                                    <td><?= $d['cedula'] ?></td>
                                    <td><?= htmlspecialchars($d['nombres'] . ' ' . $d['apellidos']) ?></td>
                                    <td><span class="badge bg-success">Asignado</span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <hr>
                <h5>Agregar Autor (Docente)</h5>
                <form method="POST" class="d-flex gap-2">
                    <select name="docente_cedula" class="form-select" required>
                        <option value="">Seleccione un docente...</option>
                        <?php foreach ($todos_docentes as $d): ?>
                            <option value="<?= $d['cedula'] ?>"><?= htmlspecialchars($d['nombres'] . ' ' . $d['apellidos']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary">Agregar Autor</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>