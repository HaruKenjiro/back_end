<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AsetBarang;
use App\Models\AsetKendaraan;
use App\Models\PerencanaanPembelian;
use App\Models\AsetTidakTerpakai;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        User::updateOrCreate(
            ['email' => 'admin@inventaris.go.id'],
            [
                'id_user' => 'USR-001',
                'nama' => 'Admin Sistem',
                'password' => 'admin123',
                'role' => 'Admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@inventaris.com'],
            [
                'id_user' => 'USR-002',
                'nama' => 'Administrator Utama',
                'password' => 'admin123',
                'role' => 'Admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'budi@inventaris.go.id'],
            [
                'id_user' => 'USR-003',
                'nama' => 'Budi Santoso',
                'password' => 'petugas123',
                'role' => 'Petugas',
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@inventaris.com'],
            [
                'id_user' => 'USR-004',
                'nama' => 'John Doe',
                'password' => 'petugas123',
                'role' => 'Petugas',
            ]
        );

        // 2. Aset Barang
        AsetBarang::updateOrCreate(
            ['kode_barang' => 'BRG-001'],
            [
                'nama_barang' => 'Laptop ThinkPad T14 Gen 3',
                'nomor_register' => 'REG-2024-001',
                'merk_type' => 'Lenovo / Intel i7',
                'ruangan' => 'RUANG STAF UTAMA',
                'tahun' => 2024,
                'ukuran' => '14 Inch',
                'asal' => 'Pembelian APBD 2024',
                'kondisi' => 'Baik',
                'jumlah' => 5,
                'nilai' => 18500000.00,
                'ket' => 'Kondisi sangat baik, operasional harian staf.',
            ]
        );

        AsetBarang::updateOrCreate(
            ['kode_barang' => 'BRG-002'],
            [
                'nama_barang' => 'Server Rack Dell PowerEdge',
                'nomor_register' => 'REG-2024-002',
                'merk_type' => 'Dell / Xeon',
                'ruangan' => 'RUANG SERVER',
                'tahun' => 2023,
                'ukuran' => '2U Rack',
                'asal' => 'Pembelian APBD 2023',
                'kondisi' => 'Perlu Perbaikan',
                'jumlah' => 2,
                'nilai' => 45000000.00,
                'ket' => 'Power supply fan butuh replacement.',
            ]
        );

        AsetBarang::updateOrCreate(
            ['kode_barang' => 'BRG-003'],
            [
                'nama_barang' => 'PC Workstation HP Z4 Gen 4',
                'nomor_register' => 'REG-2024-003',
                'merk_type' => 'HP / Intel i9',
                'ruangan' => 'RUANG STAF UTAMA',
                'tahun' => 2024,
                'ukuran' => 'Tower',
                'asal' => 'Pembelian APBD 2024',
                'kondisi' => 'Baik',
                'jumlah' => 3,
                'nilai' => 16000000.00,
                'ket' => 'Untuk kebutuhan desain dan olah data.',
            ]
        );

        // 3. Aset Kendaraan
        AsetKendaraan::updateOrCreate(
            ['kode_aset_kendaraan' => 'KND-001'],
            [
                'nama_kendaraan' => 'Toyota Innova Zenix 2.0 V',
                'tahun' => 2023,
                'register' => 'REG-KND-2023-01',
                'merk_type' => 'Toyota / MPV Hybrid',
                'no_polisi' => 'B 1234 SKR',
                'no_mesin' => 'M20A-FKS-981234',
                'no_bpkb' => 'BPKB-2023-001192',
                'pabrik' => 'PT Toyota Astra Motor',
                'no_rangka' => 'MHFK1234567890123',
                'bahan' => 'Baja Monocoque / Alumunium',
                'ukuran' => '2000 cc',
                'asal' => 'Pembelian APBD 2023',
                'kondisi' => 'Baik',
                'jumlah' => 2,
                'nilai' => 420000000.00,
                'ket' => 'Mobil Dinas Direksi & Operasional Rapat',
            ]
        );

        AsetKendaraan::updateOrCreate(
            ['kode_aset_kendaraan' => 'KND-002'],
            [
                'nama_kendaraan' => 'Honda CR-V 1.5 Turbo',
                'tahun' => 2022,
                'register' => 'REG-KND-2022-02',
                'merk_type' => 'Honda / SUV',
                'no_polisi' => 'B 8899 DKS',
                'no_mesin' => 'L15BG-776152',
                'no_bpkb' => 'BPKB-2022-09921',
                'pabrik' => 'PT Honda Prospect Motor',
                'no_rangka' => 'MHRE56789012345',
                'bahan' => 'Baja Monocoque',
                'ukuran' => '1500 cc Turbo',
                'asal' => 'Pembelian APBD 2022',
                'kondisi' => 'Perlu Perbaikan',
                'jumlah' => 1,
                'nilai' => 510000000.00,
                'ket' => 'Servis berkala & ganti oli transmisi CVT',
            ]
        );

        // 4. Perencanaan Pembelian
        PerencanaanPembelian::updateOrCreate(
            ['id_rencana' => 'rb-1'],
            [
                'jenis' => 'Barang',
                'nama_barang' => 'Server Rack R740',
                'estimasi_harga' => 45000000.00,
                'jumlah' => 2,
                'prioritas' => 'Urgent',
                'status' => 'Menunggu Persetujuan',
                'kategori' => 'Infrastruktur IT',
                'ruangan_alokasi' => 'RUANG SERVER',
            ]
        );

        PerencanaanPembelian::updateOrCreate(
            ['id_rencana' => 'rk-1'],
            [
                'jenis' => 'Kendaraan',
                'nama_barang' => 'Toyota HiAce Premio',
                'estimasi_harga' => 580000000.00,
                'jumlah' => 1,
                'prioritas' => 'Urgent',
                'status' => 'Menunggu Persetujuan',
                'kategori' => 'Toyota / Micro Bus',
                'pabrik' => 'PT Toyota Astra Motor',
                'kegunaan_dinas' => 'Mobilitas antar kantor cabang',
            ]
        );

        // 5. Aset Tidak Terpakai
        AsetTidakTerpakai::updateOrCreate(
            ['id_pengalihan' => 'un-1'],
            [
                'jenis_aset' => 'Barang',
                'kode_aset' => 'BRG-089',
                'nama_aset' => 'Printer Canon PIXMA IP2770',
                'ruangan_or_no_polisi' => 'RUANG STAF UTAMA',
                'jumlah' => 2,
                'alasan_penarikan' => 'Rusak Berat',
                'tanggal_penarikan' => '2024-06-15',
                'status' => 'Dihapuskan',
                'nilai_aset' => 1500000.00,
                'ket' => 'Head printer rusak total',
            ]
        );
    }
}
