<?php
session_start();
header('Content-Type: application/json');

// Verificar que el usuario esté autenticado y sea admin (comprobando ambas posibles claves)
if (!isset($_SESSION['ID_USUARIO']) || 
    (!isset($_SESSION['ROL']) && !isset($_SESSION['Rol']))) {
    echo json_encode(['success' => false, 'error' => 'No autorizado - Sesión inválida']);
    exit();
}

// Determinar el rol de la sesión (compatible con ambas versiones)
$session_rol = isset($_SESSION['ROL']) ? $_SESSION['ROL'] : (isset($_SESSION['Rol']) ? $_SESSION['Rol'] : '');

if ($session_rol !== 'ADMIN') {
    echo json_encode(['success' => false, 'error' => 'No autorizado - No es administrador']);
    exit();
}

// Incluir conexión
include 'conexion_be.php';

// Obtener datos JSON
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['password'])) {
    echo json_encode(['success' => false, 'error' => 'Contraseña requerida']);
    exit();
}

$password = $input['password'];

try {
    // Buscar específicamente el usuario con ID 1 (administrador principal)
    $stmt = mysqli_prepare($conexion, "SELECT Clave FROM usuario WHERE ID_USUARIO = 1");
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        // Verificar contraseña del usuario ID 1
        if (password_verify($password, $row['Clave'])) {
            echo json_encode(['success' => true, 'message' => 'Autenticación exitosa']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Contraseña del administrador principal incorrecta']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Usuario administrador principal no encontrado']);
    }
    
    mysqli_stmt_close($stmt);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Error del servidor: ' . $e->getMessage()]);
}

mysqli_close($conexion);
?>