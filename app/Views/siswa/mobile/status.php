<?= $this->extend('layouts/siswa_mobile') ?>

<?= $this->section('title') ?>Status Pendaftaran<?= $this->endSection() ?>
<?= $this->section('page_title') ?>Status Pendaftaran<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$statusVerif = $siswa['status_verifikasi'] ?? 'Menunggu';
if ($statusVerif === 'Terverifikasi') {
    $heroStyle = 'sm-hero';
    $statusTitle = 'Berkas & Data Valid';
    $desc = 'Selamat! Berkas dan data Anda telah dinyatakan lengkap dan valid oleh panitia PPDB.';
} elseif ($statusVerif === 'Ditolak' || $statusVerif === 'rejected') {
    $heroStyle = 'bg-red-600';
    $statusTitle = 'Perlu Perbaikan Data';
    $desc = 'Data pendaftaran Anda memerlukan perbaikan berkas. Silakan cek catatan di bawah.';
} else {
    $heroStyle = 'bg-amber-600';
    $statusTitle = 'Menunggu Verifikasi';
    $desc = 'Data Anda sedang dalam antrean pemeriksaan berkas oleh tim verifikator.';
}
$pct = (int) ($completionPercentage ?? 0);
?>

<div class="space-y-4">
    <!-- Hero Status Card -->
    <div class="<?= $heroStyle ?> rounded-2xl p-5 text-white shadow-md">
        <span class="inline-flex rounded-full bg-white/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider">
            <?= esc($statusVerif) ?>
        </span>
        <h3 class="mt-3 text-xl font-extrabold"><?= $statusTitle ?></h3>
        <p class="mt-1 text-xs text-white/90 leading-relaxed"><?= $desc ?></p>

        <?php if (!empty($siswa['catatan_verifikasi'])): ?>
            <div class="mt-3 rounded-xl bg-black/20 p-3 text-xs">
                <span class="font-bold block mb-0.5">Catatan Verifikator:</span>
                <p class="italic text-white/95">"<?= esc($siswa['catatan_verifikasi']) ?>"</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Rincian Pendaftar -->
    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-xs space-y-2.5">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-800 pb-2 border-b border-slate-100">
            Rincian Pendaftar
        </h4>

        <div class="flex justify-between items-center py-1 text-xs">
            <span class="text-slate-400">No. Pendaftaran</span>
            <span class="font-mono font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-md">
                <?= esc($siswa['no_pendaftaran'] ?? '-') ?>
            </span>
        </div>

        <div class="flex justify-between items-center py-1 text-xs border-t border-slate-100">
            <span class="text-slate-400">NISN</span>
            <span class="font-mono font-bold text-slate-800"><?= esc($siswa['nisn'] ?? '-') ?></span>
        </div>

        <div class="flex justify-between items-center py-1 text-xs border-t border-slate-100">
            <span class="text-slate-400">Nama Lengkap</span>
            <span class="font-bold text-slate-900 truncate max-w-[180px]"><?= esc($siswa['nama_lengkap'] ?? '-') ?></span>
        </div>

        <div class="flex justify-between items-center py-1 text-xs border-t border-slate-100">
            <span class="text-slate-400">Kelengkapan Biodata</span>
            <span class="font-bold text-emerald-600"><?= $pct ?>%</span>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="grid grid-cols-2 gap-2.5">
        <a href="<?= base_url('siswa/biodata') ?>"
           class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white p-3 text-xs font-bold text-slate-700 shadow-xs">
            <span class="material-symbols-outlined text-base text-emerald-600">edit_note</span>
            <span>Biodata</span>
        </a>

        <a href="<?= base_url('siswa/berkas') ?>"
           class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white p-3 text-xs font-bold text-slate-700 shadow-xs">
            <span class="material-symbols-outlined text-base text-emerald-600">upload_file</span>
            <span>Berkas</span>
        </a>
    </div>

    <?php
    $isLocked = isset($completionPercentage) && $completionPercentage < 100;
    $url = $isLocked ? '#' : base_url('siswa/cetak-formulir');
    $target = $isLocked ? '' : 'target="_blank" rel="noopener"';
    $onClick = $isLocked ? 'onclick="alert(\'Silahkan lengkapi biodata 100% untuk mencetak formulir.\'); return false;"' : '';
    ?>
    <a href="<?= $url ?>" <?= $target ?> <?= $onClick ?>
       style="background-color:#059669;"
       class="w-full inline-flex items-center justify-center gap-2 rounded-xl text-white p-3.5 text-xs font-bold shadow-sm transition-all <?= $isLocked ? 'opacity-50 cursor-not-allowed' : '' ?>">
        <span class="material-symbols-outlined text-lg">print</span>
        <span>Cetak Formulir Pendaftaran</span>
    </a>
</div>
<?= $this->endSection() ?>
