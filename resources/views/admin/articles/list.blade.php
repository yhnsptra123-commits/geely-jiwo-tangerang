@extends('layouts.admin')

@section('title', 'Kelola Artikel')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Kelola Artikel</h4>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">+ Tambah Artikel</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul Artikel</th>
                        <th>Tanggal Terbit</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($articles as $index => $article)
                        @php
                            $gambarArtikel = $article->image
                                ? (\Illuminate\Support\Str::startsWith($article->image, ['http://', 'https://'])
                                    ? $article->image
                                    : asset(ltrim($article->image, '/')))
                                : null;
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if ($gambarArtikel)
                                    <img src="{{ $gambarArtikel }}"
                                         alt="{{ $article->title }}"
                                         width="90"
                                         class="rounded"
                                         style="height: 60px; object-fit: cover;">
                                @else
                                    <span class="text-muted small">Tidak ada foto</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $article->title }}</td>
                            <td>{{ $article->published_at ? \Carbon\Carbon::parse($article->published_at)->format('d M Y') : '-' }}</td>
                            <td>
                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.articles.destroy', $article) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Hapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection