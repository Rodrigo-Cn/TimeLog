<?php

namespace Core\Bootstrap;

use Core\Auth\Authentication;

class StartAuthentication
{
    public function __construct() {}

    public function handle(): void
    {
        $authentication = container(Authentication::class);
        container()->set(Authentication::class, $authentication);
    }
}