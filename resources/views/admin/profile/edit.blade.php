@extends('layouts.admin')

@section('title', 'Profil Perusahaan')

@section('content')
    <h4 class="fw-bold mb-3">Kelola Profil Perusahaan & Sales</h4>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Perusahaan</label>
                        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $profile->company_name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tagline</label>
                        <input type="text" name="tagline" class="form-control" value="{{ old('tagline', $profile->tagline) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nama Sales Executive</label>
                        <input type="text" name="sales_name" class="form-control" value="{{ old('sales_name', $profile->sales_name) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jabatan Sales</label>
                        <input type="text" name="sales_title" class="form-control" value="{{ old('sales_title', $profile->sales_title) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', $profile->whatsapp) }}" placeholder="62812...">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Pesan Sambutan Sales</label>
                        <textarea name="sales_message" rows="2" class="form-control">{{ old('sales_message', $profile->sales_message) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi Showroom</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description', $profile->description) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Showroom</label>
                        <textarea name="address" rows="2" class="form-control">{{ old('address', $profile->address) }}</textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-4">Simpan Perubahan Profil</button>
            </form>
        </div>
    </div>
@endsection