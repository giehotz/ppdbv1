<?php

namespace App\Controllers\Verifikator;

use App\Controllers\BaseController;
use App\Models\BerkasModel;
use App\Models\ItemPembiayaanModel;
use App\Models\PekerjaanModel;
use App\Models\PembayaranModel;
use App\Models\PenghasilanModel;
use App\Models\PesanModel;
use App\Models\Pindahan\BerkasPindahanModel;
use App\Models\Pindahan\SiswaPindahanModel;
use App\Models\Pindahan\VerifikasiPindahanModel;
use App\Models\SiswaModel;
use App\Models\TagihanSiswaModel;
use App\Models\TahunPelajaranModel;
use App\Models\TblWebModel;
use App\Models\UnlockRequestModel;
use App\Models\UserModel;
use App\Services\PindahanService;
use Config\PindahanConfig;

class Mobile extends BaseController
{
    public function index()
    {
        session()->remove('verifikator_view_mode');
        $siswaModel = new SiswaModel();
        $activeYear = $siswaModel->getActiveThPelajaran();
        $unlockModel = new UnlockRequestModel();

        $totalPendaftar = $siswaModel->where('th_pelajaran', $activeYear)->countAllResults();
        $menunggu = $siswaModel->where('th_pelajaran', $activeYear)->groupStart()
            ->where('status_verifikasi', 'Menunggu')
            ->orWhere('status_verifikasi IS NULL')
            ->orWhere('status_verifikasi', '')
            ->groupEnd()->countAllResults();
        $terverifikasi = $siswaModel->where('th_pelajaran', $activeYear)->where('status_verifikasi', 'Terverifikasi')->countAllResults();
        $ditolak = $siswaModel->where('th_pelajaran', $activeYear)->where('status_verifikasi', 'Ditolak')->countAllResults();

        return view('verifikator_mobile/beranda', [
            'activeTab'           => 'beranda',
            'avatarUrl'           => $this->resolveAvatarUrl(),
            'total_pendaftar'     => $totalPendaftar,
            'menunggu_verifikasi' => $menunggu,
            'terverifikasi'       => $terverifikasi,
            'ditolak'             => $ditolak,
            'recentStudents'      => $siswaModel->where('th_pelajaran', $activeYear)->orderBy('tgl_siswa', 'DESC')->limit(5)->findAll(),
            'activeYear'          => $activeYear,
            'pendingUnlockCount'  => $unlockModel->getPendingCount(),
        ]);
    }

    public function berkas()
    {
        $berkasModel = new BerkasModel();
        $search = $this->request->getGet('search');
        $statusFilter = strtolower((string) ($this->request->getGet('status') ?? 'semua'));

        $students = $berkasModel->getDistinctStudents($search, 12);
        $filteredStudents = [];

        foreach ($students as $student) {
            $list = $berkasModel->getByStudent($student['id_siswa']);
            if ($statusFilter !== 'semua') {
                $matched = array_filter($list, static function ($b) use ($statusFilter) {
                    $st = strtolower((string) ($b['status_verifikasi'] ?? 'menunggu'));
                    if ($statusFilter === 'valid' || $statusFilter === 'terverifikasi') {
                        return in_array($st, ['valid', 'terverifikasi', 'diterima'], true);
                    }
                    return $st === $statusFilter;
                });
                if (empty($matched)) {
                    continue;
                }
            }
            $student['berkas_list'] = $list;
            $filteredStudents[] = $student;
        }

        return view('verifikator_mobile/berkas', [
            'activeTab'    => 'berkas',
            'students'     => $filteredStudents,
            'pager'        => $berkasModel->pager,
            'search'       => $search,
            'statusFilter' => $statusFilter,
            'statusCounts' => $berkasModel->getStatusCounts(),
        ]);
    }

    public function siswa()
    {
        $siswaModel = new SiswaModel();
        $tahunModel = new TahunPelajaranModel();

        $search = $this->request->getGet('search');
        $activeTh = $siswaModel->getActiveThPelajaran();
        $selectedTh = $this->request->getGet('th_pelajaran') ?? $activeTh;

        $siswaList = $siswaModel->getStudents($search, 20, 'ASC', $selectedTh);
        foreach ($siswaList as &$s) {
            $completionData = $siswaModel->calculateCompletionPercentage($s);
            $s['kelengkapan'] = $completionData['percentage'];
        }

        return view('verifikator_mobile/siswa', [
            'activeTab'  => 'siswa',
            'siswa'      => $siswaList,
            'pager'      => $siswaModel->pager,
            'search'     => $search,
            'selectedTh' => $selectedTh,
            'activeTh'   => $activeTh,
            'tahunList'  => $tahunModel->orderBy('id_tahun', 'DESC')->findAll(),
        ]);
    }

    public function siswaCreate()
    {
        $siswaModel = new SiswaModel();
        $createdIds = session()->get('verifikator_created_students') ?? [];

        $siswaList = !empty($createdIds)
            ? $siswaModel->whereIn('id_siswa', $createdIds)->orderBy('id_siswa', 'DESC')->findAll()
            : $siswaModel->orderBy('id_siswa', 'DESC')->findAll(10);

        foreach ($siswaList as &$s) {
            $cd = $siswaModel->calculateCompletionPercentage($s);
            $s['kelengkapan'] = $cd['percentage'];
        }

        return view('verifikator_mobile/siswa_create', [
            'activeTab' => 'siswa',
            'siswaList' => $siswaList,
        ]);
    }

    public function unlockRequest()
    {
        $service = new \App\Services\UnlockRequestService();

        return view('verifikator_mobile/unlock_request', [
            'activeTab' => 'profil',
            'requests'  => $service->getPendingRequests(),
        ]);
    }

    public function pembiayaan()
    {
        $db = \Config\Database::connect();
        $siswaList = $db->table('tbl_siswa')
            ->select('tbl_siswa.id_siswa, tbl_siswa.no_pendaftaran, tbl_siswa.nama_lengkap, tbl_siswa.jk')
            ->where('tbl_siswa.deleted_at', null)
            ->orderBy('tbl_siswa.nama_lengkap', 'ASC')
            ->get()
            ->getResultArray();

        $tagihanModel = new TagihanSiswaModel();
        $pembayaranModel = new PembayaranModel();
        $data = [];

        foreach ($siswaList as $s) {
            $id = $s['id_siswa'];
            $totalTagihan = $tagihanModel->getTotalTagihan($id);
            $totalLunas   = $tagihanModel->getTotalLunas($id);
            $statusLunas  = $tagihanModel->isAllLunas($id);
            $totalBayar   = $pembayaranModel->getTotalBayar($id);

            $data[] = array_merge($s, [
                'totalTagihan' => $totalTagihan,
                'totalLunas'   => $totalLunas,
                'statusLunas'  => $statusLunas,
                'totalBayar'   => $totalBayar,
                'sisa'         => sisa_tagihan($totalTagihan, $totalBayar),
            ]);
        }

        return view('verifikator_mobile/pembiayaan', [
            'activeTab' => 'beranda',
            'siswaList' => $data,
        ]);
    }

    public function pembiayaanDetail($siswaId)
    {
        $siswaModel = new SiswaModel();
        $siswa = $siswaModel->find($siswaId);
        if (!$siswa) {
            session()->setFlashdata('error', 'Data siswa tidak ditemukan.');
            return redirect()->to('/verifikator/mobile/pembiayaan');
        }

        $tagihanModel    = new TagihanSiswaModel();
        $itemModel       = new ItemPembiayaanModel();
        $pembayaranModel = new PembayaranModel();

        return view('verifikator_mobile/pembiayaan_detail', [
            'activeTab'    => 'beranda',
            'siswa'        => $siswa,
            'tagihan'      => $tagihanModel->getTagihanBySiswa($siswaId),
            'totalTagihan' => $tagihanModel->getTotalTagihan($siswaId),
            'totalLunas'   => $tagihanModel->getTotalLunas($siswaId),
            'statusLunas'  => $tagihanModel->isAllLunas($siswaId),
            'unpaidItems'  => $tagihanModel->getUnpaidItems($siswaId),
            'items'        => $itemModel->getAvailableForSiswa($siswaId),
            'riwayatBayar' => $pembayaranModel->getRiwayatBySiswa($siswaId),
        ]);
    }

    public function siswaDetail($id)
    {
        $siswaModel = new SiswaModel();
        $student = $siswaModel->getStudentDetail($id);
        if (!$student) {
            session()->setFlashdata('error', 'Data siswa tidak ditemukan.');
            return redirect()->to('/verifikator/mobile/siswa');
        }

        $completionData = $siswaModel->calculateCompletionPercentage($student);
        $student['kelengkapan'] = $completionData['percentage'];

        return view('verifikator_mobile/siswa_detail', [
            'activeTab' => 'siswa',
            'siswa'     => $student,
        ]);
    }

    public function siswaBiodata($id)
    {
        $siswaModel = new SiswaModel();
        $siswa = $siswaModel->find($id);
        if (!$siswa) {
            session()->setFlashdata('error', 'Data siswa tidak ditemukan.');
            return redirect()->to('/verifikator/mobile/siswa');
        }

        $db = \Config\Database::connect();
        $penghasilan = $db->table('tbl_penghasilan')->orderBy('urutan', 'ASC')->get()->getResultArray();
        $pekerjaan   = $db->table('tbl_pekerjaan')->orderBy('urutan', 'ASC')->get()->getResultArray();
        $web         = (new TblWebModel())->find(1);

        $berkas = (new BerkasModel())->where('id_siswa', $id)->findAll();
        $uploadedBerkas = [];
        foreach ($berkas as $item) {
            $uploadedBerkas[$item['jenis_berkas']] = $item;
        }

        $completionData = $siswaModel->calculateCompletionPercentage($siswa);

        return view('siswa/biodata/index', [
            'layout'               => 'layouts/verifikator_mobile',
            'activeTab'            => 'siswa',
            'mobileBackUrl'        => base_url('verifikator/mobile/siswa/detail/' . $id),
            'formAction'           => '/verifikator/siswa/biodataStore/' . $id,
            'isVerifikator'        => true,
            'berkasUploadUrl'      => '/verifikator/siswa/berkasUpload/' . $id,
            'berkasDeleteUrl'      => '/verifikator/siswa/berkasDelete/',
            'siswa'                => $siswa,
            'penghasilan'          => $penghasilan,
            'pekerjaan'            => $pekerjaan,
            'web'                  => $web,
            'completionPercentage' => $completionData['percentage'],
            'incompleteFields'     => $completionData['incomplete'],
            'requiredDocs'         => [
                'kk'       => 'Kartu Keluarga (KK)',
                'akte'     => 'Akte Kelahiran',
                'ijazah'   => 'Ijazah/SKHUN',
                'foto'     => 'Pas Foto 3x4',
                'ktp_ortu' => 'KTP Orang Tua',
            ],
            'uploadedBerkas'       => $uploadedBerkas,
        ]);
    }

    public function siswaBerkas($id)
    {
        $siswa = (new SiswaModel())->find($id);
        if (!$siswa) {
            session()->setFlashdata('error', 'Data siswa tidak ditemukan.');
            return redirect()->to('/verifikator/mobile/siswa');
        }

        $berkas = (new BerkasModel())->where('id_siswa', $id)->findAll();
        $uploadedBerkas = [];
        foreach ($berkas as $item) {
            $uploadedBerkas[$item['jenis_berkas']] = $item;
        }

        return view('verifikator_mobile/siswa_berkas', [
            'activeTab'      => 'siswa',
            'siswa'          => $siswa,
            'uploadedBerkas' => $uploadedBerkas,
            'requiredDocs'   => [
                'kk'       => 'Kartu Keluarga (KK)',
                'akte'     => 'Akte Kelahiran',
                'ijazah'   => 'Ijazah/SKHUN',
                'foto'     => 'Pas Foto 3x4',
                'ktp_ortu' => 'KTP Orang Tua',
            ],
        ]);
    }

    public function pesan()
    {
        $idPengirim = session()->get('id_user');
        $pesanModel = new PesanModel();

        return view('verifikator_mobile/pesan', [
            'activeTab' => 'profil',
            'pesan'     => $pesanModel->getPesanTerkirim($idPengirim, 'verifikator'),
        ]);
    }

    public function pesanCreate()
    {
        return view('verifikator_mobile/pesan_create', [
            'activeTab' => 'profil',
            'siswaList' => (new SiswaModel())->orderBy('nama_lengkap', 'ASC')->findAll(),
        ]);
    }

    public function pesanDetail($id)
    {
        $idPengirim = session()->get('id_user');
        $pesan = (new PesanModel())->getDetailPesanTerkirim($id, $idPengirim, 'verifikator');
        if (!$pesan) {
            session()->setFlashdata('error', 'Pesan tidak ditemukan.');
            return redirect()->to('/verifikator/mobile/pesan');
        }

        return view('verifikator_mobile/pesan_detail', [
            'activeTab' => 'profil',
            'pesan'     => $pesan,
        ]);
    }

    private function createPindahanService(
        ?SiswaPindahanModel &$pindahanModel = null,
        ?BerkasPindahanModel &$berkasModel = null,
        ?VerifikasiPindahanModel &$verifikasiModel = null
    ): PindahanService {
        $pindahanModel   = new SiswaPindahanModel();
        $berkasModel     = new BerkasPindahanModel();
        $verifikasiModel = new VerifikasiPindahanModel();
        return new PindahanService($pindahanModel, $berkasModel, $verifikasiModel);
    }

    public function pindahan()
    {
        $service    = $this->createPindahanService($pindahanModel);
        $search     = $this->request->getGet('search');
        $activeTh   = $pindahanModel->getActiveThPelajaran();
        $selectedTh = $this->request->getGet('th_pelajaran') ?? $activeTh;
        $tab        = $this->request->getGet('tab') ?? 'all';

        $siswaList = $pindahanModel->getStudents($search, 20, 'ASC', $selectedTh, $tab);
        foreach ($siswaList as &$s) {
            $s['kelengkapan'] = $pindahanModel->getCompletionPercentageOnly($s);
            $s['foto_url']    = $service->resolvePhotoUrl($s['foto'] ?? null);
        }
        unset($s);

        return view('verifikator_mobile/pindahan', [
            'activeTab'    => 'siswa',
            'siswa'        => $siswaList,
            'pager'        => $pindahanModel->pager,
            'search'       => $search,
            'selectedTh'   => $selectedTh,
            'activeTh'     => $activeTh,
            'tahunList'    => (new TahunPelajaranModel())->orderBy('id_tahun', 'DESC')->findAll(),
            'currentTab'   => $tab,
            'statusCounts' => $pindahanModel->getStatusCounts($selectedTh),
        ]);
    }

    public function pindahanCreate()
    {
        $pindahanModel = new SiswaPindahanModel();
        $createdIds = session()->get('verifikator_created_pindahan') ?? [];
        $siswaList = !empty($createdIds)
            ? $pindahanModel->whereIn('id_pindahan', $createdIds)->orderBy('id_pindahan', 'DESC')->findAll()
            : $pindahanModel->orderBy('id_pindahan', 'DESC')->findAll(10);

        foreach ($siswaList as &$s) {
            $s['kelengkapan'] = $pindahanModel->getCompletionPercentageOnly($s);
        }
        unset($s);

        return view('verifikator_mobile/pindahan_create', [
            'activeTab'    => 'siswa',
            'siswaList'    => $siswaList,
            'semuaJenjang' => PindahanConfig::getAllJenjang(),
        ]);
    }

    public function pindahanDetail($id)
    {
        $service = $this->createPindahanService($pindahanModel, $berkasModel, $verifikasiModel);
        $siswa = $pindahanModel->getStudentDetail($id);
        if (!$siswa) {
            session()->setFlashdata('error', 'Data siswa pindahan tidak ditemukan.');
            return redirect()->to('/verifikator/mobile/pindahan');
        }

        $comp = $pindahanModel->calculateCompletionPercentage($siswa);
        $siswa['kelengkapan']       = $comp['percentage'];
        $siswa['incomplete_fields'] = $comp['incomplete'];
        $siswa['foto_url']          = $service->resolvePhotoUrl($siswa['foto'] ?? null);
        $berkasList                 = $berkasModel->getByPindahan($id);

        return view('verifikator_mobile/pindahan_detail', [
            'activeTab'         => 'siswa',
            'siswa'             => $siswa,
            'berkasList'        => $berkasList,
            'verifikasiRiwayat' => $verifikasiModel->getByPindahan($id),
            'berkasWajib'       => $berkasModel->isWajibLengkap($id, $berkasList),
        ]);
    }

    public function pindahanBiodata($id)
    {
        $pindahanModel = new SiswaPindahanModel();
        $siswa = $pindahanModel->find($id);
        if (!$siswa) {
            session()->setFlashdata('error', 'Data siswa pindahan tidak ditemukan.');
            return redirect()->to('/verifikator/mobile/pindahan');
        }

        $berkasModel = new BerkasPindahanModel();
        $comp = $pindahanModel->calculateCompletionPercentage($siswa);
        $uploadedBerkas = [];
        foreach ($berkasModel->getByPindahan($id) as $item) {
            $uploadedBerkas[$item['jenis_berkas']] = $item;
        }

        return view('pindahan/siswa/biodata/index', [
            'layout'               => 'layouts/verifikator_mobile',
            'activeTab'            => 'siswa',
            'mobileBackUrl'        => base_url('verifikator/mobile/pindahan/detail/' . $id),
            'page_title'           => 'Edit Biodata Siswa Pindahan',
            'pindahan'             => $siswa,
            'penghasilan'          => (new PenghasilanModel())->getAllOrdered(),
            'pekerjaan'            => (new PekerjaanModel())->getAllOrdered(),
            'web'                  => (new TblWebModel())->find(1),
            'completionPercentage' => $comp['percentage'],
            'incompleteFields'     => $comp['incomplete'],
            'requiredDocs'         => BerkasPindahanModel::getJenisBerkasOptions(),
            'uploadedBerkas'       => $uploadedBerkas,
            'semuaJenjang'         => PindahanConfig::getAllJenjang(),
            'kategoriAlasan'       => PindahanConfig::$kategoriAlasanPindah,
            'mapelRapor'           => PindahanConfig::$mapelRapor,
            'formAction'           => '/verifikator/pindahan/biodataStore/' . $id,
            'uploadUrl'            => '/verifikator/pindahan/berkasUpload/' . $id,
            'deleteUrl'            => '/verifikator/pindahan/berkasDelete/',
            'isVerifikator'        => true,
        ]);
    }

    public function pindahanBerkas($id)
    {
        $pindahanModel = new SiswaPindahanModel();
        $siswa = $pindahanModel->find($id);
        if (!$siswa) {
            session()->setFlashdata('error', 'Data siswa pindahan tidak ditemukan.');
            return redirect()->to('/verifikator/mobile/pindahan');
        }

        $berkasModel = new BerkasPindahanModel();
        $berkasList  = $berkasModel->getByPindahan($id);
        $uploadedBerkas = [];
        foreach ($berkasList as $item) {
            $uploadedBerkas[$item['jenis_berkas']] = $item;
        }

        return view('verifikator_mobile/pindahan_berkas', [
            'activeTab'      => 'siswa',
            'siswa'          => $siswa,
            'requiredDocs'   => BerkasPindahanModel::getJenisBerkasOptions(),
            'uploadedBerkas' => $uploadedBerkas,
            'berkasWajib'    => $berkasModel->isWajibLengkap($id, $berkasList),
        ]);
    }

    private function resolveAvatarUrl(): ?string
    {
        $foto = session()->get('foto');
        if (empty($foto) && ($userId = session()->get('id_user'))) {
            $user = (new UserModel())->find($userId);
            $foto = $user['foto'] ?? null;
            if (!empty($foto)) {
                session()->set('foto', $foto);
            }
        }

        if (!empty($foto) && is_file(FCPATH . 'uploads/profile/' . $foto)) {
            return base_url('uploads/profile/' . esc($foto, 'url')) . '?v=' . @filemtime(FCPATH . 'uploads/profile/' . $foto);
        }

        return null;
    }

    public function profil()
    {
        $siswaModel = new SiswaModel();
        $unlockModel = new UnlockRequestModel();
        $activeYear = $siswaModel->getActiveThPelajaran();

        $menunggu = $siswaModel->where('th_pelajaran', $activeYear)->groupStart()
            ->where('status_verifikasi', 'Menunggu')
            ->orWhere('status_verifikasi IS NULL')
            ->orWhere('status_verifikasi', '')
            ->groupEnd()->countAllResults();
        $terverifikasi = $siswaModel->where('th_pelajaran', $activeYear)->where('status_verifikasi', 'Terverifikasi')->countAllResults();

        return view('verifikator_mobile/profil', [
            'activeTab'          => 'profil',
            'avatarUrl'          => $this->resolveAvatarUrl(),
            'menunggu'           => $menunggu,
            'terverifikasi'      => $terverifikasi,
            'pendingUnlockCount' => $unlockModel->getPendingCount(),
            'activeYear'         => $activeYear,
        ]);
    }
}
