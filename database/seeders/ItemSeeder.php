<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create([
            'name' => 'Laptop',
            'price' => 450.00,
            'stock' => 10,
        ]);

        Item::create([
            'name' => 'Keyboard',
            'price' => 25.00,
            'stock' => 20,
        ]);

        Item::create([
            'name' => 'Mouse',
            'price' => 15.00,
            'stock' => 30,
        ]);

        Item::create([
            'name' => 'Monitor',
            'price' => 180.00,
            'stock' => 8,
        ]);

        Item::create([
            'name' => 'Headphones',
            'price' => 50.00,
            'stock' => 15,
        ]);
    }
}



