<?php

return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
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
        'name' => 'Nama',
        'email' => 'Email',
        'password' => 'Password',
        'course_name' => 'Mata kuliah',
        'title' => 'Judul tugas',
        'deadline' => 'Deadline',
        'priority' => 'Prioritas',
        'lecturer' => 'Nama dosen',
        'description' => 'Keterangan',
        'document' => 'Dokumen',
        'images' => 'Foto',
    ],
];