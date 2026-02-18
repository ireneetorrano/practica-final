<?php
/**
 * API para agregar un pais a la lista de deseados (corazon)
 */

require_once '../../config/database.php';
require_once '../../config/utils.php';

setCorsHeaders();

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError("Metodo no permitido", 405);
}

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Validar sesion
    $user = validateToken($conn);
    $userId = $user['user_id'];
    
    // Obtener datos
    $data = getJsonInput();
    validateRequired($data, ['pais_id']);
    
    $paisId = intval($data['pais_id']);
    
    // Verificar que el pais existe
    $checkPaisQuery = "SELECT p.id, p.name, p.region_id, c.name as continente_nombre
                       FROM paises p
                       LEFT JOIN continentes c ON p.region_id = c.id
                       WHERE p.id = :pais_id AND p.flag = 1";
    $checkPaisStmt = $conn->prepare($checkPaisQuery);
    $checkPaisStmt->bindParam(':pais_id', $paisId);
    $checkPaisStmt->execute();
    
    if ($checkPaisStmt->rowCount() === 0) {
        sendError("Pais no encontrado", 404);
    }
    
    $pais = $checkPaisStmt->fetch();
    
    // Verificar si ya existe en usuario_eleccion
    $checkQuery = "SELECT id, visitado FROM usuario_eleccion 
                   WHERE user_id = :user_id AND id_pais = :pais_id";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bindParam(':user_id', $userId);
    $checkStmt->bindParam(':pais_id', $paisId);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() > 0) {
        $existing = $checkStmt->fetch();

        // Si ya existia como visitado, pasarlo a deseado
        if ((int)$existing['visitado'] === 1) {
            $updateQuery = "UPDATE usuario_eleccion SET visitado = 0 WHERE id = :id";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->bindParam(':id', $existing['id']);

            if (!$updateStmt->execute()) {
                sendError("Error al mover pais a deseados", 500);
            }

            sendSuccess([
                'id' => $existing['id'],
                'already_exists' => true,
                'updated' => true,
                'visitado' => false
            ], "Pais movido a deseados");
        }

        // Ya estaba en deseados
        sendSuccess([
            'id' => $existing['id'],
            'already_exists' => true,
            'visitado' => false
        ], "El pais ya esta en deseados");
    }
    
    // Insertar nuevo registro como deseado
    $insertQuery = "INSERT INTO usuario_eleccion 
                    (user_id, id_continente, nombre_continente, id_pais, nombre_pais, visitado) 
                    VALUES (:user_id, :continente_id, :continente_nombre, :pais_id, :pais_nombre, 0)";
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
            'visitado' => false
        ], "Pais agregado a deseados exitosamente", 201);
    } else {
        sendError("Error al agregar pais", 500);
    }
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
