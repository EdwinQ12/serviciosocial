<?php
require 'db_conexion.php';
require 'cdn.html';
session_start();

if (!isset($_SESSION['correo']) || !isset($_SESSION['nombre']) || !isset($_SESSION['nombre_escuela']) || !isset($_SESSION['semestre'])) {
    header('Location: inicio_sesion.php');
    exit();
}

$correo = $_SESSION['correo'];
$nombre = $_SESSION['nombre'];
$nombre_escuela = $_SESSION['nombre_escuela'];
$semestre = $_SESSION['semestre'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conectando Universidades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Para los iconos -->
    <style>
    body {
        padding-top: 60px;
        /* Ajusta el valor según la altura de tu navbar */
    }

    .bienvenido-text {
        color: #028e3b;
        /* Verde personalizado */
    }

    .carousel-item img {
        width: 100%;
        height: 300px;
        object-fit: contain;
    }

    .custom-navbar {
        background-color: #028e3b;
    }

    .custom-navbar h1,
    .custom-navbar .navbar-brand,
    .custom-navbar button {
        color: white;
    }

    .card {
        margin-bottom: 30px;
    }

    .card-img-top {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .modal-header {
        background-color: #028e3b;
        color: white;
    }

    .modal-footer {
        background-color: #f1f1f1;
    }

    .modal-content {
        border-radius: 10px;
    }

    .btn-close {
        color: white;
    }

    a.dropdown-item {
        color: white;
        text-decoration: none;
    }

    a.dropdown-item:hover,
    a.dropdown-item:focus,
    a.dropdown-item:active,
    a.dropdown-item:visited {
        color: white;
        text-decoration: none;
    }
    </style>
</head>

<body>

    <nav class="navbar custom-navbar fixed-top">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1>Bienvenido <?php echo $nombre?></h1>
            <div class="d-flex align-items-center">
                <!-- Modal button for user data -->
                <button class="btn btn-outline-light me-2" data-bs-toggle="modal" data-bs-target="#userModal">
                    <i class="fas fa-user"></i> Perfil
                </button>
                <!-- Log Out button -->
                <a href="logout.php" class="btn btn-outline-light">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>

            </div>
        </div>
    </nav>

    <div class="container text-center mt-5">
        <h1 class="mb-4 text-success">Bienvenido a Conectando Universidades</h1>

        <!-- Carousel code remains the same -->

        <p class="lead mt-4">¿Eres alumno de alguna universidad y deseas hacer tu servicio social en la Universidad
            Tecnológica de Coahuila?</p>
        <p>¡Regístrate ahora!</p>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">Datos de Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <!-- Aquí irían los datos del usuario -->
                    <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
                    <p><strong>Email:</strong> <?php echo $correo; ?></p>
                    <p><strong>Universidad:</strong> <?php echo $nombre_escuela?> </p>
                    <!-- Puedes agregar más información del usuario aquí -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <img src="image/psico.jpeg" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5 class="card-title">Auxiliar de Psicología</h5>
                        <p class="card-text">Ayuda a estudiantes y docentes con apoyo emocional y dinámicas de
                            bienestar.</p>
                        <a href="enviarsolicitud.php" class="btn btn-dark">Más información</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="image/doc.jpg" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5 class="card-title">Auxiliar de Medicina</h5>
                        <p class="card-text">Forma parte del equipo de salud y contribuye al bienestar de la comunidad
                            universitaria.</p>
                        <a href="enviarsolicitud.php" class="btn btn-dark">Más información</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="image/secr3.jpeg" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5 class="card-title">Auxiliar de Secretaría</h5>
                        <p class="card-text">Apoya en la gestión administrativa y en la organización de documentos
                            institucionales.</p>
                        <a href="enviarsolicitud.php" class="btn btn-dark">Más información</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <div class="card">
                    <img src="image/jardine.jpg" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5 class="card-title">Mantenimiento de Areas Verdes </h5>
                        <p class="card-text">Ayuda con las áreas verdes de la universidad, dando mantenimiento.</p><br>
                        <a href="enviarsolicitud.php" class="btn btn-dark">Más información</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="image/depo.jpg" class="card-img-top" alt="Imagen de tarjeta 5">
                    <div class="card-body">
                        <h5 class="card-title">Clubes Deportivos</h5>
                        <p class="card-text">Únete a nuestros equipos de Softbol, Fútbol, Béisbol, Básquetbol, Voleibol
                            tanto en categorías femeninas como masculinas.</p>
                        <a href="enviarsolicitud.php" class="btn btn-dark">Más información</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="image/cultu.jpg" class="card-img-top" alt="Imagen de tarjeta 5">
                    <div class="card-body">
                        <h5 class="card-title">Clubes Culturales</h5>
                        <p class="card-text">Forma parte de Danza, Teatro, Canto, Rondalla, Banda de Guerra, Dibujo y
                            deja fluir tu creatividad.</p>
                        <a href="enviarsolicitud.php" class="btn btn-dark">Más información</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-start p-4" style="background-color: rgba(0, 0, 0, 0.05);">
        <footer class="text-lg-start bg-body-tertiary text-muted">
            <!-- Section: Links -->
            <section class="">
                <div class="container text-md-start mt-5">
                    <!-- Grid row -->
                    <div class="row mt-3">
                        <!-- Grid column -->
                        <div class="col-12 mb-4">
                            <!-- University Information -->
                            <h6 class="text-uppercase fw-bold mb-4">Universidad Tecnológica de Coahuila</h6>
                            <p class="mb-2"><strong>Dirección:</strong> Av. Industria Metalúrgica #2001, Parque
                                Industrial Ramos Arizpe, Coahuila C.P. 25900</p>
                            <p class="mb-2"><strong>Teléfono:</strong> (844) 288-38-00</p>
                            <p class="mb-2"><strong>Horario de Atención en Caja:</strong> De 08:30 a 16:30 hrs</p>
                            <p class="mb-2"><strong>Horario de Atención en Servicios Escolares:</strong> De 08:30 a
                                17:00 hrs</p>
                            <p class="mb-2"><a href="#" class="text-muted">Aviso de Privacidad</a></p>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Section: Links -->

            <!-- Copyright -->
            <div class="text-center p-4">
                Copyright © 2025 UTC. Todos los derechos reservados.
            </div>
            <!-- Copyright -->
        </footer>
    </div>
    <!-- Footer -->

</body>

</html>