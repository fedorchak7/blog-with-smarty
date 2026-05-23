<?php

declare(strict_types=1);

namespace App\Core;

use Smarty\Smarty;

class SmartyFactory
{
    public static function create(): Smarty
    {
        $config = require __DIR__ . '/../../config/smarty.php';

        $smarty = new Smarty();
        $smarty->setTemplateDir($config['template_dir']);
        $smarty->setCompileDir($config['compile_dir']);
        $smarty->setCacheDir($config['cache_dir']);
        $smarty->caching = $config['caching'];
        $smarty->assign('currentYear', date('Y'));
        $smarty->assign('appUrl', $_ENV['APP_URL'] ?? 'http://localhost:8080');

        return $smarty;
    }
}
