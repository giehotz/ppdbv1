<?= $this->extend('layouts/verifikator') ?>

<?= $this->section('title') ?>
Pembiayaan - <?= esc($siswa['nama_lengkap']) ?>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Pembiayaan - <?= esc($siswa['nama_lengkap']) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$sisaTagihan = max(0, $totalTagihan - $totalLunas);
$persenLunas = $totalTagihan > 0 ? min(100, (int) round(($totalLunas / $totalTagihan) * 100)) : 0;
?>

<style>
.pembiayaan-table-region:focus {
    outline: 2px solid #2563eb;
    outline-offset: 2px;
}
.pembiayaan-table thead th {
    position: sticky;
    top: 0;
    z-index: 5;
}
@media (max-width: 767px) {
    .pembiayaan-table thead {
        display: none;
    }
    .pembiayaan-table tbody,
    .pembiayaan-table tr,
    .pembiayaan-table td {
        display: block;
        width: 100%;
    }
    .pembiayaan-table tr {
        margin-bottom: 0.75rem;
        border: 1px solid rgb(229 231 235);
        border-radius: 1rem;
        padding: 0.875rem 1rem;
        background: #ffffff;
    }
    .dark .pembiayaan-table tr {
        border-color: rgb(55 65 81);
        background: rgba(255, 255, 255, 0.03);
    }
    .pembiayaan-table td {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.375rem 0;
        border: 0 !important;
        text-align: right;
    }
    .pembiayaan-table td::before {
        content: attr(data-label);
        font-size: 0.6875rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: rgb(107 114 128);
        text-align: left;
        flex-shrink: 0;
    }
    .pembiayaan-table td.td-stack-mobile {
        flex-direction: column;
        align-items: stretch;
        text-align: left;
    }
}
</style>

<!-- Back Navigation & Quick Action Bar -->
<div class="mb-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
    <a href="<?= base_url('verifikator/pembiayaan') ?>"
       class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-xs font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 transition active:scale-[0.97]">
        <span class="material-symbols-outlined text-base">arrow_back</span>
        <span>Kembali ke Daftar Siswa</span>
    </a>

    <?php if ($statusLunas): ?>
        <a href="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/kuitansi') ?>" target="_blank"
           class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-5 py-2.5 text-xs font-bold text-white shadow-theme-xs transition active:scale-[0.97]">
            <span class="material-symbols-outlined text-base">print</span>
            <span>Cetak Kuitansi Resmi</span>
        </a>
    <?php endif; ?>
</div>

<!-- Compact Student Identity & Payment Progress Banner -->
<div class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-gray-100 dark:border-gray-800">
        <div class="flex items-start sm:items-center gap-4 min-w-0">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400 border border-blue-100 dark:border-blue-500/20">
                <span class="material-symbols-outlined text-2xl">badge</span>
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white truncate"><?= esc($siswa['nama_lengkap']) ?></h2>
                    <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-bold border <?= $statusLunas ? 'bg-emerald-50 text-emerald-700 border-emerald-200/70 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/20' : 'bg-amber-50 text-amber-700 border-amber-200/70 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/20' ?>">
                        <span class="material-symbols-outlined text-xs"><?= $statusLunas ? 'verified' : 'pending' ?></span>
                        <?= $statusLunas ? 'LUNAS' : 'Belum Lunas' ?>
                    </span>
                </div>
                <div class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-gray-500 dark:text-gray-400">
                    <span class="inline-flex items-center gap-1 font-mono font-semibold text-blue-600 dark:text-blue-400">
                        <span class="material-symbols-outlined text-sm">confirmation_number</span>
                        <?= esc($siswa['no_pendaftaran']) ?>
                    </span>
                    <span class="inline-flex items-center gap-1 font-mono">
                        <span class="material-symbols-outlined text-sm text-gray-400">fingerprint</span>
                        NISN: <?= esc($siswa['nisn'] ?? '-') ?>
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <?php if (($siswa['jk'] ?? '') === 'L'): ?>
                            <span class="material-symbols-outlined text-blue-500 text-sm">male</span> Laki-laki
                        <?php elseif (($siswa['jk'] ?? '') === 'P'): ?>
                            <span class="material-symbols-outlined text-pink-500 text-sm">female</span> Perempuan
                        <?php else: ?>
                            <?= esc($siswa['jk'] ?? '-') ?>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Progress Bar Ringkas -->
        <div class="w-full lg:w-80 shrink-0 rounded-xl bg-gray-50 dark:bg-gray-800/40 border border-gray-200/70 dark:border-gray-700/70 p-3.5">
            <div class="flex items-center justify-between text-xs mb-1.5">
                <span class="font-semibold text-gray-600 dark:text-gray-300">Progress Pelunasan</span>
                <span class="font-bold font-mono tabular-nums <?= $statusLunas ? 'text-emerald-600 dark:text-emerald-400' : 'text-blue-600 dark:text-blue-400' ?>">
                    <?= $persenLunas ?>%
                </span>
            </div>
            <div class="h-2.5 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700" role="progressbar" aria-valuenow="<?= $persenLunas ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Progress pelunasan tagihan">
                <div class="h-full rounded-full transition-all duration-300 <?= $statusLunas ? 'bg-emerald-500' : 'bg-blue-600' ?>" style="width: <?= $persenLunas ?>%"></div>
            </div>
            <p class="mt-1.5 text-[11px] text-gray-500 dark:text-gray-400 font-mono tabular-nums">
                <?= format_rupiah($totalLunas) ?> dari <?= format_rupiah($totalTagihan) ?>
            </p>
        </div>
    </div>

    <!-- 3 Summary Metric Cards -->
    <div class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-xl border border-gray-200/80 bg-gray-50/70 p-4 dark:border-gray-700/70 dark:bg-gray-800/40">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Tagihan</span>
                <span class="material-symbols-outlined text-gray-400 text-lg">account_balance</span>
            </div>
            <h4 class="mt-2 text-lg font-bold font-mono tabular-nums text-gray-900 dark:text-white"><?= format_rupiah($totalTagihan) ?></h4>
        </div>

        <div class="rounded-xl border border-emerald-200/70 bg-emerald-50/50 p-4 dark:border-emerald-500/20 dark:bg-emerald-500/10">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-emerald-700 dark:text-emerald-400 uppercase tracking-wider">Sudah Dibayar</span>
                <span class="material-symbols-outlined text-emerald-500 text-lg">payments</span>
            </div>
            <h4 class="mt-2 text-lg font-bold font-mono tabular-nums text-emerald-700 dark:text-emerald-300"><?= format_rupiah($totalLunas) ?></h4>
        </div>

        <div class="rounded-xl border p-4 <?= $sisaTagihan === 0 && $totalTagihan > 0 ? 'border-emerald-200/70 bg-emerald-50/40 dark:border-emerald-500/20 dark:bg-emerald-500/10' : 'border-amber-200/70 bg-amber-50/50 dark:border-amber-500/20 dark:bg-amber-500/10' ?>">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider <?= $sisaTagihan === 0 && $totalTagihan > 0 ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400' ?>">Sisa Tagihan</span>
                <span class="material-symbols-outlined text-lg <?= $sisaTagihan === 0 && $totalTagihan > 0 ? 'text-emerald-500' : 'text-amber-500' ?>">
                    <?= $sisaTagihan === 0 && $totalTagihan > 0 ? 'task_alt' : 'hourglass_bottom' ?>
                </span>
            </div>
            <h4 class="mt-2 text-lg font-bold font-mono tabular-nums <?= $sisaTagihan === 0 && $totalTagihan > 0 ? 'text-emerald-700 dark:text-emerald-300' : 'text-amber-700 dark:text-amber-300' ?>">
                <?= format_rupiah($sisaTagihan) ?>
            </h4>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

    <!-- Kolom Kiri: Daftar Tagihan & Riwayat Transaksi (Adaptive Responsive Tables) -->
    <div class="lg:col-span-2 space-y-6">

        <!-- Daftar Tagihan Siswa Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pb-4 mb-4 border-b border-gray-100 dark:border-gray-800">
                <div>
                    <h3 id="heading-tagihan" class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-600">receipt_long</span>
                        Daftar Tagihan Pembiayaan Siswa
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Rincian item kewajiban biaya yang dibebankan kepada siswa</p>
                </div>
                <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 dark:bg-gray-800 px-3 py-1 text-xs font-bold text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700">
                    <?= count($tagihan) ?> Item Tagihan
                </span>
            </div>

            <?php if (empty($tagihan)): ?>
                <div class="py-12 text-center text-gray-400 dark:text-gray-500">
                    <span class="material-symbols-outlined text-4xl block mb-2">request_quote</span>
                    Belum ada item tagihan yang ditetapkan. Silakan tambahkan item di panel samping.
                </div>
            <?php else: ?>
                <div class="pembiayaan-table-region overflow-x-auto max-h-[28rem] rounded-xl border border-gray-100 dark:border-gray-800" tabindex="0" role="region" aria-labelledby="heading-tagihan">
                    <table class="pembiayaan-table w-full text-left border-collapse">
                        <caption class="sr-only">Daftar item tagihan pembiayaan untuk <?= esc($siswa['nama_lengkap']) ?></caption>
                        <thead class="bg-gray-50 dark:bg-gray-900/95 border-b border-gray-200 dark:border-gray-700">
                            <tr class="text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                <th scope="col" class="py-3 px-4">Item Pembiayaan</th>
                                <th scope="col" class="py-3 px-4 text-right">Nominal</th>
                                <th scope="col" class="py-3 px-4 text-center">Status</th>
                                <th scope="col" class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-sm">
                            <?php foreach ($tagihan as $t): ?>
                                <tr class="transition hover:bg-gray-50/70 dark:hover:bg-white/[0.02] <?= $t['status_bayar'] === 'lunas' ? 'bg-emerald-50/25 dark:bg-emerald-500/[0.04]' : '' ?>">
                                    <td data-label="Item" class="py-3.5 px-4 font-semibold text-gray-900 dark:text-white">
                                        <div class="flex items-center justify-end md:justify-start gap-2.5">
                                            <span class="hidden md:flex h-8 w-8 shrink-0 items-center justify-center rounded-lg <?= $t['status_bayar'] === 'lunas' ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400' : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400' ?>">
                                                <span class="material-symbols-outlined text-base"><?= $t['status_bayar'] === 'lunas' ? 'check_circle' : 'hourglass_top' ?></span>
                                            </span>
                                            <span><?= esc($t['nama_item']) ?></span>
                                        </div>
                                    </td>
                                    <td data-label="Nominal" class="py-3.5 px-4 md:text-right font-mono tabular-nums font-bold text-gray-800 dark:text-gray-200">
                                        <?= format_rupiah($t['harga_satuan']) ?>
                                    </td>
                                    <td data-label="Status" class="py-3.5 px-4 md:text-center">
                                        <?php if ($t['status_bayar'] === 'lunas'): ?>
                                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 dark:bg-emerald-500/20 px-2.5 py-0.5 text-xs font-bold text-emerald-800 dark:text-emerald-300">
                                                <span class="material-symbols-outlined text-xs">check</span> Lunas
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center rounded-full bg-amber-50 dark:bg-amber-500/15 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:text-amber-400 border border-amber-200/60 dark:border-amber-500/20">
                                                Belum Lunas
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="Aksi" class="py-3.5 px-4 md:text-right">
                                        <?php if ($t['status_bayar'] !== 'lunas'): ?>
                                            <form action="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/tagihan/hapus') ?>" method="post" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tagihan ini?')">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id_tagihan" value="<?= $t['id_tagihan'] ?>">
                                                <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/15 transition" title="Hapus Tagihan" aria-label="Hapus tagihan <?= esc($t['nama_item']) ?>">
                                                    <span class="material-symbols-outlined text-base">delete</span>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-xs text-gray-400 dark:text-gray-600">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Riwayat Pembayaran Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="border-b border-gray-100 dark:border-gray-800 pb-4 mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 id="heading-riwayat" class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-600">history</span>
                        Riwayat Transaksi Pembayaran
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Log seluruh pembayaran yang sah dan tercatat di sistem</p>
                </div>
                <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 font-mono tabular-nums">
                    Total: <?= format_rupiah($totalLunas) ?>
                </span>
            </div>

            <?php if (empty($riwayatBayar)): ?>
                <div class="py-10 text-center text-gray-400 dark:text-gray-500">
                    <span class="material-symbols-outlined text-3xl block mb-1">payments</span>
                    Belum ada transaksi pembayaran yang dicatat.
                </div>
            <?php else: ?>
                <div class="pembiayaan-table-region overflow-x-auto max-h-[34rem] rounded-xl border border-gray-100 dark:border-gray-800" tabindex="0" role="region" aria-labelledby="heading-riwayat">
                    <table class="pembiayaan-table w-full text-left border-collapse">
                        <caption class="sr-only">Riwayat transaksi pembayaran untuk <?= esc($siswa['nama_lengkap']) ?></caption>
                        <thead class="bg-gray-50 dark:bg-gray-900/95 border-b border-gray-200 dark:border-gray-700">
                            <tr class="text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                <th scope="col" class="py-3 px-4">#</th>
                                <th scope="col" class="py-3 px-4">Tanggal &amp; Metode</th>
                                <th scope="col" class="py-3 px-4 text-right">Nominal</th>
                                <th scope="col" class="py-3 px-4">Bukti &amp; Catatan</th>
                                <th scope="col" class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-sm">
                            <?php $no = 1; foreach ($riwayatBayar as $bayar):
                                $bukti = !empty($bayar['bukti_pembayaran']) ? json_decode($bayar['bukti_pembayaran'], true) : [];
                            ?>
                                <tr class="align-top transition hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                    <td data-label="No" class="py-3.5 px-4 font-mono text-xs font-bold text-gray-500 dark:text-gray-400">
                                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-blue-600 text-[11px] font-bold text-white"><?= $no++ ?></span>
                                    </td>
                                    <td data-label="Tanggal & Metode" class="py-3.5 px-4">
                                        <p class="font-semibold text-gray-900 dark:text-white text-xs">
                                            <?= date('d/m/Y', strtotime($bayar['tanggal'])) ?> &bull; <?= esc($bayar['metode'] ?? 'Tunai') ?>
                                        </p>
                                        <?php if (!empty($bayar['diverifikasi_oleh'])): ?>
                                            <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">Oleh: <?= esc($bayar['diverifikasi_oleh']) ?></p>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="Nominal" class="py-3.5 px-4 md:text-right font-mono tabular-nums font-bold text-emerald-600 dark:text-emerald-400">
                                        <?= format_rupiah($bayar['jumlah']) ?>
                                    </td>
                                    <td data-label="Bukti & Catatan" class="py-3.5 px-4 td-stack-mobile">
                                        <?php if (!empty($bayar['keterangan'])): ?>
                                            <p class="text-xs text-gray-600 dark:text-gray-300 italic mb-2">"<?= esc($bayar['keterangan']) ?>"</p>
                                        <?php endif; ?>

                                        <?php if (!empty($bukti)): ?>
                                            <div class="flex flex-wrap gap-2 mb-2">
                                                <?php foreach ($bukti as $idx => $file): ?>
                                                    <div class="relative group">
                                                        <a href="<?= base_url('files/bukti-pembayaran/' . $file) ?>" target="_blank" class="block w-12 h-12 rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-blue-500 shadow-theme-xs transition">
                                                            <img src="<?= base_url('files/bukti-pembayaran/' . $file) ?>" alt="Bukti pembayaran" class="w-full h-full object-cover">
                                                        </a>
                                                        <form action="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/hapus-bukti') ?>" method="post" class="absolute -top-1.5 -right-1.5 opacity-100 md:opacity-0 md:group-hover:opacity-100 transition" onsubmit="return confirm('Hapus file bukti ini?')">
                                                            <?= csrf_field() ?>
                                                            <input type="hidden" name="id_pembayaran" value="<?= $bayar['id_pembayaran'] ?>">
                                                            <input type="hidden" name="index" value="<?= $idx ?>">
                                                            <button type="submit" class="bg-red-600 text-white rounded-full w-4 h-4 flex items-center justify-center text-[10px] hover:bg-red-700 shadow" title="Hapus bukti">
                                                                <span class="material-symbols-outlined text-[11px]">close</span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>

                                        <form action="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/upload-bukti') ?>" method="post" enctype="multipart/form-data" class="inline-flex items-center">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id_pembayaran" value="<?= $bayar['id_pembayaran'] ?>">
                                            <label class="inline-flex items-center gap-1 text-[11px] text-blue-600 dark:text-blue-400 hover:underline cursor-pointer font-semibold">
                                                <span class="material-symbols-outlined text-sm">add_a_photo</span>
                                                <span>Unggah Bukti</span>
                                                <input type="file" name="bukti_pembayaran[]" multiple accept="image/*" class="hidden" onchange="this.form.submit()">
                                            </label>
                                        </form>
                                    </td>
                                    <td data-label="Aksi" class="py-3.5 px-4 md:text-right">
                                        <form action="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/pembayaran/hapus') ?>" method="post" class="inline" onsubmit="return confirm('PERINGATAN: Membatalkan transaksi ini akan menghapus catatan pembayaran dan mengembalikan status tagihan terkait menjadi BELUM LUNAS. Lanjutkan?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id_pembayaran" value="<?= $bayar['id_pembayaran'] ?>">
                                            <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 dark:bg-red-500/15 dark:text-red-400 dark:hover:bg-red-500/25 px-2.5 py-1.5 text-xs font-semibold transition active:scale-[0.97]" title="Batalkan / Hapus Transaksi Ini">
                                                <span class="material-symbols-outlined text-xs">delete</span>
                                                <span>Batalkan</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Kolom Kanan (Sticky di Desktop): Tambah Tagihan & Form Catat Pembayaran -->
    <div class="space-y-6 lg:sticky lg:top-6">

        <!-- Card Tambah Tagihan -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="border-b border-gray-100 dark:border-gray-800 pb-4 mb-5">
                <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-600">add_task</span>
                    Tambah Tagihan Siswa
                </h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Tambahkan item pembiayaan baru untuk siswa ini</p>
            </div>

            <div class="space-y-4">
                <?php if (!empty($items)): ?>
                <form action="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/tagihan/tambah-semua') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-4 py-2.5 text-xs font-bold text-white shadow-theme-xs transition active:scale-[0.97]">
                        <span class="material-symbols-outlined text-base">done_all</span>
                        <span>Tambah Semua Item Tersedia (<?= count($items) ?>)</span>
                    </button>
                </form>
                <div class="relative flex py-1 items-center">
                    <div class="flex-grow border-t border-gray-100 dark:border-gray-800"></div>
                    <span class="flex-shrink mx-3 text-[11px] text-gray-400 uppercase font-semibold">Atau Pilih Satuan</span>
                    <div class="flex-grow border-t border-gray-100 dark:border-gray-800"></div>
                </div>
                <?php endif; ?>

                <form action="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/tagihan/tambah') ?>" method="post" class="space-y-4">
                    <?= csrf_field() ?>
                    <?php if (empty($items)): ?>
                        <div class="p-3 rounded-xl bg-gray-50 dark:bg-gray-800/60 border border-gray-200 dark:border-gray-700 text-xs text-gray-500 dark:text-gray-400 italic text-center">
                            Seluruh item yang tersedia sudah ditambahkan ke tagihan siswa.
                        </div>
                    <?php else: ?>
                        <div class="fl-field fl-field--no-icon">
                            <select name="item_id" id="item_id_select" required>
                                <option value="">-- Pilih Item Pembiayaan --</option>
                                <?php foreach ($items as $item): ?>
                                    <option value="<?= $item['id_item'] ?>"><?= esc($item['nama']) ?> - <?= format_rupiah($item['harga']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <label for="item_id_select">Pilih Item Pembiayaan</label>
                        </div>
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-xs font-bold text-white shadow-theme-xs transition active:scale-[0.97]">
                            <span class="material-symbols-outlined text-base">add</span>
                            <span>Tambah ke Tagihan</span>
                        </button>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Form Catat Pembayaran Resmi -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="border-b border-gray-100 dark:border-gray-800 pb-4 mb-5">
                <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-500">payments</span>
                    Catat Pembayaran
                </h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Pilih item yang dibayarkan dan simpan transaksi</p>
            </div>

            <?php if ($totalTagihan == 0): ?>
                <div class="py-8 text-center text-gray-500 dark:text-gray-400">
                    <span class="material-symbols-outlined text-4xl block mb-2 text-amber-500">assignment_late</span>
                    <p class="text-xs font-bold text-gray-800 dark:text-gray-200 mb-1">Belum Ada Item Tagihan</p>
                    <p class="text-xs">Tambahkan item tagihan siswa terlebih dahulu melalui pilihan di atas untuk mencatat pembayaran.</p>
                </div>
            <?php elseif (empty($unpaidItems)): ?>
                <div class="py-8 text-center text-emerald-600 dark:text-emerald-400">
                    <span class="material-symbols-outlined text-4xl block mb-2">check_circle</span>
                    <p class="text-xs font-bold">Semua tagihan sudah berstatus Lunas!</p>
                </div>
            <?php else: ?>
                <form action="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/bayar') ?>" method="post" enctype="multipart/form-data" id="formBayar" class="space-y-4">
                    <?= csrf_field() ?>
                    <input type="hidden" name="tagihan_ids" id="tagihanIdsHidden" value="">

                    <!-- Checklist Item Belum Lunas -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">Pilih Item yang Dibayar</label>
                            <label class="inline-flex items-center gap-1.5 cursor-pointer text-xs font-bold text-blue-600 dark:text-blue-400">
                                <input type="checkbox" id="checkAllUnpaid" class="h-3.5 w-3.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span>Pilih Semua</span>
                            </label>
                        </div>
                        <div class="space-y-2 max-h-52 overflow-y-auto pr-1">
                            <?php foreach ($unpaidItems as $unpaid): ?>
                                <label class="flex items-center justify-between p-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/60 dark:bg-gray-800/40 hover:border-blue-300 cursor-pointer transition select-unpaid-item">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <input type="checkbox" value="<?= $unpaid['id_tagihan'] ?>" data-harga="<?= $unpaid['harga_satuan'] ?>" class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 unpaid-check">
                                        <span class="text-xs font-semibold text-gray-800 dark:text-gray-200 truncate"><?= esc($unpaid['nama_item']) ?></span>
                                    </div>
                                    <span class="text-xs font-mono tabular-nums font-bold text-emerald-600 dark:text-emerald-400 shrink-0 ml-2">
                                        <?= format_rupiah($unpaid['harga_satuan']) ?>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Jumlah Bayar -->
                    <div>
                        <div class="fl-field fl-field--no-icon">
                            <input type="number" name="jumlah" id="inputJumlahBayar" required min="1" readonly placeholder="0"
                                   class="font-bold font-mono tabular-nums text-emerald-600 dark:text-emerald-400 bg-gray-100 dark:bg-gray-800/80">
                            <label for="inputJumlahBayar">Jumlah Nominal Pembayaran (Rp) *</label>
                        </div>
                        <p class="mt-1 text-[11px] text-gray-400">Nominal terhitung otomatis dari item yang dipilih di atas.</p>
                    </div>

                    <!-- Tanggal Bayar -->
                    <div class="fl-field fl-field--no-icon">
                        <input type="date" name="tanggal" id="inputTanggalBayar" required value="<?= date('Y-m-d') ?>">
                        <label for="inputTanggalBayar">Tanggal Transaksi *</label>
                    </div>

                    <!-- Metode Bayar -->
                    <div class="fl-field fl-field--no-icon">
                        <select name="metode" id="selectMetodeBayar">
                            <option value="Tunai">Tunai / Cash (Langsung di Sekolah)</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="QRIS">QRIS</option>
                        </select>
                        <label for="selectMetodeBayar">Metode Pembayaran</label>
                    </div>

                    <!-- Keterangan -->
                    <div class="fl-field fl-field--no-icon">
                        <textarea name="keterangan" id="inputKeteranganBayar" rows="2" placeholder="contoh: Pembayaran tahap 1..."></textarea>
                        <label for="inputKeteranganBayar">Catatan / Keterangan (Opsional)</label>
                    </div>

                    <!-- Upload Bukti -->
                    <div>
                        <label for="inputBuktiBayar" class="mb-2 block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">Bukti Pembayaran (Opsional)</label>
                        <input type="file" name="bukti_pembayaran[]" id="inputBuktiBayar" multiple accept="image/*"
                               class="w-full text-xs text-gray-500 dark:text-gray-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-600 hover:file:bg-blue-100 dark:file:bg-blue-500/15 dark:file:text-blue-400 file:cursor-pointer file:transition-colors">
                    </div>

                    <button type="submit" id="btnSubmitBayar"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-4 py-3 text-xs font-bold text-white shadow-theme-xs transition-all active:scale-[0.97]">
                        <span class="material-symbols-outlined text-base">savings</span>
                        <span>Catat Pembayaran Sekarang</span>
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <!-- Card Status Kuitansi -->
        <?php if ($statusLunas): ?>
            <div class="rounded-2xl border border-emerald-200/80 bg-emerald-50/60 dark:border-emerald-500/20 dark:bg-emerald-500/10 p-6 text-center shadow-theme-xs">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400 mx-auto mb-3">
                    <span class="material-symbols-outlined text-3xl">verified</span>
                </div>
                <h3 class="text-base font-bold text-emerald-900 dark:text-emerald-200 mb-1">Pembayaran Lunas!</h3>
                <p class="text-xs text-emerald-700 dark:text-emerald-400 mb-5 leading-relaxed">Seluruh tagihan pembiayaan telah dibayarkan penuh.</p>
                <a href="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/kuitansi') ?>" target="_blank"
                   class="inline-flex items-center justify-center gap-2 w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 px-4 py-2.5 text-xs font-bold text-white shadow-theme-xs transition active:scale-[0.97]">
                    <span class="material-symbols-outlined text-base">print</span>
                    <span>Cetak Kuitansi Resmi</span>
                </a>
            </div>
        <?php else: ?>
            <div class="rounded-2xl border border-amber-200/80 bg-amber-50/60 dark:border-amber-500/20 dark:bg-amber-500/10 p-6 text-center shadow-theme-xs">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-100 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400 mx-auto mb-3">
                    <span class="material-symbols-outlined text-3xl">pending_actions</span>
                </div>
                <h3 class="text-base font-bold text-amber-900 dark:text-amber-200 mb-1">Tagihan Belum Lunas</h3>
                <p class="text-xs text-amber-700 dark:text-amber-400 leading-relaxed">
                    Masih ada <b><?= count($unpaidItems) ?> item</b> yang belum diselesaikan. Kuitansi resmi dapat dicetak setelah status tagihan lunas.
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Logic Checklist Item Belum Lunas & Hitung Total Bayar
const checkAllUnpaid = document.getElementById('checkAllUnpaid');
const inputJumlahBayar = document.getElementById('inputJumlahBayar');
const tagihanIdsHidden = document.getElementById('tagihanIdsHidden');
const unpaidChecks = document.querySelectorAll('.unpaid-check');
const formBayar = document.getElementById('formBayar');
const btnSubmitBayar = document.getElementById('btnSubmitBayar');

function kalkulasiTotalBayar() {
    let total = 0;
    let ids = [];
    unpaidChecks.forEach(cb => {
        if (cb.checked) {
            total += parseInt(cb.dataset.harga) || 0;
            ids.push(cb.value);
            cb.closest('.select-unpaid-item').classList.add('border-emerald-500', 'bg-emerald-50/50', 'dark:bg-emerald-500/15');
        } else {
            cb.closest('.select-unpaid-item').classList.remove('border-emerald-500', 'bg-emerald-50/50', 'dark:bg-emerald-500/15');
        }
    });

    if (inputJumlahBayar) inputJumlahBayar.value = total;
    if (tagihanIdsHidden) tagihanIdsHidden.value = ids.join(',');

    if (checkAllUnpaid) {
        checkAllUnpaid.checked = unpaidChecks.length > 0 && [...unpaidChecks].every(cb => cb.checked);
    }
}

if (checkAllUnpaid) {
    checkAllUnpaid.addEventListener('change', function() {
        unpaidChecks.forEach(cb => { cb.checked = this.checked; });
        kalkulasiTotalBayar();
    });
}

unpaidChecks.forEach(cb => {
    cb.addEventListener('change', kalkulasiTotalBayar);
});

if (unpaidChecks.length > 0) {
    unpaidChecks.forEach(cb => { cb.checked = true; });
    kalkulasiTotalBayar();
}

// Client-Side Double-Submit Guard
if (formBayar) {
    formBayar.addEventListener('submit', function(e) {
        if (parseInt(inputJumlahBayar.value) <= 0) {
            e.preventDefault();
            alert('Pilih setidaknya satu item tagihan yang akan dibayar.');
            return false;
        }

        if (btnSubmitBayar) {
            btnSubmitBayar.disabled = true;
            btnSubmitBayar.classList.add('opacity-75', 'cursor-not-allowed');
            btnSubmitBayar.innerHTML = '<span class="material-symbols-outlined animate-spin text-base mr-1">progress_activity</span> Menyimpan Transaksi...';
        }
    });
}
</script>

<?= $this->endSection() ?>
