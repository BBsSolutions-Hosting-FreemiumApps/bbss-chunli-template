# Fase 0 — audit bronsite chunli.nii

Opgehaald op 21-11-2026 van https://chunli.nl/. De bronsite is zelf al WordPress (skip-link "Ga naar de inhoud"); de conversie is een 1-op-1 herbouw in CrocoBuilder.

## Meta

- Meta description (letterlijk): "Doorbreek oude patronen. Omarm jouw heelheid. Geen pleisters plakken, maar wortels aanpakken. Voor kritische denkers die klaar zijn om écht te helen – emotioneel, mentaal en fysiek."
- Sitetaal: nl-NL.
- Navigatie (header-screenshot): Home, Werkwijze, Over mij, Tarieven, Events, Retraite, Lessen Qigong, Contact.
- Logo-asset geleverd: Chunli logo, Nancy Wong, rode stempel, transparant PNG.

## Sectie-inventaris (1-op-1, elk met data-section)

| Nr | data-section | Inhoud | Bijzonderheden |
|---|---|---|---|
| 1 | hero | H1 "Doorbreek oude patronen. Omarm jouw heelheid." + subtekst + intake-blok + "Introductie-Doorbraaksessies" met tarief EUR 250,- en mail/tel-CTA | aktive animatie mogelijk in de bron; toetsen bij de compile |
| 2 | filter | "Is deze plek voor jou?" met vijf bullets en contact-CTA | bullets met vette lead-ins |
| 3 | about | "Van symptoom naar bron": Nancy Lee Wong, Chinese naam Chunli Lente Jasmijn, vijf kwalificaties, QiGong/TaiJi/xingqi/daoyin met Chinese karakters | Chinese karakters exact overnemen |
| 4 | werkwijze | drie lopende teksten + cliëntcitaat | |
| 5 | orgaan | "Hoe ik werk met jouw lichaam?" met vijf orgaan-voorbeelden (Lever, Milt, Hart, Nieren, Longen) | pijl-tekens exact overnemen |
| 6 | nazorg | "Hoe je lichaam reageert na een sessie?" | |
| 7 | yinyang | "Lichaam & geest – Yin & Yang", vier voorbeelden, negen cliëntcitaties | lang tekstblok |
| 8 | tarieven | pakket nieuw 4x60 EUR 350 (87,50 per sessie), los EUR 100, online EUR 100, bestaand EUR 80 t/m 31-12-2026 en EUR 95 vanaf 01-01-2027, tarieventabel 6 rijen, Qigong 12 lessen EUR 240, BTW-informatie | tabel: CrocoBuilder heeft geen table-type; wp:html + the_content-filter |
| 9 | behandelweg | twee opties met uitschuifbare "Lees meer"-blokken + FAQ 3 items + contact-slot | interactief fold-gedrag: the_content-filter + runtime-JS |
| 10 | abonnement | "Gezondheidsabonnement" teaser met gemarkeerde kernzin + mail-CTA | "in de maak" |
| 11 | lessen | "Lessen Qigong": lestijden donderdag 19:00-20:30, prijs EUR 240, locatie Zwarteweg 133 Aalsmeer met parkeerinstructie, proefles-blok TaiJiGong/TaiJiQuan/TaiJiForm | |
| 12 | contact | footer/contact | nader te inspecteren via server-render |

## Behandelvorm-classificatie

- Document-attributen: ankers en data-section op alle sectie-nodes, nav-id's.
- Bounded HTML: alle vet/cursief-markeringen, Chinese karakters, brand-span in de hero.
- Tarieventabel (8) en behandelweg-fold + FAQ (9): the_content-filter met runtime-JS in de centrale JS-poort.
- Header/nav met logo: via wp_cb_theme_template_meta document, logo als image-asset.
