<?php
$host = "localhost";
$dbname = "conectando_universidades";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error en la conexión: " . $e->getMessage());
}

// Verificar si se enviaron los datos por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $contrasena = $_POST['contrasena'];

    try {
        // Obtener la contraseña encriptada del usuario
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE nombre = :nombre");
        $stmt->bindParam(":nombre", $nombre, PDO::PARAM_STR);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verificar si el usuario existe y la contraseña es correcta
        if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
            echo "<h1>Bienvenido, " . htmlspecialchars($usuario['nombre']) . "</h1>";
            echo "<table border='1'>";
            echo "<tr><th>Edad</th><td>" . htmlspecialchars($usuario['edad']) . "</td></tr>";
            echo "<tr><th>Sexo</th><td>" . htmlspecialchars($usuario['sexo']) . "</td></tr>";
            echo "<tr><th>Dirección</th><td>" . htmlspecialchars($usuario['calle']) . " #" . htmlspecialchars($usuario['numero']) . ", " . htmlspecialchars($usuario['colonia']) . ", " . htmlspecialchars($usuario['codigo_postal']) . ", " . htmlspecialchars($usuario['ciudad']) . "</td></tr>";
            echo "<tr><th>Escuela</th><td>" . htmlspecialchars($usuario['nombre_escuela']) . "</td></tr>";
            echo "<tr><th>Carrera</th><td>" . htmlspecialchars($usuario['carrera']) . "</td></tr>";
            echo "<tr><th>Grado</th><td>" . htmlspecialchars($usuario['grado']) . "</td></tr>";
            echo "<tr><th>Servicio Social</th><td>" . htmlspecialchars($usuario['servicio_social']) . "</td></tr>";
            echo "<tr><th>Horas a liberar</th><td>" . htmlspecialchars($usuario['horas_servicio']) . "</td></tr>";
            echo "<tr><th>Fecha de Registro</th><td>" . htmlspecialchars($usuario['fecha_registro']) . "</td></tr>";
            echo "</table>";
        } else {
            echo "No se encontró la solicitud o la contraseña es incorrecta.";
        }
    } catch (PDOException $e) {
        die("Error en la consulta: " . $e->getMessage());
    }
} else {
    echo "Acceso no permitido.";
}
?>
<br>
<button onclick="location.href='index.php'">Volver al inicio</button>
