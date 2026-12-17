<?= $this->extend('layouts/verifikator') ?>

<?= $this->section('title') ?>Data Pembiayaan Siswa<?= $this->endSection() ?>
<?= $this->section('page_title') ?>
<span class="material-symbols-outlined text-brand-500 mr-1">account_balance_wallet</span> Data Pembiayaan Siswa
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    dialog.pembiayaan-dialog[open] {
        margin: auto;
        padding: 0;
        border: none;
        background: transparent;
        max-width: 42rem;
        width: calc(100% - 2rem);
        max-height: 90dvh;
        overflow: visible;
    }
    dialog.pembiayaan-dialog:modal {
        overscroll-behavior: contain;
    }
    dialog.pembiayaan-dialog::backdrop {
        overflow: hidden;
        overscroll-behavior: contain;
        background: rgba(17, 24, 39, 0.6);
        backdrop-filter: blur(4px);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$totalSiswa = count($siswaList ?? []);
$sumTagihan = 0;
$sumLunas = 0;
$countLunas = 0;
$countBelum = 0;
$countKosong = 0;

foreach (($siswaList ?? []) as $row) {
    $t = (int) ($row['totalTagihan'] ?? 0);
    $l = (int) ($row['totalLunas'] ?? 0);
    $sumTagihan += $t;
    $sumLunas += $l;
    if (!empty($row['statusLunas'])) {
        $countLunas++;
    } elseif ($t > 0) {
        $countBelum++;
    } else {
        $countKosong++;
    }
}
$persenTerkumpul = $sumTagihan > 0 ? min(100, (int) round(($sumLunas / $sumTagihan) * 100)) : 0;
?>

<!-- Flash Message Notifications -->
<?php if (session()->getFlashdata('success')) : ?>
    <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs sm:text-sm text-emerald-800 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300">
        <span class="material-symbols-outlined text-xl text-emerald-500">check_circle</span>
        <span><?= session()->getFlashdata('success') ?></span>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')) : ?>
    <div class="mb-5 flex items-center gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs sm:text-sm text-rose-800 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300">
        <span class="material-symbols-outlined text-xl text-rose-500">error</span>
        <span><?= session()->getFlashdata('error') ?></span>
    </div>
<?php endif; ?>

<!-- 4 KPI Summary Cards -->
<div class="mb-6 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
    <div class="rounded-2xl border border-gray-200/80 bg-white p-4 sm:p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">Total Siswa</span>
            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                <span class="material-symbols-outlined text-lg">groups</span>
            </span>
        </div>
        <p class="mt-2 text-xl sm:text-2xl font-extrabold text-gray-900 dark:text-white tabular-nums"><?= number_format($totalSiswa) ?></p>
        <p class="mt-0.5 text-[11px] text-gray-500 dark:text-gray-400"><?= number_format($countKosong) ?> belum ada tagihan</p>
    </div>

    <div class="rounded-2xl border border-gray-200/80 bg-white p-4 sm:p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">Total Tagihan</span>
            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400">
                <span class="material-symbols-outlined text-lg">receipt_long</span>
            </span>
        </div>
        <p class="mt-2 text-lg sm:text-xl font-extrabold font-mono text-gray-900 dark:text-white tabular-nums truncate"><?= format_rupiah($sumTagihan) ?></p>
        <p class="mt-0.5 text-[11px] text-gray-500 dark:text-gray-400">Akumulasi tagihan aktif</p>
    </div>

    <div class="rounded-2xl border border-gray-200/80 bg-white p-4 sm:p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">Terkumpul</span>
            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400">
                <span class="material-symbols-outlined text-lg">payments</span>
            </span>
        </div>
        <p class="mt-2 text-lg sm:text-xl font-extrabold font-mono text-emerald-600 dark:text-emerald-400 tabular-nums truncate"><?= format_rupiah($sumLunas) ?></p>
        <p class="mt-0.5 text-[11px] text-emerald-600 dark:text-emerald-400 font-semibold"><?= $persenTerkumpul ?>% dari total tagihan</p>
    </div>

    <div class="rounded-2xl border border-gray-200/80 bg-white p-4 sm:p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">Status Lunas</span>
            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-400">
                <span class="material-symbols-outlined text-lg">verified</span>
            </span>
        </div>
        <p class="mt-2 text-xl sm:text-2xl font-extrabold text-gray-900 dark:text-white tabular-nums"><?= number_format($countLunas) ?> <span class="text-xs font-semibold text-gray-400">/ <?= number_format($totalSiswa) ?></span></p>
        <p class="mt-0.5 text-[11px] text-amber-600 dark:text-amber-400 font-semibold"><?= number_format($countBelum) ?> masih menunggu pelunasan</p>
    </div>
</div>

<!-- Main Card -->
<div class="rounded-2xl border border-gray-200/80 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]">
    <!-- Header & Primary Actions -->
    <div class="border-b border-gray-100 px-4 py-4 sm:px-6 dark:border-gray-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-base font-bold tracking-tight text-gray-900 dark:text-white">Daftar Siswa &amp; Status Pembayaran</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Kelola tagihan, catat transaksi pembayaran, dan cetak kuitansi resmi.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" id="btnBukaModalBayarUmum"
                    class="inline-flex flex-1 sm:flex-none items-center justify-center gap-1.5 h-9 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-3.5 text-xs font-bold text-white shadow-theme-xs transition active:scale-[0.98]">
                <span class="material-symbols-outlined text-base">add_card</span>
                <span>Input Pembayaran</span>
            </button>

            <form action="<?= base_url('verifikator/pembiayaan/tambah-semua-siswa') ?>" method="post" onsubmit="return confirm('Tambahkan semua item pembiayaan aktif ke SEMUA calon siswa?')" class="flex-1 sm:flex-none">
                <?= csrf_field() ?>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 h-9 rounded-xl bg-brand-500 hover:bg-brand-600 px-3.5 text-xs font-bold text-white shadow-theme-xs transition active:scale-[0.98]">
                    <span class="material-symbols-outlined text-base">playlist_add_check</span>
                    <span>Terapkan Biaya Massal</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Toolbar: Status Pills + Search -->
    <div class="border-b border-gray-100 px-4 py-3.5 sm:px-6 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900/20 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5" id="statusFilterPills" role="group" aria-label="Filter status pembayaran">
            <?php
            $pills = [
                'all'    => ['label' => 'Semua', 'count' => $totalSiswa],
                'belum'  => ['label' => 'Belum Lunas', 'count' => $countBelum],
                'lunas'  => ['label' => 'Lunas', 'count' => $countLunas],
                'kosong' => ['label' => 'Belum Ada Tagihan', 'count' => $countKosong],
            ];
            foreach ($pills as $val => $pill):
                $isDefault = $val === 'all';
            ?>
                <button type="button"
                        data-filter="<?= $val ?>"
                        class="status-pill inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all <?= $isDefault ? 'bg-gray-900 text-white dark:bg-white dark:text-gray-900 shadow-xs' : 'bg-white dark:bg-gray-800/80 text-gray-600 dark:text-gray-300 border border-gray-200/80 dark:border-gray-700 hover:border-gray-300' ?>">
                    <span><?= esc($pill['label']) ?></span>
                    <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold tabular-nums <?= $isDefault ? 'bg-white/20 text-inherit' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200' ?>">
                        <?= number_format($pill['count']) ?>
                    </span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="relative w-full lg:w-72">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg pointer-events-none">search</span>
            <input type="text" id="searchTableInput" placeholder="Cari nama atau no. pendaftaran..."
                   class="w-full h-9 rounded-xl border border-gray-200 bg-white pl-9 pr-3 text-xs text-gray-800 placeholder-gray-400 outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/15 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 transition">
        </div>
    </div>

    <!-- Adaptive Table (Card Grid on < lg, Sticky Header Table on >= lg) -->
    <div tabindex="0" role="region" aria-labelledby="pembiayaan-table-caption" class="w-full overflow-x-auto">
        <table class="block lg:table w-full text-left border-collapse" id="tableSiswaPembiayaan">
            <caption id="pembiayaan-table-caption" class="sr-only">Daftar Status Pembiayaan Calon Siswa</caption>
            <thead class="hidden lg:table-header-group sticky top-0 z-10 bg-gray-50/95 dark:bg-gray-900/90 backdrop-blur-xs border-b border-gray-200/80 dark:border-gray-800">
                <tr class="text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    <th scope="col" class="py-3 pl-5 pr-2 w-12">No</th>
                    <th scope="col" class="py-3 px-3">Siswa</th>
                    <th scope="col" class="py-3 px-3 text-right">Tagihan</th>
                    <th scope="col" class="py-3 px-3 text-right">Terbayar</th>
                    <th scope="col" class="py-3 px-3 w-36">Progres</th>
                    <th scope="col" class="py-3 px-3 text-center">Status</th>
                    <th scope="col" class="py-3 pl-3 pr-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="block lg:table-row-group divide-y divide-gray-100 dark:divide-gray-800 text-xs sm:text-[13px]" id="tbodySiswa">
                <?php if (empty($siswaList)): ?>
                    <tr class="block lg:table-row">
                        <td colspan="7" class="block lg:table-cell py-14 text-center text-gray-400 dark:text-gray-500">
                            <span class="material-symbols-outlined text-4xl block mb-2 text-gray-300 dark:text-gray-600">inbox</span>
                            Belum ada data siswa.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($siswaList as $s):
                        $inisial = mb_strtoupper(mb_substr(trim($s['nama_lengkap']), 0, 1)) ?: 'S';
                        $t = (int) ($s['totalTagihan'] ?? 0);
                        $l = (int) ($s['totalLunas'] ?? 0);
                        $pct = $t > 0 ? min(100, (int) round(($l / $t) * 100)) : 0;
                        $statusClass = $s['statusLunas'] ? 'lunas' : ($t > 0 ? 'belum' : 'kosong');
                    ?>
                        <tr class="row-siswa grid grid-cols-2 gap-x-3 gap-y-2.5 p-4 lg:table-row lg:p-0 hover:bg-gray-50/70 dark:hover:bg-white/[0.02] transition-colors"
                            data-nama="<?= esc(strtolower($s['nama_lengkap'])) ?>"
                            data-nodaftar="<?= esc(strtolower($s['no_pendaftaran'])) ?>"
                            data-status="<?= $statusClass ?>">

                            <td class="hidden lg:table-cell py-3.5 pl-5 pr-2 font-mono text-gray-400 dark:text-gray-500 text-xs"><?= $no++ ?></td>

                            <!-- Siswa -->
                            <td class="col-span-2 lg:table-cell lg:py-3.5 lg:px-3 min-w-0">
                                <div class="flex items-center justify-between gap-2 lg:justify-start">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="h-9 w-9 rounded-full bg-brand-50 dark:bg-brand-500/15 text-brand-600 dark:text-brand-400 flex items-center justify-center font-bold text-xs shrink-0">
                                            <?= esc($inisial) ?>
                                        </div>
                                        <div class="min-w-0">
                                            <a href="<?= base_url('verifikator/pembiayaan/siswa/' . $s['id_siswa']) ?>" class="font-bold text-gray-900 dark:text-white hover:text-brand-600 truncate block">
                                                <?= esc($s['nama_lengkap']) ?>
                                            </a>
                                            <span class="text-[11px] font-mono text-gray-500 dark:text-gray-400"><?= esc($s['no_pendaftaran']) ?></span>
                                        </div>
                                    </div>
                                    <!-- Mobile Status Badge -->
                                    <div class="lg:hidden shrink-0">
                                        <?php if ($s['statusLunas']): ?>
                                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400">Lunas</span>
                                        <?php elseif ($t > 0): ?>
                                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">Belum Lunas</span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-0.5 text-[11px] font-semibold text-gray-500 dark:bg-gray-800 dark:text-gray-400">Kosong</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>

                            <!-- Tagihan -->
                            <td class="col-span-1 rounded-xl bg-gray-50/80 dark:bg-gray-800/40 p-2.5 lg:bg-transparent lg:dark:bg-transparent lg:rounded-none lg:p-0 lg:table-cell lg:py-3.5 lg:px-3 lg:text-right font-mono font-bold text-gray-900 dark:text-white tabular-nums">
                                <span class="lg:hidden block text-[10px] font-sans font-semibold uppercase tracking-wider text-gray-400 mb-0.5">Total Tagihan</span>
                                <?= format_rupiah($t) ?>
                            </td>

                            <!-- Terbayar -->
                            <td class="col-span-1 rounded-xl bg-gray-50/80 dark:bg-gray-800/40 p-2.5 lg:bg-transparent lg:dark:bg-transparent lg:rounded-none lg:p-0 lg:table-cell lg:py-3.5 lg:px-3 lg:text-right font-mono font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">
                                <span class="lg:hidden block text-[10px] font-sans font-semibold uppercase tracking-wider text-gray-400 mb-0.5">Terbayar</span>
                                <?= format_rupiah($l) ?>
                            </td>

                            <!-- Progres -->
                            <td class="col-span-2 lg:table-cell lg:py-3.5 lg:px-3">
                                <div class="flex items-center gap-2">
                                    <div class="h-1.5 flex-1 rounded-full bg-gray-100 dark:bg-gray-800 overflow-hidden">
                                        <div class="h-full rounded-full <?= $s['statusLunas'] ? 'bg-emerald-500' : 'bg-brand-500' ?>" style="width: <?= $pct ?>%"></div>
                                    </div>
                                    <span class="text-[11px] font-mono font-bold text-gray-500 dark:text-gray-400 tabular-nums"><?= $pct ?>%</span>
                                </div>
                            </td>

                            <!-- Status Desktop -->
                            <td class="hidden lg:table-cell py-3.5 px-3 text-center whitespace-nowrap">
                                <?php if ($s['statusLunas']): ?>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-500/20">
                                        <span class="material-symbols-outlined text-xs">check_circle</span> Lunas
                                    </span>
                                <?php elseif ($t > 0): ?>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-700 dark:bg-amber-500/15 dark:text-amber-400 border border-amber-200/50 dark:border-amber-500/20">
                                        <span class="material-symbols-outlined text-xs">hourglass_top</span> Belum Lunas
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-0.5 text-[11px] font-semibold text-gray-500 dark:bg-gray-800 dark:text-gray-400 border border-gray-200 dark:border-gray-700">
                                        Belum Ada Tagihan
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- Aksi -->
                            <td class="col-span-2 lg:table-cell lg:py-3.5 lg:pl-3 lg:pr-5 lg:text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button"
                                            class="btn-bayar-row flex-1 lg:flex-none inline-flex items-center justify-center gap-1 h-8 rounded-lg bg-emerald-50 px-3 text-xs font-bold text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-500/15 dark:text-emerald-400 dark:hover:bg-emerald-500/25 transition active:scale-95"
                                            data-id="<?= $s['id_siswa'] ?>"
                                            data-nama="<?= esc($s['nama_lengkap']) ?>"
                                            data-nodaftar="<?= esc($s['no_pendaftaran']) ?>"
                                            title="Input Transaksi Pembayaran">
                                        <span class="material-symbols-outlined text-sm">payments</span>
                                        <span>Bayar</span>
                                    </button>

                                    <?php if ($s['statusLunas']): ?>
                                        <a href="<?= base_url('verifikator/pembiayaan/siswa/' . $s['id_siswa'] . '/kuitansi') ?>" target="_blank"
                                           class="inline-flex items-center justify-center h-8 w-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-500/15 dark:text-blue-400 transition"
                                           title="Cetak Kuitansi">
                                            <span class="material-symbols-outlined text-sm">print</span>
                                        </a>
                                    <?php endif; ?>

                                    <a href="<?= base_url('verifikator/pembiayaan/siswa/' . $s['id_siswa']) ?>"
                                       class="inline-flex items-center justify-center h-8 w-8 rounded-lg bg-gray-100 text-gray-600 hover:bg-brand-50 hover:text-brand-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-brand-500/15 dark:hover:text-brand-400 transition"
                                       title="Lihat Detail &amp; Checklist Tagihan">
                                        <span class="material-symbols-outlined text-sm">visibility</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Native <dialog> Input Pembayaran -->
<dialog id="modalInputBayar" closedby="any" aria-labelledby="modalInputBayarTitle" class="pembiayaan-dialog">
    <div class="w-full max-h-[90dvh] overflow-y-auto rounded-2xl border border-gray-200 bg-white shadow-2xl dark:border-gray-800 dark:bg-gray-900">
        <!-- Modal Header -->
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/40">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400">
                    <span class="material-symbols-outlined text-xl">payments</span>
                </div>
                <div>
                    <h1 id="modalInputBayarTitle" class="text-base font-bold text-gray-900 dark:text-white">Catat Pembayaran Siswa</h1>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400">Pilih siswa dan item tagihan yang dibayarkan</p>
                </div>
            </div>
            <button type="button" id="btnTutupModalBayar" aria-label="Tutup dialog" class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-800 dark:hover:text-gray-200 transition">
                <span class="material-symbols-outlined text-xl">close</span>
            </button>
        </div>

        <!-- Modal Form Body -->
        <form id="formInputBayarModal" action="" method="post" enctype="multipart/form-data" class="p-6 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="tagihan_ids" id="modalTagihanIdsHidden" value="">

            <div class="relative">
                <select id="selectSiswaModal" class="sr-only" tabindex="-1" aria-hidden="true">
                    <option value="">-- Pilih Calon Siswa --</option>
                    <?php if (!empty($siswaList)): ?>
                        <?php foreach ($siswaList as $s): ?>
                            <option value="<?= $s['id_siswa'] ?>">
                                <?= esc($s['no_pendaftaran']) ?> - <?= esc($s['nama_lengkap']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>

                <div class="fl-field fl-field--no-icon">
                    <input type="text" id="searchSiswaModal" autocomplete="off" autofocus
                           placeholder="Ketik no. pendaftaran atau nama..."
                           role="combobox" aria-expanded="false" aria-controls="listboxSiswaModal" aria-autocomplete="list"
                           class="!pr-16">
                    <label for="searchSiswaModal">Pilih Calon Siswa <span class="text-red-500">*</span></label>
                    <button type="button" id="btnClearSiswaModal" aria-label="Hapus pilihan siswa"
                            class="hidden absolute right-9 top-1/2 -translate-y-1/2 p-1 rounded-md text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <span class="material-symbols-outlined text-base">close</span>
                    </button>
                    <button type="button" id="btnToggleSiswaList" aria-label="Buka daftar siswa" tabindex="-1"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 rounded-md text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <span class="material-symbols-outlined text-lg">expand_more</span>
                    </button>
                </div>

                <ul id="listboxSiswaModal" role="listbox"
                    class="hidden absolute left-0 right-0 top-full z-30 mt-1 max-h-60 overflow-y-auto rounded-xl border border-gray-200 bg-white py-1 shadow-lg dark:border-gray-700 dark:bg-gray-900"></ul>
            </div>

            <div id="modalLoadingState" class="hidden py-6 text-center text-gray-400">
                <span class="material-symbols-outlined animate-spin text-2xl text-brand-500">progress_activity</span>
                <p class="text-xs mt-1">Mengambil rincian tagihan...</p>
            </div>

            <div id="modalTagihanContainer" class="space-y-4">
                <div id="modalSiswaBanner" class="hidden rounded-xl border border-blue-100 bg-blue-50/60 p-3.5 text-xs dark:border-blue-500/20 dark:bg-blue-500/10">
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <span class="text-gray-500 dark:text-gray-400 block text-[10px] uppercase font-bold">No. Daftar</span>
                            <span id="bannerNoDaftar" class="font-mono font-bold text-gray-900 dark:text-white">-</span>
                        </div>
                        <div>
                            <span class="text-gray-500 dark:text-gray-400 block text-[10px] uppercase font-bold">Total Tagihan</span>
                            <span id="bannerTotalTagihan" class="font-mono font-bold text-gray-900 dark:text-white">Rp 0</span>
                        </div>
                        <div>
                            <span class="text-gray-500 dark:text-gray-400 block text-[10px] uppercase font-bold">Sisa Tagihan</span>
                            <span id="bannerSisaTagihan" class="font-mono font-bold text-rose-600 dark:text-rose-400">Rp 0</span>
                        </div>
                    </div>
                </div>

                <div id="modalNoTagihanAlert" class="hidden rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs dark:border-amber-500/20 dark:bg-amber-500/10">
                    <div class="flex items-start gap-2.5 text-amber-800 dark:text-amber-300">
                        <span class="material-symbols-outlined text-lg shrink-0">warning</span>
                        <div>
                            <p class="font-bold">Siswa belum memiliki tagihan pembiayaan.</p>
                            <p class="mt-0.5 text-[11px]">Gunakan tombol <strong>Terapkan Biaya Massal</strong> atau buka halaman detail siswa untuk menambahkan tagihan terlebih dahulu.</p>
                        </div>
                    </div>
                </div>

                <div id="modalUnpaidSection" class="hidden">
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">Checklist Item yang Dibayar</label>
                        <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600 dark:text-brand-400 cursor-pointer">
                            <input type="checkbox" id="modalCheckAllUnpaid" class="h-3.5 w-3.5 rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                            <span>Pilih Semua</span>
                        </label>
                    </div>
                    <div id="modalUnpaidList" class="space-y-2 max-h-44 overflow-y-auto pr-1 border border-gray-100 dark:border-gray-800 rounded-xl p-2 bg-gray-50/40 dark:bg-gray-800/20"></div>
                </div>

                <div id="modalSudahLunasAlert" class="hidden rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-center text-xs dark:border-emerald-500/20 dark:bg-emerald-500/10">
                    <span class="material-symbols-outlined text-2xl text-emerald-500 mb-1">verified</span>
                    <p class="font-bold text-emerald-800 dark:text-emerald-300">Seluruh tagihan siswa ini sudah LUNAS!</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <div class="fl-field fl-field--no-icon">
                            <input type="number" name="jumlah" id="modalInputJumlah" required min="1" class="font-bold font-mono" placeholder="contoh: 500000">
                            <label for="modalInputJumlah">Jumlah Bayar (Rp) <span class="text-red-500">*</span></label>
                        </div>
                        <p class="mt-1 text-[10px] text-gray-400">Terhitung otomatis dari item yang dipilih.</p>
                    </div>

                    <div class="fl-field fl-field--no-icon">
                        <input type="date" id="modalInputTanggal" name="tanggal" required value="<?= date('Y-m-d') ?>">
                        <label for="modalInputTanggal">Tanggal Transaksi <span class="text-red-500">*</span></label>
                    </div>
                </div>

                <div class="fl-field fl-field--no-icon">
                    <select id="modalInputMetode" name="metode" class="cursor-pointer">
                        <option value="Tunai">Tunai / Cash (Langsung di Sekolah)</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                    <label for="modalInputMetode">Metode Pembayaran</label>
                </div>

                <div class="fl-field fl-field--no-icon">
                    <input type="text" id="modalInputKeterangan" name="keterangan" placeholder="contoh: Pembayaran seragam &amp; infak tahap 1">
                    <label for="modalInputKeterangan">Catatan / Keterangan (Opsional)</label>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">Unggah Bukti Transaksi (Opsional)</label>
                    <input type="file" name="bukti_pembayaran[]" multiple accept="image/*,application/pdf"
                           class="w-full text-xs text-gray-500 dark:text-gray-400 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-600 hover:file:bg-brand-100 dark:file:bg-brand-500/15 dark:file:text-brand-400 file:cursor-pointer">
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-gray-100 dark:border-gray-800">
                <button type="button" id="btnBatalModalBayar" class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 transition">
                    Batal
                </button>
                <button type="submit" id="btnSubmitModalBayar" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-5 py-2.5 text-xs font-bold text-white shadow-theme-xs transition active:scale-95">
                    <span class="material-symbols-outlined text-base">save</span>
                    <span>Simpan Pembayaran</span>
                </button>
            </div>
        </form>
    </div>
</dialog>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- 1. Quick Table Filter & Search ---
    const searchInput = document.getElementById('searchTableInput');
    const pills = document.querySelectorAll('.status-pill');
    const rows = document.querySelectorAll('.row-siswa');
    let activeStatus = 'all';

    function filterTable() {
        const query = (searchInput ? searchInput.value : '').toLowerCase().trim();
        rows.forEach(row => {
            const nama = row.dataset.nama || '';
            const nodaftar = row.dataset.nodaftar || '';
            const rowStatus = row.dataset.status || '';
            const matchQuery = !query || nama.includes(query) || nodaftar.includes(query);
            const matchStatus = activeStatus === 'all' || rowStatus === activeStatus;
            row.style.display = (matchQuery && matchStatus) ? '' : 'none';
        });
    }

    if (searchInput) searchInput.addEventListener('input', filterTable);
    pills.forEach(pill => {
        pill.addEventListener('click', function() {
            activeStatus = this.dataset.filter || 'all';
            pills.forEach(p => {
                const isSel = p === this;
                p.className = 'status-pill inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all ' + (isSel
                    ? 'bg-gray-900 text-white dark:bg-white dark:text-gray-900 shadow-xs'
                    : 'bg-white dark:bg-gray-800/80 text-gray-600 dark:text-gray-300 border border-gray-200/80 dark:border-gray-700 hover:border-gray-300');
            });
            filterTable();
        });
    });

    // --- 2. Native <dialog> Logic ---
    const modal = document.getElementById('modalInputBayar');
    const btnBukaModalUmum = document.getElementById('btnBukaModalBayarUmum');
    const btnTutupModal = document.getElementById('btnTutupModalBayar');
    const btnBatalModal = document.getElementById('btnBatalModalBayar');
    const selectSiswa = document.getElementById('selectSiswaModal');
    const searchSiswaInput = document.getElementById('searchSiswaModal');
    const listboxSiswa = document.getElementById('listboxSiswaModal');
    const btnClearSiswa = document.getElementById('btnClearSiswaModal');
    const btnToggleSiswa = document.getElementById('btnToggleSiswaList');
    const formModal = document.getElementById('formInputBayarModal');
    const loadingState = document.getElementById('modalLoadingState');

    const bannerSiswa = document.getElementById('modalSiswaBanner');
    const bannerNoDaftar = document.getElementById('bannerNoDaftar');
    const bannerTotalTagihan = document.getElementById('bannerTotalTagihan');
    const bannerSisaTagihan = document.getElementById('bannerSisaTagihan');

    const noTagihanAlert = document.getElementById('modalNoTagihanAlert');
    const sudahLunasAlert = document.getElementById('modalSudahLunasAlert');
    const unpaidSection = document.getElementById('modalUnpaidSection');
    const unpaidList = document.getElementById('modalUnpaidList');
    const checkAllUnpaid = document.getElementById('modalCheckAllUnpaid');
    const inputJumlah = document.getElementById('modalInputJumlah');
    const tagihanIdsHidden = document.getElementById('modalTagihanIdsHidden');
    const btnSubmit = document.getElementById('btnSubmitModalBayar');

    const siswaOptions = selectSiswa
        ? [...selectSiswa.options].filter(o => o.value !== '').map(o => ({ value: o.value, text: o.text.trim() }))
        : [];
    let activeOptionIndex = -1;

    function syncClearBtn() {
        if (btnClearSiswa && searchSiswaInput) {
            btnClearSiswa.classList.toggle('hidden', !searchSiswaInput.value);
        }
    }

    function closeSiswaListbox() {
        if (!listboxSiswa || !searchSiswaInput) return;
        listboxSiswa.classList.add('hidden');
        searchSiswaInput.setAttribute('aria-expanded', 'false');
        activeOptionIndex = -1;
    }

    function selectSiswaOption(value, text) {
        if (!selectSiswa || !searchSiswaInput) return;
        selectSiswa.value = value;
        searchSiswaInput.value = text;
        syncClearBtn();
        closeSiswaListbox();
        selectSiswa.dispatchEvent(new Event('change'));
    }

    function renderSiswaListbox(query = '') {
        if (!listboxSiswa || !searchSiswaInput) return;
        const q = query.trim().toLowerCase();
        const matches = q
            ? siswaOptions.filter(o => o.text.toLowerCase().includes(q))
            : siswaOptions;

        listboxSiswa.innerHTML = '';
        activeOptionIndex = -1;

        if (matches.length === 0) {
            const empty = document.createElement('li');
            empty.className = 'px-3.5 py-2.5 text-xs text-gray-400 italic';
            empty.textContent = 'Siswa tidak ditemukan';
            listboxSiswa.appendChild(empty);
        } else {
            matches.forEach((opt, idx) => {
                const li = document.createElement('li');
                li.setAttribute('role', 'option');
                li.dataset.value = opt.value;
                const isSelected = selectSiswa && selectSiswa.value === opt.value;
                li.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                li.className = 'px-3.5 py-2 text-xs cursor-pointer transition flex items-center justify-between ' +
                    (isSelected
                        ? 'bg-brand-50 text-brand-700 font-semibold dark:bg-brand-500/15 dark:text-brand-300'
                        : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800');
                li.textContent = opt.text;
                li.addEventListener('mousedown', (e) => {
                    e.preventDefault();
                    selectSiswaOption(opt.value, opt.text);
                });
                listboxSiswa.appendChild(li);
            });
        }

        listboxSiswa.classList.remove('hidden');
        searchSiswaInput.setAttribute('aria-expanded', 'true');
    }

    function updateActiveOption(items) {
        items.forEach((el, i) => {
            el.classList.toggle('bg-gray-100', i === activeOptionIndex);
            el.classList.toggle('dark:bg-gray-800', i === activeOptionIndex);
        });
        if (items[activeOptionIndex]) {
            items[activeOptionIndex].scrollIntoView({ block: 'nearest' });
        }
    }

    if (searchSiswaInput) {
        searchSiswaInput.addEventListener('focus', () => renderSiswaListbox(selectSiswa.value ? '' : searchSiswaInput.value));
        searchSiswaInput.addEventListener('input', () => {
            if (selectSiswa.value) {
                selectSiswa.value = '';
                resetModalDetails();
            }
            syncClearBtn();
            renderSiswaListbox(searchSiswaInput.value);
        });
        searchSiswaInput.addEventListener('blur', () => {
            setTimeout(closeSiswaListbox, 120);
        });
        searchSiswaInput.addEventListener('keydown', (e) => {
            if (!listboxSiswa || listboxSiswa.classList.contains('hidden')) {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    renderSiswaListbox(searchSiswaInput.value);
                }
                return;
            }
            const items = [...listboxSiswa.querySelectorAll('li[role="option"]')];
            if (e.key === 'ArrowDown' && items.length) {
                e.preventDefault();
                activeOptionIndex = (activeOptionIndex + 1) % items.length;
                updateActiveOption(items);
            } else if (e.key === 'ArrowUp' && items.length) {
                e.preventDefault();
                activeOptionIndex = (activeOptionIndex - 1 + items.length) % items.length;
                updateActiveOption(items);
            } else if (e.key === 'Enter' && items.length) {
                e.preventDefault();
                const target = items[activeOptionIndex >= 0 ? activeOptionIndex : 0];
                if (target) selectSiswaOption(target.dataset.value, target.textContent);
            } else if (e.key === 'Escape') {
                e.preventDefault();
                e.stopPropagation();
                closeSiswaListbox();
            }
        });
    }

    if (btnClearSiswa) {
        btnClearSiswa.addEventListener('click', () => {
            if (selectSiswa) selectSiswa.value = '';
            if (searchSiswaInput) {
                searchSiswaInput.value = '';
                searchSiswaInput.focus();
            }
            syncClearBtn();
            resetModalDetails();
            renderSiswaListbox('');
        });
    }

    if (btnToggleSiswa) {
        btnToggleSiswa.addEventListener('click', () => {
            if (listboxSiswa && !listboxSiswa.classList.contains('hidden')) {
                closeSiswaListbox();
            } else if (searchSiswaInput) {
                searchSiswaInput.focus();
                renderSiswaListbox('');
            }
        });
    }

    function openModal(preselectId = '') {
        if (!modal) return;
        modal.showModal();
        closeSiswaListbox();

        if (preselectId && selectSiswa) {
            selectSiswa.value = preselectId;
            const found = siswaOptions.find(o => o.value === String(preselectId));
            if (searchSiswaInput) searchSiswaInput.value = found ? found.text : '';
            syncClearBtn();
            loadSiswaTagihan(preselectId);
        } else {
            if (selectSiswa) selectSiswa.value = '';
            if (searchSiswaInput) searchSiswaInput.value = '';
            syncClearBtn();
            resetModalDetails();
        }
    }

    function closeModal() {
        if (modal && modal.open) modal.close();
    }

    if (btnBukaModalUmum) btnBukaModalUmum.addEventListener('click', () => openModal());
    if (btnTutupModal) btnTutupModal.addEventListener('click', closeModal);
    if (btnBatalModal) btnBatalModal.addEventListener('click', closeModal);

    // Light dismiss fallback when <dialog closedby="any"> is unsupported
    if (modal && !('closedBy' in HTMLDialogElement.prototype)) {
        const outside = (e) => {
            const r = modal.getBoundingClientRect();
            return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
        };
        let pressedOutside = false;
        modal.addEventListener('pointerdown', (e) => { pressedOutside = outside(e); });
        modal.addEventListener('pointerup', (e) => { if (pressedOutside && outside(e)) modal.close(); });
    }

    document.querySelectorAll('.btn-bayar-row').forEach(btn => {
        btn.addEventListener('click', function() {
            openModal(this.dataset.id);
        });
    });

    if (selectSiswa) {
        selectSiswa.addEventListener('change', function() {
            if (this.value) {
                loadSiswaTagihan(this.value);
            } else {
                resetModalDetails();
            }
        });
    }

    function resetModalDetails() {
        if (formModal) formModal.action = '';
        if (bannerSiswa) bannerSiswa.classList.add('hidden');
        if (noTagihanAlert) noTagihanAlert.classList.add('hidden');
        if (sudahLunasAlert) sudahLunasAlert.classList.add('hidden');
        if (unpaidSection) unpaidSection.classList.add('hidden');
        if (unpaidList) unpaidList.innerHTML = '';
        if (inputJumlah) inputJumlah.value = '';
        if (tagihanIdsHidden) tagihanIdsHidden.value = '';
    }

    function loadSiswaTagihan(siswaId) {
        resetModalDetails();
        formModal.action = '<?= base_url('verifikator/pembiayaan/siswa') ?>/' + siswaId + '/bayar';
        loadingState.classList.remove('hidden');

        fetch('<?= base_url('verifikator/pembiayaan/siswa-tagihan') ?>/' + siswaId)
            .then(res => res.json())
            .then(data => {
                loadingState.classList.add('hidden');
                if (!data.status) {
                    alert(data.message || 'Gagal mengambil rincian tagihan.');
                    return;
                }

                bannerNoDaftar.textContent = data.siswa.no_pendaftaran;
                bannerTotalTagihan.textContent = data.total_tagihan_fmt;
                bannerSisaTagihan.textContent = data.sisa_fmt;
                bannerSiswa.classList.remove('hidden');

                if (!data.has_tagihan) {
                    noTagihanAlert.classList.remove('hidden');
                    inputJumlah.value = '';
                } else if (data.status_lunas) {
                    sudahLunasAlert.classList.remove('hidden');
                    inputJumlah.value = 0;
                } else if (data.unpaid_items && data.unpaid_items.length > 0) {
                    unpaidSection.classList.remove('hidden');
                    renderUnpaidItems(data.unpaid_items);
                }
            })
            .catch(err => {
                loadingState.classList.add('hidden');
                console.error('Fetch error:', err);
                alert('Terjadi kesalahan jaringan saat memuat tagihan.');
            });
    }

    function renderUnpaidItems(items) {
        unpaidList.innerHTML = '';
        items.forEach(item => {
            const label = document.createElement('label');
            label.className = 'flex items-center justify-between p-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 hover:border-emerald-400 cursor-pointer transition select-unpaid-modal-item';
            label.innerHTML = `
                <div class="flex items-center gap-2 min-w-0">
                    <input type="checkbox" value="${item.id_tagihan}" data-harga="${item.harga_satuan}" checked
                           class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 modal-unpaid-check">
                    <span class="text-xs font-semibold text-gray-800 dark:text-gray-200 truncate">${item.nama_item}</span>
                </div>
                <span class="text-xs font-mono font-bold text-emerald-600 dark:text-emerald-400 shrink-0 ml-2">
                    ${item.harga_fmt}
                </span>
            `;
            unpaidList.appendChild(label);
        });

        const checks = unpaidList.querySelectorAll('.modal-unpaid-check');
        checks.forEach(cb => cb.addEventListener('change', hitungTotalModal));

        if (checkAllUnpaid) {
            checkAllUnpaid.checked = true;
            checkAllUnpaid.onchange = function() {
                checks.forEach(cb => { cb.checked = this.checked; });
                hitungTotalModal();
            };
        }

        hitungTotalModal();
    }

    function hitungTotalModal() {
        const checks = unpaidList.querySelectorAll('.modal-unpaid-check');
        let total = 0;
        let ids = [];

        checks.forEach(cb => {
            const wrap = cb.closest('.select-unpaid-modal-item');
            if (cb.checked) {
                total += parseInt(cb.dataset.harga) || 0;
                ids.push(cb.value);
                wrap.classList.add('border-emerald-500', 'bg-emerald-50/50', 'dark:bg-emerald-500/15');
            } else {
                wrap.classList.remove('border-emerald-500', 'bg-emerald-50/50', 'dark:bg-emerald-500/15');
            }
        });

        if (inputJumlah) inputJumlah.value = total;
        if (tagihanIdsHidden) tagihanIdsHidden.value = ids.join(',');

        if (checkAllUnpaid && checks.length > 0) {
            checkAllUnpaid.checked = [...checks].every(cb => cb.checked);
        }
    }

    if (formModal) {
        formModal.addEventListener('submit', function(e) {
            if (!selectSiswa.value) {
                e.preventDefault();
                if (searchSiswaInput) searchSiswaInput.focus();
                alert('Pilih calon siswa terlebih dahulu.');
                return false;
            }
            const jumlah = parseInt(inputJumlah.value) || 0;
            if (jumlah <= 0) {
                e.preventDefault();
                alert('Nominal pembayaran wajib lebih besar dari 0.');
                return false;
            }
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.classList.add('opacity-75', 'cursor-not-allowed');
                btnSubmit.innerHTML = '<span class="material-symbols-outlined animate-spin text-base">progress_activity</span> Menyimpan...';
            }
        });
    }
});
</script>

<?= $this->endSection() ?>
