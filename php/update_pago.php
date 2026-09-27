<?php
include "conexion_be.php"; // Asegúrate de que este archivo contenga la conexión a la base de datos
header('Content-Type: application/json');

try {
    // Obtener los datos enviados desde el frontend
    $data = json_decode(file_get_contents('php://input'), true);
    $idUsuarioActividad = $data['id_usuario_actividad'] ?? null;
    $pago = $data['pago'] ?? null;

    // Validar que los datos sean correctos
    if (!is_numeric($idUsuarioActividad) || !in_array($pago, [0, 1])) {
        throw new Exception("Datos inválidos");
    }

    // Preparar la consulta SQL para actualizar el campo PAGO
    $stmt = $conexion->prepare("UPDATE usuario_actividad SET PAGO = ? WHERE ID_USUARIO_ACTIVIDAD = ?");
    if (!$stmt) {
        throw new Exception("Error al preparar la consulta: " . $conexion->error);
        
    }

    // Enlazar los parámetros y ejecutar la consulta
    $stmt->bind_param("ii", $pago, $idUsuarioActividad);
    $stmt->execute();
    $PAGOS["PAGO"] = $pago;
    $PAGOS["ID_USUARIO_ACTIVIDAD"] = $idUsuarioActividad;
    // Verificar si se actualizó algún registro
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        throw new Exception("No se pudo actualizar el pago");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>