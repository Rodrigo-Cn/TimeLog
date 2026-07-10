<?php

declare(strict_types=1);

namespace Core;

use Core\Router\Router;

class Application
{
    private array $bootstraps = [
        \Core\Bootstrap\LoadEnv::class,
    ];

    public function Bootstrap()
    {
        foreach($this->bootstraps as $bootstrap) {
            (new $bootstrap)->handle();
        }

        $this->handleRoute();
    }

    private function handleRoute()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];
        dd(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
        dd($_SERVER['REQUEST_METHOD']);
    }
}