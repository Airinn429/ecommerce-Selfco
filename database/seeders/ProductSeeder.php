<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Kategori Dummy
        $categories = ['Skincare', 'Makeup', 'Body Care', 'Hair Care', 'Nail Care', 'Supplements'];
        $categoryIds = [];

        foreach ($categories as $category) {
            $categoryIds[$category] = DB::table('categories')->insertGetId([
                'name' => $category,
                'slug' => Str::slug($category),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. Buat Produk Dummy untuk SelfCo
        $products = [
            [
                'name' => 'SK-II Facial Treatment Gentle Cleanser 120g',
                'price' => 940000,
                'category' => 'Skincare',
                'image' => 'images/Skincare/SKII.jpg'
            ],
            [
                'name' => 'The Ordinary Niacinamide 10% + Zinc 1%',
                'price' => 165000,
                'category' => 'Skincare',
                'image' => 'images/Skincare/Avoskin.jpg'
            ],
            [
                'name' => 'Laneige Lip Sleeping Mask Berry',
                'price' => 290000,
                'category' => 'Skincare',
                'image' => 'images/Skincare/Labore.jpg'
            ],
            [
                'name' => 'Maybelline Superstay Matte Ink',
                'price' => 135000,
                'category' => 'Makeup',
                'image' => 'images/Makeup/Luxcrime.jpg'
            ],
            [
                'name' => 'Wardah Colorfit Cushion',
                'price' => 128000,
                'category' => 'Makeup',
                'image' => 'images/Makeup/Artisan.jpg'
            ],
            [
                'name' => 'Vaseline Healthy Bright Body Lotion',
                'price' => 45000,
                'category' => 'Body Care',
                'image' => 'images/Bodycare/Aveeno.jpg'
            ],
            [
                'name' => 'Scarlett Whitening Shower Scrub',
                'price' => 75000,
                'category' => 'Body Care',
                'image' => 'images/Bodycare/CreamBody.jpg'
            ],
            [
                'name' => 'L\'Oréal Paris Elseve Total Repair Shampoo',
                'price' => 69000,
                'category' => 'Hair Care',
                'image' => 'images/Haircare/Pantene.jpg'
            ],
            [
                'name' => 'Makarizo Hair Energy Fibertherapy',
                'price' => 95000,
                'category' => 'Hair Care',
                'image' => 'images/Haircare/Kerastase.jpg'
            ],
            [
                'name' => 'OPI Nail Lacquer Bubble Bath',
                'price' => 185000,
                'category' => 'Nail Care',
                'image' => 'images/Nailscare/Breylee.jpg'
            ],
            [
                'name' => 'Nature\'s Way Beauty Collagen Gummies',
                'price' => 275000,
                'category' => 'Supplements',
                'image' => 'images/Suplemen/Nature.jpg'
            ],
            [
                'name' => 'Blackmores Bio Zinc',
                'price' => 115000,
                'category' => 'Supplements',
                'image' => 'images/Suplemen/Blackmores.jpg'
            ],
        ];

foreach ($products as $p) {
    DB::table('products')->insert([
        'category_id' => $categoryIds[$p['category']],
        'name' => $p['name'],
        'slug' => Str::slug($p['name']),
        'sku' => 'SKU-' . strtoupper(Str::random(6)),
        'price' => $p['price'],
        'image' => $p['image'],
        'stock' => 50,
        'description' => 'Produk ' . $p['name'] . ' merupakan produk berkualitas premium dari SelfCo untuk membantu merawat kulit, rambut, tubuh, dan kesehatan dari dalam.',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    }
    }
}
