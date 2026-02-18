<?php
/**
 * Utilidades para el API
 */

/**
 * Configurar headers CORS para Angular
 */
function setCorsHeaders() {
    // Permite solicitudes desde el frontend Angular
    header("Access-Control-Allow-Origin: http://localhost:4200"); // Cambia al dominio de tu Angular
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    header("Access-Control-Allow-Credentials: true");
    header("Content-Type: application/json; charset=UTF-8");
    
    // Manejar preflight requests
    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
        http_response_code(200);
        exit();
    }
}

/**
 * Enviar respuesta JSON exitosa
 */
function sendSuccess($data = [], $message = "Operación exitosa", $code = 200) {
    http_response_code($code);
    echo json_encode([
        'success' => true,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

/**
 * Enviar respuesta JSON de error
 */
function sendError($message = "Error en la operación", $code = 400, $details = null) {
    http_response_code($code);
    $response = [
        'success' => false,
        'message' => $message
    ];
    
    if ($details !== null) {
        $response['details'] = $details;
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit();
}

/**
 * Validar token de sesión
 */
function validateToken($conn) {
    session_start();
    
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
        sendError("No autorizado. Inicia sesión primero.", 401);
    }
    
    return [
        'user_id' => $_SESSION['user_id'],
        'username' => $_SESSION['username']
    ];
}

/**
 * Obtener datos POST en formato JSON
 */
function getJsonInput() {
    $input = file_get_contents('php://input');
    return json_decode($input, true);
}

/**
 * Validar campos requeridos
 */
function validateRequired($data, $fields) {
    $missing = [];
    
    foreach ($fields as $field) {
        if (!isset($data[$field]) || trim($data[$field]) === '') {
            $missing[] = $field;
        }
    }
    
    if (!empty($missing)) {
        sendError("Campos requeridos faltantes: " . implode(', ', $missing), 400);
    }
}
?>
