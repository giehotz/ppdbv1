<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Antrean Buka Kunci<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="px-5 pt-5 space-y-4">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <a href="<?= base_url('verifikator/mobile') ?>" class="flex h-9 w-9 items-center justify-center rounded-full bg-white border border-slate-200 text-slate-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-200">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            </a>
            <h1 class="text-lg font-extrabold tracking-tight text-slate-900 dark:text-white">Antrean Buka Kunci</h1>
        </div>
        <a href="<?= base_url('verifikator/unlockrequest?view=desktop') ?>" onclick="try{sessionStorage.setItem('verifikator_force_desktop','1')}catch(e){}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">Desktop</a>
    </div>

    <div class="space-y-3">
        <?php if (!empty($requests)) : ?>
            <?php foreach ($requests as $r) :
                $inisial = mb_strtoupper(mb_substr(trim((string) $r['nama_lengkap']), 0, 1)) ?: 'S';
            ?>
                <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-indigo-600 font-bold text-sm dark:bg-indigo-500/15 dark:text-indigo-300">
                                <?= esc($inisial) ?>
                            </div>
                            <div class="min-w-0">
                                <h2 class="truncate text-sm font-bold text-slate-900 dark:text-white"><?= esc($r['nama_lengkap']) ?></h2>
                                <p class="truncate text-[11px] font-mono text-slate-500 dark:text-gray-400"><?= esc($r['no_pendaftaran']) ?></p>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-[11px] font-bold text-slate-700 dark:text-gray-200"><?= date('d M Y', strtotime($r['created_at'])) ?></p>
                            <p class="text-[10px] text-slate-400"><?= date('H:i', strtotime($r['created_at'])) ?> WIB</p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-3 text-xs italic text-amber-900 dark:border-amber-900/50 dark:bg-amber-950/40 dark:text-amber-200 leading-relaxed">
                        "<?= esc($r['alasan']) ?>"
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <form action="<?= base_url('verifikator/unlockrequest/approve/' . $r['id_request']) ?>" method="post" onsubmit="return confirm('Apakah Anda yakin menyetujui dan MEMBUKA KEMBALI form siswa ini?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-xl bg-emerald-600 py-2.5 text-xs font-bold text-white hover:bg-emerald-700">
                                <span class="material-symbols-outlined text-sm">check</span>
                                <span>Terima &amp; Buka</span>
                            </button>
                        </form>

                        <form action="<?= base_url('verifikator/unlockrequest/reject/' . $r['id_request']) ?>" method="post" onsubmit="return confirm('Tolak permohonan ini? (Data siswa akan tetap TERKUNCI FINAL)');">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-xl bg-red-500 py-2.5 text-xs font-bold text-white hover:bg-red-600">
                                <span class="material-symbols-outlined text-sm">close</span>
                                <span>Tolak</span>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <div class="rounded-2xl bg-white p-8 text-center border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80">
                <span class="material-symbols-outlined text-4xl text-emerald-500/70">task_alt</span>
                <p class="mt-2 text-xs font-bold text-slate-700 dark:text-gray-200">Tidak ada antrean permohonan buka kunci.</p>
                <p class="mt-0.5 text-[11px] text-slate-400">Semua data pendaftaran siswa dalam kondisi aman.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
