<?php
session_start();
include "conexion_be.php";
header('Content-Type: application/json');

if (!isset($_SESSION['ID_USUARIO'])) {
    echo json_encode(['error' => 'No autenticado']);
    exit();
}

$activityId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($activityId <= 0) {
    echo json_encode(['error' => 'ID de actividad inválido']);
    exit();
}

try {
    // Obtener información de la actividad
    $query = "SELECT * FROM actividad WHERE ID_ACTIVIDAD = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $activityId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['error' => 'Actividad no encontrada']);
        exit();
    }
    
    $activity = $result->fetch_assoc();
    
    // ✅ OBTENER USUARIOS CON EDAD
    $queryUsuarios = "
    SELECT 
        u.ID_USUARIO,
        u.Nombre,
        u.Apellido,
        u.Telefono,
        u.Correo,
        u.FECHA_NACIMIENTO,
        TIMESTAMPDIFF(YEAR, u.FECHA_NACIMIENTO, CURDATE()) AS Edad,
        ua.PAGO,
        ua.FECHA_REGISTRO,
        ua.ID_USUARIO_ACTIVIDAD
    FROM usuario u
    INNER JOIN usuario_actividad ua ON u.ID_USUARIO = ua.ID_USUARIO
    WHERE ua.ID_ACTIVIDAD = ?
    ORDER BY u.Apellido, u.Nombre
    ";
    
    $stmtUsuarios = $conexion->prepare($queryUsuarios);
    $stmtUsuarios->bind_param("i", $activityId);
    $stmtUsuarios->execute();
    $resultUsuarios = $stmtUsuarios->get_result();
    
    $usuarios = [];
    while ($row = $resultUsuarios->fetch_assoc()) {
        $usuarios[] = [
            'ID_USUARIO' => $row['ID_USUARIO'],
            'Nombre' => $row['Nombre'],
            'Apellido' => $row['Apellido'],
            'Telefono' => $row['Telefono'],
            'Correo' => $row['Correo'],
            'Edad' => $row['Edad'] ?? 'N/A', // ✅ EDAD
            'PAGO' => intval($row['PAGO']),
            'FECHA_REGISTRO' => $row['FECHA_REGISTRO'],
            'ID_USUARIO_ACTIVIDAD' => $row['ID_USUARIO_ACTIVIDAD']
        ];
    }
    
    $activity['usuarios'] = $usuarios;
    $activity['FECHA_ACTIVIDAD'] = date('Y-m-d H:i', strtotime($activity['FECHA_ACTIVIDAD']));
    
    echo json_encode($activity, JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode(['error' => 'Error: ' . $e->getMessage()]);
}

$conexion->close();
?>