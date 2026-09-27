<?php
session_start();
header('Content-Type: application/json');

// Verificar autenticación
if (!isset($_SESSION['ID_USUARIO']) || $_SESSION['Rol'] !== 'ADMIN') {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit();
}

include 'conexion_be.php';

$userId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($userId === 0) {
    echo json_encode(['success' => false, 'error' => 'ID de usuario inválido']);
    exit();
}

try {
    // Obtener datos del usuario
    $sqlUser = "SELECT Nombre, Apellido, Telefono, Correo FROM USUARIO WHERE ID_USUARIO = ?";
    $stmtUser = mysqli_prepare($conexion, $sqlUser);
    mysqli_stmt_bind_param($stmtUser, "i", $userId);
    mysqli_stmt_execute($stmtUser);
    $resultUser = mysqli_stmt_get_result($stmtUser);
    $user = mysqli_fetch_assoc($resultUser);
    
    if (!$user) {
        echo json_encode(['success' => false, 'error' => 'Usuario no encontrado']);
        exit();
    }
    
    // Obtener actividades del usuario
    $sqlActivities = "
        SELECT 
            a.NOMBRE_ACTIVIDAD,
            a.FECHA_ACTIVIDAD,
            ua.FECHA_REGISTRO,
            ua.PAGO
        FROM USUARIO_ACTIVIDAD ua
        INNER JOIN ACTIVIDAD a ON ua.ID_ACTIVIDAD = a.ID_ACTIVIDAD
        WHERE ua.ID_USUARIO = ?
        ORDER BY a.FECHA_ACTIVIDAD DESC
    ";
    
    $stmtActivities = mysqli_prepare($conexion, $sqlActivities);
    mysqli_stmt_bind_param($stmtActivities, "i", $userId);
    mysqli_stmt_execute($stmtActivities);
    $resultActivities = mysqli_stmt_get_result($stmtActivities);
    
    $activities = [];
    while ($row = mysqli_fetch_assoc($resultActivities)) {
        $activities[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'user' => $user,
        'activities' => $activities
    ]);
    
    mysqli_stmt_close($stmtUser);
    mysqli_stmt_close($stmtActivities);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>