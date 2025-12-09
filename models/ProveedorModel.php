<?php
require_once "config/database.php";

class ProveedorModel {
    private $conn;
    private $table_name = "proveedores";
    private $table_transacciones = "transacciones_proveedores";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAllProveedores() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE activo = 1 ORDER BY nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProveedorById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id AND activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createProveedor($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nombre, contacto, telefono, email, direccion) 
                  VALUES (:nombre, :contacto, :telefono, :email, :direccion)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':nombre', $data['nombre']);
        $stmt->bindParam(':contacto', $data['contacto']);
        $stmt->bindParam(':telefono', $data['telefono']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':direccion', $data['direccion']);
        
        return $stmt->execute();
    }

    public function updateProveedor($id, $data) {
        $query = "UPDATE " . $this->table_name . " 
                  SET nombre = :nombre, contacto = :contacto, telefono = :telefono, 
                      email = :email, direccion = :direccion
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':nombre', $data['nombre']);
        $stmt->bindParam(':contacto', $data['contacto']);
        $stmt->bindParam(':telefono', $data['telefono']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':direccion', $data['direccion']);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    public function deleteProveedor($id) {
        $query = "UPDATE " . $this->table_name . " SET activo = 0 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    public function getTotalProveedores() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    // Métodos para transacciones
    public function getTransaccionesByProveedor($proveedor_id) {
        $query = "SELECT * FROM " . $this->table_transacciones . " 
                  WHERE proveedor_id = :proveedor_id 
                  ORDER BY fecha DESC, id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':proveedor_id', $proveedor_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createTransaccion($data) {
        $query = "INSERT INTO " . $this->table_transacciones . " 
                  (proveedor_id, tipo, numero_factura, monto, fecha, descripcion) 
                  VALUES (:proveedor_id, :tipo, :numero_factura, :monto, :fecha, :descripcion)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':proveedor_id', $data['proveedor_id']);
        $stmt->bindParam(':tipo', $data['tipo']);
        $stmt->bindParam(':numero_factura', $data['numero_factura']);
        $stmt->bindParam(':monto', $data['monto']);
        $stmt->bindParam(':fecha', $data['fecha']);
        $stmt->bindParam(':descripcion', $data['descripcion']);
        
        return $stmt->execute();
    }

    public function deleteTransaccion($id) {
        $query = "DELETE FROM " . $this->table_transacciones . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    public function getTotalEgresos() {
        $query = "SELECT 
                    SUM(CASE 
                        WHEN tipo = 'factura' THEN monto
                        WHEN tipo = 'nota_debito' THEN monto
                        WHEN tipo = 'nota_credito' THEN -monto
                        ELSE 0 
                    END) as total_egresos
                FROM " . $this->table_transacciones;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total_egresos'] ? $result['total_egresos'] : 0;
    }

    public function getSaldoProveedor($proveedor_id) {
        $query = "SELECT 
                    SUM(CASE WHEN tipo IN ('factura', 'nota_debito') THEN monto ELSE 0 END) as total_debe,
                    SUM(CASE WHEN tipo IN ('pago', 'nota_credito') THEN monto ELSE 0 END) as total_haber
                  FROM " . $this->table_transacciones . " 
                  WHERE proveedor_id = :proveedor_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':proveedor_id', $proveedor_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>