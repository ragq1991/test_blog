<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use Smarty\Smarty;

class HomeController
{
    public function __construct(private Smarty $smarty) {}

    public function index(): void
    {
        $categories = Category::withLatestArticles(3);

        $this->smarty->assign('categories', $categories);
        $this->smarty->display('home.tpl');
    }
}