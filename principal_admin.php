<?php
session_start();
require 'db_conexion.php';
$nombre = $_SESSION['admin_nombre'];


$error_message = "";

    $nombre = $_SESSION['admin_nombre'];
    // Procesar el formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        try {
            $nombreServicio = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];

            $sql = "INSERT INTO servicios_sociales (nombre, descripcion) VALUES (:nombre, :descripcion)";
            $stmt = $cnnPDO->prepare($sql);
            $stmt->bindParam(':nombre', $nombreServicio);
            $stmt->bindParam(':descripcion', $descripcion);
            $stmt->execute();

            // Mensaje de éxito
            $success_mensaje = 'Registro de servicio exitoso.';

        } catch (PDOException $e) {
            // Mensaje de error
            $error_mensaje = 'Error en el registro: ' . $e->getMessage();
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <title>Inicio Administrador</title>
    <style>
        .fondo_div {
            background-color: rgba(0, 0, 0, 0.7); 
            color: white;
            padding: 20px;
            border-radius: 10px;
        }
        body {
            background-image: url('https://universidadesdemexico.mx/logos/original/logo-universidad-tecnologica-de-coahuila.webp');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
            font-family: 'Arial', sans-serif;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        h2 {
            color:rgb(15, 165, 32);
            text-align: center;
            font-family: 'Roboto', sans-serif;
            font-weight: 600;
        }

        .form-label {
            color:rgb(0, 0, 0);
            font-family: 'Roboto', sans-serif;
            font-weight: 600;
        }

        .form-control, .form-select {
            border-radius: 5px;
            border: 1px solid #028e3b;
            font-family: 'Roboto', sans-serif;
            font-weight: 500;
        }

        .btn-primary {
            background-color: #028e3b;
            border-color: #028e3b;
        }

        .btn-primary:hover {
            background-color: #026d2d;
            border-color: #026d2d;
        }

        .btn-primary:focus {
            box-shadow: 0 0 0 0.25rem rgba(2, 142, 59, 0.5);
        }

        /* Personalización del botón de alerta */
        .swal2-confirm {
            background-color: #028e3b !important;
            border-color: #028e3b !important;
        }

        .swal2-confirm:hover {
            background-color: #026d2d !important;
            border-color: #026d2d !important;
        }

        .swal2-title {
            font-family: 'Roboto', sans-serif;
        }

        .swal2-popup {
            font-family: 'Roboto', sans-serif;
        }

        .navbar {
            background-color: #028e3b;
        }

        .navbar-brand {
            color: #fff !important;
        }
        .navbar-nav {
            margin-left: auto;
        }
    </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg nav_trans px-3 mb-3">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <!-- Logo y título -->
        <a class="navbar-brand" href="principal_admin.php">
            <i class="bi bi-credit-card-2-front-fill"></i> Inicio Administrador
        </a>

        <!-- Nombre del Administrador -->
        <span class="navbar-text text-white me-3">
            Nombre de Administrador: <span class="nombre"><?php echo htmlspecialchars($nombre); ?></span>
        </span>

        <!-- Botón Registrar -->
        <button type="button" class="btn btn-primary me-3" data-bs-toggle="modal" data-bs-target="#registroModal">
            Registrar Servicio Social
        </button>

        <!-- Menú Opciones -->
        <div class="dropdown">
            <button class="btn btn-outline-light dropdown-toggle" type="button" id="navbarDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                Opciones
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="logout_admin.php">Cerrar Sesión</a></li>
            </ul>
        </div>
    </div>
</nav>


<!-- Contenido principal -->
<div class="container my-5 fondo_div">
    <h1 class="text-center mb-4">Consulta los usuarios y servicios sociales disponibles</h1>
    <h2 class="text-center">Consulta la lista de servicios sociales</h2>
    <p class="text-container">Aquí encontrarás la lista de servicios sociales registrados</p>
    <div class="d-flex justify-content-center mt-4">
        <a href="servicios_sociales.php" class="btn btn-success btn-custom">
            <i class="bi bi-pencil-square"></i> Ir a lista de Servicio Sociales
        </a>
    </div>

    <h3 class="text-center text-container">Consulta de listas de Candidatos registrados</h3>
    <p class="text-container">Aquí encontrarás la lista de los candidatos que se registraron para los servicios sociales</p>
    <div class="d-flex justify-content-center mt-4">
        <a href="candidatos.php" class="btn btn-primary btn-custom">
            <i class="bi bi-house-door-fill"></i> Ir a lista de Candidatos
        </a>
    </div>

    <h3 class="text-center text-container">Asignar Servicio Social con Candidato</h3>
    <p class="text-container">Aquí se encuentra la opción para asignar un candidato con el servicio social.</p>
    <div class="d-flex justify-content-center mt-4">
        <a href="asignar.php" class="btn btn-secondary btn-custom">
            <i class="bi bi-house-door-fill"></i> Asigna Servicio Social y Candidato
        </a>
    </div>
</div>

<!-- Modal para Registrar Servicio Social -->
<div class="modal fade" id="registroModal" tabindex="-1" aria-labelledby="registroModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="registroModalLabel">Registrar Nuevo Servicio Social</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Servicio</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" required></textarea>
                    </div>
                    <button type="submit" id="registrar" name="registrar" class="btn btn-primary">Registrar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
