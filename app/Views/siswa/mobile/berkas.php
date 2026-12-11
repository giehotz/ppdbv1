<?= $this->extend('layouts/siswa_mobile') ?>

<?= $this->section('title') ?>Upload Berkas<?= $this->endSection() ?>
<?= $this->section('page_title') ?>Dokumen Persyaratan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$totalReq = max(1, count($requiredDocs ?? []));
$uploadedCount = count($uploadedBerkas ?? []);
$pctUpload = min(100, (int) round(($uploadedCount / $totalReq) * 100));
?>

<div class="space-y-4">
    <!-- Emerald Upload Summary Card -->
    <div class="sm-hero rounded-2xl p-4 text-white shadow-md">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold">Kelengkapan Berkas: <?= $uploadedCount ?> / <?= $totalReq ?></span>
            <span class="rounded-full bg-white/20 px-2.5 py-0.5 text-[10px] font-bold"><?= $pctUpload ?>%</span>
        </div>
        <div class="mt-2.5 h-2 w-full rounded-full bg-white/20 overflow-hidden">
            <div class="h-full rounded-full bg-white transition-all" style="width: <?= $pctUpload ?>%"></div>
        </div>
        <p class="mt-2 text-[11px] text-emerald-100">
            Unggah dokumen asli/legalisir format <strong>PDF, JPG, atau PNG</strong> (maks. 2MB).
        </p>
    </div>

    <!-- Document Cards -->
    <div class="space-y-3">
        <?php foreach ($requiredDocs as $jenis => $label): ?>
            <?php $isUploaded = isset($uploadedBerkas[$jenis]); ?>
            <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-xs space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl <?= $isUploaded ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' ?>">
                            <span class="material-symbols-outlined text-[20px]">
                                <?= $isUploaded ? 'task' : 'description' ?>
                            </span>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-xs font-bold text-slate-900 truncate"><?= esc($label) ?></h4>
                            <p class="text-[10px] text-slate-400">
                                <?= $isUploaded ? number_format(($uploadedBerkas[$jenis]['ukuran_file'] ?? 0) / 1024, 1) . ' KB' : 'Belum diunggah' ?>
                            </p>
                        </div>
                    </div>

                    <?php if ($isUploaded): ?>
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700 shrink-0">
                            <span class="material-symbols-outlined text-xs">check_circle</span> Terunggah
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700 shrink-0">
                            <span class="material-symbols-outlined text-xs">warning</span> Belum
                        </span>
                    <?php endif; ?>
                </div>

                <?php if ($isUploaded): ?>
                    <?php
                    $fileUrl = base_url('files/berkas/' . rawurlencode($siswa['nisn']) . '/' . rawurlencode($uploadedBerkas[$jenis]['nama_file']));
                    $ext = strtolower(pathinfo($uploadedBerkas[$jenis]['nama_file'], PATHINFO_EXTENSION));
                    $isPdf = ($ext === 'pdf');
                    ?>
                    <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-2.5 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="material-symbols-outlined text-lg text-emerald-600 shrink-0"><?= $isPdf ? 'picture_as_pdf' : 'image' ?></span>
                            <p class="text-[11px] font-mono font-semibold text-slate-700 truncate"><?= esc($uploadedBerkas[$jenis]['nama_file']) ?></p>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="<?= $fileUrl ?>" target="_blank" rel="noopener"
                               class="flex h-8 w-8 items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-700">
                                <span class="material-symbols-outlined text-sm">visibility</span>
                            </a>
                            <form action="<?= base_url('siswa/berkas/delete/' . $uploadedBerkas[$jenis]['id_berkas']) ?>" method="post"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?');" class="inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 border border-red-200 text-red-600">
                                    <span class="material-symbols-outlined text-sm">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <details class="text-xs">
                        <summary class="cursor-pointer text-[11px] font-semibold text-amber-600 hover:underline">Ganti dengan file baru...</summary>
                        <form action="<?= base_url('siswa/berkas/upload') ?>" method="post" enctype="multipart/form-data" class="mt-2 space-y-2">
                            <?= csrf_field() ?>
                            <input type="hidden" name="jenis_berkas" value="<?= $jenis ?>">
                            <input type="file" name="file_berkas" accept=".jpg,.jpeg,.png,.pdf" required
                                class="block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white cursor-pointer">
                            <button type="submit" style="background-color:#059669;" class="w-full rounded-xl py-2 text-xs font-bold text-white">
                                Unggah File Baru
                            </button>
                        </form>
                    </details>
                <?php else: ?>
                    <form action="<?= base_url('siswa/berkas/upload') ?>" method="post" enctype="multipart/form-data" class="space-y-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="jenis_berkas" value="<?= $jenis ?>">
                        <input type="file" name="file_berkas" accept=".jpg,.jpeg,.png,.pdf" required
                            class="block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 cursor-pointer rounded-xl border border-slate-200 bg-slate-50 p-1">
                        <button type="submit" style="background-color:#059669;" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl py-2.5 text-xs font-bold text-white shadow-xs">
                            <span class="material-symbols-outlined text-sm">cloud_upload</span>
                            <span>Upload Dokumen</span>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>
