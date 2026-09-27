<?php
include "conexion_be.php";
header('Content-Type: application/json');

// Verificar que el usuario esté autenticado y sea admin
session_start();
if (!isset($_SESSION['ID_USUARIO']) || $_SESSION['Rol'] !== 'ADMIN') {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit();
}

try {
    // Obtener los datos enviados desde el frontend
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    $idUsuarioActividad = $data['id_usuario_actividad'] ?? null;
    $pago = $data['pago'] ?? null;

    // Validar que los datos sean correctos
    if (!is_numeric($idUsuarioActividad) || !in_array($pago, [0, 1])) {
        throw new Exception("Datos inválidos");
    }

    // Preparar la consulta SQL para actualizar el campo PAGO
    $stmt = mysqli_prepare($conexion, "UPDATE usuario_actividad SET PAGO = ? WHERE ID_USUARIO_ACTIVIDAD = ?");
    if (!$stmt) {
        throw new Exception("Error al preparar la consulta: " . mysqli_error($conexion));
    }

    // Enlazar los parámetros y ejecutar la consulta
    mysqli_stmt_bind_param($stmt, "ii", $pago, $idUsuarioActividad);
    mysqli_stmt_execute($stmt);
    
    // Verificar si se actualizó algún registro
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo json_encode(['success' => true]);
    } else {
        throw new Exception("No se pudo actualizar el pago. ID no encontrado o mismo valor.");
    }
    
    mysqli_stmt_close($stmt);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

mysqli_close($conexion);
?>