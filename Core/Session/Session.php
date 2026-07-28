<?php

namespace Core\Session;

class Session
{
    public function __construct() {
        session_start();
        $this->agedSession();
    }

    public function put(string $key, mixed $value): self
    {
        $keys = explode('.', $key);
        $session =& $_SESSION;

        while (count($keys) > 1) {
            $key = array_shift($keys);

            if (!isset($session[$key]) || !is_array($session[$key])) {
                $session[$key] = [];
            }

            $session =& $session[$key];
        }

        $session[array_shift($keys)] = $value;

        return $this;
    }

    public function get(string $key): mixed
    {
        $keys = explode('.', $key);
        $session = $_SESSION;

        while (count($keys) > 1) {
            $key = array_shift($keys);

            if (!isset($session[$key]) || !is_array($session[$key])) {
                return null;
            }

            $session = $session[$key];
        }

        return $session[array_shift($keys)] ?? null;
    }

    public function flash(string $key, mixed $value): self
    {
        $this->put('flash.new.' . $key, $value);

        return $this;
    }

    public function withErrors(array $errors): self
    {
        $this->flash('errors', $errors);

        return $this;
    }

    public function getFlash(string $key, mixed $default = null): mixed
    {
        return $this->get("flash.old.$key") ?? $default;
    }

    public function error(string $key): ?string
    {
        $error = $this->getFlash("errors.$key");

        return is_array($error) ? ($error[0] ?? null) : $error;
    }

    public function old(string $key, mixed $default = null): mixed
    {
        return $this->getFlash("input.$key") ?? $default;
    }

    public function input(array $input): self
    {
        $input = (new ManipulateInput($input))->handle();

        $this->flash('input', $input);

        return $this;
    }

    public function agedSession()
    {
        $this->put('flash.old', $this->get('flash.new') ?? []);
        $this->put('flash.new', []);
    }

    public function forget(string $key): self
    {
        $keys = explode('.', $key);
        $session =& $_SESSION;

        while (count($keys) > 1) {
            $key = array_shift($keys);

            if (!isset($session[$key]) || !is_array($session[$key])) {
                return $this;
            }

            $session =& $session[$key];
        }

        unset($session[array_shift($keys)]);

        return $this;
    }
}