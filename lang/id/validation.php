<?php

return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Password saat ini salah.',
    'uploaded' => ':attribute gagal diunggah. Ukuran file mungkin melebihi batas server.',
    'array' => ':attribute harus berupa daftar.',
    'boolean' => ':attribute harus bernilai benar atau salah.',
    'date' => ':attribute bukan tanggal yang valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'file' => ':attribute harus berupa file.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berformat: :values.',
    'unique' => ':attribute sudah dipakai, gunakan yang lain.',
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'file' => ':attribute maksimal :max KB.',
        'array' => ':attribute maksimal :max berkas.',
    ],
    'min' => [
        'string' => ':attribute minimal :min karakter.',
    ],

    'attributes' => [
        'name' => 'Nama panggilan',
        'email' => 'Email',
        'password' => 'Password',
        'current_password' => 'Password saat ini',
        'course_name' => 'Mata kuliah',
        'title' => 'Judul tugas',
        'deadline' => 'Deadline',
        'priority' => 'Prioritas',
        'lecturer' => 'Nama dosen',
        'description' => 'Keterangan',
        'document' => 'Dokumen',
        'images' => 'Foto',
            'custom' => 
        [
        'images.*' => [
            'max' => 'Setiap foto maksimal 6 MB.',
        ],
        'document' => [
            'max' => 'Dokumen maksimal 5 MB.',
        ],
        ],
    ],
];