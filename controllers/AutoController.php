<?php
require_once "models/AutoModel.php";
require_once "models/ReparacionModel.php";

class AutoController {
    private $autoModel;
    private $reparacionModel;
    
    public function __construct() {
        $this->autoModel = new AutoModel();
        $this->reparacionModel = new ReparacionModel();
    }
    
    public function index() {
        // Verificar si hay búsqueda
        $terminoBusqueda = $_GET['buscar'] ?? '';
        
        if (!empty($terminoBusqueda)) {
            // Si hay término de búsqueda, buscar autos
            $autos = $this->autoModel->buscarAutos($terminoBusqueda);
            $modoBusqueda = true;
        } else {
            // Si no hay búsqueda, mostrar todos los autos
            $autos = $this->autoModel->getAllAutos();
            $modoBusqueda = false;
        }
        
        // Pasar variables a la vista
        include "views/autos/list.php";
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'patente' => $_POST['patente'],
                'marca' => $_POST['marca'],
                'modelo' => $_POST['modelo'],
                'ano' => $_POST['ano'],
                'color' => $_POST['color'],
                'dueno_nombre' => $_POST['dueno_nombre'], 
                'dueno_telefono' => $_POST['dueno_telefono'],
                'fecha_ingreso' => $_POST['fecha_ingreso'],
                'estado' => $_POST['estado']
            ];
            
            if ($this->autoModel->createAuto($data)) {
                $_SESSION['success'] = "Auto creado correctamente";
                header("Location: autos.php");
                exit();
            } else {
                $error = "Error al crear el auto";
            }
        }
        include "views/autos/form.php";
    }
    
    public function edit($id) {
        $auto = $this->autoModel->getAutoById($id);
        
        if (!$auto) {
            $_SESSION['error'] = "Auto no encontrado";
            header("Location: autos.php");
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'patente' => $_POST['patente'],
                'marca' => $_POST['marca'],
                'modelo' => $_POST['modelo'],
                'ano' => $_POST['ano'],
                'color' => $_POST['color'],
                'dueno_nombre' => $_POST['dueno_nombre'],
                'dueno_telefono' => $_POST['dueno_telefono'],
                'estado' => $_POST['estado']
            ];
            
            if ($this->autoModel->updateAuto($id, $data)) {
                $_SESSION['success'] = "Auto actualizado correctamente";
                header("Location: autos.php");
                exit();
            } else {
                $error = "Error al actualizar el auto";
            }
        }
        include "views/autos/form.php";
    }
    
    public function delete($id) {
        if ($this->autoModel->deleteAuto($id)) {
            $_SESSION['success'] = "Auto eliminado correctamente";
        } else {
            $_SESSION['error'] = "Error al eliminar el auto";
        }
        header("Location: autos.php");
        exit();
    }
    
    public function historial($id) {
        $auto = $this->autoModel->getAutoById($id);
        $reparaciones = $this->reparacionModel->getReparacionesByAuto($id);
        
        if (!$auto) {
            $_SESSION['error'] = "Auto no encontrado";
            header("Location: autos.php");
            exit();
        }
        
        include "views/autos/historial.php";
    }
}
?>