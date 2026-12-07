<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Showroom & Serah Terima - Geely Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            GEELY ADMIN
        </a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link active" href="{{ route('admin.galleries.index') }}">
                Galeri
            </a>
        </div>
    </div>
</nav>

<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            Galeri Showroom & Serah Terima
        </h2>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">
            + Upload Foto
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 70px;">No</th>
                            <th style="width: 140px;">Foto</th>
                            <th>Judul Foto</th>
                            <th style="width: 160px;">Kategori</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($galleries as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if ($item->image_url)
                                        <img src="{{ $item->image_url }}"
                                             alt="{{ $item->title ?? 'Foto Galeri' }}"
                                             width="100"
                                             height="70"
                                             style="object-fit: cover; border-radius: 8px;">
                                    @else
                                        <span class="text-danger small">Gambar tidak ditemukan</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $item->title ?? '-' }}</td>
                                <td>{{ $item->category ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.galleries.edit', $item) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.galleries.destroy', $item) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data foto di galeri.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>