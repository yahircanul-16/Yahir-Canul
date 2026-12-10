<?php
class Database {
    private $servidor = "localhost";
    private $base = "mi_base";
    private $usuario = "root";
    private $clave = "";
    private $conn;
    
    public function connect() {
        try {
            $this->conn = new PDO("mysql:host={$this->servidor};dbname={$this->base};charset=utf8", $this->usuario, $this->clave);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "       " . "<br>";
        } catch (PDOException $e) {
            echo "Error de conexión: " . $e->getMessage();
        }
        return $this->conn; 
    }
}
?> 
    