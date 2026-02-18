<?php
require_once 'connection.php';

header('Access-Control-Allow-Origin: http://localhost:4200');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Credentials: true');
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$action = $input['action'] ?? ($_GET['action'] ?? '');

function ensureUserExists(PDO $pdo, int $userId): void {
    if ($userId <= 0) {
        return;
    }

    $check = $pdo->prepare('SELECT id FROM usuarios WHERE id = ?');
    $check->execute([$userId]);
    if ($check->fetch()) {
        return;
    }

    $username = 'local_user_' . $userId;
    $passwordHash = password_hash('local_password', PASSWORD_BCRYPT);

    $insert = $pdo->prepare('INSERT INTO usuarios (id, username, password_hash) VALUES (?, ?, ?)');
    $insert->execute([$userId, $username, $passwordHash]);
}

try {
    $pdo = new PDO($dsn, $user, $password, $options);

    if ($action === 'add') {
        $user_id = intval($input['user_id'] ?? 0);
        $item_type = $input['item_type'] ?? 'country';
        $item_id = intval($input['item_id'] ?? 0);
        $list_type = $input['list_type'] ?? 'wishlist';

        if ($user_id <= 0 || $item_id <= 0 || $item_type !== 'country') {
            echo json_encode(['success' => false, 'message' => 'Invalid payload']);
            exit();
        }

        ensureUserExists($pdo, $user_id);

        $visitado = ($list_type === 'visited') ? 1 : 0;

        $stmtPais = $pdo->prepare(
            "SELECT p.id, p.name, p.region_id, c.name AS continent_name
             FROM paises p
             LEFT JOIN continentes c ON c.id = p.region_id
             WHERE p.id = ?"
        );
        $stmtPais->execute([$item_id]);
        $pais = $stmtPais->fetch();

        if (!$pais) {
            echo json_encode(['success' => false, 'message' => 'Country not found']);
            exit();
        }

        $stmtCheck = $pdo->prepare("SELECT id FROM usuario_eleccion WHERE user_id = ? AND id_pais = ?");
        $stmtCheck->execute([$user_id, $item_id]);
        $existing = $stmtCheck->fetch();

        if ($existing) {
            $stmtUpdate = $pdo->prepare(
                "UPDATE usuario_eleccion
                 SET visitado = ?, id_continente = ?, nombre_continente = ?, nombre_pais = ?
                 WHERE id = ?"
            );
            $ok = $stmtUpdate->execute([
                $visitado,
                $pais['region_id'],
                $pais['continent_name'],
                $pais['name'],
                $existing['id']
            ]);
        } else {
            $stmtInsert = $pdo->prepare(
                "INSERT INTO usuario_eleccion
                 (user_id, id_continente, nombre_continente, id_pais, nombre_pais, visitado)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $ok = $stmtInsert->execute([
                $user_id,
                $pais['region_id'],
                $pais['continent_name'],
                $item_id,
                $pais['name'],
                $visitado
            ]);
        }

        echo json_encode(['success' => (bool) $ok]);
        exit();
    }

    if ($action === 'remove') {
        $user_id = intval($input['user_id'] ?? 0);
        $item_type = $input['item_type'] ?? 'country';
        $item_id = intval($input['item_id'] ?? 0);
        $list_type = $input['list_type'] ?? 'wishlist';

        if ($user_id <= 0 || $item_id <= 0 || $item_type !== 'country') {
            echo json_encode(['success' => false, 'message' => 'Invalid payload']);
            exit();
        }

        ensureUserExists($pdo, $user_id);

        $visitado = ($list_type === 'visited') ? 1 : 0;

        $stmtDelete = $pdo->prepare(
            "DELETE FROM usuario_eleccion
             WHERE user_id = ? AND id_pais = ? AND visitado = ?"
        );
        $ok = $stmtDelete->execute([$user_id, $item_id, $visitado]);

        echo json_encode(['success' => (bool) $ok]);
        exit();
    }

    if ($action === 'get') {
        $user_id = intval($_GET['user_id'] ?? 0);
        $list_type = $_GET['list_type'] ?? 'wishlist';

        if ($user_id <= 0) {
            echo json_encode([]);
            exit();
        }

        ensureUserExists($pdo, $user_id);

        $visitado = ($list_type === 'visited') ? 1 : 0;

        $stmt = $pdo->prepare(
            "SELECT
                p.id,
                p.name,
                p.capital,
                p.population,
                p.iso2,
                p.region_id,
                c.name AS continent_name
             FROM usuario_eleccion ue
             INNER JOIN paises p ON p.id = ue.id_pais
             LEFT JOIN continentes c ON c.id = p.region_id
             WHERE ue.user_id = ? AND ue.visitado = ?
             ORDER BY p.name ASC"
        );
        $stmt->execute([$user_id, $visitado]);
        $rows = $stmt->fetchAll();

        $results = array_map(function ($row) {
            $iso2 = strtolower($row['iso2'] ?? '');
            $row['image_url'] = $iso2 ? "https://flagcdn.com/w320/{$iso2}.png" : null;
            return $row;
        }, $rows);

        echo json_encode($results);
        exit();
    }

    echo json_encode(['success' => false, 'message' => 'Invalid action']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
