<?php
header('Content-Type: application/json');

// Incluir el archivo de conexión
include "conexion_be.php";

try {
    // Obtener el ID del evento desde la solicitud
    $data = json_decode(file_get_contents('php://input'), true);
    if (!isset($data['id'])) {
        throw new Exception("ID del evento no proporcionado");
    }

    $id_evento = $data['id'];

    // Preparar la consulta para eliminar el evento
    $stmt = $conexion->prepare("DELETE FROM eventos WHERE ID_EVENTO = ?");
    if (!$stmt) {
        throw new Exception("Error preparando la consulta: " . $conexion->error);
    }

    $stmt->bind_param("i", $id_evento);
    $stmt->execute();

    // Verificar si se eliminó correctamente
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        throw new Exception("No se encontró ningún evento con el ID proporcionado");
    }

    $stmt->close();
} catch (Exception $e) {
    // Devolver un mensaje de error en formato JSON
    http_response_code(400); // Código de error HTTP
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

// Cerrar la conexión
if (isset($conexion) && $conexion instanceof mysqli) {
    $conexion->close();
}
?>