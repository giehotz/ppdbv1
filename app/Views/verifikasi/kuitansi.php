<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Verifikasi Kuitansi') ?> - <?= esc($instansi['nama_sekolah'] ?? 'PPDB') ?></title>
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background-color: #f4f7f6; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>
<body class="min-h-screen text-slate-800 py-6 px-4 flex flex-col items-center justify-center">
<?php
$logoFile = (string) ($instansi['logo_sekolah'] ?? '');
$logoUrl = ($logoFile !== '' && file_exists(FCPATH . 'uploads/logo/' . $logoFile))
    ? base_url('uploads/logo/' . rawurlencode($logoFile))
    : '';
$namaSekolah = (string) ($instansi['nama_sekolah'] ?? 'Panitia PPDB');
?>

<div class="w-full max-w-lg space-y-4">
    <!-- Header Instansi -->
    <div class="flex items-center justify-center gap-3">
        <?php if ($logoUrl !== ''): ?>
            <img src="<?= $logoUrl ?>" alt="Logo Sekolah" class="h-11 w-11 object-contain">
        <?php endif; ?>
        <div class="text-center">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Sistem Verifikasi Resmi</p>
            <h1 class="text-sm font-extrabold text-slate-900"><?= esc($namaSekolah) ?></h1>
        </div>
    </div>

    <?php if (($status ?? '') === 'success'): ?>
        <?php
        $lastPay = $riwayatBayar[0] ?? null;
        $verifikator = $lastPay['diverifikasi_oleh'] ?? 'Admin / Verifikator';
        $waktuVerif = !empty($lastPay['created_at'])
            ? date('d F Y, H:i', strtotime((string) $lastPay['created_at'])) . ' WIB'
            : (!empty($lastPay['tanggal']) ? date('d F Y', strtotime((string) $lastPay['tanggal'])) : '-');
        ?>

        <!-- Card Utama: Kuitansi Sah -->
        <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <div style="background: linear-gradient(135deg, #064E3B 0%, #059669 100%);" class="p-5 text-white text-center">
                <div class="mx-auto mb-2 flex h-12 w-12 items-center justify-center rounded-full bg-white/20">
                    <span class="material-symbols-outlined text-3xl text-white">verified</span>
                </div>
                <span class="inline-block rounded-full bg-white/20 px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider">
                    Kuitansi Sah &amp; Terverifikasi
                </span>
                <h2 class="mt-2 text-2xl font-extrabold font-mono">
                    Rp <?= number_format((int) ($totalLunas ?? 0), 0, ',', '.') ?>,-
                </h2>
                <p class="text-xs text-emerald-100 mt-0.5">Status Tagihan: <strong>LUNAS</strong></p>
            </div>

            <div class="p-5 space-y-4">
                <!-- Identitas & Verifikator -->
                <div class="rounded-xl bg-slate-50 border border-slate-100 p-3.5 space-y-2 text-xs">
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">No. Pendaftaran</span>
                        <span class="font-mono font-bold text-slate-900"><?= esc($noPendaftaran) ?></span>
                    </div>
                    <div class="flex justify-between gap-2 border-t border-slate-200/70 pt-2">
                        <span class="text-slate-500">Nama Siswa</span>
                        <span class="font-bold text-slate-900 text-right"><?= esc($namaSiswa) ?></span>
                    </div>
                    <div class="flex justify-between gap-2 border-t border-slate-200/70 pt-2">
                        <span class="text-slate-500">Diverifikasi Oleh</span>
                        <span class="font-bold text-emerald-700 text-right"><?= esc($verifikator) ?></span>
                    </div>
                    <div class="flex justify-between gap-2 border-t border-slate-200/70 pt-2">
                        <span class="text-slate-500">Waktu Verifikasi</span>
                        <span class="font-semibold text-slate-800 text-right"><?= esc($waktuVerif) ?></span>
                    </div>
                </div>

                <!-- Rincian Item Pembayaran -->
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Rincian Item Pembayaran</h3>
                    <div class="divide-y divide-slate-100 rounded-xl border border-slate-100">
                        <?php foreach (($tagihan ?? []) as $t): ?>
                            <div class="flex items-center justify-between px-3.5 py-2.5 text-xs">
                                <span class="font-medium text-slate-700"><?= esc($t['nama_item'] ?? '-') ?></span>
                                <span class="font-mono font-bold text-slate-900">Rp <?= number_format((int) ($t['harga_satuan'] ?? 0), 0, ',', '.') ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if (!empty($riwayatBayar)): ?>
                <!-- Riwayat Verifikasi Pembayaran -->
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Log Verifikasi Pembayaran</h3>
                    <div class="space-y-2">
                        <?php foreach ($riwayatBayar as $rb): ?>
                            <div class="flex items-center justify-between rounded-xl bg-emerald-50/60 border border-emerald-100 px-3.5 py-2.5 text-xs">
                                <div>
                                    <p class="font-bold text-slate-800"><?= esc($rb['diverifikasi_oleh'] ?: 'Admin') ?></p>
                                    <p class="text-[11px] text-slate-500">
                                        <?= !empty($rb['created_at']) ? date('d/m/Y H:i', strtotime((string) $rb['created_at'])) . ' WIB' : date('d/m/Y', strtotime((string) $rb['tanggal'])) ?>
                                        • <?= esc($rb['metode'] ?? 'Tunai') ?>
                                    </p>
                                </div>
                                <span class="font-mono font-bold text-emerald-700">Rp <?= number_format((int) ($rb['jumlah'] ?? 0), 0, ',', '.') ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Penjelasan Fungsi QR Code -->
                <div class="rounded-xl bg-blue-50/70 border border-blue-100 p-3.5 flex items-start gap-2.5 text-xs text-blue-900">
                    <span class="material-symbols-outlined text-blue-600 text-[18px] shrink-0 mt-0.5">qr_code_2</span>
                    <div class="leading-relaxed text-[11px]">
                        <strong class="block text-blue-950 mb-0.5">Fungsi QR Code Verifikasi</strong>
                        QR Code pada kuitansi ini memuat tanda tangan digital terenkripsi (HMAC) yang terikat langsung pada nomor pendaftaran dan nominal lunas di server. Pemindaian QR memastikan keaslian dokumen serta mencegah pemalsuan atau perubahan nominal kuitansi.
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- Card Gagal / Token Tidak Valid -->
        <div class="rounded-2xl bg-white border border-red-200 shadow-sm p-6 text-center space-y-3">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-50 text-red-600">
                <span class="material-symbols-outlined text-3xl">gpp_bad</span>
            </div>
            <h2 class="text-base font-extrabold text-slate-900"><?= esc($title ?? 'Verifikasi Gagal') ?></h2>
            <p class="text-xs text-slate-600 leading-relaxed"><?= esc($message ?? 'Kuitansi tidak dapat diverifikasi.') ?></p>
        </div>
    <?php endif; ?>

    <!-- Catatan Kecil Footer -->
    <footer class="text-center px-3 pt-1 space-y-1">
        <p class="text-[11px] font-semibold text-slate-600">
            Catatan: Harap simpan bukti kuitansi ini (cetak fisik atau simpan sebagai PDF) sebagai bukti pembayaran yang sah.
        </p>
        <p class="text-[10px] text-slate-400">
            &copy; <?= date('Y') ?> <?= esc($namaSekolah) ?> • Kode Verifikasi: <span class="font-mono"><?= esc($sig ?? '-') ?></span>
        </p>
    </footer>
</div>

</body>
</html>
