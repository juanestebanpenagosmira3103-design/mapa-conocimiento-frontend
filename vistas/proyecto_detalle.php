<?php
require_once __DIR__ . '/../cliente_api.php';

$proyecto_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$res_proyecto = obtenerProyectoPorId($proyecto_id);
$proyecto = $res_proyecto['datos'] ?? null;

if (!$proyecto) {
    header('Location: /');
    exit;
}

$aliados_asignados = obtenerAliadosDeProyecto($proyecto_id);
$todos_aliados = obtenerAliados()['datos']['datos'] ?? [];

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aliado_nit'])) {
    if (agregarAliadoAProyecto($proyecto_id, (int)$_POST['aliado_nit'])) {
        $mensaje = '<div class="alert alert-success">Aliado agregado correctamente.</div>';
        $aliados_asignados = obtenerAliadosDeProyecto($proyecto_id);
    } else {
        $mensaje = '<div class="alert alert-warning">Ese aliado ya está en el proyecto.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Proyecto - UMV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/publico/marca.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4" style="background-color: #1F5E4C;">
        <div class="container-fluid d-flex justify-content-between">
            <a class="navbar-brand text-white fw-bold" href="/">Mapa de Conocimiento</a>
            <a href="/" class="btn btn-sm btn-light">Volver a Proyectos</a>
        </div>
    </nav>

    <div class="container">
        <h2 class="mb-2"><?= htmlspecialchars($proyecto['titulo'] ?? '') ?></h2>
        <p class="text-muted mb-4"><?= htmlspecialchars($proyecto['resumen'] ?? '') ?></p>
        
        <?= $mensaje ?>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">Aliados del Proyecto</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr><th>NIT</th><th>Razón Social</th><th>Estado</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($aliados_asignados)): ?>
                            <tr><td colspan="3" class="text-center">No hay aliados asignados a este proyecto.</td></tr>
                        <?php else: ?>
                            <?php foreach ($aliados_asignados as $a): ?>
                                <tr>
                                    <td><?= $a['nit'] ?></td>
                                    <td><?= htmlspecialchars($a['razon_social']) ?></td>
                                    <td><span class="badge bg-success">Asignado</span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <hr>
                <h5>Agregar Aliado a este Proyecto</h5>
                <form method="POST" class="d-flex gap-2">
                    <select name="aliado_nit" class="form-select" required>
                        <option value="">Seleccione un aliado...</option>
                        <?php foreach ($todos_aliados as $a): ?>
                            <option value="<?= $a['nit'] ?>"><?= htmlspecialchars($a['razon_social']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary">Agregar</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>