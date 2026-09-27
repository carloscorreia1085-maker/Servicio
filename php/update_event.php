<?php
require 'conexion_be.php';

$data = json_decode(file_get_contents('php://input'), true);

try {
    $stmt = $pdo->prepare("UPDATE eventos SET 
        FECHA_INICIO = ?,
        FECHA_FIN = ?
        WHERE ID_EVENTO = ?");
    
    $stmt->execute([
        $data['start'],
        $data['end'] ?? null,
        $data['id']
    ]);
    
    echo json_encode(['success' => true]);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>