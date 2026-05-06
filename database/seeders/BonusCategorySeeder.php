<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\BonusCategory;
use Illuminate\Database\Seeder;

class BonusCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'technicke-prirucky',  'name' => 'Technické príručky',    'sort_order' => 10],
            ['slug' => 'vzdelavanie',          'name' => 'Vzdelávanie a kurzy',   'sort_order' => 20],
            ['slug' => 'nastroje-a-sablony',   'name' => 'Nástroje a šablóny',   'sort_order' => 30],
            ['slug' => 'vzorkovniky',          'name' => 'Vzorkovníky a farby',  'sort_order' => 40],
            ['slug' => 'pracovne-odevy',       'name' => 'Pracovné odevy',        'sort_order' => 50],
            ['slug' => 'ochrana-a-oopp',       'name' => 'Ochrana a OOPP',        'sort_order' => 60],
            ['slug' => 'naradie',              'name' => 'Náradie a meradlá',    'sort_order' => 70],
            ['slug' => 'kancelaria-a-darceky', 'name' => 'Kancelária a darčeky', 'sort_order' => 80],
        ];

        foreach ($categories as $cat) {
            BonusCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
