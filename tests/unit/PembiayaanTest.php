<?php

namespace Tests\Unit;

use App\Controllers\Admin\Pembiayaan;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class PembiayaanTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('pembiayaan');
    }

    public function testFormatRupiah(): void
    {
        $this->assertSame('Rp 150.000', format_rupiah(150000));
        $this->assertSame('Rp 0', format_rupiah(0));
    }

    public function testStatusLunasAndSisaTagihan(): void
    {
        $this->assertSame(0, sisa_tagihan(500000, 500000));
        $this->assertSame(0, sisa_tagihan(500000, 600000));
        $this->assertSame(200000, sisa_tagihan(500000, 300000));
        $this->assertTrue(status_lunas(500000, 500000));
        $this->assertFalse(status_lunas(500000, 100000));
    }

    public function testPembiayaanControllerHasPaymentAndBillingMethods(): void
    {
        $methods = ['index', 'siswaList', 'siswaDetail', 'tambahTagihan', 'bayar', 'kuitansi'];
        foreach ($methods as $method) {
            $this->assertTrue(method_exists(Pembiayaan::class, $method), "Pembiayaan::$method tidak ditemukan");
        }
    }
}
