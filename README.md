# Venticento — WordPress Theme

Tema WordPress custom in PHP puro + ACF Free per **Venticento**, online magazine
sui giovani artisti di Milano. Nessun page builder, nessun plugin a pagamento.

## Requisiti

- WordPress 6.x
- PHP 7.4+
- Plugin consigliati (gratuiti): **Advanced Custom Fields (ACF Free)** — opzionale,
  il tema funziona anche senza, con fallback graceful.

## Installazione

1. Comprimere la cartella `venticento/` in `venticento.zip` (già incluso nel repo).
2. WordPress admin → **Aspetto → Temi → Carica tema** → selezionare `venticento.zip`.
3. Attivare il tema. Alla prima attivazione vengono registrati il CPT `interview`,
   la tassonomia `art_category` con i termini predefiniti, e le rewrite rules
   vengono ricaricate automaticamente.
4. (Opzionale) Installare ACF Free per i campi custom e la pagina opzioni
   **Venticento** (sezione About della Home).

## Struttura dei dati

| Elemento | Sorgente |
|---|---|
| Nome artista | Titolo del post `interview` |
| Preview card | Riassunto (excerpt) |
| Immagine card | Immagine in evidenza (featured image) |
| Immagine hero single | Campo ACF `vc_hero_image` (738×500) |
| Tempo di lettura | Campo ACF `vc_read_time` |
| Nome redattore | Campo ACF `vc_author_name` |
| Categoria | Tassonomia `art_category` |
| Flag hero Home | Campo ACF `vc_is_featured` |

## Sviluppo

- Stili: `assets/css/main.css` (CSS custom properties, nessun framework).
- Script: `assets/js/main.js` (dropdown, scroll-spy ToC, load more AJAX).
- Template parts riutilizzabili in `template-parts/`.

## Ricostruire lo zip

```bash
zip -rq venticento.zip venticento -x "*.DS_Store"
```
