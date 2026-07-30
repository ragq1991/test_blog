<?php
declare(strict_types=1);

namespace App\Models;

use App\Database;

class Article
{
    public static function findBySlug(string $slug): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM articles WHERE slug = :slug'
        );
        $stmt->execute(['slug' => $slug]);
        $article = $stmt->fetch();

        if (!$article) {
            return null;
        }

        $article['categories'] = self::categoriesFor((int)$article['id']);

        return $article;
    }

    public static function categoriesFor(int $articleId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT c.* FROM categories c
             INNER JOIN article_category ac ON ac.category_id = c.id
             WHERE ac.article_id = :article_id'
        );
        $stmt->execute(['article_id' => $articleId]);

        return $stmt->fetchAll();
    }

    public static function incrementViews(int $articleId): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE articles SET views = views + 1 WHERE id = :id'
        );
        $stmt->execute(['id' => $articleId]);
    }

    /**
     * Статьи категории с сортировкой и пагинацией.
     */
    public static function paginatedForCategory(
        int    $categoryId,
        string $sort = 'date',
        int    $page = 1,
        int    $perPage = 9
    ): array
    {
        $pdo = Database::connection();
        $orderBy = $sort === 'views' ? 'a.views DESC' : 'a.published_at DESC';
        $offset = ($page - 1) * $perPage;

        $stmt = $pdo->prepare(
            "SELECT a.* FROM articles a
             INNER JOIN article_category ac ON ac.article_id = a.id
             WHERE ac.category_id = :category_id
             ORDER BY $orderBy
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':category_id', $categoryId, \PDO::PARAM_INT);
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $articles = $stmt->fetchAll();

        $countStmt = $pdo->prepare(
            'SELECT COUNT(*) FROM article_category WHERE category_id = :category_id'
        );
        $countStmt->execute(['category_id' => $categoryId]);
        $total = (int)$countStmt->fetchColumn();

        return [
            'articles' => $articles,
            'total' => $total,
            'pages' => (int)ceil($total / $perPage),
            'page' => $page,
        ];
    }

    /**
     * 3 похожие статьи — по пересечению категорий, кроме самой статьи.
     */
    public static function similarTo(int $articleId, int $limit = 3): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT DISTINCT a.*
             FROM articles a
             INNER JOIN article_category ac ON ac.article_id = a.id
             WHERE ac.category_id IN (
                 SELECT category_id FROM article_category WHERE article_id = :article_id
             )
             AND a.id != :article_id2
             ORDER BY a.published_at DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':article_id', $articleId, \PDO::PARAM_INT);
        $stmt->bindValue(':article_id2', $articleId, \PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}