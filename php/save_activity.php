<?php
// save_activity.php
session_start();
header('Content-Type: application/json');

// Verificar autenticación de admin
if (!isset($_SESSION['ID_USUARIO']) || $_SESSION['Rol'] !== 'ADMIN') {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Acceso no autorizado']);
    exit();
}

// Incluir conexión existente
require_once 'conexion_be.php';

try {
    
    // Obtener datos del POST
    $input = json_decode(file_get_contents('php://input'), true);
    
    $nombre_actividad = trim($input['nombre_actividad'] ?? '');
    $fecha_actividad = $input['fecha_actividad'] ?? '';
    $id_tipo_actividad = !empty($input['id_tipo_actividad']) ? (int)$input['id_tipo_actividad'] : null;
    
    // Validaciones
    if (empty($nombre_actividad)) {
        throw new Exception('El nombre de la actividad es obligatorio');
    }
    
    if (strlen($nombre_actividad) > 60) {
        throw new Exception('El nombre de la actividad no puede superar los 60 caracteres');
    }
    
    if (empty($fecha_actividad)) {
        throw new Exception('La fecha y hora son obligatorias');
    }
    
    // Validar formato de fecha
    $fecha_obj = DateTime::createFromFormat('Y-m-d\TH:i', $fecha_actividad);
    if (!$fecha_obj) {
        throw new Exception('Formato de fecha inválido');
    }
    
    // Convertir fecha al formato MySQL datetime
    $fecha_mysql = $fecha_obj->format('Y-m-d H:i:s');
    
    // Verificar que la fecha no sea en el pasado
    if ($fecha_obj < new DateTime()) {
        throw new Exception('La fecha de la actividad no puede ser en el pasado');
    }
    
    // Verificar si ya existe una actividad con el mismo nombre usando MySQLi
    $check_sql = "SELECT COUNT(*) as count FROM ACTIVIDAD WHERE NOMBRE_ACTIVIDAD = ?";
    $check_stmt = mysqli_prepare($conexion, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "s", $nombre_actividad);
    mysqli_stmt_execute($check_stmt);
    $result = mysqli_stmt_get_result($check_stmt);
    $row = mysqli_fetch_assoc($result);
    
    if ($row['count'] > 0) {
        throw new Exception('Ya existe una actividad con ese nombre');
    }
    mysqli_stmt_close($check_stmt);
    
    // Insertar la nueva actividad usando MySQLi
    $sql = "INSERT INTO ACTIVIDAD (NOMBRE_ACTIVIDAD, FECHA_ACTIVIDAD, ID_TIPO_ACTIVIDAD) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $sql);
    
    // Bind parameters - s=string, i=integer
    if ($id_tipo_actividad !== null) {
        mysqli_stmt_bind_param($stmt, "ssi", $nombre_actividad, $fecha_mysql, $id_tipo_actividad);
    } else {
        mysqli_stmt_bind_param($stmt, "ssi", $nombre_actividad, $fecha_mysql, $id_tipo_actividad);
    }
    
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Error al insertar la actividad: ' . mysqli_stmt_error($stmt));
    }
    
    $activity_id = mysqli_insert_id($conexion);
    mysqli_stmt_close($stmt);
    
    echo json_encode([
        'success' => true,
        'message' => 'Actividad creada correctamente',
        'activity_id' => $activity_id
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Error de base de datos: ' . $e->getMessage()
    ]);
}
?>