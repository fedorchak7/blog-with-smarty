{extends file="layouts/base.tpl"}

{block name="content"}
    <div class="page-hero">
        <h1 class="page-hero__title">Latest Articles</h1>
        <p class="page-hero__subtitle">Explore topics in technology, programming, and more.</p>
    </div>

    {foreach $categories as $category}
        <section class="category-section">
            <div class="category-section__header">
                <h2 class="category-section__name">{$category.name|escape}</h2>
                <a href="/category/{$category.slug}" class="btn btn--outline">All articles &rarr;</a>
            </div>

            {if $category.articles}
                <div class="articles-grid">
                    {foreach $category.articles as $article}
                        {include file="partials/article_card.tpl" article=$article}
                    {/foreach}
                </div>
            {else}
                <p class="empty-state">No articles yet.</p>
            {/if}
        </section>
    {foreachelse}
        <p class="empty-state">No categories yet.</p>
    {/foreach}
{/block}
