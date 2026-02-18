<?php
/**
 * API para obtener paÃ­ses de un continente especÃ­fico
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
    
    // Validar parÃ¡metro continente_id
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        sendError("El ID del continente es requerido");
    }
    
    $continenteId = intval($_GET['id']);
    
    // Verificar que el continente existe
    $checkQuery = "SELECT name FROM continentes WHERE id = :id AND flag = 1";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bindParam(':id', $continenteId);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() === 0) {
        sendError("Continente no encontrado", 404);
    }
    
    $continente = $checkStmt->fetch();
    
    // Obtener paÃ­ses del continente
    $query = "SELECT id, name, iso3, iso2, capital, currency, 
                     currency_name, native, population, region, 
                     region_id, subregion, nationality, 
                     timezones, translations, emoji, emojiU, wikiDataId
              FROM paises 
              WHERE region_id = :continente_id AND flag = 1
              ORDER BY name ASC";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':continente_id', $continenteId);
    $stmt->execute();
    
    $paises = $stmt->fetchAll();
    
    // Decodificar JSON
    foreach ($paises as &$pais) {
        if ($pais['translations']) {
            $pais['translations'] = json_decode($pais['translations'], true);
        }
        if ($pais['timezones']) {
            $pais['timezones'] = json_decode($pais['timezones'], true);
        }
    }
    
    sendSuccess([
        'continente' => $continente['name'],
        'continente_id' => $continenteId,
        'total' => count($paises),
        'paises' => $paises
    ], "PaÃ­ses del continente obtenidos exitosamente");
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
