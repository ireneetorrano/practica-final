<?php
/**
 * API para marcar un paÃ­s como visitado (chincheta)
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
    
    // Verificar que el paÃ­s existe
    $checkPaisQuery = "SELECT p.id, p.name, p.region_id, c.name as continente_nombre
                       FROM paises p
                       LEFT JOIN continentes c ON p.region_id = c.id
                       WHERE p.id = :pais_id AND p.flag = 1";
    $checkPaisStmt = $conn->prepare($checkPaisQuery);
    $checkPaisStmt->bindParam(':pais_id', $paisId);
    $checkPaisStmt->execute();
    
    if ($checkPaisStmt->rowCount() === 0) {
        sendError("PaÃ­s no encontrado", 404);
    }
    
    $pais = $checkPaisStmt->fetch();
    
    // Verificar si ya existe en la tabla
    $checkQuery = "SELECT id, visitado FROM usuario_eleccion 
                   WHERE user_id = :user_id AND id_pais = :pais_id";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bindParam(':user_id', $userId);
    $checkStmt->bindParam(':pais_id', $paisId);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() > 0) {
        // Ya existe, actualizar a visitado
        $existing = $checkStmt->fetch();
        
        $updateQuery = "UPDATE usuario_eleccion 
                        SET visitado = 1 
                        WHERE id = :id";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bindParam(':id', $existing['id']);
        
        if ($updateStmt->execute()) {
            sendSuccess([
                'id' => $existing['id'],
                'pais_id' => $paisId,
                'pais_nombre' => $pais['name'],
                'visitado' => true,
                'updated' => true
            ], "PaÃ­s marcado como visitado");
        } else {
            sendError("Error al actualizar paÃ­s", 500);
        }
    } else {
        // No existe, crear nuevo registro directamente como visitado
        $insertQuery = "INSERT INTO usuario_eleccion 
                        (user_id, id_continente, nombre_continente, id_pais, nombre_pais, visitado) 
                        VALUES (:user_id, :continente_id, :continente_nombre, :pais_id, :pais_nombre, 1)";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bindParam(':user_id', $userId);
        $insertStmt->bindParam(':continente_id', $pais['region_id']);
        $insertStmt->bindParam(':continente_nombre', $pais['continente_nombre']);
        $insertStmt->bindParam(':pais_id', $paisId);
        $insertStmt->bindParam(':pais_nombre', $pais['name']);
        
        if ($insertStmt->execute()) {
            sendSuccess([
                'id' => $conn->lastInsertId(),
                'pais_id' => $paisId,
                'pais_nombre' => $pais['name'],
                'visitado' => true,
                'created' => true
            ], "PaÃ­s marcado como visitado", 201);
        } else {
            sendError("Error al marcar paÃ­s como visitado", 500);
        }
    }
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
