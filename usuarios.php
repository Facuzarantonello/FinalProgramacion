<?php
session_start();
require_once "controllers/AuthController.php";
require_once "controllers/UserController.php";

$authController = new AuthController();
$authController->checkAdmin();

$userController = new UserController();

$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

switch ($action) {
    case 'create':
        $userController->create();
        break;
    case 'edit':
        if ($id) $userController->edit($id);
        break;
    case 'delete':
        if ($id) $userController->delete($id);
        break;
    default:
        $userController->index();
        break;
}
?>