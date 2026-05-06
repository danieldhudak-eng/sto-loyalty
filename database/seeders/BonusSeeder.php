<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Bonus;
use App\Models\BonusCategory;
use Illuminate\Database\Seeder;

class BonusSeeder extends Seeder
{
    public function run(): void
    {
        $cat = fn (string $slug) => BonusCategory::where('slug', $slug)->value('id');

        $bonuses = [
            // ── Digital ──────────────────────────────────────────────────────
            [
                'slug' => 'prirucka-stotherm-classic',
                'name' => 'Technická príručka StoTherm Classic',
                'bonus_category_id' => $cat('technicke-prirucky'),
                'type' => 'digital', 'cost_points' => 200, 'stock' => 999,
                'description' => 'Kompletný manuál pre návrh a realizáciu kontaktného zatepľovacieho systému StoTherm Classic. PDF, 84 strán.',
            ],
            [
                'slug' => 'sprievodca-rekonstrukciou-bytovych-domov',
                'name' => 'Sprievodca rekonštrukciou bytových domov',
                'bonus_category_id' => $cat('technicke-prirucky'),
                'type' => 'digital', 'cost_points' => 300, 'stock' => 999,
                'description' => 'Plánovací sprievodca pre kompletnú obnovu bytového domu. PDF, 120 strán + checklist.',
            ],
            [
                'slug' => 'bim-kniznica-revit-archicad',
                'name' => 'BIM knižnica Sto pre Revit a ArchiCAD',
                'bonus_category_id' => $cat('nastroje-a-sablony'),
                'type' => 'digital', 'cost_points' => 3000, 'stock' => 999,
                'description' => 'Kompletná knižnica BIM rodín pre Revit (.rfa) a ArchiCAD (.gsm). Aktualizované 2x ročne.',
            ],
            [
                'slug' => 'online-kurz-etics-zima',
                'name' => 'Online kurz: Aplikácia ETICS v chladnom a vlhkom počasí',
                'bonus_category_id' => $cat('vzdelavanie'),
                'type' => 'digital', 'cost_points' => 2500, 'stock' => 999,
                'description' => '6-hodinový videokurz o predĺžení stavebnej sezóny. Certifikát po dokončení.',
            ],
            [
                'slug' => 'webinar-skolstvo-2026',
                'name' => 'Záznam webinára: Materiály pre školstvo',
                'bonus_category_id' => $cat('vzdelavanie'),
                'type' => 'digital', 'cost_points' => 150, 'stock' => 999,
                'description' => 'Záznam 90-minútového webinára o materiáloch pre školy 21. storočia.',
            ],
            [
                'slug' => 'stocolor-selector-pro-licencia',
                'name' => 'StoColor Selector PRO — ročná licencia',
                'bonus_category_id' => $cat('vzorkovniky'),
                'type' => 'digital', 'cost_points' => 1800, 'stock' => 999,
                'description' => 'Premium prístup k online vzorkovníku farieb StoColor Selector na 12 mesiacov.',
            ],
            [
                'slug' => 'vzorkovnik-stocolor-system-pdf',
                'name' => 'Digitálny vzorkovník StoColor System',
                'bonus_category_id' => $cat('vzorkovniky'),
                'type' => 'digital', 'cost_points' => 250, 'stock' => 999,
                'description' => 'Interaktívne PDF s 800+ odtieňmi StoColor Systemu vrátane NCS a RAL ekvivalentov.',
            ],
            [
                'slug' => 'kalkulacka-hrubky-zateplenia',
                'name' => 'Excel kalkulačka — návrh hrúbky zateplenia',
                'bonus_category_id' => $cat('nastroje-a-sablony'),
                'type' => 'digital', 'cost_points' => 400, 'stock' => 999,
                'description' => 'Výpočtový hárok pre odhad optimálnej hrúbky zateplenia. Bez makier, LibreOffice kompatibilné.',
            ],
            [
                'slug' => 'prirucka-stoventec-prevetravane-fasady',
                'name' => 'Technická príručka StoVentec — prevetrávané fasády',
                'bonus_category_id' => $cat('technicke-prirucky'),
                'type' => 'digital', 'cost_points' => 250, 'stock' => 999,
                'description' => 'Príručka pre projektovanie predsadených prevetrávaných fasádnych systémov StoVentec. PDF, 96 strán.',
            ],
            [
                'slug' => 'kniznica-detailov-fasada-dwg',
                'name' => 'Knižnica fasádnych detailov — DWG/PDF',
                'bonus_category_id' => $cat('nastroje-a-sablony'),
                'type' => 'digital', 'cost_points' => 1500, 'stock' => 999,
                'description' => 'Knižnica 150+ konštrukčných detailov vo formátoch DWG a PDF.',
            ],

            // ── Physical ─────────────────────────────────────────────────────
            [
                'slug' => 'ochranna-prilba-sto',
                'name' => 'Ochranná prilba Sto',
                'bonus_category_id' => $cat('ochrana-a-oopp'),
                'type' => 'physical', 'cost_points' => 800, 'stock' => 50,
                'variants' => null,
                'description' => 'Bezpečnostná pracovná prilba EN 397. Červená, 53–63 cm.',
            ],
            [
                'slug' => 'pracovne-tricko-sto',
                'name' => 'Pracovné tričko Sto',
                'bonus_category_id' => $cat('pracovne-odevy'),
                'type' => 'physical', 'cost_points' => 250,
                'stock' => 200,
                'variants' => ['S' => 25, 'M' => 50, 'L' => 60, 'XL' => 45, 'XXL' => 20],
                'description' => 'Bavlnené tričko 180 g/m² s vyšívaným logom. Antracit.',
            ],
            [
                'slug' => 'pracovne-nohavice-sto-profi',
                'name' => 'Pracovné nohavice Sto Profi',
                'bonus_category_id' => $cat('pracovne-odevy'),
                'type' => 'physical', 'cost_points' => 1500,
                'stock' => 80,
                'variants' => ['M' => 18, 'L' => 25, 'XL' => 22, 'XXL' => 15],
                'description' => 'Cordura 65/35 monterky s viacerými vreckami a reflexnými prvkami.',
            ],
            [
                'slug' => 'softshellova-bunda-sto',
                'name' => 'Softshellová bunda Sto',
                'bonus_category_id' => $cat('pracovne-odevy'),
                'type' => 'physical', 'cost_points' => 2200,
                'stock' => 60,
                'variants' => ['S' => 8, 'M' => 14, 'L' => 18, 'XL' => 14, 'XXL' => 6],
                'description' => 'Trojvrstvová softshellová bunda, vetru a vode odolná.',
            ],
            [
                'slug' => 'mikina-s-kapucnou-sto',
                'name' => 'Mikina s kapucňou Sto',
                'bonus_category_id' => $cat('pracovne-odevy'),
                'type' => 'physical', 'cost_points' => 1200,
                'stock' => 100,
                'variants' => ['S' => 12, 'M' => 25, 'L' => 30, 'XL' => 22, 'XXL' => 11],
                'description' => 'Bavlna/polyester mikina 320 g/m². Klokanie vrecko.',
            ],
            [
                'slug' => 'reflexna-vesta-sto',
                'name' => 'Reflexná vesta Sto',
                'bonus_category_id' => $cat('ochrana-a-oopp'),
                'type' => 'physical', 'cost_points' => 200, 'stock' => 150,
                'variants' => null,
                'description' => 'Výstražná vesta EN ISO 20471 trieda 2. Univerzálna veľkosť.',
            ],
            [
                'slug' => 'pracovne-rukavice-sto-grip',
                'name' => 'Pracovné rukavice Sto Grip',
                'bonus_category_id' => $cat('ochrana-a-oopp'),
                'type' => 'physical', 'cost_points' => 100,
                'stock' => 250,
                'variants' => ['8' => 60, '9' => 90, '10' => 70, '11' => 30],
                'description' => 'Nylonové rukavice s nitrilovým povrchom. EN 388.',
            ],
            [
                'slug' => 'multifunkcny-noz-leatherman-sto',
                'name' => 'Multifunkčný nôž Leatherman s gravírom Sto',
                'bonus_category_id' => $cat('naradie'),
                'type' => 'physical', 'cost_points' => 3500, 'stock' => 30,
                'variants' => null,
                'description' => 'Leatherman Wave+ s 18 funkciami, laserový gravír Sto. Doživotná záruka.',
            ],
            [
                'slug' => 'profi-meter-sto-5m',
                'name' => 'Profi meter Sto 5 m',
                'bonus_category_id' => $cat('naradie'),
                'type' => 'physical', 'cost_points' => 350, 'stock' => 150,
                'variants' => null,
                'description' => 'Kovový zvinovací meter s magnetickým háčikom. Trieda presnosti II.',
            ],
            [
                'slug' => 'termofla-sto-750ml',
                'name' => 'Termofľaša Sto 750 ml',
                'bonus_category_id' => $cat('kancelaria-a-darceky'),
                'type' => 'physical', 'cost_points' => 450, 'stock' => 100,
                'variants' => null,
                'description' => 'Nerezová termofľaša, vákuová izolácia. Teplo 12h, chlad 24h. BPA-free.',
            ],
        ];

        foreach ($bonuses as $data) {
            Bonus::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['is_active' => true, 'sort_order' => 0])
            );
        }
    }
}
