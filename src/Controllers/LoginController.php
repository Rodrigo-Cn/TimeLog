<?php

namespace App\Controllers;

class LoginController
{
    public function __construct() {}

    public function index()
    {
        require dirname(__DIR__, 2) . '/resources/views/login.php';
    }
}