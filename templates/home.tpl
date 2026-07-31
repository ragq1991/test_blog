{extends file="layout.tpl"}

{block name="title"}Blog — Главная{/block}

{block name="content"}
    {foreach $categories as $category}
        <section class="category-block">
            <div class="category-block__header">
                <h2>{$category.name}</h2>
                <a href="/category/{$category.slug}" class="view-all">View All</a>
            </div>

            <div class="article-grid">
                {foreach $category.articles as $article}
                    <article class="article-card">
                        {if $article.image}
                            <a href="/article/{$article.slug}">
                                <img src="{$article.image}" alt="{$article.title}">
                            </a>
                        {/if}
                        <h3><a href="/article/{$article.slug}">{$article.title}</a></h3>
                        <p class="article-date">{$article.published_at|date_format:"%B %e, %Y"}</p>
                        <p class="article-desc">{$article.description|truncate:120}</p>
                        <a href="/article/{$article.slug}" class="continue-reading">Continue Reading</a>
                    </article>
                {/foreach}
            </div>
        </section>
        {foreachelse}
        <p>Пока нет категорий со статьями.</p>
    {/foreach}
{/block}