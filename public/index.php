<?php


require_once __DIR__ . '/../vendor/autoload.php';

define('BASE_URL', '/fruds/public');

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\HomeController;

$uri = $_SERVER['REQUEST_URI'];

$basePath = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);

$url = str_ireplace($basePath, '', $uri);

$url = parse_url($url, PHP_URL_PATH);


$url = trim($url, '/');
$router = new Router();

// Define Routes
$router->add('', HomeController::class, 'index');       
$router->add('login', AuthController::class, 'login');    
$router->add('dashboard', DashboardController::class, 'index'); 
$router->add('logout', AuthController::class, 'logout');

$router->run($url);