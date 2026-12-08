@extends('layouts.admin')

@section('title', 'Tambah Lineup Mobil')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Tambah Lineup Mobil</h4>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Mobil <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tipe Model <span class="text-danger">*</span></label>
                        <input type="text" name="model_type" value="{{ old('model_type') }}" class="form-control" placeholder="Contoh: Electric SUV" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Transmisi <span class="text-danger">*</span></label>
                        <input type="text" name="transmission" value="{{ old('transmission') }}" class="form-control" placeholder="Contoh: Otomatik (EV)" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="price" value="{{ old('price') }}" class="form-control" min="0" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jarak Tempuh / Range (km)</label>
                        <input type="number" name="battery_range" value="{{ old('battery_range') }}" class="form-control" min="0">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Foto Mobil <span class="text-danger">*</span></label>
                        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/*" class="form-control" required>
                        <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Mobil</button>
                </div>
            </form>
        </div>
    </div>
@endsection