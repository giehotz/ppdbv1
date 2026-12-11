# Rencana Migrasi CKEditor 4 dan Upgrade PHP

Dokumen ini hanya merupakan rencana tertulis (belum dieksekusi).

## 1. Penggantian CKEditor 4.25 (End-of-Life)

`ckeditor/ckeditor: ^4.25` di `composer.json` serta pemanggilan CDN di view sudah melewati masa dukungan (EOL) dan memiliki celah keamanan yang tidak lagi ditambal.

### Lokasi Terdampak di Repository
- `composer.json` (`"ckeditor/ckeditor": "^4.25"`)
- `app/Views/admin/pengumuman/form.php` (baris 193 memuat `ckeditor.js` dari CDN `cdnjs.cloudflare.com`)
- `app/Controllers/Admin/Pengumuman.php` (menyimpan & menampilkan konten HTML pengumuman)

### Pilihan Pengganti
1. **CKEditor 5 (ClassicEditor, GPL/OSS)** — *Direkomendasikan* jika ingin UX paling mirip CKEditor 4.
   - Dampak ke view: ganti script `CKEDITOR.replace(...)` di `app/Views/admin/pengumuman/form.php` menjadi `ClassicEditor.create(document.querySelector(...))`, serta sesuaikan CSP `scriptSrc`/`styleSrc` bila memakai CDN atau bundle lokal via npm.
2. **Quill / TinyMCE (Self-hosted)** — alternatif ringan jika hanya butuh formatting teks pengumuman dasar (bold, list, link) tanpa upload gambar kompleks.

### Urutan Pengerjaan
1. Hapus `ckeditor/ckeditor` dari `composer.json` (`composer remove ckeditor/ckeditor`).
2. Pasang editor pengganti (via npm/aset lokal di `public/assets/` agar tidak bergantung CDN).
3. Perbarui `app/Views/admin/pengumuman/form.php` dan uji buat/edit/tampil pengumuman.
4. Pastikan sanitasi/purifikasi HTML output pengumuman tetap aman saat dirender ke siswa/publik.

---

## 2. Upgrade PHP (^8.1 → ^8.2 / ^8.3)

PHP 8.1 sudah melewati masa dukungan aktif. Runtime lokal saat ini sudah berjalan pada PHP 8.4, namun `composer.json` masih menargetkan `"php": "^8.1"`.

### Audit Dependensi `composer.json`
| Paket | Versi di `composer.json` | Kompatibilitas PHP 8.2 / 8.3 | Catatan |
| --- | --- | --- | --- |
| `codeigniter4/framework` | `^4.5.5` | Kompatibel (mendukung PHP 8.1–8.3) | Pantau patch minor 4.5.x |
| `dompdf/dompdf` | `^3.1` | Kompatibel (PHP 8.1–8.3) | Uji cetak PDF kartu & kuitansi |
| `endroid/qr-code` | `^5.1.0` | Kompatibel (PHP 8.1–8.3) | Uji generate QR kartu |
| `phpoffice/phpspreadsheet` | `^5.4` | Kompatibel (PHP 8.1–8.3+) | Uji export Excel siswa & pindahan |
| `ckeditor/ckeditor` | `^4.25` | Paket statis JS (EOL) | Sebaiknya dihapus saat migrasi CKEditor |

### Langkah Upgrade PHP
1. Pastikan server produksi sudah menjalankan PHP 8.2 atau 8.3 beserta ekstensi `intl`, `mbstring`, `json`, `mysqli`, `curl`, `gd`, `zip`.
2. Di branch terpisah, ubah `"php": "^8.2"` pada `composer.json` lalu jalankan `composer update --dry-run` / `composer check-platform-reqs`.
3. Jalankan `vendor/bin/phpunit` serta uji manual fitur kritis (PDF dompdf, Excel PhpSpreadsheet, QR Code, upload berkas) sebelum deploy.
