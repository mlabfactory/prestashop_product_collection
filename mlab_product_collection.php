<?php

/**
 * Prestashop Module to create and manage product collections
 * @author mlabfactory <tech@mlabfactory.com>
 * MlabPs - Product Collection Module
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

// Carica l'autoloader di Composer PRIMA di qualsiasi use statement
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
} else {
    // Autoloader alternativo manuale
    spl_autoload_register(function ($className) {
        $prefix = 'MlabPs\\ProductCollection\\';
        $base_dir = __DIR__ . '/src/';
        
        $len = strlen($prefix);
        if (strncmp($prefix, $className, $len) !== 0) {
            return;
        }
        
        $relative_class = substr($className, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        
        if (file_exists($file)) {
            require $file;
        }
    });
}

// IMPORTANTE: use statement DOPO l'autoloader
use MlabPs\ProductCollection\Controllers\Admin\CollectionController;

class mlab_product_collection extends Module
{
    private $collectionController;

    public function __construct()
    {
        $this->name = 'mlab_product_collection';
        $this->tab = 'front_office_features';
        $this->version = '1.1.0';
        $this->author = 'mlabfactory';
        $this->need_instance = 0;
        $this->_path = dirname(__FILE__) . '/';
        
        // Compatibilità PS8 e PS9
        $this->ps_versions_compliancy = [
            'min' => '8.0.0',
            'max' => '9.99.99'
        ];
        
        $this->bootstrap = true;

        // Chiamata SEMPRE sicura al parent constructor
        parent::__construct();

        $this->displayName = $this->l('Mlab Product Collection');
        $this->description = $this->l('Create and manage custom product collections with SEO features.');
        $this->confirmUninstall = $this->l('Are you sure you want to uninstall this module?');

        // Inizializza i controller solo dopo il parent constructor
        $this->initializeControllers();
    }

    /**
     * Inizializza i controller del modulo
     */
    private function initializeControllers()
    {
        try {
            $this->collectionController = new CollectionController($this);
        } catch (Exception $e) {
            error_log("Errore inizializzazione controller: " . $e->getMessage());
        }
    }

    /**
     * Ottiene il controller, inizializzandolo se necessario
     */
    private function getCollectionController(): CollectionController
    {
        if (!$this->collectionController) {
            $this->initializeControllers();
        }
        return $this->collectionController;
    }

    public function install()
    {
        if (!parent::install()) {
            return false;
        }

        // Crea le tabelle del database
        $sql = [];
        
        // Tabella principale delle collezioni
        $sql[] = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'mlab_collection` (
            `id_collection` int(11) NOT NULL AUTO_INCREMENT,
            `active` tinyint(1) NOT NULL DEFAULT 1,
            `position` int(11) NOT NULL DEFAULT 0,
            `date_add` datetime NOT NULL,
            `date_upd` datetime NOT NULL,
            PRIMARY KEY (`id_collection`)
        ) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8;';
        
        // Tabella lingue delle collezioni
        $sql[] = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'mlab_collection_lang` (
            `id_collection` int(11) NOT NULL,
            `id_lang` int(11) NOT NULL,
            `name` varchar(255) NOT NULL,
            `description` text,
            `meta_title` varchar(255),
            `meta_description` varchar(512),
            `link_rewrite` varchar(255) NOT NULL,
            PRIMARY KEY (`id_collection`, `id_lang`)
        ) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8;';
        
        // Tabella shop (per multishop)
        $sql[] = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'mlab_collection_shop` (
            `id_collection` int(11) NOT NULL,
            `id_shop` int(11) NOT NULL,
            PRIMARY KEY (`id_collection`, `id_shop`)
        ) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8;';
        
        // Tabella relazione prodotti-collezioni
        $sql[] = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'mlab_collection_product` (
            `id_collection` int(11) NOT NULL,
            `id_product` int(11) NOT NULL,
            `position` int(11) NOT NULL DEFAULT 0,
            PRIMARY KEY (`id_collection`, `id_product`)
        ) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8;';

        foreach ($sql as $query) {
            if (!Db::getInstance()->execute($query)) {
                return false;
            }
        }

        // Registra gli hook
        return $this->registerHook('displayHeader') &&
            $this->registerHook('moduleRoutes');
    }

    public function uninstall()
    {
        // Elimina le tabelle
        $sql = [];
        $sql[] = 'DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'mlab_collection_product`';
        $sql[] = 'DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'mlab_collection_shop`';
        $sql[] = 'DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'mlab_collection_lang`';
        $sql[] = 'DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'mlab_collection`';

        foreach ($sql as $query) {
            if (!Db::getInstance()->execute($query)) {
                return false;
            }
        }

        return parent::uninstall();
    }

    /**
     * Hook per aggiungere CSS/JS al frontend
     */
    public function hookDisplayHeader($params)
    {
        $this->context->controller->addCSS($this->_path . 'views/css/collection.css');
    }

    /**
     * Hook per definire le rotte personalizzate
     */
    public function hookModuleRoutes($params)
    {
        return [
            'module-mlab_product_collection-collection' => [
                'controller' => 'collection',
                'rule' => 'collection/{rewrite}',
                'keywords' => [
                    'rewrite' => ['regexp' => '[_a-zA-Z0-9-\pL]*', 'param' => 'rewrite'],
                ],
                'params' => [
                    'fc' => 'module',
                    'module' => 'mlab_product_collection',
                    'controller' => 'collection',
                ],
            ],
        ];
    }

    /**
     * Configurazione del modulo (Backend)
     */
    public function getContent()
    {
        return $this->getCollectionController()->displayList();
    }
}