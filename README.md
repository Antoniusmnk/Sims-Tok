# SIM-STOK — Sistem Informasi Manajemen Stok Bahan Baku Pembangunan Gedung

Aplikasi web responsif (komputer & tablet) untuk mengelola stok bahan baku konstruksi pada **PT Ramayana (Divisi Manajemen Konstruksi & Pembangunan Gedung)**.

## Informasi Proyek
- **Mata Kuliah:** Rekayasa Perangkat Lunak
- **Dosen Pengampu:** Rahma Fitria, B.Tech (Hons), M.Sc
- **Tech Stack:** Laravel 12, PHP 8.2+, MySQL, Blade, Tailwind CSS v4, Vite, DomPDF (`barryvdh/laravel-dompdf`)

### Tim Pengembang (Kelompok 7)
| Nama | NIM | Peran |
| :--- | :--- | :--- |
| Syfa Zahraini | 250180077 | Planning |
| Ananda Elfira | 250180062 | Data Analyst |
| Nurmala | 250180066 | Desain Perancangan |
| Antonius Angga Manik | 250180054 | Programmer |
| Sania | 250180045 | Testing |

---

## Modul Utama (`M-01` – `M-06`)
1. **M-01 Pengguna & Hak Akses:** Autentikasi berbasis username/email dan pembatasan akses 4 peran (`administrator`, `logistik`, `mandor`, `manajemen`) serta pencatatan **Audit Log**.
2. **M-02 Data Master:** Pengelolaan data Material (kode otomatis, satuan, stok minimum, harga satuan, lokasi penyimpanan), Lokasi/Proyek (Gudang & Proyek), dan Pemasok.
3. **M-03 Barang Masuk:** Pencatatan penerimaan material berdasarkan surat jalan (kondisi `Baik` menambah stok; `Retur` tidak menambah stok) serta dukungan **mode offline** (simpan sementara di perangkat & sinkronisasi otomatis saat koneksi pulih).
4. **M-04 Permintaan & Barang Keluar:** Pengajuan permintaan multi-item oleh Mandor dengan pengecekan stok otomatis, verifikasi (setujui/tolak + alasan) oleh Petugas Logistik, serta pengeluaran barang dengan validasi `jumlah keluar <= stok tersedia`.
5. **M-05 Monitoring Stok, Opname & Notifikasi:** Pemantauan status stok (`Aman`, `Menipis`, `Kritis`), arsip transaksi harian terkunci (`mutasi_stok`), penyesuaian stok (opname) beralasan, serta notifikasi stok minimum/permintaan.
6. **M-06 Pelaporan & Ekspor PDF:** Laporan Stok Material, Mutasi Barang, Pemakaian Material per proyek, dan Daftar Transaksi lengkap dengan unduhan berkas PDF.

---

## Akun Demo (Hasil Seeder)
Semua akun bawaan dari `DatabaseSeeder` menggunakan kata sandi **`password`**:

| Peran | Nama | Username | Email |
| :--- | :--- | :--- | :--- |
| Administrator | Admin SIM-STOK | `admin` | `admin@simstok.test` |
| Petugas Logistik | Budi Santoso | `budi` | `budi@simstok.test` |
| Mandor | Andi Pratama | `andi` | `andi@simstok.test` |
| Manajemen Proyek | Rina Kusuma | `rina` | `rina@simstok.test` |

---

## Panduan Instalasi Lokal

### Prasyarat
- PHP >= 8.2 (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `curl`, `zip`)
- Composer
- Node.js & npm
- MySQL / MariaDB (mis. melalui XAMPP)

### Langkah Menjalankan
1. **Clone repository & masuk ke folder proyek:**
   ```powershell
   git clone https://github.com/Antoniusmnk/Sims-Tok.git
   cd Sims-Tok
   ```
2. **Instal dependensi PHP & Frontend:**
   ```powershell
   composer install
   npm install
   npm run build
   ```
3. **Konfigurasi environment:**
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```
   Sesuaikan pengaturan database di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sim_stok
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Buat database & jalankan migrasi + seeder:**
   Pastikan MySQL sudah menyala, buat database `sim_stok`, lalu jalankan:
   ```powershell
   php artisan migrate --seed
   ```
5. **Jalankan server aplikasi:**
   ```powershell
   php artisan serve
   ```
   Buka di browser: `http://127.0.0.1:8000`

---

## Pengujian Otomatis
Untuk menjalankan seluruh unit & feature test (memakai SQLite in-memory sesuai `phpunit.xml`):
```powershell
php artisan test
```

---

## Struktur Dokumentasi
- `docs/analisis/` — Dokumen System Request, Feasibility Analysis, dan Business Process Modeling.
- `docs/desain/` — Diagram DFD Level 0 & 1, ERD, Flowchart, dan UML (Use Case, Activity, Class, Sequence, State).
- `docs/ui-mockup/` — Rancangan antarmuka pengguna (UI) untuk seluruh peran.
