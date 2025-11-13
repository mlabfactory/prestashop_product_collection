# Debug: Pagina Bianca nel Frontend

## 🐛 Problema: Pagina Bianca

La pagina bianca indica un errore PHP fatale che non viene mostrato.

## 🔍 Come Debuggare

### 1. Abilita Visualizzazione Errori PHP

**Nel file**: `/config/defines.inc.php` (o `defines.inc.php` nella root)

Trova e modifica:
```php
define('_PS_MODE_DEV_', true);  // Cambia false in true
```

**Oppure** aggiungi all'inizio del file `collection.php`:
```php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
```

### 2. Controlla il Log degli Errori

**Posizione log PrestaShop**:
```
/var/www/workdir/public/var/logs/
```

Cerca file recenti tipo:
- `YYYY-MM-DD_*.log`

**Controlla anche log PHP**:
```bash
tail -f /var/log/apache2/error.log  # Se Apache
tail -f /var/log/nginx/error.log    # Se Nginx
```

### 3. Test Semplificato

Crea un file test: `test_collection.php` nella root di PrestaShop:

```php
<?php
require_once 'config/config.inc.php';
require_once 'modules/mlab_product_collection/src/Model/Collection.php';

use MlabPs\ProductCollection\Model\Collection;

echo "Test 1: Autoload OK<br>";

try {
    $collection = Collection::getByRewrite('test', 1, 1);
    echo "Test 2: getByRewrite OK<br>";
    
    if ($collection) {
        echo "Test 3: Collection trovata: " . $collection->name[1] . "<br>";
        
        $products = $collection->getProducts(1);
        echo "Test 4: Prodotti: " . count($products) . "<br>";
    } else {
        echo "Test 3: Collection NON trovata<br>";
    }
} catch (Exception $e) {
    echo "ERRORE: " . $e->getMessage() . "<br>";
    echo "File: " . $e->getFile() . "<br>";
    echo "Line: " . $e->getLine() . "<br>";
}
```

Poi visita: `https://tuosito.com/test_collection.php`

## 🔧 Possibili Cause e Soluzioni

### Causa 1: Problema con il Model Collection

**Verifica**:
```bash
php -l modules/mlab_product_collection/src/Model/Collection.php
```

**Soluzione**: Se errore, correggi la sintassi

### Causa 2: Problema con Context o Shop

**Sintomo**: Errore su `$this->context->shop->id`

**Soluzione nel controller**:
```php
// Invece di:
$collection = Collection::getByRewrite(
    $rewrite, 
    $this->context->language->id, 
    $this->context->shop->id  // ← Può dare errore
);

// Usa:
$id_shop = (int)Configuration::get('PS_SHOP_DEFAULT');
if (Shop::isFeatureActive()) {
    $id_shop = (int)Shop::getContextShopID();
}

$collection = Collection::getByRewrite(
    $rewrite, 
    $this->context->language->id, 
    $id_shop
);
```

### Causa 3: Problema con getProducts()

**Sintomo**: Query SQL fallisce

**Debug nel Model** (`Collection.php` metodo `getProducts()`):

Aggiungi prima del return:
```php
$sql = '...'; // La tua query

// Debug
error_log("SQL Query: " . $sql);

$result = Db::getInstance()->executeS($sql);

// Debug
error_log("Query result: " . print_r($result, true));

return $result;
```

### Causa 4: Template non trovato

**Sintomo**: Errore su `setTemplate()`

**Verifica che esista**:
```bash
ls -la modules/mlab_product_collection/views/templates/front/collection.tpl
```

**Soluzione**: Il file deve esistere (abbiamo appena creato)

### Causa 5: Problema con ImageType

**Sintomo**: Errore su `ImageType::getFormattedName()`

**Soluzione nel controller**:
```php
// Invece di:
ImageType::getFormattedName('home')

// Usa:
'home_default'
```

## 🚨 Fix Rapido: Controller Minimale

Se nulla funziona, usa questa versione ultra-semplificata:

**File**: `controllers/front/collection.php`

```php
<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

require_once dirname(__FILE__) . '/../../src/Model/Collection.php';
use MlabPs\ProductCollection\Model\Collection;

class Mlab_product_collectionCollectionModuleFrontController extends ModuleFrontController
{
    public function initContent()
    {
        parent::initContent();

        $rewrite = Tools::getValue('rewrite');
        
        // Debug
        error_log("Collection rewrite: " . $rewrite);
        
        if (!$rewrite) {
            die('No rewrite parameter');
        }

        try {
            $collection = Collection::getByRewrite(
                $rewrite, 
                (int)$this->context->language->id, 
                (int)Shop::getContextShopID()
            );
            
            error_log("Collection found: " . ($collection ? 'YES' : 'NO'));
            
            if (!$collection) {
                die('Collection not found');
            }
            
            $this->context->smarty->assign([
                'collection' => [
                    'name' => $collection->name[$this->context->language->id],
                    'description' => 'Test description',
                ],
                'products' => [],
            ]);
            
            $this->setTemplate('module:mlab_product_collection/views/templates/front/collection.tpl');
            
        } catch (Exception $e) {
            die('ERROR: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        }
    }
}
```

Questo ti dirà esattamente dove si blocca.

## 📋 Checklist Debug

- [ ] Abilita _PS_MODE_DEV_ = true
- [ ] Controlla log PHP
- [ ] Controlla log PrestaShop
- [ ] Verifica che collection esista nel DB
- [ ] Verifica URL corretta
- [ ] Test con controller minimale
- [ ] Aggiungi error_log per debug

## 🆘 Comandi Utili

### Verifica Collezioni nel DB
```sql
SELECT * FROM ps_mlab_collection;
SELECT * FROM ps_mlab_collection_lang;
```

### Verifica Permessi File
```bash
ls -la modules/mlab_product_collection/controllers/front/
ls -la modules/mlab_product_collection/views/templates/front/
```

### Pulisci Cache
```bash
rm -rf var/cache/*
```

O nel backend:
```
Impostazioni Avanzate > Prestazioni > Pulisci Cache
```

## 💡 Prossimi Passi

1. **Abilita debug mode** e ricarica la pagina
2. **Leggi l'errore** che appare
3. **Condividi l'errore** per una soluzione mirata

---

**Nota**: La pagina bianca è sempre un errore PHP fatale. 
Con gli errori visibili, possiamo risolverlo velocemente!
