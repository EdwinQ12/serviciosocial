<?php
session_start();
require 'db_conexion.php';
$nombre = $_SESSION['admin_nombre'];

$success_message = '';
$error_message = '';
$id = $_GET['id'] ?? null;
$type = $_GET['type'] ?? null;

// Verificar parámetros válidos
if (!$id || $type !== 'servicio') {
    die('Parámetros inválidos');
}

$table = 'servicios_sociales';
$nombre_field = 'nombre';
$descripcion_field = 'descripcion';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $nueva_desc = $_POST['descripcion'];

    try {
        // Actualizar el servicio social
        $stmt = $cnnPDO->prepare("UPDATE $table SET $nombre_field = :nombre, $descripcion_field = :descripcion WHERE id = :id");
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $nueva_desc);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        header("Location: servicios_sociales.php");
        exit();            
    } catch (PDOException $e) {
        $error_message = 'Error al actualizar: ' . $e->getMessage();
    }
} else {
    // Obtener los datos del servicio social
    try {
        $stmt = $cnnPDO->prepare("SELECT * FROM $table WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $record = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$record) {
            $error_message = 'Servicio social no encontrado.';
        }
    } catch (PDOException $e) {
        $error_message = 'Error al obtener el registro: ' . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Servicio Social</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        body {
            background-image: url('https://universidadesdemexico.mx/logos/original/logo-universidad-tecnologica-de-coahuila.webp');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .alert-error {
            background-color: #ff4d4d;
            color: white;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn-container {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            font-weight: bold;
        }
        .btn-primary {
            background-color: #28a745;
            color: white;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        .btn:hover {
            opacity: 0.8;
        }
        .estilo_nav {
        background-color: #028e3b; 
        color: white;
        border-radius: 0 0 10px 10px; 
        padding: 10px;
        width: 100%;
        text-align: center;
    }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="estilo_nav">
        <a href="principal_admin.php" style="color: white; text-decoration: none; font-weight: bold;">Página principal</a>
        <span class="navbar-text text-white me-3">
            Nombre de Administrador: <span class="nombre"><?php echo htmlspecialchars($nombre); ?></span>
        </span>
    </nav>
    <div class="container">
        <h1>Editar Servicio Social</h1>
        <?php if ($error_message): ?>
            <div class="alert alert-error"> <?php echo $error_message; ?> </div>
        <?php endif; ?>
        
        <form method="POST">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($record[$nombre_field] ?? ''); ?>" required>
            
            <label for="descripcion">Descripción:</label>
            <input type="text" name="descripcion" id="descripcion" value="<?php echo htmlspecialchars($record[$descripcion_field] ?? ''); ?>" required>
            
            <div class="btn-container">
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                <a href="servicios_sociales.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        $(document).ready(function() {
            <?php if (!empty($success_message)) : ?>
                toastr.success("<?php echo $success_message; ?>");
            <?php endif; ?>

            <?php if (!empty($error_message)) : ?>
                toastr.error("<?php echo $error_message; ?>");
            <?php endif; ?>
        });
    </script>
</body>
</html>
