<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Daftarkan Siswa Baru<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="px-5 pt-5 space-y-5">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <a href="<?= base_url('verifikator/mobile/siswa') ?>" class="flex h-9 w-9 items-center justify-center rounded-full bg-white border border-slate-200 text-slate-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-200">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            </a>
            <h1 class="text-lg font-extrabold tracking-tight text-slate-900 dark:text-white">Daftarkan Siswa</h1>
        </div>
        <a href="<?= base_url('verifikator/siswa/create?view=desktop') ?>" onclick="try{sessionStorage.setItem('verifikator_force_desktop','1')}catch(e){}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">Desktop</a>
    </div>

    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="rounded-2xl border border-red-200 bg-red-50 p-3.5 text-xs text-red-700 dark:border-red-900/50 dark:bg-red-950/40 dark:text-red-300">
            <p class="font-bold mb-1">Periksa kembali data:</p>
            <ul class="list-disc list-inside space-y-0.5">
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Form Registrasi Akun Siswa -->
    <form action="<?= base_url('verifikator/siswa/store') ?>" method="post" class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80 space-y-3.5">
        <?= csrf_field() ?>

        <div class="fl-field fl-field--no-icon">
            <input type="text" name="nisn" id="nisn" required value="<?= old('nisn') ?>" maxlength="10" minlength="10" pattern="[0-9]{10}" inputmode="numeric" autocomplete="off"
                oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="font-mono" placeholder="contoh: 0071234567">
            <label for="nisn">NISN (10 Digit) <span class="text-red-500">*</span></label>
        </div>

        <div class="fl-field fl-field--no-icon">
            <input type="text" name="nama_lengkap" id="nama_lengkap" required minlength="3" value="<?= old('nama_lengkap') ?>" autocomplete="off" placeholder="contoh: Budi Santoso">
            <label for="nama_lengkap">Nama Lengkap <span class="text-red-500">*</span></label>
        </div>

        <div class="fl-field fl-field--no-icon">
            <input type="email" name="email" id="email" required value="<?= old('email') ?>" autocomplete="off" placeholder="contoh: budi@email.com">
            <label for="email">Email Aktif <span class="text-red-500">*</span></label>
        </div>

        <div class="fl-field fl-field--no-icon">
            <input type="tel" name="no_hp" id="no_hp" required maxlength="16" inputmode="numeric" value="<?= old('no_hp') ?>" autocomplete="off"
                oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="font-mono" placeholder="contoh: 081234567890">
            <label for="no_hp">No. WhatsApp / HP <span class="text-red-500">*</span></label>
        </div>

        <div class="grid grid-cols-2 gap-2.5">
            <div class="fl-field fl-field--no-icon">
                <input type="password" name="password" id="password" required minlength="6" autocomplete="new-password" placeholder="min. 6 karakter">
                <label for="password">Password <span class="text-red-500">*</span></label>
            </div>
            <div class="fl-field fl-field--no-icon">
                <input type="password" name="confirm_password" id="confirm_password" required minlength="6" autocomplete="new-password" placeholder="ulangi password">
                <label for="confirm_password">Konfirmasi <span class="text-red-500">*</span></label>
            </div>
        </div>

        <button type="submit" style="background-color:#5B5FEF;" class="w-full h-11 rounded-xl text-xs font-bold text-white shadow-sm active:scale-[0.99] transition-transform">
            Daftarkan Akun Siswa
        </button>
    </form>

    <!-- Riwayat Pendaftaran Terbaru -->
    <div>
        <h2 class="text-sm font-bold text-slate-900 dark:text-white mb-2.5">Riwayat Registrasi Offline</h2>
        <div class="space-y-2.5">
            <?php if (!empty($siswaList)) : ?>
                <?php foreach ($siswaList as $s) : ?>
                    <div class="rounded-2xl bg-white p-3.5 border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="truncate text-xs font-bold text-slate-900 dark:text-white"><?= esc($s['nama_lengkap'] ?? '-') ?></p>
                            <p class="truncate text-[11px] text-slate-500 dark:text-gray-400 font-mono">
                                <?= esc($s['no_pendaftaran']) ?> • <?= esc($s['kelengkapan'] ?? 0) ?>%
                            </p>
                        </div>
                        <a href="<?= base_url('verifikator/siswa/biodata/' . $s['id_siswa']) ?>" class="shrink-0 rounded-lg bg-indigo-50 px-3 py-1.5 text-[11px] font-bold text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-300">
                            Isi Biodata
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p class="text-xs text-slate-400 text-center py-4">Belum ada siswa yang didaftarkan.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
