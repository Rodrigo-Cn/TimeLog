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