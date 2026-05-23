{extends file="layouts/base.tpl"}

{block name="content"}
    <div class="error-page">
        <h1>500 Internal Server Error</h1>
        <p>{$message|escape}</p>
        {if $showDetails}
            <pre style="background: #f5f5f5; padding: 1rem; overflow: auto;">{$trace|escape}</pre>
        {/if}
        <a href="/" class="btn">Back to Home</a>
    </div>
{/block}
