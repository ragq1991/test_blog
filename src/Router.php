<?php
declare(strict_types=1);

namespace App;

class Router
{
    private array $routes = [];

    public function get(string $pattern, callable $handler): void
    {
        $this->routes[] = ['pattern' => $pattern, 'handler' => $handler];
    }

    public function dispatch(string $requestUri): void
    {
        $path = parse_url($requestUri, PHP_URL_PATH);
        $path = '/' . trim($path, '/');

        foreach ($this->routes as $route) {
            $regex = $this->toRegex($route['pattern']);
            if (preg_match($regex, $path, $matches)) {
                array_shift($matches); // убираем полное совпадение, оставляем только группы
                call_user_func($route['handler'], ...$matches);
                return;
            }
        }

        http_response_code(404);
        echo '404 Not Found';
    }

    private function toRegex(string $pattern): string
    {
        // {slug} превращаем в захватывающую группу ([^/]+)
        $pattern = preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $pattern);
        return '#^' . $pattern . '$#';
    }
}