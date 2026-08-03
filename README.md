# Blog (тестовое задание)

Простой блог на чистом PHP 8.1+ с Smarty и MySQL, без фреймворков.

## Стек
- PHP 8.1+
- MySQL
- Smarty 5
- Composer (автозагрузка PSR-4)

## Установка

1. Клонировать репозиторий
2. Установить зависимости:
```bash
   composer install
```
3. Создать базу и накатить схему:
```bash
   mysql -u root -e "CREATE DATABASE blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
   mysql -u root blog < database/schema.sql
```
4. Настроить подключение в `config/config.php` (по умолчанию — под XAMPP: `root` без пароля)
5. Указать DocumentRoot веб-сервера на папку `public/`
6. Заполнить БД тестовыми данными:
```bash
   php database/seed.php
```

## Запуск через Docker (Рекомендуемый способ для проверки)

Если у вас установлен Docker и Docker Compose, вы можете поднять проект одной командой. Все зависимости, база данных и тестовые данные развернутся автоматически.

1. **Запустите проект:**
   ```bash
   docker compose up -d --build
   ```

2. **Заполните базу данных тестовыми данными:**
   ```bash
   docker compose run --rm php php database/seed.php
   ```

Проект будет доступен в браузере по адресу: [http://localhost:8080](http://localhost:8080).

Чтобы остановить проект, выполните: `docker compose down`.

## Структура проекта

- `public/` — веб-корень, единственная точка входа (`index.php`)
- `src/` — классы приложения (Controllers, Models, Database, Router)
- `templates/` — Smarty-шаблоны
- `database/` — схема БД и сидер
- `config/` — конфигурация

## Функционал

- Главная: категории со статьями + 3 последних поста в каждой
- Страница категории: список статей, сортировка (дата/просмотры), пагинация
- Страница статьи: полная информация, счётчик просмотров, похожие статьи