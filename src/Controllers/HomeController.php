<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;

class HomeController extends Controller
{
    public function index(): void
    {
        $categoryModel = new Category();
        $categories    = $categoryModel->getWithLatestArticles(3);

        $this->render('home/index.tpl', [
            'categories' => $categories,
            'pageTitle'  => 'Blog — Home',
        ]);
    }
}
