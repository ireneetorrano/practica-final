<?php
/**
 * API para obtener paÃ­ses deseados (no visitados) del usuario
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
    
    // Validar sesiÃ³n
    $user = validateToken($conn);
    $userId = $user['user_id'];
    
    // Obtener paÃ­ses deseados (visitado = 0)
    $query = "SELECT ue.id, ue.id_pais, ue.nombre_pais, 
                     ue.id_continente, ue.nombre_continente, ue.visitado,
                     p.iso2, p.iso3, p.capital, p.emoji, p.emojiU, 
                     p.population, p.currency, p.currency_name
              FROM usuario_eleccion ue
              LEFT JOIN paises p ON ue.id_pais = p.id
              WHERE ue.user_id = :user_id AND ue.visitado = 0
              ORDER BY ue.nombre_pais ASC";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':user_id', $userId);
    $stmt->execute();
    
    $paises = $stmt->fetchAll();
    
    sendSuccess([
        'total' => count($paises),
        'paises_deseados' => $paises
    ], "PaÃ­ses deseados obtenidos exitosamente");
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
