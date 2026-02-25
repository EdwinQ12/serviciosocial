<?php
require 'db_conexion.php'; // Asegúrate de que este archivo establece la conexión y define $conn
session_start();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Conectando Universidades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="style_registro.css">

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <ul class="nav nav-pills">
                <li class="nav-item">
                    <br>
                    <a href="principal.php" class="btn btn-primary">Regresar</a>
                    <a href="inicio_sesion.php" class="btn btn-primary ms-3">Iniciar sesión</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="text-center">Conectando Universidades-Registro</h2>
        <br>
        <form method="POST" action="form_registro.php">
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
                <label class="form-label">Ciudad:</label>
                <input type="text" class="form-control" name="ciudad" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Estado:</label>
                <input type="text" class="form-control" name="estado" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Teléfono:</label>
                <input type="tel" class="form-control" name="telefono" required>
            </div>

            <h4 class="mb-3">Información Académica</h4>
            <div class="mb-3">
                <label class="form-label">Carrera:</label>
                <input type="text" class="form-control" name="carrera" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Semestre:</label>
                <input type="number" class="form-control" name="semestre" required min="1" max="10">
            </div>

            <div class="mb-3">
                <label class="form-label">Servicio Social:</label>
                <select class="form-select" name="servicio_social" id="servicio_social" required onchange="mostrarOpciones()">
                    <option value="">Selecciona una opción</option>
                    <option value="auxiliar de psicologia">Auxiliar de Psicología</option>
                    <option value="auxiliar de medicina">Auxiliar de Medicina</option>
                    <option value="jardineria">Jardinería</option>
                    <option value="auxiliar de secretaria">Auxiliar de Secretaría</option>
                    <option value="club deportivo">Club Deportivo</option>
                    <option value="club cultural">Club Cultural</option>
                </select>
            </div>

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
                <input type="password" class="form-control" name="password" required minlength="6">
            </div>

            <button type="submit" class="btn btn-primary w-100">Registrar</button>
        </form>

    </div>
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
            // Mostrar notificación si se redirige con tipo y mensaje desde el servidor
        <?php if (!empty($tipo) && !empty($mensaje)): ?>
            toastr.<?= $tipo ?>("<?= $mensaje ?>");
        <?php endif; ?>
    </script>
</body>
</html>
