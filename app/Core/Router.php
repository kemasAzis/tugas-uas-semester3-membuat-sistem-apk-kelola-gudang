<?php

class Router {
    private $routes = [];

    public function get($uri, $action, $middleware = []) {
        $this->routes['GET'][$uri] = compact('action', 'middleware');
    }

    public function post($uri, $action, $middleware = []) {
        $this->routes['POST'][$uri] = compact('action', 'middleware');
    }

    public function run() {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        if (!isset($this->routes[$method][$uri])) {
            die("404 - Page Not Found");
        }

        $route = $this->routes[$method][$uri];

        Middleware::handle($route['middleware']);

        list($controller, $methodAction) = explode('@', $route['action']);
        (new $controller)->$methodAction();
    }
}
