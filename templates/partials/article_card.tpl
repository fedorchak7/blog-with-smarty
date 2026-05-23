<article class="card">
    {if $article.image}
        <a href="/article/{$article.slug}" class="card__image-link">
            <img src="/assets/uploads/{$article.image|escape}"
                 alt="{$article.title|escape}"
                 class="card__image"
                 loading="lazy">
        </a>
    {/if}
    <div class="card__body">
        <h3 class="card__title">
            <a href="/article/{$article.slug}">{$article.title|escape}</a>
        </h3>
        {if $article.description}
            <p class="card__desc">{$article.description|escape|truncate:120}</p>
        {/if}
        <div class="card__meta">
            <span class="card__date">{$article.created_at|date_format:"%d.%m.%Y"}</span>
            <span class="card__views">{$article.views_count} views</span>
        </div>
        <a href="/article/{$article.slug}" class="btn btn--small">Continue reading →</a>
    </div>
</article>
