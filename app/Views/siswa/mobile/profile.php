<?= $this->extend('layouts/siswa_mobile') ?>

<?= $this->section('title') ?>Profil Saya<?= $this->endSection() ?>
<?= $this->section('page_title') ?>Profil Calon Siswa<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$nisn = $siswa['nisn'] ?? session()->get('nisn');
$hasFoto = !empty($fotoPath);
$avatarUrl = null;
if ($hasFoto) {
    $avatarUrl = file_exists(FCPATH . $fotoPath)
        ? base_url($fotoPath)
        : base_url('files/berkas/' . rawurlencode((string) $nisn) . '/' . rawurlencode(basename((string) $fotoPath)));
}
$inisial = mb_strtoupper(mb_substr(trim($siswa['nama_lengkap'] ?? 'S'), 0, 1)) ?: 'S';
$pct = min(100, max(0, (int) ($completionPercentage ?? 0)));
$circumference = 2 * M_PI * 24;
$dashOffset = $circumference * (1 - ($pct / 100));
$statusVerif = $siswa['status_verifikasi'] ?? 'Menunggu';
?>

<div class="space-y-4 pb-6">
    <!-- Profile Header (Finora Style) -->
    <div class="flex items-center gap-4 rounded-2xl bg-white p-4 border border-slate-100 shadow-xs">
        <div class="relative shrink-0">
            <div class="h-16 w-16 rounded-full overflow-hidden bg-emerald-50 text-emerald-700 flex items-center justify-center font-extrabold text-2xl border-2 border-emerald-200">
                <?php if ($avatarUrl): ?>
                    <img src="<?= $avatarUrl ?>" alt="Foto" class="h-full w-full object-cover">
                <?php else: ?>
                    <?= esc($inisial) ?>
                <?php endif; ?>
            </div>
            <button onclick="document.getElementById('foto-input').click()"
                style="background-color:#059669;"
                class="absolute -bottom-1 -right-1 flex h-7 w-7 items-center justify-center rounded-full text-white shadow-sm border-2 border-white"
                title="<?= !empty($isFromBerkas) ? 'Unggah Foto Profil Khusus' : 'Ganti Foto' ?>">
                <span class="material-symbols-outlined text-sm">photo_camera</span>
            </button>
        </div>

        <div class="min-w-0 flex-1">
            <h3 class="text-base font-extrabold text-slate-900 truncate"><?= esc($siswa['nama_lengkap']) ?></h3>
            <p class="text-[11px] font-mono text-slate-500 mt-0.5">NISN: <?= esc($nisn ?? '-') ?></p>
            <p class="text-[11px] font-mono text-emerald-700 font-bold"><?= esc($siswa['no_pendaftaran'] ?? '-') ?></p>
        </div>
    </div>

    <?php if (empty($isFromBerkas) && $hasFoto): ?>
        <div class="text-right -mt-2">
            <button onclick="confirmDelete()" class="inline-flex items-center gap-1 text-[11px] font-semibold text-red-600">
                <span class="material-symbols-outlined text-xs">delete</span> Hapus Foto Profil
            </button>
        </div>
    <?php endif; ?>

    <!-- Emerald Health/Progress Card (Finora "Your Financial Health" Style) -->
    <div class="sm-hero rounded-2xl p-4 text-white shadow-md flex items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] text-emerald-100 font-medium">Kelengkapan Data Pendaftaran</p>
            <h4 class="text-lg font-extrabold mt-0.5"><?= esc($statusVerif) ?></h4>
            <p class="text-[11px] text-emerald-100 mt-1">
                <?= $pct >= 100 ? 'Data lengkap dan siap diverifikasi!' : 'Lengkapi biodata &amp; berkas Anda.' ?>
            </p>
        </div>
        <div class="relative h-16 w-16 shrink-0 flex items-center justify-center">
            <svg class="h-16 w-16 -rotate-90" viewBox="0 0 60 60">
                <circle cx="30" cy="30" r="24" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="5" />
                <circle cx="30" cy="30" r="24" fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round"
                    stroke-dasharray="<?= number_format($circumference, 2, '.', '') ?>"
                    stroke-dashoffset="<?= number_format($dashOffset, 2, '.', '') ?>" />
            </svg>
            <span class="absolute text-xs font-extrabold text-white"><?= $pct ?>%</span>
        </div>
    </div>

    <!-- Hidden photo upload forms -->
    <form action="<?= base_url('siswa/profile/update-foto') ?>" method="POST" enctype="multipart/form-data" id="foto-form" class="hidden">
        <?= csrf_field() ?>
        <input type="file" id="foto-input" name="foto" accept="image/*" onchange="previewAndSubmit(this)">
    </form>
    <form action="<?= base_url('siswa/profile/delete-foto') ?>" method="POST" id="delete-foto-form" class="hidden">
        <?= csrf_field() ?>
    </form>

    <!-- Menu List -->
    <div class="space-y-2">
        <a href="<?= base_url('siswa/biodata') ?>" class="flex items-center justify-between rounded-2xl bg-white px-4 py-3.5 border border-slate-100 shadow-xs">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-emerald-600 text-[20px]">edit_note</span>
                <span class="text-xs font-bold text-slate-800">Biodata Diri &amp; Orang Tua</span>
            </div>
            <span class="material-symbols-outlined text-slate-400 text-lg">chevron_right</span>
        </a>

        <a href="<?= base_url('siswa/daftar-ulang') ?>" class="flex items-center justify-between rounded-2xl bg-white px-4 py-3.5 border border-slate-100 shadow-xs">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-emerald-600 text-[20px]">assignment_turned_in</span>
                <span class="text-xs font-bold text-slate-800">Daftar Ulang &amp; Pembiayaan</span>
            </div>
            <span class="material-symbols-outlined text-slate-400 text-lg">chevron_right</span>
        </a>

        <a href="<?= base_url('siswa/pengumuman') ?>" class="flex items-center justify-between rounded-2xl bg-white px-4 py-3.5 border border-slate-100 shadow-xs">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-emerald-600 text-[20px]">campaign</span>
                <span class="text-xs font-bold text-slate-800">Pengumuman &amp; Jadwal</span>
            </div>
            <span class="material-symbols-outlined text-slate-400 text-lg">chevron_right</span>
        </a>

        <a href="<?= base_url('siswa/twibbon') ?>" class="flex items-center justify-between rounded-2xl bg-white px-4 py-3.5 border border-slate-100 shadow-xs">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-emerald-600 text-[20px]">photo_frame</span>
                <span class="text-xs font-bold text-slate-800">Twibbon PPDB</span>
            </div>
            <span class="material-symbols-outlined text-slate-400 text-lg">chevron_right</span>
        </a>

        <a href="<?= base_url('siswa/ubah-password') ?>" class="flex items-center justify-between rounded-2xl bg-white px-4 py-3.5 border border-slate-100 shadow-xs">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-emerald-600 text-[20px]">lock_reset</span>
                <span class="text-xs font-bold text-slate-800">Ubah Password</span>
            </div>
            <span class="material-symbols-outlined text-slate-400 text-lg">chevron_right</span>
        </a>

        <a href="<?= base_url('logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar?')"
           class="flex items-center justify-center gap-2 rounded-2xl bg-red-50 px-4 py-3.5 border border-red-200 text-xs font-bold text-red-600">
            <span class="material-symbols-outlined text-[18px]">logout</span>
            <span>Keluar (Logout)</span>
        </a>
    </div>
</div>

<script>
function previewAndSubmit(input) {
    if (input.files && input.files[0]) {
        document.getElementById('foto-form').submit();
    }
}
function confirmDelete() {
    if (confirm('Apakah Anda yakin ingin menghapus foto profil?')) {
        document.getElementById('delete-foto-form').submit();
    }
}
</script>
<?= $this->endSection() ?>
