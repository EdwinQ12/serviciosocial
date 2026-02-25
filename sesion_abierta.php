<?php
session_start();
require 'db_conexion.php';
$nombre = $_SESSION['nombre'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom px-3 mb-3">
        <a class="navbar-brand" href="sesion_abierta.php"><i class="bi bi-credit-card-2-front-fill"></i> Página principal</a>
        <a class="navbar-brand" href="">Tu usuario es: <span class="nombre"><?php echo htmlspecialchars($nombre); ?></span></a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Opciones
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="">Inhabilitar perfil</a></li>
                        <li><a class="dropdown-item" href="transferencias.php">Realizar una transferencia</a></li>
                        <li><a class="dropdown-item" href="logout.php">Cerrar Sesión</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <h1 class="text-center">Mi cuenta</h1>

    <div class="container mt-4">
    <div class="col-md-6 mx-auto">
        <div class="card shadow-lg">
            <div class="card-body text-center">
                <h4 class="card-title text-primary">Datos de la Cuenta</h4>
                <hr>
                <div class="mb-3">
                    <h6 class="text-muted">Número de Cuenta</h6>
                    <p class="fw-bold"><?php echo htmlspecialchars($num_cuenta); ?></p>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted">Saldo disponible</h6>
                    <p class="fw-bold">$<?php echo htmlspecialchars($saldo); ?></p>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted">Nombre</h6>
                    <p class="fw-bold"><?php echo htmlspecialchars($nombre); ?></p>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted">Email</h6>
                    <p class="fw-bold"><?php echo htmlspecialchars($cuenta['email']); ?></p>
                </div>
                <div class="mb-3">
                    <h6 class="text-muted">Contraseña</h6>
                    <p class="fw-bold"><?php echo htmlspecialchars($cuenta['password']); ?></p>
                </div>
                <div class="d-flex justify-content-center gap-3">
                    <a href="#" class="btn btn-primary">Editar Información</a>
                    <a href="#" class="btn btn-danger">Eliminar Cuenta</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
