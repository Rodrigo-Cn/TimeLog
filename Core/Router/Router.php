<?php

namespace Core\Router;

use Core\Middlewares\Middleware;

class Router
{
    private array $routes;

    public function get(string $uri, string $controller) {
        return $this->addMethod(
            $uri,
            $controller,
            'GET'
        );
    }

    public function post(string $uri, string $controller) {
        return $this->addMethod(
            $uri,
            $controller,
            'POST'
        );        
    }

    public function put(string $uri, string $controller) {
        return $this->addMethod(
            $uri,
            $controller,
            'PUT'
        );       
    }

    public function patch(string $uri, string $controller) {
        return $this->addMethod(
            $uri,
            $controller,
            'PATCH'
        );
    }

    public function delete(string $uri, string $controller) {
        return $this->addMethod(
            $uri,
            $controller,
            'DELETE'
        );
    }

    private function addMethod(string $uri, string $controller, string $method): self
    {
        $this->routes[] = [
            'uri' => $uri,
            'controller' => $controller,
            'method' => $method
        ];

        return $this;
    }

    public function findRoute(string $uri, string $method): void
    {
        foreach ($this->routes as $route) {
            if ($route['uri'] === $uri && $route['method'] === $method) {
                foreach ($route['middlewares'] ?? [] as $middleare) {
                    $this->callMiddleware($middleare);
                }

                $this-> callController($route['controller']);

                return;
            }
        }

        throw new \Exception('Route not found.');
    }

    public function only(mixed ...$middleares) 
    {
        $this->routes[array_key_last($this->routes)]['middlewares'] = $middleares;
    }

    private function callController(string $controller): void
    {
        [$class, $method] = explode('@', $controller);

        $class = "App\\Controllers\\{$class}";

        (new $class())->$method();
    }

    private function callMiddleware(string $middleware): void
    {
        $class = Middleware::getMiddleware($middleware);

        (new $class())->handle();
    }
}