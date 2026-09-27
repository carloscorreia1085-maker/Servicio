<?php
// Requerimos el archivo de conexión a la base de datos
require_once 'conexion_be.php';

// Verificamos que se haya enviado un ID de tipo de actividad
if (!isset($_GET['tipo_id']) || !is_numeric($_GET['tipo_id'])) {
    // Si no se envía un ID válido, devolvemos un error
    http_response_code(400); // Bad Request
    echo json_encode(['error' => 'ID de tipo no válido.']);
    exit;
}

$tipo_id = (int)$_GET['tipo_id'];
$actividades = [];

try {
    // Preparamos la consulta para evitar inyección SQL
    // CORRECCIÓN: El nombre de la tabla es "actividad", no "actividades"
    // Y el campo es ID_TIPO_ACTIVIDAD, no ID_TIPO
    $stmt = $conexion->prepare(
        "SELECT ID_ACTIVIDAD, NOMBRE_ACTIVIDAD 
         FROM actividad 
         WHERE ID_TIPO_ACTIVIDAD = ? 
         ORDER BY NOMBRE_ACTIVIDAD ASC"
    );
    // Vinculamos el parámetro (el ID del tipo)
    $stmt->bind_param("i", $tipo_id);
    
    // Ejecutamos la consulta
    $stmt->execute();
    
    // Obtenemos los resultados
    $resultado = $stmt->get_result();
    
    // Guardamos cada fila en nuestro array de actividades
    while ($fila = $resultado->fetch_assoc()) {
        $actividades[] = $fila;
    }
    
    // Cerramos la sentencia
    $stmt->close();
    
} catch (Exception $e) {
    // En caso de un error en la base de datos
    http_response_code(500); // Internal Server Error
    // Guardamos el error para depuración, no lo mostramos al usuario final por seguridad
    error_log("Error en get_actividades.php: " . $e->getMessage());
    echo json_encode(['error' => 'Ocurrió un error al consultar las actividades.']);
    exit;
}

// Establecemos la cabecera para indicar que la respuesta es JSON
header('Content-Type: application/json');

// Devolvemos el array de actividades codificado en formato JSON
echo json_encode($actividades);