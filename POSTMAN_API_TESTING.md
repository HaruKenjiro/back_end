# 📘 Panduan Langsung Testing API di Postman
### Backend Inventaris & Aset Disnakertrans

> 💡 **Penyebab URL Anda Belum Muncul Datanya:**  
> Di Postman Anda saat ini hanya menulis:  
> `http://127.0.0.1:8000` ❌  
> Di Laravel, semua route API **wajib diawali `/api/`** lalu nama fiturnya, contohnya:  
> `http://127.0.0.1:8000/api/aset-barang` ✔️

---

## 📌 Cara Mengisi di Postman (Sesuai Tampilan Aplikasi Anda)

Setiap kali mau mengetes API di Postman:
1. **Pilih Method** di sebelah kiri (klik dropdown: `GET`, `POST`, `PUT`, `PATCH`, atau `DELETE`).
2. **Ketik/Paste URL Lengkap** di kolom URL (contoh: `http://127.0.0.1:8000/api/aset-barang`).
3. **Klik Tab `Headers`** (di bawah kolom URL):
   - Kolom **Key**: `Accept`
   - Kolom **Value**: `application/json`
4. **Jika Method `POST`, `PUT`, atau `PATCH`**:
   - Klik tab **`Body`**
   - Pilih radio button **`raw`**
   - Ganti dropdown text di sebelah kanan menjadi **`JSON`**
   - Paste isi format JSON yang ada di panduan ini.
5. Klik tombol biru **`Send`** di sebelah kanan.
6. Respon data JSON akan langsung muncul di kotak bawah!

---

# 📋 DAFTAR URL LENGKAP SETIAP FITUR API

---

## 1. 📦 Modul Aset Barang (KIB B)

### A. Ambil Semua Data Aset Barang
- **Method:** `GET`
- **URL (Tinggal Copy-Paste):**
  ```text
  http://127.0.0.1:8000/api/aset-barang
  ```
- **Jika ingin pakai filter (Opsional):**
  - Cari nama/kode: `http://127.0.0.1:8000/api/aset-barang?search=laptop`
  - Filter kondisi: `http://127.0.0.1:8000/api/aset-barang?kondisi=Baik`
  - Filter ruangan: `http://127.0.0.1:8000/api/aset-barang?ruangan=Ruang Tata Usaha`

### B. Tambah Data Aset Barang Baru
- **Method:** `POST`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/aset-barang
  ```
- **Tab Body -> raw -> JSON (Copy teks di bawah ini):**
```json
{
  "kode_barang": "BRG-2024-001",
  "nama_barang": "Laptop ASUS VivoBook 14",
  "nomor_register": "0001",
  "merk_type": "ASUS VivoBook A416",
  "ruangan": "Ruang Tata Usaha",
  "pemegang": "Budi Santoso",
  "tahun": 2024,
  "bahan": "Plastik & Logam",
  "ukuran": "14 Inch",
  "asal": "Pengadaan APBD",
  "kondisi": "Baik",
  "jumlah": 1,
  "nilai": 8500000,
  "ket": "Unit baru operasional"
}
```

### C. Update / Edit Aset Barang
- **Method:** `PUT`
- **URL:** *(Ganti `BRG-2024-001` dengan kode barang yang mau diedit)*
  ```text
  http://127.0.0.1:8000/api/aset-barang/BRG-2024-001
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "nama_barang": "Laptop ASUS VivoBook 14 (Updated)",
  "kondisi": "Baik",
  "nilai": 8200000,
  "ket": "Sudah diberi stiker barcode"
}
```

### D. Hapus Aset Barang
- **Method:** `DELETE`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/aset-barang/BRG-2024-001
  ```

### E. Download / Export CSV Aset Barang
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/aset-barang/export/csv
  ```

---

## 2. 🚗 Modul Aset Kendaraan

### A. Ambil Semua Data Kendaraan
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/aset-kendaraan
  ```
- **Filter Pencarian (Opsional):**
  - Cari no polisi / merk: `http://127.0.0.1:8000/api/aset-kendaraan?search=Avanza`

### B. Tambah Aset Kendaraan Baru
- **Method:** `POST`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/aset-kendaraan
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "kode_aset_kendaraan": "KND-2024-001",
  "nama_kendaraan": "Toyota Avanza 1.3 G M/T",
  "no_polisi": "DA 1234 AB",
  "pemegang": "Budi Santoso",
  "tahun": 2023,
  "register": "0001",
  "merk_type": "Toyota Avanza",
  "no_mesin": "1NR-VE-998877",
  "no_bpkb": "M-01928374",
  "pabrik": "Toyota Astra",
  "no_rangka": "MHKM12345678",
  "bahan": "Besi & Baja",
  "ukuran": "1300 CC",
  "asal": "Pengadaan APBD",
  "kondisi": "Baik",
  "jumlah": 1,
  "nilai": 235000000,
  "ket": "Kendaraan dinas operasional kantor"
}
```

### C. Update / Edit Kendaraan
- **Method:** `PUT`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/aset-kendaraan/KND-2024-001
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "kondisi": "Baik",
  "ket": "Pajak tahunan dan servis sudah selesai"
}
```

### D. Hapus Kendaraan
- **Method:** `DELETE`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/aset-kendaraan/KND-2024-001
  ```

### E. Download / Export CSV Kendaraan
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/aset-kendaraan/export/csv
  ```

---

## 3. 🏢 Modul Ruangan

### A. Ambil Semua Data Ruangan
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/ruangan
  ```

### B. Tambah Ruangan Baru
- **Method:** `POST`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/ruangan
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "id_ruangan": "RNG-010",
  "nama_ruangan": "Ruang Tata Usaha",
  "gedung": "Gedung Utama",
  "lantai": "Lantai 1",
  "penanggung_jawab": "Budi Santoso",
  "ket": "Ruang pelayanan administrasi TU"
}
```

### C. Detail Satu Ruangan
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/ruangan/RNG-010
  ```

### D. Update Ruangan
- **Method:** `PUT`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/ruangan/RNG-010
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "nama_ruangan": "Ruang Tata Usaha & Kearsipan",
  "penanggung_jawab": "Ahmad Fauzi"
}
```

### E. Hapus Ruangan
- **Method:** `DELETE`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/ruangan/RNG-010
  ```

---

## 4. 👥 Modul Pegawai / Pemakai Aset

### A. Ambil Semua Data Pegawai
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/pegawai
  ```

### B. Tambah Data Pegawai Baru
- **Method:** `POST`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/pegawai
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "kode_pegawai": "PGW-099",
  "nama_pegawai": "Ahmad Fauzi, S.Kom",
  "nip": "199403152020121002",
  "nik": "6371011503940003",
  "jabatan": "Pranata Komputer Ahli Pertama",
  "ruangan": "Ruang Tata Usaha",
  "pangkat": "Penata Muda / III/a",
  "no_hp": "081234567890",
  "ket": "Penanggung jawab teknis komputer"
}
```

### C. Detail Pegawai
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/pegawai/PGW-099
  ```

### D. Update Pegawai
- **Method:** `PUT`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/pegawai/PGW-099
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "nama_pegawai": "Ahmad Fauzi, S.Kom, M.Cs",
  "no_hp": "081299998888"
}
```

### E. Hapus Pegawai
- **Method:** `DELETE`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/pegawai/PGW-099
  ```

---

## 5. 📜 Modul Surat BAST (Berita Acara Serah Terima)

### A. Generate Nomor Surat Otomatis
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/bast/generate-nomor
  ```

### B. Ambil Semua Dokumen BAST
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/bast
  ```

### C. Buat Dokumen BAST Baru (Dengan Rincian Aset)
- **Method:** `POST`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/bast
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "nomor_surat": "000.2.3.2/001/Disnakertrans/2026",
  "tanggal_bast": "2026-10-26",
  "jenis_penggunaan": "Penggunaan Tetap",
  "tempat_serah_terima": "Banjarmasin",
  "pihak1_nama": "Administrator Utama",
  "pihak1_nip": "198001012005011001",
  "pihak1_jabatan": "Pengurus Barang Pengguna",
  "pihak1_unit": "Disnakertrans",
  "pihak2_nama": "Budi Santoso",
  "pihak2_nip": "199201012020121001",
  "pihak2_jabatan": "Pranata Komputer",
  "pihak2_ruangan": "Ruang Tata Usaha",
  "pakai_mengetahui": true,
  "mengetahui_nama": "Ir. H. Siswanto, M.T.",
  "mengetahui_jabatan": "Kepala Dinas",
  "status": "Disetujui",
  "items": [
    {
      "jenis_aset": "Barang",
      "kode_aset": "BRG-2024-001",
      "nama_aset": "Laptop ASUS VivoBook 14",
      "kondisi_saat_serah": "Baik",
      "kelengkapan": "Unit Laptop, Charger, Tas"
    }
  ]
}
```

### D. Detail Dokumen BAST
- **Method:** `GET`
- **URL:** *(Ganti id BAST sesuai yang ada di database)*
  ```text
  http://127.0.0.1:8000/api/bast/BAST-001
  ```

### E. Hapus Dokumen BAST
- **Method:** `DELETE`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/bast/BAST-001
  ```

---

## 6. 📊 Modul Rekap Persediaan (Barang Habis Pakai)

### A. Ambil Daftar Tahun & Periode
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/persediaan/periode-list
  ```

### B. Ambil Semua Data Persediaan (Lengkap dengan Total Saldo)
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/persediaan
  ```

### C. Tambah 1 Baris Persediaan
- **Method:** `POST`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/persediaan
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "tanggal": "2024-10-26",
  "tahun": 2024,
  "periode": "Semester 2",
  "kode_barang": "PSD-ATK-01",
  "nama_barang": "Kertas HVS A4 80gr Sinar Dunia",
  "satuan": "Rim",
  "saldo_awal_qty": 50,
  "saldo_awal_rp": 2750000,
  "tambah_qty": 20,
  "tambah_rp": 1100000,
  "kurang_qty": 15,
  "kurang_rp": 825000,
  "saldo_akhir_qty": 55,
  "saldo_akhir_rp": 3025000,
  "keterangan": "Pengadaan ATK Rutin Kantor"
}
```

### D. Update Data Persediaan
- **Method:** `PUT`
- **URL:** *(Ganti angka 1 dengan ID persediaan)*
  ```text
  http://127.0.0.1:8000/api/persediaan/1
  ```

### E. Hapus Data Persediaan
- **Method:** `DELETE`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/persediaan/1
  ```

---

## 7. 📝 Modul Perencanaan Pembelian

### A. Ambil Semua Data Rencana Pembelian
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/perencanaan
  ```

### B. Buat Rencana Pembelian Baru (Barang)
- **Method:** `POST`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/perencanaan
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "jenis": "Barang",
  "nama_barang": "Printer Epson L3210 All-in-One",
  "estimasi_harga": 2850000,
  "jumlah": 2,
  "prioritas": "Tinggi",
  "status": "Menunggu Persetujuan",
  "kategori": "Peralatan Kantor",
  "ruangan_alokasi": "Ruang Tata Usaha"
}
```

### C. Validasi / Setujui Rencana
- **Method:** `PATCH`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/perencanaan/rb-001/validasi
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "status": "Disetujui"
}
```

### D. Hapus Rencana
- **Method:** `DELETE`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/perencanaan/rb-001
  ```

---

## 8. 🗑️ Modul Aset Tidak Terpakai / Rusak

### A. Ambil Semua Data Aset Tidak Terpakai
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/aset-tidak-terpakai
  ```

### B. Catat Penarikan Aset Rusak
- **Method:** `POST`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/aset-tidak-terpakai
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "jenis_aset": "Barang",
  "kode_aset": "BRG-2020-008",
  "nama_aset": "PC Desktop Lenovo Core i3",
  "ruangan_or_no_polisi": "Ruang Keuangan",
  "jumlah": 1,
  "alasan_penarikan": "Rusak Berat (Mati Total)",
  "tanggal_penarikan": "2024-10-26",
  "status": "Dihapuskan",
  "nilai_aset": 5500000,
  "ket": "Mainboard rusak terbakar"
}
```

### C. Hapus Data Penarikan
- **Method:** `DELETE`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/aset-tidak-terpakai/un-001
  ```

---

## 9. 📥 Modul Import KIB & Reset Inventaris

### A. Import Data KIB (Auto-Split Barang & Kendaraan)
- **Method:** `POST`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/import-kib
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "barang": [
    {
      "kode_barang": "BRG-IMP-001",
      "nama_barang": "Kursi Kerja Staf",
      "nomor_register": "0001",
      "merk_type": "Indachi",
      "tahun": 2023,
      "kondisi": "Baik",
      "jumlah": 5,
      "nilai": 1200000
    }
  ],
  "kendaraan": [
    {
      "kode_aset_kendaraan": "KND-IMP-001",
      "nama_kendaraan": "Yamaha NMAX 155",
      "no_polisi": "DA 4455 CD",
      "tahun": 2023,
      "kondisi": "Baik",
      "jumlah": 1,
      "nilai": 32500000
    }
  ]
}
```

### B. Reset Bersih Seluruh Data Inventaris (Aset Barang & Kendaraan)
- **Method:** `DELETE`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/reset-inventaris
  ```

---

## 10. 👤 Modul Pengguna (User Management)

### A. Ambil Semua User
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/users
  ```

### B. Tambah User Baru
- **Method:** `POST`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/users
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "nama": "Petugas Inventaris",
  "email": "petugas.baru@inventaris.com",
  "password": "password123",
  "role": "Petugas",
  "modul_akses": ["aset-barang", "bast", "persediaan"]
}
```

### C. Hapus User
- **Method:** `DELETE`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/users/USR-003
  ```

---

## 11. 🔑 Modul Autentikasi (Login & Profil)

### A. Login
- **Method:** `POST`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/auth/login
  ```
- **Tab Body -> raw -> JSON:**
```json
{
  "email": "admin@inventaris.com",
  "password": "admin123"
}
```

### B. Cek Profil User
- **Method:** `GET`
- **URL:**
  ```text
  http://127.0.0.1:8000/api/auth/me
  ```
