<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;

class Category extends Model
{
    protected string $table = 'categories';

    public function getWithLatestArticles(int $limit = 3): array
    {
        $stmt = $this->db->query(
            'SELECT DISTINCT c.*
             FROM categories c
             INNER JOIN article_category ac ON c.id = ac.category_id
             ORDER BY c.name'
        );
        $categories = $stmt->fetchAll();

        foreach ($categories as &$category) {
            // N+1 query on purpose for simplicity; production alternative: 1 query for categories + 1 query for all articles = 2 queries total
            $stmt = $this->db->prepare(
                'SELECT a.*
                 FROM articles a
                 INNER JOIN article_category ac ON a.id = ac.article_id
                 WHERE ac.category_id = :id
                 ORDER BY a.created_at DESC
                 LIMIT :limit'
            );
            $stmt->bindValue(':id', $category['id'], PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            $category['articles'] = $stmt->fetchAll();
        }

        return $categories;
    }
}
