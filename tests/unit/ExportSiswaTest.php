<?php

namespace Tests\Unit;

use App\Controllers\Admin\ExportSiswa;
use CodeIgniter\Test\CIUnitTestCase;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

/**
 * @internal
 */
final class ExportSiswaTest extends CIUnitTestCase
{
    public function testExportSiswaControllerHasExportExcelMethod(): void
    {
        $this->assertTrue(method_exists(ExportSiswa::class, 'exportExcel'));
    }

    public function testSpreadsheetCanInstantiateAndSetDummyCell(): void
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'No Pendaftaran');
        $sheet->setCellValue('A2', 'PPDB-DUMMY-001');

        $this->assertSame('No Pendaftaran', $sheet->getCell('A1')->getValue());
        $this->assertSame('PPDB-DUMMY-001', $sheet->getCell('A2')->getValue());
    }
}
