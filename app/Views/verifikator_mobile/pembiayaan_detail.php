<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Pembiayaan - <?= esc($siswa['nama_lengkap']) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$sisaTagihan = max(0, $totalTagihan - $totalLunas);
$persenLunas = $totalTagihan > 0 ? min(100, (int) round(($totalLunas / $totalTagihan) * 100)) : 0;
$defaultTab  = !empty($unpaidItems) ? 'bayar' : 'tagihan';
?>

<!-- Sticky Header -->
<header class="sticky top-0 z-30 bg-gradient-to-r from-[#4F46E5] via-[#5B5FEF] to-[#7C3AED] text-white px-4 py-3 shadow-md">
    <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-2.5 min-w-0">
            <a href="<?= base_url('verifikator/mobile/pembiayaan') ?>" aria-label="Kembali ke Daftar Pembiayaan"
               class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 border border-white/20 text-white active:scale-95 transition">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div class="min-w-0">
                <h1 class="text-sm font-extrabold text-white truncate"><?= esc($siswa['nama_lengkap']) ?></h1>
                <p class="text-[11px] font-mono text-indigo-100 truncate"><?= esc($siswa['no_pendaftaran']) ?></p>
            </div>
        </div>
        <?php if ($statusLunas): ?>
            <a href="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/kuitansi') ?>" target="_blank"
               class="inline-flex shrink-0 items-center gap-1 rounded-xl bg-emerald-500 px-3 py-2 text-xs font-bold text-white shadow-sm active:scale-95 transition">
                <span class="material-symbols-outlined text-[16px]">print</span>
                <span>Kuitansi</span>
            </a>
        <?php endif; ?>
    </div>
</header>

<div class="px-4 pt-4 space-y-4">
    <!-- Ringkasan & Progress Hero Card -->
    <div class="rounded-2xl bg-gradient-to-br from-[#4F46E5] via-[#5B5FEF] to-[#7C3AED] p-4 text-white shadow-lg space-y-3">
        <div class="flex items-center justify-between gap-2">
            <div>
                <p class="text-[11px] font-medium text-indigo-100">Progress Pelunasan</p>
                <p class="text-sm font-mono tabular-nums font-extrabold text-white mt-0.5">
                    <?= format_rupiah($totalLunas) ?> <span class="text-xs font-normal text-indigo-200">/ <?= format_rupiah($totalTagihan) ?></span>
                </p>
            </div>
            <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[11px] font-bold <?= $statusLunas ? 'bg-emerald-400/25 text-emerald-100 border border-emerald-300/40' : 'bg-white/20 text-white border border-white/25' ?>">
                <span class="material-symbols-outlined text-xs"><?= $statusLunas ? 'verified' : 'pending' ?></span>
                <?= $statusLunas ? 'LUNAS' : $persenLunas . '%' ?>
            </span>
        </div>

        <div class="h-2 w-full overflow-hidden rounded-full bg-white/25" role="progressbar" aria-valuenow="<?= $persenLunas ?>" aria-valuemin="0" aria-valuemax="100">
            <div class="h-full rounded-full transition-all duration-300 <?= $statusLunas ? 'bg-emerald-400' : 'bg-white' ?>" style="width: <?= $persenLunas ?>%"></div>
        </div>

        <div class="grid grid-cols-3 gap-2 pt-1 text-[11px]">
            <div class="rounded-xl bg-white/15 backdrop-blur-xs p-2 border border-white/10">
                <span class="text-[10px] text-indigo-100 block">Total</span>
                <span class="font-mono tabular-nums font-bold text-white"><?= format_rupiah($totalTagihan) ?></span>
            </div>
            <div class="rounded-xl bg-emerald-500/25 backdrop-blur-xs p-2 border border-emerald-300/20">
                <span class="text-[10px] text-emerald-100 block">Dibayar</span>
                <span class="font-mono tabular-nums font-bold text-white"><?= format_rupiah($totalLunas) ?></span>
            </div>
            <div class="rounded-xl bg-amber-500/25 backdrop-blur-xs p-2 border border-amber-300/20">
                <span class="text-[10px] text-amber-100 block">Sisa</span>
                <span class="font-mono tabular-nums font-bold text-white"><?= format_rupiah($sisaTagihan) ?></span>
            </div>
        </div>
    </div>

    <!-- Segmented Tab Control -->
    <div class="grid grid-cols-3 gap-1.5 rounded-2xl bg-slate-200/70 p-1 dark:bg-gray-800" role="tablist">
        <button type="button" role="tab" data-tab="tagihan"
                class="mobile-detail-tab rounded-xl py-2 text-xs font-bold transition cursor-pointer <?= $defaultTab === 'tagihan' ? 'bg-white text-[#5B5FEF] shadow-xs dark:bg-gray-700 dark:text-white' : 'text-slate-600 dark:text-gray-400' ?>">
            Tagihan (<?= count($tagihan) ?>)
        </button>
        <button type="button" role="tab" data-tab="bayar"
                class="mobile-detail-tab rounded-xl py-2 text-xs font-bold transition cursor-pointer <?= $defaultTab === 'bayar' ? 'bg-white text-[#5B5FEF] shadow-xs dark:bg-gray-700 dark:text-white' : 'text-slate-600 dark:text-gray-400' ?>">
            Catat Bayar
        </button>
        <button type="button" role="tab" data-tab="riwayat"
                class="mobile-detail-tab rounded-xl py-2 text-xs font-bold transition cursor-pointer <?= $defaultTab === 'riwayat' ? 'bg-white text-[#5B5FEF] shadow-xs dark:bg-gray-700 dark:text-white' : 'text-slate-600 dark:text-gray-400' ?>">
            Riwayat (<?= count($riwayatBayar) ?>)
        </button>
    </div>

    <!-- TAB 1: TAGIHAN -->
    <section id="panel-tagihan" class="mobile-detail-panel space-y-4 <?= $defaultTab === 'tagihan' ? '' : 'hidden' ?>">
        <!-- Tambah Tagihan -->
        <div class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-3">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-gray-400">Tambah Item Tagihan</h2>

            <?php if (!empty($items)): ?>
                <form action="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/tagihan/tambah-semua') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-emerald-600 py-2.5 px-4 text-xs font-bold text-white active:scale-95 transition cursor-pointer">
                        <span class="material-symbols-outlined text-base">done_all</span>
                        <span>Tambah Semua Tersedia (<?= count($items) ?>)</span>
                    </button>
                </form>

                <form action="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/tagihan/tambah') ?>" method="post" class="space-y-3">
                    <?= csrf_field() ?>
                    <div class="fl-field fl-field--no-icon">
                        <select name="item_id" id="mobile_item_id_select" required>
                            <option value="">-- Pilih Item Pembiayaan --</option>
                            <?php foreach ($items as $item): ?>
                                <option value="<?= $item['id_item'] ?>"><?= esc($item['nama']) ?> - <?= format_rupiah($item['harga']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="mobile_item_id_select">Pilih Item Satuan</label>
                    </div>
                    <button type="submit" style="background-color:#5B5FEF;" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl py-2.5 px-4 text-xs font-bold text-white active:scale-95 transition cursor-pointer">
                        <span class="material-symbols-outlined text-base">add</span>
                        <span>Tambah ke Tagihan</span>
                    </button>
                </form>
            <?php else: ?>
                <p class="text-xs text-slate-400 italic text-center py-2">Seluruh item yang tersedia sudah ditambahkan.</p>
            <?php endif; ?>
        </div>

        <!-- Daftar Item Tagihan -->
        <div class="space-y-2">
            <?php if (empty($tagihan)): ?>
                <div class="rounded-2xl bg-white p-8 text-center border border-slate-100 dark:bg-gray-800 dark:border-gray-700">
                    <span class="material-symbols-outlined text-3xl text-slate-300">request_quote</span>
                    <p class="mt-1 text-xs text-slate-400">Belum ada item tagihan.</p>
                </div>
            <?php else: ?>
                <?php foreach ($tagihan as $t): ?>
                    <div class="flex items-center justify-between gap-3 rounded-2xl bg-white p-3.5 border <?= $t['status_bayar'] === 'lunas' ? 'border-emerald-200 dark:border-emerald-500/20' : 'border-slate-100 dark:border-gray-700/80' ?> dark:bg-gray-800">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900 dark:text-white truncate"><?= esc($t['nama_item']) ?></p>
                            <p class="text-xs font-mono tabular-nums font-semibold text-slate-500 dark:text-gray-400 mt-0.5"><?= format_rupiah($t['harga_satuan']) ?></p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <?php if ($t['status_bayar'] === 'lunas'): ?>
                                <span class="rounded-full bg-emerald-100 dark:bg-emerald-500/20 px-2.5 py-0.5 text-[10px] font-bold text-emerald-800 dark:text-emerald-300">Lunas</span>
                            <?php else: ?>
                                <span class="rounded-full bg-amber-50 dark:bg-amber-500/15 px-2.5 py-0.5 text-[10px] font-bold text-amber-700 dark:text-amber-300">Belum</span>
                                <form action="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/tagihan/hapus') ?>" method="post" onsubmit="return confirm('Hapus tagihan ini?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_tagihan" value="<?= $t['id_tagihan'] ?>">
                                    <button type="submit" aria-label="Hapus tagihan" class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-400 hover:bg-red-50 hover:text-red-600">
                                        <span class="material-symbols-outlined text-base">delete</span>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- TAB 2: CATAT BAYAR -->
    <section id="panel-bayar" class="mobile-detail-panel <?= $defaultTab === 'bayar' ? '' : 'hidden' ?>">
        <div class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80">
            <?php if ($totalTagihan == 0): ?>
                <div class="py-8 text-center text-slate-500">
                    <span class="material-symbols-outlined text-4xl text-amber-500 block mb-1">assignment_late</span>
                    <p class="text-xs font-bold text-slate-800 dark:text-white">Belum Ada Item Tagihan</p>
                    <p class="text-xs text-slate-400 mt-1">Tambahkan item di tab Tagihan terlebih dahulu.</p>
                </div>
            <?php elseif (empty($unpaidItems)): ?>
                <div class="py-8 text-center text-emerald-600">
                    <span class="material-symbols-outlined text-4xl block mb-1">check_circle</span>
                    <p class="text-xs font-bold">Semua tagihan sudah berstatus Lunas!</p>
                </div>
            <?php else: ?>
                <form action="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/bayar') ?>" method="post" enctype="multipart/form-data" id="formMobileDetailBayar" class="space-y-4">
                    <?= csrf_field() ?>
                    <input type="hidden" name="tagihan_ids" id="tagihanIdsHidden" value="">

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-slate-700 dark:text-gray-200">Item Dibayar</span>
                            <label class="inline-flex items-center gap-1.5 text-xs font-bold text-[#5B5FEF] cursor-pointer">
                                <input type="checkbox" id="checkAllUnpaid" class="h-3.5 w-3.5 rounded">
                                <span>Pilih Semua</span>
                            </label>
                        </div>
                        <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                            <?php foreach ($unpaidItems as $unpaid): ?>
                                <label class="flex items-center justify-between p-3 rounded-xl border border-slate-200 dark:border-gray-700 bg-slate-50/60 dark:bg-gray-900/40 cursor-pointer select-unpaid-item">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <input type="checkbox" value="<?= $unpaid['id_tagihan'] ?>" data-harga="<?= $unpaid['harga_satuan'] ?>" class="h-4 w-4 rounded text-emerald-600 unpaid-check">
                                        <span class="text-xs font-semibold text-slate-800 dark:text-gray-200 truncate"><?= esc($unpaid['nama_item']) ?></span>
                                    </div>
                                    <span class="text-xs font-mono tabular-nums font-bold text-emerald-600 shrink-0 ml-2"><?= format_rupiah($unpaid['harga_satuan']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="fl-field fl-field--no-icon">
                        <input type="number" name="jumlah" id="inputJumlahBayar" required min="1" readonly placeholder="0"
                               class="font-bold font-mono tabular-nums text-emerald-600 dark:text-emerald-400 bg-slate-100 dark:bg-gray-900">
                        <label for="inputJumlahBayar">Nominal Bayar (Rp) *</label>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="fl-field fl-field--no-icon">
                            <input type="date" name="tanggal" id="inputTanggalBayar" required value="<?= date('Y-m-d') ?>">
                            <label for="inputTanggalBayar">Tanggal *</label>
                        </div>
                        <div class="fl-field fl-field--no-icon">
                            <select name="metode" id="selectMetodeBayar">
                                <option value="Tunai">Tunai</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                            <label for="selectMetodeBayar">Metode</label>
                        </div>
                    </div>

                    <div class="fl-field fl-field--no-icon">
                        <textarea name="keterangan" id="inputKeteranganBayar" rows="2" placeholder="contoh: Pembayaran tahap 1..."></textarea>
                        <label for="inputKeteranganBayar">Catatan (Opsional)</label>
                    </div>

                    <div>
                        <label for="inputBuktiBayar" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-gray-300">Bukti Bayar (Opsional)</label>
                        <input type="file" name="bukti_pembayaran[]" id="inputBuktiBayar" multiple accept="image/*"
                               class="w-full text-xs text-slate-500 file:mr-2.5 file:rounded-xl file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#5B5FEF]">
                    </div>

                    <button type="submit" id="btnSubmitBayar"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 py-3 px-4 text-xs font-bold text-white shadow-sm active:scale-95 transition cursor-pointer">
                        <span class="material-symbols-outlined text-base">savings</span>
                        <span>Catat Pembayaran Sekarang</span>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <!-- TAB 3: RIWAYAT -->
    <section id="panel-riwayat" class="mobile-detail-panel space-y-3 <?= $defaultTab === 'riwayat' ? '' : 'hidden' ?>">
        <?php if (empty($riwayatBayar)): ?>
            <div class="rounded-2xl bg-white p-8 text-center border border-slate-100 dark:bg-gray-800 dark:border-gray-700">
                <span class="material-symbols-outlined text-3xl text-slate-300">payments</span>
                <p class="mt-1 text-xs text-slate-400">Belum ada transaksi pembayaran.</p>
            </div>
        <?php else: ?>
            <?php $no = 1; foreach ($riwayatBayar as $bayar):
                $bukti = !empty($bayar['bukti_pembayaran']) ? json_decode($bayar['bukti_pembayaran'], true) : [];
            ?>
                <div class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#5B5FEF] text-xs font-bold text-white font-mono"><?= $no++ ?></span>
                            <div>
                                <p class="text-sm font-extrabold font-mono tabular-nums text-emerald-600 dark:text-emerald-400"><?= format_rupiah($bayar['jumlah']) ?></p>
                                <p class="text-[11px] text-slate-500 dark:text-gray-400">
                                    <?= date('d/m/Y', strtotime($bayar['tanggal'])) ?> &bull; <?= esc($bayar['metode'] ?? 'Tunai') ?>
                                </p>
                            </div>
                        </div>
                        <form action="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/pembayaran/hapus') ?>" method="post" onsubmit="return confirm('Batalkan transaksi ini? Status tagihan terkait akan kembali BELUM LUNAS.')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id_pembayaran" value="<?= $bayar['id_pembayaran'] ?>">
                            <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-600 dark:bg-red-500/15 dark:text-red-400">
                                <span class="material-symbols-outlined text-xs">delete</span>
                                <span>Batalkan</span>
                            </button>
                        </form>
                    </div>

                    <?php if (!empty($bayar['keterangan'])): ?>
                        <p class="text-xs italic text-slate-600 dark:text-gray-300">"<?= esc($bayar['keterangan']) ?>"</p>
                    <?php endif; ?>

                    <div class="pt-2 border-t border-slate-100 dark:border-gray-700">
                        <?php if (!empty($bukti)): ?>
                            <div class="flex flex-wrap gap-2 mb-2">
                                <?php foreach ($bukti as $idx => $file): ?>
                                    <div class="relative">
                                        <a href="<?= base_url('files/bukti-pembayaran/' . $file) ?>" target="_blank" class="block w-12 h-12 rounded-lg overflow-hidden border border-slate-200 dark:border-gray-700">
                                            <img src="<?= base_url('files/bukti-pembayaran/' . $file) ?>" alt="Bukti" class="w-full h-full object-cover">
                                        </a>
                                        <form action="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/hapus-bukti') ?>" method="post" class="absolute -top-1.5 -right-1.5" onsubmit="return confirm('Hapus file bukti ini?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id_pembayaran" value="<?= $bayar['id_pembayaran'] ?>">
                                            <input type="hidden" name="index" value="<?= $idx ?>">
                                            <button type="submit" class="bg-red-600 text-white rounded-full w-4 h-4 flex items-center justify-center shadow">
                                                <span class="material-symbols-outlined text-[11px]">close</span>
                                            </button>
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <form action="<?= base_url('verifikator/pembiayaan/siswa/' . $siswa['id_siswa'] . '/upload-bukti') ?>" method="post" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id_pembayaran" value="<?= $bayar['id_pembayaran'] ?>">
                            <label class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#5B5FEF] cursor-pointer">
                                <span class="material-symbols-outlined text-sm">add_a_photo</span>
                                <span>Unggah Bukti</span>
                                <input type="file" name="bukti_pembayaran[]" multiple accept="image/*" class="hidden" onchange="this.form.submit()">
                            </label>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switcher
    const tabs = document.querySelectorAll('.mobile-detail-tab');
    const panels = document.querySelectorAll('.mobile-detail-panel');
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const target = this.dataset.tab;
            tabs.forEach(t => {
                t.className = 'mobile-detail-tab rounded-xl py-2 text-xs font-bold transition cursor-pointer text-slate-600 dark:text-gray-400';
            });
            this.className = 'mobile-detail-tab rounded-xl py-2 text-xs font-bold transition cursor-pointer bg-white text-[#5B5FEF] shadow-xs dark:bg-gray-700 dark:text-white';
            panels.forEach(p => p.classList.toggle('hidden', p.id !== 'panel-' + target));
        });
    });

    // Checklist & Total Bayar
    const checkAllUnpaid = document.getElementById('checkAllUnpaid');
    const inputJumlahBayar = document.getElementById('inputJumlahBayar');
    const tagihanIdsHidden = document.getElementById('tagihanIdsHidden');
    const unpaidChecks = document.querySelectorAll('.unpaid-check');
    const formBayar = document.getElementById('formMobileDetailBayar');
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
        if (checkAllUnpaid) checkAllUnpaid.checked = unpaidChecks.length > 0 && [...unpaidChecks].every(cb => cb.checked);
    }

    if (checkAllUnpaid) {
        checkAllUnpaid.addEventListener('change', function() {
            unpaidChecks.forEach(cb => cb.checked = this.checked);
            kalkulasiTotalBayar();
        });
    }
    unpaidChecks.forEach(cb => cb.addEventListener('change', kalkulasiTotalBayar));
    if (unpaidChecks.length > 0) {
        unpaidChecks.forEach(cb => cb.checked = true);
        kalkulasiTotalBayar();
    }

    if (formBayar) {
        formBayar.addEventListener('submit', function(e) {
            if ((parseInt(inputJumlahBayar.value) || 0) <= 0) {
                e.preventDefault();
                alert('Pilih setidaknya satu item tagihan yang akan dibayar.');
                return false;
            }
            if (btnSubmitBayar) {
                btnSubmitBayar.disabled = true;
                btnSubmitBayar.classList.add('opacity-75', 'cursor-not-allowed');
                btnSubmitBayar.innerHTML = '<span class="material-symbols-outlined animate-spin text-base">progress_activity</span> Menyimpan...';
            }
        });
    }
});
</script>
<?= $this->endSection() ?>
