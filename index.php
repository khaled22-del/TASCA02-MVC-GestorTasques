<?php
/**
 * Unic punt d'entrada de l'aplicacio (front controller). Totes les
 * peticions arriben aqui gracies al .htaccess, es carreguen les
 * classes necessaries a ma (sense Composer) i es passa el control al
 * Router.
 */

session_start();

require __DIR__ . '/config/Database.php';
require __DIR__ . '/helpers/FlashMessages.php';
require __DIR__ . '/helpers/Validator.php';
require __DIR__ . '/models/Tasca.php';
require __DIR__ . '/controllers/HomeController.php';
require __DIR__ . '/controllers/TaskController.php';
require __DIR__ . '/Router.php';

$router = new Router();

$home = new HomeController();
$tasquesController = new TaskController();

// Les rutes FIXES sempre es registren abans que les DINAMIQUES
// (/tasques/create abans que /tasques/{id}/edit), tal com demana
// l'enunciat, perque el Router les comprova en ordre de registre.
$router->get('/', [$home, 'index']);

$router->get('/tasques', [$tasquesController, 'index']);
$router->get('/tasques/create', [$tasquesController, 'create']);
$router->post('/tasques', [$tasquesController, 'store']);

$router->get('/tasques/{id}/edit', [$tasquesController, 'edit']);
$router->post('/tasques/{id}', [$tasquesController, 'update']);
$router->post('/tasques/{id}/delete', [$tasquesController, 'destroy']);

$router->dispatch();
