<?php

namespace MlabPs\ProductCollection\Controllers\Admin;

use MlabPs\ProductCollection\Model\Collection;
use Module;
use Context;
use Tools;
use Language;
use Product;
use Db;

class CollectionController
{
    private $module;
    private $context;

    public function __construct(Module $module)
    {
        $this->module = $module;
        $this->context = Context::getContext();
    }

    /**
     * Mostra la lista delle collezioni
     */
    public function displayList()
    {
        $output = '';

        // Gestione delle azioni
        if (Tools::isSubmit('submitAddCollection')) {
            $output .= $this->processSave();
        } elseif (Tools::isSubmit('deleteCollection')) {
            $output .= $this->processDelete();
        } elseif (Tools::isSubmit('statusCollection')) {
            $output .= $this->processStatus();
        }

        // Mostra form o lista
        if (Tools::isSubmit('addCollection') || Tools::isSubmit('updateCollection')) {
            $output .= $this->displayForm();
        } else {
            $output .= $this->renderList();
        }

        return $output;
    }

    /**
     * Render della lista collezioni
     */
    private function renderList()
    {
        $collections = Collection::getCollections($this->context->language->id, false);
        
        $html = '
        <div class="panel">
            <div class="panel-heading">
                <i class="icon-list"></i> ' . $this->module->l('Product Collections') . '
            </div>
            <div class="panel-body">
                <a href="' . $this->getCurrentUrl() . '&addCollection=1" class="btn btn-primary">
                    <i class="icon-plus"></i> ' . $this->module->l('Add Collection') . '
                </a>
                <br><br>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>' . $this->module->l('Name') . '</th>
                            <th>' . $this->module->l('URL') . '</th>
                            <th>' . $this->module->l('Products') . '</th>
                            <th>' . $this->module->l('Status') . '</th>
                            <th>' . $this->module->l('Actions') . '</th>
                        </tr>
                    </thead>
                    <tbody>';
        
        if (!empty($collections)) {
            foreach ($collections as $collection) {
                $product_count = Db::getInstance()->getValue(
                    'SELECT COUNT(*) FROM ' . _DB_PREFIX_ . 'mlab_collection_product 
                    WHERE id_collection = ' . (int)$collection['id_collection']
                );

                $status_icon = $collection['active'] ? 'check' : 'remove';
                $status_class = $collection['active'] ? 'success' : 'danger';
                
                $html .= '
                        <tr>
                            <td>' . (int)$collection['id_collection'] . '</td>
                            <td><strong>' . $collection['name'] . '</strong></td>
                            <td><code>' . $collection['link_rewrite'] . '</code></td>
                            <td>' . (int)$product_count . '</td>
                            <td>
                                <a href="' . $this->getCurrentUrl() . '&statusCollection=1&id_collection=' . (int)$collection['id_collection'] . '">
                                    <i class="icon-' . $status_icon . ' text-' . $status_class . '"></i>
                                </a>
                            </td>
                            <td>
                                <a href="' . $this->getCurrentUrl() . '&updateCollection=1&id_collection=' . (int)$collection['id_collection'] . '" 
                                   class="btn btn-default btn-sm">
                                    <i class="icon-edit"></i> ' . $this->module->l('Edit') . '
                                </a>
                                <a href="' . $this->getCurrentUrl() . '&deleteCollection=1&id_collection=' . (int)$collection['id_collection'] . '" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm(\'' . $this->module->l('Are you sure?') . '\');">
                                    <i class="icon-trash"></i> ' . $this->module->l('Delete') . '
                                </a>
                            </td>
                        </tr>';
            }
        } else {
            $html .= '
                        <tr>
                            <td colspan="6" class="text-center">' . $this->module->l('No collections found') . '</td>
                        </tr>';
        }
        
        $html .= '
                    </tbody>
                </table>
            </div>
        </div>';
        
        return $html;
    }

    /**
     * Mostra il form di creazione/modifica
     */
    private function displayForm()
    {
        $id_collection = (int)Tools::getValue('id_collection');
        $collection = null;
        $languages = Language::getLanguages(false);
        $default_lang = (int)$this->context->language->id;

        if ($id_collection) {
            $collection = new Collection($id_collection);
        }

        // Ottieni tutti i prodotti per il select
        $products = Product::getProducts($this->context->language->id, 0, 0, 'name', 'ASC', false, true);
        
        // Ottieni i prodotti già associati
        $selected_products = [];
        if ($collection && $collection->id) {
            $result = Db::getInstance()->executeS(
                'SELECT id_product FROM ' . _DB_PREFIX_ . 'mlab_collection_product 
                WHERE id_collection = ' . (int)$collection->id . ' 
                ORDER BY position ASC'
            );
            if ($result) {
                foreach ($result as $row) {
                    $selected_products[] = $row['id_product'];
                }
            }
        }

        $html = '
        <form method="post" enctype="multipart/form-data" class="defaultForm form-horizontal">
            <div class="panel">
                <div class="panel-heading">
                    <i class="icon-cog"></i> ' . ($id_collection ? $this->module->l('Edit Collection') : $this->module->l('Add Collection')) . '
                </div>
                <div class="panel-body">';

        // Tabs per le lingue
        $html .= '
                    <ul class="nav nav-tabs" role="tablist">';
        
        foreach ($languages as $index => $language) {
            $active = ($language['id_lang'] == $default_lang) ? 'active' : '';
            $html .= '
                        <li class="' . $active . '">
                            <a href="#lang-' . $language['id_lang'] . '" role="tab" data-toggle="tab">
                                <img src="../img/l/' . $language['id_lang'] . '.jpg" /> ' . $language['name'] . '
                            </a>
                        </li>';
        }
        
        $html .= '
                    </ul>
                    <div class="tab-content">';

        // Contenuto per ogni lingua
        foreach ($languages as $index => $language) {
            $active = ($language['id_lang'] == $default_lang) ? 'active' : '';
            $name = $collection ? $collection->name[$language['id_lang']] : '';
            $description = $collection ? $collection->description[$language['id_lang']] : '';
            $meta_title = $collection ? $collection->meta_title[$language['id_lang']] : '';
            $meta_description = $collection ? $collection->meta_description[$language['id_lang']] : '';
            $link_rewrite = $collection ? $collection->link_rewrite[$language['id_lang']] : '';

            $html .= '
                        <div class="tab-pane ' . $active . '" id="lang-' . $language['id_lang'] . '">
                            <div class="form-group">
                                <label class="control-label col-lg-3 required">
                                    ' . $this->module->l('Name') . '
                                </label>
                                <div class="col-lg-9">
                                    <input type="text" 
                                           name="name_' . $language['id_lang'] . '" 
                                           value="' . htmlspecialchars($name) . '" 
                                           class="form-control" 
                                           required />
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="control-label col-lg-3">
                                    ' . $this->module->l('Description') . '
                                </label>
                                <div class="col-lg-9">
                                    <textarea name="description_' . $language['id_lang'] . '" 
                                              class="form-control" 
                                              rows="5">' . htmlspecialchars($description) . '</textarea>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="control-label col-lg-3 required">
                                    ' . $this->module->l('URL Rewrite') . '
                                </label>
                                <div class="col-lg-9">
                                    <input type="text" 
                                           name="link_rewrite_' . $language['id_lang'] . '" 
                                           value="' . htmlspecialchars($link_rewrite) . '" 
                                           class="form-control" 
                                           placeholder="my-collection" 
                                           required />
                                    <p class="help-block">' . $this->module->l('e.g., my-collection (no spaces, only lowercase letters, numbers and dashes)') . '</p>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="control-label col-lg-3">
                                    ' . $this->module->l('Meta Title') . '
                                </label>
                                <div class="col-lg-9">
                                    <input type="text" 
                                           name="meta_title_' . $language['id_lang'] . '" 
                                           value="' . htmlspecialchars($meta_title) . '" 
                                           class="form-control" 
                                           maxlength="255" />
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="control-label col-lg-3">
                                    ' . $this->module->l('Meta Description') . '
                                </label>
                                <div class="col-lg-9">
                                    <textarea name="meta_description_' . $language['id_lang'] . '" 
                                              class="form-control" 
                                              rows="3" 
                                              maxlength="512">' . htmlspecialchars($meta_description) . '</textarea>
                                </div>
                            </div>
                        </div>';
        }

        $html .= '
                    </div>
                    
                    <hr>
                    
                    <div class="form-group">
                        <label class="control-label col-lg-3">
                            ' . $this->module->l('Active') . '
                        </label>
                        <div class="col-lg-9">
                            <label class="switch">
                                <input type="checkbox" 
                                       name="active" 
                                       value="1" 
                                       ' . (($collection && $collection->active) || !$collection ? 'checked' : '') . ' />
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="control-label col-lg-3">
                            ' . $this->module->l('Cover Image') . '
                        </label>
                        <div class="col-lg-9">';
        
        if ($collection && $collection->id && $collection->getCoverImagePath()) {
            $html .= '
                            <img src="' . $collection->getCoverImagePath() . '" 
                                 style="max-width: 400px; margin-bottom: 10px;" /><br>';
        }
        
        $html .= '
                            <input type="file" name="cover_image" accept="image/*" class="form-control" />
                            <p class="help-block">' . $this->module->l('Recommended size: 1200x600px') . '</p>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="control-label col-lg-3">
                            ' . $this->module->l('Products') . '
                        </label>
                        <div class="col-lg-9">
                            <div class="form-group">
                                <input type="text" 
                                       id="product-search" 
                                       class="form-control" 
                                       placeholder="' . $this->module->l('Search products by name or ID...') . '" 
                                       autocomplete="off" />
                            </div>
                            <select name="products[]" multiple class="form-control" size="15" id="collection-products">';
        
        foreach ($products as $product) {
            $selected = in_array($product['id_product'], $selected_products) ? 'selected' : '';
            $html .= '
                                <option value="' . (int)$product['id_product'] . '" ' . $selected . ' data-name="' . htmlspecialchars(strtolower($product['name'])) . '">
                                    ' . $product['name'] . ' (ID: ' . $product['id_product'] . ')
                                </option>';
        }
        
        $html .= '
                            </select>
                            <p class="help-block">
                                ' . $this->module->l('Hold Ctrl/Cmd to select multiple products. Use the search box above to filter products.') . '
                            </p>
                            <div id="product-search-info" class="alert alert-info" style="display: none; margin-top: 10px;">
                                <span id="products-found-count"></span>
                            </div>
                        </div>
                    </div>
                    
                    <script type="text/javascript">
                    document.addEventListener("DOMContentLoaded", function() {
                        var searchInput = document.getElementById("product-search");
                        var productSelect = document.getElementById("collection-products");
                        var searchInfo = document.getElementById("product-search-info");
                        var productsFoundCount = document.getElementById("products-found-count");
                        var allOptions = Array.from(productSelect.options);
                        
                        searchInput.addEventListener("keyup", function() {
                            var searchTerm = this.value.toLowerCase().trim();
                            var visibleCount = 0;
                            var totalCount = allOptions.length;
                            
                            if (searchTerm === "") {
                                // Mostra tutti i prodotti
                                allOptions.forEach(function(option) {
                                    option.style.display = "";
                                });
                                searchInfo.style.display = "none";
                                return;
                            }
                            
                            // Filtra i prodotti
                            allOptions.forEach(function(option) {
                                var productName = option.getAttribute("data-name") || "";
                                var productId = option.value;
                                
                                if (productName.indexOf(searchTerm) !== -1 || productId.indexOf(searchTerm) !== -1) {
                                    option.style.display = "";
                                    visibleCount++;
                                } else {
                                    option.style.display = "none";
                                }
                            });
                            
                            // Mostra info risultati
                            if (visibleCount === 0) {
                                productsFoundCount.textContent = "' . $this->module->l('No products found') . '";
                                searchInfo.className = "alert alert-warning";
                            } else {
                                productsFoundCount.textContent = visibleCount + " ' . $this->module->l('product(s) found') . '";
                                searchInfo.className = "alert alert-info";
                            }
                            searchInfo.style.display = "block";
                        });
                        
                        // Pulisci ricerca con ESC
                        searchInput.addEventListener("keydown", function(e) {
                            if (e.key === "Escape") {
                                this.value = "";
                                this.dispatchEvent(new Event("keyup"));
                                this.blur();
                            }
                        });
                        
                        // Focus sulla ricerca con Ctrl/Cmd + F
                        document.addEventListener("keydown", function(e) {
                            if ((e.ctrlKey || e.metaKey) && e.key === "f" && e.target.tagName !== "INPUT") {
                                e.preventDefault();
                                searchInput.focus();
                            }
                        });
                    });
                    </script>
                    
                    <input type="hidden" name="id_collection" value="' . (int)$id_collection . '" />
                </div>
                <div class="panel-footer">
                    <button type="submit" name="submitAddCollection" class="btn btn-default pull-right">
                        <i class="process-icon-save"></i> ' . $this->module->l('Save') . '
                    </button>
                    <a href="' . $this->getCurrentUrl() . '" class="btn btn-default">
                        <i class="process-icon-cancel"></i> ' . $this->module->l('Cancel') . '
                    </a>
                </div>
            </div>
        </form>';

        return $html;
    }

    /**
     * Salva la collezione
     */
    private function processSave()
    {
        $id_collection = (int)Tools::getValue('id_collection');
        $collection = $id_collection ? new Collection($id_collection) : new Collection();

        // Campi base
        $collection->active = (int)Tools::getValue('active');
        $collection->position = $id_collection ? $collection->position : 0;

        // Campi multilingua
        $languages = Language::getLanguages(false);
        foreach ($languages as $language) {
            $id_lang = $language['id_lang'];
            $collection->name[$id_lang] = Tools::getValue('name_' . $id_lang);
            $collection->description[$id_lang] = Tools::getValue('description_' . $id_lang);
            $collection->meta_title[$id_lang] = Tools::getValue('meta_title_' . $id_lang);
            $collection->meta_description[$id_lang] = Tools::getValue('meta_description_' . $id_lang);
            $collection->link_rewrite[$id_lang] = Tools::str2url(Tools::getValue('link_rewrite_' . $id_lang));
        }

        // Salva
        if ($collection->save()) {
            // Gestisci l'immagine di copertina
            if (isset($_FILES['cover_image']) && $_FILES['cover_image']['size'] > 0) {
                $collection->uploadCoverImage($_FILES['cover_image']);
            }

            // Gestisci i prodotti
            $products = Tools::getValue('products');
            if (is_array($products)) {
                $collection->clearProducts();
                $collection->addProducts($products);
            }

            return $this->displayConfirmation($this->module->l('Collection saved successfully!'));
        }

        return $this->displayError($this->module->l('Error saving collection.'));
    }

    /**
     * Elimina una collezione
     */
    private function processDelete()
    {
        $id_collection = (int)Tools::getValue('id_collection');
        $collection = new Collection($id_collection);

        if ($collection->delete()) {
            return $this->displayConfirmation($this->module->l('Collection deleted successfully!'));
        }

        return $this->displayError($this->module->l('Error deleting collection.'));
    }

    /**
     * Cambia lo stato della collezione
     */
    private function processStatus()
    {
        $id_collection = (int)Tools::getValue('id_collection');
        $collection = new Collection($id_collection);
        
        $collection->active = !$collection->active;
        
        if ($collection->save()) {
            return $this->displayConfirmation($this->module->l('Status updated successfully!'));
        }

        return $this->displayError($this->module->l('Error updating status.'));
    }

    /**
     * URL corrente
     */
    private function getCurrentUrl()
    {
        return $this->context->link->getAdminLink('AdminModules', true) . 
               '&configure=' . $this->module->name . 
               '&tab_module=' . $this->module->tab . 
               '&module_name=' . $this->module->name;
    }

    /**
     * Mostra messaggio di conferma
     */
    private function displayConfirmation($message)
    {
        return '<div class="alert alert-success">' . $message . '</div>';
    }

    /**
     * Mostra messaggio di errore
     */
    private function displayError($message)
    {
        return '<div class="alert alert-danger">' . $message . '</div>';
    }
}
