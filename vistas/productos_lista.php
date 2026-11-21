<?php
require_once __DIR__ . '/../cliente_api.php';
$buscar = $_GET['buscar'] ?? '';
$resultado = obtenerProductos($buscar);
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
                <a href="/docentes" class="btn btn-sm btn-light">Docentes</a>
                <a href="/ods" class="btn btn-sm btn-light">ODS</a>
                <a href="/roles" class="btn btn-sm btn-light">Roles</a>
                <a href="/usuarios" class="btn btn-sm btn-light">Usuarios</a>

                <?php if (isset($_SESSION['usuario'])): ?>
                    <span class="text-white ms-2 me-2 d-none d-md-inline"><strong><?= htmlspecialchars($_SESSION['usuario']) ?></strong></span>
                    <a href="/logout" class="btn btn-sm btn-danger">Salir</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row mb-4 align-items-center">
            <div class="col-md-6">
                <h2 class="mb-0">Listado de Productos</h2>
            </div>
            <div class="col-md-6">
                <form method="GET" action="/productos" class="d-flex justify-content-end">
                    <input type="text" name="buscar" class="form-control me-2" placeholder="Buscar ID o título..." value="<?= htmlspecialchars($buscar) ?>" style="max-width: 250px;">
                    <button type="submit" class="btn btn-primary">Buscar</button>
                </form>
            </div>
        </div>

        <?php if (!$resultado['ok']): ?>
            <div class="alert alert-danger">Error al cargar productos.</div>
        <?php else: ?>
            <?php $productos = $resultado['datos']['datos'] ?? []; ?>
            <?php if (empty($productos)): ?>
                <div class="alert alert-info">No se encontraron productos.</div>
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
                                <td><?= $p['id'] ?></td>
                                <td><?= htmlspecialchars($p['titulo']) ?></td>
                                <td><?= htmlspecialchars($p['proyecto_titulo']) ?></td>
                                <td><?= htmlspecialchars($p['tipo_nombre']) ?></td>
                                <td>
                                    <!-- BOTONES DENTRO DEL BUCLE -->
                                    <a href="/productos/detalle/<?= $p['id'] ?>" class="btn btn-sm btn-info text-white">Ver Detalle</a>
                                    <a href="/productos/editar/<?= $p['id'] ?>" class="btn btn-sm btn-warning text-white">Editar</a>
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