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
            <h2 class="fw-bold mb-1" style="color: #1F5E4C;">Gestión de Usuarios</h2>
            <p class="text-muted">Administra el acceso al sistema y los roles de los usuarios.</p>
        </div>

        <?= $mensaje ?>

        <div class="row">
            <!-- Tabla de Usuarios -->
            <div class="col-md-7 mb-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold" style="color: #1F5E4C;">Usuarios Activos</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead style="background-color: #f2f1ee;">
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Usuario</th>
                                    <th>Nombre</th>
                                    <th>Rol</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($usuarios as $u): ?>
                                    <tr>
                                        <td class="ps-4 align-middle"><?= $u['id'] ?></td>
                                        <td class="align-middle"><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                                        <td class="align-middle"><?= htmlspecialchars($u['nombre_completo']) ?></td>
                                        <td class="align-middle"><span class="badge bg-primary"><?= htmlspecialchars($u['rol'] ?? 'Sin rol') ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Formulario de Crear -->
            <div class="col-md-5 mb-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold" style="color: #1F5E4C;">Crear Nuevo Usuario</h5>
                    </div>
                    <div class="card-body bg-light">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label text-muted fw-semibold">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted fw-semibold">Contraseña</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted fw-semibold">Nombre Completo</label>
                                <input type="text" name="nombre_completo" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-muted fw-semibold">Rol</label>
                                <select name="rol_id" class="form-select" required>
                                    <option value="">Seleccione un rol...</option>
                                    <?php foreach ($roles as $r): ?>
                                        <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['nombre']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-person-plus"></i> Crear Usuario</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>