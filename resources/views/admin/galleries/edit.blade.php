@extends('layouts.admin')

@section('title', 'Edit Foto Galeri')

@section('content')
    <h4 class="fw-bold mb-3">Edit Foto Galeri</h4>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul / Keterangan Foto</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $gallery->title) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category', $gallery->category) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Ganti File Gambar (Opsional)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <img src="{{ $gallery->image }}" alt="Preview" width="120" class="mt-2 rounded">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Foto</button>
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection