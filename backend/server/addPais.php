<?php
require_once 'connection.php';

header('Content-Type: application/json');

try {
        $pdo = new PDO($dsn, $user, $password, $options);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true) ?: [];

        $user_id    = $input['user_id'] ?? ($_POST['user_id'] ?? null);
        $id_continente = $input['id_continente'] ?? ($_POST['id_continente'] ?? null);
        $nombre_continente = $input['nombre_continente'] ?? ($_POST['nombre_continente'] ?? '');
        $id_pais   = $input['id_pais'] ?? ($_POST['id_pais'] ?? '');
        $nombre_pais   = $input['nombre_pais'] ?? ($_POST['nombre_pais'] ?? '');
        // Capturamos el valor booleano (si no se envia, por defecto es 0)
        $visitado   = isset($input['visitado']) || isset($_POST['visitado']) ? 1 : 0;

        if (!$user_id || !$id_continente || !$nombre_continente || !$id_pais || !$nombre_pais) {
            echo json_encode([
                'success' => false,
                'message' => 'Faltan datos para guardar el pais.'
            ]);
            exit;
        }

        $sql = "INSERT INTO usuario_eleccion (user_id, id_continente, nombre_continente, id_pais, nombre_pais, visitado) 
                VALUES (:u_id, :id_cont, :n_cont, :id_pais, :n_pais, :vis)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':u_id'     => $user_id,
            ':id_cont'  => $id_continente,
            ':n_cont'   => $nombre_continente,
            ':id_pais'  => $input['id_pais'] ?? ($_POST['id_pais'] ?? null),
            ':n_pais'   => $input['nombre_pais'] ?? ($_POST['nombre_pais'] ?? ''),
            ':vis'      => $es_especial
        ]);

        echo json_encode([
            'success' => true,
            'message' => 'Pais guardado correctamente.'
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
