<?php
require_once __DIR__ . '/../cliente_api.php';
$resultado = obtenerUsuarios();
$usuarios = $resultado['datos']['datos'] ?? [];
$roles_res = obtenerRoles();
$roles = $roles_res['datos']['datos'] ?? [];

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    $datos = [
        'username' => $_POST['username'],
        'password' => $_POST['password'],
        'email' => $_POST['email'],
        'nombre_completo' => $_POST['nombre_completo'],
        'rol_id' => (int)$_POST['rol_id']
    ];
    $res = crearUsuario($datos);
    if ($res['codigo'] === 201) {
        $mensaje = '<div class="alert alert-success">Usuario creado correctamente.</div>';
        $resultado = obtenerUsuarios();
        $usuarios = $resultado['datos']['datos'] ?? [];
    } else {
        $mensaje = '<div class="alert alert-danger">Error al crear el usuario (¿username o email duplicado?).</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios - UMV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/publico/marca.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4" style="background-color: #1F5E4C;">
        <div class="container-fluid d-flex justify-content-between flex-wrap gap-2">
            <a class="navbar-brand text-white fw-bold" href="/">Mapa de Conocimiento</a>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="/" class="btn btn-sm btn-light">Proyectos</a>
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
        <h2 class="mb-4">Gestión de Usuarios</h2>
        <?= $mensaje ?>

        <div class="row">
            <div class="col-md-7">
                <table class="table table-bordered table-striped shadow-sm bg-white">
                    <thead>
                        <tr><th>ID</th><th>Username</th><th>Nombre</th><th>Email</th><th>Rol</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                                <td><?= htmlspecialchars($u['nombre_completo']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($u['rol'] ?? 'Sin rol') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="col-md-5">
                <div class="card shadow-sm bg-white">
                    <div class="card-header bg-dark text-white">Crear Nuevo Usuario</div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-2">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Contraseña</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Nombre Completo</label>
                                <input type="text" name="nombre_completo" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rol</label>
                                <select name="rol_id" class="form-select" required>
                                    <option value="">Seleccione un rol...</option>
                                    <?php foreach ($roles as $r): ?>
                                        <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['nombre']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Crear Usuario</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>