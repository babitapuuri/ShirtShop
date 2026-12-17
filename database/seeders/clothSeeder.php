<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class clothSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('clothes')->insert([
            [
                'category_id' => 1,
                'name' => 'Oversized Cotton Tee',
                'description' => 'Premium heavyweight cotton with dropped shoulders',
                'price' => 68,
                'sizes' => 'S,M,L,XL',
                'color' => 'Black',
                'image' => 'oversizedtee.jpeg',
                
            ],
            [
                'category_id' => 1,
                'name' => 'Essential Slim Fit T-Shirt',
                'description' => 'Ultra soft organic cotton basic tee',
                'price' => 45,
                'sizes' => 'S,M,L,XL',
                'color' => 'White',
                'image' => 'slimfitwhite.jpeg',
                
            ],
            [
                'category_id' => 2,
                'name' => 'Heavyweight Hoodie',
                'description' => 'Warm brushed fleece oversized hoodie',
                'price' => 125,
                'sizes' => 'M,L,XL',
                'color' => 'Charcoal',
                'image' => 'heavyhoodie.jpeg',
                
            ],
            [
                'category_id' => 2,
                'name' => 'Minimal Crewneck Sweatshirt',
                'description' => 'Relaxed fit premium cotton sweatshirt',
                'price' => 95,
                'sizes' => 'S,M,L,XL',
                'color' => 'Sand',
                'image' => 'crewneck.jpeg',
                
            ],
            [
                'category_id' => 3,
                'name' => 'Relaxed Straight Jeans',
                'description' => 'Mid-weight rigid denim with relaxed fit',
                'price' => 110,
                'sizes' => '28,30,32,34',
                'color' => 'Indigo',
                'image' => 'relaxedstraightjeans.jpeg',
                
            ],
            [
                'category_id' => 3,
                'name' => 'Cargo Utility Pants',
                'description' => 'Heavy cotton twill cargo pants',
                'price' => 89,
                'sizes' => '30,32,34',
                'color' => 'Olive',
                'image' => 'cargopants.jpeg',
                
            ],
            [
                'category_id' => 4,
                'name' => 'Wool Blend Overshirt',
                'description' => 'Classic wool blend overshirt jacket',
                'price' => 145,
                'sizes' => 'S,M,L',
                'color' => 'Camel',
                'image' => 'woolblendovershirt.jpeg',
                
            ],
            [
                'category_id' => 4,
                'name' => 'Denim Trucker Jacket',
                'description' => 'Vintage style rigid denim trucker',
                'price' => 135,
                'sizes' => 'M,L,XL',
                'color' => 'Blue',
                'image' => 'denimtrucker.jpeg',
                
            ],
            [
                'category_id' => 5,
                'name' => 'Cashmere Crew Neck Sweater',
                'description' => 'Luxurious fine knit cashmere sweater',
                'price' => 189,
                'sizes' => 'S,M,L',
                'color' => 'Navy',
                'image' => 'crewnecksweater.jpeg',
                
            ],
            [
                'category_id' => 5,
                'name' => 'Ribbed Knit Cardigan',
                'description' => 'Soft merino wool button-up cardigan',
                'price' => 165,
                'sizes' => 'S,M,L,XL',
                'color' => 'Beige',
                'image' => 'ribbedknit.jpeg',
                
            ],
        ]);
    }
}
