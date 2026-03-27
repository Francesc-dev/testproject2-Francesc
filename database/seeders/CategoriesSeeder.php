<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categories::insertOrIgnore([
            ['name' => 'Restaurant'],
            [ 'name' => 'Cafeteria' ],
            [ 'name' => 'Parc' ],
            [ 'name' => 'Museu' ],
            [ 'name' => 'Platja' ],
            [ 'name' => 'Altres' ],
        ]);
    }
}
