<?php
require_once __DIR__ . '/../cliente_api.php';
$resultado = obtenerRoles();
$roles = $resultado['datos']['datos'] ?? [];

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'])) {
    $res = crearRol(['nombre' => $_POST['nombre'], 'descripcion' => $_POST['descripcion']]);
    if ($res['codigo'] === 201) {
        $mensaje = '<div class="alert alert-success">Rol creado correctamente.</div>';
        $resultado = obtenerRoles(); // Recargar lista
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
    <link rel="stylesheet" href="/publico/marca.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4" style="background-color: #1F5E4C;">
        <div class="container-fluid d-flex justify-content-between flex-wrap gap-2">
            <a class="navbar-brand text-white fw-bold" href="/">Mapa de Conocimiento</a>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="/" class="btn btn-sm btn-light">Proyectos</a>
                <a href="/docentes" class="btn btn-sm btn-light">Docentes</a>
                <a href="/roles" class="btn btn-sm btn-light">Roles</a>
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
                <h2 class="mb-0">Gestión de Roles</h2>
            </div>
        </div>

        <?= $mensaje ?>

        <div class="row">
            <div class="col-md-7">
                <table class="table table-bordered table-striped shadow-sm bg-white">
                    <thead>
                        <tr><th>ID</th><th>Nombre</th><th>Descripción</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($roles as $r): ?>
                            <tr>
                                <td><?= $r['id'] ?></td>
                                <td><span class="badge bg-primary"><?= htmlspecialchars($r['nombre']) ?></span></td>
                                <td><?= htmlspecialchars($r['descripcion'] ?? '—') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="col-md-5">
                <div class="card shadow-sm bg-white">
                    <div class="card-header bg-dark text-white">Crear Nuevo Rol</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nombre del Rol</label>
                                <input type="text" name="nombre" class="form-control" placeholder="Ej: editor" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Descripción</label>
                                <textarea name="descripcion" class="form-control" rows="3" placeholder="¿Qué puede hacer este rol?"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Crear Rol</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>