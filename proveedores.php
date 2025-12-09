<?php
session_start();
require_once "controllers/AuthController.php";
require_once "controllers/ProveedorController.php";

$authController = new AuthController();
$authController->checkAuth();

$proveedorController = new ProveedorController();

$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;
$transaccion_id = $_GET['transaccion_id'] ?? null;

switch ($action) {
    case 'create':
        $proveedorController->create();
        break;
    case 'edit':
        if ($id) $proveedorController->edit($id);
        break;
    case 'delete':
        if ($id) $proveedorController->delete($id);
        break;
    case 'facturas':
        if ($id) $proveedorController->facturas($id);
        break;
    case 'delete_transaccion':
        if ($id && $transaccion_id) $proveedorController->deleteTransaccion($id, $transaccion_id);
        break;
    default:
        $proveedorController->index();
        break;
}
?>