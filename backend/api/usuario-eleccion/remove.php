<?php
/**
 * API para eliminar un paÃ­s de la lista del usuario (deseados o visitados)
 */

require_once '../../config/database.php';
require_once '../../config/utils.php';

setCorsHeaders();

// Solo aceptar DELETE
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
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
    $checkQuery = "SELECT id FROM usuario_eleccion 
                   WHERE user_id = :user_id AND id_pais = :pais_id";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bindParam(':user_id', $userId);
    $checkStmt->bindParam(':pais_id', $paisId);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() === 0) {
        sendError("PaÃ­s no encontrado en tu lista", 404);
    }
    
    // Eliminar registro
    $deleteQuery = "DELETE FROM usuario_eleccion 
                    WHERE user_id = :user_id AND id_pais = :pais_id";
    $deleteStmt = $conn->prepare($deleteQuery);
    $deleteStmt->bindParam(':user_id', $userId);
    $deleteStmt->bindParam(':pais_id', $paisId);
    
    if ($deleteStmt->execute()) {
        sendSuccess([
            'pais_id' => $paisId,
            'deleted' => true
        ], "PaÃ­s eliminado de tu lista exitosamente");
    } else {
        sendError("Error al eliminar paÃ­s", 500);
    }
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
