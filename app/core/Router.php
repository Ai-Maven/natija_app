<?php
// app/core/Router.php
class Router {
    private $routes = [];

    public function add($route, $controller, $method) {
        $this->routes[$route] = ['controller' => $controller, 'method' => $method];
    }

    public function dispatch($url) {
        // Remove query string and clean URL
        $url = parse_url($url, PHP_URL_PATH);
        $url = trim($url, '/');
        
        // Default route
        if (empty($url)) {
            $url = 'home';
        }

        // Find matching route
        foreach ($this->routes as $route => $action) {
            if ($route === $url) {
                $this->callAction($action['controller'], $action['method']);
                return;
            }
        }

        // 404 - Route not found
        $this->notFound();
    }

    private function callAction($controller, $method) {
        $controllerFile = "../app/controllers/{$controller}.php";
        
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controllerInstance = new $controller();
            
            if (method_exists($controllerInstance, $method)) {
                $controllerInstance->$method();
            } else {
                $this->notFound();
            }
        } else {
            $this->notFound();
        }
    }

    private function notFound() {
        http_response_code(404);
        echo "Page not found";
        exit;
    }
}