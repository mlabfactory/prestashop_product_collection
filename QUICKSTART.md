# Quick Start Guide - Mlab Product Collection

## 🚀 Installazione in 3 Passi

### 1️⃣ Installa il Modulo
```
1. Vai in PrestaShop > Moduli > Module Manager
2. Cerca "Mlab Product Collection"
3. Clicca "Installa"
```

### 2️⃣ Crea la Tua Prima Collezione
```
1. Vai in Moduli > Module Manager > Configura "Mlab Product Collection"
2. Clicca "Aggiungi Collezione"
3. Compila:
   - Nome: "Offerte Speciali"
   - URL: "offerte-speciali"
   - Meta Title: "Le Nostre Migliori Offerte"
   - Meta Description: "Scopri le offerte speciali..."
4. Carica un'immagine (1200x600px)
5. Seleziona i prodotti:
   - 🔍 Usa il campo RICERCA per trovare prodotti velocemente
   - Digita il nome o ID del prodotto
   - Tieni premuto Ctrl per selezionare multipli
   - Premi ESC per vedere tutti i prodotti di nuovo
6. Attiva lo switch "Active"
7. Salva
```

### 3️⃣ Visualizza la Collezione
```
Vai all'URL: https://tuosito.com/collection/offerte-speciali
```

## 📋 Esempio Completo

### Collezione "Black Friday 2024"

**Nome**: Black Friday 2024
**URL Rewrite**: black-friday-2024
**Meta Title**: Black Friday 2024 - Sconti Fino al 70% | Il Tuo Negozio
**Meta Description**: Approfitta delle offerte Black Friday 2024. Sconti fino al 70% su prodotti selezionati. Spedizione gratuita.

**Descrizione**:
```html
<h2>Black Friday 2024 - Offerte Imperdibili!</h2>
<p>Quest'anno il Black Friday è ancora più speciale con sconti fino al 70% sui nostri prodotti migliori.</p>
<p><strong>Vantaggi:</strong></p>
<ul>
  <li>Sconti fino al 70%</li>
  <li>Spedizione gratuita</li>
  <li>Reso facile entro 30 giorni</li>
</ul>
```

**Immagine**: Banner 1200x600px con scritta "Black Friday 2024"

**Prodotti**: Seleziona 20-30 prodotti in offerta

**URL Finale**: https://tuosito.com/collection/black-friday-2024

## 🎯 Casi d'Uso Comuni

### 1. Collezione Stagionale
```
Nome: Primavera Estate 2024
URL: primavera-estate-2024
Prodotti: Novità stagione, 30-40 prodotti
```

### 2. Collezione Best Seller
```
Nome: I Più Venduti
URL: piu-venduti
Prodotti: Top 20 prodotti più venduti
Aggiornare mensilmente
```

### 3. Collezione Tematica
```
Nome: Idee Regalo Natale
URL: idee-regalo-natale
Prodotti: Prodotti perfetti per regali
```

### 4. Collezione Brand
```
Nome: Collezione Nike
URL: collezione-nike
Prodotti: Tutti i prodotti Nike
```

### 5. Collezione Offerte
```
Nome: Super Sconti
URL: super-sconti
Prodotti: Prodotti scontati
Aggiornare settimanalmente
```

## 🔧 Tips & Tricks

### 🔍 Ricerca Prodotti (NUOVO!)
- **Ctrl/Cmd + F**: Focus rapido sul campo ricerca
- **Digita nome o ID**: Filtra prodotti in tempo reale
- **ESC**: Pulisci ricerca e mostra tutti i prodotti
- **Ricerca multipla**: Cerca "nike", seleziona → ESC → cerca "adidas", seleziona

### 🖼️ Immagini Perfette
- **Dimensione**: 1200x600px (proporzione 2:1)
- **Peso**: Max 500KB
- **Formato**: JPG ottimizzato
- **Tool**: TinyPNG.com per compressione

### 📝 SEO Ottimale
- **Meta Title**: 50-60 caratteri, include parola chiave
- **Meta Description**: 150-160 caratteri, call-to-action
- **URL**: breve, descrittivo, keywords separate da trattini

### 🎨 Design Efficace
- Usa immagini di qualità per il cover
- Scrivi descrizioni coinvolgenti
- Limita a 30-50 prodotti per collezione
- Organizza prodotti in ordine logico

### ⚡ Performance
- Ottimizza immagini prima dell'upload
- Non esagerare con il numero di collezioni attive
- Aggiorna solo quando necessario
- Rimuovi prodotti non disponibili

## ❓ FAQ Rapide

**Q: Quante collezioni posso creare?**
A: Illimitate! Ma mantienile organizzate.

**Q: Posso avere lo stesso prodotto in più collezioni?**
A: Sì, assolutamente.

**Q: Come cambio l'ordine dei prodotti?**
A: L'ordine segue la selezione. Per riordinare, riseleziona i prodotti.

**Q: L'immagine è obbligatoria?**
A: No, ma consigliata per un miglior impatto visivo.

**Q: Posso tradurre le collezioni?**
A: Sì, il modulo supporta tutte le lingue installate.

**Q: Come disattivo temporaneamente una collezione?**
A: Clicca sullo switch di stato nella lista collezioni.

**Q: Posso personalizzare il design?**
A: Sì, modifica il file views/css/collection.css

**Q: Come faccio il backup?**
A: Esporta le tabelle ps_mlab_collection* dal database.

## 🆘 Problemi Comuni

### Collezione non visibile
1. Verifica che sia attiva (switch verde)
2. Pulisci cache PrestaShop
3. Verifica URL rewrite (no spazi, no caratteri speciali)

### Immagine non caricata
1. Verifica permessi directory: `chmod 755 views/img/collections/`
2. Controlla dimensione max upload in PHP
3. Usa formato JPG, PNG o GIF

### Prodotti non appaiono
1. Verifica che i prodotti siano attivi
2. Verifica stock disponibile
3. Pulisci cache

### Errore 404
1. Pulisci cache PrestaShop
2. Verifica che il modulo sia installato correttamente
3. Prova a reinstallare il modulo

## 📞 Supporto

**Email**: tech@mlabfactory.com

Includi sempre:
- Versione PrestaShop
- Descrizione problema
- Screenshot

## ✅ Checklist Go-Live

Prima di andare in produzione:

- [ ] Modulo installato e testato
- [ ] Almeno 3 collezioni create
- [ ] Immagini ottimizzate caricate
- [ ] Meta tags SEO compilati
- [ ] URL testate e funzionanti
- [ ] Design responsive verificato (mobile/tablet)
- [ ] Cache pulita
- [ ] Backup database effettuato

## 🎉 Buon Lavoro!

Ora sei pronto per creare collezioni di prodotti straordinarie!

---

**Mlab Product Collection v1.0.0**
© 2024 MLab Factory - tech@mlabfactory.com
