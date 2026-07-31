{extends file="layout.tpl"}

{block name="title"}{$category.name}{/block}

{block name="content"}
    <h1>{$category.name}</h1>
    <p class="category-desc">{$category.description}</p>

    <div class="sort-controls">
        Сортировать:
        <a href="?sort=date" class="{if $sort == 'date'}active{/if}">по дате</a>
        <a href="?sort=views" class="{if $sort == 'views'}active{/if}">по просмотрам</a>
    </div>

    <div class="article-grid">
        {foreach $articles as $article}
            <article class="article-card">
                {if $article.image}
                    <a href="/article/{$article.slug}">
                        <img src="{$article.image}" alt="{$article.title}">
                    </a>
                {/if}
                <h3><a href="/article/{$article.slug}">{$article.title}</a></h3>
                <p class="article-date">{$article.published_at|date_format:"%B %e, %Y"} &middot; {$article.views} views</p>
                <p class="article-desc">{$article.description|truncate:120}</p>
            </article>
            {foreachelse}
            <p>В этой категории пока нет статей.</p>
        {/foreach}
    </div>

    {if $total_pages > 1}
        <div class="pagination">
            {for $p=1 to $total_pages}
                <a href="?sort={$sort}&page={$p}" class="{if $p == $current_page}active{/if}">{$p}</a>
            {/for}
        </div>
    {/if}
{/block}