<?php 

require_once '../vendor/autoload.php';

use App\Controllers\HomeController;
use Core\Router;  

$router = new Router();

$url = $router->getUrl();
$router->run($url);

// echo '<pre>';
// print_r($router->getUrl()); 
// echo '</pre>';
