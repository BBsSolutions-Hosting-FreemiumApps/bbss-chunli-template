# bbss-chunli-template

Exacte conversie van https://chunli.nl/ naar WordPress/CrocoBuilder op de Novamira-omgeving. Fasegewijs uitgevoerd door Cline (code-server VPS) en Devin (GitHub), conform de checklist in NOVAMIRA.md en het kennisitem wp-croco-conversie.

## Structuur

- `NOVAMIRA.md` — conversie-instructie en verplichte checklist (generieke delen overgenomen uit nynke02-wp, chunli-specifiek aangevuld; plaatselijke waarden nog in te vullen uit de bronsite).
- `docs/fase-0-audit.md` — audit en sectie-inventaris van de bronsite.
- `wp-content/novamira-sandbox/chunli-site-support.php` — centrale support-file per site (fase 1: sitetaal, paginatitel, meta description).

## Doelomgeving

WordPress-subsite: https://chunli-template-wp.bbss.pro. Fase 1-uitvoering (support-file in de sandbox + wp-cli-opties) vindt plaats zodra deze subsite bestaat.

## Werkwijze

- Eén fase per prompt: eerst korte audit, dan de exacte wijziging.
- Na elke fase rapporteren wat is geland en wachten op het volgende nummer of de volgende instructie.
- Verificatie na elke fase: server-render met cache-buster plus echte-browser-render; gediënde CSS en JS meebekijken, niet alleen de markup.
- Nooit back-ups als `.php` in de Novamira-sandbox; bij elke verificatie op een `.crashed`-marker controleren.
