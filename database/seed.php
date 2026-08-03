<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

$pdo = Database::connection();

$categories = [
    ['name' => 'Fashion',  'slug' => 'fashion',  'description' => 'Тренды и обзоры в мире моды.'],
    ['name' => 'Beauty',   'slug' => 'beauty',   'description' => 'Уход, косметика, стиль.'],
    ['name' => 'Coffee',   'slug' => 'coffee',   'description' => 'Всё о кофе — от зерна до чашки.'],
    ['name' => 'Lifestyle','slug' => 'lifestyle','description' => 'Заметки об образе жизни.'],
];

$images = [
    'fashion'   => 'https://picsum.photos/seed/fashion/600/400',
    'beauty'    => 'https://picsum.photos/seed/beauty/600/400',
    'coffee'    => 'https://picsum.photos/seed/coffee/600/400',
    'lifestyle' => 'https://picsum.photos/seed/lifestyle/600/400',
];

$pdo->beginTransaction();

try {
    // upsert категорий — что бы повторный запуск не создавал дублей
    $catStmt = $pdo->prepare(
        'INSERT INTO categories (name, slug, description) VALUES (:name, :slug, :description)
         ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description)'
    );

    $categoryIds = [];
    foreach ($categories as $category) {
        $catStmt->execute($category);
        $categoryIds[$category['slug']] = 0; // заполним точным id ниже через SELECT
    }

    foreach ($categoryIds as $slug => $id) {
        $stmt = $pdo->prepare('SELECT id FROM categories WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        $categoryIds[$slug] = (int) $stmt->fetchColumn();
    }

    $articleStmt = $pdo->prepare(
        'INSERT INTO articles (title, slug, image, description, text, views, published_at)
         VALUES (:title, :slug, :image, :description, :text, :views, :published_at)
         ON DUPLICATE KEY UPDATE title = VALUES(title)'
    );

    $linkStmt = $pdo->prepare(
        'INSERT IGNORE INTO article_category (article_id, category_id) VALUES (:article_id, :category_id)'
    );

    $slugs = array_keys($categoryIds);

    for ($i = 1; $i <= 30; $i++) {
        $categorySlug = $slugs[array_rand($slugs)];
        $slug = "article-{$i}";

        $articleStmt->execute([
            'title' => "Заголовок статьи №{$i}",
            'slug' => $slug,
            'image' => $images[$categorySlug],
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quo sunt tempora audio.',
            'text' => "<p>Полный текст статьи №{$i}. Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>"
                . "<p>Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>",
            'views' => random_int(0, 500),
            'published_at' => date('Y-m-d H:i:s', strtotime("-{$i} days")),
        ]);

        $articleId = (int) $pdo->lastInsertId();
        if ($articleId === 0) {
            $stmt = $pdo->prepare('SELECT id FROM articles WHERE slug = :slug');
            $stmt->execute(['slug' => $slug]);
            $articleId = (int) $stmt->fetchColumn();
        }

        $linkStmt->execute([
            'article_id' => $articleId,
            'category_id' => $categoryIds[$categorySlug],
        ]);

        // ~30% статей — в двух категориях, чтобы было видно работу many-to-many
        if (random_int(1, 100) <= 30) {
            $secondSlug = $slugs[array_rand($slugs)];
            if ($secondSlug !== $categorySlug) {
                $linkStmt->execute([
                    'article_id' => $articleId,
                    'category_id' => $categoryIds[$secondSlug],
                ]);
            }
        }
    }

    $pdo->commit();
    echo "Готово: " . count($categoryIds) . " категорий, 30 статей.\n";
} catch (\Throwable $e) {
    $pdo->rollBack();
    echo "Ошибка сидинга: " . $e->getMessage() . "\n";
}