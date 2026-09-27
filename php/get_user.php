<?php
session_start();
include "conexion_be.php";
header('Content-Type: application/json');

if (!isset($_SESSION['ID_USUARIO'])) {
    echo json_encode(['error' => 'No autenticado']);
    exit();
}

$userId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($userId <= 0) {
    echo json_encode(['error' => 'ID de usuario inválido']);
    exit();
}

try {
    // ✅ CONSULTA CON EDAD
    $query = "
    SELECT 
        ID_USUARIO, 
        Nombre, 
        Apellido, 
        Telefono, 
        Correo, 
        Nombre_Usuario, 
        ROL,
        FECHA_NACIMIENTO,
        TIMESTAMPDIFF(YEAR, FECHA_NACIMIENTO, CURDATE()) AS Edad
    FROM usuario 
    WHERE ID_USUARIO = ?
    ";
    
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['error' => 'Usuario no encontrado']);
        exit();
    }
    
    $user = $result->fetch_assoc();
    
    // Obtener actividades del usuario con edad
    $queryActividades = "
    SELECT 
        a.ID_ACTIVIDAD,
        a.NOMBRE_ACTIVIDAD,
        a.FECHA_ACTIVIDAD,
        ua.FECHA_REGISTRO,
        ua.PAGO,
        ua.ID_USUARIO_ACTIVIDAD
    FROM actividad a
    INNER JOIN usuario_actividad ua ON a.ID_ACTIVIDAD = ua.ID_ACTIVIDAD
    WHERE ua.ID_USUARIO = ?
    ORDER BY a.FECHA_ACTIVIDAD DESC
    ";
    
    $stmtActividades = $conexion->prepare($queryActividades);
    $stmtActividades->bind_param("i", $userId);
    $stmtActividades->execute();
    $resultActividades = $stmtActividades->get_result();
    
    $actividades = [];
    while ($row = $resultActividades->fetch_assoc()) {
        $actividades[] = [
            'ID_ACTIVIDAD' => $row['ID_ACTIVIDAD'],
            'NOMBRE_ACTIVIDAD' => $row['NOMBRE_ACTIVIDAD'],
            'FECHA_ACTIVIDAD' => date('Y-m-d H:i', strtotime($row['FECHA_ACTIVIDAD'])),
            'FECHA_REGISTRO' => $row['FECHA_REGISTRO'],
            'PAGO' => $row['PAGO'] == 1 ? 'Sí' : 'No',
            'ID_USUARIO_ACTIVIDAD' => $row['ID_USUARIO_ACTIVIDAD']
        ];
    }
    
    $user['actividades'] = $actividades;
    $user['Edad'] = $user['Edad'] ?? 'N/A'; // ✅ EDAD
    
    echo json_encode($user, JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode(['error' => 'Error: ' . $e->getMessage()]);
}

$conexion->close();
?>