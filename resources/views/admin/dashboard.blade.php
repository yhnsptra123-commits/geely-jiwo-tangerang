@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Dashboard Admin</h3>
            <p class="text-muted small mb-0">Ringkasan data & pengelolaan sistem Geely Jiwo Tangerang</p>
        </div>
        <a href="{{ route('admin.products.pdf') }}" class="btn btn-success">
            Cetak Report PDF Mobil
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Lineup Mobil</div>
                    <h2 class="fw-bold mt-1 mb-2">{{ $totalProducts }}</h2>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary">Kelola Mobil</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Artikel / Berita</div>
                    <h2 class="fw-bold mt-1 mb-2">{{ $totalArticles }}</h2>
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-primary">Kelola Artikel</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Foto Galeri</div>
                    <h2 class="fw-bold mt-1 mb-2">{{ $totalGalleries }}</h2>
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-sm btn-outline-primary">Kelola Galeri</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold py-3">Menu Cepat Pengelolaan Sistem</div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Tambah Unit Mobil</a>
                <a href="{{ route('admin.articles.create') }}" class="btn btn-outline-dark">+ Tulis Artikel</a>
                <a href="{{ route('admin.galleries.create') }}" class="btn btn-outline-dark">+ Upload Foto Galeri</a>
                <a href="{{ route('admin.profile.edit') }}" class="btn btn-outline-secondary">Edit Profil Perusahaan</a>
            </div>
        </div>
    </div>
@endsection