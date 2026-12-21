<?php

namespace Tests\Unit;

use App\Exceptions\ApiException;
use App\Services\EBilling\EBillingPdfParser;
use Database\Seeders\Support\FakeEFakturPdf;
use PHPUnit\Framework\TestCase;

class EBillingPdfParserTest extends TestCase
{
    public function test_membaca_dokumen_resmi_ebilling_djp(): void
    {
        $officialPath = dirname(__DIR__, 3).'/Ebilling - DP Crawler September.pdf';
        if (! is_file($officialPath)) {
            $this->markTestSkipped('Dokumen resmi Ebilling - DP Crawler September.pdf tidak tersedia di root workspace.');
        }

        $result = (new EBillingPdfParser)->parse((string) file_get_contents($officialPath));

        $this->assertSame('0282 2927 9977 060', $result->billingId);
        $this->assertSame('2023-09', $result->taxPeriod);
        $this->assertSame(2023, $result->taxYear);
        $this->assertSame('7425000.00', $result->amountPaid);
        $this->assertSame('94.104.174.1-423.000', $result->npwp);
        $this->assertSame('ANAHEIM NIMBUS UNIVERSAL', $result->nama);
        $this->assertSame('411211', $result->jenisPajak);
        $this->assertSame('900', $result->jenisSetoran);
        $this->assertSame('DP 50% - Crawler Service For Bigdata', $result->uraian);
        $this->assertSame('22/12/2023 12:01:36', $result->masaAktif);
    }

    public function test_membaca_template_output_ebilling_resmi(): void
    {
        $pdf = FakeEFakturPdf::ebilling([
            'billingId' => '0282 2927 9977 060',
            'taxPeriod' => '2026-11',
            'taxYear' => 2026,
            'amountPaid' => '11000000.00',
            'uraian' => 'Pembayaran PPN Masa Pajak 2026-11',
        ]);

        $result = (new EBillingPdfParser)->parse($pdf);

        $this->assertSame('0282 2927 9977 060', $result->billingId);
        $this->assertSame('2026-11', $result->taxPeriod);
        $this->assertSame(2026, $result->taxYear);
        $this->assertSame('11000000.00', $result->amountPaid);
        $this->assertSame('411211', $result->jenisPajak);
        $this->assertSame('900', $result->jenisSetoran);
    }

    public function test_pdf_bukan_ebilling_ditolak(): void
    {
        $this->expectException(ApiException::class);

        try {
            (new EBillingPdfParser)->parse(FakeEFakturPdf::unrelated());
        } catch (ApiException $e) {
            $this->assertSame(400, $e->status);
            $this->assertSame('EXTRACTION_FAILED', $e->errorCode);

            throw $e;
        }
    }

    public function test_berkas_rusak_ebilling_ditolak(): void
    {
        $this->expectException(ApiException::class);

        (new EBillingPdfParser)->parse('%PDF-1.4 rusak');
    }
}
