<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $products = [
            ['name' => 'Original Chin-Chin', 'slug' => 'original-chin-chin', 'flavour' => 'Original', 'description' => 'The familiar golden crunch at the heart of the Jafro range.', 'image' => 'assets/images/menu/menu-5.png', 'range_type' => 'Core range', 'trade_note' => 'Trade pack information available on request.', 'sort_order' => 1],
            ['name' => 'Coconut Chin-Chin', 'slug' => 'coconut-chin-chin', 'flavour' => 'Coconut', 'description' => 'A distinctive tropical variation with a rich and memorable flavour profile.', 'image' => 'assets/images/menu/menu-6.png', 'range_type' => 'Core range', 'trade_note' => 'Trade pack information available on request.', 'sort_order' => 2],
            ['name' => 'Peanut Chin-Chin', 'slug' => 'peanut-chin-chin', 'flavour' => 'Peanut', 'description' => 'A nutty product route produced in response to suitable market demand.', 'image' => null, 'range_type' => 'Demand-led', 'trade_note' => 'Availability and allergen information must be confirmed.', 'sort_order' => 3],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['slug' => $product['slug']], $product);
        }
    }
}
