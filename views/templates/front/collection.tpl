{**
 * Template per la visualizzazione delle collezioni di prodotti
 * Estende product-list.tpl per avere lo stesso layout delle pagine categoria
 * con filtri a sinistra e prodotti a destra
 *}
{extends file='catalog/listing/product-list.tpl'}

{block name='product_list_header'}
    <div id="mlab-collection-header">
        {if $collection.cover_image}
            <div class="collection-cover mb-3">
                <img src="{$collection.cover_image}" 
                     alt="{$collection.name}" 
                     class="img-fluid collection-cover-image" />
            </div>
        {/if}

        <h1 id="js-product-list-header" class="h2 mb-4">{$collection.name}</h1>

        {if $collection.description}
            <div class="collection-description mb-4">
                {$collection.description nofilter}
            </div>
        {/if}
    </div>
{/block}

{block name='product_list_footer'}
    {* Footer della collezione se necessario *}
{/block}
