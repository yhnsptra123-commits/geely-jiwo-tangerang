@extends('layouts.admin')

@section('title', 'Edit Artikel')

@section('content')
    <h4 class="fw-bold mb-3">Edit Artikel</h4>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Artikel</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $article->title) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Publish</label>
                    <input type="date" name="published_at" class="form-control" value="{{ old('published_at', $article->published_at) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Ganti Gambar Cover (Opsional)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    @if($article->image)
                        <img src="{{ $article->image }}" alt="Preview" width="120" class="mt-2 rounded">
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Isi Artikel</label>
                    <textarea name="content" rows="5" class="form-control" required>{{ old('content', $article->content) }}</textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Artikel</button>
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection