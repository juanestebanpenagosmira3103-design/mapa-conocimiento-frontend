<?php
require_once __DIR__ . '/../cliente_api.php';
$buscar = $_GET['buscar'] ?? '';
$resultado = obtenerAliados($buscar);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Aliados - UMV</title>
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

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Aliados</h2>
            <form method="GET" action="/aliados" class="d-flex" style="max-width: 300px;">
                <input type="text" name="buscar" class="form-control me-2" placeholder="Buscar por NIT o Razón Social..." value="<?= htmlspecialchars($buscar) ?>">
                <button type="submit" class="btn btn-primary">Buscar</button>
            </form>
        </div>

        <?php if (!$resultado['ok']): ?>
            <div class="alert alert-danger">Error al cargar los aliados.</div>
        <?php else: ?>
            <?php $aliados = $resultado['datos']['datos'] ?? []; ?>
            <?php if (empty($aliados)): ?>
                <div class="alert alert-info">No se encontraron aliados.</div>
            <?php else: ?>
                <table class="table table-bordered table-striped shadow-sm bg-white">
                    <thead>
                        <tr>
                            <th>NIT</th>
                            <th>Razón Social</th>
                            <th>Contacto</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Ciudad</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($aliados as $a): ?>
                            <tr>
                                <td><?= $a['nit'] ?></td>
                                <td><?= htmlspecialchars($a['razon_social']) ?></td>
                                <td><?= htmlspecialchars($a['nombre_contacto']) ?></td>
                                <td><?= htmlspecialchars($a['correo']) ?></td>
                                <td><?= htmlspecialchars($a['telefono']) ?></td>
                                <td><?= htmlspecialchars($a['ciudad']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>