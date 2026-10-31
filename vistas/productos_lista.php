<?php
require_once __DIR__ . '/../cliente_api.php';
$resultado = obtenerProductos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - UMV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/publico/marca.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4">
        <div class="container d-flex justify-content-between">
            <a class="navbar-brand text-white" href="/">Mapa de Conocimiento</a>
            <div class="d-flex align-items-center gap-3">
                <a href="/" class="btn btn-sm btn-outline-light">Ver Proyectos</a>
                <a href="/productos/crear" class="btn btn-sm btn-outline-light">+ Nuevo Producto</a>
                <a href="/logout" class="btn btn-sm btn-danger">Salir</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2 class="mb-4">Listado de Productos</h2>
        <?php if (!$resultado['ok']): ?>
            <div class="alert alert-danger">Error al cargar productos.</div>
        <?php else: ?>
            <?php $productos = $resultado['datos']['datos'] ?? []; ?>
            <?php if (empty($productos)): ?>
                <div class="alert alert-info">Todavía no hay productos registrados.</div>
            <?php else: ?>
                <table class="table table-bordered table-striped shadow-sm bg-white">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Proyecto</th>
                            <th>Tipo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $p): ?>
                            <tr>
                                <!-- AQUÍ ESTABAN FALTANDO LOS DATOS -->
                                <td><?= $p['id'] ?></td>
                                <td><?= htmlspecialchars($p['titulo']) ?></td>
                                <td><?= htmlspecialchars($p['proyecto_titulo']) ?></td>
                                <td><?= htmlspecialchars($p['tipo_nombre']) ?></td>
                                <td>
                                    <!-- Botón Editar -->
                                    <a href="/productos/editar/<?= $p['id'] ?>" class="btn btn-sm btn-warning text-white">Editar</a>
                                    
                                    <!-- Botón Eliminar -->
                                    <form method="POST" action="/productos/eliminar" class="d-inline" onsubmit="return confirm('¿Seguro que quieres eliminar este producto?');">
                                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>