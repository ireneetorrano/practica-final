<?php
/**
 * API para logout de usuarios
 */

require_once '../../config/database.php';
require_once '../../config/utils.php';

setCorsHeaders();

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError("MÃ©todo no permitido", 405);
}

try {
    session_start();
    
    // Destruir todas las variables de sesiÃ³n
    $_SESSION = array();
    
    // Destruir la cookie de sesiÃ³n
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    // Destruir la sesiÃ³n
    session_destroy();
    
    sendSuccess([], "SesiÃ³n cerrada exitosamente");
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
