<?php

namespace Tests;

use App\Models\Invoice;
use App\Services\Invoices\InvoiceData;
use App\Services\Invoices\InvoiceProvider;
use Database\Seeders\IntegrationDemoSeeder;
use Database\Seeders\Support\FakeEFakturPdf;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    private static int $nsfpCounter = 0;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(IntegrationDemoSeeder::class);

        $this->app->bind(InvoiceProvider::class, static fn () => new class implements InvoiceProvider {
            public function find(string $invoiceId): ?InvoiceData
            {
                $row = collect($this->catalog())->firstWhere('invoiceId', $invoiceId);
                if ($row === null) {
                    return null;
                }

                return new InvoiceData(
                    invoiceId: $row['invoiceId'],
                    invoiceNumber: $row['invoiceNumber'],
                    invoiceDate: $row['invoiceDate'],
                    dppAmount: $row['dppAmount'],
                    ppnAmount: $row['ppnAmount'],
                    totalAmount: $row['totalAmount'],
                    status: $row['status'],
                    projectId: $row['projectId'],
                    projectName: $row['projectName'],
                    clientId: $row['clientId'],
                    clientName: $row['clientName'],
                );
            }

            public function catalog(): array
            {
                $rows = Invoice::query()
                    ->join('termins', 'invoices.termin_id', '=', 'termins.termin_id')
                    ->join('contracts', 'termins.contract_id', '=', 'contracts.contract_id')
                    ->select(
                        'invoices.invoice_id',
                        'invoices.invoice_number',
                        'invoices.invoice_date',
                        'invoices.dpp_amount',
                        'invoices.ppn_amount',
                        'invoices.total_amount',
                        'invoices.status',
                        'contracts.project_id',
                        'contracts.project_name',
                        'contracts.client_id',
                        'contracts.client_name',
                    )
                    ->orderBy('invoices.invoice_id')
                    ->get()
                    ->map(fn ($row): array => [
                        'invoiceId' => $row->invoice_id,
                        'invoiceNumber' => $row->invoice_number,
                        'invoiceDate' => (string) $row->invoice_date,
                        'dppAmount' => (string) $row->dpp_amount,
                        'ppnAmount' => (string) $row->ppn_amount,
                        'totalAmount' => (string) $row->total_amount,
                        'status' => $row->status,
                        'projectId' => $row->project_id,
                        'projectName' => $row->project_name,
                        'clientId' => $row->client_id,
                        'clientName' => $row->client_name,
                    ])
                    ->all();

                $byId = collect($rows)->keyBy('invoiceId');
                $defaults = [
                    [
                        'invoiceId' => 'inv-demo-sample',
                        'invoiceNumber' => 'INV-2026-SAMPLE',
                        'invoiceDate' => '2026-10-11',
                        'dppAmount' => '100000000.00',
                        'ppnAmount' => '11000000.00',
                        'totalAmount' => '111000000.00',
                        'status' => 'TERTAGIH',
                        'projectId' => 'prj-demo-001',
                        'projectName' => null,
                        'clientId' => null,
                        'clientName' => null,
                    ],
                    [
                        'invoiceId' => 'inv-demo-001',
                        'invoiceNumber' => 'INV-2026-0002',
                        'invoiceDate' => '2026-11-01',
                        'dppAmount' => '100000000.00',
                        'ppnAmount' => '11000000.00',
                        'totalAmount' => '111000000.00',
                        'status' => 'TERTAGIH',
                        'projectId' => 'prj-demo-001',
                        'projectName' => null,
                        'clientId' => null,
                        'clientName' => null,
                    ],
                    [
                        'invoiceId' => 'inv-demo-002',
                        'invoiceNumber' => 'INV-2026-0003',
                        'invoiceDate' => '2026-11-05',
                        'dppAmount' => '40000000.00',
                        'ppnAmount' => '4400000.00',
                        'totalAmount' => '44400000.00',
                        'status' => 'TERTAGIH',
                        'projectId' => 'prj-demo-002',
                        'projectName' => null,
                        'clientId' => null,
                        'clientName' => null,
                    ],
                    [
                        'invoiceId' => 'inv-demo-003',
                        'invoiceNumber' => 'INV-2026-0001',
                        'invoiceDate' => '2026-10-10',
                        'dppAmount' => '50000000.00',
                        'ppnAmount' => '5500000.00',
                        'totalAmount' => '55500000.00',
                        'status' => 'TERTAGIH',
                        'projectId' => 'prj-demo-002',
                        'projectName' => null,
                        'clientId' => null,
                        'clientName' => null,
                    ],
                    [
                        'invoiceId' => 'inv-demo-004',
                        'invoiceNumber' => 'INV-2026-0004',
                        'invoiceDate' => '2026-11-10',
                        'dppAmount' => '20000000.00',
                        'ppnAmount' => '2200000.00',
                        'totalAmount' => '22200000.00',
                        'status' => 'TERTAGIH',
                        'projectId' => 'prj-demo-001',
                        'projectName' => null,
                        'clientId' => null,
                        'clientName' => null,
                    ],
                ];
                foreach ($defaults as $default) {
                    if (! $byId->has($default['invoiceId'])) {
                        $rows[] = $default;
                    }
                }

                return $rows;
            }

            public function projectIdsMatching(string $term): array
            {
                $needle = mb_strtolower($term);

                return collect($this->catalog())
                    ->pluck('projectId')
                    ->filter(fn (?string $id): bool => is_string($id) && str_contains(mb_strtolower($id), $needle))
                    ->unique()->values()->all();
            }

            public function clientIdsMatching(string $term): array
            {
                return [];
            }

            public function projectExists(string $projectId): bool
            {
                return collect($this->catalog())->contains('projectId', $projectId);
            }
        });

        Storage::fake('local');
    }

    // ----- token F-1 ---------------------------------------------------

    /** @param array<string, mixed> $claims menimpa klaim bawaan (mis. ['exp' => time() - 10]) */
    protected function token(string $role = 'Admin', string $akunId = 'AKN-0002', array $claims = []): string
    {
        $now = time();

        return JWT::encode(array_merge([
            'iss' => 'f1-identity',
            'aud' => 'erp-anaheim',
            'iat' => $now,
            'exp' => $now + 3600,
            'akunId' => $akunId,
            'kodePeran' => $role,
        ], $claims), (string) config('e1.f1.secret'), 'HS256');
    }

    /** @return array<string, string> */
    protected function auth(string $role = 'Admin', string $akunId = 'AKN-0002'): array
    {
        return [
            'Authorization' => 'Bearer '.$this->token($role, $akunId),
            'Accept' => 'application/json',
        ];
    }

    // ----- berkas ------------------------------------------------------

    protected function pdfUpload(string $binary, string $name = 'dokumen.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $binary);
    }

    /** PDF e-Faktur fiktif dengan NSFP unik per pemanggilan (kecuali ditimpa). */
    protected function efakturPdf(array $options = []): string
    {
        $options += ['nsfp' => sprintf('010.000-26.%08d', ++self::$nsfpCounter)];

        return FakeEFakturPdf::make($options);
    }

    /** PDF sah apa adanya (e-Billing/bukti); konstan sehingga dibuat sekali. */
    protected function simplePdf(): string
    {
        static $pdf = null;

        return $pdf ??= FakeEFakturPdf::unrelated();
    }

    // ----- alur umum ---------------------------------------------------

    /**
     * Catat faktur lewat API-KE01-02 dan kembalikan `data` respons.
     *
     * @param  array<string, mixed>  $pdf  opsi FakeEFakturPdf (nsfp, date, dpp, ppn, ...)
     * @return array<string, mixed>
     */
    protected function createFaktur(string $invoiceId = 'inv-demo-sample', array $pdf = [], ?string $replaces = null, string $role = 'Admin'): array
    {
        $payload = [
            'invoiceId' => $invoiceId,
            'eFakturFile' => $this->pdfUpload($this->efakturPdf($pdf), 'efaktur.pdf'),
        ];
        if ($replaces !== null) {
            $payload['replacesTaxInvoiceId'] = $replaces;
        }

        $response = $this->post('/api/v1/tax-invoices/outgoing', $payload, $this->auth($role));
        $response->assertOk();

        return $response->json('data');
    }

    /** Catat pembayaran lewat API-KE01-08 dan kembalikan `data` respons. */
    protected function createPayment(string $taxPeriod, string $amount, array $extra = []): array
    {
        $payload = array_merge([
            'taxPeriod' => $taxPeriod,
            'taxYear' => (int) substr($taxPeriod, 0, 4),
            'amountPaid' => $amount,
            'billingId' => 'BILL-'.str_replace('-', '', $taxPeriod).'-001',
            'eBillingFile' => $this->pdfUpload($this->simplePdf(), 'ebilling.pdf'),
        ], $extra);

        $response = $this->post('/api/v1/tax-payments', $payload, $this->auth());
        $response->assertOk();

        return $response->json('data');
    }

    /** PATCH multipart (klien uji tidak mengirim multipart untuk PATCH secara bawaan). */
    protected function patchMultipart(string $uri, array $fields, array $files = [], ?array $headers = null)
    {
        return $this->call(
            'PATCH',
            $uri,
            $fields,
            [],
            $files,
            $this->transformHeadersToServerVars($headers ?? $this->auth()),
        );
    }
}
