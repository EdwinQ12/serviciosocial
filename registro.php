<?php
$host = "localhost";
$dbname = "conectando_universidades";
$user = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (
            empty($_POST['nombre']) || empty($_POST['correo']) || empty($_POST['edad']) || 
            empty($_POST['sexo']) || empty($_POST['calle']) || empty($_POST['numero']) || 
            empty($_POST['colonia']) || empty($_POST['codigo_postal']) || 
            empty($_POST['nombre_escuela']) || empty($_POST['semestre']) || 
            empty($_POST['horas_servicio']) || empty($_POST['contrasena']) ||
            empty($_POST['servicio_social'])
        ) {
            echo "<script>alert('Error: Todos los campos son obligatorios.');</script>";
        } else {
            $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];
            $edad = $_POST['edad'];
            $sexo = $_POST['sexo'];
            $calle = $_POST['calle'];
            $numero = $_POST['numero'];
            $colonia = $_POST['colonia'];
            $codigo_postal = $_POST['codigo_postal'];
            $nombre_escuela = $_POST['nombre_escuela'];
            $semestre = $_POST['semestre'];
            $horas_servicio = $_POST['horas_servicio'];
            $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
            $servicio_social = $_POST['servicio_social'];
            $deporte = null;
            $actividad_cultural = null;

            // Validaciones de acuerdo al servicio seleccionado
if ($servicio_social == "club deportivo") {
    if (!empty($_POST['deporte'])) {
        $deporte = htmlspecialchars(trim($_POST['deporte']));
    } else {
        $error = "Error: Debes elegir un deporte.";
    }
}

if ($servicio_social == "club cultural") {
    if (!empty($_POST['actividad_cultural'])) {
        $actividad_cultural = htmlspecialchars(trim($_POST['actividad_cultural']));
    } else {
        $error = "Error: Debes elegir una actividad cultural.";
    }
}

            $sql = "INSERT INTO candidatos (nombre, correo, edad, sexo, calle, numero, colonia, codigo_postal, nombre_escuela, semestre, horas_servicio, contrasena, servicio_social, deporte, actividad_cultural) 
                    VALUES (:nombre, :correo, :edad, :sexo, :calle, :numero, :colonia, :codigo_postal, :nombre_escuela, :semestre, :horas_servicio, :contrasena, :servicio_social, :deporte, :actividad_cultural)";
            $stmt = $conn->prepare($sql);
            $stmt->execute(compact('nombre', 'correo', 'edad', 'sexo', 'calle', 'numero', 'colonia', 'codigo_postal', 'nombre_escuela', 'semestre', 'horas_servicio', 'contrasena', 'servicio_social', 'deporte', 'actividad_cultural'));

            $asunto = "Registro Exitoso - Conectando Universidades";
            $mensaje = "<html><body style='font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;'>";
            $mensaje .= "<h2 style='color: #028e3d;'>¡Registro Exitoso!</h2>";
            $mensaje .= "<p>Hola <strong>$nombre</strong>,</p>";
            $mensaje .= "<p>Te has registrado exitosamente en Conectando Universidades. Estos son los datos de tu cuenta:</p>";
            $mensaje .= "<ul><li><strong>Correo:</strong> $correo</li>";
            $mensaje .= "<li><strong>Edad:</strong> $edad</li>";
            $mensaje .= "<li><strong>Escuela:</strong> $nombre_escuela</li>";
            $mensaje .= "<li><strong>Semestre:</strong> $semestre</li>";
            $mensaje .= "<li><strong>Servicio Social:</strong> $servicio_social</li>";
            if ($deporte) $mensaje .= "<li><strong>Deporte:</strong> $deporte</li>";
            if ($actividad_cultural) $mensaje .= "<li><strong>Actividad Cultural:</strong> $actividad_cultural</li>";
            $mensaje .= "</ul><p style='color: #028e3d;'>Si tienes alguna duda, no dudes en contactarnos.</p></body></html>";
            
            $cabeceras = "MIME-Version: 1.0" . "\r\n";
            $cabeceras .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $cabeceras .= "From: no-reply@tusitio.com";
            mail($correo, $asunto, $mensaje, $cabeceras);

            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Registro Exitoso',
                        text: 'Te hemos enviado tu información a tu correo.',
                        icon: 'success',
                        confirmButtonColor: '#028e3b',
                        confirmButtonText: 'Aceptar'
                    }).then(() => {
                        setTimeout(() => { window.location.href = 'principal.php'; }, 3000);
                    });
                });
            </script>";
        }
    }
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Conectando Universidades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
    body {
        background-image: url('https://universidadesdemexico.mx/logos/original/logo-universidad-tecnologica-de-coahuila.webp');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        height: 100vh;
        font-family: 'Arial', sans-serif;
    }

    .container{
        position: relative;
        z-index: 1;
        max-width: 800px;
        /* Aumentamos el ancho máximo */
        margin: auto;
        padding: 50px;
        background-color: rgba(255, 255, 255, 0.9);
        /* Fondo blanco semitransparente */
        border-radius: 8px;
        margin-top: 80px;
    }

    h2 {
        color: #028e3b;
        text-align: center;
        font-family: 'Roboto', sans-serif;
        font-weight: 600;
        /* Aumentando el grosor de la fuente */
    }

    .form-label {
        color: #028e3b;
        font-family: 'Roboto', sans-serif;
        font-weight: 600;
        /* Aumentando el grosor de la fuente */
    }

    .form-control,
    .form-select {
        border-radius: 5px;
        border: 1px solid #028e3b;
        font-family: 'Roboto', sans-serif;
        font-weight: 500;
        /* Aumentando el grosor de la fuente */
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

    .d-flex{
        gap: 5px;
    }
    </style>
    <script>
    function mostrarOpciones() {
        var servicioSocial = document.getElementById('servicio_social').value;
        var opcionesClub = document.getElementById('opciones_club');
        var clubDeportivo = document.getElementById('club_deportivo');
        var clubCultural = document.getElementById('club_cultural');

        // Primero ocultar todas las opciones
        opcionesClub.style.display = 'none';
        clubDeportivo.style.display = 'none';
        clubCultural.style.display = 'none';

        // Mostrar las opciones correspondientes
        if (servicioSocial === "club deportivo") {
            opcionesClub.style.display = 'block';
            clubDeportivo.style.display = 'block';
        } else if (servicioSocial === "club cultural") {
            opcionesClub.style.display = 'block';
            clubCultural.style.display = 'block';
        }
    }
    </script>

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
    <div class="container ">
        <h2 class="text-center">Conectando Universidades-Registro</h2>
        <br>

        <?php if (isset($error)) : ?>
        <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '<?php echo $error; ?>'
        });
        </script>
        <?php endif; ?>

        <?php if (isset($mensaje)) : ?>
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Registro Exitoso',
            text: '<?php echo $mensaje; ?>'
        });
        </script>
        <?php endif; ?>



        <form method="POST" action="registro.php">
            <h4 class="mb-3">Información Personal</h4>
            <div class="mb-3">
                <label class="form-label">Nombre Completo:</label>
                <input type="text" class="form-control" name="nombre" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Correo Electrónico:</label>
                <input type="email" class="form-control" name="correo" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Edad:</label>
                <input type="number" class="form-control" name="edad" required min="18" max="100">
            </div>

            <div class="mb-3">
                <label class="form-label">Sexo:</label>
                <select class="form-select" name="sexo" required>
                    <option value="">Selecciona una opción</option>
                    <option value="Masculino">Masculino</option>
                    <option value="Femenino">Femenino</option>
                </select>
            </div>

            <h4 class="mb-3">Información Domiciliaria</h4>
            <div class="mb-3">
                <label class="form-label">Calle:</label>
                <input type="text" class="form-control" name="calle" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Número:</label>
                <input type="text" class="form-control" name="numero" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Colonia:</label>
                <input type="text" class="form-control" name="colonia" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Código Postal:</label>
                <input type="text" class="form-control" name="codigo_postal" required>
            </div>

            <h4 class="mb-3">Información Académica</h4>
            <div class="mb-3">
                <label class="form-label">Nombre de Escuela:</label>
                <input type="text" class="form-control" name="nombre_escuela" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Semestre:</label>
                <input type="number" class="form-control" name="semestre" required min="1" max="10">
            </div>

            <select class="form-select" name="servicio_social" id="servicio_social" required
                onchange="mostrarOpciones()">

                <option value="">Servicio social de interés</option>
                <option value="auxiliar de psicologia">Auxiliar de Psicología</option>
                <option value="auxiliar de medicina">Auxiliar de Medicina</option>
                <option value="jardineria">Jardinería</option>
                <option value="auxiliar de secretaria">Auxiliar de Secretaría</option>
                <option value="club deportivo">Club Deportivo</option>
                <option value="club cultural">Club Cultural</option>
            </select>


            <div id="opciones_club" style="display:none;">

                <div id="club_deportivo" style="display:none;">
                    <label class="form-label">Elige el Deporte:</label>
                    <select class="form-select" name="deporte">
                        <option value="futbol">Fútbol</option>
                        <option value="basquetbol">Básquetbol</option>
                        <option value="volibol">Vóleibol</option>
                        <option value="porristas">Porristas</option>
                        <option value="beisbol">Béisbol</option>
                        <option value="tochito">Tochito</option>
                        <option value="softbol">Sóftbol</option>
                        <option value="futbol_americano">Fútbol Americano</option>
                        <option value="taekwondo">Taekwondo</option>
                    </select>
                </div>


                <div id="club_cultural" style="display:none;">

                    <label class="form-label">Elige la Actividad Cultural:</label>
                    <select class="form-select" name="actividad_cultural">
                        <option value="danza">Danza</option>
                        <option value="teatro">Teatro</option>
                        <option value="canto">Canto</option>
                        <option value="rondalla">Rondalla</option>
                        <option value="banda_de_guerra">Banda de Guerra</option>
                        <option value="dibujo">Dibujo</option>
                    </select>
                </div>
            </div>


            <div class="mb-3">
                <label class="form-label">Horas de Servicio:</label>
                <input type="number" class="form-control" name="horas_servicio" required min="1">
            </div>

            <h4 class="mb-3">Credenciales de Acceso</h4>
            <div class="mb-3">
                <label class="form-label">Contraseña:</label>
                <input type="password" class="form-control" name="contrasena" required minlength="6">
            </div>

            <button type="submit" class="btn btn-primary w-100">Registrar</button>
        </form>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const actividadesCulturales = document.getElementById("actividadesCulturales");
        const deportes = document.getElementById("deportes");
        const resultado = document.getElementById("resultado");

        function actualizarResultado() {
            let actividades = [];

            if (actividadesCulturales.checked) {
                actividades.push("Actividades Culturales");
            }
            if (deportes.checked) {
                actividades.push("Deportes");
            }

            resultado.textContent = actividades.length > 0 ? actividades.join(", ") : "";
        }

        actividadesCulturales.addEventListener("change", actualizarResultado);
        deportes.addEventListener("change", actualizarResultado);
    });
    </script>
</body>

</body>

</html>