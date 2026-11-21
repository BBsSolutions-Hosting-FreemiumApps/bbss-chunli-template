# NOVAMIRA.md — site-specifieke conversie-instructie (chunli.nl)

Doel: de one-pager van https://chunli.nl/ foutloos en 1-op-1 vertalen naar native, visueel bewerkbare CrocoBuilder-elementen op de Novamira-WordPress-omgeving. Novamira MCP volgt deze regels bij de omzetting. De generieke delen zijn overgenomen uit nynke02-wp; chunli-specifieke waarden worden herleid uit de gedownloade bron-HTML en bron-CSS en in dit bestand ingevuld bij de betreffende fase.

## 0. Vereiste invoer

- De volledige bron-HTML en de gediënde CSS/JS van chunli.nl zijn verplichte invoer en worden in `bron/` in deze repo vastgelegd vóór de sectie-fases.
- Vaste waarden (kleuren, spacing, fonts, breakpoints) altijd uit de werkelijke bron-tokens herleiden, nooit zelf kiezen.
- Inhoud is geen onderdeel van de conversie: ontbrekende bedrijfsgegevens blijven placeholders; de converter verzint nooit inhoud.

## 1. Fasevolgorde

1. Fase 1 — triviale zaken vooraan: sitetaal (language_attributes, exact `lang="nl-NL"`), paginatitel (blogname/blogdescription + document_title_separator), meta description (wp_head prio 2).
2. Bron vastleggen: volledige HTML, gediënde CSS en JS van chunli.nl naar `bron/`; asset-lijst opstellen (logo Chunli rode stempel, foto's, iconen).
3. Global Style Tools: bron-CSS volledig importeren; tokens worden global styles, component-classes blijven als CSS-classes werken. Bij conflict wint de class.
4. Assets uploaden naar de Media Library.
5. Theme Builder: paginatemplate met weergaveconditie, skip-link, main id="main"; daarna header (nav met logo) en footer.
6. Secties 1 t/m 12 volgens de data-section-tabel in `docs/fase-0-audit.md`, hoogstens twee secties per prompt.

## 2. Vier behandelvormen per component (verplicht vooraf te classificeren)

1. Document-attributen: `content.__attrs = [{name: "...", value: "..."}]` op de node in het builder-document; voor anker-id's, data-section, aria-attributen, role.
2. Bounded HTML in tekstinhoud: content.text van een Text-element (leaf) accepteert markup-spannen binnen de tekst.
3. the_content-filter (rond prio 100/101/102): runtime-onderdelen in de content, bijv. exacte markup van de hero, chevron-vervanging, reveal-klassen.
4. Output-buffering rond de header-locatie-acties (`jet-theme-core/theme-builder/render/header-location/before` ob_start, `/after` ob_get_clean + str_replace): alles wat een button-root nodig heeft; CrocoBuilder beta.19 kent geen button- of html-elementtype.

## 3. Architectuurfeiten CrocoBuilder beta.19 (via Novamira)

- Front-end rendert uit postmeta `_crocoblocks_data` via maybe_render_frontend (the_content prio 99); post_content is alleen serialisatie-cache. wp:html (core/html) is de canonical serialisatievorm; er bestaat geen html-elementtype.
- Elementtypes: link, image, svg, heading, text, post_content, decorative, grid, query_loop, pagination, block, collection, collection_item, nav_menu. Text is leaf (children genegeerd). Block-tags: geen button; svg rendert svgMarkup volledig.
- SQL-tabellen wp_cb_* (wp_cb_theme_template_meta meta_key "document", template_id 1=header 2=footer; wp_cb_variables kolom variable_var) bevatten kale JSON zonder WordPress-slashing: lezen met json_decode($raw, true) of na stripslashes, schrijven met wp_json_encode. Postmeta `_crocoblocks_data` juist wel met addslashes(wp_json_encode()).
- Novamira-sandbox (wp-content/novamira-sandbox/): de loader includeert ALLE .php-bestanden in de map. Back-ups daar nooit als .php laten staan (herdeclaratie zet de hele support-laag stil met een .crashed-marker); back-ups hernoemen naar .php.txt en de marker verwijderen.

## 4. Conversie-checklist (lessen uit de nynke02-wp-meetronde, verplicht)

De volgorde is de volgorde van afhandelen. Cline en Devin checken deze punten vóór en tijdens elke meetronde.

1. **Triviale zaken vooraan af:** sitetaal (filter op language_attributes voor exacte lang-attribuut), paginatitel (blogname/blogdescription + document_title_separator), meta description (wp_head prio 2). Vijf minuten werk, direct correcte site.
2. **@keyframes toetsen zodra de CrocoBuilder-compile draait, niet pas achteraf.** De compile schrijft scoping-prefixen binnen keyframe-selectors (letterlijk `@keyframes breathe{.hero-waves 0%{...}}`), ongeldig per CSS-spec: browsers verwerpen de keyframes en alle animatie staat stil. Geldige keyframes vanaf het begin letterlijk uit de bron kopiëren naar het overrides-bestand, met een `@media (prefers-reduced-motion: reduce)`-blok conform de bron.
3. **Na elke import niet alleen de markup controleren maar ook de gediënde CSS en JS zelf** (het bestand dat de browser binnenkrijgt); het keyframe-defect stond daarin en was in de pagina-render niet zichtbaar.
4. **Per component vóór de uitvoering classificeren welke behandelvorm geldt en die in het plan opnemen** (de vier vormen in regel 2 hierboven); dit scheelt de zoekweg per bevinding.
5. **Meetregels:** cache-busters nooit gereserveerde namen geven (tb = trackback geeft een 404-titel in de meting); id-tellingen altijd met woordgrens, `preg_match('~(?<![a-z0-9_-])id="X"~')`, om vals alarm te vermijden (data-id bevat id="X" als substring).
6. **Cache- en opcache-discipline:** na elke file-write opcache_reset() + opcache_invalidate() + wp_cache_flush(); na elke meta/post-write clean_post_cache() + wp_cache_flush(). Meten via wp_remote_get met cache-buster naast een echte-browser-render (apify web_fetch met formats:["raw"], wait 9000) om ook het JS-gedrag te verifiëren.
7. **Na elke fase rapporteren wat is geland en wachten op het volgende nummer of de volgende instructie van de opdrachtgever.**
