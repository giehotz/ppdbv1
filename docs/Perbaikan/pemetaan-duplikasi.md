# Pemetaan Duplikasi Landing Page & Modul Siswa vs Pindahan

Dokumen ini hanya berisi pemetaan dan usulan refactor bertahap (tidak ada kode yang diubah pada tahap ini).

---

## 1. Varian Landing Page (`index`, `index2`, `index3`)

Ketiga varian dipilih melalui `App\Controllers\Home::index()` via parameter query `?template=index|index2|index3`:
- `app/Views/landing/index.php` (841 baris)
- `app/Views/landing/index2.php` (1482 baris)
- `app/Views/landing/index3.php` (1324 baris)

### Bagian yang Identik / Hampir Sama
1. **Head, Meta SEO, & Font/Icon CDN**: tag `<meta>`, favicon, Google Fonts (`Plus Jakarta Sans` / `Inter`), FontAwesome CDN, dan variabel CSS tema.
2. **Data & Section Konten Dinamis**: pembacaan `$sections` (`hero`, `fitur`, `alur`, `persyaratan`, `jalur`, `galeri`, `testimoni`, `faq`, `kontak`, `footer`), `whatsapp_number`, dan `google_maps`.
3. **Modal / Interaksi Umum**: modal galeri/lightbox, toggle FAQ accordion, tombol WhatsApp mengambang, dan skrip navigasi mobile.

### Usulan Refactor Aman (Jika Disetujui)
- Ekstrak `<head>` SEO + CDN ke parsial `app/Views/landing/_head.php`.
- Ekstrak modal galeri, FAQ accordion JS, dan floating WA ke parsial `app/Views/landing/_shared_modals_scripts.php`.
- Pertahankan masing-masing layout hero/section di `index.php`, `index2.php`, `index3.php` agar tampilan visual tidak berubah.

---

## 2. Modul Siswa Reguler vs Modul Siswa Pindahan

Modul Pindahan sengaja diisolasi pada tabel (`tbl_siswa_pindahan`), filter (`PindahanFilter`), dan service (`App\Services\PindahanService`) tersendiri, dengan controller di:
- `app/Controllers/Siswa/Pindahan.php` (vs `app/Controllers/Siswa/{Biodata,Berkas,CetakKartu,CetakFormulir,Dashboard}.php`)
- `app/Controllers/Admin/Pindahan.php` (vs `app/Controllers/Admin/Siswa.php`, `Admin/Berkas.php`)
- `app/Controllers/Verifikator/Pindahan.php` (vs `app/Controllers/Verifikator/Siswa.php`, `Verifikator/Berkas.php`)
- View di `app/Views/pindahan/` (vs `app/Views/siswa/`, `admin/`, `verifikator/`)

### Bagian yang Duplikatif
1. **Upload & Resolusi Berkas**: validasi MIME/ukuran, sanitasi `$nisn`, dan resolusi `realpath()` pada `uploads/berkas/{nisn}/` muncul berulang di `Siswa\Berkas`, `Verifikator\Siswa`, `Admin\Berkas`, dan `PindahanService`.
2. **Dropdown Wilayah & Pencarian Sekolah**: view `_asal_sekolah.php` dan `_scripts.php` (API wilayah `emsifa.com` & `/api/search-sekolah`) terduplikasi antara `app/Views/siswa/biodata/` dan `app/Views/pindahan/siswa/biodata/`.
3. **Cetak Kartu & Formulir**: template `cetak_kartu.php` dan `cetak_formulir.php` di `siswa/` dan `pindahan/siswa/` berbagi struktur kop, QR code, dan tata letak CSS yang hampir identik.

### Usulan Refactor Aman (Jika Disetujui)
1. **Prioritas Tinggi (Risiko Rendah)**: Satukan helper/service upload & validasi berkas agar aturan MIME/path-traversal cukup dirawat di satu tempat.
2. **Prioritas Sedang**: Satukan view parsial `_scripts.php` (API wilayah) bila payload JSON field-nya sama.
3. **Biarkan Terpisah**: Controller dan Model utama (`SiswaModel` vs `SiswaPindahanModel`) tetap terpisah sesuai desain isolasi domain agar perubahan aturan PPDB reguler tidak mengganggu jalur pindahan.
