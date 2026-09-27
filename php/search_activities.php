<?php
include "conexion_be.php";
header('Content-Type: application/json');
$searchTerm = $_GET['query'] ?? '';
try {
    $stmt = $conexion->prepare("SELECT 
        ID_ACTIVIDAD,
        NOMBRE_ACTIVIDAD,
        DATE_FORMAT(FECHA_ACTIVIDAD, '%d/%m/%Y %H:%i') AS FECHA_ACTIVIDAD
        FROM actividad 
        WHERE NOMBRE_ACTIVIDAD LIKE ?");
    $search = "%$searchTerm%";
    $stmt->bind_param("s", $search);
    $stmt->execute();
    $result = $stmt->get_result();
    $activities = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($activities);
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>