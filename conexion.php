<?php
session_start();
require 'db_conexion.php';

if (isset($_POST['nombre'], $_POST['correo'], $_POST['nombre_escuela'], $_POST['semestre'], $_POST['servicio_social'], $_POST['actividad_cultural'], $_POST['motivo'])) {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $nombre_escuela = $_POST['nombre_escuela'];
    $semestre = $_POST['semestre'];
    $servicio_social = $_POST['servicio_social'];
    $actividad_cultural = $_POST['actividad_cultural'];
    $motivo = $_POST['motivo'];

    try {

        $sql = "INSERT INTO solicitud (nombre, correo, nombre_escuela, semestre, servicio_social, actividad_cultural, motivo) 
                VALUES (:nombre, :correo, :nombre_escuela, :semestre, :servicio_social, :actividad_cultural, :motivo)";
        
        // Preparar y ejecutar la consulta
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':nombre_escuela', $nombre_escuela);
        $stmt->bindParam(':semestre', $semestre, PDO::PARAM_INT);
        $stmt->bindParam(':servicio_social', $servicio_social);
        $stmt->bindParam(':actividad_cultural', $actividad_cultural);
        $stmt->bindParam(':motivo', $motivo);
        
        // Ejecutar la consulta
        $stmt->execute();

        // Enviar correo de confirmación
        $mensaje = "
        <html>
        <head>
            <title>Solicitud enviada - Conectando Universidades</title>
            <style>
                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    background-color: #f8f9fa;
                    padding: 40px;
                }
                table {
                    background-color: #ffffff;
                    margin: 0 auto;
                    padding: 20px;
                    border-radius: 8px;
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                    width: 100%;
                    max-width: 600px;
                    text-align: center;
                }
                h1 {
                    background-color: #343a40;
                    color: #ffffff;
                    padding: 15px;
                    font-size: 24px;
                    border-radius: 8px 8px 0 0;
                }
                p {
                    font-size: 16px;
                    margin: 10px 0;
                }
            </style>
        </head>
        <body>
            <h1>Solicitud Recibida</h1>
            <table>
                <tr>
                    <td><strong>Nombre:</strong> $nombre</td>
                </tr>
                <tr>
                    <td><strong>Correo:</strong> $correo</td>
                </tr>
                <tr>
                    <td><strong>Escuela:</strong> $nombre_escuela</td>
                </tr>
                <tr>
                    <td><strong>Semestre:</strong> $semestre</td>
                </tr>
                <tr>
                    <td><strong>Servicio Social:</strong> $servicio_social</td>
                </tr>
                <tr>
                    <td><strong>Actividad Cultural:</strong> $actividad_cultural</td>
                </tr>
                <tr>
                    <td><strong>Motivo:</strong> $motivo</td>
                </tr>
            </table>
        </body>
        </html>
        ";

        // Configuración del correo
        $asunto = "Solicitud enviada - Conectando Universidades";
        $destinatario = "conectandouniversidades@gmail.com"; // Cambia por el correo del destinatario

        // Cabeceras para el envío de correo HTML
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: conectandouniversidades@gmail.com" . "\r\n";

        // Enviar el correo
        if (mail($destinatario, $asunto, $mensaje, $headers)) {
            echo "Solicitud enviada correctamente.";
        } else {
            echo "Error al enviar el correo.";
        }

    } catch (PDOException $e) {
        echo "Error al insertar los datos: " . $e->getMessage();
    }
}
?>
