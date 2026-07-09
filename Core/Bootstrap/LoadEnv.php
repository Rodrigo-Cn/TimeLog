<?php

declare(strict_types=1);

namespace Core\Bootstrap;

use Dotenv\Dotenv;

class LoadEnv
{
    public function handle(): void
    {
        $dotenv = Dotenv::createImmutable(dirname(__DIR__, 2));
        $dotenv->load();
    }
}