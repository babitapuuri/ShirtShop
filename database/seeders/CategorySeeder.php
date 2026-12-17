<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{
        DB::table('categories')->insert([
            ['category_name' => 'T-Shirts'],
            ['category_name' => 'Hoodies & Sweatshirts'],
            ['category_name' => 'Jeans & Trousers'],
            ['category_name' => 'Jackets & Blazers'],
            ['category_name' => 'Knitwear'],
        ]);
    }
    
}
