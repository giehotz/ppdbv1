<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Pesan Terkirim<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="sticky top-0 z-30 bg-gradient-to-r from-[#4F46E5] via-[#5B5FEF] to-[#7C3AED] text-white px-4 py-3 shadow-md">
    <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-2.5 min-w-0">
            <a href="<?= base_url('verifikator/mobile') ?>" aria-label="Kembali ke Beranda"
               class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 border border-white/20 text-white active:scale-95 transition">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div class="min-w-0">
                <h1 class="text-sm font-extrabold text-white truncate">Pesan Pribadi</h1>
                <p class="text-[11px] text-indigo-100"><?= count($pesan ?? []) ?> pesan terkirim</p>
            </div>
        </div>
        <a href="<?= base_url('verifikator/mobile/pesan/create') ?>"
           class="inline-flex shrink-0 items-center gap-1 rounded-xl bg-white text-[#4F46E5] px-3 py-2 text-xs font-extrabold shadow-sm active:scale-95 transition">
            <span class="material-symbols-outlined text-[16px]">edit</span>
            <span>Tulis</span>
        </a>
    </div>
</header>

<div class="px-4 pt-4 space-y-2.5">
    <?php if (empty($pesan)): ?>
        <div class="rounded-2xl bg-white p-8 text-center border border-slate-100 dark:bg-gray-800 dark:border-gray-700">
            <span class="material-symbols-outlined text-4xl text-slate-300 dark:text-gray-600">mark_email_unread</span>
            <p class="mt-2 text-xs font-semibold text-slate-500 dark:text-gray-400">Belum ada riwayat pesan terkirim.</p>
        </div>
    <?php else: ?>
        <?php foreach ($pesan as $p):
            $init = mb_strtoupper(mb_substr(trim((string) $p['nama_penerima']), 0, 1));
            $isRead = $p['status'] === 'read';
        ?>
            <div class="rounded-2xl bg-white p-3.5 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80">
                <a href="<?= base_url('verifikator/mobile/pesan/detail/' . $p['id_pesan']) ?>" class="block">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-[#5B5FEF] font-bold text-xs dark:bg-indigo-500/15 dark:text-indigo-300">
                                <?= esc($init) ?>
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-xs font-bold text-slate-900 dark:text-white"><?= esc($p['nama_penerima']) ?></p>
                                <p class="text-[10px] text-slate-400"><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold <?= $isRead ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300' ?>">
                            <?= $isRead ? 'Dibaca' : 'Terkirim' ?>
                        </span>
                    </div>
                    <p class="mt-2 text-xs font-bold text-slate-800 dark:text-gray-200 truncate"><?= esc($p['subjek']) ?></p>
                    <p class="mt-0.5 text-[11px] text-slate-500 dark:text-gray-400 line-clamp-2"><?= esc(strip_tags($p['isi_pesan'])) ?></p>
                </a>
                <div class="mt-2.5 pt-2 border-t border-slate-100 dark:border-gray-700 flex items-center justify-end gap-2">
                    <a href="<?= base_url('verifikator/mobile/pesan/detail/' . $p['id_pesan']) ?>" class="text-[11px] font-semibold text-[#5B5FEF]">Buka</a>
                    <form method="post" action="<?= base_url('verifikator/pesan/delete/' . $p['id_pesan']) ?>" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')" class="inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="text-[11px] font-semibold text-red-500 cursor-pointer">Hapus</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
