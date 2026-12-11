<?= $this->extend('layouts/siswa_mobile') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>
<?= $this->section('page_title') ?>Dashboard Siswa<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$namaLengkap = (string) ($siswa['nama_lengkap'] ?? session()->get('nama_lengkap') ?? 'Calon Siswa');
$namaDepan   = explode(' ', trim($namaLengkap))[0] ?: 'Siswa';
$inisial     = mb_strtoupper(mb_substr(trim($namaLengkap), 0, 1)) ?: 'S';
$noReg       = (string) ($siswa['no_pendaftaran'] ?? '-');
$jalur       = (string) ($siswa['jalur_pendaftaran'] ?? 'Reguler');
$verifStatus = (string) ($siswa['status_verifikasi'] ?? 'Menunggu');
$pct         = min(100, max(0, (int) ($completionPercentage ?? 0)));
$bCount      = (int) ($berkasCount ?? 0);
$bReq        = max(1, (int) ($berkasRequiredCount ?? 5));
$kurangBerkas = max(0, $bReq - $bCount);
$showBiaya   = (bool) ($tampilPembiayaan ?? true);
$isLunas     = (bool) ($statusLunas ?? false);
$sisa        = (int) ($sisaTagihan ?? 0);

// Foto profil (dari kolom siswa.foto atau berkas pas foto)
$nisn = (string) ($siswa['nisn'] ?? '');
$fotoFile = !empty($siswa['foto']) ? basename((string) $siswa['foto']) : '';
if ($fotoFile === '') {
    foreach (($berkasList ?? []) as $b) {
        if (($b['jenis_berkas'] ?? '') === 'foto' && !empty($b['nama_file'])) {
            $fotoFile = basename((string) $b['nama_file']);
            break;
        }
    }
}
$avatarUrl = null;
if ($fotoFile !== '' && $nisn !== '') {
    $relPath = 'uploads/berkas/' . $nisn . '/' . $fotoFile;
    $avatarUrl = file_exists(FCPATH . $relPath)
        ? base_url($relPath)
        : base_url('files/berkas/' . rawurlencode($nisn) . '/' . rawurlencode($fotoFile));
}

// Cek apakah ada berkas ditolak/invalid
$warnings = [];
foreach (($berkasList ?? []) as $b) {
    if (($b['status_verifikasi'] ?? '') === 'invalid') {
        $warnings[] = $b['jenis_berkas'] ?? 'Berkas';
    }
}
?>

<div class="space-y-5 pb-4">
    <!-- Greeting Header (Finora Style) -->
    <div class="flex items-center justify-between pt-1">
        <div>
            <p class="text-xs font-medium text-slate-500">Selamat Datang,</p>
            <h2 class="text-xl font-extrabold tracking-tight text-slate-900"><?= esc($namaDepan) ?> 👋</h2>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= base_url('siswa/pesan') ?>" class="flex h-10 w-10 items-center justify-center rounded-full bg-white border border-slate-200/80 text-slate-600 shadow-xs" title="Pesan Panitia">
                <span class="material-symbols-outlined text-[20px]">mail</span>
            </a>
            <a href="<?= base_url('siswa/profile') ?>" style="background-color:#059669;" class="flex h-10 w-10 items-center justify-center rounded-full text-white font-bold text-sm shadow-sm overflow-hidden border-2 border-emerald-200">
                <?php if ($avatarUrl): ?>
                    <img src="<?= $avatarUrl ?>" alt="Foto" class="h-full w-full object-cover">
                <?php else: ?>
                    <?= esc($inisial) ?>
                <?php endif; ?>
            </a>
        </div>
    </div>

    <!-- Emerald Hero Card (Finora Balance Card) -->
    <div class="sm-hero rounded-2xl p-5 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-semibold text-emerald-100">No. Pendaftaran • <?= esc($noReg) ?></span>
            <span class="rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-bold text-white">
                <?= esc($jalur) ?>
            </span>
        </div>

        <div class="mt-2 flex items-baseline justify-between">
            <h3 class="text-3xl font-extrabold tracking-tight"><?= $pct ?>% <span class="text-sm font-semibold text-emerald-100">Lengkap</span></h3>
            <span class="inline-flex items-center gap-1 rounded-full bg-white/20 px-2.5 py-1 text-[10px] font-bold text-white">
                <?= esc($verifStatus) ?>
            </span>
        </div>

        <div class="mt-4 h-2 w-full rounded-full bg-white/20 overflow-hidden">
            <div class="h-full rounded-full bg-white transition-all duration-500" style="width: <?= $pct ?>%"></div>
        </div>

        <div class="mt-2.5 flex items-center justify-between text-[11px] text-emerald-100">
            <span>Biodata <?= $pct ?>% • Berkas <?= $bCount ?>/<?= $bReq ?></span>
            <a href="<?= base_url('siswa/status') ?>" class="font-bold text-white hover:underline">Detail &rarr;</a>
        </div>
    </div>

    <?php if (!empty($warnings) || $verifStatus === 'Ditolak'): ?>
        <a href="<?= base_url('siswa/berkas') ?>" class="flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 p-3.5 text-red-900">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-600">
                <span class="material-symbols-outlined text-[20px]">warning</span>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold">Perlu Perbaikan Berkas</p>
                <p class="text-[11px] text-red-700 truncate">Ketuk untuk unggah ulang dokumen yang ditolak.</p>
            </div>
            <span class="material-symbols-outlined text-red-500 text-lg">chevron_right</span>
        </a>
    <?php endif; ?>

    <!-- 5 Pill Quick Actions -->
    <div class="grid grid-cols-5 gap-1.5 text-center">
        <a href="<?= base_url('siswa/biodata') ?>" class="flex flex-col items-center gap-1.5 group">
            <div style="border: 1.5px solid rgba(5, 150, 105, 0.35); box-shadow: 0 3px 10px rgba(5, 150, 105, 0.10);" class="flex h-11 w-11 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 group-active:scale-95 transition-transform">
                <span class="material-symbols-outlined text-[20px]">badge</span>
            </div>
            <span class="text-[10px] font-semibold text-slate-700">Biodata</span>
        </a>

        <a href="<?= base_url('siswa/berkas') ?>" class="flex flex-col items-center gap-1.5 group">
            <div style="border: 1.5px solid rgba(37, 99, 235, 0.35); box-shadow: 0 3px 10px rgba(37, 99, 235, 0.10);" class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-50 text-blue-600 group-active:scale-95 transition-transform">
                <span class="material-symbols-outlined text-[20px]">upload_file</span>
            </div>
            <span class="text-[10px] font-semibold text-slate-700">Berkas</span>
        </a>

        <a href="<?= base_url('siswa/status') ?>" class="flex flex-col items-center gap-1.5 group">
            <div style="border: 1.5px solid rgba(217, 119, 6, 0.35); box-shadow: 0 3px 10px rgba(217, 119, 6, 0.10);" class="flex h-11 w-11 items-center justify-center rounded-full bg-amber-50 text-amber-600 group-active:scale-95 transition-transform">
                <span class="material-symbols-outlined text-[20px]">verified</span>
            </div>
            <span class="text-[10px] font-semibold text-slate-700">Status</span>
        </a>

        <a href="<?= base_url('siswa/kelulusan') ?>" class="flex flex-col items-center gap-1.5 group">
            <div style="border: 1.5px solid rgba(13, 148, 136, 0.35); box-shadow: 0 3px 10px rgba(13, 148, 136, 0.10);" class="flex h-11 w-11 items-center justify-center rounded-full bg-teal-50 text-teal-600 group-active:scale-95 transition-transform">
                <span class="material-symbols-outlined text-[20px]">school</span>
            </div>
            <span class="text-[10px] font-semibold text-slate-700">Kelulusan</span>
        </a>

        <a href="<?= base_url('siswa/pengumuman') ?>" class="flex flex-col items-center gap-1.5 group">
            <div style="border: 1.5px solid rgba(147, 51, 234, 0.35); box-shadow: 0 3px 10px rgba(147, 51, 234, 0.10);" class="flex h-11 w-11 items-center justify-center rounded-full bg-purple-50 text-purple-600 group-active:scale-95 transition-transform">
                <span class="material-symbols-outlined text-[20px]">campaign</span>
            </div>
            <span class="text-[10px] font-semibold text-slate-700">Info</span>
        </a>
    </div>

    <!-- Checklist & Aktivitas (Finora Recent Transactions Style) -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-bold text-slate-900">Checklist Pendaftaran</h3>
            <a href="<?= base_url('siswa/status') ?>" class="text-xs font-semibold sm-primary-text">Lihat Status &rarr;</a>
        </div>

        <div class="space-y-2.5">
            <a href="<?= base_url('siswa/biodata') ?>" class="flex items-center justify-between rounded-2xl bg-white p-3.5 border border-slate-100 shadow-xs">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <span class="material-symbols-outlined text-[20px]">person_check</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-900 truncate">Biodata Calon Siswa</p>
                        <p class="text-[11px] text-slate-500 truncate">Data diri, orang tua &amp; sekolah asal</p>
                    </div>
                </div>
                <span class="ml-2 shrink-0 text-xs font-extrabold <?= $pct >= 100 ? 'text-emerald-600' : 'text-amber-600' ?>">
                    <?= $pct ?>%
                </span>
            </a>

            <a href="<?= base_url('siswa/berkas') ?>" class="flex items-center justify-between rounded-2xl bg-white p-3.5 border border-slate-100 shadow-xs">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <span class="material-symbols-outlined text-[20px]">folder_open</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-900 truncate">Dokumen Persyaratan</p>
                        <p class="text-[11px] text-slate-500 truncate">
                            <?= $kurangBerkas > 0 ? $kurangBerkas . ' berkas lagi belum diunggah' : 'Semua dokumen wajib terunggah' ?>
                        </p>
                    </div>
                </div>
                <span class="ml-2 shrink-0 text-xs font-extrabold <?= $kurangBerkas === 0 ? 'text-emerald-600' : 'text-amber-600' ?>">
                    <?= $bCount ?> / <?= $bReq ?>
                </span>
            </a>

            <a href="<?= base_url('siswa/kelulusan') ?>" class="flex items-center justify-between rounded-2xl bg-white p-3.5 border border-slate-100 shadow-xs">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <span class="material-symbols-outlined text-[20px]">school</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-900 truncate">Pengumuman Kelulusan</p>
                        <p class="text-[11px] text-slate-500 truncate">Cek hasil seleksi &amp; daftar ulang</p>
                    </div>
                </div>
                <span class="ml-2 shrink-0 text-[11px] font-bold text-blue-600">
                    <?= esc($siswa['status_lulus'] ?? 'Menunggu') ?>
                </span>
            </a>

            <?php if ($showBiaya): ?>
            <a href="<?= base_url('siswa/daftar-ulang') ?>" class="flex items-center justify-between rounded-2xl bg-white p-3.5 border border-slate-100 shadow-xs">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                        <span class="material-symbols-outlined text-[20px]">payments</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-900 truncate">Daftar Ulang &amp; Biaya</p>
                        <p class="text-[11px] text-slate-500 truncate">
                            <?= $isLunas ? 'Pembayaran Lunas' : 'Sisa tagihan Rp ' . number_format($sisa, 0, ',', '.') ?>
                        </p>
                    </div>
                </div>
                <span class="ml-2 shrink-0 text-[11px] font-bold <?= $isLunas ? 'text-emerald-600' : 'text-amber-600' ?>">
                    <?= $isLunas ? 'Lunas' : 'Tagihan' ?>
                </span>
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
