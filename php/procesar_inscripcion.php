<?php
// --- Configuración de la cookie de sesión ---
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => $_SERVER['HTTP_HOST'],
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true
]);
// ---------------------------------------------

session_start();

// --- Verificación de Sesión ---
if (!isset($_SESSION['ID_USUARIO']) || empty($_SESSION['ID_USUARIO'])) {
    echo json_encode(['success' => false, 'message' => 'Error: No ha iniciado sesión. Por favor, inicie sesión antes de inscribirse.']);
    exit;
}
// --------------------------------------------

include 'conexion_be.php';

// Obtener los datos del formulario
$id_actividad = $_POST["actividad"]; // Ahora recibimos el ID de la actividad
$fecha = $_POST["fecha"];
$id_usuario_actual = $_SESSION['ID_USUARIO'];

try {
    // Validar que se recibió un ID de actividad
    if (empty($id_actividad) || !is_numeric($id_actividad)) {
        throw new Exception("ID de actividad no válido");
    }

    // Validación de fecha
    $fechaObj = DateTime::createFromFormat('Y-m-d', $fecha);
    if (!$fechaObj || $fechaObj->format('Y-m-d') !== $fecha) {
        throw new Exception("Formato de fecha inválido");
    }
    
    $hoy = new DateTime('today');
    if ($fechaObj < $hoy) {
        throw new Exception("No se permiten fechas pasadas");
    }

    // Verificar si la actividad existe en la base de datos
    $stmt = $conexion->prepare("SELECT ID_ACTIVIDAD, NOMBRE_ACTIVIDAD FROM actividad WHERE ID_ACTIVIDAD = ?");
    $stmt->bind_param("i", $id_actividad);
    $stmt->execute();
    $resultActividad = $stmt->get_result();
    
    if ($resultActividad->num_rows === 0) {
        $stmt->close();
        throw new Exception("La actividad seleccionada no existe en la base de datos.");
    }
    
    $actividadData = $resultActividad->fetch_assoc();
    $nombre_actividad = $actividadData['NOMBRE_ACTIVIDAD'];
    $stmt->close();

    // Verificar si el usuario ya está registrado en la actividad
    $stmt = $conexion->prepare("SELECT * FROM usuario_actividad
                                 WHERE ID_USUARIO = ?
                                 AND ID_ACTIVIDAD = ?");
    $stmt->bind_param("ii", $id_usuario_actual, $id_actividad);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $stmt->close();
        throw new Exception("Ya está registrado en esta actividad: $nombre_actividad");
    }
    $stmt->close();

    // Insertar nuevo registro
    $stmt = $conexion->prepare("INSERT INTO usuario_actividad
                                 (ID_USUARIO, ID_ACTIVIDAD, FECHA_REGISTRO)
                                 VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $id_usuario_actual, $id_actividad, $fecha);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => "Registro exitoso en: $nombre_actividad"]);
    } else {
        throw new Exception('No se pudo completar el registro. Error: ' . $stmt->error);
    }
    $stmt->close();

} catch (mysqli_sql_exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error en la base de datos: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} finally {
    if (isset($conexion) && $conexion instanceof mysqli) {
        $conexion->close();
    }
}
?>