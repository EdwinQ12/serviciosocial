<?php
session_start();
require 'db_conexion.php';
require 'cdn.html';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = filter_var($_POST['correo'] ?? '', FILTER_SANITIZE_EMAIL);
    $contraseña = htmlspecialchars($_POST['contraseña'] ?? '');
    //obtener ip
    $ip = $_SERVER['REMOTE_ADDR'];
    //respuesta del usuario al recaptcha
    $captcha = $_POST ['g-recaptcha-response'] ?? '';
    //llave de verificacion del captcha
    $secretkey = '6LeblAQrAAAAACIVvPwenPJbuYsOOGbaNzcYE1Ir';
    //verificar el captcha
    $respuesta = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretkey&response=$captcha&remoteip=$ip");
    //convertir a json
    $atributos = json_decode($respuesta, true);

    if(!$atributos['success']){
        $_SESSION['toastr'] = 'Por favor, verifica el captcha';
        header('Location: inicio_sesion.php');
        exit(); 
    }

    if (empty($correo) || empty($contraseña)) {
        $_SESSION['toastr'] = 'Por favor, complete todos los campos';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['toastr'] = 'Correo inválido';    
    } elseif (strlen($contraseña) < 6) {
        $_SESSION['toastr'] = 'La contraseña debe tener al menos 6 caracteres';
    } else {
        $stmt = $cnnPDO->prepare("SELECT * FROM candidatos WHERE correo = :correo");
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($contraseña, $user['contrasena'])) {
            $_SESSION['correo'] = $user['correo'];
            $_SESSION['nombre'] = $user['nombre'];
            $_SESSION['nombre_escuela'] = $user['nombre_escuela'];
            $_SESSION['semestre'] = $user['semestre'];
            $_SESSION['success'] = "Bienvenido, " . $user['correo'];
            header('Location: sesion_abierta.php');
            exit();
        } else {
            $_SESSION['toastr'] = 'Correo o contraseña incorrectos';
        }
    }

    // Redirige a la misma página para evitar reenvío del formulario
    header('Location: inicio_sesion.php');
    exit();
}


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.css" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>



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
        max-width: 500px;
        margin-top: 100px;
    }

    .form-container {
        background-color: #fff;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    h2 {
        color: #028e3b;
        text-align: center;
        font-family: 'Roboto', sans-serif;
        font-weight: 600;
    }

    .custom-navbar {
        background-color: #028e3b;
    }

    .custom-navbar h1,
    .custom-navbar .navbar-brand,
    .custom-navbar button {
        color: white;
    }

    .form-label {
        color: #028e3b;
        font-family: 'Roboto', sans-serif;
        font-weight: 600;
    }

    .form-control {
        border-radius: 8px;
        border: 1px solid #028e3b;
        font-family: 'Roboto', sans-serif;
        font-weight: 500;
    }

    .form-control:focus {
        border-color: #028e3b;
        box-shadow: none;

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

    .mb-3 {
        position: relative;
    }

    .icon {
        position: absolute;
        display: block;
        bottom: .5rem;
        left: 1rem;
        color: #028e3b;
    }

    .input-icon {
        position: relative;
    }

    .input-icon input {
        padding-left: 35px;
        /* Deja espacio para el ícono */
    }

    /* Opcional: mejorar la apariencia al enfocar el campo */
    .input-icon input:focus {
        border-color: #026d2d;
        box-shadow: 0 0 5px rgba(2, 142, 59, 0.5);
    }

    .d-flex {
        gap: 5px;
    }
    </style>
</head>

<body>
    <nav class="navbar custom-navbar fixed-top">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="principal.php">Conectando Universidades</a>
            <div class="d-flex align-items-center">
                <a href="registro.php" class="btn btn-outline-light">Registrar Usuario</a>
                <a href="principal.php" class="btn btn-outline-light">Regresar</a>
                <button class="btn btn-outline-light dropdown-toggle" type="button" id="navbarDropdown"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    Opciones
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="inicio_admin.php">Inicio administrador</a></li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="container">
        <div class="form-container">
            <h2>Iniciar sesión</h2>
            <form method="POST">
                <div class="mb-3">
                    <div class="input-icon">
                        <label for="email" class="form-label">Email:</label>
                        <input type="email" name="correo" class="form-control" id="correo">
                        <span class="icon">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="contraseña" class="form-label">Contraseña:</label>
                    <div class="input-icon">
                        <input type="password" name="contraseña" class="form-control" id="contraseña">
                        <span class="icon">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="g-recaptcha" data-sitekey="6LeblAQrAAAAACxWAsLeZT9uOlPWokRMD3ddRWP5"></div>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100">Iniciar sesión</button>
            </form>
        </div>
    </div>

    <!-- Script para mostrar las alertas de Toastr -->
    <script>
    // Configuración global de Toastr
    toastr.options = {
        closeButton: true, // Agrega el botón de cerrar
        progressBar: true, // Muestra una barra de progreso
        timeOut: 5000, // Tiempo antes de que desaparezca (5s)
        extendedTimeOut: 2000,
        positionClass: "toast-top-right"
    };

    $(document).ready(function() {
        <?php if (isset($_SESSION['toastr'])): ?>
        toastr.error("<?= addslashes($_SESSION['toastr']) ?>");
        <?php unset($_SESSION['toastr']); ?>
        <?php endif; ?>
    });
    </script>

</body>

</html>