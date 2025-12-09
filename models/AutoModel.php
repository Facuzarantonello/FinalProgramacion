<?php
require_once "config/database.php";

class AutoModel {
    private $conn;
    private $table_name = "autos";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAllAutos() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE activo = 1 ORDER BY fecha_ingreso DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAutoById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id AND activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAutoByPatente($patente) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE patente = :patente AND activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':patente', $patente);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createAuto($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (patente, marca, modelo, ano, color, dueno_nombre, dueno_telefono, fecha_ingreso, estado) 
                  VALUES (:patente, :marca, :modelo, :ano, :color, :dueno_nombre, :dueno_telefono, :fecha_ingreso, :estado)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':patente', $data['patente']);
        $stmt->bindParam(':marca', $data['marca']);
        $stmt->bindParam(':modelo', $data['modelo']);
        $stmt->bindParam(':ano', $data['ano']);
        $stmt->bindParam(':color', $data['color']);
        $stmt->bindParam(':dueno_nombre', $data['dueno_nombre']);
        $stmt->bindParam(':dueno_telefono', $data['dueno_telefono']);
        $stmt->bindParam(':fecha_ingreso', $data['fecha_ingreso']);
        $stmt->bindParam(':estado', $data['estado']);
        
        return $stmt->execute();
    }

    public function updateAuto($id, $data) {
        $query = "UPDATE " . $this->table_name . " 
                  SET patente = :patente, marca = :marca, modelo = :modelo, ano = :ano, 
                      color = :color, dueno_nombre = :dueno_nombre, dueno_telefono = :dueno_telefono,
                      estado = :estado
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':patente', $data['patente']);
        $stmt->bindParam(':marca', $data['marca']);
        $stmt->bindParam(':modelo', $data['modelo']);
        $stmt->bindParam(':ano', $data['ano']);
        $stmt->bindParam(':color', $data['color']);
        $stmt->bindParam(':dueno_nombre', $data['dueno_nombre']);
        $stmt->bindParam(':dueno_telefono', $data['dueno_telefono']);
        $stmt->bindParam(':estado', $data['estado']);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    public function deleteAuto($id) {
        $query = "UPDATE " . $this->table_name . " SET activo = 0 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    public function getTotalAutos() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function getAutosByEstado($estado) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE estado = :estado AND activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':estado', $estado);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarAutos($termino) {
        $query = "SELECT * FROM " . $this->table_name . " 
                WHERE activo = 1 
                AND (
                    patente LIKE :termino 
                    OR marca LIKE :termino 
                    OR modelo LIKE :termino 
                    OR dueno_nombre LIKE :termino
                    OR color LIKE :termino
                )
                ORDER BY fecha_ingreso DESC";
        
        $stmt = $this->conn->prepare($query);
        $termino = "%" . $termino . "%";
        $stmt->bindParam(':termino', $termino);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>