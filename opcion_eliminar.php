<?php
require 'db_conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['type'])) {
    $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
    $type = $_POST['type'];

    if (!$id) {
        die("ID inválido.");
    }

    // Validar el tipo de tabla para evitar SQL Injection
    $valid_types = [
        'usuario' => 'usuarios',
        'servicio' => 'servicios_sociales'
    ];

    if (!array_key_exists($type, $valid_types)) {
        die("Tipo inválido.");
    }

    $table = $valid_types[$type];

    try {
        $cnnPDO->beginTransaction();
    
        // Eliminar asignaciones relacionadas
        if ($type === 'usuario') {
            $stmt_rel = $cnnPDO->prepare("DELETE FROM asignaciones_servicios WHERE usuario_id = :id");
        } elseif ($type === 'servicio') {
            $stmt_rel = $cnnPDO->prepare("DELETE FROM asignaciones_servicios WHERE servicio_id = :id");
        }

        $stmt_rel->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt_rel->execute();
    
        // Ahora eliminar el usuario o servicio
        $stmt = $cnnPDO->prepare("DELETE FROM $table WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    
        $cnnPDO->commit();
        header("Location: " . ($type === 'usuario' ? 'candidatos.php' : 'servicios_sociales.php'));
        exit();
    } catch (PDOException $e) {
        $cnnPDO->rollBack();
        die("Error: " . $e->getMessage());
    }
} else {
    die("Error: Datos incompletos.");
}
?>

