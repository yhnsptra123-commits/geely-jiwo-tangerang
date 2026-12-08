@extends('layouts.admin') {{-- sesuaikan dengan nama layout kamu --}}

@section('title', 'Kelola Lineup Mobil')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Lineup Mobil</h2>
    <div>
        <a href="{{ route('admin.products.pdf') }}" class="btn btn-outline-secondary">Export PDF</a>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Tambah Mobil</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width:70px;">No</th>
                    <th style="width:140px;">Foto</th>
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th>Transmisi</th>
                    <th>Harga</th>
                    <th style="width:180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if ($item->image)
                                <img src="{{ Str::startsWith($item->image, 'http') ? $item->image : asset('storage/'.$item->image) }}"
                                     width="100" height="70" style="object-fit:cover;border-radius:8px;">
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $item->name }}</td>
                        <td>{{ $item->model_type }}</td>
                        <td>{{ $item->transmission }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('admin.products.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.products.destroy', $item) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus mobil ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data mobil.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection