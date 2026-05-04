<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Item::create(['name' => 'Laptop', 'stock' => 5]);
        Item::create(['name' => 'Mouse', 'stock' => 10]);
        Item::create(['name' => 'Keyboard', 'stock' => 7]);
    }
}
