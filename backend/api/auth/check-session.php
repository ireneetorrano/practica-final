<?php
/**
 * API para verificar si hay sesiÃ³n activa
 */

require_once '../../config/database.php';
require_once '../../config/utils.php';

setCorsHeaders();

// Solo aceptar GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendError("MÃ©todo no permitido", 405);
}

try {
    session_start();
    
    if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
        sendSuccess([
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'authenticated' => true
        ], "SesiÃ³n activa");
    } else {
        sendSuccess([
            'authenticated' => false
        ], "No hay sesiÃ³n activa");
    }
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
