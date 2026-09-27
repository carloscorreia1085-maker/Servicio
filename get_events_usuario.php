<?php
header('Content-Type: application/json');
include "php/conexion_be.php";

// Verificar conexión
if ($conexion->connect_error) {
    die(json_encode(['error' => 'Error de conexión: ' . $conexion->connect_error]));
}

// Consulta para obtener eventos
$sql = "SELECT 
            ID_EVENTO as id, 
            NOMBRE_EVENTO as title, 
            FECHA_EVENTO as start 
        FROM eventos";
$result = $conexion->query($sql);

$events = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Generar color basado en el título para consistencia
        $colors = ['#2196F3', '#4CAF50', '#FF9800', '#9C27B0', '#E91E63', '#607D8B'];
        $colorIndex = crc32($row['title']) % count($colors);
        $color = $colors[$colorIndex];
        $events[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'start' => $row['start'],
            'color' => $color,
        ];
    }
}

echo json_encode($events);
$conexion->close();
?>