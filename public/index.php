<?php

declare(strict_types=1);

use App\Models\User;
use Core\Application;


require_once __DIR__ . '/../vendor/autoload.php';

(new Application())->bootstrap();

$user = (new User());

dd($user->select()->get());