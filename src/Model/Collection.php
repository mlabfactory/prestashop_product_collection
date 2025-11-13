<?php

namespace MlabPs\ProductCollection\Model;

use ObjectModel;
use Shop;
use Db;
use Validate;

class Collection extends ObjectModel
{
    public $id_collection;
    public $active;
    public $position;
    public $date_add;
    public $date_upd;

    // Campi multilingua
    public $name;
    public $description;
    public $meta_title;
    public $meta_description;
    public $link_rewrite;

    /**
     * Costruttore
     */
    public function __construct($id = null, $id_lang = null, $id_shop = null)
    {
        parent::__construct($id, $id_lang, $id_shop);
        
        // Associa agli shop se è una nuova collezione
        if (!$this->id) {
            $this->id_shop_list = Shop::getContextListShopID();
        }
    }

    /**
     * @see ObjectModel::$definition
     */
    public static $definition = [
        'table' => 'mlab_collection',
        'primary' => 'id_collection',
        'multilang' => true,
        'fields' => [
            'active' => ['type' => self::TYPE_BOOL, 'validate' => 'isBool', 'required' => false],
            'position' => ['type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'],
            'date_add' => ['type' => self::TYPE_DATE, 'validate' => 'isDate'],
            'date_upd' => ['type' => self::TYPE_DATE, 'validate' => 'isDate'],
            
            // Campi multilingua
            'name' => [
                'type' => self::TYPE_STRING,
                'lang' => true,
                'validate' => 'isGenericName',
                'required' => true,
                'size' => 255
            ],
            'description' => [
                'type' => self::TYPE_HTML,
                'lang' => true,
                'validate' => 'isCleanHtml'
            ],
            'meta_title' => [
                'type' => self::TYPE_STRING,
                'lang' => true,
                'validate' => 'isGenericName',
                'size' => 255
            ],
            'meta_description' => [
                'type' => self::TYPE_STRING,
                'lang' => true,
                'validate' => 'isGenericName',
                'size' => 512
            ],
            'link_rewrite' => [
                'type' => self::TYPE_STRING,
                'lang' => true,
                'validate' => 'isLinkRewrite',
                'required' => true,
                'size' => 255
            ],
        ],
    ];

    /**
     * Override del metodo add per gestire l'associazione shop
     */
    public function add($autodate = true, $null_values = false)
    {
        $result = parent::add($autodate, $null_values);
        
        if ($result && Shop::isFeatureActive()) {
            // Associa la collezione agli shop
            $shops = Shop::getContextListShopID();
            if (empty($shops)) {
                $shops = [Shop::getContextShopID()];
            }
            
            foreach ($shops as $id_shop) {
                Db::getInstance()->insert(
                    'mlab_collection_shop',
                    [
                        'id_collection' => (int)$this->id,
                        'id_shop' => (int)$id_shop,
                    ],
                    false,
                    true,
                    Db::INSERT_IGNORE
                );
            }
        }
        
        return $result;
    }

    /**
     * Ottiene tutte le collezioni
     */
    public static function getCollections($id_lang, $active = true, $id_shop = null)
    {
        if ($id_shop === null) {
            $id_shop = (int)Shop::getContextShopID();
        }

        $sql = 'SELECT c.*, cl.*
                FROM `' . _DB_PREFIX_ . 'mlab_collection` c
                LEFT JOIN `' . _DB_PREFIX_ . 'mlab_collection_lang` cl 
                    ON (c.id_collection = cl.id_collection AND cl.id_lang = ' . (int)$id_lang . ')
                LEFT JOIN `' . _DB_PREFIX_ . 'mlab_collection_shop` cs 
                    ON (c.id_collection = cs.id_collection AND cs.id_shop = ' . (int)$id_shop . ')
                WHERE 1';

        if ($active) {
            $sql .= ' AND c.active = 1';
        }

        $sql .= ' ORDER BY c.position ASC';

        return Db::getInstance()->executeS($sql);
    }

    /**
     * Ottiene una collezione dal link_rewrite
     */
    public static function getByRewrite($link_rewrite, $id_lang, $id_shop = null)
    {
        if ($id_shop === null) {
            $id_shop = (int)Shop::getContextShopID();
        }

        $sql = 'SELECT c.id_collection
                FROM `' . _DB_PREFIX_ . 'mlab_collection` c
                LEFT JOIN `' . _DB_PREFIX_ . 'mlab_collection_lang` cl 
                    ON (c.id_collection = cl.id_collection AND cl.id_lang = ' . (int)$id_lang . ')
                LEFT JOIN `' . _DB_PREFIX_ . 'mlab_collection_shop` cs 
                    ON (c.id_collection = cs.id_collection AND cs.id_shop = ' . (int)$id_shop . ')
                WHERE cl.link_rewrite = "' . pSQL($link_rewrite) . '"
                AND c.active = 1';

        $id_collection = Db::getInstance()->getValue($sql);
        
        if ($id_collection) {
            return new Collection($id_collection, $id_lang, $id_shop);
        }
        
        return false;
    }

    /**
     * Aggiunge prodotti alla collezione
     */
    public function addProducts($products)
    {
        if (!is_array($products) || empty($products)) {
            return false;
        }

        $values = [];
        $position = 0;
        
        foreach ($products as $id_product) {
            $values[] = '(' . (int)$this->id . ', ' . (int)$id_product . ', ' . (int)$position . ')';
            $position++;
        }

        $sql = 'INSERT INTO `' . _DB_PREFIX_ . 'mlab_collection_product` 
                (id_collection, id_product, position) 
                VALUES ' . implode(',', $values) . '
                ON DUPLICATE KEY UPDATE position = VALUES(position)';

        return Db::getInstance()->execute($sql);
    }

    /**
     * Rimuove tutti i prodotti dalla collezione
     */
    public function clearProducts()
    {
        return Db::getInstance()->delete(
            'mlab_collection_product',
            'id_collection = ' . (int)$this->id
        );
    }

    /**
     * Ottiene i prodotti della collezione
     */
    public function getProducts($id_lang = null)
    {
        if ($id_lang === null) {
            $id_lang = (int)$this->context->language->id;
        }

        // Query ottimizzata per recuperare solo i prodotti base
        // Le combinazioni e i dettagli specifici verranno gestiti dal CollectionProductSearchProvider
        $sql = 'SELECT DISTINCT
                       p.id_product,
                       pl.name,
                       pl.description,
                       pl.description_short,
                       pl.link_rewrite,
                       cp.position as collection_position,
                       product_shop.id_category_default,
                       product_shop.price,
                       product_shop.active,
                       product_shop.available_for_order,
                       product_shop.show_price,
                       cl.name as category_name,
                       cl.link_rewrite as category_link_rewrite,
                       image_shop.id_image as id_image,
                       il.legend
                FROM `' . _DB_PREFIX_ . 'mlab_collection_product` cp
                INNER JOIN `' . _DB_PREFIX_ . 'product` p ON p.id_product = cp.id_product
                LEFT JOIN `' . _DB_PREFIX_ . 'product_lang` pl 
                    ON (p.id_product = pl.id_product AND pl.id_lang = ' . (int)$id_lang . ')
                LEFT JOIN `' . _DB_PREFIX_ . 'product_shop` product_shop 
                    ON (p.id_product = product_shop.id_product AND product_shop.id_shop = ' . (int)Shop::getContextShopID() . ')
                LEFT JOIN `' . _DB_PREFIX_ . 'category_lang` cl 
                    ON (product_shop.id_category_default = cl.id_category AND cl.id_lang = ' . (int)$id_lang . ')
                LEFT JOIN `' . _DB_PREFIX_ . 'image_shop` image_shop 
                    ON (image_shop.id_product = p.id_product AND image_shop.cover = 1 AND image_shop.id_shop = ' . (int)Shop::getContextShopID() . ')
                LEFT JOIN `' . _DB_PREFIX_ . 'image_lang` il 
                    ON (image_shop.id_image = il.id_image AND il.id_lang = ' . (int)$id_lang . ')
                WHERE cp.id_collection = ' . (int)$this->id . '
                AND product_shop.active = 1
                ORDER BY cp.position ASC';

        return Db::getInstance()->executeS($sql);
    }

    /**
     * Ottiene l'immagine di copertina della collezione
     */
    public function getCoverImagePath()
    {
        $image_path = _PS_MODULE_DIR_ . 'mlab_product_collection/views/img/collections/' . $this->id . '.jpg';
        
        if (file_exists($image_path)) {
            return _MODULE_DIR_ . 'mlab_product_collection/views/img/collections/' . $this->id . '.jpg';
        }
        
        return null;
    }

    /**
     * Salva l'immagine di copertina
     */
    public function uploadCoverImage($file)
    {
        $upload_dir = _PS_MODULE_DIR_ . 'mlab_product_collection/views/img/collections/';
        
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $target_file = $upload_dir . $this->id . '.jpg';

        // Valida che sia un'immagine
        $check = getimagesize($file['tmp_name']);
        if ($check === false) {
            return false;
        }

        // Sposta il file
        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            // Ridimensiona se necessario
            $this->resizeImage($target_file, 1200, 600);
            return true;
        }

        return false;
    }

    /**
     * Ridimensiona l'immagine
     */
    private function resizeImage($file, $max_width, $max_height)
    {
        list($width, $height, $type) = getimagesize($file);
        
        if ($width <= $max_width && $height <= $max_height) {
            return true;
        }

        $ratio = min($max_width / $width, $max_height / $height);
        $new_width = (int)($width * $ratio);
        $new_height = (int)($height * $ratio);

        $image_p = imagecreatetruecolor($new_width, $new_height);
        
        switch ($type) {
            case IMAGETYPE_JPEG:
                $image = imagecreatefromjpeg($file);
                break;
            case IMAGETYPE_PNG:
                $image = imagecreatefrompng($file);
                break;
            case IMAGETYPE_GIF:
                $image = imagecreatefromgif($file);
                break;
            default:
                return false;
        }

        imagecopyresampled($image_p, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
        imagejpeg($image_p, $file, 90);
        
        imagedestroy($image);
        imagedestroy($image_p);
        
        return true;
    }

    /**
     * Elimina l'immagine di copertina
     */
    public function deleteCoverImage()
    {
        $image_path = _PS_MODULE_DIR_ . 'mlab_product_collection/views/img/collections/' . $this->id . '.jpg';
        
        if (file_exists($image_path)) {
            return unlink($image_path);
        }
        
        return true;
    }

    /**
     * Override del metodo delete per eliminare anche i prodotti associati e l'immagine
     */
    public function delete()
    {
        $this->clearProducts();
        $this->deleteCoverImage();
        
        return parent::delete();
    }
}
