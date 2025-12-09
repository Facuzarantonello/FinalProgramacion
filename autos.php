<?php
session_start();
require_once "controllers/AuthController.php";
require_once "controllers/AutoController.php";

$authController = new AuthController();
$authController->checkAuth();

$autoController = new AutoController();

$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

switch ($action) {
    case 'create':
        $autoController->create();
        break;
    case 'edit':
        if ($id) $autoController->edit($id);
        break;
    case 'delete':
        if ($id) $autoController->delete($id);
        break;
    case 'historial':
        if ($id) $autoController->historial($id);
        break;
    default:
        $autoController->index();
        break;
}
?>