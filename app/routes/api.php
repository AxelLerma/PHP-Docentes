<?php

require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../controllers/HealthController.php';
require_once __DIR__ . '/../controllers/DocentesControllers.php';



$router = new Router();

$healthController = new HealthController();
$docentesController = new DocenteController();

//Rutas de Healt
$router->get('/health', [$healthController, 'index']);
$router->get('/health/firebase', [$healthController, 'firebase']);

//Rutas de Docentes
$router->get('/docentes', [$docentesController, 'index']);
$router->get('/docentes/{id}', [$docentesController, 'show']);
$router->post('/docentes', [$docentesController, 'store']);
$router->patch('/docentes/{id}', [$docentesController, 'update']);
$router->delete('/docentes/{id}', [$docentesController, 'destroy']);
$router->patch('/docentes/{id}/toggle-active', [$docentesController, 'toggleActive']);


$router->dispatch();