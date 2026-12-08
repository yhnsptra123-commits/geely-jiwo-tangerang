<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'title'    => 'Pemesanan Geely Starray EM-i',
                'category' => 'EVENT',
                'image'    => 'images/galleries/geely1.jpg',
            ],
            [
                'title'    => 'Pemesanan Geely EX5 Max',
                'category' => 'EVENT',
                'image'    => 'images/galleries/geely2.jpg',
            ],
            [
                'title'    => 'Pemesanan Geely EX2 Max',
                'category' => 'EVENT',
                'image'    => 'images/galleries/geely3.jpg',
            ],
            [
                'title'    => 'Serah Terima Unit Showroom Geely Jiwo Tangerang',
                'category' => 'SERAH TERIMA',
                'image'    => 'images/galleries/geely1.jpg',
            ],
        ];

        foreach ($items as $item) {
            Gallery::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}