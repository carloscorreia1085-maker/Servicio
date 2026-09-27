<?php
session_start();
header('Content-Type: application/json');

// Verificar que el usuario esté autenticado y sea admin
if (!isset($_SESSION['ID_USUARIO']) || $_SESSION['Rol'] !== 'ADMIN') {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit();
}

// Verificar que sea el administrador principal (ID 1)
if ($_SESSION['ID_USUARIO'] != 1) {
    echo json_encode(['success' => false, 'error' => 'No tiene autorización para cambiar roles. Solo el administrador principal puede realizar esta acción.']);
    exit();
}

// Incluir conexión
include 'conexion_be.php';

// Obtener datos JSON
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['user_id']) || !isset($input['new_role']) || !isset($input['admin_password'])) {
    echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
    exit();
}

$user_id = intval($input['user_id']);
$new_role = $input['new_role'];
$admin_password = $input['admin_password'];

// Validar rol
if (!in_array($new_role, ['ADMIN', 'USUARIO'])) {
    echo json_encode(['success' => false, 'error' => 'Rol inválido']);
    exit();
}

try {
    // Verificar contraseña del administrador PRINCIPAL (usuario ID 1)
    $stmt = mysqli_prepare($conexion, "SELECT Clave FROM usuario WHERE ID_USUARIO = 1");
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (!$row = mysqli_fetch_assoc($result)) {
        echo json_encode(['success' => false, 'error' => 'Administrador principal no encontrado']);
        exit();
    }
    
    if (!password_verify($admin_password, $row['Clave'])) {
        echo json_encode(['success' => false, 'error' => 'Contraseña del administrador principal incorrecta']);
        exit();
    }
    
    mysqli_stmt_close($stmt);
    
    // Obtener información del usuario a modificar
    $stmt = mysqli_prepare($conexion, "SELECT Nombre, Apellido, ROL FROM usuario WHERE ID_USUARIO = ?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (!$user_info = mysqli_fetch_assoc($result)) {
        echo json_encode(['success' => false, 'error' => 'Usuario no encontrado']);
        exit();
    }
    
    mysqli_stmt_close($stmt);
    
    // Prevenir cambiar el rol del administrador principal
    if($user_id === 1){
        echo json_encode(['success' => false, 'error' => 'No tiene permiso para cambiar el rol del administrador principal']);
        exit();
    }
    
    // Verificar que no se esté intentando cambiar su propio rol a USUARIO
    if ($user_id == $_SESSION['ID_USUARIO'] && $new_role === 'USUARIO') {
        echo json_encode(['success' => false, 'error' => 'No puede cambiar su propio rol a USUARIO']);
        exit();
    }
    
    // Actualizar el rol
    $stmt = mysqli_prepare($conexion, "UPDATE usuario SET ROL = ? WHERE ID_USUARIO = ?");
    mysqli_stmt_bind_param($stmt, "si", $new_role, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        
        $message = "Rol de {$user_info['Nombre']} {$user_info['Apellido']} cambiado de {$user_info['ROL']} a {$new_role}";
        echo json_encode(['success' => true, 'message' => $message]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error al actualizar el rol: ' . mysqli_error($conexion)]);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Error del servidor: ' . $e->getMessage()]);
}

mysqli_close($conexion);
?>