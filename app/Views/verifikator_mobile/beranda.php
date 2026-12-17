<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Beranda<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$total = max($total_pendaftar, 1);
$diproses = $terverifikasi + $ditolak;
$verifikasiProgress = min(100, (int) round(($diproses / $total) * 100));
$circumference = 2 * M_PI * 34; // r = 34
$dashOffset = $circumference * (1 - ($verifikasiProgress / 100));
$nama = session()->get('nama_lengkap') ?: session()->get('username') ?: 'Verifikator';
$inisial = mb_strtoupper(mb_substr(trim($nama), 0, 1));
?>

<!-- Vibrant Indigo Hero Header -->
<div class="relative overflow-hidden rounded-b-[2rem] bg-gradient-to-br from-[#4F46E5] via-[#5B5FEF] to-[#7C3AED] px-5 pt-5 pb-14 text-white shadow-lg">
    <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>
    <div class="pointer-events-none absolute -left-8 bottom-0 h-28 w-28 rounded-full bg-indigo-300/15 blur-xl"></div>

    <div class="relative flex items-center justify-between">
        <div>
            <p class="text-xs font-medium text-indigo-100">Selamat Datang,</p>
            <h1 class="text-xl font-extrabold tracking-tight text-white"><?= esc($nama) ?> 👋</h1>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="<?= base_url('verifikator/mobile/unlockrequest') ?>" class="relative flex h-10 w-10 items-center justify-center rounded-full bg-white/15 backdrop-blur-xs border border-white/25 text-white shadow-xs active:scale-95 transition" title="Antrean Buka Kunci">
                <span class="material-symbols-outlined text-[20px]">notifications</span>
                <?php if (!empty($pendingUnlockCount)) : ?>
                    <span class="absolute top-2 right-2 h-2 w-2 rounded-full bg-rose-400 ring-2 ring-indigo-600"></span>
                <?php endif; ?>
            </a>
            <a href="<?= base_url('verifikator/mobile/profil') ?>" class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-full bg-white text-[#4F46E5] font-extrabold text-sm shadow-md ring-2 ring-white/40 active:scale-95 transition">
                <?php if (!empty($avatarUrl)) : ?>
                    <img src="<?= $avatarUrl ?>" alt="<?= esc($nama) ?>" class="h-full w-full object-cover">
                <?php else : ?>
                    <?= esc($inisial) ?>
                <?php endif; ?>
            </a>
        </div>
    </div>
</div>

<div class="px-4 -mt-9 relative z-10 space-y-5">
    <!-- Progress Donut Card -->
    <a href="<?= base_url('verifikator/mobile/berkas') ?>" class="block rounded-2xl bg-white p-4 shadow-[0_8px_24px_rgba(79,70,229,0.10)] border border-indigo-100 dark:bg-gray-800 dark:border-indigo-500/30 active:scale-[0.99] transition-transform">
        <div class="flex items-center gap-4">
            <div class="relative h-20 w-20 shrink-0 flex items-center justify-center rounded-2xl bg-indigo-50/70 dark:bg-indigo-500/10">
                <svg class="h-18 w-18 -rotate-90" viewBox="0 0 80 80">
                    <circle cx="40" cy="40" r="34" fill="none" stroke="currentColor" stroke-width="7" class="text-indigo-100 dark:text-gray-700" />
                    <circle cx="40" cy="40" r="34" fill="none" stroke="#5B5FEF" stroke-width="7" stroke-linecap="round"
                        stroke-dasharray="<?= number_format($circumference, 2, '.', '') ?>"
                        stroke-dashoffset="<?= number_format($dashOffset, 2, '.', '') ?>" />
                </svg>
                <span class="absolute text-base font-extrabold text-[#4F46E5] dark:text-indigo-300"><?= $verifikasiProgress ?>%</span>
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Progress Verifikasi</h2>
                    <span class="material-symbols-outlined text-indigo-400 text-lg">chevron_right</span>
                </div>
                <p class="mt-1 text-xs text-slate-500 dark:text-gray-400">
                    <?= number_format($diproses) ?> dari <?= number_format($total_pendaftar) ?> pendaftar diproses
                </p>
                <span class="mt-2 inline-flex items-center gap-1 rounded-full bg-indigo-100/80 px-2.5 py-0.5 text-[11px] font-bold text-[#4F46E5] dark:bg-indigo-500/20 dark:text-indigo-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    TA <?= esc($activeYear ?: '-') ?> • Aktif
                </span>
            </div>
        </div>
    </a>

    <!-- 2x2 Stat Grid -->
    <div class="grid grid-cols-2 gap-3">
        <div class="rounded-2xl bg-gradient-to-br from-white to-blue-50/80 p-3.5 shadow-[0_4px_14px_rgba(37,99,235,0.06)] border border-blue-200/70 dark:from-gray-800 dark:to-blue-950/30 dark:border-blue-500/25">
            <div class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-100/80 text-blue-600 ring-1 ring-blue-300/80 shadow-xs dark:bg-blue-500/20 dark:text-blue-400 dark:ring-blue-500/40">
                    <span class="material-symbols-outlined text-[20px]">groups</span>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-blue-900/70 dark:text-gray-400">Total Pendaftar</p>
                    <p class="text-lg font-extrabold text-slate-900 dark:text-white leading-tight"><?= number_format($total_pendaftar) ?></p>
                </div>
            </div>
            <p class="mt-2.5 text-[10px] font-medium text-blue-700/70 dark:text-gray-400">Semua jalur masuk</p>
        </div>

        <a href="<?= base_url('verifikator/mobile/berkas?status=menunggu') ?>" class="rounded-2xl bg-gradient-to-br from-white to-amber-50/90 p-3.5 shadow-[0_4px_14px_rgba(245,158,11,0.08)] border border-amber-200/70 dark:from-gray-800 dark:to-amber-950/30 dark:border-amber-500/25 active:scale-[0.98] transition-transform">
            <div class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100/90 text-amber-600 ring-1 ring-amber-300/80 shadow-xs dark:bg-amber-500/20 dark:text-amber-400 dark:ring-amber-500/40">
                    <span class="material-symbols-outlined text-[20px]">hourglass_top</span>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-amber-900/70 dark:text-gray-400">Menunggu</p>
                    <p class="text-lg font-extrabold text-amber-600 dark:text-amber-400 leading-tight"><?= number_format($menunggu_verifikasi) ?></p>
                </div>
            </div>
            <p class="mt-2.5 text-[10px] font-medium text-amber-700/70 dark:text-gray-400">Perlu review berkas</p>
        </a>

        <a href="<?= base_url('verifikator/mobile/berkas?status=valid') ?>" class="rounded-2xl bg-gradient-to-br from-white to-emerald-50/90 p-3.5 shadow-[0_4px_14px_rgba(16,185,129,0.08)] border border-emerald-200/70 dark:from-gray-800 dark:to-emerald-950/30 dark:border-emerald-500/25 active:scale-[0.98] transition-transform">
            <div class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100/90 text-emerald-600 ring-1 ring-emerald-300/80 shadow-xs dark:bg-emerald-500/20 dark:text-emerald-400 dark:ring-emerald-500/40">
                    <span class="material-symbols-outlined text-[20px]">task_alt</span>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-emerald-900/70 dark:text-gray-400">Terverifikasi</p>
                    <p class="text-lg font-extrabold text-emerald-600 dark:text-emerald-400 leading-tight"><?= number_format($terverifikasi) ?></p>
                </div>
            </div>
            <p class="mt-2.5 text-[10px] font-medium text-emerald-700/70 dark:text-gray-400"><?= round(($terverifikasi / $total) * 100) ?>% berkas valid</p>
        </a>

        <a href="<?= base_url('verifikator/mobile/berkas?status=ditolak') ?>" class="rounded-2xl bg-gradient-to-br from-white to-rose-50/90 p-3.5 shadow-[0_4px_14px_rgba(244,63,94,0.08)] border border-rose-200/70 dark:from-gray-800 dark:to-rose-950/30 dark:border-rose-500/25 active:scale-[0.98] transition-transform">
            <div class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-100/90 text-rose-600 ring-1 ring-rose-300/80 shadow-xs dark:bg-rose-500/20 dark:text-rose-400 dark:ring-rose-500/40">
                    <span class="material-symbols-outlined text-[20px]">cancel</span>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-rose-900/70 dark:text-gray-400">Ditolak</p>
                    <p class="text-lg font-extrabold text-rose-600 dark:text-rose-400 leading-tight"><?= number_format($ditolak) ?></p>
                </div>
            </div>
            <p class="mt-2.5 text-[10px] font-medium text-rose-700/70 dark:text-gray-400">Perlu perbaikan data</p>
        </a>
    </div>

    <!-- Quick Actions -->
    <div>
        <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Aksi Cepat</h3>
        <div class="grid grid-cols-4 gap-2.5">
            <a href="<?= base_url('verifikator/mobile/berkas') ?>" class="flex flex-col items-center justify-center rounded-2xl bg-white py-3 px-2 border border-indigo-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 active:scale-95 transition-transform">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-[#5B5FEF] ring-1 ring-indigo-200/80 shadow-xs dark:bg-indigo-500/15 dark:text-indigo-300 dark:ring-indigo-500/35 mb-1.5">
                    <span class="material-symbols-outlined text-[20px]">folder_managed</span>
                </div>
                <span class="text-[11px] font-semibold text-slate-700 dark:text-gray-200">Berkas</span>
            </a>

            <a href="<?= base_url('verifikator/mobile/unlockrequest') ?>" class="relative flex flex-col items-center justify-center rounded-2xl bg-white py-3 px-2 border border-amber-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 active:scale-95 transition-transform">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-200/80 shadow-xs dark:bg-amber-500/15 dark:text-amber-400 dark:ring-amber-500/35 mb-1.5">
                    <span class="material-symbols-outlined text-[20px]">lock_open</span>
                </div>
                <span class="text-[11px] font-semibold text-slate-700 dark:text-gray-200">Buka Kunci</span>
                <?php if (!empty($pendingUnlockCount)) : ?>
                    <span class="absolute top-1.5 right-1.5 rounded-full bg-rose-500 px-1.5 text-[9px] font-bold text-white shadow-xs"><?= (int) $pendingUnlockCount ?></span>
                <?php endif; ?>
            </a>

            <a href="<?= base_url('verifikator/mobile/pembiayaan') ?>" class="flex flex-col items-center justify-center rounded-2xl bg-white py-3 px-2 border border-emerald-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 active:scale-95 transition-transform">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200/80 shadow-xs dark:bg-emerald-500/15 dark:text-emerald-400 dark:ring-emerald-500/35 mb-1.5">
                    <span class="material-symbols-outlined text-[20px]">payments</span>
                </div>
                <span class="text-[11px] font-semibold text-slate-700 dark:text-gray-200">Bayar</span>
            </a>

            <a href="<?= base_url('verifikator/mobile/pesan') ?>" class="flex flex-col items-center justify-center rounded-2xl bg-white py-3 px-2 border border-purple-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 active:scale-95 transition-transform">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600 ring-1 ring-purple-200/80 shadow-xs dark:bg-purple-500/15 dark:text-purple-400 dark:ring-purple-500/35 mb-1.5">
                    <span class="material-symbols-outlined text-[20px]">mail</span>
                </div>
                <span class="text-[11px] font-semibold text-slate-700 dark:text-gray-200">Pesan</span>
            </a>
        </div>
    </div>

    <!-- Pendaftar Terbaru -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Pendaftar Terbaru</h3>
            <a href="<?= base_url('verifikator/mobile/siswa') ?>" class="text-xs font-semibold text-[#5B5FEF]">Lihat Semua</a>
        </div>

        <div class="space-y-2.5">
            <?php if (!empty($recentStudents)) : ?>
                <?php foreach ($recentStudents as $s) :
                    $init = mb_strtoupper(mb_substr(trim((string) $s['nama_lengkap']), 0, 1));
                    $st = strtolower((string) ($s['status_verifikasi'] ?? 'menunggu'));
                    $badgeClass = match ($st) {
                        'terverifikasi' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400',
                        'ditolak'       => 'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-400',
                        default         => 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400',
                    };
                    $badgeText = $s['status_verifikasi'] ?: 'Menunggu';
                ?>
                    <a href="<?= base_url('verifikator/mobile/siswa/detail/' . $s['id_siswa']) ?>" class="flex items-center justify-between rounded-2xl bg-white p-3.5 border border-slate-100 border-l-4 <?= $st === 'terverifikasi' ? 'border-l-emerald-500' : ($st === 'ditolak' ? 'border-l-rose-500' : 'border-l-amber-400') ?> shadow-xs dark:bg-gray-800 dark:border-gray-700/80 active:scale-[0.99] transition-transform">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-[#5B5FEF] ring-1 ring-indigo-200/80 font-bold text-sm dark:bg-indigo-500/15 dark:text-indigo-300 dark:ring-indigo-500/35">
                                <?= esc($init) ?>
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-xs font-bold text-slate-900 dark:text-white"><?= esc($s['nama_lengkap']) ?></p>
                                <p class="truncate text-[11px] text-slate-500 dark:text-gray-400">
                                    <?= esc($s['no_pendaftaran']) ?> • <?= esc($s['komp_ahli'] ?? '-') ?>
                                </p>
                            </div>
                        </div>
                        <span class="ml-2 shrink-0 rounded-lg px-2.5 py-1 text-[10px] font-bold <?= $badgeClass ?>">
                            <?= esc($badgeText) ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="rounded-2xl bg-white p-6 text-center border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80">
                    <span class="material-symbols-outlined text-3xl text-slate-300 dark:text-gray-600">inbox</span>
                    <p class="mt-1 text-xs font-medium text-slate-400">Belum ada pendaftar baru</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
