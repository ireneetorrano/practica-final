<?php
/**
 * API para obtener todos los paÃ­ses o filtrar por continente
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
    
    // Obtener parÃ¡metros opcionales
    $continenteId = isset($_GET['continente_id']) ? intval($_GET['continente_id']) : null;
    $search = isset($_GET['search']) ? trim($_GET['search']) : null;
    
    // Construir query
    $query = "SELECT p.id, p.name, p.iso3, p.iso2, p.capital, p.currency, 
                     p.currency_name, p.native, p.population, p.region, 
                     p.region_id, p.subregion, p.subregion_id, p.nationality, 
                     p.timezones, p.translations, p.emoji, p.emojiU, p.wikiDataId,
                     c.name as continente_nombre
              FROM paises p
              LEFT JOIN continentes c ON p.region_id = c.id
              WHERE p.flag = 1";
    
    $params = [];
    
    // Filtrar por continente si se especifica
    if ($continenteId !== null) {
        $query .= " AND p.region_id = :continente_id";
        $params[':continente_id'] = $continenteId;
    }
    
    // Filtrar por bÃºsqueda si se especifica
    if ($search !== null && $search !== '') {
        $query .= " AND (p.name LIKE :search OR p.native LIKE :search OR p.capital LIKE :search)";
        $params[':search'] = '%' . $search . '%';
    }
    
    $query .= " ORDER BY p.name ASC";
    
    $stmt = $conn->prepare($query);
    
    // Bind parameters
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    
    $stmt->execute();
    $paises = $stmt->fetchAll();
    
    // Decodificar JSON de traducciones y timezones
    foreach ($paises as &$pais) {
        if ($pais['translations']) {
            $pais['translations'] = json_decode($pais['translations'], true);
        }
        if ($pais['timezones']) {
            $pais['timezones'] = json_decode($pais['timezones'], true);
        }
    }
    
    sendSuccess([
        'total' => count($paises),
        'paises' => $paises
    ], "PaÃ­ses obtenidos exitosamente");
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
