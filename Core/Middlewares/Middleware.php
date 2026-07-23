<?php

namespace Core\Middlewares;

class Middleware
{
    private static array $globalMiddlewares = [];

    public static function getGlobalMiddlewares(): array
    {
        return self::$globalMiddlewares;
    }
}