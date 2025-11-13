# Guida all'installazione - Mlab Product Collection

## Installazione rapida

### 1. Upload del modulo

Carica la cartella `mlab_product_collection` nella directory `/modules/` del tuo PrestaShop.

### 2. Installazione

1. Accedi al Back Office di PrestaShop
2. Vai in **Moduli > Module Manager**
3. Cerca "Mlab Product Collection"
4. Clicca su **Installa**

### 3. Configurazione

Dopo l'installazione, il modulo creerà automaticamente:
- 4 tabelle nel database per gestire le collezioni
- La directory `/modules/mlab_product_collection/views/img/collections/` per le immagini

### 4. Verifica permessi

Assicurati che la directory delle immagini abbia i permessi corretti:

```bash
chmod 755 /modules/mlab_product_collection/views/img/collections/
```

## Creazione della prima collezione

### Passo 1: Accedi alla configurazione
- Vai in **Moduli > Module Manager**
- Cerca "Mlab Product Collection"
- Clicca su **Configura**

### Passo 2: Aggiungi una nuova collezione
- Clicca su **"Aggiungi Collezione"**

### Passo 3: Compila i campi

#### Per ogni lingua attiva:

**Nome** (obbligatorio)
```
Esempio: Offerte di Natale 2024
```

**Descrizione** (opzionale)
```
Scopri le nostre migliori offerte per il Natale 2024. 
Prodotti selezionati con sconti fino al 50%.
```

**URL Rewrite** (obbligatorio)
```
Esempio: offerte-natale-2024
(solo lettere minuscole, numeri e trattini)
```

**Meta Title** (opzionale, consigliato per SEO)
```
Esempio: Offerte Natale 2024 - Sconti fino al 50% | Nome Negozio
```

**Meta Description** (opzionale, consigliato per SEO)
```
Esempio: Approfitta delle offerte di Natale 2024 sul nostro shop. 
Prodotti selezionati con sconti fino al 50%. Spedizione gratuita.
```

### Passo 4: Impostazioni aggiuntive

**Stato**
- Attiva/Disattiva per rendere visibile la collezione nel frontend

**Immagine di copertina**
- Dimensione consigliata: 1200x600 pixel
- Formati supportati: JPG, PNG, GIF
- Peso massimo: dipende dalla configurazione PHP (di solito 2-8MB)

**Selezione prodotti**
- Tieni premuto Ctrl (Windows/Linux) o Cmd (Mac) per selezionare più prodotti
- I prodotti appariranno nell'ordine di selezione

### Passo 5: Salva
- Clicca su **"Salva"**

## Accesso alla collezione

Dopo aver creato e attivato una collezione, sarà accessibile all'URL:

```
https://tuosito.com/collection/url-rewrite
```

Esempio:
```
https://tuosito.com/collection/offerte-natale-2024
```

## Risoluzione problemi comuni

### La collezione non appare

1. **Verifica che sia attiva**
   - Vai nella lista collezioni
   - Controlla che l'icona di stato sia verde (attiva)

2. **Pulisci la cache**
   - Vai in **Impostazioni avanzate > Prestazioni**
   - Clicca su **Pulisci cache**

3. **Verifica le rotte**
   - La rotta dovrebbe essere registrata automaticamente
   - Prova a reinstallare il modulo se necessario

### L'immagine non viene caricata

1. **Verifica i permessi della directory**
   ```bash
   chmod 755 /modules/mlab_product_collection/views/img/collections/
   ```

2. **Verifica la dimensione del file**
   - Controlla il limite di upload in php.ini
   - `upload_max_filesize` e `post_max_size`

3. **Verifica il formato dell'immagine**
   - Usa formati standard: JPG, PNG, GIF

### I prodotti non appaiono

1. **Verifica che i prodotti siano attivi**
   - Controlla nel catalogo prodotti

2. **Verifica lo stock**
   - Il modulo mostra solo prodotti disponibili

3. **Pulisci la cache di PrestaShop**

### Errore 404 sulla pagina collezione

1. **Pulisci la cache**
2. **Verifica l'URL rewrite**
   - Non deve contenere caratteri speciali
   - Solo lettere minuscole, numeri e trattini
3. **Verifica che la rotta sia registrata**
   - Reinstalla il modulo se necessario

## Aggiornamento del modulo

1. **Backup**
   - Fai sempre un backup del database prima di aggiornare
   - Backup delle immagini in `/views/img/collections/`

2. **Disinstalla la vecchia versione**
   - (Le tabelle e i dati verranno eliminati)

3. **Installa la nuova versione**

4. **Ripristina i dati se necessario**

## Supporto tecnico

Per assistenza:
- Email: tech@mlabfactory.com
- Includi sempre:
  - Versione di PrestaShop
  - Versione PHP
  - Descrizione del problema
  - Screenshot se possibile

## Best Practices

### SEO
1. Usa sempre meta title e meta description personalizzati
2. Includi parole chiave rilevanti
3. Mantieni il meta title sotto i 60 caratteri
4. Mantieni la meta description tra 150-160 caratteri

### Immagini
1. Ottimizza le immagini prima del caricamento
2. Usa nomi file descrittivi
3. Mantieni dimensioni coerenti (1200x600px consigliato)

### URL
1. Usa URL brevi e descrittivi
2. Includi parole chiave
3. Evita numeri generici
4. Usa trattini per separare le parole

### Prodotti
1. Limita il numero di prodotti per collezione (max 50-100)
2. Raggruppa prodotti correlati
3. Aggiorna regolarmente le collezioni
4. Rimuovi prodotti non disponibili

## Esempi d'uso

### Collezione stagionale
```
Nome: Collezione Primavera-Estate 2024
URL: primavera-estate-2024
Meta Title: Nuova Collezione Primavera Estate 2024 | Nome Negozio
Meta Description: Scopri la nuova collezione primavera estate 2024...
```

### Collezione promozionale
```
Nome: Black Friday 2024
URL: black-friday-2024
Meta Title: Black Friday 2024 - Offerte Imperdibili | Nome Negozio
Meta Description: Approfitta del Black Friday 2024...
```

### Collezione tematica
```
Nome: I Bestseller del mese
URL: bestseller-del-mese
Meta Title: I Prodotti Più Venduti del Mese | Nome Negozio
Meta Description: Scopri i prodotti più amati dai nostri clienti...
```
