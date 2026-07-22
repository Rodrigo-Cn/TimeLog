<?php

declare(strict_types=1);

namespace Core\Bootstrap;

use Core\Session\Session;

class InitSession
{
    public function handle(): void
    {
        $session = container(Session::class);
        container()->set(Session::class, $session);
    }
}