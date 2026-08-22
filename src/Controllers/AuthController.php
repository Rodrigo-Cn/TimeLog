<?php

namespace App\Controllers;

use Core\Auth\Authentication;
use Core\Session\Session;
use Core\Validation\Validator;

class AuthController
{
    public function __construct(
        private Session $session
    ) {}

    public function index()
    {
        response(render('login', [], 'empty'))->send();
    }

    public function authenticate()
    {
        $validator = new Validator(
            [
                'email' => [
                    'required',
                    'string',
                    'email',
                    'min:5',
                    'max:300',
                ],
                'password' => [
                    'required',
                    'string',
                    'min:1',
                ],
            ],
            $_POST
        );

        if ($validator->passes()) {

            if (!container(Authentication::class)->attempt($_POST['email'], $_POST['password'])) {
                $this->session->flash('error', 'Usuário ou senha incorretos');
                redirect('/login');
            }

            $user = container(Authentication::class)
                ->attachUser()
                ->user();

            if ($user->is_admin) {
                redirect('/month/report');
            } else {
                redirect('/');
            }
        } else {
            $this->session->withErrors($validator->getErrors());
            $this->session->input($_POST);
            redirect('/login');
        }
    }

    public function logout()
    {
        container(Authentication::class)->logout();
        redirect('/login');
    }
}
