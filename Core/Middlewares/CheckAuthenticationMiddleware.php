<?php

namespace Core\Middlewares;

use Core\Auth\Authentication;
use Core\Session\Session;

class CheckAuthenticationMiddleware
{
    public function __construct(
        private Session $session
    ) {}

    public function handle(): void
    {
        if (empty(container(Authentication::class)->user())) {
            $this->session->flash('error', 'Realize o login do seu usuário');
            redirect('/login');
        }
    }
}