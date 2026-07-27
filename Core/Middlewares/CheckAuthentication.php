<?php

namespace Core\Middlewares;

use Core\Auth\Authentication;
use Core\Session\Session;

class CheckAuthentication
{
    public function __construct(
        private Authentication $authentication,
        private Session $session
    ) {}

    public function handle(): void
    {
        if (empty($this->authentication->user())) {
            $this->session->flash('error', 'Realize o login do seu usuário');
            redirect('/login');
        }
    }
}