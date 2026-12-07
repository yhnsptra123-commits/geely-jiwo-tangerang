<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['title', 'category', 'image'];

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if (preg_match('#^https?://#', $this->image)) {
            return $this->image;
        }

        $path = ltrim($this->image, '/');
        $file = basename($path);

        // Folder-folder tempat gambar galeri bisa berada
        $folders = [
            'uploads/galleries',
            'images/galleries',
        ];

        foreach ($folders as $folder) {
            if (is_file(public_path($folder . '/' . $file))) {
                return asset($folder . '/' . $file);
            }
        }

        // Path lengkap relatif terhadap public (misal: uploads/galleries/geely1.jpg)
        if (is_file(public_path($path))) {
            return asset($path);
        }

        // Lewat storage link
        $storageRel = preg_replace('#^storage/#', '', $path);
        if (is_file(public_path('storage/' . $storageRel))) {
            return asset('storage/' . $storageRel);
        }

        return null;
    }
}