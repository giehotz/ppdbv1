<?php
helper('qr');

$terbilangId = static function (int $n) use (&$terbilangId): string {
    $satuan = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
    if ($n < 12) return $satuan[$n];
    if ($n < 20) return $terbilangId($n - 10) . ' Belas';
    if ($n < 100) return trim($terbilangId(intdiv($n, 10)) . ' Puluh ' . $terbilangId($n % 10));
    if ($n < 200) return trim('Seratus ' . $terbilangId($n - 100));
    if ($n < 1000) return trim($terbilangId(intdiv($n, 100)) . ' Ratus ' . $terbilangId($n % 100));
    if ($n < 2000) return trim('Seribu ' . $terbilangId($n - 1000));
    if ($n < 1000000) return trim($terbilangId(intdiv($n, 1000)) . ' Ribu ' . $terbilangId($n % 1000));
    if ($n < 1000000000) return trim($terbilangId(intdiv($n, 1000000)) . ' Juta ' . $terbilangId($n % 1000000));
    return trim($terbilangId(intdiv($n, 1000000000)) . ' Miliar ' . $terbilangId($n % 1000000000));
};

$nominal = (int) ($totalLunas ?? 0);
$terbilangText = $nominal > 0 ? trim($terbilangId($nominal)) . ' Rupiah' : 'Nol Rupiah';
$noKuitansi = (string) ($siswa['no_pendaftaran'] ?? '-');
$namaSiswa = (string) ($siswa['nama_lengkap'] ?? '-');
$nisn = (string) ($siswa['nisn'] ?? '');
$terimaDari = $nisn !== '' ? "{$namaSiswa} (NISN: {$nisn})" : $namaSiswa;

$itemNames = [];
foreach (($tagihan ?? []) as $t) {
    if (!empty($t['nama_item'])) {
        $itemNames[] = $t['nama_item'];
    } elseif (!empty($t['keterangan'])) {
        $itemNames[] = $t['keterangan'];
    }
}
$untukPembayaran = !empty($itemNames)
    ? 'Pembayaran PPDB: ' . implode(', ', array_unique($itemNames))
    : 'Pembayaran Biaya Pendaftaran PPDB (Lunas)';

$tglBayar = !empty($riwayatBayar[0]['tgl_bayar'])
    ? date('d F Y', strtotime((string) $riwayatBayar[0]['tgl_bayar']))
    : date('d F Y');
$petugas = session()->get('nama_lengkap') ?: session()->get('username') ?: 'Verifikator PPDB';

$logoFile = (string) ($web['logo_sekolah'] ?? '');
$logoUrl = ($logoFile !== '' && file_exists(FCPATH . 'uploads/logo/' . $logoFile))
    ? base_url('uploads/logo/' . rawurlencode($logoFile))
    : '';
$sig = \App\Controllers\Verify::kuitansiSignature($noKuitansi, $nominal);
$verifyUrl = base_url('verify/kuitansi/' . rawurlencode($noKuitansi) . '?sig=' . $sig);
$qrDataUri = function_exists('generate_qr_base64') ? generate_qr_base64($verifyUrl, 110, 4, 'M') : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kuitansi - <?= esc($noKuitansi) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Forum&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: #dcdcdc;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
      gap: 16px;
      font-family: 'Forum', 'Georgia', serif;
    }

    .toolbar {
      display: flex;
      gap: 10px;
      align-items: center;
      font-family: system-ui, -apple-system, sans-serif;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 9px 16px;
      border-radius: 10px;
      border: none;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
    }

    .btn-print {
      background-color: #059669;
      color: #ffffff;
    }

    .btn-back {
      background-color: #ffffff;
      color: #334155;
      border: 1px solid #cbd5e1;
    }

    .receipt-scroll {
      max-width: 100%;
      overflow-x: auto;
    }

    /* Kertas Kuitansi */
    .receipt-paper {
      width: 960px;
      height: 430px;
      background-color: #f4f4f0;
      padding: 18px 16px;
      display: flex;
      gap: 14px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
      position: relative;
      overflow: hidden;
    }

    .serrated-box {
      position: relative;
      background-color: #ebe4a0;
      background-image:
        repeating-linear-gradient(
          60deg,
          rgba(255, 255, 255, 0.25) 0px,
          rgba(255, 255, 255, 0.25) 1px,
          transparent 1px,
          transparent 7px
        ),
        repeating-linear-gradient(
          -60deg,
          rgba(196, 182, 92, 0.2) 0px,
          rgba(196, 182, 92, 0.2) 1px,
          transparent 1px,
          transparent 7px
        );
      box-shadow: inset 0 0 25px rgba(190, 175, 85, 0.35);
    }

    .serrated-box::before {
      content: "";
      position: absolute;
      inset: -4px;
      pointer-events: none;
      border: 4px solid transparent;
      border-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12'%3E%3Cpolygon points='0,6 6,0 12,6 6,12' fill='%23ebe4a0'/%3E%3C/svg%3E") 4 round;
    }

    /* === PANEL KIRI (BINGKAI ORNAMEN) === */
    .left-panel {
      width: 145px;
      height: 100%;
      padding: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .ornate-border {
      width: 100%;
      height: 100%;
      position: relative;
      border: 2px solid #4a4a42;
      background-image: radial-gradient(circle at center, rgba(255, 255, 255, 0.28) 0%, transparent 65%);
    }

    .ornate-border-svg {
      position: absolute;
      inset: -4px;
      width: calc(100% + 8px);
      height: calc(100% + 8px);
      pointer-events: none;
    }

    /* === PANEL KANAN (ISI KUITANSI) === */
    .main-panel {
      flex: 1;
      height: 100%;
      padding: 28px 34px 24px 32px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      color: #363630;
      overflow: hidden;
    }

    .watermark-svg {
      position: absolute;
      top: 50%;
      left: 52%;
      transform: translate(-50%, -50%);
      width: 390px;
      height: 390px;
      opacity: 0.25;
      pointer-events: none;
    }

    .watermark-logo {
      position: absolute;
      top: 50%;
      left: 52%;
      transform: translate(-50%, -50%);
      width: 260px;
      height: 260px;
      object-fit: contain;
      opacity: 0.05;
      pointer-events: none;
      z-index: 1;
    }

    .form-content {
      position: relative;
      z-index: 2;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .row {
      display: flex;
      align-items: flex-end;
      width: 100%;
    }

    .label {
      font-size: 24px;
      letter-spacing: 0.4px;
      line-height: 1;
      white-space: nowrap;
      padding-right: 10px;
      color: #3a3a33;
    }

    .line {
      flex: 1;
      border-bottom: 1.5px solid #44443c;
      min-height: 22px;
      padding: 0 8px 2px;
      font-size: 19px;
      color: #1f2937;
      font-weight: 600;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .row-no .line {
      flex: 0 0 210px;
      font-family: monospace;
      font-size: 16px;
    }

    .row-terima .label {
      width: 195px;
    }

    .row-jumlah {
      align-items: center;
      margin-top: -2px;
      margin-bottom: -2px;
    }

    .row-jumlah .label {
      width: 195px;
      align-self: flex-start;
      padding-top: 6px;
    }

    .slanted-lines {
      flex: 1;
      height: 36px;
      margin-left: -10px;
      margin-right: 12px;
      transform: skewX(-32deg);
      border-top: 1.5px solid #44443c;
      border-bottom: 1.5px solid #44443c;
      background-image: repeating-linear-gradient(
        to bottom,
        transparent 0px,
        transparent 3.5px,
        #525248 3.5px,
        #525248 4.5px
      );
      display: flex;
      align-items: center;
      padding: 0 18px;
    }

    .slanted-text {
      transform: skewX(32deg);
      font-size: 15.5px;
      font-weight: 700;
      color: #1f2937;
      background-color: rgba(235, 228, 160, 0.88);
      padding: 1px 8px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 100%;
    }

    .row-untuk {
      align-items: flex-start;
    }

    .row-untuk .label {
      padding-right: 12px;
      padding-top: 2px;
    }

    .row-untuk .line {
      white-space: normal;
      overflow: visible;
      text-overflow: clip;
      font-size: 15.5px;
      line-height: 24px;
      min-height: 48px;
      border-bottom: none;
      padding: 0 8px;
      background-image: repeating-linear-gradient(
        to bottom,
        transparent 0,
        transparent 22.5px,
        #44443c 22.5px,
        #44443c 24px
      );
    }

    .extra-line {
      width: 100%;
      border-bottom: 1.5px solid #44443c;
      height: 21px;
      padding: 0 8px 2px;
      font-size: 14px;
      color: #1f2937;
    }

    .date-line-wrap {
      display: flex;
      justify-content: flex-end;
      margin-top: 6px;
    }

    .date-line {
      width: 44%;
      border-bottom: 1.5px solid #44443c;
      min-height: 20px;
      text-align: center;
      font-size: 16px;
      color: #1f2937;
      padding-bottom: 2px;
    }

    .bottom-section {
      position: relative;
      z-index: 2;
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      margin-top: auto;
      padding-bottom: 2px;
    }

    .rp-box {
      width: 300px;
      border-top: 2px solid #3f3f38;
      border-bottom: 2px solid #3f3f38;
      padding: 4px 0;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .rp-label {
      font-size: 25px;
      line-height: 1;
      color: #363630;
      padding-left: 2px;
    }

    .rp-slanted {
      flex: 1;
      height: 30px;
      margin-right: 10px;
      transform: skewX(-32deg);
      background-image: repeating-linear-gradient(
        to bottom,
        #4e4e45 0px,
        #4e4e45 1px,
        transparent 1px,
        transparent 4.5px
      );
      display: flex;
      align-items: center;
      padding: 0 14px;
    }

    .rp-value {
      transform: skewX(32deg);
      font-size: 20px;
      font-weight: 700;
      color: #111827;
      background-color: rgba(235, 228, 160, 0.9);
      padding: 0 6px;
      font-family: monospace;
    }

    .signer {
      width: 34%;
      text-align: center;
      font-size: 14px;
      color: #363630;
    }

    .qr-verify-box {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 2px;
    }

    .qr-verify-box img {
      width: 64px;
      height: 64px;
      display: block;
      background: #ffffff;
      padding: 3px;
      border: 1px solid #4a4a42;
      border-radius: 4px;
    }

    .qr-verify-box span {
      font-family: system-ui, -apple-system, sans-serif;
      font-size: 9px;
      font-weight: 600;
      color: #4a4a42;
      letter-spacing: 0.2px;
    }

    @media print {
      @page {
        size: A4 landscape;
        margin: 10mm;
      }
      body {
        background: #ffffff;
        padding: 0;
        min-height: auto;
      }
      .no-print {
        display: none !important;
      }
      .receipt-paper {
        box-shadow: none;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
    }
  </style>
</head>
<body>

  <div class="toolbar no-print">
    <a href="<?= base_url('verifikator/pembiayaan/siswa/' . (int) ($siswa['id_siswa'] ?? 0)) ?>" class="btn btn-back">&larr; Kembali</a>
    <button type="button" onclick="window.print()" class="btn btn-print">Cetak / Simpan PDF</button>
  </div>

  <div class="receipt-scroll">
    <div class="receipt-paper">
      <!-- PANEL KIRI -->
      <div class="left-panel serrated-box">
        <div class="ornate-border">
          <svg class="ornate-border-svg" viewBox="0 0 130 380" preserveAspectRatio="none">
            <defs>
              <pattern id="chain-h" width="12" height="8" patternUnits="userSpaceOnUse">
                <ellipse cx="6" cy="4" rx="5" ry="2.6" fill="none" stroke="#3f3f37" stroke-width="1.4"/>
                <circle cx="6" cy="4" r="1" fill="#3f3f37"/>
              </pattern>
              <pattern id="chain-v" width="8" height="12" patternUnits="userSpaceOnUse">
                <ellipse cx="4" cy="6" rx="2.6" ry="5" fill="none" stroke="#3f3f37" stroke-width="1.4"/>
                <circle cx="4" cy="6" r="1" fill="#3f3f37"/>
              </pattern>
            </defs>
            <rect x="6" y="1" width="118" height="8" fill="url(#chain-h)"/>
            <rect x="6" y="371" width="118" height="8" fill="url(#chain-h)"/>
            <rect x="1" y="6" width="8" height="368" fill="url(#chain-v)"/>
            <rect x="121" y="6" width="8" height="368" fill="url(#chain-v)"/>
            <circle cx="5" cy="5" r="4" fill="#3f3f37"/>
            <circle cx="125" cy="5" r="4" fill="#3f3f37"/>
            <circle cx="5" cy="375" r="4" fill="#3f3f37"/>
            <circle cx="125" cy="375" r="4" fill="#3f3f37"/>
          </svg>
        </div>
      </div>

      <!-- PANEL KANAN (UTAMA) -->
      <div class="main-panel serrated-box">
        <svg class="watermark-svg" viewBox="0 0 200 200">
          <g fill="none" stroke="#ffffff" stroke-width="0.9">
            <circle cx="100" cy="100" r="88" stroke-dasharray="3 2"/>
            <circle cx="100" cy="100" r="82"/>
            <circle cx="100" cy="100" r="74" stroke-dasharray="5 3"/>
            <circle cx="100" cy="100" r="64"/>
            <circle cx="100" cy="100" r="52" stroke-dasharray="2 2"/>
            <circle cx="100" cy="100" r="38"/>
            <circle cx="100" cy="100" r="22"/>
            <ellipse cx="100" cy="100" rx="85" ry="30" transform="rotate(0 100 100)"/>
            <ellipse cx="100" cy="100" rx="85" ry="30" transform="rotate(30 100 100)"/>
            <ellipse cx="100" cy="100" rx="85" ry="30" transform="rotate(60 100 100)"/>
            <ellipse cx="100" cy="100" rx="85" ry="30" transform="rotate(90 100 100)"/>
            <ellipse cx="100" cy="100" rx="85" ry="30" transform="rotate(120 100 100)"/>
          <ellipse cx="100" cy="100" rx="85" ry="30" transform="rotate(150 100 100)"/>
          </g>
        </svg>

        <?php if ($logoUrl !== ''): ?>
          <img src="<?= $logoUrl ?>" alt="Watermark Logo Sekolah" class="watermark-logo">
        <?php endif; ?>

        <div class="form-content">
          <div class="row row-no">
            <span class="label">No.</span>
            <div class="line"><?= esc($noKuitansi) ?></div>
          </div>

          <div class="row row-terima">
            <span class="label">Telah terima dari</span>
            <div class="line"><?= esc($terimaDari) ?></div>
          </div>

          <div class="row row-jumlah">
            <span class="label">Uang sejumlah</span>
            <div class="slanted-lines">
              <span class="slanted-text"><?= esc($terbilangText) ?></span>
            </div>
          </div>

          <div class="row row-untuk">
            <span class="label">Untuk pembayaran</span>
            <div class="line"><?= esc($untukPembayaran) ?></div>
          </div>

          <div class="extra-line">Status: LUNAS (Total Tagihan Rp <?= number_format((int) ($totalTagihan ?? $nominal), 0, ',', '.') ?>)</div>

          <div class="date-line-wrap">
            <div class="date-line"><?= esc($tglBayar) ?></div>
          </div>
        </div>

        <div class="bottom-section">
          <div class="rp-box">
            <span class="rp-label">Rp.</span>
            <div class="rp-slanted">
              <span class="rp-value"><?= number_format($nominal, 0, ',', '.') ?>,-</span>
            </div>
          </div>
          <?php if ($qrDataUri !== ''): ?>
            <div class="qr-verify-box" title="<?= esc($verifyUrl) ?>">
              <img src="<?= $qrDataUri ?>" alt="QR Verifikasi Kuitansi">
              <span>Scan Verifikasi</span>
            </div>
          <?php endif; ?>
          <div class="signer">Penerima: <strong><?= esc($petugas) ?></strong></div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
