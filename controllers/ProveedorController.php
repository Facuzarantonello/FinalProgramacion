<?php
require_once "models/ProveedorModel.php";

class ProveedorController {
    private $proveedorModel;
    
    public function __construct() {
        $this->proveedorModel = new ProveedorModel();
    }
    
    public function index() {
        $proveedores = $this->proveedorModel->getAllProveedores();
        include "views/proveedores/list.php";
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'contacto' => $_POST['contacto'],
                'telefono' => $_POST['telefono'],
                'email' => $_POST['email'],
                'direccion' => $_POST['direccion']
            ];
            
            if ($this->proveedorModel->createProveedor($data)) {
                $_SESSION['success'] = "Proveedor creado correctamente";
                header("Location: proveedores.php");
                exit();
            } else {
                $error = "Error al crear el proveedor";
            }
        }
        include "views/proveedores/form.php";
    }
    
    public function edit($id) {
        $proveedor = $this->proveedorModel->getProveedorById($id);
        
        if (!$proveedor) {
            $_SESSION['error'] = "Proveedor no encontrado";
            header("Location: proveedores.php");
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'],
                'contacto' => $_POST['contacto'],
                'telefono' => $_POST['telefono'],
                'email' => $_POST['email'],
                'direccion' => $_POST['direccion']
            ];
            
            if ($this->proveedorModel->updateProveedor($id, $data)) {
                $_SESSION['success'] = "Proveedor actualizado correctamente";
                header("Location: proveedores.php");
                exit();
            } else {
                $error = "Error al actualizar el proveedor";
            }
        }
        include "views/proveedores/form.php";
    }
    
    public function delete($id) {
        if ($this->proveedorModel->deleteProveedor($id)) {
            $_SESSION['success'] = "Proveedor eliminado correctamente";
        } else {
            $_SESSION['error'] = "Error al eliminar el proveedor";
        }
        header("Location: proveedores.php");
        exit();
    }
    
    public function facturas($id) {
        $proveedor = $this->proveedorModel->getProveedorById($id);
        $transacciones = $this->proveedorModel->getTransaccionesByProveedor($id);
        $saldo = $this->proveedorModel->getSaldoProveedor($id);
        
        if (!$proveedor) {
            $_SESSION['error'] = "Proveedor no encontrado";
            header("Location: proveedores.php");
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'proveedor_id' => $id,
                'tipo' => $_POST['tipo'],
                'numero_factura' => $_POST['numero_factura'],
                'monto' => $_POST['monto'],
                'fecha' => $_POST['fecha'],
                'descripcion' => $_POST['descripcion']
            ];
            
            if ($this->proveedorModel->createTransaccion($data)) {
                $_SESSION['success'] = "Transacción registrada correctamente";
                header("Location: proveedores.php?action=facturas&id=" . $id);
                exit();
            } else {
                $error = "Error al registrar la transacción";
            }
        }
        include "views/proveedores/facturas.php";
    }
    
    public function deleteTransaccion($id, $transaccion_id) {
        if ($this->proveedorModel->deleteTransaccion($transaccion_id)) {
            $_SESSION['success'] = "Transacción eliminada correctamente";
        } else {
            $_SESSION['error'] = "Error al eliminar la transacción";
        }
        header("Location: proveedores.php?action=facturas&id=" . $id);
        exit();
    }
}
?>