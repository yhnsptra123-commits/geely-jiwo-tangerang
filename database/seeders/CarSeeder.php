<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $cars = [
            [
                'name' => 'Geely Galaxy E8',
                'model_type' => 'Electric Sedan',
                'transmission' => 'Otomatik (EV)',
                'price' => 485000000,
                'battery_range' => 620,
                'description' => 'Sedan listrik mewah dengan aerodinamis tinggi dan teknologi AI kelas dunia.',
                'image' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'Geely Boyue L',
                'model_type' => 'SUV Premium',
                'transmission' => 'Automatic (DCT)',
                'price' => 395000000,
                'battery_range' => 800,
                'description' => 'SUV gagah dengan desain futuristik dan fitur keselamatan canggih.',
                'image' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'name' => 'Geely Geometry C',
                'model_type' => 'Electric Crossover',
                'transmission' => 'Otomatik (EV)',
                'price' => 420000000,
                'battery_range' => 550,
                'description' => 'Crossover listrik lincah yang sangat cocok untuk mobilitas perkotaan modern.',
                'image' => 'https://images.unsplash.com/photo-1542282088-72c9c27ed0cd?auto=format&fit=crop&w=600&q=80',
            ],
        ];

        foreach ($cars as $car) {
            Product::firstOrCreate(['name' => $car['name']], $car);
        }
    }
}