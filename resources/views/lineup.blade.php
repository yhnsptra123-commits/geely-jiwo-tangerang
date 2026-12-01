@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Header Katalog -->
    <div class="text-center mb-5">
        <h2 class="fw-bold">Lineup & Katalog Kendaraan Geely</h2>
        <p class="text-muted">Daftar lengkap model mobil terbaik yang tersedia di Geely Jiwo Tangerang.</p>
    </div>

    <!-- Grid Katalog Mobil -->
    <div class="row">
        @forelse($cars ?? [] as $car)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <!-- Gambar Kendaraan -->
                <img src="{{ $car->image ?? 'https://via.placeholder.com/600x400?text=No+Image' }}" class="card-img-top" alt="{{ $car->name ?? 'Mobil Geely' }}" style="height: 220px; object-fit: cover;">
                
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-secondary">{{ $car->model_type ?? 'Umum' }}</span>
                        <span class="small text-muted">Transmisi: {{ $car->transmission ?? '-' }}</span>
                    </div>
                    
                    <h5 class="card-title fw-bold text-dark">{{ $car->name ?? 'Model Geely' }}</h5>
                    <h6 class="text-danger fw-bold mb-2">
                        Rp {{ isset($car->price) ? number_format($car->price, 0, ',', '.') : 'Hubungi Sales' }}
                    </h6>
                    
                    <!-- Fitur Daya Jangkau & Deskripsi -->
                    <p class="small text-primary mb-2">⚡ Daya Jangkau / Jarak Tempuh: <strong>{{ $car->battery_range ?? '-' }} KM</strong></p>
                    <p class="card-text text-muted small flex-grow-1">{{ $car->description ?? 'Deskripsi belum tersedia.' }}</p>
                    
                    <button class="btn btn-dark btn-sm w-100 mt-3" data-bs-toggle="modal" data-bs-target="#carModal{{ $car->id ?? $loop->index }}">
                        Informasi Test Drive
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Detail per Item -->
        <div class="modal fade" id="carModal{{ $car->id ?? $loop->index }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Pesan Test Drive - {{ $car->name ?? 'Mobil Geely' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <img src="{{ $car->image ?? 'https://via.placeholder.com/600x400?text=No+Image' }}" class="img-fluid rounded mb-3" alt="{{ $car->name ?? 'Mobil Geely' }}">
                        <p>Ingin menjajal langsung performa <strong>{{ $car->name ?? 'unit ini' }}</strong>? Kunjungi showroom Geely Jiwo Tangerang atau jadwalkan kunjungan konsultan sales kami.</p>
                        <ul class="list-unstyled small text-muted">
                            <li>🔹 Kategori: {{ $car->model_type ?? '-' }}</li>
                            <li>🔹 Harga OTR Tangerang: Rp {{ isset($car->price) ? number_format($car->price, 0, ',', '.') : '-' }}</li>
                            <li>🔹 Jarak Tempuh: {{ $car->battery_range ?? '-' }} KM</li>
                        </ul>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                        <a href="{{ route('contact') }}" class="btn btn-info btn-sm text-dark fw-semibold">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted">Belum ada unit kendaraan yang tersedia saat ini.</p>
        </div>
        @endforelse
    </div>

    <!-- Bagian Testimoni Pelanggan (Baru) -->
    <div class="mt-5 pt-5 border-top">
        <div class="text-center mb-4">
            <h3 class="fw-bold">Testimoni Pelanggan Setia</h3>
            <p class="text-muted">Apa kata mereka yang telah merasakan pengalaman berkendara bersama Geely Jiwo Tangerang.</p>
        </div>

        <div class="row">
            <!-- Testimoni 1 -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm border-0 p-3">
                    <div class="card-body">
                        <div class="text-warning mb-2">★★★★★</div>
                        <p class="card-text small text-muted">"Pelayanan dari konsultan sales Yohan di Geely Jiwo Tangerang sangat ramah dan profesional. Proses test drive hingga pengiriman unit mobil listrik sangat cepat!"</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 d-flex align-items-center">
                        <div class="ms-2">
                            <h6 class="mb-0 fw-bold small">Bapak Hendra</h6>
                            <small class="text-muted">Pengusaha, BSD Tangerang</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimoni 2 -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm border-0 p-3">
                    <div class="card-body">
                        <div class="text-warning mb-2">★★★★★</div>
                        <p class="card-text small text-muted">"Mobil listrik Geely bener-bener nyaman, senyap, dan jarak tempuhnya jauh banget. Sangat puas beli unit di showroom resmi Tangerang ini."</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 d-flex align-items-center">
                        <div class="ms-2">
                            <h6 class="mb-0 fw-bold small">Ibu Siska Permata</h6>
                            <small class="text-muted">Dokter, Gading Serpong</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimoni 3 -->
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm border-0 p-3">
                    <div class="card-body">
                        <div class="text-warning mb-2">★★★★★</div>
                        <p class="card-text small text-muted">"Simulasi kredit dibantu sampai disetujui dengan DP ringan dan bunga kompetitif. Recommended banget buat yang cari mobil listrik premium."</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 d-flex align-items-center">
                        <div class="ms-2">
                            <h6 class="mb-0 fw-bold small">Kevin Pratama</h6>
                            <small class="text-muted">Karyawan Swasta, Alam Sutera</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection