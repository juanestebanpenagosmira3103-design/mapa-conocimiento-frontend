<?php
require_once __DIR__ . '/../cliente_api.php';
$buscar = $_GET['buscar'] ?? '';
$resultado = obtenerProductos($buscar);
$productos = $resultado['datos']['datos'] ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - UMV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/publico/marca.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4" style="background-color: #1F5E4C;">
        <div class="container-fluid d-flex justify-content-between flex-wrap gap-2">
            <a class="navbar-brand text-white fw-bold" href="/">Mapa de Conocimiento</a>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="/" class="btn btn-sm btn-light"><i class="bi bi-house"></i> Proyectos</a>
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
        <!-- Encabezado -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1" style="color: #1F5E4C;">Gestión de Productos</h2>
                <p class="text-muted">Administra los productos generados por los proyectos de investigación.</p>
            </div>
            <a href="/productos/crear" class="btn btn-success shadow-sm"><i class="bi bi-plus-circle"></i> Nuevo Producto</a>
        </div>

        <!-- Tabla en Tarjeta -->
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold" style="color: #1F5E4C;">Listado de Productos</h5>
                <form method="GET" action="/productos" class="d-flex" style="max-width: 350px;">
                    <div class="input-group">
                        <input type="text" name="buscar" class="form-control" placeholder="Buscar ID o título..." value="<?= htmlspecialchars($buscar) ?>">
                        <button type="submit" class="btn btn-outline-success"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>
            <div class="card-body p-0">
                <?php if (!$resultado['ok']): ?>
                    <div class="alert alert-danger m-3">Error al cargar productos.</div>
                <?php else: ?>
                    <?php if (empty($productos)): ?>
                        <div class="alert alert-info m-3">No se encontraron productos.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead style="background-color: #f2f1ee;">
                                    <tr>
                                        <th class="ps-4">ID</th>
                                        <th>Título</th>
                                        <th>Proyecto</th>
                                        <th>Tipo</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($productos as $p): ?>
                                        <tr>
                                            <td class="ps-4 align-middle"><strong>#<?= $p['id'] ?></strong></td>
                                            <td class="align-middle"><?= htmlspecialchars($p['titulo']) ?></td>
                                            <td class="align-middle"><?= htmlspecialchars($p['proyecto_titulo']) ?></td>
                                            <td class="align-middle"><span class="badge bg-secondary"><?= htmlspecialchars($p['tipo_nombre']) ?></span></td>
                                            <td class="text-center align-middle">
                                                <a href="/productos/detalle/<?= $p['id'] ?>" class="btn btn-sm btn-info text-white" title="Ver Detalle"><i class="bi bi-eye"></i></a>
                                                <a href="/productos/editar/<?= $p['id'] ?>" class="btn btn-sm btn-warning text-white" title="Editar"><i class="bi bi-pencil-square"></i></a>
                                                <form method="POST" action="/productos/eliminar" class="d-inline" onsubmit="return confirm('¿Seguro que quieres eliminar este producto?');">
                                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>