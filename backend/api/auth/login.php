<?php
/**
 * API para login de usuarios
 */

require_once '../../config/database.php';
require_once '../../config/utils.php';

setCorsHeaders();

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError("MÃ©todo no permitido", 405);
}

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Obtener datos JSON
    $data = getJsonInput();
    
    // Validar campos requeridos
    validateRequired($data, ['username', 'password']);
    
    $username = trim($data['username']);
    $password = $data['password'];
    
    // Buscar usuario
    $query = "SELECT id, username, password_hash FROM usuarios WHERE username = :username";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        sendError("Usuario o contraseÃ±a incorrectos", 401);
    }
    
    $user = $stmt->fetch();
    
    // Verificar contraseÃ±a
    if (!password_verify($password, $user['password_hash'])) {
        sendError("Usuario o contraseÃ±a incorrectos", 401);
    }
    
    // Iniciar sesiÃ³n
    session_start();
    session_regenerate_id(true); // Regenerar ID de sesiÃ³n por seguridad
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    
    sendSuccess([
        'id' => $user['id'],
        'username' => $user['username'],
        'session_id' => session_id()
    ], "Inicio de sesiÃ³n exitoso");
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
