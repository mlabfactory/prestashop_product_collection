<?php

namespace MlabPs\ProductCollection\Search;

use MlabPs\ProductCollection\Model\Collection;
use PrestaShop\PrestaShop\Core\Product\Search\ProductSearchContext;
use PrestaShop\PrestaShop\Core\Product\Search\ProductSearchProviderInterface;
use PrestaShop\PrestaShop\Core\Product\Search\ProductSearchQuery;
use PrestaShop\PrestaShop\Core\Product\Search\ProductSearchResult;
use PrestaShop\PrestaShop\Core\Product\Search\SortOrder;
use PrestaShop\PrestaShop\Core\Product\Search\SortOrdersCollection;
use Symfony\Contracts\Translation\TranslatorInterface;
use Db;
use Product;

/**
 * Provider per la ricerca dei prodotti di una collezione
 * Espande i prodotti per mostrare ogni combinazione di colore come prodotto separato
 */
class CollectionProductSearchProvider implements ProductSearchProviderInterface
{
    /**
     * @var TranslatorInterface
     */
    private $translator;

    /**
     * @var Collection
     */
    private $collection;

    /**
     * @var SortOrdersCollection
     */
    private $sortOrdersCollection;

    public function __construct(
        TranslatorInterface $translator,
        Collection $collection
    ) {
        $this->translator = $translator;
        $this->collection = $collection;
        $this->sortOrdersCollection = new SortOrdersCollection($this->translator);
    }

    /**
     * Espande un prodotto in base ai suoi colori disponibili
     * 
     * @param array $rawProduct Prodotto base dalla collezione
     * @param int $idLang ID lingua
     * @return array Array di prodotti (uno per ogni colore)
     */
    private function expandProductByColors($rawProduct, $idLang)
    {
        $idProduct = (int)$rawProduct['id_product'];
        
        // Query per ottenere tutte le combinazioni di colore del prodotto
        $sql = 'SELECT DISTINCT 
                    pa.id_product_attribute,
                    a.id_attribute,
                    al.name as color_name,
                    a.color,
                    ag.id_attribute_group,
                    agl.name as group_name,
                    pa.reference,
                    i.id_image
                FROM ' . _DB_PREFIX_ . 'product_attribute pa
                INNER JOIN ' . _DB_PREFIX_ . 'product_attribute_combination pac 
                    ON pa.id_product_attribute = pac.id_product_attribute
                INNER JOIN ' . _DB_PREFIX_ . 'attribute a 
                    ON pac.id_attribute = a.id_attribute
                INNER JOIN ' . _DB_PREFIX_ . 'attribute_group ag 
                    ON a.id_attribute_group = ag.id_attribute_group
                INNER JOIN ' . _DB_PREFIX_ . 'attribute_group_lang agl 
                    ON (ag.id_attribute_group = agl.id_attribute_group AND agl.id_lang = ' . (int)$idLang . ')
                INNER JOIN ' . _DB_PREFIX_ . 'attribute_lang al 
                    ON (a.id_attribute = al.id_attribute AND al.id_lang = ' . (int)$idLang . ')
                LEFT JOIN ' . _DB_PREFIX_ . 'product_attribute_image pai 
                    ON pa.id_product_attribute = pai.id_product_attribute
                LEFT JOIN ' . _DB_PREFIX_ . 'image i 
                    ON (pai.id_image = i.id_image AND i.id_product = pa.id_product)
                WHERE pa.id_product = ' . (int)$idProduct . '
                AND ag.group_type = "color"
                ORDER BY pa.id_product_attribute, i.position ASC';
        
        $colorCombinations = Db::getInstance()->executeS($sql);
        
        // Se non ci sono combinazioni di colore, restituisci il prodotto base
        if (empty($colorCombinations)) {
            return [$rawProduct];
        }
        
        // Crea un array di prodotti, uno per ogni colore
        $expandedProducts = [];
        $seenColors = [];
        
        foreach ($colorCombinations as $combination) {
            // Evita duplicati dello stesso colore (un prodotto può avere più combinazioni con lo stesso colore)
            $colorKey = $combination['id_attribute'];
            if (isset($seenColors[$colorKey])) {
                continue;
            }
            $seenColors[$colorKey] = true;
            
            // Clona il prodotto base e aggiungi le informazioni del colore
            $colorProduct = $rawProduct;
            $colorProduct['id_product_attribute'] = $combination['id_product_attribute'];
            $colorProduct['color_name'] = $combination['color_name'];
            $colorProduct['color'] = $combination['color'];
            $colorProduct['id_attribute'] = $combination['id_attribute'];
            $colorProduct['attribute_reference'] = $combination['reference'];
            
            // Usa l'immagine specifica del colore se disponibile
            if (!empty($combination['id_image'])) {
                $colorProduct['id_image'] = $combination['id_image'];
            }
            
            $expandedProducts[] = $colorProduct;
        }
        
        return $expandedProducts;
    }



    /**
     * Ottiene tutte le combinazioni colore per un prodotto
     * 
     * @param int $product_id ID del prodotto
     * @param int $id_lang ID della lingua
     * @return array Array delle combinazioni colore
     */
    private function getProductColorCombinations($product_id, $id_lang)
    {
        $sql = 'SELECT 
                    ANY_VALUE(pa.id_product_attribute) as id_product_attribute,
                    ANY_VALUE(pa.price) as attribute_price,
                    ANY_VALUE(pa.weight) as attribute_weight,
                    ANY_VALUE(pa.reference) as attribute_reference,
                    ag.id_attribute_group,
                    ag.group_type,
                    ANY_VALUE(agl.name) as group_name,
                    a.id_attribute,
                    al.name as attribute_name,
                    a.color as html_color_code
                FROM fy8ie_product_attribute pa
                INNER JOIN fy8ie_product_attribute_combination pac 
                    ON pa.id_product_attribute = pac.id_product_attribute
                INNER JOIN fy8ie_attribute a 
                    ON pac.id_attribute = a.id_attribute
                INNER JOIN fy8ie_attribute_lang al 
                    ON (a.id_attribute = al.id_attribute AND al.id_lang = ' . (int) $id_lang . ')
                INNER JOIN fy8ie_attribute_group ag 
                    ON a.id_attribute_group = ag.id_attribute_group
                INNER JOIN fy8ie_attribute_group_lang agl 
                    ON (ag.id_attribute_group = agl.id_attribute_group AND agl.id_lang = ' . (int) $id_lang . ')
                WHERE pa.id_product = ' . (int) $product_id . '
                    AND ag.group_type = "' . pSQL(self::COLOR_GROUP_TYPE) . '"
                GROUP BY a.id_attribute, ag.id_attribute_group, ag.group_type, al.name, a.color
                ORDER BY ANY_VALUE(pa.id_product_attribute) ASC';

        return Db::getInstance()->executeS($sql);
    }

    /**
     * Esplode i prodotti in base alle varianti colore creando prodotti virtuali
     * Ogni colore diventa un prodotto separato nella lista con la sua immagine specifica
     * 
     * @param array $products Array of prepared products
     * @return array Array of virtual products (one per color variant)
     */
    public function explodeByColor(array $products)
    {
        $id_lang = Context::getContext()->language->id;
        $context = Context::getContext();
        $virtual_products = [];

        // Debug: log per verificare che la funzione venga chiamata
        PrestaShopLogger::addLog(
            'explodeByColor called with ' . count($products) . ' products',
            1,
            null,
            'CategoryController'
        );

        foreach ($products as $product_data) {
            $product_id = $product_data['id_product'];

            // Ottieni le combinazioni colore del prodotto
            $color_combinations = $this->getProductColorCombinations($product_id, $id_lang);

            if (!empty($color_combinations)) {
                // Crea un prodotto virtuale per ogni colore
                foreach ($color_combinations as $color_combo) {
                    $virtual_product = $this->createVirtualProduct($product_data, $color_combo, $context);
                    if ($virtual_product) {
                        $virtual_products[] = $virtual_product;
                    }
                }
            } else {
                // Se non ha varianti colore, mantieni il prodotto originale
                $virtual_products[] = $product_data;
            }
        }

        return $virtual_products;
    }

    /**
     * Ottiene i prodotti o il conteggio dalla collezione
     *
     * @param ProductSearchContext $context
     * @param ProductSearchQuery $query
     * @param string $type 'products' o 'count'
     *
     * @return array|int
     */
    private function getProductsOrCount(
        ProductSearchContext $context,
        ProductSearchQuery $query,
        $type = 'products'
    ) {
        // Carica tutti i prodotti della collezione
        $rawProducts = $this->collection->getProducts($context->getIdLang());
        
        // Espandi i prodotti per colore
        $expandedProducts = [];
        foreach ($rawProducts as $rawProduct) {
            $colorVariants = $this->explodeByColor($rawProduct);
            $expandedProducts = array_merge($expandedProducts, $colorVariants);
        }
        
        if ($type === 'count') {
            return count($expandedProducts);
        }

        if (empty($expandedProducts)) {
            return [];
        }

        // Applica paginazione
        $start = ($query->getPage() - 1) * $query->getResultsPerPage();
        $paginatedProducts = array_slice($expandedProducts, $start, $query->getResultsPerPage());

        return $paginatedProducts;
    }

    /**
     * Esegue la ricerca dei prodotti
     *
     * @param ProductSearchContext $context
     * @param ProductSearchQuery $query
     *
     * @return ProductSearchResult
     */
    public function runQuery(
        ProductSearchContext $context,
        ProductSearchQuery $query
    ) {
        $products = $this->getProductsOrCount($context, $query, 'products');
        $count = $this->getProductsOrCount($context, $query, 'count');

        $result = new ProductSearchResult();

        if (!empty($products)) {
            $result
                ->setProducts($products)
                ->setTotalProductsCount($count);

            $result->setAvailableSortOrders(
                array_merge(
                    [
                        (new SortOrder('product', 'position', 'asc'))->setLabel(
                            $this->translator->trans('Relevance', [], 'Shop.Theme.Catalog')
                        ),
                        (new SortOrder('product', 'sales', 'desc'))->setLabel(
                            $this->translator->trans('Best sales', [], 'Shop.Theme.Catalog')
                        ),
                    ],
                    $this->sortOrdersCollection->getDefaults())
            );
        }

        return $result;
    }
}
