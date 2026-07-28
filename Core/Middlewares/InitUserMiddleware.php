<?php

namespace Core\Middlewares;

use Core\Auth\Authentication;

class InitUserMiddleware
{
    public function __construct() {}

    public function handle(): void
    {
        container(Authentication::class)->attachUser();
    }
}