<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 3.50,  'stock' => 100],
            ['name' => 'Pen',      'price' => 1.25,  'stock' => 250],
            ['name' => 'Eraser',   'price' => 0.75,  'stock' => 180],
            ['name' => 'Ruler',    'price' => 2.00,  'stock' => 90],
            ['name' => 'Backpack', 'price' => 24.99, 'stock' => 40],
            ['name' => 'Marker',   'price' => 1.99,  'stock' => 120],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}