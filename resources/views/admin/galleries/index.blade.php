@extends('layouts.admin')

@section('title', 'Kelola Galeri')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Galeri Showroom &amp; Serah Terima</h4>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">+ Upload Foto</a>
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
                        <th>Foto</th>
                        <th>Judul Foto</th>
                        <th>Kategori</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($galleries ?? collect() as $index => $gallery)
                        @php
                            $rawImage = $gallery->image ?? $gallery->display_image ?? null;

                            if (is_string($rawImage) && trim($rawImage) !== '') {
                                $cleanPath = trim($rawImage);
                                if (\Illuminate\Support\Str::startsWith($cleanPath, ['http://', 'https://'])) {
                                    $imgSrc = $cleanPath;
                                } elseif (\Illuminate\Support\Str::startsWith($cleanPath, 'storage/')) {
                                    $imgSrc = asset($cleanPath);
                                } elseif (\Illuminate\Support\Str::startsWith($cleanPath, '/storage/')) {
                                    $imgSrc = asset(ltrim($cleanPath, '/'));
                                } else {
                                    $imgSrc = asset('storage/' . ltrim($cleanPath, '/'));
                                }
                            } else {
                                $imgSrc = null;
                            }
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if ($imgSrc)
                                    <img src="{{ $imgSrc }}"
                                         alt="{{ $gallery->title ?? 'Foto Galeri' }}"
                                         width="90"
                                         class="rounded border"
                                         style="height: 60px; object-fit: cover;"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                    <span class="text-muted small" style="display: none;">Gambar tidak ditemukan</span>
                                @else
                                    <span class="text-muted small">Tidak ada foto</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $gallery->title ?? '-' }}</td>
                            <td>{{ $gallery->category ?? 'Umum' }}</td>
                            <td>
                                <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.galleries.destroy', $gallery) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada foto di galeri.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection