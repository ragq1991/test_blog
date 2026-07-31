<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\ArticleController;
use App\Controllers\CategoryController;
use App\Controllers\HomeController;
use App\Router;
use Smarty\Smarty;

$smarty = new Smarty();
$smarty->setTemplateDir(__DIR__ . '/../templates');
$smarty->setCompileDir(__DIR__ . '/../templates_c');

$router = new Router();

$router->get('/', function () use ($smarty) {
    (new HomeController($smarty))->index();
});

$router->get('/category/{slug}', function (string $slug) use ($smarty) {
    (new CategoryController($smarty))->show($slug);
});

$router->get('/article/{slug}', function (string $slug) use ($smarty) {
    (new ArticleController($smarty))->show($slug);
});

$router->dispatch($_SERVER['REQUEST_URI']);