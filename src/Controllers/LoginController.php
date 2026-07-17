<?php

namespace App\Controllers;

use App\Models\User;
use Core\Validation\Validator;

class LoginController
{
    public function __construct() {}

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

            $user = (new User())
                ->select()
                ->where([
                    'email' => $_POST['email']
                ])
                ->first();

            if (!$user) {
                dd('Usuário não encontrado');
            }

            if (!password_verify($_POST['password'], $user->password)) {
                dd('Senha inválida');
            }

            dd('Login realizado', $user);

        } else {
            dd($validator->getErrors());
        }
    }
}