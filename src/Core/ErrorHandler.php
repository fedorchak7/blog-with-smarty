<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

class ErrorHandler
{
    public static function register(): void
    {
        set_exception_handler([self::class, 'handleException']);
    }

    public static function handleException(Throwable $exception): void
    {
        http_response_code(500);

        error_log($exception->getMessage() . "\n" . $exception->getTraceAsString());

        $smarty = SmartyFactory::create();
        $smarty->assign('pageTitle', '500 Server Error');

        $showDetails = $_ENV['APP_DEBUG'] === 'true';
        $smarty->assign('message', $showDetails ? $exception->getMessage() : 'Internal server error');
        $smarty->assign('showDetails', $showDetails);

        $smarty->display('errors/500.tpl');
    }
}
