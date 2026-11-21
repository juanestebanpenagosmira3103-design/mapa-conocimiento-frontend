<?php
require_once __DIR__ . '/../cliente_api.php';
$resultado = obtenerRoles();
$roles = $resultado['datos']['datos'] ?? [];

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'])) {
    $res = crearRol(['nombre' => $_POST['nombre'], 'descripcion' => $_POST['descripcion']]);
    if ($res['codigo'] === 201) {
        $mensaje = '<div class="alert alert-success">Rol creado correctamente.</div>';
        $resultado = obtenerRoles();
        $roles = $resultado['datos']['datos'] ?? [];
    } else {
        $mensaje = '<div class="alert alert-danger">Error al crear el rol.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Roles - UMV</title>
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
        <div class="mb-4">
            <h2 class="fw-bold mb-1" style="color: #1F5E4C;">Gestión de Roles</h2>
            <p class="text-muted">Configura los niveles de acceso al sistema.</p>
        </div>

        <?= $mensaje ?>

        <div class="row">
            <div class="col-md-7 mb-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold" style="color: #1F5E4C;">Roles del Sistema</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead style="background-color: #f2f1ee;">
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Nombre</th>
                                    <th>Descripción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($roles as $r): ?>
                                    <tr>
                                        <td class="ps-4 align-middle"><?= $r['id'] ?></td>
                                        <td class="align-middle"><span class="badge bg-primary"><?= htmlspecialchars($r['nombre']) ?></span></td>
                                        <td class="align-middle"><?= htmlspecialchars($r['descripcion'] ?? '—') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-5 mb-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold" style="color: #1F5E4C;">Crear Nuevo Rol</h5>
                    </div>
                    <div class="card-body bg-light">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label text-muted fw-semibold">Nombre del Rol</label>
                                <input type="text" name="nombre" class="form-control" placeholder="Ej: editor" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-muted fw-semibold">Descripción</label>
                                <textarea name="descripcion" class="form-control" rows="3" placeholder="¿Qué puede hacer este rol?"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-shield-plus"></i> Crear Rol</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>