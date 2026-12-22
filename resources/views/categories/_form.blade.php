@csrf
@if (isset($category)) @method('PUT') @endif
<x-field name="name" label="Nama Kategori" :value="$category->name ?? null" required />
<x-textarea name="description" label="Deskripsi" :value="$category->description ?? null" />
<div class="form-actions">
    <button type="submit" class="btn">Simpan</button>
    <a href="{{ route('categories.index') }}" class="btn btn-light">Batal</a>
</div>
