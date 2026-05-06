<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Perkakas',
                'slug' => 'perkakas',
                'description' => 'Berbagai alat pertukangan dan perkakas.',
                'image' => 'categories/perkakas.jpg'
            ],
            [
                'name' => 'Bahan Bangunan',
                'slug' => 'bahan-bangunan',
                'description' => 'Semen, bata, pasir, dan material dasar lainnya.',
                'image' => 'categories/bahan-bangunan.jpg'
            ],
            [
                'name' => 'Kelistrikan',
                'slug' => 'kelistrikan',
                'description' => 'Kabel, stop kontak, saklar, dan alat listrik.',
                'image' => 'categories/kelistrikan.jpg'
            ],
            [
                'name' => 'Cat & Pelapis',
                'slug' => 'cat-pelapis',
                'description' => 'Cat tembok, cat kayu, kuas, dan pelapis anti bocor.',
                'image' => 'categories/cat.jpg'
            ],
            [
                'name' => 'Pipa & Plumbing',
                'slug' => 'pipa-plumbing',
                'description' => 'Pipa PVC, kran air, lem pipa, dan aksesorisnya.',
                'image' => 'categories/pipa.jpg'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
