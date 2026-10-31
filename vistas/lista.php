<?php
// Le decimos a lista.php dónde está el cliente_api.php (subiendo un nivel con ../)
$resultado = obtenerProyectos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyectos - UMV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/publico/marca.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4">
        <div class="container d-flex justify-content-between">
            <a class="navbar-brand text-white" href="/">Mapa de Conocimiento</a>
            
            <!-- INDICADOR DE SESIÓN -->
            <?php if (isset($_SESSION['usuario'])): ?>
                <span class="text-white">
                    Bienvenido, <strong><?= htmlspecialchars($_SESSION['usuario']) ?></strong> 
                    (<?= htmlspecialchars($_SESSION['rol']) ?>)
                </span>
            <?php else: ?>
                <a href="/login" class="btn btn-sm btn-light">Iniciar Sesión</a>
            <?php endif; ?>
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