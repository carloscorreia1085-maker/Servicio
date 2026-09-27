<?php
header('Content-Type: application/json');
include "conexion_be.php";

try {
    $query = "SELECT ID_EVENTO, NOMBRE_EVENTO as title, FECHA_EVENTO as start, COLOR_EVENTO as color FROM eventos";
    $result = $conexion->query($query);
    
    $events = [];
    while ($row = $result->fetch_assoc()) {
        $events[] = [
            'id' => $row['ID_EVENTO'],
            'title' => $row['title'],
            'start' => $row['start'],
            'color' => $row['color'] ?: '#2196F3' // Color por defecto si es NULL
        ];
    }
    
    echo json_encode($events);
    
} catch (Exception $e) {
    echo json_encode([
        'error' => $e->getMessage()
    ]);
} finally {
    if (isset($conexion)) $conexion->close();
}
?>