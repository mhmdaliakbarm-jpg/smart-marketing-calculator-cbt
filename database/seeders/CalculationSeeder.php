<?php

namespace Database\Seeders;

use App\Models\Calculation;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class CalculationSeeder extends Seeder
{
    public function run(): void
    {
        if (Calculation::exists()) {
            return; // jangan gandakan data bila seeder dijalankan ulang
        }

        $sari  = User::where('email', 'sari@example.com')->first();
        $rizky = User::where('email', '08123456789')->first();
        $cat   = fn (string $n) => Category::where('name', $n)->value('id');

        $samples = [
            [$sari,  'Kopi susu botol 250 ml', 'Minuman',   ['bb' => 4132500, 'kem' => 1282500, 'tk' => 997500, 'ovh' => 712500, 'vol' => 500, 'mg' => 50, 'tv' => 500, 'ad' => 3000000]],
            [$sari,  'Keripik pisang cokelat', 'Makanan',   ['bb' => 1800000, 'kem' => 450000,  'tk' => 600000, 'ovh' => 300000, 'vol' => 300, 'mg' => 40, 'tv' => 300, 'ad' => 1500000]],
            [$sari,  'Teh herbal sachet',      'Minuman',   ['bb' => 900000,  'kem' => 300000,  'tk' => 400000, 'ovh' => 250000, 'vol' => 400, 'mg' => 45, 'tv' => 400, 'ad' => 1000000]],
            [$rizky, 'Totebag kanvas sablon',  'Fashion',   ['bb' => 2500000, 'kem' => 200000,  'tk' => 1200000,'ovh' => 500000, 'vol' => 100, 'mg' => 60, 'tv' => 100, 'ad' => 2000000]],
            [$rizky, 'Lilin aromaterapi',      'Kerajinan', ['bb' => 1200000, 'kem' => 350000,  'tk' => 500000, 'ovh' => 200000, 'vol' => 150, 'mg' => 55, 'tv' => 150, 'ad' => 800000]],
            [$rizky, 'Sabun alami batangan',   'Kecantikan',['bb' => 750000,  'kem' => 150000,  'tk' => 300000, 'ovh' => 150000, 'vol' => 200, 'mg' => 50, 'tv' => 200, 'ad' => 600000]],
        ];

        foreach ($samples as [$user, $name, $category, $inputs]) {
            // Memakai method yang sama dengan aplikasi: transaksi 2 tabel + trigger log
            Calculation::createWithItems($user, $name, $cat($category), $inputs);
        }
    }
}
