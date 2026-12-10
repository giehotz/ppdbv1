<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class FileServe extends BaseController
{
    public function berkas(string $nisn, string ...$segments)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setBody('Unauthorized');
        }

        $userType = (string) ($session->get('user_type') ?? $session->get('level') ?? $session->get('role') ?? '');
        $safeNisn = preg_replace('/[^a-zA-Z0-9_-]/', '', $nisn) ?? '';
        if ($safeNisn === '' || empty($segments)) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (!in_array($userType, ['admin', 'verifikator'], true)) {
            $sessionNisn = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($session->get('nisn') ?? '')) ?? '';
            if ($sessionNisn === '' || !hash_equals($sessionNisn, $safeNisn)) {
                return $this->response->setStatusCode(403)->setBody('Forbidden');
            }
        }

        $relativePath = implode('/', array_map(static fn($s) => basename($s), $segments));
        return $this->serveFromBase(FCPATH . 'uploads/berkas/' . $safeNisn, $relativePath);
    }

    public function buktiPembayaran(string ...$segments)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(401)->setBody('Unauthorized');
        }

        if (empty($segments)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $filename = basename(implode('/', $segments));
        $userType = (string) ($session->get('user_type') ?? $session->get('level') ?? $session->get('role') ?? '');

        if (!in_array($userType, ['admin', 'verifikator'], true)) {
            $idSiswa = (int) ($session->get('id_siswa') ?? 0);
            if ($idSiswa <= 0) {
                return $this->response->setStatusCode(403)->setBody('Forbidden');
            }

            $db = \Config\Database::connect();
            $owned = $db->table('tbl_pembayaran')
                ->where('id_siswa', $idSiswa)
                ->groupStart()
                    ->where('bukti_bayar', $filename)
                    ->orWhere('bukti_bayar', 'uploads/bukti_pembayaran/' . $filename)
                ->groupEnd()
                ->countAllResults();

            if ($owned === 0) {
                return $this->response->setStatusCode(403)->setBody('Forbidden');
            }
        }

        return $this->serveFromBase(FCPATH . 'uploads/bukti_pembayaran', $filename);
    }

    private function serveFromBase(string $baseDirPath, string $relativeFile)
    {
        $baseDir = realpath($baseDirPath);
        if ($baseDir === false) {
            throw PageNotFoundException::forPageNotFound();
        }

        $realPath = realpath($baseDir . DIRECTORY_SEPARATOR . $relativeFile);
        if ($realPath === false || !str_starts_with($realPath, $baseDir . DIRECTORY_SEPARATOR) || !is_file($realPath)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $mime = mime_content_type($realPath) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($realPath) . '"')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, max-age=300')
            ->setBody(file_get_contents($realPath));
    }
}
