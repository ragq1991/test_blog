<?php
declare(strict_types=1);

namespace App\Models;

use App\Database;

class Category
{
    /**
     * Категории, в которых есть хотя бы одна статья,
     * с 3 последними статьями каждой (по published_at).
     */
    public static function withLatestArticles(int $limit = 3): array
    {
        $pdo = Database::connection();

        $categories = $pdo->query(
            'SELECT DISTINCT c.*
             FROM categories c
             INNER JOIN article_category ac ON ac.category_id = c.id
             ORDER BY c.name'
        )->fetchAll();

        $stmt = $pdo->prepare(
            'SELECT a.*
             FROM articles a
             INNER JOIN article_category ac ON ac.article_id = a.id
             WHERE ac.category_id = :category_id
             ORDER BY a.published_at DESC
             LIMIT :limit'
        );

        foreach ($categories as &$category) {
            $stmt->bindValue(':category_id', $category['id'], \PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            $stmt->execute();
            $category['articles'] = $stmt->fetchAll();
        }
        unset($category);
        return $categories;
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM categories WHERE slug = :slug'
        );
        $stmt->execute(['slug' => $slug]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}