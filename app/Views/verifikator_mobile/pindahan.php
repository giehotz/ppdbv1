<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Siswa Pindahan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$rows = $siswa ?? [];
$currentTab = $currentTab ?? 'all';
$tabBase = base_url('verifikator/mobile/pindahan') . '?th_pelajaran=' . urlencode($selectedTh ?? '') . '&search=' . urlencode($search ?? '');
?>

<header class="sticky top-0 z-30 bg-gradient-to-r from-[#4F46E5] via-[#5B5FEF] to-[#7C3AED] text-white px-4 py-3 shadow-md">
    <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-2.5 min-w-0">
            <a href="<?= base_url('verifikator/mobile') ?>" aria-label="Kembali ke Beranda"
               class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 border border-white/20 text-white active:scale-95 transition">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div class="min-w-0">
                <h1 class="text-sm font-extrabold text-white truncate">Siswa Pindahan</h1>
                <p class="text-[11px] text-indigo-100">TP <?= esc($selectedTh ?: $activeTh ?: '-') ?></p>
            </div>
        </div>
        <a href="<?= base_url('verifikator/mobile/pindahan/create') ?>"
           class="inline-flex shrink-0 items-center gap-1 rounded-xl bg-white text-[#4F46E5] px-3 py-2 text-xs font-extrabold shadow-sm active:scale-95 transition">
            <span class="material-symbols-outlined text-[16px]">person_add</span>
            <span>Daftar</span>
        </a>
    </div>
</header>

<div class="px-4 pt-4 space-y-3.5">
    <form method="get" action="<?= base_url('verifikator/mobile/pindahan') ?>" class="flex gap-2">
        <input type="hidden" name="tab" value="<?= esc($currentTab) ?>">
        <div class="relative flex-1">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
            <input type="text" name="search" value="<?= esc($search ?? '') ?>" placeholder="Cari nama, NISN, sekolah..."
                   class="w-full rounded-xl bg-white border border-slate-200 pl-9 pr-3 py-2.5 text-xs text-slate-800 placeholder:text-slate-400 focus:border-[#5B5FEF] focus:outline-none dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100">
        </div>
        <select name="th_pelajaran" onchange="this.form.submit()" class="rounded-xl bg-white border border-slate-200 px-2.5 py-2.5 text-xs font-semibold text-slate-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-200">
            <?php foreach (($tahunList ?? []) as $t): ?>
                <option value="<?= esc($t['tahun_pelajaran']) ?>" <?= (($selectedTh ?? $activeTh) === $t['tahun_pelajaran']) ? 'selected' : '' ?>><?= esc($t['tahun_pelajaran']) ?></option>
            <?php endforeach; ?>
            <option value="all" <?= (($selectedTh ?? '') === 'all') ? 'selected' : '' ?>>Semua</option>
        </select>
    </form>

    <!-- Status Tabs -->
    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar">
        <?php
        $tabs = ['all' => 'Semua', 'Menunggu' => 'Menunggu', 'Terverifikasi' => 'Terverifikasi', 'Ditolak' => 'Ditolak'];
        foreach ($tabs as $key => $label):
            $active = $currentTab === $key;
        ?>
            <a href="<?= $tabBase . '&tab=' . urlencode($key) ?>"
               class="shrink-0 rounded-full px-3 py-1.5 text-[11px] font-bold transition <?= $active ? 'bg-[#5B5FEF] text-white' : 'bg-white text-slate-600 border border-slate-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700' ?>">
                <?= esc($label) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="space-y-2.5">
        <?php if (empty($rows)): ?>
            <div class="rounded-2xl bg-white p-8 text-center border border-slate-100 dark:bg-gray-800 dark:border-gray-700">
                <span class="material-symbols-outlined text-4xl text-slate-300 dark:text-gray-600">transfer_within_a_station</span>
                <p class="mt-2 text-xs font-semibold text-slate-500">Belum ada data siswa pindahan.</p>
            </div>
        <?php else: ?>
            <?php foreach ($rows as $s):
                $idP = $s['id_pindahan'];
                $pct = (int) ($s['kelengkapan'] ?? 0);
                $st  = $s['status_verifikasi'] ?? 'Menunggu';
                $badge = match ($st) {
                    'Terverifikasi' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
                    'Ditolak'       => 'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-300',
                    default         => 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
                };
            ?>
                <a href="<?= base_url('verifikator/mobile/pindahan/detail/' . $idP) ?>" class="block rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 active:scale-[0.99] transition-transform">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-900 dark:text-white"><?= esc($s['nama_lengkap']) ?></p>
                            <p class="truncate text-[11px] font-mono text-slate-500 dark:text-gray-400">
                                <?= esc($s['no_pendaftaran']) ?> &bull; <?= esc($s['jenjang_sekolah_asal'] ?? '-') ?>
                            </p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-bold <?= $badge ?>"><?= esc($st ?: 'Menunggu') ?></span>
                    </div>
                    <div class="mt-3 flex items-center gap-3">
                        <div class="h-1.5 flex-1 rounded-full bg-slate-100 dark:bg-gray-700 overflow-hidden">
                            <div class="h-full rounded-full <?= $pct >= 100 ? 'bg-emerald-500' : 'bg-[#5B5FEF]' ?>" style="width: <?= $pct ?>%"></div>
                        </div>
                        <span class="text-xs font-bold font-mono <?= $pct >= 100 ? 'text-emerald-600' : 'text-[#5B5FEF]' ?>"><?= $pct ?>%</span>
                    </div>
                </a>
            <?php endforeach; ?>

            <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
                <div class="pt-2 flex justify-center"><?= $pager->links() ?></div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
