<?php
session_start();
require_once '../conexion.php';

if (!isset($_SESSION['ID_USUARIO'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$id_usuario_actividad = $_POST['id'] ?? null;
$id_usuario = $_SESSION['ID_USUARIO'];

if (!$id_usuario_actividad) {
    echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
    exit;
}

// Verificar que el registro pertenece al usuario actual
$check_sql = "SELECT ID_USUARIO FROM usuario_actividad WHERE ID_USUARIO_ACTIVIDAD = ?";
$check_stmt = $conexion->prepare($check_sql);
$check_stmt->bind_param("i", $id_usuario_actividad);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Registro no encontrado']);
    exit;
}

$row = $check_result->fetch_assoc();
if ($row['ID_USUARIO'] != $id_usuario) {
    echo json_encode(['success' => false, 'message' => 'No tienes permiso para cancelar esta inscripción']);
    exit;
}

// Eliminar la inscripción
$delete_sql = "DELETE FROM usuario_actividad WHERE ID_USUARIO_ACTIVIDAD = ?";
$delete_stmt = $conexion->prepare($delete_sql);
$delete_stmt->bind_param("i", $id_usuario_actividad);

if ($delete_stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Inscripción cancelada correctamente']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al cancelar la inscripción']);
}

$delete_stmt->close();
$conexion->close();
?>