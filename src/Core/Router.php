<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $pattern, array $handler): void
    {
        $this->routes[] = [
            'method'  => 'GET',
            'pattern' => $this->toRegex($pattern),
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== strtoupper($method)) {
                continue;
            }

            if (preg_match($route['pattern'], $uri, $matches)) {
                $params = array_filter(
                    $matches,
                    fn($key) => !is_int($key),
                    ARRAY_FILTER_USE_KEY
                );

                [$class, $method] = $route['handler'];
                $controller = new $class();
                $controller->$method(...array_values($params));
                return;
            }
        }

        $this->render404();
    }

    private function render404(): void
    {
        http_response_code(404);

        $smarty = SmartyFactory::create();
        $smarty->assign('pageTitle', '404 Not Found');

        $smarty->display('errors/404.tpl');
    }

    private function toRegex(string $pattern): string
    {
        $regex = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[a-zA-Z0-9\-_]+)', $pattern);
        return '#^' . $regex . '$#';
    }
}
