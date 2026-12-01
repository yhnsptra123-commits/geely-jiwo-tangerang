@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="bg-dark text-white py-5 mb-5" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;">
    <div class="container py-5 text-center">
        <h1 class="display-4 fw-bold text-info">Geely Jiwo Tangerang</h1>
        <p class="lead mb-4">Inovasi Mobilitas Masa Depan Bersama Kendaraan Listrik &amp; Premium Geely</p>
        <a href="{{ route('lineup') }}" class="btn btn-info btn-lg fw-bold text-dark px-4 shadow">Jelajahi Lineup Mobil</a>
    </div>
</div>

<!-- Main Content & Profile Section -->
<div class="container">
    <div class="row align-items-center mb-5">
        <!-- Kolom Profil Sales / Yohan -->
        <div class="col-lg-5 mb-4 mb-lg-0">
            <div class="card shadow border-0 p-4 bg-white text-dark">
                <div class="text-center">
                    @if(file_exists(public_path('images/images.jpeg')))
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-white border shadow-sm"
                             style="width: 110px; height: 110px; padding: 14px;">
                            <img src="{{ asset('images/images.jpeg') }}"
                                 alt="Logo Geely Jiwo Tangerang"
                                 style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        </div>
                    @else
                        <div class="bg-secondary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center text-white fw-bold display-4" style="width: 110px; height: 110px;">
                            Y
                        </div>
                    @endif
                    <h3 class="fw-bold mb-1">Yohan</h3>
                    <p class="text-muted mb-3">Sales Executive / Konsultan Resmi Geely Jiwo Tangerang</p>
                    <hr>
                </div>
                <p class="small text-secondary mb-4">
                    "Halo! Saya <strong>Yohan</strong> siap membantu Anda mendapatkan informasi lengkap seputar unit, simulasi kredit terbaik, promo menarik, hingga penjadwalan test drive kendaraan impian Anda di Geely Jiwo Tangerang."
                </p>
                <div class="d-grid gap-2">
                    <a href="{{ route('contact') }}" class="btn btn-dark fw-bold">Hubungi Yohan Sekarang</a>
                </div>
            </div>
        </div>

        <!-- Kolom Informasi / Sambutan Showroom -->
        <div class="col-lg-7">
            <h2 class="fw-bold mb-3">Selamat Datang di Showroom Resmi Geely</h2>
            <p class="text-muted mb-4">
                Geely Jiwo Tangerang hadir untuk memberikan pengalaman berkendara tingkat lanjut melalui teknologi ramah lingkungan, desain futuristik, serta fitur keselamatan kelas dunia.
            </p>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 border bg-white rounded shadow-sm">
                        <h5 class="fw-bold text-info">🚗 Unit Berkualitas</h5>
                        <p class="small text-muted mb-0">Pilihan mobil listrik dan SUV premium dengan teknologi inovatif terkini.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 border bg-white rounded shadow-sm">
                        <h5 class="fw-bold text-info">🛠️ Layanan Servis Resmi</h5>
                        <p class="small text-muted mb-0">Didukung teknisi profesional dan suku cadang asli berstandar pabrikan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection