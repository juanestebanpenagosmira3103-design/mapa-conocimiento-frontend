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
    curl_close($ch);
    $datos = json_decode($respuesta, true);
    return ['ok' => $respuesta !== false, 'datos' => $datos['datos'] ?? []];
}

// 3. Crear Producto (V2)
function crearProducto(array $datos): array {
    $ch = curl_init(API_URL . '/producto');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['codigo' => $codigo, 'datos' => json_decode($respuesta, true)];
}