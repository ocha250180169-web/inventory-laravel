<?php

return [
    'required' => ':attribute wajib diisi.',
    'unique' => ':attribute sudah digunakan.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'numeric' => ':attribute harus berupa angka.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
    ],
    'max' => [
        'numeric' => ':attribute maksimal :max.',
        'string' => ':attribute maksimal :max karakter.',
    ],
    'attributes' => [
        'name' => 'Nama', 'description' => 'Deskripsi', 'sku' => 'SKU', 'price' => 'Harga',
        'stock' => 'Stok awal', 'minimum_stock' => 'Stok minimum', 'category_id' => 'Kategori',
        'product_id' => 'Produk', 'supplier_id' => 'Supplier', 'type' => 'Jenis transaksi',
        'quantity' => 'Jumlah', 'note' => 'Catatan', 'email' => 'Email', 'password' => 'Password',
        'contact_person' => 'Kontak person', 'phone' => 'Telepon', 'address' => 'Alamat',
    ],
];
