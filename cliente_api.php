<?php
declare(strict_types=1);

const API_URL = 'http://localhost:8117/api';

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