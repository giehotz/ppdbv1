<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Detail Pesan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="sticky top-0 z-30 bg-gradient-to-r from-[#4F46E5] via-[#5B5FEF] to-[#7C3AED] text-white px-4 py-3 shadow-md flex items-center gap-2.5">
    <a href="<?= base_url('verifikator/mobile/pesan') ?>" aria-label="Kembali ke Pesan"
       class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 border border-white/20 text-white active:scale-95 transition">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
    </a>
    <div class="min-w-0">
        <h1 class="text-sm font-extrabold text-white truncate"><?= esc($pesan['subjek']) ?></h1>
        <p class="text-[11px] text-indigo-100">Kepada: <?= esc($pesan['nama_penerima']) ?></p>
    </div>
</header>

<div class="px-4 pt-4 space-y-4">
    <div class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-3">
        <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100 dark:border-gray-700">
            <div class="flex items-center gap-2.5">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-50 text-[#5B5FEF] font-bold text-sm dark:bg-indigo-500/15 dark:text-indigo-300">
                    <?= esc(mb_strtoupper(mb_substr(trim((string) $pesan['nama_penerima']), 0, 1))) ?>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-900 dark:text-white"><?= esc($pesan['nama_penerima']) ?></p>
                    <p class="text-[11px] text-slate-400"><?= date('d M Y, H:i', strtotime($pesan['created_at'])) ?> WIB</p>
                </div>
            </div>
            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold <?= $pesan['status'] === 'read' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300' ?>">
                <?= $pesan['status'] === 'read' ? 'Dibaca' : 'Terkirim' ?>
            </span>
        </div>

        <div class="rounded-xl bg-slate-50 dark:bg-gray-900/50 p-3.5 text-xs text-slate-800 dark:text-gray-200 leading-relaxed whitespace-pre-wrap"><?= esc($pesan['isi_pesan']) ?></div>

        <div class="flex items-center gap-2 pt-2">
            <form method="post" action="<?= base_url('verifikator/pesan/delete/' . $pesan['id_pesan']) ?>" onsubmit="return confirm('Yakin ingin menghapus riwayat pesan ini?')" class="flex-1">
                <?= csrf_field() ?>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-xl border border-red-200 bg-red-50 py-2.5 text-xs font-bold text-red-600 dark:border-red-900/50 dark:bg-red-950/30 dark:text-red-400 cursor-pointer">
                    <span class="material-symbols-outlined text-base">delete</span>
                    <span>Hapus</span>
                </button>
            </form>
            <a href="<?= base_url('verifikator/mobile/pesan/create') ?>" style="background-color:#5B5FEF;" class="flex-1 inline-flex items-center justify-center gap-1 rounded-xl py-2.5 text-xs font-bold text-white">
                <span class="material-symbols-outlined text-base">send</span>
                <span>Kirim Lagi</span>
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
