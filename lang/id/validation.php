<?php

/*
|--------------------------------------------------------------------------
| Pesan Validasi (Bahasa Indonesia)
|--------------------------------------------------------------------------
|
| Mencakup aturan validasi yang dipakai di aplikasi ini. Aturan yang tidak
| tercantum di sini otomatis memakai pesan bahasa Inggris (fallback_locale).
|
*/

return [
    'array' => ':Attribute harus berupa daftar.',
    'boolean' => ':Attribute harus bernilai ya atau tidak.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'exists' => ':Attribute yang dipilih tidak ditemukan.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'max' => [
        'array' => ':Attribute maksimal berisi :max item.',
        'file' => ':Attribute maksimal :max kilobyte.',
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'min' => [
        'array' => ':Attribute minimal berisi :min item.',
        'file' => ':Attribute minimal :min kilobyte.',
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'numeric' => ':Attribute harus berupa angka.',
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah dipakai.',

    /*
    | Nama field yang lebih mudah dibaca di pesan error.
    */
    'attributes' => [
        'email' => 'email',
        'password' => 'kata sandi',
        'nama' => 'nama',
        'role' => 'role',
        'modul_akses' => 'modul akses',
        'kode_barang' => 'kode barang',
        'nama_barang' => 'nama barang',
        'kode_aset_kendaraan' => 'kode aset kendaraan',
        'nama_kendaraan' => 'nama kendaraan',
        'no_polisi' => 'nomor polisi',
        'kode_pegawai' => 'kode pegawai',
        'nama_pegawai' => 'nama pegawai',
        'nama_ruangan' => 'nama ruangan',
        'nomor_surat' => 'nomor surat',
        'tahun' => 'tahun',
        'jumlah' => 'jumlah',
        'nilai' => 'nilai',
    ],
];
