<?php
session_start();
require_once "controllers/AuthController.php";
require_once "controllers/ReparacionController.php";

$authController = new AuthController();
$authController->checkAuth();

$reparacionController = new ReparacionController();

$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

switch ($action) {
    case 'create':
        $reparacionController->create();
        break;
    case 'edit':
        if ($id) $reparacionController->edit($id);
        break;
    case 'delete':
        if ($id) $reparacionController->delete($id);
        break;
    default:
        $reparacionController->index();
        break;
}
?>