<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use App\Models\PembayaranModel;

/**
 * @internal
 */
final class PembayaranModelTest extends CIUnitTestCase
{
    protected PembayaranModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new PembayaranModel();
    }

    public function testModelConfiguration(): void
    {
        $this->assertSame('tbl_pembayaran', $this->model->table);
        $this->assertSame('id_pembayaran', $this->model->primaryKey);
        $this->assertTrue($this->model->useTimestamps);
        $this->assertContains('siswa_id', $this->model->allowedFields);
        $this->assertContains('jumlah', $this->model->allowedFields);
        $this->assertContains('tanggal', $this->model->allowedFields);
        $this->assertContains('metode', $this->model->allowedFields);
        $this->assertContains('bukti_pembayaran', $this->model->allowedFields);
    }
}
