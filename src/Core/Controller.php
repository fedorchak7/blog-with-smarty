<?php

declare(strict_types=1);

namespace App\Core;

use Smarty\Smarty;

abstract class Controller
{
    protected Smarty $smarty;

    public function __construct()
    {
        $this->smarty = SmartyFactory::create();
    }

    protected function render(string $template, array $data = []): void
    {
        foreach ($data as $key => $value) {
            $this->smarty->assign($key, $value);
        }
        $this->smarty->display($template);
    }
}
