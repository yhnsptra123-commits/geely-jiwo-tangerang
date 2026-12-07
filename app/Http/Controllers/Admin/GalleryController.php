<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class GalleryController extends Controller
{
    private string $uploadDir = 'images/galleries';

    public function index()
    {
        $galleries = Gallery::latest()->get();

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'    => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'image'    => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $data['image'] = $this->uploadImage($request->file('image'));

        Gallery::create($data);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto berhasil diupload.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            'title'    => 'nullable|string|max:255',
            'category' => 'nullable|string|max:100',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($gallery->image);
            $data['image'] = $this->uploadImage($request->file('image'));
        } else {
            unset($data['image']);
        }

        $gallery->update($data);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        $this->deleteImage($gallery->image);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto dihapus.');
    }

    private function uploadImage(UploadedFile $file): string
    {
        $dir = public_path($this->uploadDir);

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = uniqid('gallery_') . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $name);

        return $this->uploadDir . '/' . $name;
    }

    private function deleteImage(?string $path): void
    {
        if (!$path || preg_match('#^https?://#', $path)) {
            return;
        }

        $cleanPath = ltrim($path, '/');

        $candidates = [
            public_path($cleanPath),
            public_path('images/galleries/' . basename($cleanPath)),
            public_path('storage/' . preg_replace('#^storage/#', '', $cleanPath)),
        ];

        foreach ($candidates as $fullPath) {
            if (is_file($fullPath)) {
                @unlink($fullPath);
                break;
            }
        }
    }
}