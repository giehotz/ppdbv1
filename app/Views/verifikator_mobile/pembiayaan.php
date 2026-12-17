<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Pembiayaan Siswa<?= $this->endSection() ?>

<?= $this->section('head') ?>
<style>
dialog#modalMobileBayar:modal {
    overscroll-behavior: contain;
}
dialog#modalMobileBayar::backdrop {
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(4px);
    overflow: hidden;
    overscroll-behavior: contain;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$totalSiswa        = count($siswaList ?? []);
$totalSemuaTagihan = 0;
$totalTerkumpul    = 0;
$totalSisaPiutang  = 0;
$jumlahLunas       = 0;

foreach ($siswaList ?? [] as $row) {
    $totalSemuaTagihan += $row['totalTagihan'];
    $totalTerkumpul    += $row['totalLunas'];
    $totalSisaPiutang  += $row['sisa'];
    if ($row['statusLunas']) {
        $jumlahLunas++;
    }
}
?>

<!-- Sticky Header -->
<header class="sticky top-0 z-30 bg-gradient-to-r from-[#4F46E5] via-[#5B5FEF] to-[#7C3AED] text-white px-4 py-3 shadow-md">
    <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-2.5 min-w-0">
            <a href="<?= base_url('verifikator/mobile') ?>" aria-label="Kembali ke Beranda"
               class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 border border-white/20 text-white active:scale-95 transition">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div class="min-w-0">
                <h1 class="text-sm font-extrabold text-white truncate">Pembiayaan Siswa</h1>
                <p class="text-[11px] text-indigo-100 truncate"><?= number_format($totalSiswa) ?> pendaftar terdaftar</p>
            </div>
        </div>
        <button type="button" id="btnBukaModalMobile"
                class="inline-flex shrink-0 items-center gap-1 rounded-xl bg-white text-[#4F46E5] px-3 py-2 text-xs font-extrabold shadow-sm active:scale-95 transition cursor-pointer">
            <span class="material-symbols-outlined text-[17px]">add_card</span>
            <span>Bayar</span>
        </button>
    </div>
</header>

<div class="px-4 pt-4 space-y-4">
    <!-- 2x2 KPI Summary with Color Accents -->
    <div class="grid grid-cols-2 gap-2.5">
        <div class="rounded-2xl bg-gradient-to-br from-white to-slate-50 p-3.5 border border-slate-200/80 shadow-xs dark:from-gray-800 dark:to-gray-900 dark:border-gray-700/80">
            <div class="flex items-center justify-between">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-gray-400">Total Tagihan</p>
                <span class="material-symbols-outlined text-base text-slate-400">account_balance</span>
            </div>
            <p class="mt-1 text-sm font-extrabold font-mono tabular-nums text-slate-900 dark:text-white"><?= format_rupiah($totalSemuaTagihan) ?></p>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-white to-emerald-50/90 p-3.5 border border-emerald-200/80 shadow-xs dark:from-gray-800 dark:to-emerald-950/30 dark:border-emerald-500/25">
            <div class="flex items-center justify-between">
                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Terkumpul</p>
                <span class="material-symbols-outlined text-base text-emerald-500">payments</span>
            </div>
            <p class="mt-1 text-sm font-extrabold font-mono tabular-nums text-emerald-600 dark:text-emerald-400"><?= format_rupiah($totalTerkumpul) ?></p>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-white to-amber-50/90 p-3.5 border border-amber-200/80 shadow-xs dark:from-gray-800 dark:to-amber-950/30 dark:border-amber-500/25">
            <div class="flex items-center justify-between">
                <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400">Sisa Piutang</p>
                <span class="material-symbols-outlined text-base text-amber-500">hourglass_bottom</span>
            </div>
            <p class="mt-1 text-sm font-extrabold font-mono tabular-nums text-amber-600 dark:text-amber-400"><?= format_rupiah($totalSisaPiutang) ?></p>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-white to-indigo-50/90 p-3.5 border border-indigo-200/80 shadow-xs dark:from-gray-800 dark:to-indigo-950/30 dark:border-indigo-500/25">
            <div class="flex items-center justify-between">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#4F46E5] dark:text-indigo-400">Siswa Lunas</p>
                <span class="material-symbols-outlined text-base text-[#5B5FEF]">verified</span>
            </div>
            <p class="mt-1 text-sm font-extrabold font-mono tabular-nums text-slate-900 dark:text-white">
                <?= $jumlahLunas ?> <span class="text-xs font-medium text-slate-400">/ <?= $totalSiswa ?></span>
            </p>
        </div>
    </div>

    <!-- Search Input -->
    <div class="relative">
        <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[19px] text-slate-400">search</span>
        <input type="text" id="mobileSearchSiswa" placeholder="Cari nama atau no. pendaftaran..."
               class="w-full rounded-2xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:border-[#5B5FEF] focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white">
    </div>

    <!-- Filter Pills -->
    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-1" role="group" aria-label="Filter status pembayaran">
        <button type="button" data-filter="semua" class="mobile-filter-pill shrink-0 rounded-full px-3 py-1.5 text-[11px] font-bold transition cursor-pointer bg-[#5B5FEF] text-white">Semua</button>
        <button type="button" data-filter="lunas" class="mobile-filter-pill shrink-0 rounded-full px-3 py-1.5 text-[11px] font-semibold transition cursor-pointer bg-white text-slate-600 border border-slate-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700">Lunas</button>
        <button type="button" data-filter="sebagian" class="mobile-filter-pill shrink-0 rounded-full px-3 py-1.5 text-[11px] font-semibold transition cursor-pointer bg-white text-slate-600 border border-slate-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700">Sebagian</button>
        <button type="button" data-filter="belum_bayar" class="mobile-filter-pill shrink-0 rounded-full px-3 py-1.5 text-[11px] font-semibold transition cursor-pointer bg-white text-slate-600 border border-slate-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700">Belum Bayar</button>
        <button type="button" data-filter="belum_ada_tagihan" class="mobile-filter-pill shrink-0 rounded-full px-3 py-1.5 text-[11px] font-semibold transition cursor-pointer bg-white text-slate-600 border border-slate-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700">Tanpa Tagihan</button>
    </div>

    <!-- Student Payment Cards -->
    <div id="mobilePembiayaanList" class="space-y-2.5">
        <?php if (empty($siswaList)): ?>
            <div class="rounded-2xl bg-white p-8 text-center border border-slate-100 dark:bg-gray-800 dark:border-gray-700">
                <span class="material-symbols-outlined text-4xl text-slate-300 dark:text-gray-600">payments</span>
                <p class="mt-2 text-xs font-medium text-slate-400">Belum ada data siswa.</p>
            </div>
        <?php else: ?>
            <?php foreach ($siswaList as $s):
                $statusKey = 'belum_ada_tagihan';
                $badgeClass = 'bg-slate-100 text-slate-600 dark:bg-gray-700 dark:text-gray-300';
                $badgeText = 'Tanpa Tagihan';
                if ($s['totalTagihan'] > 0) {
                    if ($s['statusLunas']) {
                        $statusKey = 'lunas';
                        $badgeClass = 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300';
                        $badgeText = 'Lunas';
                    } elseif ($s['totalLunas'] > 0) {
                        $statusKey = 'sebagian';
                        $badgeClass = 'bg-blue-50 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300';
                        $badgeText = 'Sebagian';
                    } else {
                        $statusKey = 'belum_bayar';
                        $badgeClass = 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300';
                        $badgeText = 'Belum Bayar';
                    }
                }
                $pct = $s['totalTagihan'] > 0 ? min(100, (int) round(($s['totalLunas'] / $s['totalTagihan']) * 100)) : 0;
                $init = mb_strtoupper(mb_substr(trim((string) $s['nama_lengkap']), 0, 1));
            ?>
                <div class="mobile-siswa-card rounded-2xl bg-white p-3.5 border border-slate-100 border-l-4 <?= $statusKey === 'lunas' ? 'border-l-emerald-500' : ($statusKey === 'sebagian' ? 'border-l-blue-500' : ($statusKey === 'belum_bayar' ? 'border-l-amber-500' : 'border-l-slate-300')) ?> shadow-[0_3px_12px_rgba(15,23,42,0.04)] dark:bg-gray-800 dark:border-gray-700/80"
                     data-status="<?= $statusKey ?>"
                     data-search="<?= esc(strtolower($s['nama_lengkap'] . ' ' . $s['no_pendaftaran'])) ?>">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-[#5B5FEF] font-bold text-xs dark:bg-indigo-500/15 dark:text-indigo-300">
                                <?= esc($init) ?>
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-xs font-bold text-slate-900 dark:text-white"><?= esc($s['nama_lengkap']) ?></p>
                                <p class="text-[11px] font-mono text-slate-500 dark:text-gray-400"><?= esc($s['no_pendaftaran']) ?></p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-bold <?= $badgeClass ?>">
                            <?= $badgeText ?>
                        </span>
                    </div>

                    <?php if ($s['totalTagihan'] > 0): ?>
                        <div class="mt-2.5">
                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-gray-700">
                                <div class="h-full rounded-full <?= $s['statusLunas'] ? 'bg-emerald-500' : 'bg-[#5B5FEF]' ?>" style="width: <?= $pct ?>%"></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mt-2.5 grid grid-cols-3 gap-2 rounded-xl bg-slate-50/80 dark:bg-gray-900/50 p-2 text-[10px]">
                        <div>
                            <span class="text-slate-400 block">Tagihan</span>
                            <span class="font-mono tabular-nums font-bold text-slate-800 dark:text-gray-200"><?= format_rupiah($s['totalTagihan']) ?></span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Dibayar</span>
                            <span class="font-mono tabular-nums font-bold text-emerald-600 dark:text-emerald-400"><?= format_rupiah($s['totalLunas']) ?></span>
                        </div>
                        <div class="text-right">
                            <span class="text-slate-400 block">Sisa</span>
                            <span class="font-mono tabular-nums font-bold <?= $s['sisa'] > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-400' ?>"><?= format_rupiah($s['sisa']) ?></span>
                        </div>
                    </div>

                    <div class="mt-2.5 flex items-center justify-end gap-2">
                        <a href="<?= base_url('verifikator/mobile/pembiayaan/siswa/' . $s['id_siswa']) ?>"
                           class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-slate-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 active:scale-95 transition">
                            <span class="material-symbols-outlined text-[15px]">receipt_long</span>
                            <span>Detail</span>
                        </a>
                        <?php if ($s['statusLunas']): ?>
                            <a href="<?= base_url('verifikator/pembiayaan/siswa/' . $s['id_siswa'] . '/kuitansi') ?>" target="_blank"
                               class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-3 py-1.5 text-[11px] font-bold text-white active:scale-95 transition">
                                <span class="material-symbols-outlined text-[15px]">print</span>
                                <span>Kuitansi</span>
                            </a>
                        <?php else: ?>
                            <button type="button" data-id="<?= $s['id_siswa'] ?>"
                                    class="btn-mobile-bayar-row inline-flex items-center gap-1 rounded-xl bg-[#5B5FEF] px-3 py-1.5 text-[11px] font-bold text-white active:scale-95 transition cursor-pointer">
                                <span class="material-symbols-outlined text-[15px]">payments</span>
                                <span>Bayar</span>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div id="mobileEmptyFilter" class="hidden rounded-2xl bg-white p-8 text-center border border-slate-100 dark:bg-gray-800 dark:border-gray-700">
        <span class="material-symbols-outlined text-3xl text-slate-300 dark:text-gray-600">search_off</span>
        <p class="mt-1 text-xs font-medium text-slate-400">Tidak ada siswa yang sesuai filter.</p>
    </div>
</div>

<!-- Native Bottom-Sheet Dialog Pembayaran -->
<dialog id="modalMobileBayar" closedby="any" aria-labelledby="modalMobileBayarTitle"
        class="m-auto w-full max-w-md rounded-3xl border border-slate-200 bg-white p-0 text-slate-900 shadow-2xl dark:border-gray-700 dark:bg-gray-900 dark:text-white max-h-[90dvh] overflow-y-auto">
    <div class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white/95 px-5 py-3.5 backdrop-blur-md dark:border-gray-800 dark:bg-gray-900/95">
        <div class="flex items-center gap-2.5">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400">
                <span class="material-symbols-outlined text-lg">payments</span>
            </div>
            <div>
                <h2 id="modalMobileBayarTitle" class="text-sm font-bold">Catat Pembayaran</h2>
                <p class="text-[11px] text-slate-500 dark:text-gray-400">Pilih siswa &amp; item tagihan</p>
            </div>
        </div>
        <button type="button" id="btnTutupMobileBayar" aria-label="Tutup"
                class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-gray-800 cursor-pointer">
            <span class="material-symbols-outlined text-xl">close</span>
        </button>
    </div>

    <form id="formMobileBayar" action="" method="post" enctype="multipart/form-data" class="p-5 space-y-4">
        <?= csrf_field() ?>
        <input type="hidden" name="tagihan_ids" id="mobileTagihanIdsHidden" value="">
        <input type="hidden" name="redirect_to" value="/verifikator/mobile/pembiayaan">

        <!-- Searchable Siswa Combobox -->
        <div class="relative">
            <select id="selectSiswaModal" class="sr-only" tabindex="-1" aria-hidden="true">
                <option value="">-- Pilih Calon Siswa --</option>
                <?php foreach ($siswaList ?? [] as $s): ?>
                    <option value="<?= $s['id_siswa'] ?>">
                        <?= esc($s['no_pendaftaran']) ?> - <?= esc($s['nama_lengkap']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div class="fl-field fl-field--no-icon">
                <input type="text" id="searchSiswaModal" autocomplete="off"
                       placeholder="Ketik no. pendaftaran atau nama..."
                       role="combobox" aria-expanded="false" aria-controls="listboxSiswaModal" aria-autocomplete="list"
                       class="!pr-16">
                <label for="searchSiswaModal">Pilih Calon Siswa <span class="text-red-500">*</span></label>
                <button type="button" id="btnClearSiswaModal" aria-label="Hapus pilihan"
                        class="hidden absolute right-9 top-1/2 -translate-y-1/2 p-1 text-slate-400 hover:text-slate-600">
                    <span class="material-symbols-outlined text-base">close</span>
                </button>
                <button type="button" id="btnToggleSiswaList" aria-label="Buka daftar siswa" tabindex="-1"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-slate-400 hover:text-slate-600">
                    <span class="material-symbols-outlined text-lg">expand_more</span>
                </button>
            </div>

            <ul id="listboxSiswaModal" role="listbox"
                class="hidden absolute left-0 right-0 top-full z-30 mt-1 max-h-52 overflow-y-auto rounded-xl border border-slate-200 bg-white py-1 shadow-lg dark:border-gray-700 dark:bg-gray-900"></ul>
        </div>

        <div id="modalLoadingState" class="hidden py-5 text-center text-slate-400">
            <span class="material-symbols-outlined animate-spin text-2xl text-[#5B5FEF]">progress_activity</span>
            <p class="text-xs mt-1">Mengambil rincian tagihan...</p>
        </div>

        <div id="modalSiswaBanner" class="hidden rounded-xl border border-blue-100 bg-blue-50/70 p-3 text-[11px] dark:border-blue-500/20 dark:bg-blue-500/10">
            <div class="grid grid-cols-3 gap-2">
                <div>
                    <span class="text-slate-500 dark:text-gray-400 block text-[10px] font-bold uppercase">No. Daftar</span>
                    <span id="bannerNoDaftar" class="font-mono font-bold">-</span>
                </div>
                <div>
                    <span class="text-slate-500 dark:text-gray-400 block text-[10px] font-bold uppercase">Tagihan</span>
                    <span id="bannerTotalTagihan" class="font-mono tabular-nums font-bold">Rp 0</span>
                </div>
                <div>
                    <span class="text-slate-500 dark:text-gray-400 block text-[10px] font-bold uppercase">Sisa</span>
                    <span id="bannerSisaTagihan" class="font-mono tabular-nums font-bold text-rose-600 dark:text-rose-400">Rp 0</span>
                </div>
            </div>
        </div>

        <div id="modalNoTagihanAlert" class="hidden rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-center dark:border-amber-500/20 dark:bg-amber-500/10">
            <p class="text-xs font-bold text-amber-800 dark:text-amber-300">Siswa ini belum memiliki item tagihan.</p>
            <a id="linkTambahTagihan" href="#" class="mt-2 inline-flex items-center gap-1 rounded-lg bg-amber-600 px-3 py-1.5 text-[11px] font-bold text-white">
                <span class="material-symbols-outlined text-sm">add_task</span>
                Atur Tagihan Siswa
            </a>
        </div>

        <div id="modalSudahLunasAlert" class="hidden rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-center dark:border-emerald-500/20 dark:bg-emerald-500/10">
            <p class="text-xs font-bold text-emerald-800 dark:text-emerald-300">Seluruh tagihan siswa ini sudah Lunas!</p>
        </div>

        <div id="modalUnpaidSection" class="hidden space-y-3.5">
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-gray-300">Item Belum Lunas</span>
                    <label class="inline-flex items-center gap-1.5 text-xs font-bold text-[#5B5FEF] cursor-pointer">
                        <input type="checkbox" id="modalCheckAllUnpaid" class="h-3.5 w-3.5 rounded">
                        <span>Pilih Semua</span>
                    </label>
                </div>
                <div id="modalUnpaidList" class="space-y-2 max-h-40 overflow-y-auto pr-1"></div>
            </div>

            <div class="fl-field fl-field--no-icon">
                <input type="number" name="jumlah" id="modalInputJumlah" required min="1" readonly placeholder="0"
                       class="font-mono tabular-nums font-bold text-emerald-600 dark:text-emerald-400 bg-slate-100 dark:bg-gray-800">
                <label for="modalInputJumlah">Nominal Bayar (Rp) *</label>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="fl-field fl-field--no-icon">
                    <input type="date" name="tanggal" id="modalInputTanggal" required value="<?= date('Y-m-d') ?>">
                    <label for="modalInputTanggal">Tanggal *</label>
                </div>
                <div class="fl-field fl-field--no-icon">
                    <select name="metode" id="modalInputMetode">
                        <option value="Tunai">Tunai</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                    <label for="modalInputMetode">Metode</label>
                </div>
            </div>

            <div class="fl-field fl-field--no-icon">
                <input type="text" name="keterangan" id="modalInputKeterangan" placeholder="contoh: Pembayaran tahap 1">
                <label for="modalInputKeterangan">Catatan (Opsional)</label>
            </div>

            <div>
                <label for="modalBuktiFile" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-gray-300">Bukti Bayar (Opsional)</label>
                <input type="file" name="bukti_pembayaran[]" id="modalBuktiFile" multiple accept="image/*"
                       class="w-full text-xs text-slate-500 file:mr-2.5 file:rounded-xl file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#5B5FEF]">
            </div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100 dark:border-gray-800">
            <button type="button" id="btnBatalMobileBayar"
                    class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 dark:border-gray-700 dark:text-gray-300 cursor-pointer">
                Batal
            </button>
            <button type="submit" id="btnSubmitMobileBayar"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-sm active:scale-95 transition cursor-pointer">
                <span class="material-symbols-outlined text-base">savings</span>
                <span>Simpan Pembayaran</span>
            </button>
        </div>
    </form>
</dialog>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter & Search
    const searchInput = document.getElementById('mobileSearchSiswa');
    const filterPills = document.querySelectorAll('.mobile-filter-pill');
    const cards = document.querySelectorAll('.mobile-siswa-card');
    const emptyBox = document.getElementById('mobileEmptyFilter');
    let activeFilter = 'semua';

    function applyFilter() {
        const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let visible = 0;
        cards.forEach(card => {
            const matchStatus = activeFilter === 'semua' || card.dataset.status === activeFilter;
            const matchText = !q || card.dataset.search.includes(q);
            const show = matchStatus && matchText;
            card.classList.toggle('hidden', !show);
            if (show) visible++;
        });
        if (emptyBox) emptyBox.classList.toggle('hidden', visible > 0 || cards.length === 0);
    }

    if (searchInput) searchInput.addEventListener('input', applyFilter);
    filterPills.forEach(pill => {
        pill.addEventListener('click', function() {
            activeFilter = this.dataset.filter;
            filterPills.forEach(p => {
                p.className = 'mobile-filter-pill shrink-0 rounded-full px-3 py-1.5 text-[11px] font-semibold transition cursor-pointer bg-white text-slate-600 border border-slate-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700';
            });
            this.className = 'mobile-filter-pill shrink-0 rounded-full px-3 py-1.5 text-[11px] font-bold transition cursor-pointer bg-[#5B5FEF] text-white';
            applyFilter();
        });
    });

    // Modal & Searchable Dropdown
    const modal = document.getElementById('modalMobileBayar');
    const btnBuka = document.getElementById('btnBukaModalMobile');
    const btnTutup = document.getElementById('btnTutupMobileBayar');
    const btnBatal = document.getElementById('btnBatalMobileBayar');
    const formModal = document.getElementById('formMobileBayar');
    const selectSiswa = document.getElementById('selectSiswaModal');
    const searchSiswaInput = document.getElementById('searchSiswaModal');
    const listboxSiswa = document.getElementById('listboxSiswaModal');
    const btnClearSiswa = document.getElementById('btnClearSiswaModal');
    const btnToggleSiswa = document.getElementById('btnToggleSiswaList');
    const loadingState = document.getElementById('modalLoadingState');
    const bannerSiswa = document.getElementById('modalSiswaBanner');
    const bannerNoDaftar = document.getElementById('bannerNoDaftar');
    const bannerTotalTagihan = document.getElementById('bannerTotalTagihan');
    const bannerSisaTagihan = document.getElementById('bannerSisaTagihan');
    const noTagihanAlert = document.getElementById('modalNoTagihanAlert');
    const linkTambahTagihan = document.getElementById('linkTambahTagihan');
    const sudahLunasAlert = document.getElementById('modalSudahLunasAlert');
    const unpaidSection = document.getElementById('modalUnpaidSection');
    const unpaidList = document.getElementById('modalUnpaidList');
    const checkAllUnpaid = document.getElementById('modalCheckAllUnpaid');
    const inputJumlah = document.getElementById('modalInputJumlah');
    const tagihanIdsHidden = document.getElementById('mobileTagihanIdsHidden');
    const btnSubmit = document.getElementById('btnSubmitMobileBayar');

    const siswaOptions = selectSiswa
        ? [...selectSiswa.options].filter(o => o.value !== '').map(o => ({ value: o.value, text: o.text.trim() }))
        : [];
    let activeOptionIndex = -1;

    function syncClearBtn() {
        if (btnClearSiswa && searchSiswaInput) btnClearSiswa.classList.toggle('hidden', !searchSiswaInput.value);
    }

    function closeSiswaListbox() {
        if (!listboxSiswa || !searchSiswaInput) return;
        listboxSiswa.classList.add('hidden');
        searchSiswaInput.setAttribute('aria-expanded', 'false');
        activeOptionIndex = -1;
    }

    function selectSiswaOption(value, text) {
        selectSiswa.value = value;
        searchSiswaInput.value = text;
        syncClearBtn();
        closeSiswaListbox();
        loadSiswaTagihan(value);
    }

    function renderSiswaListbox(query = '') {
        const q = query.trim().toLowerCase();
        const matches = q ? siswaOptions.filter(o => o.text.toLowerCase().includes(q)) : siswaOptions;
        listboxSiswa.innerHTML = '';
        activeOptionIndex = -1;

        if (!matches.length) {
            const li = document.createElement('li');
            li.className = 'px-3.5 py-2.5 text-xs text-slate-400 italic';
            li.textContent = 'Siswa tidak ditemukan';
            listboxSiswa.appendChild(li);
        } else {
            matches.forEach(opt => {
                const li = document.createElement('li');
                li.setAttribute('role', 'option');
                li.dataset.value = opt.value;
                const isSel = selectSiswa.value === opt.value;
                li.setAttribute('aria-selected', isSel ? 'true' : 'false');
                li.className = 'px-3.5 py-2 text-xs cursor-pointer transition ' +
                    (isSel ? 'bg-indigo-50 text-[#5B5FEF] font-semibold dark:bg-indigo-500/15' : 'text-slate-700 hover:bg-slate-100 dark:text-gray-200 dark:hover:bg-gray-800');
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
        searchSiswaInput.addEventListener('blur', () => setTimeout(closeSiswaListbox, 120));
        searchSiswaInput.addEventListener('keydown', (e) => {
            if (listboxSiswa.classList.contains('hidden')) return;
            const items = [...listboxSiswa.querySelectorAll('li[role="option"]')];
            if (e.key === 'ArrowDown' && items.length) {
                e.preventDefault();
                activeOptionIndex = (activeOptionIndex + 1) % items.length;
                items.forEach((el, i) => el.classList.toggle('bg-slate-100', i === activeOptionIndex));
                if (items[activeOptionIndex]) items[activeOptionIndex].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'ArrowUp' && items.length) {
                e.preventDefault();
                activeOptionIndex = (activeOptionIndex - 1 + items.length) % items.length;
                items.forEach((el, i) => el.classList.toggle('bg-slate-100', i === activeOptionIndex));
                if (items[activeOptionIndex]) items[activeOptionIndex].scrollIntoView({ block: 'nearest' });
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
            selectSiswa.value = '';
            searchSiswaInput.value = '';
            syncClearBtn();
            resetModalDetails();
            searchSiswaInput.focus();
            renderSiswaListbox('');
        });
    }

    if (btnToggleSiswa) {
        btnToggleSiswa.addEventListener('click', () => {
            if (!listboxSiswa.classList.contains('hidden')) closeSiswaListbox();
            else {
                searchSiswaInput.focus();
                renderSiswaListbox('');
            }
        });
    }

    function resetModalDetails() {
        formModal.action = '';
        bannerSiswa.classList.add('hidden');
        noTagihanAlert.classList.add('hidden');
        sudahLunasAlert.classList.add('hidden');
        unpaidSection.classList.add('hidden');
        unpaidList.innerHTML = '';
        inputJumlah.value = '';
        tagihanIdsHidden.value = '';
    }

    function openModal(preselectId = '') {
        modal.showModal();
        closeSiswaListbox();
        if (preselectId) {
            selectSiswa.value = preselectId;
            const found = siswaOptions.find(o => o.value === String(preselectId));
            searchSiswaInput.value = found ? found.text : '';
            syncClearBtn();
            loadSiswaTagihan(preselectId);
        } else {
            selectSiswa.value = '';
            searchSiswaInput.value = '';
            syncClearBtn();
            resetModalDetails();
        }
    }

    function closeModal() {
        if (modal.open) modal.close();
    }

    if (btnBuka) btnBuka.addEventListener('click', () => openModal());
    if (btnTutup) btnTutup.addEventListener('click', closeModal);
    if (btnBatal) btnBatal.addEventListener('click', closeModal);

    if (modal && !('closedBy' in HTMLDialogElement.prototype)) {
        const outside = (e) => {
            const r = modal.getBoundingClientRect();
            return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
        };
        let pressedOutside = false;
        modal.addEventListener('pointerdown', (e) => { pressedOutside = outside(e); });
        modal.addEventListener('pointerup', (e) => { if (pressedOutside && outside(e)) modal.close(); });
    }

    document.querySelectorAll('.btn-mobile-bayar-row').forEach(btn => {
        btn.addEventListener('click', () => openModal(btn.dataset.id));
    });

    function hitungTotalModal() {
        const checks = document.querySelectorAll('.modal-unpaid-check');
        let total = 0;
        let ids = [];
        checks.forEach(cb => {
            if (cb.checked) {
                total += parseInt(cb.dataset.harga) || 0;
                ids.push(cb.value);
            }
        });
        inputJumlah.value = total;
        tagihanIdsHidden.value = ids.join(',');
        if (checkAllUnpaid && checks.length > 0) {
            checkAllUnpaid.checked = [...checks].every(cb => cb.checked);
        }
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
                    linkTambahTagihan.href = '<?= base_url('verifikator/mobile/pembiayaan/siswa') ?>/' + siswaId;
                    noTagihanAlert.classList.remove('hidden');
                    return;
                }
                if (data.status_lunas || data.unpaid_items.length === 0) {
                    sudahLunasAlert.classList.remove('hidden');
                    return;
                }

                unpaidList.innerHTML = '';
                data.unpaid_items.forEach(item => {
                    const label = document.createElement('label');
                    label.className = 'flex items-center justify-between p-2.5 rounded-xl border border-slate-200 dark:border-gray-700 bg-slate-50/70 dark:bg-gray-800/40 cursor-pointer';
                    label.innerHTML = `
                        <div class="flex items-center gap-2 min-w-0">
                            <input type="checkbox" checked value="${item.id_tagihan}" data-harga="${item.harga_satuan}" class="h-4 w-4 rounded text-emerald-600 modal-unpaid-check">
                            <span class="text-xs font-semibold truncate">${item.nama_item}</span>
                        </div>
                        <span class="text-xs font-mono tabular-nums font-bold text-emerald-600 shrink-0 ml-2">${item.harga_fmt}</span>
                    `;
                    unpaidList.appendChild(label);
                });

                document.querySelectorAll('.modal-unpaid-check').forEach(cb => cb.addEventListener('change', hitungTotalModal));
                if (checkAllUnpaid) {
                    checkAllUnpaid.checked = true;
                    checkAllUnpaid.onchange = function() {
                        document.querySelectorAll('.modal-unpaid-check').forEach(cb => cb.checked = this.checked);
                        hitungTotalModal();
                    };
                }
                hitungTotalModal();
                unpaidSection.classList.remove('hidden');
            })
            .catch(() => {
                loadingState.classList.add('hidden');
                alert('Terjadi kesalahan jaringan.');
            });
    }

    if (formModal) {
        formModal.addEventListener('submit', function(e) {
            if (!selectSiswa.value) {
                e.preventDefault();
                searchSiswaInput.focus();
                alert('Pilih calon siswa terlebih dahulu.');
                return false;
            }
            if ((parseInt(inputJumlah.value) || 0) <= 0) {
                e.preventDefault();
                alert('Nominal pembayaran wajib lebih besar dari 0.');
                return false;
            }
            btnSubmit.disabled = true;
            btnSubmit.classList.add('opacity-75', 'cursor-not-allowed');
            btnSubmit.innerHTML = '<span class="material-symbols-outlined animate-spin text-base">progress_activity</span> Menyimpan...';
        });
    }
});
</script>
<?= $this->endSection() ?>
