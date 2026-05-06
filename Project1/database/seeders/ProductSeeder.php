<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('slug');

        $products = [
            [
                'category_id' => $categories['perkakas']->id ?? 1,
                'name' => 'Palu Besi Stanley',
                'slug' => 'palu-besi-stanley',
                'description' => 'Palu besi berkualitas tinggi merk Stanley untuk keperluan pertukangan.',
                'price' => 75000,
                'stock' => 50,
                'status' => 'active',
                'image' => 'https://images.unsplash.com/photo-1540104539488-92a51bbc0410?w=500&auto=format&fit=crop&q=80'
            ],
            [
                'category_id' => $categories['bahan-bangunan']->id ?? 1,
                'name' => 'Semen Tiga Roda 50kg',
                'slug' => 'semen-tiga-roda-50kg',
                'description' => 'Semen PC berkualitas terbaik untuk konstruksi bangunan yang kokoh.',
                'price' => 65000,
                'stock' => 100,
                'status' => 'active',
                'image' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=500&auto=format&fit=crop&q=80'
            ],
            [
                'category_id' => $categories['kelistrikan']->id ?? 1,
                'name' => 'Kabel Eterna NYM 2x1.5',
                'slug' => 'kabel-eterna-nym-2x15',
                'description' => 'Kabel listrik berkualitas standar SNI.',
                'price' => 350000,
                'stock' => 20,
                'status' => 'active',
                'image' => 'https://images.unsplash.com/photo-1621360155018-9710ccb99da9?w=500&auto=format&fit=crop&q=80'
            ],
            [
                'category_id' => $categories['cat-pelapis']->id ?? 1,
                'name' => 'Cat Dulux Pentalite 5kg',
                'slug' => 'cat-dulux-pentalite-5kg',
                'description' => 'Cat tembok interior dengan kualitas warna tahan lama dan mudah dibersihkan.',
                'price' => 185000,
                'stock' => 30,
                'status' => 'active',
                'image' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?w=500&auto=format&fit=crop&q=80'
            ],
            [
                'category_id' => $categories['pipa-plumbing']->id ?? 1,
                'name' => 'Pipa PVC Wavin 1/2 Inch',
                'slug' => 'pipa-pvc-wavin-12',
                'description' => 'Pipa air bersih bahan PVC tebal dan kuat.',
                'price' => 25000,
                'stock' => 200,
                'status' => 'active',
                'image' => 'https://images.unsplash.com/photo-1605335122116-c3cc26514f6b?w=500&auto=format&fit=crop&q=80'
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
