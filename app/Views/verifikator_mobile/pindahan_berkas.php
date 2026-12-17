<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Berkas Pindahan - <?= esc($siswa['nama_lengkap'] ?? '-') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$idPindahan = $siswa['id_pindahan'] ?? 0;
$nisnP      = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($siswa['nisn'] ?? ''));
$uploaded   = $uploadedBerkas ?? [];
$wajib      = $berkasWajib ?? ['sudah' => 0, 'total' => 0];
?>

<header class="sticky top-0 z-30 bg-gradient-to-r from-[#4F46E5] via-[#5B5FEF] to-[#7C3AED] text-white px-4 py-3 shadow-md">
    <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-2.5 min-w-0">
            <a href="<?= base_url('verifikator/mobile/pindahan/detail/' . $idPindahan) ?>" aria-label="Kembali ke Detail Pindahan"
               class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 border border-white/20 text-white active:scale-95 transition">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div class="min-w-0">
                <h1 class="text-sm font-extrabold text-white truncate">Berkas Pindahan</h1>
                <p class="text-[11px] text-indigo-100 truncate"><?= esc($siswa['nama_lengkap'] ?? '-') ?></p>
            </div>
        </div>
        <span class="shrink-0 rounded-full bg-white/20 border border-white/25 px-2.5 py-1 text-[10px] font-bold text-white">
            Wajib <?= (int) $wajib['sudah'] ?>/<?= (int) $wajib['total'] ?>
        </span>
    </div>
</header>

<div class="px-4 pt-4 space-y-3">
    <?php foreach ($requiredDocs as $jenis => $label):
        $item       = $uploaded[$jenis] ?? null;
        $isUploaded = !empty($item);
        $isWajib    = in_array($jenis, \App\Models\Pindahan\BerkasPindahanModel::JENIS_WAJIB, true);
    ?>
        <div class="rounded-2xl bg-white p-4 border <?= $isUploaded ? 'border-emerald-200 dark:border-emerald-500/20' : 'border-slate-100 dark:border-gray-700/80' ?> shadow-xs dark:bg-gray-800 space-y-3">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <h2 class="text-xs font-bold text-slate-900 dark:text-white truncate"><?= esc($label) ?></h2>
                        <?php if ($isWajib): ?><span class="text-[9px] font-bold text-red-500">WAJIB</span><?php endif; ?>
                    </div>
                    <p class="text-[11px] text-slate-500 dark:text-gray-400 mt-0.5 truncate">
                        <?= $isUploaded ? esc($item['nama_file']) . ' (' . round(($item['ukuran_file'] ?? 0) / 1024) . ' KB)' : 'Belum diunggah' ?>
                    </p>
                </div>

                <?php if ($isUploaded): ?>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <?php if (!empty($item['path_file'])): ?>
                            <a href="<?= base_url($item['path_file']) ?>" target="_blank" rel="noopener"
                               class="flex h-8 w-8 items-center justify-center rounded-xl border border-slate-200 text-slate-600 dark:border-gray-700 dark:text-gray-300" title="Lihat">
                                <span class="material-symbols-outlined text-base">visibility</span>
                            </a>
                        <?php endif; ?>
                        <form action="<?= base_url('verifikator/pindahan/berkasDelete/' . $item['id_berkas_pindahan']) ?>" method="post" onsubmit="return confirm('Hapus berkas ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-xl bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-400 cursor-pointer" title="Hapus">
                                <span class="material-symbols-outlined text-base">delete</span>
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

            <form action="<?= base_url('verifikator/pindahan/berkasUpload/' . $idPindahan) ?>" method="post" enctype="multipart/form-data" class="flex items-center gap-2 pt-2 border-t border-slate-100 dark:border-gray-700">
                <?= csrf_field() ?>
                <input type="hidden" name="jenis_berkas" value="<?= esc($jenis) ?>">
                <input type="file" name="file_berkas" accept=".jpg,.jpeg,.png,.pdf" required
                       class="min-w-0 flex-1 text-[11px] text-slate-500 file:mr-2 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-2.5 file:py-1.5 file:text-[11px] file:font-semibold file:text-[#5B5FEF]">
                <button type="submit" style="background-color:#5B5FEF;" class="shrink-0 inline-flex items-center gap-1 rounded-xl px-3 py-1.5 text-[11px] font-bold text-white cursor-pointer">
                    <span class="material-symbols-outlined text-sm">cloud_upload</span>
                    <span><?= $isUploaded ? 'Ganti' : 'Unggah' ?></span>
                </button>
            </form>
        </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
