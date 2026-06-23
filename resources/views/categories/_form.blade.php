@csrf
@isset($category)
    @method('PUT')
@endisset
<div class="mb-3">
    <label class="form-label">Nama Kategori</label>
    <input name="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control" rows="4">{{ old('description', $category->description ?? '') }}</textarea>
</div>
<div class="d-flex gap-2">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('categories.index') }}" class="btn btn-light">Batal</a>
</div>
