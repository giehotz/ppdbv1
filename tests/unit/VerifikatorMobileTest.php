<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class VerifikatorMobileTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testMobileRoutesRedirectWhenUnauthenticated(): void
    {
        foreach (['verifikator/mobile', 'verifikator/mobile/berkas', 'verifikator/mobile/siswa', 'verifikator/mobile/siswa/create', 'verifikator/mobile/unlockrequest', 'verifikator/mobile/profil'] as $uri) {
            $result = $this->get($uri);
            $result->assertRedirect();
        }
    }

    public function testMobileViewsAndControllerExist(): void
    {
        $this->assertTrue(class_exists(\App\Controllers\Verifikator\Mobile::class));
        $this->assertFileExists(APPPATH . 'Views/layouts/verifikator_mobile.php');
        foreach (['beranda', 'berkas', 'siswa', 'siswa_create', 'unlock_request', 'profil'] as $view) {
            $this->assertFileExists(APPPATH . "Views/verifikator_mobile/{$view}.php");
        }
    }
}
