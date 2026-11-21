<?php
require_once __DIR__ . '/../cliente_api.php';
$buscar = $_GET['buscar'] ?? '';
$resultado = obtenerDocentes($buscar);
$docentes = $resultado['datos']['datos'] ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Docentes - UMV</title>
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1" style="color: #1F5E4C;">Gestión de Docentes</h2>
                <p class="text-muted">Directorio de investigadores y docentes vinculados a la universidad.</p>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold" style="color: #1F5E4C;">Listado de Docentes</h5>
                <form method="GET" action="/docentes" class="d-flex" style="max-width: 350px;">
                    <div class="input-group">
                        <input type="text" name="buscar" class="form-control" placeholder="Buscar por cédula, nombre..." value="<?= htmlspecialchars($buscar) ?>">
                        <button type="submit" class="btn btn-outline-success"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>
            <div class="card-body p-0">
                <?php if (!$resultado['ok']): ?>
                    <div class="alert alert-danger m-3">Error al cargar los docentes.</div>
                <?php else: ?>
                    <?php if (empty($docentes)): ?>
                        <div class="alert alert-info m-3">No se encontraron docentes.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead style="background-color: #f2f1ee;">
                                    <tr>
                                        <th class="ps-4">Cédula</th>
                                        <th>Nombre Completo</th>
                                        <th>Correo</th>
                                        <th>Línea de Investigación</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($docentes as $d): ?>
                                        <tr>
                                            <td class="ps-4 align-middle"><strong><?= $d['cedula'] ?></strong></td>
                                            <td class="align-middle"><?= htmlspecialchars($d['nombres'] . ' ' . $d['apellidos']) ?></td>
                                            <td class="align-middle"><?= htmlspecialchars($d['correo']) ?></td>
                                            <td class="align-middle">
                                                <?php if ($d['linea_nombre']): ?>
                                                    <span class="badge bg-success"><?= htmlspecialchars($d['linea_nombre']) ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-light text-dark border">Sin asignar</span>
                                                <?php endif; ?>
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