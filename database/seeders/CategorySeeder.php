<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'RES CA',
            'MARISCOS',
            'RES USA',
            'POLLO USA',
            'CERDO',
            'PAPAS',
            'AVES',
            'EMBUTIDOS',
            'SALSAS Y ADEREZOS',
            'PANADERIA',
            'OTROS',
        ];

        foreach ($categories as $name) {
            Category::create([
                'name' => $name,
            ]);
        }
    }
}