<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Foto Galeri - Geely Admin</title>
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
                    <h4 class="fw-bold mb-0">Edit Foto Galeri</h4>
                </div>
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.galleries.update', $gallery) }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">Judul Foto</label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   value="{{ old('title', $gallery->title) }}"
                                   class="form-control @error('title') is-invalid @enderror">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label fw-semibold">Kategori</label>
                            <input type="text"
                                   id="category"
                                   name="category"
                                   value="{{ old('category', $gallery->category) }}"
                                   class="form-control @error('category') is-invalid @enderror">
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold d-block">Foto Saat Ini</label>
                            @if ($gallery->image_url)
                                <img src="{{ $gallery->image_url }}"
                                     alt="{{ $gallery->title ?? 'Foto Galeri' }}"
                                     width="160"
                                     height="110"
                                     style="object-fit: cover; border-radius: 8px; border: 1px solid #dee2e6;">
                            @else
                                <span class="text-danger small">Foto lama tidak ditemukan</span>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label fw-semibold">Ganti Foto (Opsional)</label>
                            <input type="file"
                                   id="image"
                                   name="image"
                                   accept=".jpg,.jpeg,.png,.webp,image/*"
                                   class="form-control @error('image') is-invalid @enderror">
                            <div class="form-text">
                                Kosongkan jika tidak ingin mengganti foto. Format: JPG, JPEG, PNG, WEBP (Maks. 4 MB).
                            </div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="mt-3">
                                <img id="preview-image"
                                     src="#"
                                     alt="Preview Foto Baru"
                                     width="160"
                                     height="110"
                                     style="display: none; object-fit: cover; border-radius: 8px; border: 1px solid #dee2e6;">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Perbarui Foto
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('image').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('preview-image');

        if (file) {
            const reader = new FileReader();
            reader.onload = function (event) {
                preview.src = event.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            preview.src = '#';
            preview.style.display = 'none';
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>