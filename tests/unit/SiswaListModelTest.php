<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use App\Models\SiswaListModel;

/**
 * Unit tests for SiswaListModel — model configuration and pure logic tests.
 * Database-dependent tests (getAllSiswaAktif, updateChecklistById, etc.) are
 * skipped in the default SQLite test environment since they require the
 * real MySQL schema. These are tested through manual or integration testing.
 *
 * @internal
 */
final class SiswaListModelTest extends CIUnitTestCase
{
    protected SiswaListModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new SiswaListModel();
    }

    // ── Model Configuration ───────────────────────────────

    public function testModelUsesCorrectTable(): void
    {
        $this->assertSame('tbl_siswa', self::getPrivateProperty($this->model, 'table'));
    }

    public function testModelPrimaryKeyIsIdSiswa(): void
    {
        $this->assertSame('id_siswa', self::getPrivateProperty($this->model, 'primaryKey'));
    }

    public function testAllowedFieldsContainsIsChecked(): void
    {
        $allowed = self::getPrivateProperty($this->model, 'allowedFields');
        $this->assertContains('is_checked', $allowed);
    }

    public function testAllowedFieldsOnlyHasIsChecked(): void
    {
        // SiswaListModel should only allow is_checked updates for safety
        $allowed = self::getPrivateProperty($this->model, 'allowedFields');
        $this->assertCount(1, $allowed, 'SiswaListModel should only allow is_checked field');
        $this->assertSame('is_checked', $allowed[0]);
    }

    public function testModelUsesSoftDeletes(): void
    {
        $this->assertTrue(self::getPrivateProperty($this->model, 'useSoftDeletes'));
    }

    public function testModelReturnsArrayType(): void
    {
        $this->assertSame('array', self::getPrivateProperty($this->model, 'returnType'));
    }

    public function testModelUsesAutoIncrement(): void
    {
        $this->assertTrue(self::getPrivateProperty($this->model, 'useAutoIncrement'));
    }

    public function testModelProtectsFields(): void
    {
        $this->assertTrue(self::getPrivateProperty($this->model, 'protectFields'));
    }

    public function testDeletedFieldIsCorrect(): void
    {
        $this->assertSame('deleted_at', self::getPrivateProperty($this->model, 'deletedField'));
    }

    public function testTimestampsAreDisabled(): void
    {
        $this->assertFalse(self::getPrivateProperty($this->model, 'useTimestamps'));
    }

    // ── Method Existence ──────────────────────────────────

    public function testHasGetAllSiswaAktifMethod(): void
    {
        $this->assertTrue(method_exists($this->model, 'getAllSiswaAktif'));
    }

    public function testHasUpdateChecklistByIdMethod(): void
    {
        $this->assertTrue(method_exists($this->model, 'updateChecklistById'));
    }

    public function testHasUpdateAllChecklistMethod(): void
    {
        $this->assertTrue(method_exists($this->model, 'updateAllChecklist'));
    }

    public function testHasGetActiveThPelajaranMethod(): void
    {
        $this->assertTrue(method_exists($this->model, 'getActiveThPelajaran'));
    }

    // ── Method Signatures ─────────────────────────────────

    public function testUpdateChecklistByIdAcceptsTwoParams(): void
    {
        $ref = new \ReflectionMethod($this->model, 'updateChecklistById');
        $params = $ref->getParameters();
        $this->assertCount(2, $params);
        $this->assertSame('id_siswa', $params[0]->getName());
        $this->assertSame('status', $params[1]->getName());
    }

    public function testUpdateAllChecklistAcceptsOneParam(): void
    {
        $ref = new \ReflectionMethod($this->model, 'updateAllChecklist');
        $params = $ref->getParameters();
        $this->assertSame(1, $ref->getNumberOfRequiredParameters());
        $this->assertCount(2, $params);
        $this->assertSame('status', $params[0]->getName());
        $this->assertSame('thPelajaran', $params[1]->getName());
        $this->assertTrue($params[1]->isOptional());
    }

    public function testUpdateChecklistByIdReturnsBool(): void
    {
        $ref = new \ReflectionMethod($this->model, 'updateChecklistById');
        $returnType = $ref->getReturnType();
        $this->assertNotNull($returnType);
        $this->assertSame('bool', $returnType->getName());
    }

    public function testUpdateAllChecklistReturnsBool(): void
    {
        $ref = new \ReflectionMethod($this->model, 'updateAllChecklist');
        $returnType = $ref->getReturnType();
        $this->assertNotNull($returnType);
        $this->assertSame('bool', $returnType->getName());
    }

    public function testGetAllSiswaAktifReturnsArray(): void
    {
        $ref = new \ReflectionMethod($this->model, 'getAllSiswaAktif');
        $returnType = $ref->getReturnType();
        $this->assertNotNull($returnType);
        $this->assertSame('array', $returnType->getName());
    }

    public function testGetActiveThPelajaranReturnsString(): void
    {
        $ref = new \ReflectionMethod($this->model, 'getActiveThPelajaran');
        $returnType = $ref->getReturnType();
        $this->assertNotNull($returnType);
        $this->assertSame('string', $returnType->getName());
    }
}
