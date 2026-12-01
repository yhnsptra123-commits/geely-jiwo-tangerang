@extends('layouts.admin')

@section('title', 'Upload Foto Galeri')

@section('content')
    <h4 class="fw-bold mb-3">Upload Foto Galeri Baru</h4>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul / Keterangan Foto</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="Contoh: Serah Terima Unit Geely EX5" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category') }}" placeholder="Contoh: Delivery / Showroom / Event">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih File Gambar</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Upload Foto</button>
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection