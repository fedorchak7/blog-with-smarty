<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Article;
use App\Models\Category;

class CategoryController extends Controller
{
    public function show(string $slug): void
    {
        $categoryModel = new Category();
        $category      = $categoryModel->findBySlug($slug);

        if (!$category) {
            http_response_code(404);
            $this->render('errors/404.tpl', ['pageTitle' => '404 Not Found']);
            return;
        }

        $articleModel = new Article();
        $sort         = in_array($_GET['sort'] ?? '', ['created_at', 'views_count'], true)
                        ? $_GET['sort']
                        : 'created_at';
        $perPage = 9;
        $total      = $articleModel->countByCategoryId($category['id']);
        $totalPages = (int) ceil($total / $perPage);
        $page = max(1, min($totalPages, (int) ($_GET['page'] ?? 1)));
        $articles   = $articleModel->getByCategoryId($category['id'], $sort, 'DESC', $page, $perPage);

        $this->render('category/show.tpl', [
            'category'   => $category,
            'articles'   => $articles,
            'page'       => $page,
            'totalPages' => $totalPages,
            'sort'       => $sort,
            'pageTitle'  => $category['name'],
        ]);
    }
}
