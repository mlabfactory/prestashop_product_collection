<?php

/**
 * Frontend Controller per visualizzare le collezioni
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once dirname(__FILE__) . '/../../src/Model/Collection.php';
require_once dirname(__FILE__) . '/../../src/Search/CollectionProductSearchProvider.php';

use MlabPs\ProductCollection\Model\Collection;
use MlabPs\ProductCollection\Search\CollectionProductSearchProvider;
use PrestaShop\PrestaShop\Core\Product\Search\ProductSearchQuery;
use PrestaShop\PrestaShop\Core\Product\Search\SortOrder;

class Mlab_product_collectionCollectionModuleFrontController extends ProductListingFrontController
{
    public $ssl = true;
    
    /**
     * @var Collection
     */
    protected $collection;

    public function init()
    {
        parent::init();

        $rewrite = Tools::getValue('rewrite');
        
        if (!$rewrite) {
            Tools::redirect('index.php?controller=404');
        }

        // Carica la collezione
        $this->collection = Collection::getByRewrite(
            $rewrite, 
            $this->context->language->id, 
            $this->context->shop->id
        );

        if (!$this->collection || !$this->collection->active) {
            Tools::redirect('index.php?controller=404');
        }

        // Assegna le variabili della collezione al template
        $this->context->smarty->assign([
            'collection' => [
                'id' => $this->collection->id,
                'name' => $this->collection->name[$this->context->language->id],
                'description' => $this->collection->description[$this->context->language->id],
                'cover_image' => $this->collection->getCoverImagePath(),
            ],
        ]);
    }

    public function initContent()
    {
        parent::initContent();

        // SEO
        $meta_title = $this->collection->meta_title ?: $this->collection->name;
        $meta_description = $this->collection->meta_description;
        
        $this->context->smarty->assign('meta_title', $meta_title);
        $this->context->smarty->assign('meta_description', $meta_description);

        // Esegue la ricerca dei prodotti con filtri e ordinamento
        // Il template viene caricato dal tema: themes/THEME/modules/mlab_product_collection/views/templates/front/collection.tpl
        $this->doProductSearch(
            'catalog/listing/collection',
            [
                'entity' => 'collection',
                'id' => $this->collection->id,
            ]
        );
    }

    /**
     * Ottiene la query di ricerca prodotti per la collezione
     *
     * @return ProductSearchQuery
     */
    protected function getProductSearchQuery()
    {
        $query = new ProductSearchQuery();
        $query
            ->setQueryType('collection')
            ->setIdCategory($this->collection->id)
            ->setSortOrder(new SortOrder('product', Tools::getProductsOrder('by'), Tools::getProductsOrder('way')));

        return $query;
    }

    /**
     * Provider di ricerca prodotti predefinito per le collezioni
     *
     * @return CollectionProductSearchProvider
     */
    protected function getDefaultProductSearchProvider()
    {
        return new CollectionProductSearchProvider(
            $this->getTranslator(),
            $this->collection
        );
    }

    public function getBreadcrumbLinks()
    {
        $breadcrumb = parent::getBreadcrumbLinks();

        if ($this->collection) {
            $breadcrumb['links'][] = [
                'title' => $this->collection->name[$this->context->language->id],
                'url' => $this->context->link->getModuleLink(
                    'mlab_product_collection',
                    'collection',
                    ['rewrite' => $this->collection->link_rewrite[$this->context->language->id]]
                ),
            ];
        }

        return $breadcrumb;
    }

    public function getListingLabel()
    {
        return $this->collection->name[$this->context->language->id];
    }
}
