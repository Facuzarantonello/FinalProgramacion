<?php
require_once "models/UserModel.php";

class UserController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    public function index() {
        $users = $this->userModel->getAllUsers();
        include "views/usuarios/list.php";
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'username' => $_POST['username'],
                'password' => $_POST['password'],
                'nombre' => $_POST['nombre'],
                'email' => $_POST['email'],
                'rol' => $_POST['rol']
            ];
            
            if ($this->userModel->createUser($data)) {
                $_SESSION['success'] = "Usuario creado correctamente";
                header("Location: usuarios.php");
                exit();
            } else {
                $error = "Error al crear el usuario";
            }
        }
        include "views/usuarios/form.php";
    }
    
    public function edit($id) {
        $user = $this->userModel->getUserById($id);
        
        if (!$user) {
            $_SESSION['error'] = "Usuario no encontrado";
            header("Location: usuarios.php");
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'username' => $_POST['username'],
                'nombre' => $_POST['nombre'],
                'email' => $_POST['email'],
                'rol' => $_POST['rol']
            ];
            
            if ($this->userModel->updateUser($id, $data)) {
                $_SESSION['success'] = "Usuario actualizado correctamente";
                header("Location: usuarios.php");
                exit();
            } else {
                $error = "Error al actualizar el usuario";
            }
        }
        include "views/usuarios/form.php";
    }
    
    public function delete($id) {
        if ($this->userModel->deleteUser($id)) {
            $_SESSION['success'] = "Usuario eliminado correctamente";
        } else {
            $_SESSION['error'] = "Error al eliminar el usuario";
        }
        header("Location: usuarios.php");
        exit();
    }
}
?>