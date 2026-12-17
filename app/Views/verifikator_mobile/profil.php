<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Profil &amp; Menu<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$nama = session()->get('nama_lengkap') ?: session()->get('username') ?: 'Verifikator';
$email = session()->get('email') ?: 'verifikator@ppdb.local';
$inisial = mb_strtoupper(mb_substr(trim($nama), 0, 1));
?>

<!-- Dark Header (Sesuai Referensi Gambar) -->
<div style="background-color:#0F172A;" class="px-5 pt-7 pb-6 text-white rounded-b-3xl shadow-md">
    <div class="flex items-center justify-between mb-4">
        <div class="relative">
            <div style="background-color:#5B5FEF;" class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-full text-xl font-extrabold text-white shadow-lg ring-2 ring-white/25">
                <?php if (!empty($avatarUrl)) : ?>
                    <img src="<?= $avatarUrl ?>" alt="<?= esc($nama) ?>" class="h-full w-full object-cover">
                <?php else : ?>
                    <?= esc($inisial) ?>
                <?php endif; ?>
            </div>
            <form action="<?= base_url('verifikator/profile/updateFoto') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <label class="absolute -bottom-1 -right-1 flex h-6 w-6 items-center justify-center rounded-full bg-white text-[#4F46E5] shadow cursor-pointer active:scale-95 transition" title="Ganti Foto Profil">
                    <span class="material-symbols-outlined text-[14px]">photo_camera</span>
                    <input type="file" name="foto" accept="image/png,image/jpeg,image/jpg,image/webp" class="hidden" onchange="this.form.submit()">
                </label>
            </form>
        </div>
        <a href="<?= base_url('verifikator/profile?view=desktop') ?>" onclick="try{sessionStorage.setItem('verifikator_force_desktop','1')}catch(e){}" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20" title="Pengaturan Profil (Desktop)">
            <span class="material-symbols-outlined text-[20px]">settings</span>
        </a>
    </div>
    <h1 class="text-lg font-bold leading-tight"><?= esc($nama) ?></h1>
    <p class="text-xs text-slate-400 mt-0.5"><?= esc($email) ?> • TA <?= esc($activeYear ?: '-') ?></p>

    <div style="background-color:#1E293B;" class="mt-5 grid grid-cols-3 gap-2 rounded-2xl p-3 text-center">
        <div>
            <p class="text-base font-extrabold text-white"><?= number_format($menunggu) ?></p>
            <p class="text-[11px] text-slate-400">Menunggu</p>
        </div>
        <div class="border-x border-slate-700">
            <p class="text-base font-extrabold text-white"><?= number_format($terverifikasi) ?></p>
            <p class="text-[11px] text-slate-400">Terverifikasi</p>
        </div>
        <div>
            <p class="text-base font-extrabold text-white"><?= number_format($pendingUnlockCount) ?></p>
            <p class="text-[11px] text-slate-400">Buka Kunci</p>
        </div>
    </div>
</div>

<!-- Menu List -->
<div class="px-5 pt-5 space-y-2.5">
    <a href="<?= base_url('verifikator/mobile/unlockrequest') ?>" class="flex items-center justify-between rounded-2xl bg-white px-4 py-3.5 border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-amber-500 text-[20px]">lock_open</span>
            <span class="text-xs font-bold text-slate-800 dark:text-gray-100">Antrean Buka Kunci</span>
        </div>
        <div class="flex items-center gap-2">
            <?php if (!empty($pendingUnlockCount)) : ?>
                <span class="rounded-full bg-red-500 px-2 py-0.5 text-[10px] font-bold text-white"><?= (int) $pendingUnlockCount ?></span>
            <?php endif; ?>
            <span class="material-symbols-outlined text-slate-400 text-lg">chevron_right</span>
        </div>
    </a>

    <a href="<?= base_url('verifikator/mobile/pindahan') ?>" class="flex items-center justify-between rounded-2xl bg-white px-4 py-3.5 border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-blue-500 text-[20px]">transfer_within_a_station</span>
            <span class="text-xs font-bold text-slate-800 dark:text-gray-100">Siswa Pindahan</span>
        </div>
        <span class="material-symbols-outlined text-slate-400 text-lg">chevron_right</span>
    </a>

    <a href="<?= base_url('verifikator/mobile/pembiayaan') ?>" class="flex items-center justify-between rounded-2xl bg-white px-4 py-3.5 border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-emerald-500 text-[20px]">payments</span>
            <span class="text-xs font-bold text-slate-800 dark:text-gray-100">Pembiayaan Siswa</span>
        </div>
        <span class="material-symbols-outlined text-slate-400 text-lg">chevron_right</span>
    </a>

    <a href="<?= base_url('verifikator/mobile/pesan') ?>" class="flex items-center justify-between rounded-2xl bg-white px-4 py-3.5 border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-purple-500 text-[20px]">mail</span>
            <span class="text-xs font-bold text-slate-800 dark:text-gray-100">Pesan Pribadi</span>
        </div>
        <span class="material-symbols-outlined text-slate-400 text-lg">chevron_right</span>
    </a>

    <!-- Dark Mode Toggle -->
    <button type="button" @click="darkMode = !darkMode" class="w-full flex items-center justify-between rounded-2xl bg-white px-4 py-3.5 border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-slate-600 dark:text-amber-400 text-[20px]" x-text="darkMode ? 'light_mode' : 'dark_mode'"></span>
            <span class="text-xs font-bold text-slate-800 dark:text-gray-100">Tampilan Gelap (Dark Mode)</span>
        </div>
        <span class="text-xs font-semibold text-slate-400" x-text="darkMode ? 'Aktif' : 'Nonaktif'"></span>
    </button>

    <!-- Switch to Desktop -->
    <a href="<?= base_url('verifikator/dashboard?view=desktop') ?>" onclick="try{sessionStorage.setItem('verifikator_force_desktop','1')}catch(e){}" class="flex items-center justify-between rounded-2xl bg-indigo-50 px-4 py-3.5 border border-indigo-100 dark:bg-indigo-500/15 dark:border-indigo-500/30">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-[#5B5FEF] dark:text-indigo-300 text-[20px]">desktop_windows</span>
            <span class="text-xs font-bold text-[#5B5FEF] dark:text-indigo-300">Beralih ke Versi Desktop</span>
        </div>
        <span class="material-symbols-outlined text-[#5B5FEF] dark:text-indigo-300 text-lg">open_in_new</span>
    </a>

    <!-- Logout -->
    <a href="<?= base_url('logout') ?>" class="mt-2 flex items-center justify-center gap-2 rounded-2xl bg-white px-4 py-3.5 border border-red-200 text-xs font-bold text-red-600 dark:bg-gray-800 dark:border-red-900/50 dark:text-red-400">
        <span class="material-symbols-outlined text-[18px]">logout</span>
        <span>Keluar (Logout)</span>
    </a>
</div>
<?= $this->endSection() ?>
