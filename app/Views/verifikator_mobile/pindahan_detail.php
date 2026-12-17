<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Detail Pindahan - <?= esc($siswa['nama_lengkap']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$idP    = $siswa['id_pindahan'];
$status = $siswa['status_verifikasi'] ?? 'Menunggu';
$pct    = (int) ($siswa['kelengkapan'] ?? 0);
$badgeClass = match ($status) {
    'Terverifikasi' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
    'Ditolak'       => 'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-300',
    default         => 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
};
$berkasList = $berkasList ?? [];
$wajib      = $berkasWajib ?? ['sudah' => 0, 'total' => 0];
?>

<header class="sticky top-0 z-30 bg-gradient-to-r from-[#4F46E5] via-[#5B5FEF] to-[#7C3AED] text-white px-4 py-3 shadow-md">
    <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-2.5 min-w-0">
            <a href="<?= base_url('verifikator/mobile/pindahan') ?>" aria-label="Kembali ke Siswa Pindahan"
               class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 border border-white/20 text-white active:scale-95 transition">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div class="min-w-0">
                <h1 class="text-sm font-extrabold text-white truncate"><?= esc($siswa['nama_lengkap']) ?></h1>
                <p class="text-[11px] font-mono text-indigo-100 truncate"><?= esc($siswa['no_pendaftaran']) ?></p>
            </div>
        </div>
        <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold bg-white/20 text-white border border-white/25"><?= esc($status ?: 'Menunggu') ?></span>
    </div>
</header>

<div class="px-4 pt-4 space-y-4">
    <!-- Ringkasan & Quick Actions -->
    <div class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-3">
        <div class="flex items-center justify-between text-xs">
            <span class="font-semibold text-slate-500 dark:text-gray-400">NISN: <b class="font-mono text-slate-800 dark:text-white"><?= esc($siswa['nisn'] ?? '-') ?></b></span>
            <span class="font-mono font-bold text-[#5B5FEF]"><?= esc($siswa['jenjang_sekolah_asal'] ?? '-') ?></span>
        </div>

        <div class="grid grid-cols-2 gap-2 text-[11px]">
            <div class="rounded-xl bg-slate-50 dark:bg-gray-900/50 p-2.5">
                <span class="text-slate-400 block">Biodata</span>
                <span class="font-mono font-bold text-[#5B5FEF] text-sm"><?= $pct ?>%</span>
            </div>
            <div class="rounded-xl bg-slate-50 dark:bg-gray-900/50 p-2.5">
                <span class="text-slate-400 block">Berkas Wajib</span>
                <span class="font-mono font-bold text-emerald-600 text-sm"><?= (int) $wajib['sudah'] ?> / <?= (int) $wajib['total'] ?></span>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-2 pt-1">
            <a href="<?= base_url('verifikator/mobile/pindahan/biodata/' . $idP) ?>" class="flex flex-col items-center justify-center rounded-xl bg-blue-50 py-2.5 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                <span class="material-symbols-outlined text-[19px]">edit_document</span>
                <span class="text-[10px] font-bold mt-1">Biodata</span>
            </a>
            <a href="<?= base_url('verifikator/mobile/pindahan/berkas/' . $idP) ?>" class="flex flex-col items-center justify-center rounded-xl bg-indigo-50 py-2.5 text-[#5B5FEF] dark:bg-indigo-500/15 dark:text-indigo-300">
                <span class="material-symbols-outlined text-[19px]">folder_open</span>
                <span class="text-[10px] font-bold mt-1">Berkas</span>
            </a>
            <a href="<?= base_url('verifikator/pindahan/cetak-akun/' . $idP) ?>" target="_blank" class="flex flex-col items-center justify-center rounded-xl bg-emerald-50 py-2.5 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
                <span class="material-symbols-outlined text-[19px]">print</span>
                <span class="text-[10px] font-bold mt-1">Cetak Akun</span>
            </a>
        </div>
    </div>

    <!-- Segmented Tabs -->
    <div class="grid grid-cols-3 gap-1.5 rounded-2xl bg-slate-200/70 p-1 dark:bg-gray-800" role="tablist">
        <button type="button" role="tab" data-tab="verifikasi" class="pd-tab rounded-xl py-2 text-xs font-bold bg-white text-[#5B5FEF] shadow-xs dark:bg-gray-700 dark:text-white cursor-pointer">Verifikasi</button>
        <button type="button" role="tab" data-tab="data" class="pd-tab rounded-xl py-2 text-xs font-bold text-slate-600 dark:text-gray-400 cursor-pointer">Data &amp; Sekolah</button>
        <button type="button" role="tab" data-tab="berkas" class="pd-tab rounded-xl py-2 text-xs font-bold text-slate-600 dark:text-gray-400 cursor-pointer">Berkas (<?= count($berkasList) ?>)</button>
    </div>

    <!-- TAB: VERIFIKASI -->
    <section id="pd-panel-verifikasi" class="pd-panel space-y-4">
        <form action="<?= base_url('verifikator/pindahan/verify/' . $idP) ?>" method="post" class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-4">
            <?= csrf_field() ?>
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-gray-400">Validasi Siswa Pindahan</h2>

            <div class="fl-field fl-field--no-icon">
                <select name="status" id="pd_status" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="Terverifikasi" <?= $status === 'Terverifikasi' ? 'selected' : '' ?>>Terverifikasi</option>
                    <option value="Ditolak" <?= $status === 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                    <option value="Menunggu" <?= $status === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                </select>
                <label for="pd_status">Ubah Status *</label>
            </div>

            <div class="fl-field fl-field--no-icon">
                <textarea name="catatan" id="pd_catatan" rows="3" placeholder="Alasan penolakan atau catatan..."><?= esc($siswa['catatan_verifikasi'] ?? '') ?></textarea>
                <label for="pd_catatan">Catatan Verifikasi</label>
            </div>

            <button type="submit" style="background-color:#5B5FEF;" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl py-2.5 px-4 text-xs font-bold text-white cursor-pointer">
                <span class="material-symbols-outlined text-base">save</span>
                <span>Simpan Status</span>
            </button>
        </form>

        <form action="<?= base_url('verifikator/pindahan/delete/' . $idP) ?>" method="post" onsubmit="return confirm('Hapus permanen data siswa pindahan ini?')">
            <?= csrf_field() ?>
            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl border border-red-200 bg-red-50 py-2.5 text-xs font-bold text-red-600 dark:border-red-900/50 dark:bg-red-950/30 dark:text-red-400 cursor-pointer">
                <span class="material-symbols-outlined text-base">delete</span>
                <span>Hapus Siswa Pindahan</span>
            </button>
        </form>
    </section>

    <!-- TAB: DATA & SEKOLAH -->
    <section id="pd-panel-data" class="pd-panel hidden space-y-4">
        <div class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-2.5 text-xs">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 pb-1 border-b border-slate-100 dark:border-gray-700">Biodata &amp; Sekolah Asal</h2>
            <div class="grid grid-cols-2 gap-3">
                <div><span class="text-[10px] text-slate-400 block">JK</span><span><?= ($siswa['jk'] ?? '') === 'L' ? 'Laki-laki' : (($siswa['jk'] ?? '') === 'P' ? 'Perempuan' : '-') ?></span></div>
                <div><span class="text-[10px] text-slate-400 block">No. HP</span><span class="font-mono"><?= esc($siswa['no_hp_siswa'] ?? '-') ?></span></div>
                <div class="col-span-2"><span class="text-[10px] text-slate-400 block">Sekolah Asal</span><span class="font-bold"><?= esc($siswa['nama_sekolah_asal'] ?? '-') ?></span></div>
                <div><span class="text-[10px] text-slate-400 block">Kelas Asal</span><span><?= esc($siswa['kelas_asal'] ?? '-') ?></span></div>
                <div><span class="text-[10px] text-slate-400 block">Kelas Tujuan</span><span><?= esc($siswa['kelas_tujuan'] ?? '-') ?></span></div>
                <div class="col-span-2"><span class="text-[10px] text-slate-400 block">Alasan Pindah</span><span><?= esc($siswa['alasan_pindah'] ?? '-') ?></span></div>
            </div>
        </div>
    </section>

    <!-- TAB: BERKAS -->
    <section id="pd-panel-berkas" class="pd-panel hidden space-y-2.5">
        <?php if (empty($berkasList)): ?>
            <div class="rounded-2xl bg-white p-6 text-center border border-slate-100 dark:bg-gray-800 dark:border-gray-700 text-xs text-slate-400">
                Belum ada berkas terunggah.
            </div>
        <?php else: ?>
            <?php foreach ($berkasList as $b): ?>
                <div class="flex items-center justify-between rounded-2xl bg-white p-3.5 border border-slate-100 dark:bg-gray-800 dark:border-gray-700/80 text-xs">
                    <div class="min-w-0">
                        <p class="font-bold text-slate-900 dark:text-white uppercase text-[11px]"><?= esc(str_replace('_', ' ', $b['jenis_berkas'])) ?></p>
                        <p class="truncate text-[11px] text-slate-400"><?= esc($b['nama_file']) ?></p>
                    </div>
                    <?php if (!empty($b['path_file'])): ?>
                        <a href="<?= base_url($b['path_file']) ?>" target="_blank" class="rounded-xl bg-indigo-50 px-3 py-1.5 text-[11px] font-bold text-[#5B5FEF]">Lihat</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>

<script>
document.querySelectorAll('.pd-tab').forEach(btn => {
    btn.addEventListener('click', function() {
        const target = this.dataset.tab;
        document.querySelectorAll('.pd-tab').forEach(t => {
            t.className = 'pd-tab rounded-xl py-2 text-xs font-bold text-slate-600 dark:text-gray-400 cursor-pointer';
        });
        this.className = 'pd-tab rounded-xl py-2 text-xs font-bold bg-white text-[#5B5FEF] shadow-xs dark:bg-gray-700 dark:text-white cursor-pointer';
        document.querySelectorAll('.pd-panel').forEach(p => p.classList.toggle('hidden', p.id !== 'pd-panel-' + target));
    });
});
</script>
<?= $this->endSection() ?>
