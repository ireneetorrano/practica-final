<?php
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $pdo = new PDO($dsn, $user, $password, $options);

    // Comprobamos si la solicitud se realizo mediante POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true) ?: [];

        // Obtenemos los datos del array $_POST o del JSON
        $user_login = $input['username'] ?? ($_POST['username'] ?? '');
        $user_pass  = $input['password'] ?? ($_POST['password'] ?? '');

        if (empty($user_login) || empty($user_pass)) {
            echo json_encode([
                'success' => false,
                'message' => 'Por favor, completa todos los campos.'
            ]);
        } else {
            // Buscamos al usuario por su nombre de usuario
            $stmt = $pdo->prepare("SELECT id, password_hash FROM usuarios WHERE username = ?");
            $stmt->execute([$user_login]);
            $usuario = $stmt->fetch();

            // Verificamos el hash de la contrasena
            if ($usuario && password_verify($user_pass, $usuario['password_hash'])) {
                echo json_encode([
                    'success' => true,
                    'userId' => (int)$usuario['id'],
                    'message' => 'Login exitoso. Bienvenido.',
                    'usuario_id' => $usuario['id']
                ]);
                // Aqui podrias redirigir o iniciar sesion
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Usuario o contrasena incorrectos.'
                ]);
            }
        }
    }
} catch (\PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error de conexion: ' . $e->getMessage()
    ]);
}
?>
