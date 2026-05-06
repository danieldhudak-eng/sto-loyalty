# SEED_BONUSES.md — Demo Catalog Specification

> **For Claude Code.** This file is the source of truth for the bonus catalog seed. Translate it into a `BonusSeeder` (and matching `BonusCategorySeeder`) following the conventions in `CLAUDE.md`. Slovak strings go directly into the DB; do **not** route them through `lang/sk.json` — those are content, not UI chrome.
>
> All slugs are pre-defined here. Stock numbers are deliberately varied to make the admin "low stock" dashboard meaningful.
>
> For digital products, generate a **single-page placeholder PDF** per bonus during seeding (use `dompdf` or any quick PDF library), with the bonus name, "Sto Slovensko — interný materiál", and a "Demo sample" watermark. Store under `storage/app/private/bonuses/digital/{slug}.pdf` and reference via `digital_asset_path`. Real assets are uploaded by the marketing team later through the admin UI.
>
> For physical products, generate hero images using a placeholder service (`https://placehold.co/800x600?text={URL-encoded name}`) and seed via Spatie Media Library. The hero image filename should match the slug.

---

## Categories (8 total)

| slug | name (sk) | sort_order | applies_to |
|---|---|---|---|
| `technicke-prirucky` | Technické príručky | 10 | digital |
| `vzdelavanie` | Vzdelávanie a kurzy | 20 | digital |
| `nastroje-a-sablony` | Nástroje a šablóny | 30 | digital |
| `vzorkovniky` | Vzorkovníky a farby | 40 | digital |
| `pracovne-odevy` | Pracovné odevy | 50 | physical |
| `ochrana-a-oopp` | Ochrana a OOPP | 60 | physical |
| `naradie` | Náradie a meradlá | 70 | physical |
| `kancelaria-a-darceky` | Kancelária a darčeky | 80 | physical |

The `applies_to` column is informational only — used to lay out the catalog navigation. The category model itself doesn't need this column unless useful elsewhere.

---

## Digital products (10)

### 1. `prirucka-stotherm-classic`
- **Name:** Technická príručka StoTherm Classic
- **Category:** `technicke-prirucky`
- **Point cost:** 200
- **Description:** Kompletný manuál pre návrh a realizáciu kontaktného zatepľovacieho systému StoTherm Classic na rodinných a bytových domoch. PDF, 84 strán. Obsahuje detaily napojení, predpísané skladby, zoznam kompatibilných komponentov (StoLevell Uni, StoArmat Classic, kotvy Sto-Ecotwist) a checklist pre kontrolu na stavbe.

### 2. `sprievodca-rekonstrukciou-bytovych-domov`
- **Name:** Sprievodca rekonštrukciou bytových domov
- **Category:** `technicke-prirucky`
- **Point cost:** 300
- **Description:** Plánovací sprievodca pre kompletnú obnovu bytového domu — od fasády cez vstupné priestory až po spoločné zóny. PDF, 120 strán + tlačiteľný checklist 12 strán. Praktické šablóny pre komunikáciu so spoločenstvami vlastníkov bytov a vzorové harmonogramy etáp.

### 3. `bim-kniznica-revit-archicad`
- **Name:** BIM knižnica Sto pre Revit a ArchiCAD
- **Category:** `nastroje-a-sablony`
- **Point cost:** 3000
- **Description:** Kompletná knižnica BIM rodín pre Revit (.rfa) a ArchiCAD (.gsm) pokrývajúca StoTherm, StoVentec, StoCleyer a podlahové systémy. Vrátane parametrov pre tepelnotechnické výpočty a textúr v rozlíšení 4K. Aktualizované 2x ročne.

### 4. `online-kurz-etics-zima`
- **Name:** Online kurz: Aplikácia ETICS v chladnom a vlhkom počasí
- **Category:** `vzdelavanie`
- **Point cost:** 2500
- **Description:** 6-hodinový videokurz so slovenským lektorom o predĺžení stavebnej sezóny až o 70 dní pomocou produktov rady Cold & Wet (StoLevell Cold, StoArmat Cold). Po úspešnom dokončení testu certifikát s platnosťou 24 mesiacov. Doživotný prístup k materiálom.

### 5. `webinar-skolstvo-2026`
- **Name:** Záznam webinára: Materiály pre školstvo a vzdelávacie inštitúcie
- **Category:** `vzdelavanie`
- **Point cost:** 150
- **Description:** Záznam 90-minútového webinára o stavebných materiáloch pre školy 21. storočia — akustika, povrchové úpravy podláh, hygienicky odolné nátery do tried a chodieb. Vrátane Q&A bloku a stiahnuteľných slajdov.

### 6. `stocolor-selector-pro-licencia`
- **Name:** StoColor Selector PRO — ročná licencia
- **Category:** `vzorkovniky`
- **Point cost:** 1800
- **Description:** Premium prístup k online vzorkovníku farieb StoColor Selector na 12 mesiacov. Neobmedzený export vizualizácií v 4K, tímové zdieľanie projektov, prístup k uzavretým kolekciám StoSignature a prioritná podpora.

### 7. `vzorkovnik-stocolor-system-pdf`
- **Name:** Digitálny vzorkovník StoColor System
- **Category:** `vzorkovniky`
- **Point cost:** 250
- **Description:** Interaktívne PDF s vyhľadávaním obsahujúce 800+ odtieňov StoColor Systemu vrátane NCS a RAL ekvivalentov, indexov svetelnej odraznosti (HBW) a odporúčaní pre použitie na fasáde vs. v interiéri.

### 8. `kalkulacka-hrubky-zateplenia`
- **Name:** Excel kalkulačka — návrh hrúbky zateplenia
- **Category:** `nastroje-a-sablony`
- **Point cost:** 400
- **Description:** Pripravený výpočtový hárok pre odhad optimálnej hrúbky zateplenia podľa klimatickej oblasti, materiálu nosnej steny a požadovaného súčiniteľa prestupu tepla. Predvyplnené pre 8 najčastejších skladieb StoTherm. Bez maker, OpenOffice/LibreOffice kompatibilné.

### 9. `prirucka-stoventec-prevetravane-fasady`
- **Name:** Technická príručka StoVentec — prevetrávané fasády
- **Category:** `technicke-prirucky`
- **Point cost:** 250
- **Description:** Príručka pre projektovanie a realizáciu predsadených prevetrávaných fasádnych systémov StoVentec R, A, S a T. PDF, 96 strán. Obsahuje detaily pripojenia oceľového roštu, riešenie protipožiarnej ochrany a typové detaily okenných ostení.

### 10. `kniznica-detailov-fasada-dwg`
- **Name:** Knižnica fasádnych detailov — DWG/PDF
- **Category:** `nastroje-a-sablony`
- **Point cost:** 1500
- **Description:** Knižnica 150+ konštrukčných detailov vo formátoch DWG a PDF — napojenia okien, soklov, atík, dilatácií, balkónov a strešných pripojení pre kontaktné zatepľovacie systémy. Aktualizované podľa najnovších technických pravidiel ETICS.

---

## Physical products (10)

> **Variants (sizes).** Items where size matters use a `variants` JSON column on the `bonuses` table, structured as `{"S": 12, "M": 18, "L": 22, "XL": 14, "XXL": 6}` mapping size → stock. The `stock` column is the **sum** of variants and is maintained by application code, not directly. For items without sizes, `variants` is null and `stock` is the integer stock.

### 1. `ochranna-prilba-sto`
- **Name:** Ochranná prilba Sto
- **Category:** `ochrana-a-oopp`
- **Point cost:** 800
- **Stock:** 50
- **Variants:** null
- **Description:** Bezpečnostná pracovná prilba s tlačeným logom Sto. Certifikovaná podľa EN 397. Farba červená, vnútorné nastavenie obvodu hlavy 53–63 cm, hmotnosť 380 g. Vhodná pre všetky bežné stavebné práce.

### 2. `pracovne-tricko-sto`
- **Name:** Pracovné tričko Sto
- **Category:** `pracovne-odevy`
- **Point cost:** 250
- **Stock:** 200
- **Variants:** `{"S": 25, "M": 50, "L": 60, "XL": 45, "XXL": 20}`
- **Description:** Bavlnené tričko (180 g/m²) s vyšívaným logom Sto na ľavej hrudi. Strih unisex, predprané, odolné voči zrážaniu pri praní do 60 °C. Farba antracit.

### 3. `pracovne-nohavice-sto-profi`
- **Name:** Pracovné nohavice Sto Profi
- **Category:** `pracovne-odevy`
- **Point cost:** 1500
- **Stock:** 80
- **Variants:** `{"M": 18, "L": 25, "XL": 22, "XXL": 15}`
- **Description:** Odolné monterky z tkaniny Cordura 65/35 s viacerými vreckami, vystuženými kolenami (priestor pre nákolenníky) a logom Sto na bočnej strane. Reflexné prvky, vrecká na meter a kladivo. Trieda zaťaženia: profesionálne celodenné nosenie.

### 4. `softshellova-bunda-sto`
- **Name:** Softshellová bunda Sto
- **Category:** `pracovne-odevy`
- **Point cost:** 2200
- **Stock:** 60
- **Variants:** `{"S": 8, "M": 14, "L": 18, "XL": 14, "XXL": 6}`
- **Description:** Trojvrstvová softshellová bunda — vetru a vode odolná, vnútri zateplená flísom. Vyšívané logo Sto na ľavej hrudi a vzadu na pleciach. Zipsové vrecká, vetrací zips v podpazuší, sťahovacie manžety.

### 5. `mikina-s-kapucnou-sto`
- **Name:** Mikina s kapucňou Sto
- **Category:** `pracovne-odevy`
- **Point cost:** 1200
- **Stock:** 100
- **Variants:** `{"S": 12, "M": 25, "L": 30, "XL": 22, "XXL": 11}`
- **Description:** Bavlna/polyester mikina (320 g/m²) s vyšívaným logom Sto na ľavej hrudi a tlačeným nápisom Sto cez celý chrbát. Klokanie vrecko, sťahovacia kapucňa, manžety so spandexom. Pánsky aj dámsky strih.

### 6. `reflexna-vesta-sto`
- **Name:** Reflexná vesta Sto
- **Category:** `ochrana-a-oopp`
- **Point cost:** 200
- **Stock:** 150
- **Variants:** null
- **Description:** Výstražná vesta podľa EN ISO 20471 trieda 2, žltá s reflexnými pruhmi a tlačeným logom Sto na chrbte. Univerzálna veľkosť so suchým zipsom, prateľná do 60 °C. Vhodná na stavby s premávkou alebo zníženou viditeľnosťou.

### 7. `pracovne-rukavice-sto-grip`
- **Name:** Pracovné rukavice Sto Grip
- **Category:** `ochrana-a-oopp`
- **Point cost:** 100
- **Stock:** 250
- **Variants:** `{"8": 60, "9": 90, "10": 70, "11": 30}`
- **Description:** Pracovné rukavice s nylonovým úpletom a nitrilovým povrchom v dlani. Certifikované EN 388 (4-1-3-1) — odolné voči odieraniu, drobným porezaniam a manipulácii s materiálom. Vhodné na lepenie izolačných dosiek a manipuláciu s armovacími sieťkami.

### 8. `multifunkcny-noz-leatherman-sto`
- **Name:** Multifunkčný nôž Leatherman s gravírom Sto
- **Category:** `naradie`
- **Point cost:** 3500
- **Stock:** 30
- **Variants:** null
- **Description:** Originálny Leatherman Wave+ s 18 funkciami (kombinačky, nožnice, nôž, pílka, rašpľa, otvárač, kríž. skrutkovač atď.) v nerezovom prevedení s laserovým gravírom Sto. Doživotná záruka výrobcu, kožené puzdro v cene.

### 9. `profi-meter-sto-5m`
- **Name:** Profi meter Sto 5 m
- **Category:** `naradie`
- **Point cost:** 350
- **Stock:** 150
- **Variants:** null
- **Description:** Kovový zvinovací meter s gumeným ochranným plášťom, magnetickým háčikom a dvojitou stupnicou (mm + palce). Šírka pásu 25 mm pre dlhšie samostatné natiahnutie. Logo Sto vyrazené do tela. Trieda presnosti II.

### 10. `termofla-sto-750ml`
- **Name:** Termofľaša Sto 750 ml
- **Category:** `kancelaria-a-darceky`
- **Point cost:** 450
- **Stock:** 100
- **Variants:** null
- **Description:** Nerezová termofľaša s vákuovou izoláciou — udrží teplo až 12 hodín, chlad až 24 hodín. Objem 750 ml, BPA-free, nerez 18/8. Tlačené logo Sto. Vhodná na celodenný režim na stavbe.

---

## Sample state for the demo seed

After seeding bonuses, also seed **sample customer state** so the demo screens look populated:

- 1 admin user (`admin@sto.sk`, password `password`).
- **Customer A** — `demo.customer@example.test`, name "Stavebná firma Ukážka s.r.o.", SAP ID `99001`, sales org `0216`, status `active`. Pre-loaded with **3 historical imports** (3 months back, 2 months back, 1 month back) totalling ~4 800 points across 3 separate `points_credits` rows. Add 1 placed order (status `pending`), 1 accepted digital order (so demo can show the download button), 1 declined order with refund.
- **Customer B** — `demo.customer2@example.test`, name "Maliarstvo Demo s.r.o.", SAP ID `99002`, sales org `0216`, status `active`. ~1 200 points balance, no orders.
- **Customer C** — `pending.customer@example.test`, name "Nový Zákazník s.r.o.", SAP ID `99003`, sales org `0216`, status `pending_invite`. ~600 points credited from import, no login yet — admin can demo the "send invitation" flow.
- **Customer D** — `expiring.customer@example.test`, name "Expiry Test s.r.o.", SAP ID `99004`, sales org `0216`, status `active`. Has a 500-point credit that expires in 25 days (to demo the "expiring soon" notification path).

Place at least 5 orders across these customers spread over the last 60 days, with a mix of statuses (pending / accepted / declined / on_hold) so the admin queue has something to filter.

Sample import history: 3 `sales_imports` rows referencing real-looking files in `storage/app/demo/imports/` so the admin "Imports" page is non-empty. Use the structure from the real SAP export described in `INITIAL.md`.

---

## Notes for the seeder implementation

- Seed bonus categories first, then bonuses, then media (Spatie Media Library), then customers, then sample imports + credits + orders.
- Wrap everything in a DB transaction.
- Make the seeder safe to re-run in dev: `Bonus::truncate()` etc. ONLY when `app()->environment(['local', 'testing'])` — never in production seed runs.
- All Slovak strings are content. Don't put them in `lang/sk.json`.
- For the placeholder PDFs, dompdf is already a Laravel-friendly choice; keep them under 50 KB each.
- For placeholder images, fetch from placehold.co at seed time and store via Spatie Media Library to mimic the real upload flow.
