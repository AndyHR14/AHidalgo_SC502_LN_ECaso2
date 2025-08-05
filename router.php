<?php
require_once 'app/controllers/AuthController.php';
require_once 'app/controllers/CitasController.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

$auth = new AuthController();
$citas = new CitasController();

switch ($action) {
    case 'login':
        $auth->login();
        break;
    case 'register':
        $auth->register();
        break;
    case 'createCitas':
        $citas->create();
        break;
    case 'listCitas':
        $citas->list();
        break;
    case 'showCitas':
        $citas->show();
        break;
    case 'updateCitas':
        $citas->update();
        break;
    case 'deleteCitas':
        $citas->delete();
        break;
    
    default:
        echo json_encode(['status' => 'error', 'message' => 'Ruta no encontrada']);
        break;
}