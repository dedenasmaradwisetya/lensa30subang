<?php

return [
    'required' => ':attribute wajib diisi.',
    'email' => ':attribute harus berupa alamat email yang benar.',
    'unique' => ':attribute sudah dipakai.',
    'confirmed' => 'Ulangan :attribute tidak sama.',
    'min' => ['string' => ':attribute minimal :min karakter.'],
    'max' => ['string' => ':attribute maksimal :max karakter.', 'file' => ':attribute maksimal :max KB.'],
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berformat :values.',
    'exists' => ':attribute tidak ditemukan.',
    'date' => ':attribute bukan tanggal yang benar.',
    'in' => ':attribute tidak valid.',
    'uploaded' => ':attribute gagal diunggah. Ukurannya mungkin terlalu besar.',
    'current_password' => ':attribute salah.',
    'regex' => ':attribute tidak benar. Contoh: 081234567890.',
    'different' => ':attribute baru harus berbeda dari password lama.',
    'custom' => ['kategori_baru' => ['regex' => 'Nama kategori baru harus berisi huruf atau angka.']],
    'attributes' => [
        'kategori_baru' => 'Nama kategori baru',
        'password_lama' => 'Password lama', 'password_hapus' => 'Password', 'no_hp' => 'Nomor HP',
        'name' => 'Nama', 'email' => 'Email', 'password' => 'Password', 'judul' => 'Judul', 'isi' => 'Isi berita',
        'foto' => 'Foto', 'nama' => 'Nama', 'kategori_id' => 'Kategori', 'kecamatan_id' => 'Kecamatan', 'tanggal' => 'Tanggal',
    ],
];
