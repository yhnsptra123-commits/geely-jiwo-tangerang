<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        // GANTI title, category, dan image sesuai data aslimu.
        // File gambar taruh di public/images/ lalu commit ke Git,
        // supaya ikut ter-deploy dan tidak hilang.
        $items = [
            ['title' => 'Serah Terima Unit 1', 'category' => 'Serah Terima', 'image' => 'images/galeri-1.jpg'],
            ['title' => 'Showroom Geely Jiwo', 'category' => 'Showroom',     'image' => 'images/galeri-2.jpg'],
            ['title' => 'Serah Terima Unit 2', 'category' => 'Serah Terima', 'image' => 'images/galeri-3.jpg'],
        ];

        // unguarded: tidak perlu mengubah $fillable di model
        Gallery::unguarded(function () use ($items) {
            foreach ($items as $item) {
                // updateOrCreate mencegah data dobel kalau seeder dijalankan berulang
                Gallery::updateOrCreate(['title' => $item['title']], $item);
            }
        });
    }
}
