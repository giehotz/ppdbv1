<?php

if (!function_exists('berkas_url')) {
    /**
     * Ubah path relatif berkas sensitif (uploads/berkas/... atau uploads/bukti_pembayaran/...)
     * menjadi URL route terproteksi FileServe.
     */
    function berkas_url(?string $path): string
    {
        $clean = ltrim(trim((string) $path), '/');
        if ($clean === '') {
            return '';
        }
        if (str_starts_with($clean, 'uploads/berkas/')) {
            return base_url('files/berkas/' . substr($clean, strlen('uploads/berkas/')));
        }
        if (str_starts_with($clean, 'uploads/bukti_pembayaran/')) {
            return base_url('files/bukti-pembayaran/' . substr($clean, strlen('uploads/bukti_pembayaran/')));
        }

        return base_url($clean);
    }
}

if (!function_exists('mask_nik')) {
    /**
     * Samarkan bagian tengah NIK/KK untuk tampilan ringkas agar data sensitif tidak tampil utuh.
     */
    function mask_nik(?string $nik): string
    {
        $clean = trim((string) $nik);
        if ($clean === '') {
            return '-';
        }
        $len = strlen($clean);
        if ($len <= 8) {
            return str_repeat('*', $len);
        }

        return substr($clean, 0, 4) . str_repeat('*', $len - 8) . substr($clean, -4);
    }
}
