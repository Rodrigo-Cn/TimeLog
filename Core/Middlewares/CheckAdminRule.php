<?php

namespace Core\Middlewares;

use Core\Auth\Authentication;
use Core\Session\Session;

class CheckAdminRule
{
    public function __construct(
        private Session $session
    ) {}

    public function handle(): void
    {
        if (!empty(container(Authentication::class)->user()) && container(Authentication::class)->user()->is_admin !== 1) {
            $this->session->flash('error', 'Você não tem permissão para acessar esta página.');
            redirect('/');
        }
    }
}
