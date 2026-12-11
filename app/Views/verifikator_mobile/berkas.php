<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Antrean Berkas<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="px-5 pt-5 space-y-4">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">Antrean Berkas</h1>
        <a href="<?= base_url('verifikator/berkas') ?>" class="text-xs font-semibold text-[#5B5FEF]">Bulk / Desktop</a>
    </div>

    <!-- Search Bar -->
    <form method="get" action="<?= base_url('verifikator/mobile/berkas') ?>" class="relative">
        <?php if (!empty($statusFilter) && $statusFilter !== 'semua') : ?>
            <input type="hidden" name="status" value="<?= esc($statusFilter) ?>">
        <?php endif; ?>
        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
        <input type="text" name="search" value="<?= esc($search ?? '') ?>" placeholder="Cari nama atau no. pendaftaran..."
            class="w-full rounded-xl bg-white border border-slate-200 pl-10 pr-4 py-2.5 text-xs text-slate-800 placeholder:text-slate-400 focus:border-[#5B5FEF] focus:outline-none dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100">
    </form>

    <!-- Filter Status Pills -->
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
        <?php
        $filters = [
            'semua'    => 'Semua',
            'menunggu' => 'Menunggu',
            'valid'    => 'Valid',
            'ditolak'  => 'Ditolak',
        ];
        foreach ($filters as $key => $label) :
            $isActive = ($statusFilter ?? 'semua') === $key;
            $url = base_url('verifikator/mobile/berkas?status=' . $key . ($search ? '&search=' . urlencode($search) : ''));
        ?>
            <a href="<?= $url ?>" <?= $isActive ? 'style="background-color:#5B5FEF;color:#ffffff;"' : '' ?> class="shrink-0 rounded-full px-4 py-1.5 text-xs font-semibold transition-colors <?= $isActive ? '' : 'bg-white border border-slate-200 text-slate-600 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300' ?>">
                <?= esc($label) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Queue Cards -->
    <div class="space-y-3">
        <?php if (!empty($students)) : ?>
            <?php foreach ($students as $student) :
                $berkasList = $student['berkas_list'] ?? [];
                $pendingIds = [];
                $names = [];
                foreach ($berkasList as $b) {
                    $names[] = $b['nama_berkas'] ?? 'Dokumen';
                    if (strtolower((string) ($b['status_verifikasi'] ?? 'menunggu')) === 'menunggu') {
                        $pendingIds[] = $b['id_berkas'];
                    }
                }
                $pendingCount = count($pendingIds);
            ?>
                <div class="rounded-2xl bg-white p-4 shadow-[0_3px_14px_rgba(15,23,42,0.04)] border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h2 class="truncate text-sm font-bold text-slate-900 dark:text-white"><?= esc($student['nama_lengkap']) ?></h2>
                            <p class="mt-0.5 truncate text-xs text-slate-500 dark:text-gray-400">
                                <?= esc(implode(', ', array_slice($names, 0, 3))) ?> (<?= count($berkasList) ?> berkas)
                            </p>
                        </div>
                        <?php if ($pendingCount > 0) : ?>
                            <span class="shrink-0 rounded-lg bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">
                                <?= $pendingCount ?> Menunggu
                            </span>
                        <?php else : ?>
                            <span class="shrink-0 rounded-lg bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400">
                                Selesai
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Individual Files Quick Toggle -->
                    <div class="space-y-1.5 border-t border-slate-100 dark:border-gray-700/80 pt-2.5">
                        <?php foreach ($berkasList as $b) :
                            $st = strtolower((string) ($b['status_verifikasi'] ?? 'menunggu'));
                            $stColor = match ($st) {
                                'valid', 'terverifikasi', 'diterima' => 'text-emerald-600 dark:text-emerald-400',
                                'ditolak' => 'text-red-600 dark:text-red-400',
                                default => 'text-amber-600 dark:text-amber-400',
                            };
                        ?>
                            <div class="flex items-center justify-between text-xs py-1">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="truncate font-medium text-slate-700 dark:text-gray-200"><?= esc($b['nama_berkas'] ?? 'Dokumen') ?></span>
                                    <span class="text-[10px] font-bold uppercase <?= $stColor ?>"><?= esc($b['status_verifikasi'] ?: 'Menunggu') ?></span>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <form method="post" action="<?= base_url('verifikator/berkas/updateStatus/' . $b['id_berkas']) ?>" class="inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="status" value="Valid">
                                        <button type="submit" class="rounded-lg bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-500/15 dark:text-emerald-400">
                                            Valid
                                        </button>
                                    </form>
                                    <form method="post" action="<?= base_url('verifikator/berkas/updateStatus/' . $b['id_berkas']) ?>" class="inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="status" value="Ditolak">
                                        <button type="submit" class="rounded-lg bg-red-50 px-2.5 py-1 text-[11px] font-bold text-red-700 hover:bg-red-100 dark:bg-red-500/15 dark:text-red-400">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <a href="<?= base_url('verifikator/siswa/detail/' . $student['id_siswa']) ?>" class="block w-full rounded-xl bg-indigo-50 py-2 text-center text-xs font-bold text-[#5B5FEF] dark:bg-indigo-500/15 dark:text-indigo-300">
                        Lihat Detail Siswa
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <div class="rounded-2xl bg-white p-8 text-center border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80">
                <span class="material-symbols-outlined text-4xl text-slate-300 dark:text-gray-600">folder_off</span>
                <p class="mt-2 text-xs font-semibold text-slate-500 dark:text-gray-400">Tidak ada antrean berkas ditemukan</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
