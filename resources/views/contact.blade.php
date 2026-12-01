@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Hubungi Geely Jiwo Tangerang</h2>
        <p class="text-muted">Kunjungi showroom kami atau hubungi tim layanan pelanggan kami.</p>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h4 class="fw-bold mb-3">Informasi Kontak & Lokasi</h4>
                <p class="text-muted mb-2">📍 <strong>Alamat Showroom:</strong><br>Jl. Raya Serpong No. 88, Pakulonan, Kec. Serpong Utara, Kota Tangerang Selatan, Banten</p>
                <p class="text-muted mb-2">📞 <strong>Telepon / WhatsApp:</strong><br>+62 811649545</p>
                <p class="text-muted mb-2">📧 <strong>Email Resmi:</strong><br>yohangeelytng@co.id</p>
                <p class="text-muted mb-0">🕒 <strong>Jam Operasional:</strong><br>Senin - Minggu: 08.00 - 18.00 WIB</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h4 class="fw-bold mb-3">Kirim Pesan Cepat</h4>
                <form>
                    <div class="mb-3">
                        <label class="form-label small">Nama Lengkap</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama Anda">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Nomor WhatsApp</label>
                        <input type="text" class="form-control" placeholder="Contoh: 08123456789">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Pesan / Pertanyaan</label>
                        <textarea class="form-control" rows="3" placeholder="Tuliskan pertanyaan seputar unit mobil..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection