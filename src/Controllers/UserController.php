<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\WorkingHour;
use Core\Session\Session;
use Core\Validation\Validator;
use Throwable;

class UserController
{
    public function __construct(
        private Session $session
    ) {}

    public function index() 
    {
        $users = (new User)
            ->select()
            ->get();

        response(render('user', [
            'users' => $users
        ]))->send();
    }

    public function store() 
    {
        $validator = new Validator(
            [
                'name' => ['required', 'string', 'min:3', 'max:150'],
                'email' => ['required', 'string', 'email', 'min:5', 'max:300'],
                'start_date' => ['required', 'date'],
                'is_admin' => ['required', 'string'],
                'hourly_salary' => ['required', 'string'],
                'password' => ['required', 'string', 'min:3', 'max:150'],      
            ],
            $_POST
        );

        if ($validator->fails()) {
            $this->redirectWithValidationErrors($validator, 'new-user-modal');
        }

        try {
            extract($_POST);

            $user = new User();

            $user->name = $name;
            $user->email = $email;
            $user->start_date = $start_date;
            $user->is_admin = $is_admin;
            $user->hourly_salary = $hourly_salary;
            $user->password = password_hash($password, PASSWORD_DEFAULT);

            $user->insert();
        } catch (Throwable $th) {
            $this->session->flash('error', 'Ocorreu um erro ao editar usuário!');
            redirect('/users');
        }

        $this->session->flash('success', 'Usuário criado com sucesso!');
        redirect('/users');
    }

    public function update() 
    {
        $validator = new Validator(
            [
                'id' => ['required', 'string'],
                'name' => ['required', 'string', 'min:3', 'max:150'],
                'email' => ['required', 'string', 'email', 'min:5', 'max:300'],
                'start_date' => ['required', 'date'],
                'is_admin' => ['required', 'string'],
                'hourly_salary' => ['required', 'string'],
            ],
            $_POST
        );

        if ($validator->fails()) {
            $this->redirectWithValidationErrors($validator, 'edit-user-modal');
        }

        try {
            extract($_POST);

            $user = (new User())
                ->select()
                ->where(['id' => $id])
                ->first();

            if (!$user) {
                $this->session->flash('error', 'Usuário não encontrado.');
                redirect('/users');
            }

            $user->name = $name;
            $user->email = $email;
            $user->start_date = $start_date;
            $user->is_admin = $is_admin;
            $user->hourly_salary = $hourly_salary;

            $user->update();
        } catch (Throwable $th) {
            $this->session->flash('error', 'Ocorreu um erro ao editar usuário!');
            redirect('/users');
        }

        $this->session->flash('success', 'Usuário editado com sucesso!');
        redirect('/users');
    }

    public function delete()
    {
        $validator = new Validator(
            [
                'id' => ['required', 'string'],
            ],
            $_POST
        );

        if ($validator->fails()) {
            $this->redirectWithValidationErrors($validator, 'delete-user-modal');
        }

        try {
            $id = $_POST['id'];

            $user = (new User())
                ->select()
                ->where(['id' => $id])
                ->first();

            if (!$user) {
                $this->session->flash('error', 'Usuario nao encontrado.');
                redirect('/users');
            }

            (new WorkingHour())
                ->deleteWhere(['user_id' => $id]);

            $user->delete();

            $this->session->flash('success', 'Usuario excluido com sucesso!');
        } catch (Throwable $th) {
            $this->session->flash('error', 'Ocorreu um erro ao excluir usuario!');
            redirect('/users');
        }

        redirect('/users');
    }

    private function redirectWithValidationErrors(Validator $validator, string $modal): never
    {
        $errors = $validator->getErrors();
        $firstFieldErrors = reset($errors);

        $this->session->withErrors($errors);
        $this->session->input($_POST);
        $this->session->flash('error', $firstFieldErrors[0] ?? 'Existem campos inválidos no formulário.');
        $this->session->flash('user_modal', $modal);

        redirect('/users');
    }
}
