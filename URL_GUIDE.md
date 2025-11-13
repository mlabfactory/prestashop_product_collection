# URL delle Collezioni - Guida Completa

## 🌐 Formato URL

Le collezioni sono accessibili tramite URL SEO-friendly nel seguente formato:

```
https://tuosito.com/collection/{link-rewrite}
```

### Esempio Pratico

Se crei una collezione con **URL Rewrite**: `offerte-natale-2024`

**La URL sarà**:
```
https://tuosito.com/collection/offerte-natale-2024
```

## 📝 Come Si Crea l'URL

### Step 1: Compila il campo "URL Rewrite" nel form

Quando crei o modifichi una collezione, compila il campo **"URL Rewrite"** per ogni lingua:

```
┌─────────────────────────────────────────────────────────┐
│ URL Rewrite:  offerte-natale-2024                       │
│                                                          │
│ Help: e.g., my-collection (no spaces, only lowercase)   │
└─────────────────────────────────────────────────────────┘
```

### Step 2: PrestaShop genera automaticamente la URL

Quando salvi, PrestaShop:
1. Prende il valore di "URL Rewrite"
2. Lo converte in formato URL-safe (rimuove caratteri speciali)
3. Crea la rotta: `/collection/{tuo-rewrite}`

## 🎯 Esempi Completi

### Esempio 1: Collezione Offerte

**Configurazione**:
- Nome: "Offerte Black Friday 2024"
- URL Rewrite: `black-friday-2024`

**URL Finale**:
```
https://tuosito.com/collection/black-friday-2024
```

### Esempio 2: Collezione Stagionale

**Configurazione**:
- Nome: "Primavera Estate 2024"
- URL Rewrite: `primavera-estate-2024`

**URL Finale**:
```
https://tuosito.com/collection/primavera-estate-2024
```

### Esempio 3: Collezione Brand

**Configurazione**:
- Nome: "Collezione Nike"
- URL Rewrite: `collezione-nike`

**URL Finale**:
```
https://tuosito.com/collection/collezione-nike
```

## 🌍 Multilingua

Ogni lingua può avere un URL rewrite diverso!

### Esempio Italiano/Inglese

**Lingua Italiana**:
- Nome: "Offerte Natale 2024"
- URL Rewrite: `offerte-natale-2024`
- URL: `https://tuosito.com/it/collection/offerte-natale-2024`

**Lingua Inglese**:
- Nome: "Christmas Offers 2024"
- URL Rewrite: `christmas-offers-2024`
- URL: `https://tuosito.com/en/collection/christmas-offers-2024`

## 🔧 Configurazione Tecnica

### Hook ModuleRoutes

Il modulo registra la rotta nel hook `hookModuleRoutes()`:

```php
public function hookModuleRoutes($params)
{
    return [
        'module-mlab_product_collection-collection' => [
            'controller' => 'collection',
            'rule' => 'collection/{rewrite}',  // ← Pattern URL
            'keywords' => [
                'rewrite' => [
                    'regexp' => '[_a-zA-Z0-9-\pL]*',  // ← Caratteri ammessi
                    'param' => 'rewrite'
                ],
            ],
            'params' => [
                'fc' => 'module',
                'module' => 'mlab_product_collection',
                'controller' => 'collection',
            ],
        ],
    ];
}
```

### Pattern URL

**Caratteri Ammessi** nel rewrite:
- Lettere minuscole: `a-z`
- Numeri: `0-9`
- Trattini: `-`
- Underscore: `_`
- Caratteri Unicode: `\pL` (per lingue come italiano, francese, ecc.)

**Esempi Validi**:
- ✅ `offerte-natale`
- ✅ `2024-nuova-collezione`
- ✅ `best_seller`
- ✅ `promoção` (portoghese)
- ✅ `été-2024` (francese)

**Esempi NON Validi**:
- ❌ `Offerte Natale` (spazi)
- ❌ `offerte&natale` (caratteri speciali)
- ❌ `OFFERTE-NATALE` (maiuscole - verranno convertite)
- ❌ `offerte natale` (spazi)

## 📍 Dove Trovare l'URL

### Nel Backend

Quando crei/modifichi una collezione, l'URL rewrite è nel form:

```
┌──────────────────────────────────────┐
│ Tab Italiano                         │
├──────────────────────────────────────┤
│ Nome: Offerte Natale                 │
│ URL Rewrite: offerte-natale          │ ← Qui!
│ Meta Title: ...                      │
└──────────────────────────────────────┘
```

### Nella Lista Collezioni

La lista mostra l'URL rewrite di ogni collezione:

```
┌────┬──────────────────────┬──────────────────┬──────────┐
│ ID │ Nome                 │ URL              │ Status   │
├────┼──────────────────────┼──────────────────┼──────────┤
│ 1  │ Offerte Natale       │ offerte-natale   │ Attiva   │
│ 2  │ Black Friday         │ black-friday     │ Attiva   │
└────┴──────────────────────┴──────────────────┴──────────┘
```

## 🔗 Come Linkare alla Collezione

### Nel Template Smarty

```smarty
{* Genera automaticamente il link corretto *}
<a href="{$link->getModuleLink('mlab_product_collection', 'collection', ['rewrite' => 'offerte-natale'])}">
    Vai alle Offerte di Natale
</a>
```

### Nel Codice PHP

```php
// Genera il link alla collezione
$link = Context::getContext()->link->getModuleLink(
    'mlab_product_collection',
    'collection',
    ['rewrite' => 'offerte-natale']
);

echo $link;
// Output: https://tuosito.com/collection/offerte-natale
```

### Link Diretto HTML

```html
<!-- Link semplice e diretto -->
<a href="/collection/offerte-natale">Offerte di Natale</a>
```

## 🎨 Personalizzare l'URL Base

Se vuoi cambiare `collection` con qualcosa di diverso (es: `collezione`), modifica il file principale:

### File: `mlab_product_collection.php`

```php
public function hookModuleRoutes($params)
{
    return [
        'module-mlab_product_collection-collection' => [
            'controller' => 'collection',
            'rule' => 'collezione/{rewrite}',  // ← Cambia qui
            // ...
        ],
    ];
}
```

**Risultato**:
```
Prima: https://tuosito.com/collection/offerte-natale
Dopo:  https://tuosito.com/collezione/offerte-natale
```

⚠️ **Attenzione**: Dopo questa modifica, devi:
1. Pulire la cache PrestaShop
2. Rigenerare il file `.htaccess` (se usi Apache)
3. Aggiornare tutti i link esistenti

## 🚀 Best Practices URL

### 1. Usa Keywords SEO
```
✅ Buono: offerte-black-friday-2024
✅ Buono: scarpe-running-uomo
❌ Male:  collezione-1
❌ Male:  products
```

### 2. Mantieni URL Brevi
```
✅ Buono: nuova-collezione-estate
❌ Male:  scopri-la-nostra-nuovissima-collezione-estate-2024
```

### 3. Usa Trattini, Non Underscore
```
✅ Preferibile: offerte-natale
⚠️ Accettabile: offerte_natale
```

### 4. Evita Numeri Casuali
```
✅ Buono: offerte-2024
❌ Male:  offerte-12345
```

### 5. Sii Descrittivo
```
✅ Buono: scarpe-sportive-nike
❌ Male:  nike-prod
```

## 🔍 SEO e URL

### URL SEO-Friendly

Le URL delle collezioni sono ottimizzate per i motori di ricerca:

1. **Leggibili**: `/collection/offerte-natale` (non `/index.php?id=123`)
2. **Descrittive**: Contengono parole chiave
3. **Permanenti**: Non cambiano (a meno che non le modifichi)
4. **Canoniche**: Una sola URL per collezione

### Sitemap

Le collezioni possono essere aggiunte alla sitemap del sito per migliorare l'indicizzazione.

## 🆘 Troubleshooting

### Errore 404 sulla Collezione

**Problema**: La URL restituisce 404

**Soluzioni**:

1. **Pulisci Cache**
   ```
   Impostazioni Avanzate > Prestazioni > Pulisci Cache
   ```

2. **Verifica URL Rewrite**
   ```
   Backend > Modifica Collezione > Controlla campo URL Rewrite
   ```

3. **Verifica Stato Attivo**
   ```
   La collezione deve essere attiva per essere visibile
   ```

4. **Rigenera .htaccess** (Apache)
   ```
   Preferenze > SEO & URL > Rigenera file .htaccess
   ```

### URL Non Cambia

**Problema**: Ho modificato l'URL rewrite ma la vecchia URL funziona ancora

**Causa**: Cache del browser o di PrestaShop

**Soluzione**:
1. Pulisci cache PrestaShop
2. Pulisci cache browser (Ctrl+Shift+Delete)
3. Prova in navigazione privata

### Caratteri Speciali Nell'URL

**Problema**: Ho accentate nel rewrite (è, à, ò)

**Soluzione**: PrestaShop converte automaticamente:
- `été` → `ete`
- `promoção` → `promocao`
- `natale-fantastico` → `natale-fantastico` (ok)

## 📊 Esempi Reali

### E-commerce Moda

```
/collection/nuova-collezione-autunno-inverno
/collection/saldi-estivi
/collection/abbigliamento-bambini
```

### E-commerce Elettronica

```
/collection/smartphone-2024
/collection/accessori-computer
/collection/offerte-tech
```

### E-commerce Food

```
/collection/prodotti-bio
/collection/specialita-natale
/collection/vini-pregiati
```

## 📝 Riepilogo

✅ **URL Base**: `https://tuosito.com/collection/`
✅ **Formato**: `/collection/{url-rewrite}`
✅ **Personalizzabile**: Sì, per ogni lingua
✅ **SEO-Friendly**: Sì, completamente
✅ **Caratteri Ammessi**: a-z, 0-9, trattino, underscore
✅ **Maiuscole**: Convertite automaticamente in minuscole
✅ **Spazi**: Sostituiti con trattini

---

**Esempio Completo**:

1. Crei collezione "Offerte Black Friday 2024"
2. Imposti URL Rewrite: `black-friday-2024`
3. Salvi
4. Collezione disponibile su: `https://tuosito.com/collection/black-friday-2024`
5. Condividi il link sui social, email, pubblicità
6. Clienti visitano la collezione
7. Profitto! 🎉

---

**Versione**: 1.1.0  
**Formato URL**: `/collection/{rewrite}`  
**Personalizzabile**: ✅ Sì
