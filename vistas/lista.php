<?php
require_once __DIR__ . '/../cliente_api.php';
$resultado = obtenerProyectos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyectos - UMV</title>
    <!-- ESTAS DOS LÍNEAS SON LAS QUE LE DAN EL DISEÑO -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/publico/marca.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4">
        <div class="container d-flex justify-content-between">
            <a class="navbar-brand text-white" href="/">Mapa de Conocimiento</a>
            
            <div class="d-flex align-items-center gap-3">
                <?php if (isset($_SESSION['usuario'])): ?>
                    
                    <?php if ($_SESSION['rol'] === 'admin'): ?>
                        <a href="/productos" class="btn btn-sm btn-outline-light">Ver Productos</a>
                        <a href="/productos/crear" class="btn btn-sm btn-outline-light">+ Nuevo Producto</a>
                    <?php endif; ?>

                    <span class="text-white">
                        Bienvenido, <strong><?= htmlspecialchars($_SESSION['usuario']) ?></strong> 
                        (<?= htmlspecialchars($_SESSION['rol']) ?>)
                    </span>
                    <a href="/logout" class="btn btn-sm btn-danger">Salir</a>
                <?php else: ?>
                    <a href="/login" class="btn btn-sm btn-light">Iniciar Sesión</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2 class="mb-4">Listado de Proyectos</h2>

        <?php if (!$resultado['ok']): ?>
            <div class="alert alert-danger">
                <strong>Error:</strong> <?= htmlspecialchars($resultado['error'] ?? 'No se pudo conectar con el servicio.') ?>
            </div>
        <?php else: ?>
            <?php $proyectos = $resultado['datos']['datos'] ?? []; ?>

            <?php if (empty($proyectos)): ?>
                <div class="alert alert-info">Todavía no hay proyectos registrados.</div>
            <?php else: ?>
                <table class="table table-bordered table-striped shadow-sm bg-white">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Presupuesto</th>
                            <th>Financiación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($proyectos as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td><?= htmlspecialchars($p['titulo']) ?></td>
                                <td>$<?= number_format((float)$p['presupuesto'], 2) ?></td>
                                <td><?= htmlspecialchars($p['tipo_financiacion']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>