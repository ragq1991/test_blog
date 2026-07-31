<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>{block name="title"}Blog{/block}</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
{include file="partials/header.tpl"}

<main class="container">
    {block name="content"}{/block}
</main>

{include file="partials/footer.tpl"}
</body>
</html>