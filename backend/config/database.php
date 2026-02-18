<?php
/**
 * Configuración de conexión a base de datos
 */
class Database {
    private $host = "localhost";
    private $db_name ="wish2go"; // Cambia esto por el nombre de tu BD
    private $username = "root";          // Cambia esto por tu usuario
    private $password = "";              // Cambia esto por tu contraseña
    private $conn;
    
    /**
     * Obtener conexión a la base de datos
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            echo "Error de conexión: " . $e->getMessage();
        }
        
        return $this->conn;
    }
}
?>
