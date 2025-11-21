<?php 

require_once __DIR__ . '/../includes/app.php';

use MVC\Router;
use Controllers\AuthController;

$router = new Router();


// Login
$router->get('/auth', [AuthController::class, 'auth']);
$router->post('/auth', [AuthController::class, 'auth']);



$router->comprobarRutas();