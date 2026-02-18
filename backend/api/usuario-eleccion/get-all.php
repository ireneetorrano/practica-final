<?php
/**
 * API para obtener todos los paÃ­ses del usuario (deseados y visitados)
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
    
    // Obtener todos los paÃ­ses del usuario
    $query = "SELECT ue.id, ue.id_pais, ue.nombre_pais, 
                     ue.id_continente, ue.nombre_continente, ue.visitado,
                     p.iso2, p.iso3, p.capital, p.emoji, p.emojiU, 
                     p.population, p.currency, p.currency_name
              FROM usuario_eleccion ue
              LEFT JOIN paises p ON ue.id_pais = p.id
              WHERE ue.user_id = :user_id
              ORDER BY ue.visitado ASC, ue.nombre_pais ASC";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':user_id', $userId);
    $stmt->execute();
    
    $todos = $stmt->fetchAll();
    
    // Separar en deseados y visitados
    $deseados = array_filter($todos, function($pais) {
        return $pais['visitado'] == 0;
    });
    
    $visitados = array_filter($todos, function($pais) {
        return $pais['visitado'] == 1;
    });
    
    sendSuccess([
        'total' => count($todos),
        'total_deseados' => count($deseados),
        'total_visitados' => count($visitados),
        'deseados' => array_values($deseados),
        'visitados' => array_values($visitados),
        'todos' => $todos
    ], "PaÃ­ses del usuario obtenidos exitosamente");
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
