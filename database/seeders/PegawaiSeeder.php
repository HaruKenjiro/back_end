<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Seeder;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $pegawaiList = [
            [
                'kode_pegawai' => 'PGW-001',
                'nama_pegawai' => 'IRFAN SAYUTI S.Sos., M.Si',
                'nip' => '197203051998111001',
                'nik' => '6371010503720001',
                'jabatan' => 'Kepala Dinas',
                'ruangan' => 'Ruang Kepala Dinas',
                'pangkat' => 'Pembina Utama Muda (IV/c)',
                'no_hp' => '081250011223',
                'ket' => 'Pejabat Penatausahaan Pengguna Barang',
            ],
            [
                'kode_pegawai' => 'PGW-002',
                'nama_pegawai' => 'Drs. H. M. Yuliansyah, M.AP',
                'nip' => '197508122000031002',
                'nik' => '6371021208750002',
                'jabatan' => 'Sekretaris Dinas',
                'ruangan' => 'Ruang Sekretaris',
                'pangkat' => 'Pembina Tingkat I (IV/b)',
                'no_hp' => '081348002233',
                'ket' => 'Kuasa Pengguna Barang',
            ],
            [
                'kode_pegawai' => 'PGW-003',
                'nama_pegawai' => 'Hj. Siti Rahmah, S.E., M.M',
                'nip' => '198004152006042015',
                'nik' => '6371031504800003',
                'jabatan' => 'Kasubag Keuangan & Aset',
                'ruangan' => 'Ruang Kasubag Keuangan & Staf',
                'pangkat' => 'Penata Tingkat I (III/d)',
                'no_hp' => '082155667788',
                'ket' => 'Pengurus Barang Pengguna',
            ],
            [
                'kode_pegawai' => 'PGW-004',
                'nama_pegawai' => 'Ahmad Sofyan, S.Kom',
                'nip' => '198809202011011005',
                'nik' => '6371042009880004',
                'jabatan' => 'Pranata Komputer / IT',
                'ruangan' => 'Ruang Perencanaan dan Program',
                'pangkat' => 'Penata Muda Tingkat I (III/b)',
                'no_hp' => '085249001144',
                'ket' => 'Pengelola IT & Server',
            ],
            [
                'kode_pegawai' => 'PGW-005',
                'nama_pegawai' => 'Budi Santoso, S.AP',
                'nip' => '199201102015031003',
                'nik' => '6371051001920005',
                'jabatan' => 'Staf Tata Usaha Umum',
                'ruangan' => 'Ruang Kasubag TU Umum',
                'pangkat' => 'Penata Muda (III/a)',
                'no_hp' => '085751002255',
                'ket' => 'Pengurus Operasional Kantor',
            ],
            [
                'kode_pegawai' => 'PGW-006',
                'nama_pegawai' => 'Rina Marlina, A.Md',
                'nip' => '199505222019022008',
                'nik' => '6371062205950006',
                'jabatan' => 'Staf Kepegawaian',
                'ruangan' => 'Ruang TU. Kepegawaian',
                'pangkat' => 'Pengatur (II/c)',
                'no_hp' => '087814003366',
                'ket' => 'Administrasi Kepegawaian',
            ],
        ];

        foreach ($pegawaiList as $pgw) {
            Pegawai::updateOrCreate(
                ['kode_pegawai' => $pgw['kode_pegawai']],
                $pgw
            );
        }
    }
}
