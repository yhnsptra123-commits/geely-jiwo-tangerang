<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mobil Line Up - Geely Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.products.index') }}">GEELY ADMIN</a>
        <a class="nav-link text-white" href="{{ url('/') }}">Lihat Situs</a>
    </div>
</nav>

<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h4 class="fw-bold mb-0">Tambah Mobil Line Up</h4>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Mobil <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" placeholder="Contoh: Geely EX5 Max" required>
                        </div>

                        <div class="mb-3">
                            <label for="model_type" class="form-label fw-semibold">Tipe Model</label>
                            <input type="text" id="model_type" name="model_type" value="{{ old('model_type') }}" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="transmission" class="form-label fw-semibold">Transmisi</label>
                            <input type="text" id="transmission" name="transmission" value="{{ old('transmission') }}" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" id="price" name="price" value="{{ old('price') }}" class="form-control" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label for="battery_range" class="form-label fw-semibold">Jarak Tempuh (km)</label>
                            <input type="number" id="battery_range" name="battery_range" value="{{ old('battery_range') }}" class="form-control" min="0">
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Deskripsi Singkat</label>
                            <textarea id="description" name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label fw-semibold">Foto Mobil</label>
                            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                            <div class="form-text">Format: JPG, PNG, WEBP. Maksimal 2 MB.</div>
                            <img id="preview-image" alt="Preview mobil" class="img-fluid rounded border mt-3 d-none" style="max-height:220px">
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary">Simpan Mobil</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const input = document.getElementById('image');
    const preview = document.getElementById('preview-image');

    input.addEventListener('change', () => {
        const file = input.files[0];
        if (preview.src) URL.revokeObjectURL(preview.src);
        preview.classList.toggle('d-none', !file);
        if (file) preview.src = URL.createObjectURL(file);
        else preview.removeAttribute('src');
    });
</script>
</body>
</html>
