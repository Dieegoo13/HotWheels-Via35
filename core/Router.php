<?php
// hotwheels/app/Core/Router.php

namespace Core;

class Router
{
    protected $routes = [];

    public function __construct() 
    {
        $this->initRoutes();
    }

    public function getRoutes()
    {
        return $this->routes;
    }

    public function setRoutes(array $routes)
    {
        $this->routes = $routes;
    }


    public function initRoutes()
    {
        $routes = [

            'home' => [
                'route' => '/',
                'controller' => 'HomeController',
                'action' => 'index'
            ],


            'carros' => [
                'route' => '/carros',
                'controller' => 'CarrosController',
                'action' => 'index'
            ],


            'equipe_detalhes' => [
                'route' => '/equipes/{slug}',
                'controller' => 'EquipesController',
                'action' => 'detalhes'
            ],
        ];

        $this->setRoutes($routes);
    }


    public function run($url)
    {
        foreach ($this->routes as $route) {
            

            $pattern = $this->convertToRegex($route['route']);
            
            if (preg_match($pattern, $url, $matches)) {
                
 
                array_shift($matches);
                

                $controllerClass = "App\\Controllers\\" . $route['controller'];
                $controller = new $controllerClass();
                
               
                $action = $route['action'];
                call_user_func_array([$controller, $action], $matches);
                
                return;
            }
        }

        $this->notFound();
    }

    protected function convertToRegex($route)
    {
      
        $pattern = str_replace('/', '\/', $route);

        $pattern = preg_replace('/\{[a-zA-Z0-9_]+\}/', '([^/]+)', $pattern);
        
        return '#^' . $pattern . '$#';
    }


    protected function notFound()
    {
        http_response_code(404);
        echo "<h1>404 - Página não encontrada</h1>";
        echo "<p>A rota que você tentou acessar não existe.</p>";
        echo "<a href='/'>Voltar para Home</a>";
    }


    public function getUrl()
    {
        $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        

        $url = str_replace('/public', '', $url);
        

        if ($url !== '/' && substr($url, -1) === '/') {
            $url = rtrim($url, '/');
        }
        
        return $url;
    }
}