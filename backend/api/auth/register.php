<?php
/**
 * API para registrar nuevos usuarios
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
    
    // Validaciones
    if (strlen($username) < 3) {
        sendError("El nombre de usuario debe tener al menos 3 caracteres");
    }
    
    if (strlen($password) < 6) {
        sendError("La contraseÃ±a debe tener al menos 6 caracteres");
    }
    
    // Verificar si el usuario ya existe
    $checkQuery = "SELECT id FROM usuarios WHERE username = :username";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bindParam(':username', $username);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() > 0) {
        sendError("El nombre de usuario ya estÃ¡ registrado", 409);
    }
    
    // Hashear la contraseÃ±a
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    
    // Insertar usuario
    $insertQuery = "INSERT INTO usuarios (username, password_hash) VALUES (:username, :password_hash)";
    $insertStmt = $conn->prepare($insertQuery);
    $insertStmt->bindParam(':username', $username);
    $insertStmt->bindParam(':password_hash', $passwordHash);
    
    if ($insertStmt->execute()) {
        $userId = $conn->lastInsertId();
        
        sendSuccess([
            'id' => $userId,
            'username' => $username
        ], "Usuario registrado exitosamente", 201);
    } else {
        sendError("Error al registrar usuario", 500);
    }
    
} catch (Exception $e) {
    sendError("Error en el servidor: " . $e->getMessage(), 500);
}
?>
