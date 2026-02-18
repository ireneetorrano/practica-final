<?php
require_once 'connection.php';

header('Content-Type: application/json');

$type = $_GET['type'] ?? ''; // continentes, paises, cities
$parent_id = $_GET['parent_id'] ?? null;

try {
    $pdo = new PDO($dsn, $user, $password, $options);

    if ($type === 'continentes') {
        $stmt = $pdo->query("SELECT * FROM continentes");
        echo json_encode($stmt->fetchAll());

    } elseif ($type === 'paises') {
        $sql = "SELECT * FROM paises";
        if ($parent_id) {
            $sql .= " WHERE continent_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$parent_id]);
        } else {
            $stmt = $pdo->query($sql);
        }
        echo json_encode($stmt->fetchAll());

    } elseif ($type === 'cities') {
        $sql = "SELECT * FROM cities";
        if ($parent_id) {
            $sql .= " WHERE country_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$parent_id]);
        } else {
            $stmt = $pdo->query($sql);
        }
        echo json_encode($stmt->fetchAll());
        
    } else {
        echo json_encode([]);
    }

} catch (\PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
