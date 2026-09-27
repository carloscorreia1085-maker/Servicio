<?php

session_start();
header('Content-Type: application/json');

// Verificar que el usuario esté autenticado y sea admin
if (!isset($_SESSION['ID_USUARIO']) || $_SESSION['Rol'] !== 'ADMIN') {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit();
}

// Incluir conexión
include 'conexion_be.php';

try {
    // Obtener todos los usuarios del sistema (agrega Telefono y FECHA_NACIMIENTO)
    $query = "SELECT ID_USUARIO, Nombre, Apellido, Nombre_Usuario, Correo, Telefono, FECHA_NACIMIENTO 
              FROM usuario 
              ORDER BY Nombre ASC";
    
    $result = mysqli_query($conexion, $query);
    
    if (!$result) {
        throw new Exception('Error en la consulta: ' . mysqli_error($conexion));
    }
    
    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    
    echo json_encode(['success' => true, 'users' => $users]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Error del servidor: ' . $e->getMessage()]);
}

mysqli_close($conexion);
?>