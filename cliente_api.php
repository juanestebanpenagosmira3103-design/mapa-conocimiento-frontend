<?php
declare(strict_types=1);

const API_URL = 'http://localhost:8117/api';

// 1. Obtener Proyectos (V1)
function obtenerProyectos(): array {
    $ch = curl_init(API_URL . '/proyecto');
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

// 2. Obtener Tipos de Producto (V2)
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

// 3. Crear Producto con Token (V3)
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
} // <--- AQUÍ CIERRA LA FUNCIÓN CREAR

// 4. Obtener la lista de Productos
function obtenerProductos(): array {
    $ch = curl_init(API_URL . '/producto');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['ok' => $codigo === 200, 'datos' => json_decode($respuesta, true)];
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
    
    // MAGIA: Enviamos el token para que la API nos deje pasar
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