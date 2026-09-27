<?php
include "conexion_be.php";
header('Content-Type: application/json');

$searchTerm = $_GET['query'] ?? '';

try {
    $stmt = $conexion->prepare("SELECT 
        ID_USUARIO,
        Nombre,
        Apellido,
        Nombre_Usuario
        FROM usuario 
        WHERE CONCAT(Nombre, ' ', Apellido, ' ', Nombre_Usuario) LIKE ?");
    
    $search = "%$searchTerm%";
    $stmt->bind_param("s", $search);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $users = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode($users);

} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>