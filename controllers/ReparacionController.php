<?php
require_once "models/ReparacionModel.php";
require_once "models/AutoModel.php";

class ReparacionController {
    private $reparacionModel;
    private $autoModel;
    
    public function __construct() {
        $this->reparacionModel = new ReparacionModel();
        $this->autoModel = new AutoModel();
    }
    
    public function index() {
        $reparaciones = $this->reparacionModel->getAllReparaciones();
        include "views/reparaciones/list.php";
    }
    
    public function create() {
        $autos = $this->autoModel->getAllAutos();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'auto_id' => $_POST['auto_id'],
                'descripcion' => $_POST['descripcion'],
                'acciones_realizadas' => $_POST['acciones_realizadas'],
                'costo' => $_POST['costo'],
                'fecha_realizacion' => $_POST['fecha_realizacion']
            ];
            
            if ($this->reparacionModel->createReparacion($data)) {
                $_SESSION['success'] = "Reparación creada correctamente";
                header("Location: reparaciones.php");
                exit();
            } else {
                $error = "Error al crear la reparación";
            }
        }
        include "views/reparaciones/form.php";
    }
    
    public function edit($id) {
        $reparacion = $this->reparacionModel->getReparacionById($id);
        $autos = $this->autoModel->getAllAutos();
        
        if (!$reparacion) {
            $_SESSION['error'] = "Reparación no encontrada";
            header("Location: reparaciones.php");
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'auto_id' => $_POST['auto_id'],
                'descripcion' => $_POST['descripcion'],
                'acciones_realizadas' => $_POST['acciones_realizadas'],
                'costo' => $_POST['costo'],
                'fecha_realizacion' => $_POST['fecha_realizacion']
            ];
            
            if ($this->reparacionModel->updateReparacion($id, $data)) {
                $_SESSION['success'] = "Reparación actualizada correctamente";
                header("Location: reparaciones.php");
                exit();
            } else {
                $error = "Error al actualizar la reparación";
            }
        }
        include "views/reparaciones/form.php";
    }
    
    public function delete($id) {
        if ($this->reparacionModel->deleteReparacion($id)) {
            $_SESSION['success'] = "Reparación eliminada correctamente";
        } else {
            $_SESSION['error'] = "Error al eliminar la reparación";
        }
        header("Location: reparaciones.php");
        exit();
    }
}
?>