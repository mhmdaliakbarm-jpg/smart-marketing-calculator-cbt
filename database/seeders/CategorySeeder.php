<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Makanan', 'Makanan olahan dan jajanan'],
            ['Minuman', 'Minuman botol, kopi, dan teh'],
            ['Fashion', 'Pakaian dan aksesori'],
            ['Kerajinan', 'Produk handmade'],
            ['Kecantikan', 'Perawatan tubuh dan kosmetik'],
        ] as [$name, $desc]) {
            Category::updateOrCreate(['name' => $name], ['description' => $desc]);
        }
    }
}
