<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Daftar Siswa Pindahan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="sticky top-0 z-30 bg-gradient-to-r from-[#4F46E5] via-[#5B5FEF] to-[#7C3AED] text-white px-4 py-3 shadow-md flex items-center gap-2.5">
    <a href="<?= base_url('verifikator/mobile/pindahan') ?>" aria-label="Kembali ke Siswa Pindahan"
       class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 border border-white/20 text-white active:scale-95 transition">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
    </a>
    <div class="min-w-0">
        <h1 class="text-sm font-extrabold text-white truncate">Daftar Pindahan Offline</h1>
        <p class="text-[11px] text-indigo-100">Buat akun baru calon siswa pindahan</p>
    </div>
</header>

<div class="px-4 pt-4 space-y-5">
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="rounded-2xl border border-red-200 bg-red-50 p-3.5 text-xs text-red-700 dark:border-red-900/50 dark:bg-red-950/40 dark:text-red-300">
            <ul class="list-disc list-inside space-y-0.5">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Form Registrasi -->
    <form action="<?= base_url('verifikator/pindahan/store') ?>" method="post" id="formMobilePindahanCreate" class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-3.5">
        <?= csrf_field() ?>
        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-gray-400">Akun Siswa Pindahan</h2>

        <div class="fl-field fl-field--no-icon">
            <input type="text" name="nisn" id="p_nisn" required value="<?= old('nisn') ?>" maxlength="10" minlength="10" inputmode="numeric" autocomplete="off"
                   oninput="this.value=this.value.replace(/[^0-9]/g,'')" class="font-mono" placeholder="contoh: 0071234567">
            <label for="p_nisn">NISN (10 Digit) *</label>
        </div>

        <div class="fl-field fl-field--no-icon">
            <input type="text" name="nama_lengkap" id="p_nama" required value="<?= old('nama_lengkap') ?>" minlength="3" autocomplete="off" placeholder="contoh: Budi Santoso">
            <label for="p_nama">Nama Lengkap *</label>
        </div>

        <div class="fl-field fl-field--no-icon">
            <input type="email" name="email" id="p_email" required value="<?= old('email') ?>" autocomplete="off" placeholder="contoh: budi@email.com">
            <label for="p_email">Email Aktif *</label>
        </div>

        <div class="fl-field fl-field--no-icon">
            <input type="tel" name="no_hp" id="p_hp" required value="<?= old('no_hp') ?>" maxlength="16" inputmode="numeric" autocomplete="off"
                   oninput="this.value=this.value.replace(/[^0-9]/g,'')" class="font-mono" placeholder="contoh: 081234567890">
            <label for="p_hp">No. WhatsApp / HP *</label>
        </div>

        <div class="fl-field fl-field--no-icon">
            <select name="jenjang_sekolah_asal" id="p_jenjang" required>
                <option value="">-- Pilih Jenjang --</option>
                <?php foreach (($semuaJenjang ?? []) as $kode => $label): ?>
                    <option value="<?= esc($kode) ?>" <?= old('jenjang_sekolah_asal') === $kode ? 'selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach; ?>
            </select>
            <label for="p_jenjang">Jenjang Sekolah Asal *</label>
        </div>

        <div class="fl-field fl-field--no-icon">
            <input type="password" name="password" id="p_password" required minlength="6" autocomplete="new-password" placeholder="Minimal 6 karakter">
            <label for="p_password">Password Akun *</label>
        </div>

        <div class="fl-field fl-field--no-icon">
            <input type="password" name="confirm_password" id="p_confirm_password" required minlength="6" autocomplete="new-password" placeholder="Ulangi password">
            <label for="p_confirm_password">Konfirmasi Password *</label>
        </div>

        <button type="submit" style="background-color:#5B5FEF;" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl py-3 px-4 text-xs font-bold text-white shadow-sm active:scale-95 transition cursor-pointer">
            <span class="material-symbols-outlined text-base">how_to_reg</span>
            <span>Daftarkan Siswa Pindahan</span>
        </button>
    </form>

    <!-- Daftar Terdaftar -->
    <?php if (!empty($siswaList)): ?>
        <div class="space-y-2.5">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-gray-400">Registrasi Terbaru</h2>
            <?php foreach ($siswaList as $s): $idP = $s['id_pindahan']; ?>
                <div class="rounded-2xl bg-white p-3.5 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="truncate text-xs font-bold text-slate-900 dark:text-white"><?= esc($s['nama_lengkap']) ?></p>
                            <p class="text-[11px] font-mono text-slate-500"><?= esc($s['no_pendaftaran']) ?> &bull; <?= esc($s['jenjang_sekolah_asal'] ?? '-') ?></p>
                        </div>
                        <span class="text-xs font-bold text-[#5B5FEF] font-mono"><?= (int) ($s['kelengkapan'] ?? 0) ?>%</span>
                    </div>
                    <div class="flex items-center gap-2 pt-1">
                        <a href="<?= base_url('verifikator/mobile/pindahan/biodata/' . $idP) ?>" class="flex-1 text-center rounded-xl bg-blue-50 py-1.5 text-[11px] font-bold text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">Biodata</a>
                        <a href="<?= base_url('verifikator/mobile/pindahan/berkas/' . $idP) ?>" class="flex-1 text-center rounded-xl bg-indigo-50 py-1.5 text-[11px] font-bold text-[#5B5FEF] dark:bg-indigo-500/15 dark:text-indigo-300">Berkas</a>
                        <a href="<?= base_url('verifikator/pindahan/cetak-akun/' . $idP) ?>" target="_blank" class="flex-1 text-center rounded-xl bg-emerald-50 py-1.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">Cetak Akun</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
document.getElementById('formMobilePindahanCreate').addEventListener('submit', function(e) {
    if (document.getElementById('p_password').value !== document.getElementById('p_confirm_password').value) {
        e.preventDefault();
        alert('Konfirmasi password tidak cocok.');
    }
});
</script>
<?= $this->endSection() ?>
