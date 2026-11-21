<?php
declare(strict_types=1);

const API_URL = 'http://localhost:8117/api';

// 1. Obtener Proyectos (CON BÚSQUEDA)
function obtenerProyectos(string $buscar = ''): array {
    $url = API_URL . '/proyecto';
    if ($buscar !== '') {
        $url .= '?buscar=' . urlencode($buscar);
    }
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($respuesta === false) {
        return ['ok' => false, 'error' => 'El servicio no está disponible.'];
    }

    $datos = json_decode($respuesta, true);
    return ['ok' => $codigo === 200 || $codigo === 204, 'datos' => $datos];
}

// 2. Obtener Tipos de Producto
function obtenerTiposProducto(): array {
    $ch = curl_init(API_URL . '/tipo_producto');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($respuesta === false) {
        return ['ok' => false, 'error' => 'El servicio no está disponible.'];
    }

    $datos = json_decode($respuesta, true);
    return ['ok' => $codigo === 200, 'datos' => $datos];
}

// 3. Crear Producto con Token
function crearProducto(array $datos): array {
    $ch = curl_init(API_URL . '/producto');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
    
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) {
        $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    }
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['codigo' => $codigo, 'datos' => json_decode($respuesta, true)];
}

// 4. Obtener la lista de Productos (CON BÚSQUEDA)
function obtenerProductos(string $buscar = ''): array {
    $url = API_URL . '/producto';
    if ($buscar !== '') {
        $url .= '?buscar=' . urlencode($buscar);
    }
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return ['ok' => $codigo === 200 || $codigo === 204, 'datos' => json_decode($respuesta, true)];
}

// 5. Eliminar Producto
function eliminarProducto(int $id): bool {
    $ch = curl_init(API_URL . '/producto/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
    
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) {
        $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $codigo === 200;
}

// 6. Obtener un solo producto (para Editar)
function obtenerProductoPorId(int $id): array {
    $ch = curl_init(API_URL . '/producto/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) {
        $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return ['ok' => $codigo === 200, 'datos' => json_decode($respuesta, true)];
}

// 7. Actualizar Producto
function actualizarProducto(int $id, array $datos): array {
    $ch = curl_init(API_URL . '/producto/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
    
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) {
        $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    }
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['codigo' => $codigo, 'datos' => json_decode($respuesta, true)];
}

// 8. Obtener Líneas de Investigación
function obtenerLineasInvestigacion(string $buscar = ''): array {
    $url = API_URL . '/linea_investigacion';
    if ($buscar !== '') {
        $url .= '?buscar=' . urlencode($buscar);
    }
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($respuesta === false) return ['ok' => false, 'error' => 'Servicio no disponible.'];
    return ['ok' => $codigo === 200 || $codigo === 204, 'datos' => json_decode($respuesta, true)];
}

// 9. Crear Línea de Investigación
function crearLineaInvestigacion(array $datos): array {
    $ch = curl_init(API_URL . '/linea_investigacion');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
    
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) {
        $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    }
    
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return ['codigo' => $codigo, 'datos' => json_decode($respuesta, true)];
}

function obtenerAreasConocimiento(string $buscar = ''): array {
    $url = API_URL . '/area_conocimiento';
    if ($buscar !== '') $url .= '?buscar=' . urlencode($buscar);
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['ok' => $codigo === 200 || $codigo === 204, 'datos' => json_decode($respuesta, true)];
}

function obtenerODS(string $buscar = ''): array {
    $url = API_URL . '/objetivo_desarrollo_sostenible';
    if ($buscar !== '') $url .= '?buscar=' . urlencode($buscar);
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['ok' => $codigo === 200 || $codigo === 204, 'datos' => json_decode($respuesta, true)];
}

function obtenerAreasAplicacion(string $buscar = ''): array {
    $url = API_URL . '/area_aplicacion';
    if ($buscar !== '') $url .= '?buscar=' . urlencode($buscar);
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['ok' => $codigo === 200 || $codigo === 204, 'datos' => json_decode($respuesta, true)];
}

function obtenerTerminosClave(string $buscar = ''): array {
    $url = API_URL . '/termino_clave';
    if ($buscar !== '') $url .= '?buscar=' . urlencode($buscar);
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['ok' => $codigo === 200 || $codigo === 204, 'datos' => json_decode($respuesta, true)];
}

function obtenerAliados(string $buscar = ''): array {
    $url = API_URL . '/aliado';
    if ($buscar !== '') $url .= '?buscar=' . urlencode($buscar);
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['ok' => $codigo === 200 || $codigo === 204, 'datos' => json_decode($respuesta, true)];
}

function obtenerDocentes(string $buscar = ''): array {
    $url = API_URL . '/docente';
    if ($buscar !== '') $url .= '?buscar=' . urlencode($buscar);
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['ok' => $codigo === 200 || $codigo === 204, 'datos' => json_decode($respuesta, true)];
}

function obtenerAliadosDeProyecto(int $proyecto_id): array {
    $ch = curl_init(API_URL . '/aliado_proyecto?proyecto_id=' . $proyecto_id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    curl_close($ch);
    return json_decode($respuesta, true)['datos'] ?? [];
}

function agregarAliadoAProyecto(int $proyecto_id, int $aliado_nit): bool {
    $ch = curl_init(API_URL . '/aliado_proyecto');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['proyecto_id' => $proyecto_id, 'aliado_nit' => $aliado_nit]));
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $codigo === 200;
}

function obtenerProyectoPorId(int $id): array {
    $ch = curl_init(API_URL . '/proyecto/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['ok' => $codigo === 200, 'datos' => json_decode($respuesta, true)];
}

function obtenerOdsDeProyecto(int $proyecto_id): array {
    $ch = curl_init(API_URL . '/ods_proyecto?proyecto_id=' . $proyecto_id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    curl_close($ch);
    return json_decode($respuesta, true)['datos'] ?? [];
}

function agregarOdsAProyecto(int $proyecto_id, int $ods_id): bool {
    $ch = curl_init(API_URL . '/ods_proyecto');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['proyecto_id' => $proyecto_id, 'ods_id' => $ods_id]));
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $codigo === 200;
}

function obtenerAcDeProyecto(int $proyecto_id): array {
    $ch = curl_init(API_URL . '/ac_proyecto?proyecto_id=' . $proyecto_id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    curl_close($ch);
    return json_decode($respuesta, true)['datos'] ?? [];
}

function agregarAcAProyecto(int $proyecto_id, int $ac_id): bool {
    $ch = curl_init(API_URL . '/ac_proyecto');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['proyecto_id' => $proyecto_id, 'ac_id' => $ac_id]));
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $codigo === 200;
}

function obtenerAaDeProyecto(int $proyecto_id): array {
    $ch = curl_init(API_URL . '/aa_proyecto?proyecto_id=' . $proyecto_id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    curl_close($ch);
    return json_decode($respuesta, true)['datos'] ?? [];
}

function agregarAaAProyecto(int $proyecto_id, int $aa_id): bool {
    $ch = curl_init(API_URL . '/aa_proyecto');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['proyecto_id' => $proyecto_id, 'aa_id' => $aa_id]));
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $codigo === 200;
}

function obtenerLineasDeProyecto(int $proyecto_id): array {
    $ch = curl_init(API_URL . '/proyecto_linea?proyecto_id=' . $proyecto_id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    curl_close($ch);
    return json_decode($respuesta, true)['datos'] ?? [];
}

function agregarLineaAProyecto(int $proyecto_id, int $linea_id): bool {
    $ch = curl_init(API_URL . '/proyecto_linea');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['proyecto_id' => $proyecto_id, 'linea_id' => $linea_id]));
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $codigo === 200;
}

function obtenerPalabrasClaveDeProyecto(int $proyecto_id): array {
    $ch = curl_init(API_URL . '/palabras_clave?proyecto_id=' . $proyecto_id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    curl_close($ch);
    return json_decode($respuesta, true)['datos'] ?? [];
}

function agregarPalabraClaveAProyecto(int $proyecto_id, string $termino): bool {
    $ch = curl_init(API_URL . '/palabras_clave');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['proyecto_id' => $proyecto_id, 'termino' => $termino]));
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $codigo === 200;
}

function obtenerDocentesDeProyecto(int $proyecto_id): array {
    $ch = curl_init(API_URL . '/desarrolla?proyecto_id=' . $proyecto_id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    curl_close($ch);
    return json_decode($respuesta, true)['datos'] ?? [];
}

function agregarDocenteAProyecto(int $proyecto_id, int $docente_cedula, string $rol, string $descripcion): bool {
    $ch = curl_init(API_URL . '/desarrolla');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        'proyecto_id' => $proyecto_id, 
        'docente_cedula' => $docente_cedula,
        'rol' => $rol,
        'descripcion' => $descripcion
    ]));
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $codigo === 200;
}

function obtenerDocentesDeProducto(int $producto_id): array {
    $ch = curl_init(API_URL . '/docente_producto?producto_id=' . $producto_id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    curl_close($ch);
    return json_decode($respuesta, true)['datos'] ?? [];
}

function agregarDocenteAProducto(int $producto_id, int $docente_cedula): bool {
    $ch = curl_init(API_URL . '/docente_producto');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        'producto_id' => $producto_id, 
        'docente_cedula' => $docente_cedula
    ]));
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $codigo === 200;
}

function obtenerRoles(): array {
    $ch = curl_init(API_URL . '/rol');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['ok' => $codigo === 200 || $codigo === 204, 'datos' => json_decode($respuesta, true)];
}

function crearRol(array $datos): array {
    $ch = curl_init(API_URL . '/rol');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
    
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['codigo' => $codigo, 'datos' => json_decode($respuesta, true)];
}

function obtenerUsuarios(): array {
    $ch = curl_init(API_URL . '/usuario');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['ok' => $codigo === 200, 'datos' => json_decode($respuesta, true)];
}

function crearUsuario(array $datos): array {
    $ch = curl_init(API_URL . '/usuario');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
    
    $headers = ['Content-Type: application/json'];
    if (isset($_SESSION['token'])) $headers[] = 'Authorization: Bearer ' . $_SESSION['token'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['codigo' => $codigo, 'datos' => json_decode($respuesta, true)];
}