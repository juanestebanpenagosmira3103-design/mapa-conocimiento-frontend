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
    
    // MAGIA: Enviamos el token JWT en las cabeceras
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