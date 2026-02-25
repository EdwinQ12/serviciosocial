<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conectando Universidades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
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

    .d-flex{
        gap:5px;
    }
    </style>
</head>

<body>

    <nav class="navbar custom-navbar fixed-top">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="principal.php">Conectando Universidades</a>
            <div class="d-flex align-items-center">
                <a href="registro.php" class="btn btn-outline-light">Registrar Usuario</a>
                <a href="inicio_sesion.php" class="btn btn-outline-light">Iniciar Sesión</a>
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




    <div class="container text-center mt-5">
        <h1 class="mb-4 text-success">Bienvenido a Conectando Universidades</h1>


        <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="image/utc.jpg" class="d-block w-100" alt="UTC">
                </div>
                <div class="carousel-item">
                    <img src="image/uadec.jpg" class="d-block w-100" alt="UADEC">
                </div>
                <div class="carousel-item">
                    <img src="image/uaan.jpg" class="d-block w-100" alt="UAAAN">
                </div>
                <div class="carousel-item">
                    <img src="image/unid.png" class="d-block w-100" alt="UNID">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <p class="lead mt-4">¿Eres alumno de alguna universidad y deseas hacer tu servicio social en la Universidad
            Tecnológica de Coahuila?</p>
        <p>¡Regístrate ahora!</p>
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
                        <a href="registro.php" class="btn btn-dark">Más información</a>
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
                        <a href="registro.php" class="btn btn-dark">Más información</a>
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
                        <a href="registro.php" class="btn btn-dark">Más información</a>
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
                        <a href="registro.php" class="btn btn-dark">Más información</a>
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
                        <a href="registro.php" class="btn btn-dark">Más información</a>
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
                        <a href="registro.php" class="btn btn-dark">Más información</a>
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