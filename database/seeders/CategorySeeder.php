<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'Arabica',
            'description' => 'Kopi Arabica premium'
        ]);

        Category::create([
            'name' => 'Robusta',
            'description' => 'Kopi Robusta pilihan'
        ]);

        Category::create([
            'name' => 'Liberica',
            'description' => 'Kopi Liberica khas Indonesia'
        ]);

        Category::create([
            'name' => 'Blend',
            'description' => 'Campuran beberapa jenis kopi'
        ]);

        Category::create([
            'name' => 'Specialty Coffee',
            'description' => 'Kopi specialty kualitas tinggi'
        ]);
    }
}