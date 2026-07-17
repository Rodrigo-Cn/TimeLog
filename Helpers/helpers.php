<?php

declare(strict_types=1);

use Core\Container\Container;

if (!function_exists('dd')) {
    function dd(mixed ...$vars)
    {
        echo '<pre>';

        foreach ($vars as $var) {
            var_dump($var);
        }

        echo '</pre>';

        die();
    }
}

if (!function_exists('container')) {
    function container(mixed $id = null)
    {
        $container = Container::instance();

        if ($id !== null) {
            return $container->get($id);
        }

        return $container;
    }
}

if (!function_exists('basePath')) {
    function basePath(string $path = ''): string
    {
        return dirname(__DIR__) . '/' . $path;
    }
}

if (!function_exists('resourcePath')) {
    function resourcePath(string $path): string
    {
        return basePath('/resources/' . $path);
    }
}

if (!function_exists('view')) {
    function view(string $view): string
    {
        return resourcePath('/views/' . $view . '.php');
    }
}