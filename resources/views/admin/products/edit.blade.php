@extends('layouts.admin')

@section('title', 'Edit Unit Mobil')

@section('content')
    <h4 class="fw-bold mb-3">Edit Unit Mobil</h4>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Mobil</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tipe Model</label>
                        <input type="text" name="model_type" class="form-control" value="{{ old('model_type', $product->model_type) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Transmisi</label>
                        <input type="text" name="transmission" class="form-control" value="{{ old('transmission', $product->transmission) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jarak Tempuh / Baterai (km)</label>
                        <input type="number" name="battery_range" class="form-control" value="{{ old('battery_range', $product->battery_range) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Ganti Foto Mobil (Opsional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        @if($product->image)
                            <img src="{{ $product->image }}" alt="Preview" width="120" class="mt-2 rounded">
                        @endif
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Data</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection