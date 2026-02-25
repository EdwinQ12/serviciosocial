<?php
session_start();
require 'db_conexion.php';
$nombre = $_SESSION['admin_nombre'];

// Obtener los servicios disponibles
$sql_servicios = "SELECT IDarea, nomarea FROM areaservicio";  
$stmt = $cnnPDO->prepare($sql_servicios);
$stmt->execute();
$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);

$alerta = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $servicio_id = $_POST['servicio_id'];
    $correo = $_POST['candidatos'] ?? null;


    if (!empty($servicio_id) && !empty($correo)) {
        // Obtener ID y correo del usuario
        $sql_usuario = "SELECT id, correo FROM candidatos WHERE correo = ?";
        $stmt = $cnnPDO->prepare($sql_usuario);
        $stmt->execute([$correo]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Obtener el nombre del servicio
        $sql_servicio = "SELECT nomarea FROM areaservicio WHERE IDarea = ?";
        $stmt = $cnnPDO->prepare($sql_servicio);
        $stmt->execute([$servicio_id]);
        $servicio = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && $servicio) {
            $usuario_id = $usuario['id'];
            $usuario_correo = $usuario['correo'];
            $nombre_servicio = $servicio['nomarea'];

            // Insertar sin especificar el ID (se genera automáticamente)
            $sql_asignar = "INSERT INTO asignaciones_servicios (usuario_id, servicio_id, usuario_correo, nombre_servicio, fecha_asignacion) 
                            VALUES (:usuario_id, :servicio_id, :usuario_correo, :nombre_servicio, NOW())";
            $stmt = $cnnPDO->prepare($sql_asignar);
            $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
            $stmt->bindParam(':servicio_id', $servicio_id, PDO::PARAM_INT);
            $stmt->bindParam(':usuario_correo', $usuario_correo, PDO::PARAM_STR);
            $stmt->bindParam(':nombre_servicio', $nombre_servicio, PDO::PARAM_STR);

            if ($stmt->execute()) {
                $alerta = "<div class='alert success'>Asignación guardada correctamente.</div>";
            } else {
                $alerta = "<div class='alert error'>Error al guardar la asignación.</div>";
            }
        } else {
            $alerta = "<div class='alert error'>Error: Usuario o servicio no encontrado.</div>";
        }
    } else {
        $alerta = "<div class='alert error'>Por favor, completa todos los campos.</div>";
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignación de Servicios Sociales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #f4f7f6;
        }
        .container {
            max-width: 600px;
            margin-top: 50px;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .alert {
            display: none;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success px-3">
        <div class="container-fluid">
            <a class="navbar-brand" href="principal_admin.php">Inicio Administrador</a>
            <span class="navbar-text text-white">Administrador: <?php echo htmlspecialchars($nombre); ?></span>
            <div class="dropdown">
                <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">Opciones</button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="logout_admin.php">Cerrar Sesión</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2 class="text-center text-success">Asignar Servicio Social</h2>
        <?php if (!empty($alerta)) { echo $alerta; } ?>
        <form method="POST">
            <div class="mb-3">
                <label for="servicio_id" class="form-label">Seleccione el Servicio Social:</label>
                <select class="form-select" name="servicio_id" id="servicio_id" required>
                    <option value="">Seleccione una opción</option>
                    <option value="auxiliar de psicologia">Auxiliar de Psicología</option>
                    <option value="auxiliar de medicina">Auxiliar de Medicina</option>
                    <option value="jardineria">Jardinería</option>
                    <option value="auxiliar de secretaria">Auxiliar de Secretaría</option>
                    <option value="club deportivo">Club Deportivo</option>
                    <option value="club cultural">Club Cultural</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="candidatos" class="form-label">Correo del Usuario:</label>
                <input type="email" class="form-control" id="candidatos" name="candidatos" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Asignar Servicio</button>
        </form>
    </div>

    <script>
        window.onload = function() {
            const alerta = document.querySelector('.alert');
            if (alerta) {
                alerta.style.display = 'block';
                setTimeout(() => {
                    alerta.style.opacity = '0';
                }, 3000);
            }
        };
    </script>
</body>
</html>
