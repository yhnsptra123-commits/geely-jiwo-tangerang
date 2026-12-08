<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Foto Galeri - Geely Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.galleries.index') }}">
            GEELY ADMIN
        </a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="{{ route('admin.galleries.index') }}">
                Kembali ke Galeri
            </a>
        </div>
    </div>
</nav>

<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h4 class="fw-bold mb-0">Upload Foto Galeri</h4>
                </div>
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <div class="fw-semibold mb-1">Periksa kembali input berikut:</div>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.galleries.store') }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">Judul Foto</label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   value="{{ old('title') }}"
                                   class="form-control @error('title') is-invalid @enderror"
                                   placeholder="Contoh: Pemesanan Geely EX5 Max">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label fw-semibold">Kategori</label>
                            <select id="category"
                                    name="category"
                                    class="form-select @error('category') is-invalid @enderror">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach (['EVENT', 'SERAH TERIMA', 'SHOWROOM'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label fw-semibold">
                                Foto <span class="text-danger">*</span>
                            </label>
                            <input type="file"
                                   id="image"
                                   name="image"
                                   accept=".jpg,.jpeg,.png,.webp,image/*"
                                   class="form-control @error('image') is-invalid @enderror"
                                   required>
                            <div class="form-text">
                                Format: JPG, JPEG, PNG, WEBP. Maksimal 4 MB.
                            </div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="mt-3">
                                <img id="preview-image"
                                     src=""
                                     alt="Preview Foto"
                                     width="180"
                                     height="120"
                                     class="d-none border rounded"
                                     style="object-fit: cover;">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Simpan Foto
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputImage = document.getElementById('image');
        const previewImage = document.getElementById('preview-image');

        if (!inputImage || !previewImage) return;

        inputImage.addEventListener('change', function (e) {
            const file = e.target.files && e.target.files[0];

            if (!file) {
                previewImage.removeAttribute('src');
                previewImage.classList.add('d-none');
                return;
            }

            const reader = new FileReader();
            reader.onload = function (event) {
                previewImage.src = event.target.result;
                previewImage.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>