<?php

namespace App\Controllers;

use App\Models\User;
use Core\Auth\Authentication;
use Core\Session\Session;
use Core\Validation\Validator;

class LoginController
{
    public function __construct(
        private Session $session,
        private Authentication $auth
    ) {}

    public function index()
    {
        require view('login');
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

            if (!$this->auth->attempt($_POST['email'], $_POST['password'])) {
                $this->session->flash('error', 'Usuário ou senha incorretos');
                redirect('/login');
            }

            redirect('/');
        } else {
            $this->session->withErrors($validator->getErrors());
            $this->session->input($_POST);
            redirect('/login');
        }
    }
}