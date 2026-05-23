<?php

declare(strict_types=1);

namespace App\Core;

use App\Controllers\ArticleController;
use App\Controllers\CategoryController;
use App\Controllers\HomeController;

class App
{
    private Router $router;

    public function __construct()
    {
        $this->loadEnv();
        ErrorHandler::register();
        $this->router = new Router();
        $this->registerRoutes();
    }

    public function run(): void
    {
        session_start();
        $this->router->dispatch(
            $_SERVER['REQUEST_METHOD'],
            $_SERVER['REQUEST_URI']
        );
    }

    private function loadEnv(): void
    {
        $path = __DIR__ . '/../../.env';
        if (!file_exists($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (str_starts_with(trim($line), '#') || trim($line) === '') {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);

            if ((str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
                $value = substr($value, 1, -1);
            }

            $_ENV[$key] = $value;
        }
    }

    private function registerRoutes(): void
    {
        $this->router->get('/', [HomeController::class, 'index']);
        $this->router->get('/category/{slug}', [CategoryController::class, 'show']);
        $this->router->get('/article/{slug}', [ArticleController::class, 'show']);
    }
}