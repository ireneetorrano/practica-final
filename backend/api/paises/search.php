<?php
/**
 * API para buscar paÃ­ses por nombre, capital o nombre nativo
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
    
    // Obtener tÃ©rmino de bÃºsqueda
    $search = isset($_GET['q']) ? trim($_GET['q']) : '';
    $continenteId = isset($_GET['continente_id']) ? intval($_GET['continente_id']) : null;
    
    if (strlen($search) < 2) {
        sendError("El tÃ©rmino de bÃºsqueda debe tener al menos 2 caracteres");
    }
    
    // Construir query
    $query = "SELECT p.id, p.name, p.iso3, p.iso2, p.capital, p.currency, 
                     p.currency_name, p.native, p.population, p.region, 
                     p.region_id, p.subregion, p.nationality, 
                     p.timezones, p.translations, p.emoji, p.emojiU, p.wikiDataId,
                     c.name as continente_nombre
              FROM paises p
              LEFT JOIN continentes c ON p.region_id = c.id
              WHERE p.flag = 1 
              AND (p.name LIKE :search 
                   OR p.native LIKE :search 
                   OR p.capital LIKE :search
                   OR p.iso2 LIKE :search
                   OR p.iso3 LIKE :search)";
    
    $params = [':search' => '%' . $search . '%'];
    
    // Filtrar por continente si se especifica
    if ($continenteId !== null) {
        $query .= " AND p.region_id = :continente_id";
        $params[':continente_id'] = $continenteId;
    }
    
    $query .= " ORDER BY 
                CASE 
                    WHEN p.name LIKE :exact THEN 1
                    WHEN p.name LIKE :starts THEN 2
                    ELSE 3
                END,
                p.name ASC";
    
    $params[':exact'] = $search;
    $params[':starts'] = $search . '%';
    
    $stmt = $conn->prepare($query);
    
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    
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
        'query' => $search,
        'total' => count($paises),
        'paises' => $paises
    ], "BÃºsqueda completada");
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
