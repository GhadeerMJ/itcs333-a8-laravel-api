<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    // TODO: seed at least 5 items (used by the autograder).
    public function run(): void
    {
        Item::create(['name' => 'Notebook', 'price' => 3.5, 'stock' => 20]);
        Item::create(['name' => 'Pen', 'price' => 1.25, 'stock' => 50]);
        Item::create(['name' => 'Eraser', 'price' => 0.5, 'stock' => 30]);
        Item::create(['name' => 'Ruler', 'price' => 2.0, 'stock' => 15]);
        Item::create(['name' => 'Backpack', 'price' => 25.0, 'stock' => 5]);
    }
}
