<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Detail Siswa - <?= esc($siswa['nama_lengkap']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$status = $siswa['status_verifikasi'] ?? 'Menunggu';
$pct    = (int) ($siswa['kelengkapan'] ?? 0);
$init   = mb_strtoupper(mb_substr(trim((string) ($siswa['nama_lengkap'] ?? 'S')), 0, 1));
$badgeClass = match ($status) {
    'Terverifikasi' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
    'Ditolak'       => 'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-300',
    default         => 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
};
?>

<!-- Sticky Header -->
<header class="sticky top-0 z-30 bg-gradient-to-r from-[#4F46E5] via-[#5B5FEF] to-[#7C3AED] text-white px-4 py-3 shadow-md">
    <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-2.5 min-w-0">
            <a href="<?= base_url('verifikator/mobile/siswa') ?>" aria-label="Kembali ke Data Siswa"
               class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 border border-white/20 text-white active:scale-95 transition">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div class="min-w-0">
                <h1 class="text-sm font-extrabold text-white truncate"><?= esc($siswa['nama_lengkap']) ?></h1>
                <p class="text-[11px] font-mono text-indigo-100 truncate"><?= esc($siswa['no_pendaftaran']) ?></p>
            </div>
        </div>
        <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold bg-white/20 text-white border border-white/25">
            <?= esc($status ?: 'Menunggu') ?>
        </span>
    </div>
</header>

<div class="px-4 pt-4 space-y-4">
    <!-- Hero Summary & Quick Actions -->
    <div class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-3.5">
        <div class="flex items-center gap-3">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-[#5B5FEF] font-extrabold text-base dark:bg-indigo-500/15 dark:text-indigo-300">
                <?= esc($init) ?>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-mono text-slate-500 dark:text-gray-400">NISN: <b class="text-slate-800 dark:text-gray-200"><?= esc($siswa['nisn'] ?? '-' ?: '-') ?></b></p>
                <p class="text-xs text-slate-500 dark:text-gray-400 mt-0.5 truncate">
                    <?= ($siswa['jk'] ?? '') === 'L' ? 'Laki-laki' : (($siswa['jk'] ?? '') === 'P' ? 'Perempuan' : '-') ?>
                    &bull; <?= esc($siswa['jalur_pendaftaran'] ?? 'Reguler') ?>
                </p>
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between text-[11px] font-semibold mb-1">
                <span class="text-slate-500 dark:text-gray-400">Kelengkapan Biodata</span>
                <span class="font-mono font-bold text-[#5B5FEF]"><?= $pct ?>%</span>
            </div>
            <div class="h-2 w-full rounded-full bg-slate-100 dark:bg-gray-700 overflow-hidden">
                <div class="h-full rounded-full <?= $pct >= 100 ? 'bg-emerald-500' : 'bg-[#5B5FEF]' ?>" style="width: <?= $pct ?>%"></div>
            </div>
        </div>

        <div class="grid grid-cols-4 gap-2 pt-1">
            <a href="<?= base_url('verifikator/mobile/siswa/biodata/' . $siswa['id_siswa']) ?>"
               class="flex flex-col items-center justify-center rounded-xl bg-blue-50 py-2.5 px-1 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300 active:scale-95 transition">
                <span class="material-symbols-outlined text-[19px]">edit_document</span>
                <span class="text-[10px] font-bold mt-1">Biodata</span>
            </a>
            <a href="<?= base_url('verifikator/mobile/siswa/berkas/' . $siswa['id_siswa']) ?>"
               class="flex flex-col items-center justify-center rounded-xl bg-indigo-50 py-2.5 px-1 text-[#5B5FEF] dark:bg-indigo-500/15 dark:text-indigo-300 active:scale-95 transition">
                <span class="material-symbols-outlined text-[19px]">folder_open</span>
                <span class="text-[10px] font-bold mt-1">Berkas</span>
            </a>
            <a href="<?= base_url('verifikator/mobile/pembiayaan/siswa/' . $siswa['id_siswa']) ?>"
               class="flex flex-col items-center justify-center rounded-xl bg-amber-50 py-2.5 px-1 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300 active:scale-95 transition">
                <span class="material-symbols-outlined text-[19px]">payments</span>
                <span class="text-[10px] font-bold mt-1">Bayar</span>
            </a>
            <a href="<?= base_url('verifikator/siswa/cetak/' . $siswa['id_siswa']) ?>" target="_blank"
               class="flex flex-col items-center justify-center rounded-xl bg-emerald-50 py-2.5 px-1 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300 active:scale-95 transition">
                <span class="material-symbols-outlined text-[19px]">print</span>
                <span class="text-[10px] font-bold mt-1">Cetak</span>
            </a>
        </div>
    </div>

    <!-- Segmented Tabs -->
    <div class="grid grid-cols-3 gap-1.5 rounded-2xl bg-slate-200/70 p-1 dark:bg-gray-800" role="tablist">
        <button type="button" role="tab" data-tab="verifikasi" class="sd-tab rounded-xl py-2 text-xs font-bold bg-white text-[#5B5FEF] shadow-xs dark:bg-gray-700 dark:text-white cursor-pointer">Verifikasi</button>
        <button type="button" role="tab" data-tab="profil" class="sd-tab rounded-xl py-2 text-xs font-bold text-slate-600 dark:text-gray-400 cursor-pointer">Data Diri</button>
        <button type="button" role="tab" data-tab="ortu" class="sd-tab rounded-xl py-2 text-xs font-bold text-slate-600 dark:text-gray-400 cursor-pointer">Ortu &amp; Alamat</button>
    </div>

    <!-- TAB: VERIFIKASI -->
    <section id="sd-panel-verifikasi" class="sd-panel space-y-4">
        <div class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-gray-400">Validasi Status Pendaftar</h2>

            <form action="<?= base_url('verifikator/siswa/verify/' . $siswa['id_siswa']) ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>
                <div class="fl-field fl-field--no-icon">
                    <select name="status" id="sd_status_verif" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Terverifikasi" <?= $status === 'Terverifikasi' ? 'selected' : '' ?>>Terverifikasi</option>
                        <option value="Ditolak" <?= $status === 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                        <option value="Menunggu" <?= $status === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                    </select>
                    <label for="sd_status_verif">Ubah Status Verifikasi *</label>
                </div>

                <div class="fl-field fl-field--no-icon">
                    <textarea name="catatan" id="sd_catatan" rows="3" placeholder="Alasan penolakan atau catatan..."><?= esc($siswa['catatan_verifikasi'] ?? '') ?></textarea>
                    <label for="sd_catatan">Catatan Verifikasi (Opsional)</label>
                </div>

                <button type="submit" style="background-color:#5B5FEF;" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl py-2.5 px-4 text-xs font-bold text-white shadow-sm active:scale-95 transition cursor-pointer">
                    <span class="material-symbols-outlined text-base">save</span>
                    <span>Simpan Status Verifikasi</span>
                </button>
            </form>
        </div>

        <div class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-2.5">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-gray-400">Tindakan Akun</h2>
            <div class="flex gap-2">
                <form action="<?= base_url('verifikator/siswa/resetPassword/' . $siswa['id_siswa']) ?>" method="post" class="flex-1" onsubmit="return confirm('Reset password siswa ini?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl border border-amber-200 bg-amber-50 py-2.5 px-3 text-xs font-bold text-amber-700 dark:border-amber-500/30 dark:bg-amber-500/15 dark:text-amber-300 cursor-pointer">
                        <span class="material-symbols-outlined text-base">key</span>
                        <span>Reset Password</span>
                    </button>
                </form>

                <form action="<?= base_url('verifikator/siswa/delete/' . $siswa['id_siswa']) ?>" method="post" class="flex-1" onsubmit="return confirm('Hapus permanen data siswa beserta seluruh berkasnya?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl border border-red-200 bg-red-50 py-2.5 px-3 text-xs font-bold text-red-600 dark:border-red-500/30 dark:bg-red-500/15 dark:text-red-400 cursor-pointer">
                        <span class="material-symbols-outlined text-base">delete</span>
                        <span>Hapus Siswa</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- TAB: PROFIL & SEKOLAH -->
    <section id="sd-panel-profil" class="sd-panel hidden space-y-4">
        <div class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-2.5 text-xs">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-gray-400 pb-1 border-b border-slate-100 dark:border-gray-700">Biodata Pribadi</h2>
            <div class="grid grid-cols-2 gap-3">
                <div><span class="text-[10px] text-slate-400 block">NIK</span><span class="font-mono font-semibold"><?= esc(mask_nik($siswa['nik'] ?? '')) ?></span></div>
                <div><span class="text-[10px] text-slate-400 block">Agama</span><span class="font-semibold"><?= esc($siswa['agama'] ?? '-' ?: '-') ?></span></div>
                <div class="col-span-2"><span class="text-[10px] text-slate-400 block">TTL</span><span class="font-semibold"><?= esc($siswa['tempat_lahir'] ?? '-' ?: '-') ?>, <?= (!empty($siswa['tgl_lahir']) && strtotime($siswa['tgl_lahir'])) ? date('d M Y', strtotime($siswa['tgl_lahir'])) : '-' ?></span></div>
                <div><span class="text-[10px] text-slate-400 block">No. HP Siswa</span><span class="font-mono font-semibold"><?= esc($siswa['no_hp_siswa'] ?? '-' ?: '-') ?></span></div>
                <div><span class="text-[10px] text-slate-400 block">Email</span><span class="font-semibold break-all"><?= esc($siswa['email'] ?? '-' ?: '-') ?></span></div>
                <div><span class="text-[10px] text-slate-400 block">No. KK</span><span class="font-mono font-semibold"><?= esc($siswa['no_kk'] ?? '-' ?: '-') ?></span></div>
                <div><span class="text-[10px] text-slate-400 block">Kepala Keluarga</span><span class="font-semibold"><?= esc($siswa['kepala_keluarga'] ?? '-' ?: '-') ?></span></div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-2.5 text-xs">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-gray-400 pb-1 border-b border-slate-100 dark:border-gray-700">Asal Sekolah &amp; Kesejahteraan</h2>
            <div class="grid grid-cols-2 gap-3">
                <div class="col-span-2"><span class="text-[10px] text-slate-400 block">Sekolah Asal</span><span class="font-bold"><?= esc($siswa['nama_sekolah'] ?? '-' ?: '-') ?> (<?= esc($siswa['npsn_sekolah'] ?? '-' ?: '-') ?>)</span></div>
                <div><span class="text-[10px] text-slate-400 block">KKS</span><span class="font-mono"><?= esc($siswa['no_kks'] ?? '-' ?: '-') ?></span></div>
                <div><span class="text-[10px] text-slate-400 block">PKH / KIP</span><span class="font-mono"><?= esc($siswa['no_pkh'] ?? '-' ?: '-') ?> / <?= esc($siswa['no_kip'] ?? '-' ?: '-') ?></span></div>
            </div>
        </div>
    </section>

    <!-- TAB: ORTU & ALAMAT -->
    <section id="sd-panel-ortu" class="sd-panel hidden space-y-4">
        <div class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-2 text-xs">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-gray-400 pb-1 border-b border-slate-100 dark:border-gray-700">Alamat</h2>
            <p class="font-medium leading-relaxed"><?= esc($siswa['alamat_siswa'] ?? '-' ?: '-') ?></p>
            <p class="text-slate-500 dark:text-gray-400">
                <?= esc($siswa['desa'] ?? '-') ?>, Kec. <?= esc($siswa['kec'] ?? '-') ?>, <?= esc($siswa['kab'] ?? '-') ?>, <?= esc($siswa['prov'] ?? '-') ?> (<?= esc($siswa['kode_pos'] ?? '-') ?>)
            </p>
        </div>

        <div class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-3 text-xs">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-gray-400 pb-1 border-b border-slate-100 dark:border-gray-700">Orang Tua &amp; Wali</h2>
            <div class="grid grid-cols-2 gap-3">
                <div><span class="text-[10px] text-slate-400 block">Nama Ayah</span><span class="font-bold"><?= esc($siswa['nama_ayah'] ?? '-' ?: '-') ?></span></div>
                <div><span class="text-[10px] text-slate-400 block">Pekerjaan Ayah</span><span><?= esc($siswa['pekerjaan_ayah'] ?? '-' ?: '-') ?></span></div>
                <div><span class="text-[10px] text-slate-400 block">Nama Ibu</span><span class="font-bold"><?= esc($siswa['nama_ibu'] ?? '-' ?: '-') ?></span></div>
                <div><span class="text-[10px] text-slate-400 block">Pekerjaan Ibu</span><span><?= esc($siswa['pekerjaan_ibu'] ?? '-' ?: '-') ?></span></div>
                <div class="col-span-2 rounded-xl bg-emerald-50/70 dark:bg-emerald-500/10 p-3 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-emerald-700 dark:text-emerald-400 block">No. HP / WA Ortu</span>
                        <span class="font-mono font-bold text-sm text-emerald-900 dark:text-emerald-200"><?= esc($siswa['no_hp_ortu'] ?? '-' ?: '-') ?></span>
                    </div>
                    <span class="material-symbols-outlined text-emerald-600">call</span>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.querySelectorAll('.sd-tab').forEach(btn => {
    btn.addEventListener('click', function() {
        const target = this.dataset.tab;
        document.querySelectorAll('.sd-tab').forEach(t => {
            t.className = 'sd-tab rounded-xl py-2 text-xs font-bold text-slate-600 dark:text-gray-400 cursor-pointer';
        });
        this.className = 'sd-tab rounded-xl py-2 text-xs font-bold bg-white text-[#5B5FEF] shadow-xs dark:bg-gray-700 dark:text-white cursor-pointer';
        document.querySelectorAll('.sd-panel').forEach(p => p.classList.toggle('hidden', p.id !== 'sd-panel-' + target));
    });
});
</script>
<?= $this->endSection() ?>
