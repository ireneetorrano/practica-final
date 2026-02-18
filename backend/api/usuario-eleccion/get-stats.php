<?php
/**
 * API para obtener estadÃ­sticas del usuario
 * Ãštil para dashboards o resÃºmenes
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
    
    // EstadÃ­sticas generales
    $statsQuery = "SELECT 
                    COUNT(*) as total_paises,
                    SUM(CASE WHEN visitado = 0 THEN 1 ELSE 0 END) as total_deseados,
                    SUM(CASE WHEN visitado = 1 THEN 1 ELSE 0 END) as total_visitados
                   FROM usuario_eleccion
                   WHERE user_id = :user_id";
    
    $statsStmt = $conn->prepare($statsQuery);
    $statsStmt->bindParam(':user_id', $userId);
    $statsStmt->execute();
    $stats = $statsStmt->fetch();
    
    // PaÃ­ses por continente
    $continentQuery = "SELECT 
                        c.id,
                        c.name as continente,
                        COUNT(ue.id) as total_paises,
                        SUM(CASE WHEN ue.visitado = 0 THEN 1 ELSE 0 END) as deseados,
                        SUM(CASE WHEN ue.visitado = 1 THEN 1 ELSE 0 END) as visitados
                       FROM continentes c
                       LEFT JOIN usuario_eleccion ue ON c.id = ue.id_continente AND ue.user_id = :user_id
                       WHERE c.flag = 1
                       GROUP BY c.id, c.name
                       HAVING total_paises > 0
                       ORDER BY total_paises DESC";
    
    $continentStmt = $conn->prepare($continentQuery);
    $continentStmt->bindParam(':user_id', $userId);
    $continentStmt->execute();
    $porContinente = $continentStmt->fetchAll();
    
    // Ãšltimos paÃ­ses agregados
    $recentQuery = "SELECT ue.id, ue.id_pais, ue.nombre_pais, ue.nombre_continente, 
                           ue.visitado, p.emoji
                    FROM usuario_eleccion ue
                    LEFT JOIN paises p ON ue.id_pais = p.id
                    WHERE ue.user_id = :user_id
                    ORDER BY ue.id DESC
                    LIMIT 5";
    
    $recentStmt = $conn->prepare($recentQuery);
    $recentStmt->bindParam(':user_id', $userId);
    $recentStmt->execute();
    $ultimosPaises = $recentStmt->fetchAll();
    
    // Continente con mÃ¡s paÃ­ses deseados
    $topDeseadoQuery = "SELECT nombre_continente, COUNT(*) as cantidad
                        FROM usuario_eleccion
                        WHERE user_id = :user_id AND visitado = 0
                        GROUP BY nombre_continente
                        ORDER BY cantidad DESC
                        LIMIT 1";
    
    $topDeseadoStmt = $conn->prepare($topDeseadoQuery);
    $topDeseadoStmt->bindParam(':user_id', $userId);
    $topDeseadoStmt->execute();
    $topDeseado = $topDeseadoStmt->fetch();
    
    // Continente con mÃ¡s paÃ­ses visitados
    $topVisitadoQuery = "SELECT nombre_continente, COUNT(*) as cantidad
                         FROM usuario_eleccion
                         WHERE user_id = :user_id AND visitado = 1
                         GROUP BY nombre_continente
                         ORDER BY cantidad DESC
                         LIMIT 1";
    
    $topVisitadoStmt = $conn->prepare($topVisitadoQuery);
    $topVisitadoStmt->bindParam(':user_id', $userId);
    $topVisitadoStmt->execute();
    $topVisitado = $topVisitadoStmt->fetch();
    
    sendSuccess([
        'resumen' => [
            'total_paises' => (int)$stats['total_paises'],
            'total_deseados' => (int)$stats['total_deseados'],
            'total_visitados' => (int)$stats['total_visitados'],
            'porcentaje_visitados' => $stats['total_paises'] > 0 
                ? round(($stats['total_visitados'] / $stats['total_paises']) * 100, 2) 
                : 0
        ],
        'por_continente' => array_map(function($c) {
            return [
                'id' => (int)$c['id'],
                'continente' => $c['continente'],
                'total_paises' => (int)$c['total_paises'],
                'deseados' => (int)$c['deseados'],
                'visitados' => (int)$c['visitados']
            ];
        }, $porContinente),
        'ultimos_agregados' => $ultimosPaises,
        'favoritos' => [
            'continente_mas_deseado' => $topDeseado ? $topDeseado['nombre_continente'] : null,
            'cantidad_deseados' => $topDeseado ? (int)$topDeseado['cantidad'] : 0,
            'continente_mas_visitado' => $topVisitado ? $topVisitado['nombre_continente'] : null,
            'cantidad_visitados' => $topVisitado ? (int)$topVisitado['cantidad'] : 0
        ]
    ], "EstadÃ­sticas obtenidas exitosamente");
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
