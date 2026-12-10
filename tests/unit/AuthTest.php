<?php

namespace Tests\Unit;

use App\Controllers\Auth;
use App\Models\ResetPasswordModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class AuthTest extends CIUnitTestCase
{
    public function testAuthControllerHasExpectedEndpoints(): void
    {
        $methods = ['index', 'login', 'logout', 'register', 'doRegister', 'submitForgotPassword'];
        foreach ($methods as $method) {
            $this->assertTrue(method_exists(Auth::class, $method), "Auth::$method tidak ditemukan");
        }
    }

    public function testAuthThrottlingConstantsAreDefined(): void
    {
        $ref = new \ReflectionClass(Auth::class);
        $this->assertSame(5, $ref->getConstant('MAX_LOGIN_ATTEMPTS'));
        $this->assertSame(15, $ref->getConstant('LOGIN_LOCKOUT_MINUTES'));
        $this->assertSame(3, $ref->getConstant('MAX_FORGOT_ATTEMPTS'));
        $this->assertSame(60, $ref->getConstant('FORGOT_LOCKOUT_MINUTES'));
    }

    public function testResetPasswordModelConfiguration(): void
    {
        $model = new ResetPasswordModel();
        $this->assertSame('reset_password_requests', $model->table);
        $this->assertContains('id_siswa', $model->allowedFields);
        $this->assertContains('nik', $model->allowedFields);
        $this->assertContains('status', $model->allowedFields);
    }
}
