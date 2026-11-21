<?php
require_once __DIR__ . '/../cliente_api.php';
$buscar = $_GET['buscar'] ?? '';
$resultado = obtenerProyectos($buscar);
$proyectos = $resultado['datos']['datos'] ?? [];

// Obtenemos los totales para las tarjetas de resumen
$total_proyectos = count($proyectos);
$total_productos = count(obtenerProductos()['datos']['datos'] ?? []);
$total_docentes = count(obtenerDocentes()['datos']['datos'] ?? []);
$total_aliados = count(obtenerAliados()['datos']['datos'] ?? []);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - UMV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos de Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
                    <span class="text-white ms-2 me-2 d-none d-md-inline">
                        <strong><?= htmlspecialchars($_SESSION['usuario']) ?></strong> 
                    </span>
                    <a href="/logout" class="btn btn-sm btn-danger">Salir</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Encabezado de Bienvenida -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1" style="color: #1F5E4C;">
                    ¡Hola, <?= htmlspecialchars($_SESSION['usuario'] ?? 'Usuario') ?>! 👋
                </h2>
                <p class="text-muted">Este es el resumen general de la Universidad Monte Verde.</p>
            </div>
            <a href="/productos/crear" class="btn btn-success btn-lg shadow-sm">
                <i class="bi bi-plus-circle"></i> Nuevo Producto
            </a>
        </div>

        <!-- Tarjetas de Resumen (Dashboard) -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card text-white h-100" style="background-color: #1F5E4C; border: none;">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1" style="font-size: 0.8rem;">Proyectos</h6>
                            <h2 class="mb-0 fw-bold"><?= $total_proyectos ?></h2>
                        </div>
                        <i class="bi bi-folder2-open" style="font-size: 2.5rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-white h-100" style="background-color: #0d6efd; border: none;">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1" style="font-size: 0.8rem;">Productos</h6>
                            <h2 class="mb-0 fw-bold"><?= $total_productos ?></h2>
                        </div>
                        <i class="bi bi-book" style="font-size: 2.5rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-white h-100" style="background-color: #fd7e14; border: none;">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1" style="font-size: 0.8rem;">Docentes</h6>
                            <h2 class="mb-0 fw-bold"><?= $total_docentes ?></h2>
                        </div>
                        <i class="bi bi-people" style="font-size: 2.5rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-white h-100" style="background-color: #6c757d; border: none;">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1" style="font-size: 0.8rem;">Aliados</h6>
                            <h2 class="mb-0 fw-bold"><?= $total_aliados ?></h2>
                        </div>
                        <i class="bi bi-building" style="font-size: 2.5rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contenedor de la Tabla de Proyectos -->
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold" style="color: #1F5E4C;">Listado de Proyectos</h5>
                <form method="GET" action="/" class="d-flex" style="max-width: 350px;">
                    <div class="input-group">
                        <input type="text" name="buscar" class="form-control" placeholder="Buscar por ID o título..." value="<?= htmlspecialchars($buscar) ?>">
                        <button type="submit" class="btn btn-outline-success"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>
            <div class="card-body p-0">
                <?php if (!$resultado['ok']): ?>
                    <div class="alert alert-danger m-3">
                        <strong>Error:</strong> <?= htmlspecialchars($resultado['error'] ?? 'No se pudo conectar con el servicio.') ?>
                    </div>
                <?php else: ?>
                    <?php if (empty($proyectos)): ?>
                        <div class="alert alert-info m-3">No se encontraron proyectos.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead style="background-color: #f2f1ee;">
                                    <tr>
                                        <th class="ps-4">ID</th>
                                        <th>Título</th>
                                        <th>Presupuesto</th>
                                        <th>Financiación</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($proyectos as $p): ?>
                                        <tr>
                                            <td class="ps-4 align-middle"><strong>#<?= $p['id'] ?></strong></td>
                                            <td class="align-middle"><?= htmlspecialchars($p['titulo']) ?></td>
                                            <td class="align-middle">$<?= number_format((float)$p['presupuesto'], 2) ?></td>
                                            <td class="align-middle"><span class="badge bg-secondary"><?= htmlspecialchars($p['tipo_financiacion']) ?></span></td>
                                            <td class="text-center align-middle">
                                                <a href="/proyectos/detalle/<?= $p['id'] ?>" class="btn btn-sm btn-info text-white">
                                                    <i class="bi bi-eye"></i> Ver Detalle
                                                </a>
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