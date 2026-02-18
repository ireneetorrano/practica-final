<?php
/**
 * API para desmarcar un paÃ­s como visitado (volver a deseado)
 */

require_once '../../config/database.php';
require_once '../../config/utils.php';

setCorsHeaders();

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError("MÃ©todo no permitido", 405);
}

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Validar sesiÃ³n
    $user = validateToken($conn);
    $userId = $user['user_id'];
    
    // Obtener datos
    $data = getJsonInput();
    validateRequired($data, ['pais_id']);
    
    $paisId = intval($data['pais_id']);
    
    // Verificar que el registro existe y pertenece al usuario
    $checkQuery = "SELECT id, visitado FROM usuario_eleccion 
                   WHERE user_id = :user_id AND id_pais = :pais_id";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bindParam(':user_id', $userId);
    $checkStmt->bindParam(':pais_id', $paisId);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() === 0) {
        sendError("PaÃ­s no encontrado en tu lista", 404);
    }
    
    $eleccion = $checkStmt->fetch();
    
    if ($eleccion['visitado'] == 0) {
        sendSuccess([
            'pais_id' => $paisId,
            'visitado' => false,
            'message' => 'El paÃ­s ya estaba marcado como deseado'
        ], "El paÃ­s ya no estaba visitado");
    }
    
    // Actualizar a no visitado
    $updateQuery = "UPDATE usuario_eleccion 
                    SET visitado = 0 
                    WHERE id = :id";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bindParam(':id', $eleccion['id']);
    
    if ($updateStmt->execute()) {
        sendSuccess([
            'id' => $eleccion['id'],
            'pais_id' => $paisId,
            'visitado' => false
        ], "PaÃ­s desmarcado como visitado");
    } else {
        sendError("Error al actualizar paÃ­s", 500);
    }
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
