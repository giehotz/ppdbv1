<?php

$routes->group('verifikator', ['filter' => ['verifikator', 'csrf']], function ($routes) {
    $routes->get('dashboard', 'Verifikator\Dashboard::index');

    // Profile (Profil Saya)
    $routes->get('profile', 'Verifikator\Profile::index');
    $routes->post('profile/update', 'Verifikator\Profile::updateProfile');
    $routes->post('profile/updatePassword', 'Verifikator\Profile::updatePassword');
    $routes->post('profile/updateFoto', 'Verifikator\Profile::updateFoto');
    $routes->post('profile/deleteFoto', 'Verifikator\Profile::deleteFoto');

    // Siswa (Students)
    $routes->get('siswa', 'Verifikator\Siswa::index');
    $routes->get('siswa/create', 'Verifikator\Siswa::create');
    $routes->post('siswa/store', 'Verifikator\Siswa::store');
    $routes->get('siswa/biodata/(:num)', 'Verifikator\Siswa::biodata/$1');
    $routes->post('siswa/biodataStore/(:num)', 'Verifikator\Siswa::biodataStore/$1');
    $routes->get('siswa/berkas/(:num)', 'Verifikator\Siswa::berkas/$1');
    $routes->post('siswa/berkasUpload/(:num)', 'Verifikator\Siswa::berkasUpload/$1');
    $routes->post('siswa/berkasDelete/(:num)', 'Verifikator\Siswa::berkasDelete/$1');
    $routes->get('siswa/cetak-password', 'Verifikator\Siswa::cetakPassword');
    $routes->get('siswa/cetak-akun/(:num)', 'Verifikator\Siswa::cetakAkun/$1');
    $routes->get('siswa/detail/(:num)', 'Verifikator\Siswa::detail/$1');
    $routes->post('siswa/verify/(:num)', 'Verifikator\Siswa::verify/$1');
    $routes->get('siswa/cetak/(:num)', 'Verifikator\Siswa::cetak/$1');
    $routes->post('siswa/resetPassword/(:num)', 'Verifikator\Siswa::resetPassword/$1');
    $routes->get('siswa/reset-throttle', 'Verifikator\Siswa::resetThrottle');
    $routes->post('siswa/reset-throttle', 'Verifikator\Siswa::resetThrottle');
    $routes->post('siswa/delete/(:num)', 'Verifikator\Siswa::delete/$1');

    // Berkas (Documents)
    $routes->get('berkas', 'Verifikator\Berkas::index');
    $routes->post('berkas/updateStatus/(:num)', 'Verifikator\Berkas::updateStatus/$1');
    $routes->post('berkas/bulkUpdateStatus', 'Verifikator\Berkas::bulkUpdateStatus');
    $routes->get('berkas/download/(:num)', 'Verifikator\Berkas::download/$1');

    // Unlock Requests
    $routes->get('unlockrequest', 'Verifikator\UnlockRequest::index');
    $routes->post('unlockrequest/approve/(:num)', 'Verifikator\UnlockRequest::approve/$1');
    $routes->post('unlockrequest/reject/(:num)', 'Verifikator\UnlockRequest::reject/$1');

    // Pembiayaan (Payment/Fee)
    $routes->get('pembiayaan', 'Verifikator\Pembiayaan::index');
    $routes->get('pembiayaan/siswa-tagihan/(:num)', 'Verifikator\Pembiayaan::getSiswaTagihanJson/$1');
    $routes->post('pembiayaan/tambah-semua-siswa', 'Verifikator\Pembiayaan::tambahTagihanSemuaSiswa');
    $routes->get('pembiayaan/siswa/(:num)', 'Verifikator\Pembiayaan::detail/$1');
    $routes->post('pembiayaan/siswa/(:num)/tagihan/tambah', 'Verifikator\Pembiayaan::tambahTagihan/$1');
    $routes->post('pembiayaan/siswa/(:num)/tagihan/tambah-semua', 'Verifikator\Pembiayaan::tambahSemuaTagihan/$1');
    $routes->post('pembiayaan/siswa/(:num)/tagihan/hapus', 'Verifikator\Pembiayaan::hapusTagihan/$1');
    $routes->post('pembiayaan/siswa/(:num)/bayar', 'Verifikator\Pembiayaan::bayar/$1');
    $routes->post('pembiayaan/siswa/(:num)/pembayaran/hapus', 'Verifikator\Pembiayaan::hapusPembayaran/$1');
    $routes->post('pembiayaan/siswa/(:num)/upload-bukti', 'Verifikator\Pembiayaan::uploadBukti/$1');
    $routes->post('pembiayaan/siswa/(:num)/hapus-bukti', 'Verifikator\Pembiayaan::hapusBukti/$1');
    $routes->post('pembiayaan/siswa/(:num)/update-status', 'Verifikator\Pembiayaan::updateStatusBayar/$1');
    $routes->get('pembiayaan/siswa/(:num)/kuitansi', 'Verifikator\Pembiayaan::kuitansi/$1');

    // Pesan (Private Messages)
    $routes->get('pesan', 'Verifikator\Pesan::index');
    $routes->get('pesan/create', 'Verifikator\Pesan::create');
    $routes->post('pesan/store', 'Verifikator\Pesan::store');
    $routes->get('pesan/detail/(:num)', 'Verifikator\Pesan::detail/$1');
    $routes->post('pesan/delete/(:num)', 'Verifikator\Pesan::delete/$1');

    // Mobile Dashboard Module
    $routes->group('mobile', static function ($routes) {
        $routes->get('/', 'Verifikator\Mobile::index');
        $routes->get('berkas', 'Verifikator\Mobile::berkas');
        $routes->get('siswa', 'Verifikator\Mobile::siswa');
        $routes->get('siswa/create', 'Verifikator\Mobile::siswaCreate');
        $routes->get('siswa/detail/(:num)', 'Verifikator\Mobile::siswaDetail/$1');
        $routes->get('siswa/biodata/(:num)', 'Verifikator\Mobile::siswaBiodata/$1');
        $routes->get('siswa/berkas/(:num)', 'Verifikator\Mobile::siswaBerkas/$1');
        $routes->get('unlockrequest', 'Verifikator\Mobile::unlockRequest');
        $routes->get('pembiayaan', 'Verifikator\Mobile::pembiayaan');
        $routes->get('pembiayaan/siswa/(:num)', 'Verifikator\Mobile::pembiayaanDetail/$1');
        $routes->get('pesan', 'Verifikator\Mobile::pesan');
        $routes->get('pesan/create', 'Verifikator\Mobile::pesanCreate');
        $routes->get('pesan/detail/(:num)', 'Verifikator\Mobile::pesanDetail/$1');
        $routes->get('pindahan', 'Verifikator\Mobile::pindahan');
        $routes->get('pindahan/create', 'Verifikator\Mobile::pindahanCreate');
        $routes->get('pindahan/detail/(:num)', 'Verifikator\Mobile::pindahanDetail/$1');
        $routes->get('pindahan/biodata/(:num)', 'Verifikator\Mobile::pindahanBiodata/$1');
        $routes->get('pindahan/berkas/(:num)', 'Verifikator\Mobile::pindahanBerkas/$1');
        $routes->get('profil', 'Verifikator\Mobile::profil');
    });
});
