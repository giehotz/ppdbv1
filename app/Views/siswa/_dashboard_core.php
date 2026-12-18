<?php
// Mapping status & data ringkasan untuk dashboard siswa (mobile-first, 1 sumber untuk desktop & mobile)
$namaDepan   = explode(' ', trim((string) ($siswa['nama_lengkap'] ?? 'Siswa')))[0] ?: 'Siswa';
$noReg       = (string) ($siswa['no_pendaftaran'] ?? '-');
$jalur       = (string) ($siswa['jalur_pendaftaran'] ?? 'Reguler');
$verifStatus = (string) ($siswa['status_verifikasi'] ?? 'Menunggu');
$statusLulus = (string) ($siswa['status_lulus'] ?? 'Menunggu');
$pct         = (int) ($completionPercentage ?? 0);
$bCount      = (int) ($berkasCount ?? 0);
$bReq        = (int) ($berkasRequiredCount ?? 5);
$sisa        = (int) ($sisaTagihan ?? 0);
$totTagihan  = (int) ($totalTagihan ?? 0);
$isLunas     = (bool) ($statusLunas ?? false);
$showBiaya   = (bool) ($tampilPembiayaan ?? true);

// Peta berkas per jenis
$requiredDocs = [
    'kk'       => 'Kartu Keluarga',
    'akte'     => 'Akte Kelahiran',
    'ijazah'   => 'Ijazah / SKHUN',
    'foto'     => 'Pas Foto 3x4',
    'ktp_ortu' => 'KTP Orang Tua',
];
$berkasByJenis = [];
$warnings = [];
foreach (($berkasList ?? []) as $b) {
    $jenis = (string) ($b['jenis_berkas'] ?? '');
    if ($jenis !== '') {
        $berkasByJenis[$jenis] = $b;
    }
    if (($b['status_verifikasi'] ?? '') === 'invalid') {
        $warnings[] = [
            'label'  => $requiredDocs[$jenis] ?? ucfirst(str_replace('_', ' ', $jenis)),
            'reason' => trim((string) ($b['keterangan'] ?? '')) ?: 'Berkas ditolak verifikator, silakan unggah ulang.',
            'url'    => base_url('siswa/berkas'),
        ];
    }
}
if ($verifStatus === 'Ditolak' && empty($warnings)) {
    $warnings[] = [
        'label'  => 'Verifikasi Pendaftaran',
        'reason' => trim((string) ($siswa['catatan_verifikasi'] ?? '')) ?: 'Periksa kembali biodata dan berkas Anda.',
        'url'    => base_url('siswa/berkas'),
    ];
}

// 2. Kartu Status Utama (urutan prioritas: perlu perbaikan > kurang > bayar > menunggu > selesai/lulus)
$hasPerluPerbaikan = !empty($warnings);
$kurangBerkas = max(0, $bReq - $bCount);
$duAktif = ($web['daftar_ulang_aktif'] ?? '1') == '1';
$tglTutupDu = (!empty($web['tgl_tutup_daftar_ulang']) && $web['tgl_tutup_daftar_ulang'] !== '0000-00-00 00:00:00')
    ? strtotime((string) $web['tgl_tutup_daftar_ulang']) : null;
$isDuOpen = $duAktif && (!$tglTutupDu || $tglTutupDu >= time());

if ($hasPerluPerbaikan) {
    $statusCard = [
        'badge'    => 'Perlu Perbaikan',
        'desc'     => 'Ada berkas yang perlu diganti. Lihat alasannya di bawah.',
        'cta_text' => 'Perbaiki Berkas',
        'cta_url'  => base_url('siswa/berkas'),
        'wrap'     => 'border-red-200 bg-red-50/90 text-red-950 dark:border-red-900/50 dark:bg-red-950/30 dark:text-red-100',
        'badgeCls' => 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-300',
        'btnCls'   => 'bg-red-600 hover:bg-red-700 text-white',
    ];
    $primaryKey = 'berkas';
} elseif ($pct < 100) {
    $statusCard = [
        'badge'    => 'Belum Lengkap',
        'desc'     => 'Lengkapi biodata dulu agar berkas bisa diperiksa panitia.',
        'cta_text' => 'Lengkapi Biodata',
        'cta_url'  => base_url('siswa/biodata'),
        'wrap'     => 'border-amber-200 bg-amber-50/90 text-amber-950 dark:border-amber-900/50 dark:bg-amber-950/30 dark:text-amber-100',
        'badgeCls' => 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
        'btnCls'   => 'bg-emerald-600 hover:bg-emerald-700 text-white',
    ];
    $primaryKey = 'biodata';
} elseif ($kurangBerkas > 0) {
    $statusCard = [
        'badge'    => 'Berkas Kurang',
        'desc'     => 'Masih ada ' . $kurangBerkas . ' berkas lagi yang belum diunggah.',
        'cta_text' => 'Unggah Berkas',
        'cta_url'  => base_url('siswa/berkas'),
        'wrap'     => 'border-amber-200 bg-amber-50/90 text-amber-950 dark:border-amber-900/50 dark:bg-amber-950/30 dark:text-amber-100',
        'badgeCls' => 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
        'btnCls'   => 'bg-emerald-600 hover:bg-emerald-700 text-white',
    ];
    $primaryKey = 'berkas';
} elseif ($showBiaya && $totTagihan > 0 && !$isLunas) {
    $statusCard = [
        'badge'    => 'Menunggu Pembayaran',
        'desc'     => 'Selesaikan pembayaran agar pendaftaran Anda tuntas.',
        'cta_text' => 'Lihat Tagihan',
        'cta_url'  => base_url('siswa/pembiayaan'),
        'wrap'     => 'border-amber-200 bg-amber-50/90 text-amber-950 dark:border-amber-900/50 dark:bg-amber-950/30 dark:text-amber-100',
        'badgeCls' => 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
        'btnCls'   => 'bg-emerald-600 hover:bg-emerald-700 text-white',
    ];
    $primaryKey = 'pembiayaan';
} elseif ($verifStatus === 'Menunggu') {
    $statusCard = [
        'badge'    => 'Sedang Diperiksa',
        'desc'     => 'Berkas Anda sedang diperiksa panitia. Anda belum perlu melakukan apa pun.',
        'cta_text' => 'Lihat Berkas',
        'cta_url'  => base_url('siswa/berkas'),
        'wrap'     => 'border-gray-200 bg-white text-gray-900 dark:border-gray-800 dark:bg-white/[0.03] dark:text-white',
        'badgeCls' => 'bg-blue-50 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300',
        'btnCls'   => 'bg-emerald-600 hover:bg-emerald-700 text-white',
    ];
    $primaryKey = 'berkas';
} elseif ($statusLulus === 'Lulus' && empty($daftarUlang) && $isDuOpen) {
    $statusCard = [
        'badge'    => 'Lulus',
        'desc'     => 'Selamat, Anda dinyatakan lulus seleksi. Ikuti info daftar ulang.',
        'cta_text' => 'Daftar Ulang',
        'cta_url'  => base_url('siswa/daftar-ulang'),
        'wrap'     => 'border-emerald-200 bg-emerald-50/90 text-emerald-950 dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-100',
        'badgeCls' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300',
        'btnCls'   => 'bg-emerald-600 hover:bg-emerald-700 text-white',
    ];
    $primaryKey = 'daftar_ulang';
} elseif ($statusLulus === 'Tidak Lulus') {
    $statusCard = [
        'badge'    => 'Lihat Pengumuman',
        'desc'     => 'Hasil seleksi sudah diumumkan.',
        'cta_text' => 'Lihat Pengumuman',
        'cta_url'  => base_url('siswa/kelulusan'),
        'wrap'     => 'border-gray-200 bg-white text-gray-900 dark:border-gray-800 dark:bg-white/[0.03] dark:text-white',
        'badgeCls' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
        'btnCls'   => 'bg-emerald-600 hover:bg-emerald-700 text-white',
    ];
    $primaryKey = 'kelulusan';
} elseif ($verifStatus === 'Terverifikasi' && $statusLulus !== 'Lulus') {
    $statusCard = [
        'badge'    => 'Terverifikasi',
        'desc'     => 'Berkas Anda diterima. Pantau pengumuman kelulusan atau cetak kartu.',
        'cta_text' => 'Cetak Kartu',
        'cta_url'  => base_url('siswa/cetak-kartu'),
        'wrap'     => 'border-emerald-200 bg-emerald-50/90 text-emerald-950 dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-100',
        'badgeCls' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300',
        'btnCls'   => 'bg-emerald-600 hover:bg-emerald-700 text-white',
    ];
    $primaryKey = 'cetak_kartu';
} else {
    $statusCard = [
        'badge'    => 'Pendaftaran Selesai',
        'desc'     => 'Semua tahap selesai. Simpan kartu pendaftaran Anda.',
        'cta_text' => 'Cetak Kartu',
        'cta_url'  => base_url('siswa/cetak-kartu'),
        'wrap'     => 'border-emerald-200 bg-emerald-50/90 text-emerald-950 dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-100',
        'badgeCls' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300',
        'btnCls'   => 'bg-emerald-600 hover:bg-emerald-700 text-white',
    ];
    $primaryKey = 'cetak_kartu';
}

// 4. Progres 5 Tahap
$s1 = $pct >= 100 ? 'done' : 'active';
$s2 = $bCount >= $bReq && !$hasPerluPerbaikan ? 'done' : ($s1 === 'done' ? 'active' : 'pending');
$s3 = $verifStatus === 'Terverifikasi' ? 'done' : ($s2 === 'done' || $hasPerluPerbaikan ? 'active' : 'pending');
$duDone = !empty($daftarUlang) || ($statusLulus === 'Lulus' && (!$showBiaya || $totTagihan === 0 || $isLunas) && !$isDuOpen);
$s4 = $duDone ? 'done' : ($s3 === 'done' ? 'active' : 'pending');
$s5 = ($s4 === 'done' && (!$showBiaya || $totTagihan === 0 || $isLunas)) ? 'done' : 'pending';

$steps5 = [
    ['label' => 'Biodata',      'state' => $s1],
    ['label' => 'Berkas',       'state' => $s2],
    ['label' => 'Verifikasi',   'state' => $s3],
    ['label' => 'Daftar Ulang', 'state' => $s4],
    ['label' => 'Selesai',      'state' => $s5],
];
$activeStage = 5;
$activeDesc  = 'Semua tahap pendaftaran telah selesai.';
foreach ($steps5 as $i => $st) {
    if ($st['state'] !== 'done') {
        $activeStage = $i + 1;
        $activeDesc = match ($i) {
            0 => 'Lengkapi data biodata siswa dan orang tua.',
            1 => 'Unggah seluruh berkas persyaratan wajib.',
            2 => $hasPerluPerbaikan ? 'Perbaiki berkas yang ditolak panitia.' : 'Berkas Anda sedang diperiksa panitia.',
            3 => ($showBiaya && $totTagihan > 0 && !$isLunas) ? 'Selesaikan pembayaran tagihan pendaftaran.' : 'Lanjutkan konfirmasi daftar ulang.',
            default => 'Menunggu penyelesaian tahap akhir.',
        };
        break;
    }
}

// 5. Checklist Kelengkapan (Biodata + 5 berkas wajib)
$checklistItems = [
    [
        'label'  => 'Biodata Siswa & Orang Tua',
        'status' => $pct >= 100 ? 'done' : 'missing',
        'url'    => base_url('siswa/biodata'),
        'reason' => $pct < 100 ? $pct . '% terisi' : '',
    ],
];
foreach ($requiredDocs as $kode => $namaDok) {
    $doc = $berkasByJenis[$kode] ?? null;
    if (!$doc) {
        $st = 'missing';
        $rs = 'Belum diunggah';
    } elseif (($doc['status_verifikasi'] ?? '') === 'invalid') {
        $st = 'rejected';
        $rs = trim((string) ($doc['keterangan'] ?? '')) ?: 'Ditolak verifikator';
    } else {
        $st = 'done';
        $rs = '';
    }
    $checklistItems[] = [
        'label'  => $namaDok,
        'status' => $st,
        'url'    => base_url('siswa/berkas'),
        'reason' => $rs,
    ];
}
$doneCheckCount = count(array_filter($checklistItems, static fn($it) => $it['status'] === 'done'));
$totalCheckCount = count($checklistItems);

// 7. Aksi Cepat
$canCard = (bool) ($canPrintCard ?? false);
$quickActions = [
    [
        'label'   => 'Cetak Kartu',
        'icon'    => 'badge',
        'url'     => base_url('siswa/cetak-kartu'),
        'enabled' => $canCard,
        'reason'  => $canCard ? '' : 'Lengkapi biodata dulu',
    ],
    [
        'label'   => 'Cetak Formulir',
        'icon'    => 'description',
        'url'     => base_url('siswa/cetak-formulir'),
        'enabled' => true,
        'reason'  => '',
    ],
    [
        'label'   => 'Buat Twibbon',
        'icon'    => 'photo_frame',
        'url'     => base_url('siswa/twibbon'),
        'enabled' => true,
        'reason'  => '',
    ],
    [
        'label'   => 'Pesan Panitia',
        'icon'    => 'mail',
        'url'     => base_url('siswa/pesan'),
        'enabled' => true,
        'reason'  => '',
    ],
];
if ($primaryKey !== 'berkas') {
    $quickActions[] = [
        'label'   => 'Unggah Berkas',
        'icon'    => 'upload_file',
        'url'     => base_url('siswa/berkas'),
        'enabled' => true,
        'reason'  => '',
    ];
}
if ($showBiaya && $primaryKey !== 'pembiayaan') {
    $quickActions[] = [
        'label'   => 'Lihat Tagihan',
        'icon'    => 'receipt_long',
        'url'     => base_url('siswa/pembiayaan'),
        'enabled' => true,
        'reason'  => '',
    ];
}

// 9. Kontak WA Panitia dari $web['telepon']
$cleanWa = '';
if (!empty($web['telepon'])) {
    $cleanWa = preg_replace('/[^0-9]/', '', (string) $web['telepon']) ?? '';
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
}
?>

<div class="grid grid-cols-1 lg:grid-cols-12 lg:grid-flow-dense gap-4 sm:gap-5 items-stretch">

    <!-- 1. SAPAAN & IDENTITAS SINGKAT -->
    <section class="lg:col-span-12 px-1 pt-1 pb-1" aria-label="Identitas Pendaftar">
        <h2 class="text-lg sm:text-xl font-bold tracking-tight text-gray-900 dark:text-white leading-snug">
            Halo, <?= esc($namaDepan) ?>
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
            No. Pendaftaran: <span class="font-mono font-semibold text-gray-800 dark:text-gray-200"><?= esc($noReg) ?></span>
            <span aria-hidden="true" class="mx-1">·</span>
            Jalur <?= esc($jalur) ?>
        </p>
    </section>

    <!-- 2. KARTU STATUS UTAMA -->
    <section class="lg:col-span-8 lg:col-start-1 rounded-2xl border p-5 sm:p-6 shadow-theme-xs <?= $statusCard['wrap'] ?>" aria-label="Status Pendaftaran Utama">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 sm:gap-5">
            <div class="space-y-2.5">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold <?= $statusCard['badgeCls'] ?>">
                    <?= esc($statusCard['badge']) ?>
                </span>
                <p class="text-sm leading-relaxed opacity-95">
                    <?= esc($statusCard['desc']) ?>
                </p>
            </div>
            <a href="<?= esc($statusCard['cta_url']) ?>"
               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-xl text-sm font-bold shadow-theme-xs transition-colors shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 <?= $statusCard['btnCls'] ?>">
                <?= esc($statusCard['cta_text']) ?>
            </a>
        </div>
    </section>

    <!-- 3. PERINGATAN YANG BUTUH TINDAKAN (hanya dirender jika ada) -->
    <?php if (!empty($warnings)): ?>
    <section class="lg:col-span-8 lg:col-start-1 rounded-2xl border border-red-200 bg-white p-5 sm:p-6 shadow-theme-xs dark:border-red-900/40 dark:bg-white/[0.03]" aria-label="Perlu Diperbaiki">
        <div class="flex items-center gap-2.5 mb-4">
            <span class="material-symbols-outlined text-red-600 dark:text-red-400 text-xl" aria-hidden="true">warning</span>
            <h3 class="text-base font-bold text-gray-900 dark:text-white">Perlu Diperbaiki</h3>
        </div>
        <ul class="divide-y divide-gray-100 dark:divide-gray-800">
            <?php foreach ($warnings as $w): ?>
            <li class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                <div class="min-w-0 space-y-0.5">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white"><?= esc($w['label']) ?></p>
                    <p class="text-sm text-red-700 dark:text-red-400"><?= esc($w['reason']) ?></p>
                </div>
                <a href="<?= esc($w['url']) ?>"
                   class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl text-sm font-bold text-red-700 bg-red-50 hover:bg-red-100 dark:text-red-300 dark:bg-red-500/15 shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                    Perbaiki
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </section>
    <?php endif; ?>

    <!-- 4. PROGRES PENDAFTARAN (STEPPER 5 TAHAP) -->
    <section class="lg:col-span-8 lg:col-start-1 rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]" aria-label="Progres Pendaftaran">
        <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Progres Pendaftaran</h3>
        <ol class="grid grid-cols-5">
            <?php $totalSteps5 = count($steps5); ?>
            <?php foreach ($steps5 as $idx => $st): ?>
                <?php
                $isDone   = $st['state'] === 'done';
                $isCurr   = $st['state'] === 'active';
                $prevDone = $idx > 0 && (($steps5[$idx - 1]['state'] ?? '') === 'done');
                $dotCls   = $isDone
                    ? 'bg-emerald-600 text-white'
                    : ($isCurr ? 'bg-emerald-100 text-emerald-800 ring-2 ring-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-300' : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400');
                ?>
                <li class="relative flex flex-col items-center text-center min-w-0 px-1">
                    <?php if ($idx > 0): ?>
                        <span aria-hidden="true" class="pointer-events-none absolute top-4 left-0 right-[calc(50%+16px)] h-0.5 -translate-y-1/2 <?= $prevDone ? 'bg-emerald-500' : 'bg-gray-200 dark:bg-gray-700' ?>"></span>
                    <?php endif; ?>
                    <?php if ($idx < $totalSteps5 - 1): ?>
                        <span aria-hidden="true" class="pointer-events-none absolute top-4 left-[calc(50%+16px)] right-0 h-0.5 -translate-y-1/2 <?= $isDone ? 'bg-emerald-500' : 'bg-gray-200 dark:bg-gray-700' ?>"></span>
                    <?php endif; ?>
                    <div class="relative z-10 h-8 w-8 rounded-full flex items-center justify-center text-xs font-bold <?= $dotCls ?>">
                        <?php if ($isDone): ?>
                            <span class="material-symbols-outlined text-base" aria-hidden="true">check</span>
                            <span class="sr-only">Selesai</span>
                        <?php else: ?>
                            <span><?= $idx + 1 ?></span>
                        <?php endif; ?>
                    </div>
                    <span class="mt-2 text-[11px] sm:text-xs font-semibold leading-tight break-words <?= $isCurr || $isDone ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' ?>">
                        <?= esc($st['label']) ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ol>
        <p class="mt-4 pt-3.5 border-t border-gray-100 dark:border-gray-800 text-sm text-gray-700 dark:text-gray-300">
            Tahap <?= $activeStage ?> dari 5 — <?= esc($activeDesc) ?>
        </p>
    </section>

    <!-- 5. CHECKLIST KELENGKAPAN (kanan di desktop, urutan ke-5 di mobile) -->
    <section class="lg:col-span-4 lg:col-start-9 lg:row-start-2 lg:row-span-2 rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]" aria-label="Checklist Kelengkapan">
        <div class="flex items-center justify-between gap-2 mb-4">
            <h3 class="text-base font-bold text-gray-900 dark:text-white">Kelengkapan</h3>
            <span class="text-sm font-semibold text-emerald-700 dark:text-emerald-400"><?= $doneCheckCount ?> dari <?= $totalCheckCount ?></span>
        </div>
        <ul class="divide-y divide-gray-100 dark:divide-gray-800">
            <?php foreach ($checklistItems as $item): ?>
            <li class="py-3 first:pt-0 last:pb-0 flex items-start justify-between gap-3">
                <div class="flex items-start gap-2.5 min-w-0">
                    <?php if ($item['status'] === 'done'): ?>
                        <span class="material-symbols-outlined text-emerald-600 dark:text-emerald-400 text-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                    <?php elseif ($item['status'] === 'rejected'): ?>
                        <span class="material-symbols-outlined text-red-600 dark:text-red-400 text-lg shrink-0 mt-0.5" aria-hidden="true">cancel</span>
                    <?php else: ?>
                        <span class="material-symbols-outlined text-amber-600 dark:text-amber-400 text-lg shrink-0 mt-0.5" aria-hidden="true">radio_button_unchecked</span>
                    <?php endif; ?>
                    <div class="min-w-0 space-y-0.5">
                        <p class="text-sm font-medium text-gray-900 dark:text-white"><?= esc($item['label']) ?></p>
                        <?php if ($item['reason'] !== ''): ?>
                            <p class="text-xs <?= $item['status'] === 'rejected' ? 'text-red-600 dark:text-red-400' : 'text-gray-600 dark:text-gray-400' ?>"><?= esc($item['reason']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if ($item['status'] !== 'done'): ?>
                    <a href="<?= esc($item['url']) ?>" class="inline-flex items-center min-h-[44px] px-2.5 text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-400 shrink-0 focus-visible:outline-2 focus-visible:outline-emerald-600">
                        <?= $item['status'] === 'rejected' ? 'Perbaiki' : 'Isi' ?>
                    </a>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- 6. RINGKASAN TAGIHAN & PEMBAYARAN -->
    <?php if ($showBiaya): ?>
    <section class="lg:col-span-4 lg:col-start-9 rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]" aria-label="Ringkasan Tagihan">
        <h3 class="text-base font-bold text-gray-900 dark:text-white mb-3">Tagihan &amp; Pembayaran</h3>
        <?php if ($totTagihan === 0): ?>
            <p class="text-sm text-gray-600 dark:text-gray-400">Belum ada tagihan.</p>
        <?php elseif ($isLunas): ?>
            <div class="flex items-center justify-between gap-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300">Lunas</span>
                <a href="<?= base_url('siswa/pembiayaan') ?>" class="inline-flex items-center min-h-[44px] px-2 text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-400">Lihat Rincian</a>
            </div>
        <?php else: ?>
            <div class="flex items-center justify-between gap-3">
                <div class="space-y-1.5">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">Belum Lunas</span>
                    <p class="text-sm font-bold text-gray-900 dark:text-white">Sisa: Rp <?= number_format($sisa, 0, ',', '.') ?></p>
                </div>
                <a href="<?= base_url('siswa/pembiayaan') ?>" class="inline-flex items-center min-h-[44px] px-3.5 rounded-xl text-sm font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 dark:text-emerald-300 dark:bg-emerald-500/15 shrink-0">Lihat Rincian</a>
            </div>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <!-- 7. AKSI CEPAT & DOKUMEN -->
    <section class="lg:col-span-8 lg:col-start-1 rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]" aria-label="Aksi Cepat">
        <h3 class="text-base font-bold text-gray-900 dark:text-white mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <?php foreach ($quickActions as $act): ?>
                <?php if ($act['enabled']): ?>
                    <a href="<?= esc($act['url']) ?>"
                       class="flex flex-col items-center justify-center text-center min-h-[76px] p-3.5 sm:p-4 rounded-xl border border-gray-200 bg-gray-50/70 hover:border-emerald-300 hover:bg-emerald-50/50 dark:border-gray-800 dark:bg-gray-800/40 dark:hover:border-emerald-700 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                        <span class="material-symbols-outlined text-emerald-700 dark:text-emerald-400 text-xl mb-1.5" aria-hidden="true"><?= esc($act['icon']) ?></span>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white leading-tight"><?= esc($act['label']) ?></span>
                    </a>
                <?php else: ?>
                    <div class="flex flex-col items-center justify-center text-center min-h-[76px] p-3.5 sm:p-4 rounded-xl border border-gray-200 bg-gray-100/70 text-gray-500 dark:border-gray-800 dark:bg-gray-900/40 dark:text-gray-500" aria-disabled="true">
                        <span class="material-symbols-outlined text-xl mb-1.5" aria-hidden="true"><?= esc($act['icon']) ?></span>
                        <span class="text-sm font-semibold leading-tight"><?= esc($act['label']) ?></span>
                        <span class="text-[11px] mt-1"><?= esc($act['reason']) ?></span>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 8. PENGUMUMAN TERBARU (maks 3, lebar penuh paling bawah di desktop) -->
    <section class="lg:col-span-12 lg:order-last rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]" aria-label="Pengumuman Terbaru">
        <div class="flex items-center justify-between gap-2 mb-4">
            <h3 class="text-base font-bold text-gray-900 dark:text-white">Pengumuman Terbaru</h3>
            <a href="<?= base_url('siswa/pengumuman') ?>" class="inline-flex items-center min-h-[44px] px-2 text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-400">Semua</a>
        </div>
        <?php if (empty($pengumumanTerbaru)): ?>
            <p class="text-sm text-gray-600 dark:text-gray-400">Belum ada pengumuman baru.</p>
        <?php else: ?>
            <ul class="divide-y divide-gray-100 dark:divide-gray-800">
                <?php foreach ($pengumumanTerbaru as $pg): ?>
                    <?php
                    $tglPg = !empty($pg['publish_date']) ? date('d M Y', strtotime((string) $pg['publish_date'])) : date('d M Y', strtotime((string) ($pg['created_at'] ?? 'now')));
                    $isPenting = in_array($pg['tipe'] ?? '', ['ujian', 'kelulusan'], true);
                    ?>
                    <li class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                        <div class="min-w-0 space-y-0.5">
                            <div class="flex items-center gap-2 flex-wrap">
                                <?php if ($isPenting): ?>
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">Penting</span>
                                <?php endif; ?>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white truncate"><?= esc($pg['judul'] ?? '-') ?></p>
                            </div>
                            <p class="text-xs text-gray-600 dark:text-gray-400"><?= esc($tglPg) ?></p>
                        </div>
                        <a href="<?= base_url('siswa/pengumuman') ?>" class="inline-flex items-center min-h-[44px] px-3 text-sm font-semibold text-emerald-700 hover:underline dark:text-emerald-400 shrink-0">Baca</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <!-- 9. BANTUAN & KONTAK PANITIA -->
    <section class="lg:col-span-4 lg:col-start-9 rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.03]" aria-label="Bantuan Panitia">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-emerald-600 dark:text-emerald-400 text-xl" aria-hidden="true">support_agent</span>
            <p class="text-sm font-bold text-gray-900 dark:text-white">Bingung atau ada kendala?</p>
        </div>
        <div class="mt-3 flex flex-wrap items-center gap-2.5">
            <a href="<?= base_url('siswa/pesan') ?>" class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-800 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                <span class="material-symbols-outlined text-base text-gray-600 dark:text-gray-300" aria-hidden="true">mail</span>
                <span>Kirim Pesan Panitia</span>
            </a>
            <?php if ($cleanWa !== ''): ?>
                <a href="https://wa.me/<?= esc($cleanWa) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2.5 rounded-xl bg-emerald-50 text-sm font-semibold text-emerald-800 hover:bg-emerald-100 dark:bg-emerald-500/15 dark:text-emerald-300">
                    <i class="fab fa-whatsapp text-base text-emerald-600 dark:text-emerald-400" aria-hidden="true"></i>
                    <span>WhatsApp Panitia</span>
                </a>
            <?php endif; ?>
        </div>
    </section>

</div>
