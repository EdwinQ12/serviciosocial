<?php
session_start();
require 'db_conexion.php'; // Conexión a la base de datos

$mensaje = "";
$tipo = "";

if (isset($_POST['matricula']) && isset($_POST['password'])) {
    $matricula = $_POST['matricula'];
    $password = $_POST['password'];

    // Consulta en la base de datos
    $stmt = $cnnPDO->prepare("SELECT * FROM administradores WHERE matricula = :matricula");
    $stmt->bindParam(':matricula', $matricula);
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && $password == $admin['password']) {
        // Autenticación exitosa
        $_SESSION['admin_matricula'] = $admin['matricula'];
        $_SESSION['admin_nombre'] = $admin['nombre'];
        header("Location: principal_admin.php"); // Redirigir al panel de admin
    } else {
        $mensaje= "Matricula o contraseña incorrectos" ;
        $tipo = "danger";
    }
} else {
    $mensaje= "Por favor, ingrese matrícula y contraseña.";
    $tipo = "warning";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión como administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet"/>
    <style>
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
            color:rgb(0, 0, 0);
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
<nav class="navbar navbar-expand-lg nav_trans px-3 mb-3">
    <a class="navbar-brand" href="inicio_admin.php"><i class="bi bi-credit-card-2-front-fill"></i> Inicio Administrador</a>
    <div class="collapse navbar-collapse"></div>
    <a href="principal.php" class="btn btn-success me-2">Regresar</a>
    <button class="btn btn-outline-light dropdown-toggle" type="button" id="navbarDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        Opciones
    </button>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
        <li><a class="dropdown-item" href="">Solicitar matricula de administrador</a></li>
    </ul>
</nav>
<div class="container">
    <form id="" method="POST" action="inicio_admin.php">
        <div class="mb-3">
            <label for="matricula" class="form-label"><h2>Matricula de Administrador:</h2></label>
            <input type="text" name="matricula" class="form-control" id="matricula" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label"><h2>Contraseña:</h2></label>
            <input type="password" name="password" class="form-control" id="password" required>
        </div>
        <button type="submit" name="iniciar" class="btn btn-primary">Iniciar sesión</button>
    </form>
</div>
<!-- Links de Toastr.js -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

<script>
    // Configuración global de Toastr
    toastr.options = {
        closeButton: true,   // Agrega el botón de cerrar
        progressBar: true,   // Muestra una barra de progreso
        timeOut: 5000,       // Tiempo antes de que desaparezca (5s)
        extendedTimeOut: 2000,
        positionClass: "toast-top-right"
    };

    // Validación del formulario de inicio de sesión
    $('#validar_in').on('submit', function(e) {
        e.preventDefault(); // Evitar que el formulario se envíe hasta que todo sea válido
        
        let matricula = $('#admin').val();
        let password = $('#password').val();
        let valido = true;

        // Validar que el campo usuario no esté vacío
        if (!matricula) {
            toastr.error('El campo Matricula es obligatorio.');
            $('#admin').focus();
            valido = false;
        }
        // Validar que el campo contraseña no esté vacío
        else if (!password) {
            toastr.error('El campo Contraseña es obligatorio.');
            $('#password').focus();
            valido = false;
        }
        // Si todo está correcto, se puede enviar el formulario
        if (valido) {
            this.submit();
        }
    });

    // Mostrar notificación si se redirige con tipo y mensaje desde el servidor
    <?php if (!empty($tipo) && !empty($mensaje)): ?>
        toastr.<?= $tipo ?>("<?= $mensaje ?>");
    <?php endif; ?>
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
