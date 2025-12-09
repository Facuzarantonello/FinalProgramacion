<?php
require_once "config/database.php";

class ReparacionModel {
    private $conn;
    private $table_name = "reparaciones";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAllReparaciones() {
        $query = "SELECT r.*, a.patente, a.marca, a.modelo 
                  FROM " . $this->table_name . " r 
                  INNER JOIN autos a ON r.auto_id = a.id 
                  ORDER BY r.fecha_realizacion DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getReparacionById($id) {
        $query = "SELECT r.*, a.patente, a.marca, a.modelo 
                  FROM " . $this->table_name . " r 
                  INNER JOIN autos a ON r.auto_id = a.id 
                  WHERE r.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getReparacionesByAuto($auto_id) {
        $query = "SELECT r.*, a.patente, a.marca, a.modelo 
                  FROM " . $this->table_name . " r 
                  INNER JOIN autos a ON r.auto_id = a.id 
                  WHERE r.auto_id = :auto_id 
                  ORDER BY r.fecha_realizacion DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':auto_id', $auto_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createReparacion($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (auto_id, descripcion, acciones_realizadas, costo, fecha_realizacion) 
                  VALUES (:auto_id, :descripcion, :acciones_realizadas, :costo, :fecha_realizacion)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':auto_id', $data['auto_id']);
        $stmt->bindParam(':descripcion', $data['descripcion']);
        $stmt->bindParam(':acciones_realizadas', $data['acciones_realizadas']);
        $stmt->bindParam(':costo', $data['costo']);
        $stmt->bindParam(':fecha_realizacion', $data['fecha_realizacion']);
        
        return $stmt->execute();
    }

    public function updateReparacion($id, $data) {
        $query = "UPDATE " . $this->table_name . " 
                  SET auto_id = :auto_id, descripcion = :descripcion, 
                      acciones_realizadas = :acciones_realizadas, costo = :costo, 
                      fecha_realizacion = :fecha_realizacion
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':auto_id', $data['auto_id']);
        $stmt->bindParam(':descripcion', $data['descripcion']);
        $stmt->bindParam(':acciones_realizadas', $data['acciones_realizadas']);
        $stmt->bindParam(':costo', $data['costo']);
        $stmt->bindParam(':fecha_realizacion', $data['fecha_realizacion']);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    public function deleteReparacion($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    public function getTotalReparaciones() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function getTotalIngresos() {
        $query = "SELECT SUM(costo) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ? $result['total'] : 0;
    }
}
?>