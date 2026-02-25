<?php
require 'db_conexion.php'; // Asegúrate de que este archivo establece la conexión y define $conn
require 'cdn.html'; // Incluir CDN si es necesario
session_start();

$mensaje = "";
$tipo = "";

try {
    // 2. Procesamiento del formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // 2.1 Validación de campos obligatorios
        if (
            empty($_POST['nombre']) || empty($_POST['correo']) || empty($_POST['edad']) || 
            empty($_POST['sexo']) || empty($_POST['calle']) || empty($_POST['numero']) || 
            empty($_POST['colonia']) || empty($_POST['ciudad']) || empty($_POST['estado']) || 
            empty($_POST['telefono']) || empty($_POST['carrera']) || empty($_POST['semestre']) || 
            empty($_POST['password'])
        ) {
            $mensaje = "Error: Todos los campos son obligatorios.";
            $tipo = "danger";
        } else {
            // 2.2 Sanitización de datos
            $nombre = htmlspecialchars(trim($_POST['nombre']));
            $correo = htmlspecialchars(trim($_POST['correo']));
            $edad = intval($_POST['edad']);
            $sexo = htmlspecialchars(trim($_POST['sexo']));
            $calle = htmlspecialchars(trim($_POST['calle']));
            $numero = htmlspecialchars(trim($_POST['numero']));
            $colonia = htmlspecialchars(trim($_POST['colonia']));
            $ciudad = htmlspecialchars(trim($_POST['ciudad']));
            $estado = htmlspecialchars(trim($_POST['estado']));
            $telefono = htmlspecialchars(trim($_POST['telefono']));
            $carrera = htmlspecialchars(trim($_POST['carrera']));
            $semestre = intval($_POST['semestre']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $fecha_registro = date('Y-m-d H:i:s'); // Fecha actual

            // 2.3 Verificación de correo electrónico duplicado
            $checkEmail = $cnnPDO->prepare("SELECT COUNT(*) FROM usuarios WHERE correo = :correo");
            $checkEmail->bindParam(':correo', $correo);
            $checkEmail->execute();

            if ($checkEmail->fetchColumn() > 0) {
                $mensaje = "Error: El correo electrónico ya está registrado.";
                $tipo = "danger";
            } else {
                // 2.4 Preparación de la consulta de inserción
                $sql = "INSERT INTO usuarios 
                        (nombre, correo, edad, sexo, calle, numero, colonia, ciudad, estado, telefono, 
                        carrera, semestre, fecha_registro, password) 
                        VALUES 
                        (:nombre, :correo, :edad, :sexo, :calle, :numero, :colonia, :ciudad, :estado, 
                        :telefono, :carrera, :semestre, :fecha_registro, :password)";

                $stmt = $cnnPDO->prepare($sql);
                $stmt->bindParam(':nombre', $nombre);
                $stmt->bindParam(':correo', $correo);
                $stmt->bindParam(':edad', $edad, PDO::PARAM_INT);
                $stmt->bindParam(':sexo', $sexo);
                $stmt->bindParam(':calle', $calle);
                $stmt->bindParam(':numero', $numero);
                $stmt->bindParam(':colonia', $colonia);
                $stmt->bindParam(':ciudad', $ciudad);
                $stmt->bindParam(':estado', $estado);
                $stmt->bindParam(':telefono', $telefono);
                $stmt->bindParam(':carrera', $carrera);
                $stmt->bindParam(':semestre', $semestre, PDO::PARAM_INT);
                $stmt->bindParam(':fecha_registro', $fecha_registro);
                $stmt->bindParam(':password', $password);

                // 2.5 Ejecución de la consulta de inserción
                if ($stmt->execute()) {
                    $mensaje = "Registro exitoso.";
                    $tipo = "success";
                    exit(); // Finaliza el script si el registro fue exitoso
                } else {
                    $mensaje = "Error al registrar los datos.";
                    $tipo = "danger";
                }
            }
        }
    }
} catch (PDOException $e) {
    $mensaje = "Error en la conexión a la base de datos: " . $e->getMessage();
    $tipo = "danger";
}
?>
