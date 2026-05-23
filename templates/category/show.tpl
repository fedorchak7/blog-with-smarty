{extends file="layouts/base.tpl"}

{block name="content"}
    <div class="page-header">
        <h1>{$category.name|escape}</h1>
        {if $category.description}
            <p class="page-header__desc">{$category.description|escape}</p>
        {/if}
    </div>

    <div class="sort-bar">
        <span class="sort-bar__label">Sort by:</span>
        <a href="?sort=created_at&page=1"
           class="sort-bar__link{if $sort == 'created_at'} sort-bar__link--active{/if}">Date</a>
        <a href="?sort=views_count&page=1"
           class="sort-bar__link{if $sort == 'views_count'} sort-bar__link--active{/if}">Views</a>
    </div>

    {if $articles}
        <div class="articles-grid">
            {foreach $articles as $article}
                {include file="partials/article_card.tpl" article=$article}
            {/foreach}
        </div>

        {include file="partials/pagination.tpl"}
    {else}
        <p class="empty-state">No articles in this category yet.</p>
    {/if}
{/block}
