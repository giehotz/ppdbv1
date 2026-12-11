<?php

use CodeIgniter\Test\CIUnitTestCase;
use Config\PindahanConfig;

/**
 * Unit test aturan jenjang setara untuk modul Siswa Pindahan.
 *
 * Aturan inti: siswa pindah hanya diperbolehkan dalam grup jenjang yang setara:
 *   SD/MI  : SD, MI, SDLB, MIBTs
 *   SMP/MTs: SMP, MTs, SMPLB
 *   SMA/SMK/MA: SMA, SMK, MA, SMALB, MALB
 *
 * @internal
 */
final class PindahanConfigTest extends CIUnitTestCase
{
    /**
     * Kombinasi jenjang yang DIKETAHUI setara → harus true.
     */
    public function testIsJenjangSetaraValidCombinations(): void
    {
        $valid = [
            'SD' => 'SD',
            'SD' => 'MI',
            'MI' => 'SD',
            'SDLB' => 'MI',
            'MIBTs' => 'SD',
            'SMP' => 'SMP',
            'SMP' => 'MTs',
            'MTs' => 'SMP',
            'SMPLB' => 'MTs',
            'SMA' => 'SMA',
            'SMA' => 'SMK',
            'SMK' => 'MA',
            'MA' => 'SMA',
            'SMALB' => 'MA',
            'MALB' => 'SMK',
        ];

        foreach ($valid as $asal => $tujuan) {
            $this->assertTrue(
                PindahanConfig::isJenjangSetara($asal, $tujuan),
                "'$asal' dan '$tujuan' seharusnya setara namun hasilnya false."
            );
        }
    }

    /**
     * Kombinasi jenjang yang DIKETAHUI TIDAK setara → harus false.
     */
    public function testIsJenjangSetaraInvalidCombinations(): void
    {
        $invalid = [
            'SD' => 'SMP',
            'SD' => 'SMA',
            'MI' => 'MTs',
            'SDLB' => 'SMPLB',
            'SMP' => 'SMA',
            'SMP' => 'SMK',
            'MTs' => 'MA',
            'SMA' => 'SD',
            'SMK' => 'SMP',
            'MA' => 'MI',
        ];

        foreach ($invalid as $asal => $tujuan) {
            $this->assertFalse(
                PindahanConfig::isJenjangSetara($asal, $tujuan),
                "'$asal' dan '$tujuan' seharusnya TIDAK setara namun hasilnya true."
            );
        }
    }

    /**
     * Nilai null / tidak dikenal → false.
     */
    public function testIsJenjangSetaraNullOrUnknown(): void
    {
        $this->assertFalse(PindahanConfig::isJenjangSetara(null, 'SD'));
        $this->assertFalse(PindahanConfig::isJenjangSetara('SD', null));
        $this->assertFalse(PindahanConfig::isJenjangSetara(null, null));
        $this->assertFalse(PindahanConfig::isJenjangSetara('XYZ', 'SD'));
        $this->assertFalse(PindahanConfig::isJenjangSetara('SD', 'XYZ'));
    }

    /**
     * Normalisasi harus case-insensitive dan mengembalikan bentukan kanonik.
     */
    public function testNormalizeJenjang(): void
    {
        $this->assertSame('SD', PindahanConfig::normalizeJenjang('sd'));
        $this->assertSame('SD', PindahanConfig::normalizeJenjang('SD'));
        $this->assertSame('MI', PindahanConfig::normalizeJenjang('  mi  '));
        $this->assertSame('MTs', PindahanConfig::normalizeJenjang('mts'));
        $this->assertSame('MTs', PindahanConfig::normalizeJenjang('MTs'));
        $this->assertSame('MIBTs', PindahanConfig::normalizeJenjang('mibts'));
        $this->assertSame('SMK', PindahanConfig::normalizeJenjang('SMK'));
        $this->assertNull(PindahanConfig::normalizeJenjang(''));
        $this->assertNull(PindahanConfig::normalizeJenjang(null));
        $this->assertNull(PindahanConfig::normalizeJenjang('Sekolah XYZ'));
    }

    /**
     * Nama grup yang benar untuk tiap jenjang.
     */
    public function testGetGrupName(): void
    {
        $this->assertSame('SD/MI', PindahanConfig::getGrupName('SD'));
        $this->assertSame('SD/MI', PindahanConfig::getGrupName('SDLB'));
        $this->assertSame('SMP/MTs', PindahanConfig::getGrupName('MTs'));
        $this->assertSame('SMA/SMK/MA', PindahanConfig::getGrupName('MA'));
        $this->assertNull(PindahanConfig::getGrupName('akademi'));
        $this->assertNull(PindahanConfig::getGrupName(null));
    }

    /**
     * Daftar jenjang sejenis (termasuk dirinya sendiri).
     */
    public function testGetJenjangSejenis(): void
    {
        $this->assertSame(
            ['SD', 'MI', 'SDLB', 'MIBTs'],
            PindahanConfig::getJenjangSejenis('SD')
        );
        $this->assertSame(
            ['SMP', 'MTs', 'SMPLB'],
            PindahanConfig::getJenjangSejenis('MTs')
        );
        $this->assertSame(
            ['SMA', 'SMK', 'MA', 'SMALB', 'MALB'],
            PindahanConfig::getJenjangSejenis('MA')
        );
        $this->assertSame([], PindahanConfig::getJenjangSejenis('XYZ'));
        $this->assertSame([], PindahanConfig::getJenjangSejenis(null));
    }

    /**
     * Semua jenjang harus berjumlah 12 dan berisi semua kode kanonik.
     */
    public function testGetAllJenjang(): void
    {
        $all = PindahanConfig::getAllJenjang();

        $this->assertCount(12, $all);
        foreach (['SD', 'MI', 'SDLB', 'MIBTs', 'SMP', 'MTs', 'SMPLB', 'SMA', 'SMK', 'MA', 'SMALB', 'MALB'] as $kode) {
            $this->assertArrayHasKey($kode, $all);
        }
    }

    /**
     * Label jenjang tersedia untuk jenjang yang dikenali.
     */
    public function testGetLabelJenjang(): void
    {
        $this->assertSame('Sekolah Dasar (SD)', PindahanConfig::getLabelJenjang('SD'));
        $this->assertSame('Madrasah Aliyah (MA)', PindahanConfig::getLabelJenjang('ma'));
        $this->assertNull(PindahanConfig::getLabelJenjang('XYZ'));
    }
}