<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->get();

        foreach ($galleries as $gallery) {
            $gallery->display_image = $this->resolveGalleryImage($gallery->image);
        }

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('galleries', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        Gallery::create($validated);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diupload!');
    }

    public function edit(Gallery $gallery)
    {
        $gallery->display_image = $this->resolveGalleryImage($gallery->image);

        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            if ($gallery->image && str_starts_with($gallery->image, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $gallery->image));
            }

            $path = $request->file('image')->store('galleries', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        $gallery->update($validated);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui!');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image && str_starts_with($gallery->image, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $gallery->image));
        }

        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil dihapus!');
    }

    private function resolveGalleryImage(?string $image): ?string
    {
        if (!$image) {
            return null;
        }

        $clean = ltrim($image, '/');

        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }

        // Jika file ada di public/storage/... atau public/images/...
        if (File::exists(public_path($clean))) {
            return asset($clean);
        }

        // Jika file ada di storage/app/public/...
        if (str_starts_with($clean, 'storage/') && Storage::disk('public')->exists(substr($clean, 8))) {
            return asset($clean);
        }

        // Fallback jika hanya tersimpan nama file di public/images/
        if (File::exists(public_path('images/' . basename($clean)))) {
            return asset('images/' . basename($clean));
        }

        return asset($clean);
    }
}