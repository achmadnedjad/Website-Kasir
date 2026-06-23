@csrf
@isset($product)
    @method('PUT')
@endisset
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Produk</label>
        <input name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select" required>
            <option value="">Pilih kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Harga</label>
        <input type="number" name="price" min="0" class="form-control" value="{{ old('price', $product->price ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" min="0" class="form-control" value="{{ old('stock', $product->stock ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Gambar Produk</label>
        <input type="file" name="image" id="imageInput" class="form-control" accept="image/png,image/jpeg,image/webp">
        <small class="text-muted">Format jpg, jpeg, png, webp. Maksimal 2 MB.</small>
    </div>
    <div class="col-md-6">
        <label class="form-label d-block">Preview</label>
        <img id="imagePreview" class="product-thumb" src="{{ isset($product) && $product->imageUrl() ? $product->imageUrl() : 'https://placehold.co/120x120?text=Produk' }}" alt="Preview produk">
    </div>
    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('products.index') }}" class="btn btn-light">Batal</a>
</div>

@push('scripts')
<script>
    document.getElementById('imageInput')?.addEventListener('change', function (event) {
        const [file] = event.target.files;
        if (file) document.getElementById('imagePreview').src = URL.createObjectURL(file);
    });
</script>
@endpush
