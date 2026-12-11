<?php

namespace App\Controllers;

use App\Models\SiswaModel;
use App\Models\TblWebModel;

class Verify extends BaseController
{
    public function index($no_pendaftaran = null)
    {
        if (empty($no_pendaftaran)) {
            return view('verifikasi/index', [
                'status' => 'error',
                'message' => 'Nomor pendaftaran tidak valid atau tidak ditemukan.',
                'title' => 'Verifikasi Gagal'
            ]);
        }

        // Decode the URL encoded parameter just in case
        $no_pendaftaran = urldecode($no_pendaftaran);

        $siswaModel = new SiswaModel();
        $siswa = $siswaModel->where('no_pendaftaran', $no_pendaftaran)->first();

        $webModel = new TblWebModel();
        $instansi = $webModel->first();

        if ($siswa) {
            // Get foto if exists
            $berkasModel = new \App\Models\BerkasModel();
            $berkasFoto = $berkasModel->where('id_siswa', $siswa['id_siswa'])
                ->where('jenis_berkas', 'foto')
                ->orderBy('created_at', 'DESC')
                ->first();
                
            if ($berkasFoto) {
                $siswa['foto_berkas'] = $berkasFoto['path_file'];
            }

            return view('verifikasi/index', [
                'status' => 'success',
                'siswa' => $siswa,
                'instansi' => $instansi,
                'title' => 'Verifikasi Data Siswa'
            ]);
        } else {
            return view('verifikasi/index', [
                'status' => 'error',
                'message' => 'Data calon siswa dengan Nomor Pendaftaran ' . esc($no_pendaftaran) . ' tidak ditemukan di sistem kami.',
                'title' => 'Verifikasi Gagal'
            ]);
        }
    }

    /**
     * Generate truncated 16-hex HMAC-SHA256 signature bound to registration number & paid total.
     */
    public static function kuitansiSignature(string $noPendaftaran, int $totalLunas): string
    {
        $key = (string) (config('Encryption')->key ?: env('encryption.key') ?: 'ppdbv1-kuitansi-hmac-key');
        return substr(hash_hmac('sha256', $noPendaftaran . '|' . $totalLunas, $key), 0, 16);
    }

    public function kuitansi($no_pendaftaran = null)
    {
        $throttler = \Config\Services::throttler();
        $rateKey = 'verify_kuitansi_' . md5((string) $this->request->getIPAddress());
        if ($throttler->check($rateKey, 30, MINUTE) === false) {
            return $this->response->setStatusCode(429)->setBody(view('verifikasi/kuitansi', [
                'status'  => 'error',
                'title'   => 'Terlalu Banyak Permintaan',
                'message' => 'Terlalu banyak percobaan verifikasi. Silakan tunggu 1 menit lalu coba lagi.',
            ]));
        }

        $noPendaftaran = urldecode((string) ($no_pendaftaran ?? ''));
        $sig = strtolower(trim((string) $this->request->getGet('sig')));

        if (!preg_match('/^[A-Za-z0-9\-]{3,40}$/', $noPendaftaran) || !preg_match('/^[a-f0-9]{16}$/', $sig)) {
            return $this->response->setStatusCode(403)->setBody(view('verifikasi/kuitansi', [
                'status'  => 'error',
                'title'   => 'Verifikasi Ditolak',
                'message' => 'Token keamanan QR tidak valid atau tidak lengkap. Pastikan Anda memindai QR langsung dari kuitansi resmi.',
            ]));
        }

        $siswaModel = new SiswaModel();
        $siswa = $siswaModel->where('no_pendaftaran', $noPendaftaran)->first();
        $instansi = (new TblWebModel())->first() ?? [];

        if (!$siswa) {
            return $this->response->setStatusCode(404)->setBody(view('verifikasi/kuitansi', [
                'status'   => 'error',
                'title'    => 'Kuitansi Tidak Ditemukan',
                'message'  => 'Data kuitansi tidak ditemukan di sistem.',
                'instansi' => $instansi,
            ]));
        }

        $siswaId = (int) $siswa['id_siswa'];
        $tagihanModel = new \App\Models\TagihanSiswaModel();
        $pembayaranModel = new \App\Models\PembayaranModel();

        $totalLunas = (int) $tagihanModel->getTotalLunas($siswaId);
        $expectedSig = self::kuitansiSignature($noPendaftaran, $totalLunas);

        if (!hash_equals($expectedSig, $sig) || !$tagihanModel->isAllLunas($siswaId)) {
            return $this->response->setStatusCode(403)->setBody(view('verifikasi/kuitansi', [
                'status'   => 'error',
                'title'    => 'Kuitansi Tidak Valid',
                'message'  => 'Tanda tangan digital kuitansi tidak cocok atau tagihan belum berstatus lunas.',
                'instansi' => $instansi,
            ]));
        }

        return view('verifikasi/kuitansi', [
            'status'       => 'success',
            'title'        => 'Verifikasi Kuitansi Sah',
            'instansi'     => $instansi,
            'noPendaftaran'=> $noPendaftaran,
            'namaSiswa'    => (string) ($siswa['nama_lengkap'] ?? '-'),
            'tagihan'      => $tagihanModel->getTagihanBySiswa($siswaId),
            'totalTagihan' => (int) $tagihanModel->getTotalTagihan($siswaId),
            'totalLunas'   => $totalLunas,
            'riwayatBayar' => $pembayaranModel->getRiwayatBySiswa($siswaId),
            'sig'          => $sig,
        ]);
    }
}
