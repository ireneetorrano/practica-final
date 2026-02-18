<?php
require_once 'connection.php';

header('Content-Type: application/json');

$query = $_GET['q'] ?? '';

if (strlen($query) < 3) {
    echo json_encode([]);
    exit;
}

try {
    $pdo = new PDO($dsn, $user, $password, $options);
    $term = "%$query%";

    $stmt = $pdo->prepare("
        SELECT 'country' as type, id, name, image_url, population, continent_id as parent_id FROM countries WHERE name LIKE ?
        UNION
        SELECT 'city' as type, id, name, image_url, population, country_id as parent_id FROM cities WHERE name LIKE ?
    ");
    $stmt->execute([$term, $term]);
    
    echo json_encode($stmt->fetchAll());

} catch (\PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
