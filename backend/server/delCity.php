<?php
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO($dsn, $user, $password, $options);

    // Procesar la eliminacion mediante POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true) ?: [];

        $usuario_id    = $input['usuario_id'] ?? ($_POST['usuario_id'] ?? null);
        $id_ciudad_api = $input['id_ciudad_api'] ?? ($_POST['id_ciudad_api'] ?? null);

        if (!$usuario_id || !$id_ciudad_api) {
            echo json_encode([
                'success' => false,
                'message' => 'Faltan datos para procesar la eliminacion.'
            ]);
            exit;
        }

        // Preparar la consulta de eliminacion
        $sql = "DELETE FROM usuario_ciudades 
                WHERE usuario_id = :u_id AND id_ciudad_api = :c_api";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':u_id'  => $usuario_id,
            ':c_api' => $id_ciudad_api
        ]);

        if ($stmt->rowCount() > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'La ciudad ha sido eliminada correctamente.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'No se encontro el registro o no tienes permiso para eliminarlo.'
            ]);
        }
    }
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error en la base de datos: ' . $e->getMessage()
    ]);
}
?>
