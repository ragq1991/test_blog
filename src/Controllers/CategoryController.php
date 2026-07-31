<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Article;
use App\Models\Category;
use Smarty\Smarty;

class CategoryController
{
    public function __construct(private Smarty $smarty) {}

    public function show(string $slug): void
    {
        $category = Category::findBySlug($slug);

        if (!$category) {
            http_response_code(404);
            echo 'Категория не найдена';
            return;
        }

        $sort = ($_GET['sort'] ?? 'date') === 'views' ? 'views' : 'date';
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = Article::paginatedForCategory((int) $category['id'], $sort, $page);

        $this->smarty->assign('category', $category);
        $this->smarty->assign('articles', $result['articles']);
        $this->smarty->assign('total_pages', $result['pages']);
        $this->smarty->assign('current_page', $result['page']);
        $this->smarty->assign('sort', $sort);
        $this->smarty->display('category.tpl');
    }
}