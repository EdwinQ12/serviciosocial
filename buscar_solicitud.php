<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Buscar Solicitud</title>
</head>
<body>
    <h1>Buscar Solicitud</h1>
    <form action="versolicitud.php" method="POST">
        <label for="nombre">Nombre Completo:</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="contrasena">Contraseña:</label>
        <input type="password" id="contrasena" name="contrasena" required>

        <button type="submit">Consultar</button>
    </form>
</body>
</html>

