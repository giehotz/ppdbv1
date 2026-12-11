<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use App\Services\UnlockRequestService;
use App\Models\UnlockRequestModel;
use App\Models\SiswaModel;

/**
 * @internal
 */
final class UnlockRequestServiceTest extends CIUnitTestCase
{
    public function testApproveNonExistentRequest(): void
    {
        $mockUnlockModel = $this->createMock(UnlockRequestModel::class);
        $mockUnlockModel->method('find')->willReturn(null);

        $mockSiswaModel = $this->createMock(SiswaModel::class);

        $service = new UnlockRequestService($mockUnlockModel, $mockSiswaModel);
        $result = $service->approve(99999999, 'Admin Test');

        $this->assertIsArray($result);
        $this->assertFalse($result['success']);
        $this->assertStringContainsString('tidak ditemukan', $result['message']);
    }

    public function testApproveSuccessful(): void
    {
        $mockUnlockModel = $this->createMock(UnlockRequestModel::class);
        $mockUnlockModel->method('find')->willReturn([
            'id_request' => 1,
            'id_siswa'   => 10,
            'status'     => 'Pending'
        ]);
        $mockUnlockModel->method('update')->willReturn(true);

        $mockSiswaModel = $this->createMock(SiswaModel::class);
        $mockSiswaModel->method('update')->willReturn(true);
        $mockSiswaModel->method('find')->willReturn([
            'id_siswa'     => 10,
            'nama_lengkap' => 'Budi Santoso'
        ]);

        $service = new UnlockRequestService($mockUnlockModel, $mockSiswaModel);
        $result = $service->approve(1, 'Admin Test');

        $this->assertIsArray($result);
        $this->assertTrue($result['success']);
        $this->assertStringContainsString('disetujui', $result['message']);
    }

    public function testRejectNonExistentRequest(): void
    {
        $mockUnlockModel = $this->createMock(UnlockRequestModel::class);
        $mockUnlockModel->method('find')->willReturn(null);

        $mockSiswaModel = $this->createMock(SiswaModel::class);

        $service = new UnlockRequestService($mockUnlockModel, $mockSiswaModel);
        $result = $service->reject(99999999, 'Admin Test');

        $this->assertIsArray($result);
        $this->assertFalse($result['success']);
        $this->assertStringContainsString('tidak ditemukan', $result['message']);
    }

    public function testRejectSuccessful(): void
    {
        $mockUnlockModel = $this->createMock(UnlockRequestModel::class);
        $mockUnlockModel->method('find')->willReturn([
            'id_request' => 2,
            'id_siswa'   => 15,
            'status'     => 'Pending'
        ]);
        $mockUnlockModel->method('update')->willReturn(true);

        $mockSiswaModel = $this->createMock(SiswaModel::class);
        $mockSiswaModel->method('find')->willReturn([
            'id_siswa'     => 15,
            'nama_lengkap' => 'Siti Aminah'
        ]);

        $service = new UnlockRequestService($mockUnlockModel, $mockSiswaModel);
        $result = $service->reject(2, 'Admin Test');

        $this->assertIsArray($result);
        $this->assertTrue($result['success']);
        $this->assertStringContainsString('ditolak', $result['message']);
    }
}
