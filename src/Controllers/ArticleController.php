<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Article;
use App\Services\ViewCounter;

class ArticleController extends Controller
{
    public function show(string $slug): void
    {
        $articleModel = new Article();
        $article      = $articleModel->findBySlugWithCategories($slug);

        if (!$article) {
            http_response_code(404);
            $this->render('errors/404.tpl', ['pageTitle' => '404 Not Found']);
            return;
        }

        if ((new ViewCounter())->track($article['id'])) {
            $article['views_count']++;
        }

        $article['image'] = $articleModel->getValidImagePath($article['image']);

        $categoryIds = array_column($article['categories'], 'id');
        $related     = $articleModel->getRelated($article['id'], $categoryIds);

        $this->render('article/show.tpl', [
            'article'   => $article,
            'related'   => $related,
            'pageTitle' => $article['title'],
        ]);
    }
}
