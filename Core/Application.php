<?php

declare(strict_types=1);

namespace Core;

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
    }
}