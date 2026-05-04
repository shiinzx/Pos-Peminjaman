<?php

namespace Database\Seeders;

use App\Models\Borrower;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BorrowerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Borrower::create(['name' => 'Andi']);
        Borrower::create(['name' => 'Budi']);
        Borrower::create(['name' => 'Siti']);
    }
}
