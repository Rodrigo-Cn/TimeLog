<?php

namespace Core\Middlewares;

use InvalidArgumentException;

class Middleware
{
    private static array $globalMiddlewares = [
        InitUserMiddleware::class
    ];

    private static array $middlewares = [
        'auth' => CheckAuthenticationMiddleware::class,
        'is_admin' => CheckAdminRule::class
    ];

    public static function getGlobalMiddlewares(): array
    {
        return self::$globalMiddlewares;
    }

    public static function getMiddlewares(): array
    {
        return self::$middlewares;
    }

    public static function getMiddleware(string $key): string
    {
        if (!isset(self::$middlewares[$key])) {
            throw new InvalidArgumentException("Middleware '{$key}' não encontrado.");
        }

        return self::$middlewares[$key];
    }
}