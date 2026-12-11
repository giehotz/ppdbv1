<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use App\Models\SiswaModel;

/**
 * @internal
 */
final class SiswaModelTest extends CIUnitTestCase
{
    protected SiswaModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new SiswaModel();
    }

    public function testCalculateCompletionPercentageEmpty(): void
    {
        $siswaData = [];
        $result = $this->model->calculateCompletionPercentage($siswaData);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('percentage', $result);
        $this->assertArrayHasKey('incomplete', $result);
        $this->assertSame(0.0, (float)$result['percentage']);
        $this->assertCount(15, $result['incomplete']);
    }

    public function testCalculateCompletionPercentageFull(): void
    {
        $siswaData = [
            'nisn'          => '1234567890',
            'nik'           => '3201012345678901',
            'nama_lengkap'  => 'Ahmad Fulan',
            'jk'            => 'Laki-laki',
            'tempat_lahir'  => 'Jakarta',
            'tgl_lahir'     => '2008-01-01',
            'agama'         => 'Islam',
            'alamat_siswa'  => 'Jl. Merdeka No. 1',
            'desa'          => 'Gambir',
            'kec'           => 'Gambir',
            'kab'           => 'Jakarta Pusat',
            'prov'          => 'DKI Jakarta',
            'nama_ayah'     => 'Ayah Fulan',
            'nama_ibu'      => 'Ibu Fulan',
            'no_hp_ortu'    => '08123456789',
        ];

        $result = $this->model->calculateCompletionPercentage($siswaData);

        $this->assertSame(100.0, (float)$result['percentage']);
        $this->assertEmpty($result['incomplete']);
    }

    public function testCalculateCompletionPercentagePartial(): void
    {
        $siswaData = [
            'nisn'         => '1234567890',
            'nik'          => '3201012345678901',
            'nama_lengkap' => 'Ahmad Fulan',
        ];

        $result = $this->model->calculateCompletionPercentage($siswaData);

        // 3 out of 15 fields filled => 20%
        $this->assertSame(20.0, (float)$result['percentage']);
        $this->assertCount(12, $result['incomplete']);
        $this->assertNotContains('NISN', $result['incomplete']);
        $this->assertNotContains('NIK', $result['incomplete']);
        $this->assertNotContains('Nama Lengkap', $result['incomplete']);
        $this->assertContains('Jenis Kelamin', $result['incomplete']);
    }
}
