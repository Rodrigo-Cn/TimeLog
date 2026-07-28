<?php

declare(strict_types=1);

namespace Core;

use Core\Middlewares\Middleware;
use Core\Router\Router;

class Application
{
    private array $bootstraps = [
        \Core\Bootstrap\Timezone::class,
        \Core\Bootstrap\LoadEnv::class,
        \Core\Bootstrap\InitSession::class,
        \Core\Bootstrap\StartAuthentication::class,
    ];

    public function Bootstrap()
    {
        foreach($this->bootstraps as $bootstrap) {
            (new $bootstrap)->handle();
        }

        $this->handleGlobalMidlewares();
        $this->handleRoute();
    }

    private function handleRoute()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];
        container()->get(Router::class)->findRoute($uri, $method);
    }

    private function handleGlobalMidlewares()
    {
        foreach (Middleware::getGlobalMiddlewares() as $middleware) {
            container($middleware)->handle();
        }
    }
}