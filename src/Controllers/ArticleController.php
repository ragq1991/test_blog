<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Article;
use Smarty\Smarty;

class ArticleController
{
    public function __construct(private Smarty $smarty) {}

    public function show(string $slug): void
    {
        $article = Article::findBySlug($slug);

        if (!$article) {
            http_response_code(404);
            echo 'Статья не найдена';
            return;
        }

        Article::incrementViews((int) $article['id']);

        $this->smarty->assign('article', $article);
        $this->smarty->assign('similar', Article::similarTo((int) $article['id']));
        $this->smarty->display('article.tpl');
    }
}