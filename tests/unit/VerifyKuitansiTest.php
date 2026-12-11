<?php

namespace Tests\Unit;

use App\Controllers\Verify;
use CodeIgniter\Test\CIUnitTestCase;

final class VerifyKuitansiTest extends CIUnitTestCase
{
    public function testKuitansiSignatureChangesOnTamper(): void
    {
        $sig1 = Verify::kuitansiSignature('111118060002260043', 1500000);
        $sig2 = Verify::kuitansiSignature('111118060002260043', 1500000);
        $sigTamperAmount = Verify::kuitansiSignature('111118060002260043', 100000);
        $sigTamperNo = Verify::kuitansiSignature('111118060002260044', 1500000);

        $this->assertMatchesRegularExpression('/^[a-f0-9]{16}$/', $sig1);
        $this->assertTrue(hash_equals($sig1, $sig2));
        $this->assertFalse(hash_equals($sig1, $sigTamperAmount));
        $this->assertFalse(hash_equals($sig1, $sigTamperNo));
    }

    public function testControllerAndViewExist(): void
    {
        $this->assertTrue(method_exists(Verify::class, 'kuitansi'));
        $this->assertFileExists(APPPATH . 'Views/verifikasi/kuitansi.php');
    }
}
