<?php

declare(strict_types=1);

use Core\Auth\Authentication;
use Core\Container\Container;
use Core\Http\Redirect;
use Core\Http\Response;
use Core\Http\View;
use Core\Session\Session;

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

if (!function_exists('abort')) {
    function abort(int $code = 404): never
    {
        http_response_code($code);

        require view('fallback');

        exit;
    }
}

if (!function_exists('partial')) {
    function partial(string $view): string
    {
        return view("/includes/{$view}");
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): never
    {
        (new Redirect($path))->send();

        exit;
    }
}

if (!function_exists('flash')) {
    function flash(string $key)
    {
        return container(Session::class)->getFlash($key) ?? null;
    }
}

if (!function_exists('old')) {
    function old(string $key)
    {
        return container(Session::class)->old($key) ?? null;
    }
}

if (!function_exists('user')) {
    function user()
    {
        return container(Authentication::class)->user();
    }
}

if (!function_exists('is_admin')) {
    function is_admin()
    {
        return container(Authentication::class)->user()->is_admin === 1;
    }
}

if (!function_exists('is_router')) {
    function is_router(string $router)
    {
        $search_router = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        return $search_router === $router;
    }
}

if (!function_exists('render')) {
    function render(string $view, array $data = [], string $template = 'default')
    {
        return (new View($template))
            ->render(
                $view, 
                $data
            );
    }
}

if (!function_exists('response')) {
    function response(mixed $content = '', int $statusCode = Response::OK, array $headers = []): Response
    {
        return new Response($content, $statusCode, $headers);
    }
}
