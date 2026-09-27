<?php
session_start();
header('Content-Type: application/json');

// Verificar que el usuario esté autenticado y sea admin
if (!isset($_SESSION['ID_USUARIO']) || 
    (!isset($_SESSION['ROL']) && !isset($_SESSION['Rol']))) {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit();
}

// Determinar el rol de la sesión
$session_rol = isset($_SESSION['ROL']) ? $_SESSION['ROL'] : (isset($_SESSION['Rol']) ? $_SESSION['Rol'] : '');

if ($session_rol !== 'ADMIN') {
    echo json_encode(['success' => false, 'error' => 'No autorizado - No es administrador']);
    exit();
}

// Incluir conexión
include 'conexion_be.php';

// Obtener datos JSON
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['activity_id']) || !isset($input['admin_password'])) {
    echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
    exit();
}

$activity_id = intval($input['activity_id']);
$admin_password = $input['admin_password'];

try {
    // Primero validar la contraseña del administrador principal
    $stmt = mysqli_prepare($conexion, "SELECT Clave FROM usuario WHERE ID_USUARIO = 1");
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        if (!password_verify($admin_password, $row['Clave'])) {
            echo json_encode(['success' => false, 'error' => 'Contraseña del administrador principal incorrecta']);
            exit();
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Usuario administrador principal no encontrado']);
        exit();
    }
    mysqli_stmt_close($stmt);

    // Iniciar transacción para eliminar en cascada
    mysqli_begin_transaction($conexion);
    
    // 1. Eliminar registros en usuario_actividad
    $stmt1 = mysqli_prepare($conexion, "DELETE FROM usuario_actividad WHERE ID_ACTIVIDAD = ?");
    mysqli_stmt_bind_param($stmt1, "i", $activity_id);
    mysqli_stmt_execute($stmt1);
    
    // 2. Eliminar la actividad
    $stmt2 = mysqli_prepare($conexion, "DELETE FROM actividad WHERE ID_ACTIVIDAD = ?");
    mysqli_stmt_bind_param($stmt2, "i", $activity_id);
    mysqli_stmt_execute($stmt2);
    
    // Confirmar transacción
    mysqli_commit($conexion);
    
    echo json_encode(['success' => true, 'message' => 'Actividad eliminada correctamente']);
    
} catch (Exception $e) {
    // Revertir transacción en caso de error
    mysqli_rollback($conexion);
    echo json_encode(['success' => false, 'error' => 'Error al eliminar la actividad: ' . $e->getMessage()]);
}

mysqli_close($conexion);
?>