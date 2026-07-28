<?php

namespace Core\Auth;

use App\Models\User;
use Core\Database\Database;
use Core\Session\Session;

class Authentication
{
    public function __construct(
        protected Database $database,
        protected Session $session,
    ) {}

    public function attempt(string $email, string $password): bool
    {
        $user = $this->getUserByEmail($email);

        if (!$user || !password_verify($password, $user->password)) {
            return false;
        }

        session_regenerate_id(true);

        $this->session->put('user.id', $user->id);

        return true;
    }

    private function getUserByEmail(string $email)
    {
        return (new User())
            ->select()
            ->where([
                'email' => $email,
            ])
            ->first();
    }

    private function getUserById(string|int $id)
    {
        return (new User())
            ->select()
            ->where([
                'id' => $id,
            ])
            ->first();
    }

    public function user()
    {
        if ($userId = $this->session->get('user.id')) {
            return $this->getUserById($userId);
        }

        return null;
    }

    public function logout()
    {
        $this->session->forget('user.id');
        session_regenerate_id(true);
    }
}