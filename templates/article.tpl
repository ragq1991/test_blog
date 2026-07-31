{extends file="layout.tpl"}

{block name="title"}{$article.title}{/block}

{block name="content"}
    <article class="article-full">
        {if $article.image}
            <img src="{$article.image}" alt="{$article.title}" class="article-full__image">
        {/if}

        <h1>{$article.title}</h1>

        <p class="article-meta">
            {$article.published_at|date_format:"%B %e, %Y"} &middot; {$article.views} views
            &middot;
            {foreach $article.categories as $cat name=cats}
                <a href="/category/{$cat.slug}">{$cat.name}</a>{if !$smarty.foreach.cats.last}, {/if}
            {/foreach}
        </p>

        <div class="article-full__text">
            {$article.text nofilter}{* уяззвимость XSS - но данные вносим мы, а не пользователи, поэтому можно *}
        </div>
    </article>

    {if $similar}
        <section class="similar-articles">
            <h2>Похожие статьи</h2>
            <div class="article-grid">
                {foreach $similar as $item}
                    <article class="article-card">
                        {if $item.image}
                            <a href="/article/{$item.slug}"><img src="{$item.image}" alt="{$item.title}"></a>
                        {/if}
                        <h3><a href="/article/{$item.slug}">{$item.title}</a></h3>
                    </article>
                {/foreach}
            </div>
        </section>
    {/if}
{/block}