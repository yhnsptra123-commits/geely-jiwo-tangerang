@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Nama Mobil</label>
        <input type="text" name="name" class="form-control"
               value="{{ old('name', $product->name ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Tipe Model</label>
        <input type="text" name="model_type" class="form-control"
               placeholder="Contoh: SUV Premium"
               value="{{ old('model_type', $product->model_type ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Transmisi</label>
        <input type="text" name="transmission" class="form-control"
               placeholder="Contoh: Otomatik (EV)"
               value="{{ old('transmission', $product->transmission ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Harga (Rp)</label>
        <input type="number" name="price" class="form-control" min="0"
               value="{{ old('price', $product->price ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Jarak Tempuh (km)</label>
        <input type="number" name="battery_range" class="form-control" min="0"
               value="{{ old('battery_range', $product->battery_range ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Foto</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @if (!empty($product->image))
            <div class="mt-2">
                <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset('storage/'.$product->image) }}"
                     width="140" style="border-radius:8px;object-fit:cover;">
                <div class="form-text">Kosongkan jika tidak ingin mengganti foto.</div>
            </div>
        @endif
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Deskripsi</label>
        <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
</div>