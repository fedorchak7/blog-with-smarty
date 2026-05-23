{if $totalPages > 1}
    <nav class="pagination" aria-label="Pagination">
        {if $page > 1}
            <a href="?page={$page-1}&sort={$sort}" class="pagination__link pagination__link--prev">&larr; Prev</a>
        {/if}

        {for $i=1 to $totalPages}
            <a href="?page={$i}&sort={$sort}"
               class="pagination__link{if $i == $page} pagination__link--active{/if}">{$i}</a>
        {/for}

        {if $page < $totalPages}
            <a href="?page={$page+1}&sort={$sort}" class="pagination__link pagination__link--next">Next &rarr;</a>
        {/if}
    </nav>
{/if}
