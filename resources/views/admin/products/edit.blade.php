@extends('layouts.admin')

@section('title', 'Edit Foto Galeri')

@section('content')
    <h4 class="fw-bold mb-3">Edit Foto Galeri</h4>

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
            <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Judul Foto</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $gallery->title) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kategori</label>
                        <input type="text" name="category" class="form-control" value="{{ old('category', $gallery->category) }}">
                    </div>

                    @if ($gallery->image)
                        <div class="col-12">
                            <label class="form-label fw-semibold d-block">Foto Saat Ini</label>
                            <img src="{{ \Illuminate\Support\Str::startsWith($gallery->image, ['http://', 'https://']) ? $gallery->image : '/' . ltrim($gallery->image, '/') }}"
                                 alt="{{ $gallery->title }}" width="160" class="rounded border"
                                 style="height: 100px; object-fit: cover;">
                        </div>
                    @endif

                    <div class="col-12">
                        <label class="form-label fw-semibold">Ganti Foto (opsional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Atau URL Gambar</label>
                        <input type="text" name="image_url" class="form-control"
                               value="{{ old('image_url', $gallery->image) }}"
                               placeholder="/images/geely1.jpeg atau https://...">
                        <div class="form-text">Kosongkan upload kalau ingin memakai URL ini.</div>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection