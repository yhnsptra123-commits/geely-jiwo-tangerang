@extends('layouts.admin')

@section('title', 'Tambah Unit Mobil')

@section('content')
    <h4 class="fw-bold mb-3">Tambah Unit Mobil Baru</h4>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Mobil</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Geely EX5" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tipe Model</label>
                        <input type="text" name="model_type" class="form-control" value="{{ old('model_type') }}" placeholder="Contoh: Electric SUV" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Transmisi</label>
                        <input type="text" name="transmission" class="form-control" value="{{ old('transmission') }}" placeholder="Contoh: Otomatik (EV)" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" value="{{ old('price') }}" placeholder="450000000" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jarak Tempuh / Baterai (km)</label>
                        <input type="number" name="battery_range" class="form-control" value="{{ old('battery_range') }}" placeholder="550">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Foto Unit Mobil</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection