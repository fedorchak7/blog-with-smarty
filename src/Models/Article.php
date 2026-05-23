<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;

class Article extends Model
{
    protected string $table = 'articles';

    public function getByCategoryId(
        int    $categoryId,
        string $sort    = 'created_at',
        string $order   = 'DESC',
        int    $page    = 1,
        int    $perPage = 9
    ): array {
        $allowedSort  = ['created_at', 'views_count'];
        $allowedOrder = ['DESC', 'ASC'];
        $sort  = in_array($sort, $allowedSort, true)           ? $sort  : 'created_at';
        $order = in_array(strtoupper($order), $allowedOrder, true) ? strtoupper($order) : 'DESC';

        $offset = ($page - 1) * $perPage;

        $sql = "SELECT a.*
                FROM articles a
                INNER JOIN article_category ac ON a.id = ac.article_id
                WHERE ac.category_id = :categoryId
                ORDER BY a.{$sort} {$order}
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':categoryId', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':limit',      $perPage,    PDO::PARAM_INT);
        $stmt->bindValue(':offset',     $offset,     PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countByCategoryId(int $categoryId): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*)
             FROM articles a
             INNER JOIN article_category ac ON a.id = ac.article_id
             WHERE ac.category_id = :categoryId'
        );
        $stmt->execute([':categoryId' => $categoryId]);
        return (int) $stmt->fetchColumn();
    }

    public function findBySlugWithCategories(string $slug): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM articles WHERE slug = :slug LIMIT 1'
        );
        $stmt->execute([':slug' => $slug]);
        $article = $stmt->fetch();

        if (!$article) {
            return null;
        }

        // 2 queries total: 1 for article + 1 for categories (N+1 on purpose for simplicity; production alternative: 1 query with JOIN)
        $stmt = $this->db->prepare(
            'SELECT c.*
             FROM categories c
             INNER JOIN article_category ac ON c.id = ac.category_id
             WHERE ac.article_id = :id'
        );
        $stmt->execute([':id' => $article['id']]);
        $article['categories'] = $stmt->fetchAll();

        return $article;
    }

    // Assume relevance = number of shared categories; ties broken by created_at desc
    public function getRelated(int $articleId, array $categoryIds, int $limit = 3): array
    {
        if (empty($categoryIds)) {
            return [];
        }

        $namedPlaceholders = [];
        $params = [];

        foreach ($categoryIds as $i => $catId) {
            $key = ":cat_{$i}";
            $namedPlaceholders[] = $key;
            $params[$key] = $catId;
        }

        $placeholderList = implode(',', $namedPlaceholders);

        $sql = "SELECT a.*, COUNT(ac.category_id) AS relevance
                FROM articles a
                INNER JOIN article_category ac ON a.id = ac.article_id
                WHERE ac.category_id IN ({$placeholderList})
                  AND a.id != :articleId
                GROUP BY a.id
                ORDER BY relevance DESC, a.created_at DESC
                LIMIT :limit";

        $params[':articleId'] = $articleId;
        $params[':limit'] = $limit;

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function incrementViews(int $id): void
    {
        $stmt = $this->db->prepare(
            'UPDATE articles SET views_count = views_count + 1 WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
    }

    public function getValidImagePath(?string $filename): ?string
    {
        if (!$filename) {
            return null;
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed, true)) {
            return null;
        }

        if (str_contains($filename, '/') || str_contains($filename, '\\')) {
            return null;
        }

        return $filename;
    }
}
