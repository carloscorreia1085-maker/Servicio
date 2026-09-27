<?php
header('Content-Type: application/json');

// Configuración de la base de datos
include "conexion_be.php";
try {
    // 1. Validar método HTTP
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido', 405);
    }

    // 2. Obtener y validar JSON
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('JSON inválido', 400);
    }

    // 3. Validar campos obligatorios
    if (empty($data['title']) || !is_string($data['title'])) {
        throw new Exception('El NOMBRE_EVENTO es requerido (máx. 100 caracteres)', 400);
    }

    if (empty($data['start']) || !is_string($data['start'])) {
        throw new Exception('La FECHA_EVENTO es requerida', 400);
    }

    // 4. Sanitizar y formatear datos
    $nombreEvento = substr(trim($data['title']), 0, 100);
    $fechaEvento = date('Y-m-d', strtotime($data['start']));
    $colorEvento = !empty($data['color']) ? $data['color'] : '#2196F3'; // Color por defecto

    // Validar formato de fecha
    if (!DateTime::createFromFormat('Y-m-d', $fechaEvento)) {
        throw new Exception('Formato de fecha inválido para FECHA_EVENTO', 400);
    }

    // Validar formato de color (hexadecimal)
    if (!preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $colorEvento)) {
        $colorEvento = '#2196F3'; // Color por defecto si no es válido
    }

    // 5. Verificar conexión
    if ($conexion->connect_error) {
        throw new Exception('Error de conexión a la BD', 500);
    }

    // 6. Preparar query con el campo de color
    $stmt = $conexion->prepare("INSERT INTO eventos (NOMBRE_EVENTO, FECHA_EVENTO, COLOR_EVENTO) VALUES (?, ?, ?)");
    
    if (!$stmt) {
        throw new Exception('Error al preparar la consulta: ' . $conexion->error, 500);
    }

    $stmt->bind_param("sss", $nombreEvento, $fechaEvento, $colorEvento);
    
    if (!$stmt->execute()) {
        throw new Exception('Error al guardar el evento: ' . $stmt->error, 500);
    }

    // 7. Respuesta JSON
    echo json_encode([
        'success' => true,
        'id' => $stmt->insert_id,
        'event' => [
            'ID_EVENTO' => $stmt->insert_id,
            'NOMBRE_EVENTO' => $nombreEvento,
            'FECHA_EVENTO' => $fechaEvento,
            'COLOR_EVENTO' => $colorEvento
        ]
    ]);

} catch (Exception $e) {
    // 8. Manejo de errores
    http_response_code($e->getCode() >= 400 && $e->getCode() < 600 ? $e->getCode() : 500);
    
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'code' => $e->getCode()
    ]);
    
} finally {
    // 9. Cerrar conexiones
    if (isset($stmt)) $stmt->close();
    if (isset($conexion)) $conexion->close();
}
?>