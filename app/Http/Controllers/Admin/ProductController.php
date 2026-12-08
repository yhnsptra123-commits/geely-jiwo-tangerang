<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf; // butuh: composer require barryvdh/laravel-dompdf

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Mobil berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        return redirect()->route('admin.products.edit', $product);
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            $this->deleteImage($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Mobil berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->deleteImage($product->image);
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Mobil berhasil dihapus.');
    }

    public function exportPdf()
    {
        $products = Product::latest()->get();

        $pdf = Pdf::loadView('admin.products.pdf', compact('products'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('lineup-mobil-geely.pdf');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name'          => 'required|string|max:255',
            'model_type'    => 'nullable|string|max:255',
            'transmission'  => 'nullable|string|max:255',
            'price'         => 'required|numeric|min:0',
            'battery_range' => 'nullable|numeric|min:0',
            'description'   => 'nullable|string',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }

    private function deleteImage(?string $path): void
    {
        // jangan hapus kalau gambar berupa URL eksternal
        if ($path && !str_starts_with($path, 'http')) {
            Storage::disk('public')->delete($path);
        }
    }
}
