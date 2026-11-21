<?php
require_once __DIR__ . '/../cliente_api.php';

$proyecto_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$res_proyecto = obtenerProyectoPorId($proyecto_id);
$proyecto = $res_proyecto['datos'] ?? null;

if (!$proyecto) {
    header('Location: /');
    exit;
}

// 1. Datos de Aliados
$aliados_asignados = obtenerAliadosDeProyecto($proyecto_id);
$todos_aliados = obtenerAliados()['datos']['datos'] ?? [];

// 2. Datos de ODS
$ods_asignados = obtenerOdsDeProyecto($proyecto_id);
$todos_ods = obtenerODS()['datos']['datos'] ?? [];

// 3. Datos de Áreas de Conocimiento
$ac_asignadas = obtenerAcDeProyecto($proyecto_id);
$todas_ac = obtenerAreasConocimiento()['datos']['datos'] ?? [];

// 4. Datos de Áreas de Aplicación
$aa_asignadas = obtenerAaDeProyecto($proyecto_id);
$todas_aa = obtenerAreasAplicacion()['datos']['datos'] ?? [];

$lineas_asignadas = obtenerLineasDeProyecto($proyecto_id);
$todas_lineas = obtenerLineasInvestigacion()['datos']['datos'] ?? [];

$terminos_asignados = obtenerPalabrasClaveDeProyecto($proyecto_id);
$todos_terminos = obtenerTerminosClave()['datos']['datos'] ?? [];

$docentes_asignados = obtenerDocentesDeProyecto($proyecto_id);
$todos_docentes = obtenerDocentes()['datos']['datos'] ?? [];

$mensaje = '';

// --- PROCESAMIENTO DE FORMULARIOS ---

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aliado_nit'])) {
    if (agregarAliadoAProyecto($proyecto_id, (int)$_POST['aliado_nit'])) {
        $mensaje = '<div class="alert alert-success">Aliado agregado correctamente.</div>';
        $aliados_asignados = obtenerAliadosDeProyecto($proyecto_id);
    } else {
        $mensaje = '<div class="alert alert-warning">Ese aliado ya está en el proyecto.</div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ods_id'])) {
    if (agregarOdsAProyecto($proyecto_id, (int)$_POST['ods_id'])) {
        $mensaje = '<div class="alert alert-success">ODS agregado correctamente.</div>';
        $ods_asignados = obtenerOdsDeProyecto($proyecto_id);
    } else {
        $mensaje = '<div class="alert alert-warning">Ese ODS ya está en el proyecto.</div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ac_id'])) {
    if (agregarAcAProyecto($proyecto_id, (int)$_POST['ac_id'])) {
        $mensaje = '<div class="alert alert-success">Área de Conocimiento agregada.</div>';
        $ac_asignadas = obtenerAcDeProyecto($proyecto_id);
    } else {
        $mensaje = '<div class="alert alert-warning">Esa área ya está en el proyecto.</div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aa_id'])) {
    if (agregarAaAProyecto($proyecto_id, (int)$_POST['aa_id'])) {
        $mensaje = '<div class="alert alert-success">Área de Aplicación agregada.</div>';
        $aa_asignadas = obtenerAaDeProyecto($proyecto_id);
    } else {
        $mensaje = '<div class="alert alert-warning">Esa área ya está en el proyecto.</div>';
    }
}
if (isset($_POST['linea_id'])) {
    if (agregarLineaAProyecto($proyecto_id, (int)$_POST['linea_id'])) {
        $mensaje = '<div class="alert alert-success">Línea de investigación agregada.</div>';
        $lineas_asignadas = obtenerLineasDeProyecto($proyecto_id);
    } else {
        $mensaje = '<div class="alert alert-warning">Esa línea ya está en el proyecto.</div>';
    }
}
if (isset($_POST['termino'])) {
    if (agregarPalabraClaveAProyecto($proyecto_id, $_POST['termino'])) {
        $mensaje = '<div class="alert alert-success">Palabra clave agregada.</div>';
        $terminos_asignados = obtenerPalabrasClaveDeProyecto($proyecto_id);
    } else {
        $mensaje = '<div class="alert alert-warning">Esa palabra clave ya está en el proyecto.</div>';
    }
}
if (isset($_POST['docente_cedula'])) {
    if (agregarDocenteAProyecto($proyecto_id, (int)$_POST['docente_cedula'], $_POST['rol'], $_POST['descripcion_docente'])) {
        $mensaje = '<div class="alert alert-success">Docente agregado al proyecto.</div>';
        $docentes_asignados = obtenerDocentesDeProyecto($proyecto_id);
    } else {
        $mensaje = '<div class="alert alert-warning">Ese docente ya está en el proyecto.</div>';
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

        <!-- TARJETA 1: ALIADOS -->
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

        <!-- TARJETA 2: ODS -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">Objetivos de Desarrollo Sostenible (ODS)</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr><th>ID</th><th>Nombre</th><th>Categoría</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($ods_asignados)): ?>
                            <tr><td colspan="3" class="text-center">No hay ODS asignados.</td></tr>
                        <?php else: ?>
                            <?php foreach ($ods_asignados as $o): ?>
                                <tr>
                                    <td><?= $o['id'] ?></td>
                                    <td><?= htmlspecialchars($o['nombre']) ?></td>
                                    <td><?= htmlspecialchars($o['categoria']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <hr>
                <h5>Agregar ODS a este Proyecto</h5>
                <form method="POST" class="d-flex gap-2">
                    <select name="ods_id" class="form-select" required>
                        <option value="">Seleccione un ODS...</option>
                        <?php foreach ($todos_ods as $o): ?>
                            <option value="<?= $o['id'] ?>"><?= htmlspecialchars($o['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary">Agregar</button>
                </form>
            </div>
        </div>

        <!-- TARJETA 3: ÁREAS DE CONOCIMIENTO -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">Áreas de Conocimiento</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr><th>Gran Área</th><th>Área</th><th>Disciplina</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($ac_asignadas)): ?>
                            <tr><td colspan="3" class="text-center">No hay áreas asignadas.</td></tr>
                        <?php else: ?>
                            <?php foreach ($ac_asignadas as $ac): ?>
                                <tr>
                                    <td><?= htmlspecialchars($ac['gran_area']) ?></td>
                                    <td><?= htmlspecialchars($ac['area']) ?></td>
                                    <td><?= htmlspecialchars($ac['disciplina']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <hr>
                <h5>Agregar Área de Conocimiento</h5>
                <form method="POST" class="d-flex gap-2">
                    <select name="ac_id" class="form-select" required>
                        <option value="">Seleccione un área...</option>
                        <?php foreach ($todas_ac as $ac): ?>
                            <option value="<?= $ac['id'] ?>"><?= htmlspecialchars($ac['gran_area'] . ' - ' . $ac['disciplina']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary">Agregar</button>
                </form>
            </div>
        </div>

        <!-- TARJETA 4: ÁREAS DE APLICACIÓN (NUEVA) -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">Áreas de Aplicación</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr><th>ID</th><th>Nombre</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($aa_asignadas)): ?>
                            <tr><td colspan="2" class="text-center">No hay áreas de aplicación asignadas.</td></tr>
                        <?php else: ?>
                            <?php foreach ($aa_asignadas as $aa): ?>
                                <tr>
                                    <td><?= $aa['id'] ?></td>
                                    <td><?= htmlspecialchars($aa['nombre']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <hr>
                <h5>Agregar Área de Aplicación</h5>
                <form method="POST" class="d-flex gap-2">
                    <select name="aa_id" class="form-select" required>
                        <option value="">Seleccione un área de aplicación...</option>
                        <?php foreach ($todas_aa as $aa): ?>
                            <option value="<?= $aa['id'] ?>"><?= htmlspecialchars($aa['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary">Agregar</button>
                </form>
            </div>
        </div>
                <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">Líneas de Investigación</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr><th>ID</th><th>Nombre</th><th>Descripción</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($lineas_asignadas)): ?>
                            <tr><td colspan="3" class="text-center">No hay líneas asignadas.</td></tr>
                        <?php else: ?>
                            <?php foreach ($lineas_asignadas as $l): ?>
                                <tr>
                                    <td><?= $l['id'] ?></td>
                                    <td><?= htmlspecialchars($l['nombre']) ?></td>
                                    <td><?= htmlspecialchars($l['descripcion']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <hr>
                <h5>Agregar Línea de Investigación</h5>
                <form method="POST" class="d-flex gap-2">
                    <select name="linea_id" class="form-select" required>
                        <option value="">Seleccione una línea...</option>
                        <?php foreach ($todas_lineas as $l): ?>
                            <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary">Agregar</button>
                </form>
            </div>
        </div>
                <!-- TARJETA 6: PALABRAS CLAVE -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">Palabras Clave</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr><th>Término</th><th>Término en Inglés</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($terminos_asignados)): ?>
                            <tr><td colspan="2" class="text-center">No hay palabras clave asignadas.</td></tr>
                        <?php else: ?>
                            <?php foreach ($terminos_asignados as $t): ?>
                                <tr>
                                    <td><?= htmlspecialchars($t['termino']) ?></td>
                                    <td><?= htmlspecialchars($t['termino_ingles'] ?? '—') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <hr>
                <h5>Agregar Palabra Clave</h5>
                <form method="POST" class="d-flex gap-2">
                    <select name="termino" class="form-select" required>
                        <option value="">Seleccione una palabra clave...</option>
                        <?php foreach ($todos_terminos as $t): ?>
                            <option value="<?= htmlspecialchars($t['termino']) ?>"><?= htmlspecialchars($t['termino']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary">Agregar</button>
                </form>
            </div>
        </div>
                <!-- TARJETA 7: DOCENTES PARTICIPANTES -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">Docentes Participantes</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr><th>Docente</th><th>Rol</th><th>Descripción</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($docentes_asignados)): ?>
                            <tr><td colspan="3" class="text-center">No hay docentes asignados a este proyecto.</td></tr>
                        <?php else: ?>
                            <?php foreach ($docentes_asignados as $d): ?>
                                <tr>
                                    <td><?= htmlspecialchars($d['nombres'] . ' ' . $d['apellidos']) ?></td>
                                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($d['rol']) ?></span></td>
                                    <td><?= htmlspecialchars($d['descripcion']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <hr>
                <h5>Agregar Docente al Proyecto</h5>
                <form method="POST" class="row g-2">
                    <div class="col-md-4">
                        <select name="docente_cedula" class="form-select" required>
                            <option value="">Seleccione un docente...</option>
                            <?php foreach ($todos_docentes as $d): ?>
                                <option value="<?= $d['cedula'] ?>"><?= htmlspecialchars($d['nombres'] . ' ' . $d['apellidos']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="rol" class="form-control" placeholder="Rol (ej. Investigador)" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="descripcion_docente" class="form-control" placeholder="Descripción breve" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Agregar</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</body>
</html>