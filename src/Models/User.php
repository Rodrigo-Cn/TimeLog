<?php

namespace App\Models;

class User extends Model
{
    protected static string $table = 'users';

    protected static array $fillable = [
        'id',
        'name',
        'password',
        'email',
        'start_date',
        'end_date',
        'is_admin',
        'hourly_salary',
    ];
}