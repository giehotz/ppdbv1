# PPDB / SPMB MIN 2 Tanggamus

Aplikasi Penerimaan Peserta Didik Baru (PPDB) / Sistem Penerimaan Murid Baru (SPMB) untuk MIN 2 Tanggamus. Aplikasi ini mengelola seluruh proses penerimaan secara online, mulai dari pendaftaran, verifikasi berkas, daftar ulang, pembiayaan, sampai pengumuman kelulusan.

- **Website produksi:** https://ppdb.min2tanggamus.sch.id
- **Repository:** https://github.com/giehotz/ppdbv1
- **Framework:** CodeIgniter 4.5.5
- **Bahasa:** PHP ^8.1

## Fitur utama

- Landing page publik dengan 3 varian template dan cache 5 menit
- Pendaftaran siswa baru dan pendaftaran siswa pindahan (modul terpisah)
- Pengisian biodata siswa dan orang tua/wali
- Upload dan verifikasi berkas pendaftaran
- Verifikasi oleh verifikator dan pengelolaan data oleh admin
- Daftar ulang siswa yang dinyatakan lulus
- Pembiayaan: tagihan, pembayaran, dan kuitansi dalam format PDF
- Pengumuman kelulusan
- Cetak kartu pendaftaran dan formulir dengan QR code
- Fitur twibbon untuk siswa
- Pesan antara pengguna dan panitia
- Log aktivitas, termasuk login, logout, dan impersonate
- Export data ke Excel dan PDF
- Pengaturan kartu, kop surat, printer, QR code, dan tanda tangan

## Peran pengguna

| Peran | Akses utama |
| --- | --- |
| Admin | Kelola semua data, pengguna, pembiayaan, pengaturan, dan laporan |
| Verifikator | Verifikasi pendaftaran dan berkas siswa |
| Siswa | Daftar, isi biodata, upload berkas, daftar ulang, dan bayar tagihan |
| Siswa Pindahan | Daftar melalui jalur pindahan dengan alur tersendiri |

Setiap peran dilindungi filter route tersendiri: `AdminFilter`, `VerifikatorFilter`, `SiswaFilter`, dan `PindahanFilter`.

## Teknologi yang digunakan

| Bagian | Teknologi |
| --- | --- |
| Backend | CodeIgniter 4.5.5, PHP ^8.1 |
| Database | MySQL |
| Frontend | Tailwind CSS 4, shadcn |
| Editor | CKEditor 4.25 |
| PDF | Dompdf ^3.1 |
| Excel | PhpSpreadsheet ^5.4 |
| QR Code | Endroid QR Code ^5.1 |

## Syarat sistem

- PHP 8.1 atau lebih baru, dengan ekstensi `intl`, `mbstring`, `json`, `mysqlnd`, `curl`, `gd`, dan `zip`
- Composer 2
- MySQL 8 atau MariaDB yang setara
- Node.js dan npm (untuk build Tailwind CSS)
- Web server Apache atau Nginx, atau `php spark serve` untuk pengembangan lokal

## Instalasi

### 1. Clone repository

```bash
git clone https://github.com/giehotz/ppdbv1.git
cd ppdbv1
```

### 2. Install dependensi PHP

```bash
composer install
```

### 3. Siapkan file environment

```bash
cp env.example .env
```

Edit `.env` dan sesuaikan nilai berikut. Jangan memakai nilai contoh di server produksi:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'
app.forceGlobalSecureRequests = false

database.default.hostname = localhost
database.default.database = nama_database_anda
database.default.username = user_database_anda
database.default.password = password_database_anda
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 4. Buat database dan jalankan migration

```bash
php spark migrate
```

### 5. Jalankan seeder awal

```bash
php spark db:seed DatabaseSeeder
```

Seeder akun admin awal tersedia di `app/Database/Seeds/TblUserSeeder.php` (username default: `admin`). Segera ganti password admin setelah login pertama.

### 6. Build aset frontend

```bash
npm install
npm run build
```

### 7. Atur izin folder writable dan jalankan aplikasi

```bash
chmod -R 775 writable
php spark serve
```

Buka `http://localhost:8080` di browser. Untuk produksi, arahkan document root web server ke folder `public/`.

## Pengujian

```bash
vendor/bin/phpunit
```

Test Playwright biodata:

```bash
npm run test:biodata
```

## Deploy ke produksi

1. Tarik kode terbaru (`git pull`)
2. `composer install --no-dev --optimize-autoloader`
3. `php spark migrate`
4. `npm install && npm run build`
5. Pastikan `.env` di server memakai `CI_ENVIRONMENT = production`, `app.baseURL = 'https://ppdb.min2tanggamus.sch.id/'`, dan kredensial database produksi
6. Pastikan HTTPS aktif dan document root mengarah ke `public/`
7. Pastikan folder `writable/` dan `public/uploads/` dapat ditulis web server namun tidak mengeksekusi script

## Catatan pengembangan

- Jangan commit file `.env`, folder `vendor/`, dan isi `public/uploads/`.
- Data siswa bersifat sensitif (NIK, NISN, nomor KK, KIP/PKH, foto, dan berkas).
- Lakukan backup database dan folder upload sebelum menjalankan migration di server produksi.

## Lisensi

Proyek internal MIN 2 Tanggamus. Penggunaan dan distribusi di luar keperluan madrasah memerlukan izin dari pengelola.
