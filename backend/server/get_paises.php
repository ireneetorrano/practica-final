<?php
require_once 'connection.php';

header('Content-Type: application/json');

$continente_id = $_GET['region_id'] ?? null;

try {
    $pdo = new PDO($dsn, $user, $password, $options);
    
    if ($continente_id) {
        $stmt = $pdo->prepare("SELECT * FROM paises WHERE region_id = ?");
        $stmt->execute([$continente_id]);
    } else {
        $stmt = $pdo->query("SELECT * FROM paises");
    }
    
    $paises = $stmt->fetchAll();
    echo json_encode($paises);

} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
