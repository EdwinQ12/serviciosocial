<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar Solicitud - Conectando Universidades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>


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
            color: #028e3b;
            text-align: center;
            font-family: 'Roboto', sans-serif;
            font-weight: 600;
        }

        .form-label {
            color: #028e3b;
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
<div class="container mt-5">
    <!-- Botón para abrir el modal -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#formModal">
        Solicitar Servicio
    </button>

    <!-- Modal -->
    <div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="formModalLabel">Solicitud de Servicio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="">
                        <h4 class="mb-3">Información Personal</h4>
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo:</label>
                            <input type="text" class="form-control" name="nombre" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correo Electrónico:</label>
                            <input type="email" class="form-control" name="correo" required>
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

                        <select class="form-select" name="servicio_social" id="servicio_social" required onchange="mostrarOpciones()">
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
</div>  <br>

                        <!-- Caja de Comentarios -->
                        <div class="form-group">
                            <label for="motivo">¿Por qué elegirte?</label>
                            <textarea class="form-control" id="motivo" name="motivo" rows="4" placeholder="Explícanos "></textarea>
                        </div>

                        
                        <button type="submit" class="btn btn-primary">Registrar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script>
    $(document).ready(function() {
        // Previene el envío convencional del formulario
        $('#formModal form').on('submit', function(e) {
            e.preventDefault();
            
            // Limpiar posibles mensajes anteriores
            toastr.clear();

            var allFilled = true;
            
            // Validaciones de los campos
            if ($('[name="nombre"]').val().trim() === '') {
                toastr.warning('Nombre es obligatorio.', 'Campo vacío');
                allFilled = false;
            } else if ($('[name="correo"]').val().trim() === '') {
                toastr.warning('Correo es obligatorio.', 'Campo vacío');
                allFilled = false;
            } else if ($('[name="nombre_escuela"]').val().trim() === '') {
                toastr.warning('Nombre de la Institucion es obligatorio.', 'Campo vacío');
                allFilled = false;
            } else if ($('[name="semestre"]').val().trim() === '') {
                toastr.warning('Semestre es obligatorio.', 'Campo vacío');
                allFilled = false;
            } else if ($('[name="servicio_social"]').val().trim() === '') {
                toastr.warning('Servicio Social es obligatorio.', 'Campo vacío');
                allFilled = false;
            }

            // Si todos los campos están completos, se hace la solicitud AJAX
            if (allFilled) {
                $.ajax({
                    type: 'POST',
                    url: 'conexion.php', 
                    data: $(this).serialize(),
                    success: function(response) {
                        // Mostrar mensaje de éxito
                        toastr.success('Solicitud enviada correctamente.', 'Éxito');
                        // Cerrar el modal
                        $('#formModal').modal('hide');
                        // Limpiar el formulario
                        $('#formModal form').trigger('reset');
                    },
                    error: function() {
                        // Mostrar mensaje de error
                        toastr.error('Error al enviar la solicitud.', 'Error');
                    }
                });
            }
        });
    });
</script>


</body>
</html>
