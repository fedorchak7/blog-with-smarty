{extends file="layouts/base.tpl"}

{block name="content"}
    <article class="article-full">
        {if $article.image}
            <img src="/assets/uploads/{$article.image|escape}"
                 alt="{$article.title|escape}"
                 class="article-full__image">
        {/if}

        <header class="article-full__header">
            <h1 class="article-full__title">{$article.title|escape}</h1>
            <div class="article-full__meta">
                <span>{$article.created_at|date_format:"%d %B %Y"}</span>
                <span>&bull;</span>
                <span>{$article.views_count} views</span>
                {if $article.categories}
                    <span>&bull;</span>
                    <span>
                        {foreach $article.categories as $cat}
                            <a href="/category/{$cat.slug}" class="category-tag">{$cat.name|escape}</a>{if !$cat@last}, {/if}
                        {/foreach}
                    </span>
                {/if}
            </div>
        </header>

        <div class="article-full__body">
            {$article.body|escape|nl2br}
        </div>
    </article>

    {if $related}
        <section class="related">
            <h2 class="related__title">Related Articles</h2>
            <div class="articles-grid">
                {foreach $related as $article}
                    {include file="partials/article_card.tpl" article=$article}
                {/foreach}
            </div>
        </section>
    {/if}
{/block}
