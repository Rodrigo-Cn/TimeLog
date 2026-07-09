<?php

declare(strict_types=1);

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