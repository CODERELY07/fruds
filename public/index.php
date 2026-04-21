<?php

use App\Controllers\RepairsController;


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
$router->add('GET', '', HomeController::class, 'index');       
$router->add('GET', 'login', AuthController::class, 'login');    
$router->add('GET', 'dashboard', DashboardController::class, 'index'); 
$router->add('POST', 'logout', AuthController::class, 'logout');
$router->add('GET', 'dashboard/repairs', RepairsController::class, 'index');
$router->add('POST', 'repairs/create', RepairsController::class, 'create');
$router->add('GET', 'repairs/view', RepairsController::class, 'show');
$router->add('PUT', 'repairs/update', RepairsController::class, 'update');
$router->add('DELETE', 'repairs/delete', RepairsController::class, 'delete');

// API route for fetching repair details
$router->add('GET', 'api/repairs/(\d+)', RepairsController::class, 'show');
$router->add('PUT', 'api/repairs/(\d+)', RepairsController::class, 'update');
$router->run($url);