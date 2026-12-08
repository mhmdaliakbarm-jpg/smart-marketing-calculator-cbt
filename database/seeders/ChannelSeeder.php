<?php

namespace Database\Seeders;

use App\Models\DistributionChannel;
use Illuminate\Database\Seeder;

class ChannelSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Grosir', 5], ['Retail', 0], ['Marketplace', 8], ['Hampers', 3]] as [$name, $fee]) {
            DistributionChannel::updateOrCreate(['name' => $name], ['fee_percent' => $fee]);
        }
    }
}
