<?php
require_once __DIR__ . '/../cliente_api.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $ch = curl_init(API_URL . '/login');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['username' => $username, 'password' => $password]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $respuesta = curl_exec($ch);
    $codigo = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $datos = json_decode($respuesta, true);

    if ($codigo === 200) {
        $_SESSION['token'] = $datos['token'];
        $_SESSION['usuario'] = $datos['usuario']['nombre'];
        $_SESSION['rol'] = $datos['usuario']['rol'];
        
        header('Location: /');
        exit;
    } else {
        $error = $datos['mensaje'] ?? 'Error al iniciar sesión.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - Universidad Monte Verde</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/publico/marca.css">
    <style>
        body {
            /* Fondo con degradado verde institucional */
            background: linear-gradient(135deg, #1F5E4C 0%, #143d31 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                
                <!-- Encabezado de la Universidad -->
                <div class="text-center mb-4">
                    <h2 class="text-white fw-bold mb-1">Universidad Monte Verde</h2>
                    <p class="text-white-50 mb-0">Sistema de Mapa de Conocimiento</p>
                </div>

                <!-- Tarjeta del Login -->
                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-5">
                        <h3 class="text-center mb-4 fw-bold" style="color: #1F5E4C;">Iniciar Sesión</h3>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger text-center py-2">
                                <small><?= htmlspecialchars($error) ?></small>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="/login">
                            <div class="mb-3">
                                <label class="form-label text-muted fw-semibold">Usuario</label>
                                <input type="text" name="username" class="form-control form-control-lg bg-light" placeholder="Ingresa tu usuario" required autocomplete="username">
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-muted fw-semibold">Contraseña</label>
                                <input type="password" name="password" class="form-control form-control-lg bg-light" placeholder="••••••••" required autocomplete="current-password">
                            </div>
                            <button type="submit" class="btn btn-lg w-100 text-white fw-bold shadow-sm" style="background-color: #1F5E4C;">
                                Ingresar al Sistema
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="text-center mt-4 text-white-50">
                    <small>&copy; <?= date('Y') ?> Universidad Monte Verde. Todos los derechos reservados.</small>
                </div>
            </div>
        </div>
    </div>

</body>
</html>