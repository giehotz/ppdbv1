<?= $this->extend('layouts/verifikator') ?>

<?= $this->section('title') ?>Antrean Buka Kunci<?= $this->endSection() ?>
<?= $this->section('page_title') ?>
<span class="material-symbols-outlined text-brand-500 mr-1">lock_open</span> Antrean Permohonan Buka Kunci
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
    <div class="border-b border-gray-100 px-5 py-4 dark:border-gray-800 md:px-6">
        <h3 class="text-sm font-bold text-gray-900 dark:text-white">Daftar Permohonan Buka Kunci (Tertunda)</h3>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Siswa memohon perbaikan biodata dan meminta Verifikator membuka kembali formulir pendaftaran yang sudah difinalisasi.</p>
    </div>

    <!-- Mobile Card View -->
    <div class="md:hidden divide-y divide-gray-100 dark:divide-gray-800">
        <?php if (!empty($requests)) : ?>
            <?php foreach ($requests as $r) :
                $inisial = mb_substr(trim($r['nama_lengkap']), 0, 1);
            ?>
                <div class="p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="h-8 w-8 rounded-full bg-brand-50 dark:bg-brand-500/15 text-brand-600 dark:text-brand-400 flex items-center justify-center font-bold text-xs shrink-0">
                                <?= esc($inisial) ?>
                            </div>
                            <div class="min-w-0">
                                <span class="font-bold text-gray-900 dark:text-white block text-xs truncate"><?= esc($r['nama_lengkap']) ?></span>
                                <span class="inline-flex rounded-md bg-gray-100 dark:bg-gray-800 px-2 py-0.5 font-mono text-[10px] font-bold text-gray-700 dark:text-gray-300 mt-0.5">
                                    <?= esc($r['no_pendaftaran']) ?>
                                </span>
                            </div>
                        </div>
                        <div class="text-right shrink-0 text-[11px]">
                            <div class="font-bold text-gray-900 dark:text-gray-200"><?= date('d M Y', strtotime($r['created_at'])) ?></div>
                            <div class="text-[10px] text-gray-400"><?= date('H:i', strtotime($r['created_at'])) ?> WIB</div>
                        </div>
                    </div>
                    <div class="rounded-xl border border-amber-200 bg-amber-50/60 p-3 text-xs italic text-amber-900 dark:border-amber-900/50 dark:bg-amber-950/40 dark:text-amber-200 leading-relaxed">
                        "<?= esc($r['alasan']) ?>"
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <form action="<?= base_url('verifikator/unlockrequest/approve/' . $r['id_request']) ?>" method="post" data-confirm="Apakah Anda yakin menyetujui dan MEMBUKA KEMBALI form siswa ini?">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-xl bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-700">
                                <span class="material-symbols-outlined text-xs">check</span>
                                <span>Terima &amp; Buka</span>
                            </button>
                        </form>
                        <form action="<?= base_url('verifikator/unlockrequest/reject/' . $r['id_request']) ?>" method="post" data-confirm="Tolak permohonan ini? (Data siswa akan tetap TERKUNCI FINAL)">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-xl bg-red-500 px-3 py-2 text-xs font-bold text-white hover:bg-red-600">
                                <span class="material-symbols-outlined text-xs">close</span>
                                <span>Tolak</span>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <div class="py-12 px-5 text-center text-gray-400 dark:text-gray-500">
                <span class="material-symbols-outlined text-4xl text-emerald-500/60 mb-2 block">task_alt</span>
                <p class="text-xs font-bold text-gray-700 dark:text-gray-300">Tidak ada antrean permohonan buka kunci.</p>
                <p class="text-xs text-gray-400 mt-0.5">Semua data pendaftaran siswa dalam kondisi aman dan terverifikasi.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-gray-100 text-[11px] font-semibold uppercase tracking-wider text-gray-400 dark:border-gray-800 dark:text-gray-500 bg-gray-50/50 dark:bg-gray-800/30">
                    <th class="py-3.5 px-5">Waktu Pengajuan</th>
                    <th class="py-3.5 px-5">Identitas Siswa</th>
                    <th class="py-3.5 px-5 w-1/3">Alasan / Pesan Siswa</th>
                    <th class="py-3.5 px-5 text-center">Aksi (Eksekusi)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-xs dark:divide-gray-800">
                <?php if (!empty($requests)) : ?>
                    <?php foreach ($requests as $r) : 
                        $inisial = mb_substr(trim($r['nama_lengkap']), 0, 1);
                    ?>
                        <tr class="hover:bg-gray-50/50 transition-colors dark:hover:bg-white/[0.02]">
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <div class="font-bold text-gray-900 dark:text-gray-200"><?= date('d M Y', strtotime($r['created_at'])) ?></div>
                                <div class="text-[11px] text-gray-400 dark:text-gray-500"><?= date('H:i:s', strtotime($r['created_at'])) ?> WIB</div>
                            </td>
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-2.5">
                                    <div class="h-8 w-8 rounded-full bg-brand-50 dark:bg-brand-500/15 text-brand-600 dark:text-brand-400 flex items-center justify-center font-bold text-xs shrink-0">
                                        <?= esc($inisial) ?>
                                    </div>
                                    <div>
                                        <span class="font-bold text-gray-900 dark:text-white block"><?= esc($r['nama_lengkap']) ?></span>
                                        <span class="inline-flex rounded-md bg-gray-100 dark:bg-gray-800 px-2 py-0.5 font-mono text-[11px] font-bold text-gray-700 dark:text-gray-300 mt-0.5">
                                            <?= esc($r['no_pendaftaran']) ?>
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5">
                                <div class="rounded-xl border border-amber-200 bg-amber-50/60 p-3 text-xs italic text-amber-900 dark:border-amber-900/50 dark:bg-amber-950/40 dark:text-amber-200 leading-relaxed">
                                    "<?= esc($r['alasan']) ?>"
                                </div>
                            </td>
                            <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                <div class="inline-flex items-center justify-center gap-2">
                                    <form action="<?= base_url('verifikator/unlockrequest/approve/' . $r['id_request']) ?>" method="post" class="inline" data-confirm="Apakah Anda yakin menyetujui dan MEMBUKA KEMBALI form siswa ini?">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3.5 py-1.5 text-xs font-bold text-white shadow-theme-xs transition-colors hover:bg-emerald-700 active:scale-[0.98]">
                                            <span class="material-symbols-outlined text-xs">check</span>
                                            <span>Terima &amp; Buka</span>
                                        </button>
                                    </form>

                                    <form action="<?= base_url('verifikator/unlockrequest/reject/' . $r['id_request']) ?>" method="post" class="inline" data-confirm="Tolak permohonan ini? (Data siswa akan tetap TERKUNCI FINAL)">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-xl bg-red-500 px-3.5 py-1.5 text-xs font-bold text-white shadow-theme-xs transition-colors hover:bg-red-600 active:scale-[0.98]">
                                            <span class="material-symbols-outlined text-xs">close</span>
                                            <span>Tolak</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="4" class="py-12 px-5 text-center text-gray-400 dark:text-gray-500">
                            <span class="material-symbols-outlined text-4xl text-emerald-500/60 mb-2 block">task_alt</span>
                            <p class="text-xs font-bold text-gray-700 dark:text-gray-300">Tidak ada antrean permohonan buka kunci.</p>
                            <p class="text-xs text-gray-400 mt-0.5">Semua data pendaftaran siswa dalam kondisi aman dan terverifikasi.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
