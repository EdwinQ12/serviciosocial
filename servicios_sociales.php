<?php
require 'db_conexion.php';
session_start();
$nombre = $_SESSION['admin_nombre'];

$success_message = '';
$error_message = '';

$servicios_sociales = [];
try {
    // Realizar la consulta para obtener los servicios sociales
    $sql = $cnnPDO->query("SELECT id, nombre, descripcion FROM servicios_sociales");
    $servicios_sociales = $sql->fetchAll(PDO::FETCH_ASSOC); // Aquí es donde se almacenan los datos
} catch (PDOException $e) {
    $error_message = 'Error al obtener los servicios sociales: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Servicios Sociales</title>
    <style>
    body {
        background-image: url('images/logo.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        height: 100vh;
        font-family: 'Arial', sans-serif;
        color:rgb(0, 0, 0);
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        padding: 20px;
    }
    .card {
        background-color: white;
        border-radius: 10px;
        padding: 15px;
        width: 300px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        text-align: center;
    }
    .card h3 {
        margin: 10px 0;
        color: #0275d8;
    }
    .card p {
        margin: 5px 0;
        color: #555;
    }
    .btn {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 5px;
        margin-top: 10px;
        text-decoration: none;
        font-weight: bold;
    }
    .btn-eliminar {
        background-color: #e63946;
        color: white;
        border: none;
        padding: 8px 12px;
        cursor: pointer;
        border-radius: 5px;
    }
    .btn-eliminar:hover {
        background-color: #c53030;
    }
    .btn-editar {
        background-color: #f0ad4e;
        color: white;
    }
    .btn-editar:hover {
        background-color: #d8963b;
    }
    .estilo_nav {
        background-color: #028e3b; 
        color: white;
        border-radius: 0 0 10px 10px; 
        padding: 10px;
        width: 100%;
        text-align: center;
    }
    h1 {
        color:rgb(0, 0, 0);
        font-family: 'Roboto', sans-serif;
        font-weight: 600;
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

<h1>Lista de Servicios Sociales</h1>
<div class="container">
    <?php if (count($servicios_sociales) > 0): ?>
        <?php foreach ($servicios_sociales as $servicio): ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($servicio['nombre']); ?></h3>
                <p><?php echo htmlspecialchars($servicio['descripcion']); ?></p>
                <form action="opcion_eliminar.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $servicio['id']; ?>">
                    <input type="hidden" name="type" value="servicio"> <!-- Agregado -->
                    <button type="submit" class="btn btn-eliminar" onclick="return confirm('¿Estás seguro de que deseas eliminar este Servicio Social?');">
                        Eliminar
                    </button>
                </form>

                <br>
                <a href="opcion_editar.php?id=<?php echo $servicio['id']; ?>&type=servicio" class="btn btn-editar">
                    Editar
                </a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No se encontraron servicios sociales registrados.</p>
    <?php endif; ?>
</div>

</body>
</html>
