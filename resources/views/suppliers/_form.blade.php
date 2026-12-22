@csrf
@if (isset($supplier)) @method('PUT') @endif
<div class="form-grid">
    <x-field name="name" label="Nama Supplier" :value="$supplier->name ?? null" required />
    <x-field name="contact_person" label="Kontak Person" :value="$supplier->contact_person ?? null" />
    <x-field name="phone" label="Telepon" :value="$supplier->phone ?? null" />
    <x-field name="email" label="Email" type="email" :value="$supplier->email ?? null" />
</div>
<x-textarea name="address" label="Alamat" :value="$supplier->address ?? null" />
<div class="form-actions">
    <button type="submit" class="btn">Simpan</button>
    <a href="{{ route('suppliers.index') }}" class="btn btn-light">Batal</a>
</div>
