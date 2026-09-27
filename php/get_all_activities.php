<?php
session_start();
include "conexion_be.php";
header('Content-Type: application/json');

// Verificar autenticación
if (!isset($_SESSION['ID_USUARIO']) || 
    (!isset($_SESSION['ROL']) && !isset($_SESSION['Rol']))) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit();
}

// Determinar el rol de la sesión
$session_rol = isset($_SESSION['ROL']) ? $_SESSION['ROL'] : (isset($_SESSION['Rol']) ? $_SESSION['Rol'] : '');

if ($session_rol !== 'ADMIN') {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'No autorizado - No es administrador']);
    exit();
}

try {
    // Consulta para obtener todas las actividades
    $sql = "
    SELECT 
        ID_ACTIVIDAD,
        NOMBRE_ACTIVIDAD,
        FECHA_ACTIVIDAD
    FROM actividad 
    ORDER BY FECHA_ACTIVIDAD DESC
    ";
    
    $result = $conexion->query($sql);
    
    if (!$result) {
        throw new Exception("Error en la consulta: " . $conexion->error);
    }
    
    // Obtener actividades
    $activities = [];
    while ($row = $result->fetch_assoc()) {
        $activity = [
            'ID_ACTIVIDAD' => intval($row['ID_ACTIVIDAD']),
            'NOMBRE_ACTIVIDAD' => $row['NOMBRE_ACTIVIDAD'],
            'FECHA_ACTIVIDAD' => date('Y-m-d H:i', strtotime($row['FECHA_ACTIVIDAD'])),
            'usuarios' => []
        ];
        
        // ✅ CONSULTA CON EDAD CALCULADA
        $sql_usuarios = "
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
        
        $stmt_usuarios = $conexion->prepare($sql_usuarios);
        if (!$stmt_usuarios) {
            throw new Exception("Error preparando consulta de usuarios: " . $conexion->error);
        }
        
        $stmt_usuarios->bind_param("i", $row['ID_ACTIVIDAD']);
        $stmt_usuarios->execute();
        $result_usuarios = $stmt_usuarios->get_result();
        
        // Agregar usuarios con edad
        while ($usuario = $result_usuarios->fetch_assoc()) {
            $activity['usuarios'][] = [
                'ID_USUARIO' => intval($usuario['ID_USUARIO']),
                'Nombre' => $usuario['Nombre'],
                'Apellido' => $usuario['Apellido'],
                'Telefono' => $usuario['Telefono'],
                'Correo' => $usuario['Correo'],
                'Edad' => $usuario['Edad'] ?? 'N/A', // ✅ EDAD CALCULADA
                'FECHA_NACIMIENTO' => $usuario['FECHA_NACIMIENTO'] ?? null,
                'PAGO' => intval($usuario['PAGO']),
                'FECHA_REGISTRO' => $usuario['FECHA_REGISTRO'],
                'ID_USUARIO_ACTIVIDAD' => intval($usuario['ID_USUARIO_ACTIVIDAD'])
            ];
        }
        
        $stmt_usuarios->close();
        $activities[] = $activity;
    }
    
    echo json_encode([
        'success' => true,
        'activities' => $activities,
        'total' => count($activities)
    ], JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    error_log("Error en get_all_activities.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'error' => 'Error interno del servidor: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

if (isset($conexion)) {
    $conexion->close();
}
?>