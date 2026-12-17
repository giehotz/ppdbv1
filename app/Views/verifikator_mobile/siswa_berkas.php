<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Berkas - <?= esc($siswa['nama_lengkap']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$idSiswa  = $siswa['id_siswa'];
$safeNisn = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($siswa['nisn'] ?? ''));
$uploaded = $uploadedBerkas ?? [];
?>

<header class="sticky top-0 z-30 bg-gradient-to-r from-[#4F46E5] via-[#5B5FEF] to-[#7C3AED] text-white px-4 py-3 shadow-md">
    <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-2.5 min-w-0">
            <a href="<?= base_url('verifikator/mobile/siswa/detail/' . $idSiswa) ?>" aria-label="Kembali ke Detail Siswa"
               class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 border border-white/20 text-white active:scale-95 transition">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div class="min-w-0">
                <h1 class="text-sm font-extrabold text-white truncate">Berkas <?= esc($siswa['nama_lengkap']) ?></h1>
                <p class="text-[11px] font-mono text-indigo-100 truncate">NISN: <?= esc($safeNisn ?: '-') ?></p>
            </div>
        </div>
        <span class="shrink-0 rounded-full bg-white/20 border border-white/25 px-2.5 py-1 text-[10px] font-bold text-white">
            <?= count($uploaded) ?>/<?= count($requiredDocs) ?>
        </span>
    </div>
</header>

<div class="px-4 pt-4 space-y-3">
    <?php foreach ($requiredDocs as $jenis => $label):
        $item       = $uploaded[$jenis] ?? null;
        $isUploaded = !empty($item);
    ?>
        <div class="rounded-2xl bg-white p-4 border <?= $isUploaded ? 'border-emerald-200 dark:border-emerald-500/20' : 'border-slate-100 dark:border-gray-700/80' ?> shadow-xs dark:bg-gray-800 space-y-3">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <h2 class="text-xs font-bold text-slate-900 dark:text-white"><?= esc($label) ?></h2>
                    <p class="text-[11px] text-slate-500 dark:text-gray-400 mt-0.5 truncate">
                        <?= $isUploaded ? esc($item['nama_file']) . ' (' . round(($item['ukuran_file'] ?? 0) / 1024) . ' KB)' : 'Belum diunggah' ?>
                    </p>
                </div>

                <?php if ($isUploaded): ?>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <a href="<?= base_url('files/berkas/' . rawurlencode($safeNisn) . '/' . rawurlencode($item['nama_file'])) ?>" target="_blank" rel="noopener"
                           class="flex h-8 w-8 items-center justify-center rounded-xl border border-slate-200 text-slate-600 dark:border-gray-700 dark:text-gray-300" title="Lihat">
                            <span class="material-symbols-outlined text-base">visibility</span>
                        </a>
                        <form action="<?= base_url('verifikator/siswa/berkasDelete/' . $item['id_berkas']) ?>" method="post" onsubmit="return confirm('Hapus berkas ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-xl bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-400 cursor-pointer" title="Hapus">
                                <span class="material-symbols-outlined text-base">delete</span>
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

            <form action="<?= base_url('verifikator/siswa/berkasUpload/' . $idSiswa) ?>" method="post" enctype="multipart/form-data" class="flex items-center gap-2 pt-2 border-t border-slate-100 dark:border-gray-700">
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
