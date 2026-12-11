<?php

namespace App\Controllers\Verifikator;

use App\Controllers\BaseController;
use App\Models\BerkasModel;
use App\Models\SiswaModel;
use App\Models\TahunPelajaranModel;
use App\Models\UnlockRequestModel;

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
            'menunggu'           => $menunggu,
            'terverifikasi'      => $terverifikasi,
            'pendingUnlockCount' => $unlockModel->getPendingCount(),
            'activeYear'         => $activeYear,
        ]);
    }
}
