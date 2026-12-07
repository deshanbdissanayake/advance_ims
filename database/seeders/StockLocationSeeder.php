<?php

namespace Database\Seeders;

use App\Models\StockLocation;
use Illuminate\Database\Seeder;

class StockLocationSeeder extends Seeder
{
    public function run(): void
    {
        if (!StockLocation::where('type', 'main')->exists() && !StockLocation::where('code', 'MAIN')->exists()) {
            StockLocation::create(['code' => 'MAIN', 'name' => 'Main Store', 'type' => 'main', 'main_slot' => 1, 'active' => true]);
        }
        if (!StockLocation::where('type', 'used')->exists() && !StockLocation::where('code', 'USED')->exists()) {
            StockLocation::create(['code' => 'USED', 'name' => 'Used Items', 'type' => 'used', 'active' => true]);
        }
    }
}
