<?php
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO($dsn, $user, $password, $options);
    
    // Select all continents
    $stmt = $pdo->query("SELECT * FROM continentes");
    $continentes = $stmt->fetchAll();
    
    echo json_encode($continentes);

} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
