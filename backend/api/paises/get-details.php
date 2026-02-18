<?php
/**
 * API para obtener detalles completos de un paÃ­s especÃ­fico
 */

require_once '../../config/database.php';
require_once '../../config/utils.php';

setCorsHeaders();

// Solo aceptar GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendError("MÃ©todo no permitido", 405);
}

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Validar parÃ¡metro ID
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        sendError("El ID del paÃ­s es requerido");
    }
    
    $paisId = intval($_GET['id']);
    
    // Obtener informaciÃ³n del paÃ­s
    $query = "SELECT p.*, c.name as continente_nombre
              FROM paises p
              LEFT JOIN continentes c ON p.region_id = c.id
              WHERE p.id = :id AND p.flag = 1";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id', $paisId);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        sendError("PaÃ­s no encontrado", 404);
    }
    
    $pais = $stmt->fetch();
    
    // Decodificar JSON
    if ($pais['translations']) {
        $pais['translations'] = json_decode($pais['translations'], true);
    }
    if ($pais['timezones']) {
        $pais['timezones'] = json_decode($pais['timezones'], true);
    }
    
    // Si hay sesiÃ³n activa, verificar si el usuario tiene este paÃ­s en su lista
    session_start();
    if (isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
        
        $checkQuery = "SELECT visitado FROM usuario_eleccion 
                       WHERE user_id = :user_id AND id_pais = :pais_id";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->bindParam(':user_id', $userId);
        $checkStmt->bindParam(':pais_id', $paisId);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            $eleccion = $checkStmt->fetch();
            $pais['en_lista_usuario'] = true;
            $pais['visitado_por_usuario'] = (bool)$eleccion['visitado'];
        } else {
            $pais['en_lista_usuario'] = false;
            $pais['visitado_por_usuario'] = false;
        }
    }
    
    sendSuccess($pais, "Detalles del paÃ­s obtenidos exitosamente");
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
