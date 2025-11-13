# Mlab Product Collection Module

## Descrizione

Modulo PrestaShop per creare e gestire collezioni di prodotti personalizzate. Le collezioni sono pagine simili alle categorie ma completamente personalizzabili, dove puoi selezionare manualmente i prodotti da visualizzare, definire URL SEO-friendly, meta tag, descrizioni e immagini di copertina.

## Caratteristiche

- ✅ **Creazione di collezioni illimitate** - Crea tutte le collezioni di prodotti che desideri
- ✅ **Selezione manuale dei prodotti** - Scegli esattamente quali prodotti mostrare in ogni collezione
- ✅ **URL personalizzate** - Definisci URL SEO-friendly per ogni collezione (es: `/collection/offerte-natale`)
- ✅ **SEO completo** - Meta title e meta description personalizzabili per ogni lingua
- ✅ **Multilingua** - Supporto completo per tutte le lingue installate
- ✅ **Multishop** - Compatibile con configurazioni multishop
- ✅ **Immagini di copertina** - Carica un'immagine banner per ogni collezione
- ✅ **Descrizioni ricche** - Aggiungi descrizioni HTML per ogni collezione
- ✅ **Gestione posizioni** - Ordina i prodotti all'interno della collezione
- ✅ **Attiva/Disattiva** - Controlla la visibilità di ogni collezione
- ✅ **Design responsive** - Perfettamente compatibile con tutti i dispositivi

## Requisiti

- PrestaShop 8.0.0 o superiore
- PHP 7.2 o superiore
- Moduli GD o Imagick per la gestione delle immagini

## Installazione

1. Scarica il modulo
2. Vai in Back Office > Moduli > Module Manager
3. Clicca su "Carica un modulo"
4. Seleziona il file ZIP del modulo
5. Clicca su "Installa"

Oppure carica manualmente la cartella del modulo in `/modules/mlab_product_collection/`

## Utilizzo

### Creazione di una nuova collezione

1. Vai in **Moduli > Product Collection**
2. Clicca su **"Aggiungi Collezione"**
3. Compila i campi per ogni lingua:
   - **Nome**: Il nome della collezione (es: "Offerte di Natale")
   - **Descrizione**: Testo descrittivo che apparirà nella pagina
   - **URL Rewrite**: L'URL della pagina (es: "offerte-natale")
   - **Meta Title**: Il titolo SEO per i motori di ricerca
   - **Meta Description**: La descrizione SEO per i motori di ricerca
4. Attiva/Disattiva la collezione con lo switch
5. Carica un'immagine di copertina (dimensione consigliata: 1200x600px)
6. Seleziona i prodotti da includere:
   - Usa il campo di **ricerca** per filtrare i prodotti per nome o ID
   - Tieni premuto Ctrl/Cmd per selezioni multiple
   - Usa **Ctrl+F** per accedere rapidamente alla ricerca
   - Premi **ESC** per pulire la ricerca e vedere tutti i prodotti
7. Clicca su **"Salva"**

### Modifica di una collezione

1. Vai in **Moduli > Product Collection**
2. Clicca su **"Modifica"** accanto alla collezione desiderata
3. Apporta le modifiche necessarie
4. Clicca su **"Salva"**

### Eliminazione di una collezione

1. Vai in **Moduli > Product Collection**
2. Clicca su **"Elimina"** accanto alla collezione desiderata
3. Conferma l'eliminazione

## Struttura URL

Le collezioni sono accessibili tramite URL friendly:

```
https://tuosito.com/collection/nome-collezione
```

Dove `nome-collezione` corrisponde al campo "URL Rewrite" che hai definito.

## Struttura del modulo (MVC)

```
mlab_product_collection/
├── mlab_product_collection.php          # Classe principale del modulo
├── controllers/
│   └── front/
│       └── collection.php                # Controller frontend
├── src/
│   ├── Model/
│   │   └── Collection.php                # Model della collezione
│   └── Controllers/
│       └── Admin/
│           └── CollectionController.php  # Controller backend
├── views/
│   ├── templates/
│   │   ├── admin/                        # Template backend (generati dinamicamente)
│   │   └── front/
│   │       └── collection.tpl            # Template frontend
│   ├── css/
│   │   └── collection.css                # Stili CSS
│   └── img/
│       └── collections/                   # Directory per le immagini delle collezioni
└── config.json                           # Configurazione modulo
```

## Database

Il modulo crea 4 tabelle nel database:

- `ps_mlab_collection` - Dati principali delle collezioni
- `ps_mlab_collection_lang` - Traduzioni multilingua
- `ps_mlab_collection_shop` - Relazioni multishop
- `ps_mlab_collection_product` - Associazioni prodotti-collezioni

## Hooks utilizzati

- `displayHeader` - Aggiunge CSS al frontend
- `moduleRoutes` - Definisce le URL personalizzate

## Personalizzazione del template

Puoi personalizzare il template copiandolo nel tuo tema:

```
/themes/tuo_tema/modules/mlab_product_collection/views/templates/front/collection.tpl
```

Il template eredita da `page.tpl` e utilizza le miniature dei prodotti standard del tema.

## Compatibilità

- ✅ PrestaShop 8.0+
- ✅ PrestaShop 9.0+
- ✅ PHP 7.2+
- ✅ PHP 8.0+
- ✅ PHP 8.1+
- ✅ PHP 8.2+

## Supporto

Per supporto tecnico o segnalazione bug, contatta: tech@mlabfactory.com

## Changelog

### Versione 1.1.0 (2024)
- ✨ **NEW**: Campo di ricerca prodotti in tempo reale
- ✨ **NEW**: Filtro per nome e ID prodotto
- ✨ **NEW**: Scorciatoie da tastiera (Ctrl+F, ESC)
- ✨ **NEW**: Feedback visivo con conteggio risultati
- 🎨 Miglioramenti UI per selezione prodotti
- 📚 Documentazione funzionalità ricerca

### Versione 1.0.0 (2024)
- Prima release
- Creazione e gestione collezioni
- Supporto multilingua e multishop
- SEO completo
- Upload immagini di copertina
- Gestione prodotti personalizzata

## Licenza

Questo modulo è proprietario di MLab Factory.

## Autore

**MLab Factory**
- Website: https://mlabfactory.com
- Email: tech@mlabfactory.com
