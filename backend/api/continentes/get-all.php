<?php
/**
 * API para obtener todos los continentes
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
    
    // Obtener continentes activos
    $query = "SELECT id, name, image_url, translations, wikiDataId 
              FROM continentes 
              WHERE flag = 1 
              ORDER BY name ASC";
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    $continentes = $stmt->fetchAll();
    
    // Decodificar JSON de traducciones si existe
    foreach ($continentes as &$continente) {
        if ($continente['translations']) {
            $continente['translations'] = json_decode($continente['translations'], true);
        }
    }
    
    sendSuccess($continentes, "Continentes obtenidos exitosamente");
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
