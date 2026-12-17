<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Data Siswa<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="px-5 pt-5 space-y-4">
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">Data Siswa</h1>
        <a href="<?= base_url('verifikator/mobile/siswa/create') ?>" style="background-color:#5B5FEF;" class="inline-flex items-center gap-1 rounded-xl px-3 py-1.5 text-xs font-bold text-white">
            <span class="material-symbols-outlined text-sm">person_add</span>
            Tambah
        </a>
    </div>

    <!-- Search & Tahun Pelajaran -->
    <form method="get" action="<?= base_url('verifikator/mobile/siswa') ?>" class="flex gap-2">
        <div class="relative flex-1">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
            <input type="text" name="search" value="<?= esc($search ?? '') ?>" placeholder="Cari nama, NISN, no. daftar..."
                class="w-full rounded-xl bg-white border border-slate-200 pl-9 pr-3 py-2.5 text-xs text-slate-800 placeholder:text-slate-400 focus:border-[#5B5FEF] focus:outline-none dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100">
        </div>
        <select name="th_pelajaran" onchange="this.form.submit()" class="rounded-xl bg-white border border-slate-200 px-2.5 py-2.5 text-xs font-semibold text-slate-700 focus:border-[#5B5FEF] focus:outline-none dark:bg-gray-800 dark:border-gray-700 dark:text-gray-200">
            <?php foreach ($tahunList as $th) :
                $val = $th['tahun_pelajaran'] ?? $th['th_pelajaran'] ?? '';
                if ($val === '') continue;
            ?>
                <option value="<?= esc($val) ?>" <?= ($selectedTh ?? '') === $val ? 'selected' : '' ?>><?= esc($val) ?></option>
            <?php endforeach; ?>
        </select>
    </form>

    <!-- Student List -->
    <div class="space-y-3">
        <?php if (!empty($siswa)) : ?>
            <?php foreach ($siswa as $s) :
                $init = mb_strtoupper(mb_substr(trim((string) $s['nama_lengkap']), 0, 1));
                $pct = (int) ($s['kelengkapan'] ?? 0);
                $barColor = $pct >= 100 ? 'bg-emerald-500' : 'bg-[#5B5FEF]';
                $pctColor = $pct >= 100 ? 'text-emerald-600 dark:text-emerald-400' : 'text-[#5B5FEF]';
            ?>
                <a href="<?= base_url('verifikator/mobile/siswa/detail/' . $s['id_siswa']) ?>" class="block rounded-2xl bg-white p-4 shadow-[0_3px_12px_rgba(15,23,42,0.03)] border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80 active:scale-[0.99] transition-transform">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-[#5B5FEF] font-bold text-sm dark:bg-indigo-500/15 dark:text-indigo-300">
                            <?= esc($init) ?>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h2 class="truncate text-sm font-bold text-slate-900 dark:text-white"><?= esc($s['nama_lengkap']) ?></h2>
                            <p class="truncate text-xs text-slate-500 dark:text-gray-400">
                                <?= !empty($s['nisn']) ? 'NISN: ' . esc($s['nisn']) : esc($s['no_pendaftaran']) ?>
                                <?= !empty($s['komp_ahli']) ? ' • ' . esc($s['komp_ahli']) : '' ?>
                            </p>
                        </div>
                        <span class="material-symbols-outlined text-slate-400 text-lg">chevron_right</span>
                    </div>

                    <div class="mt-3 flex items-center gap-3">
                        <div class="h-1.5 flex-1 rounded-full bg-slate-100 dark:bg-gray-700 overflow-hidden">
                            <div class="h-full rounded-full <?= $barColor ?>" style="width: <?= $pct ?>%"></div>
                        </div>
                        <span class="text-xs font-bold <?= $pctColor ?>"><?= $pct ?>%</span>
                    </div>
                </a>
            <?php endforeach; ?>

            <?php if (isset($pager) && $pager->getPageCount() > 1) : ?>
                <div class="pt-2 flex justify-center">
                    <?= $pager->links() ?>
                </div>
            <?php endif; ?>
        <?php else : ?>
            <div class="rounded-2xl bg-white p-8 text-center border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80">
                <span class="material-symbols-outlined text-4xl text-slate-300 dark:text-gray-600">person_search</span>
                <p class="mt-2 text-xs font-semibold text-slate-500 dark:text-gray-400">Data siswa tidak ditemukan</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
