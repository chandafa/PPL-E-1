<?php

namespace Tests\Unit;

use App\Exceptions\ApiException;
use App\Services\Invoices\HttpInvoiceProvider;
use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HttpInvoiceProviderTest extends TestCase
{
    private const BASE = 'http://localhost:8000';

    private function provider(?string $token = 'token-pemanggil-e1'): HttpInvoiceProvider
    {
        return new HttpInvoiceProvider(
            baseUrl: self::BASE,
            invoicePath: '/api/v1/invoices/{invoiceId}',
            timeout: 5,
            bearerToken: $token,
        );
    }

    private function invoiceArray(): array
    {
        return [
            'invoiceId' => 'inv-demo-001',
            'invoiceNumber' => 'INV-2026-0001',
            'invoiceDate' => '2026-11-01',
            'dppAmount' => '100000000.00',
            'ppnAmount' => '11000000.00',
            'status' => 'TERTAGIH',
            'projectId' => 'prj-demo-001',
            'projectName' => 'Pengembangan Portal ERP Tahap 1',
            'clientId' => null,
            'clientName' => null,
        ];
    }

    public function test_mengambil_invoice_dari_d2_lewat_http(): void
    {
        Http::fake([self::BASE.'/api/v1/invoices/inv-demo-001' => Http::response([
            'status' => 'success',
            'message' => 'Detail invoice berhasil dimuat',
            'data' => $this->invoiceArray(),
        ], 200)]);

        $data = $this->provider()->find('inv-demo-001');

        $this->assertNotNull($data);
        $this->assertSame('inv-demo-001', $data->invoiceId);
        $this->assertSame('INV-2026-0001', $data->invoiceNumber);
        $this->assertSame('2026-11-01', $data->invoiceDate);
        $this->assertSame('100000000.00', $data->dppAmount);
        $this->assertSame('11000000.00', $data->ppnAmount);
        $this->assertSame('TERTAGIH', $data->status);
        $this->assertSame('prj-demo-001', $data->projectId);
        $this->assertSame('Pengembangan Portal ERP Tahap 1', $data->projectName);
        $this->assertNull($data->clientId);
    }

    public function test_berhasil_bila_d2_kembalikan_objek_invoice_tanpa_pembungkus_data(): void
    {
        $row = $this->invoiceArray();
        $row['invoiceId'] = 'inv-demo-002';

        Http::fake([self::BASE.'/api/v1/invoices/inv-demo-002' => Http::response($row, 200)]);

        $data = $this->provider()->find('inv-demo-002');

        $this->assertNotNull($data);
        $this->assertSame('inv-demo-002', $data->invoiceId);
    }

    public function test_invoice_tidak_ditemukan_mengembalikan_null(): void
    {
        Http::fake([self::BASE.'/*' => Http::response(['status' => 'error', 'code' => 'INVOICE_NOT_FOUND'], 404)]);

        $this->assertNull($this->provider()->find('inv-tidak-ada'));
    }

    public function test_d2_tidak_dapat_dihubungi_lempar_503(): void
    {
        Http::fake([self::BASE.'/*' => Http::response(['status' => 'error'], 502)]);

        $this->expectException(ApiException::class);
        $this->provider()->find('inv-demo-001');
    }

    public function test_koneksi_ditolak_lempar_503(): void
    {
        Http::fake(function () {
            throw new ConnectionException('Connection refused', 0);
        });

        $this->expectException(ApiException::class);
        $this->provider()->find('inv-demo-001');
    }

    public function test_id_invoice_tidak_cocok_lempar_503(): void
    {
        Http::fake([self::BASE.'/*' => Http::response(['status' => 'success', 'data' => $this->invoiceArray()], 200)]);

        $this->expectException(ApiException::class);
        $this->provider()->find('inv-lainnya');
    }

    public function test_field_bukan_string_lempar_503(): void
    {
        $row = $this->invoiceArray();
        $row['status'] = 123;

        Http::fake([self::BASE.'/*' => Http::response(['status' => 'success', 'data' => $row], 200)]);

        $this->expectException(ApiException::class);
        $this->provider()->find('inv-demo-001');
    }

    public function test_header_authorisasi_dikirim_ke_d2(): void
    {
        Http::fake([self::BASE.'/api/v1/invoices/inv-demo-001' => function ($request) {
            $this->assertSame('Bearer token-pemanggil-e1', Arr::first($request->header('Authorization')));

            return Http::response(['status' => 'success', 'data' => $this->invoiceArray()], 200);
        }]);

        $this->assertNotNull($this->provider()->find('inv-demo-001'));
    }

    public function test_tanpa_token_bearer_masih_memanggil_d2_butuh_d2_terima(): void
    {
        Http::fake([self::BASE.'/*' => Http::response(['status' => 'success', 'data' => $this->invoiceArray()], 200)]);

        $this->assertNotNull($this->provider(null)->find('inv-demo-001'));
    }

    public function test_catalog_fetches_current_http_values_for_known_reference_ids(): void
    {
        $this->seed(\Database\Seeders\IntegrationDemoSeeder::class);
        \App\Models\Invoice::updateOrCreate(['invoice_id' => 'inv-demo-sample'], [
            'invoice_number' => 'INV-2026-SAMPLE', 'termin_id' => 'trm-demo-sample', 'tax_param_id' => 'pjk-demo-001',
            'invoice_date' => '2026-11-01', 'dpp_amount' => '100000000.00', 'ppn_amount' => '11000000.00',
            'pph_amount' => '2000000.00', 'total_amount' => '111000000.00', 'status' => 'TERTAGIH', 'created_by' => 'test',
        ]);
        $row = $this->invoiceArray();
        $row['invoiceId'] = 'inv-demo-sample';
        $row['dppAmount'] = '999.00';
        Http::fake([self::BASE.'/*' => Http::response(['data' => $row])]);
        $catalog = $this->provider()->catalog();
        $this->assertCount(1, $catalog);
        $this->assertSame('999.00', $catalog[0]['dppAmount']);
        $this->assertDatabaseHas('invoices', ['invoice_id' => 'inv-demo-sample', 'dpp_amount' => '100000000.00']);
        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer token-pemanggil-e1'));
    }

    public function test_catalog_can_discover_new_source_ids_and_omit_deleted_invoices(): void
    {
        Http::fake([
            self::BASE.'/api/v1/invoices/new-source-id' => Http::response(['data' => array_replace($this->invoiceArray(), ['invoiceId' => 'new-source-id'])]),
            self::BASE.'/api/v1/invoices/deleted-id' => Http::response([], 404),
        ]);
        $provider = new HttpInvoiceProvider(self::BASE, '/api/v1/invoices/{invoiceId}', 5, 'token', fn () => ['new-source-id', 'deleted-id']);
        $this->assertSame(['new-source-id'], array_column($provider->catalog(), 'invoiceId'));
    }

    public function test_catalog_does_not_return_local_amounts_when_upstream_fails(): void
    {
        $this->seed(\Database\Seeders\IntegrationDemoSeeder::class);
        \App\Models\Invoice::updateOrCreate(['invoice_id' => 'inv-demo-sample'], [
            'invoice_number' => 'INV-2026-SAMPLE', 'termin_id' => 'trm-demo-sample', 'tax_param_id' => 'pjk-demo-001',
            'invoice_date' => '2026-11-01', 'dpp_amount' => '100000000.00', 'ppn_amount' => '11000000.00',
            'pph_amount' => '2000000.00', 'total_amount' => '111000000.00', 'status' => 'TERTAGIH', 'created_by' => 'test',
        ]);
        Http::fake([self::BASE.'/*' => Http::response([], 503)]);
        $this->expectException(ApiException::class);
        $this->provider()->catalog();
    }

    public function test_struktur_terkait_resmi_d2_mempertahankan_id_proyek_tanpa_mengarang_klien(): void
    {
        $row = $this->invoiceArray();
        unset($row['projectId'], $row['projectName']);
        $row['terkait'] = ['projectId' => 'prj-demo-001', 'terminId' => 'trm-demo-sample'];
        Http::fake([self::BASE.'/*' => Http::response(['status' => 'success', 'data' => $row])]);
        $invoice = $this->provider()->find('inv-demo-001');
        $this->assertSame('prj-demo-001', $invoice->projectId);
        $this->assertNull($invoice->projectName);
        $this->assertNull($invoice->clientId);
    }

    public function test_id_proyek_terkait_yang_salah_tipe_atau_bertentangan_ditolak(): void
    {
        foreach ([123, ['bad'], 'prj-salah'] as $value) {
            $row = $this->invoiceArray();
            $row['terkait'] = ['projectId' => $value];
            Http::fake([self::BASE.'/*' => Http::response(['data' => $row])]);
            try {
                $this->provider()->find('inv-demo-001');
                $this->fail('Respons tidak valid seharusnya ditolak');
            } catch (ApiException $e) {
                $this->assertSame('D2_UNAVAILABLE', $e->errorCode);
            }
        }
    }

    public function test_kesalahan_otorisasi_dan_redirect_d2_tidak_diberi_data_mock(): void
    {
        foreach ([401, 403, 302] as $status) {
            Http::fake([self::BASE.'/*' => Http::response([], $status)]);
            try {
                $this->provider()->find('inv-demo-001');
                $this->fail('Upstream gagal harus ditolak');
            } catch (ApiException $e) {
                $this->assertSame(503, $e->status);
            }
        }
    }

    private function providerWithList(?Closure $catalogIds = null): HttpInvoiceProvider
    {
        return new HttpInvoiceProvider(
            baseUrl: self::BASE,
            invoicePath: '/api/v1/invoices/{invoiceId}',
            timeout: 5,
            bearerToken: 'token-pemanggil-e1',
            catalogIds: $catalogIds,
            invoiceListPath: '/api/v1/invoices',
        );
    }

    public function test_catalog_memakai_endpoint_daftar_invoice_d2_dan_melengkapi_ppn_dari_detail(): void
    {
        $listRow = [
            'invoiceId' => 'inv-demo-001',
            'invoiceNumber' => 'INV-2026-0001',
            'invoiceDate' => '2026-11-01',
            'dppAmount' => '100000000.00',
            'totalAmount' => '109000000.00',
            'status' => 'TERTAGIH',
            'terminId' => 'trm-demo-001',
            'terminNumber' => 1,
            'contractNumber' => 'KTR/2026/001',
            'projectId' => 'prj-demo-001',
            'latestHistory' => ['status' => 'TERTAGIH', 'changedAt' => '2026-11-01T02:00:00Z'],
        ];
        Http::fake([
            self::BASE.'/api/v1/invoices' => Http::response([
                'status' => 'success', 'message' => 'Riwayat invoice berhasil dimuat',
                'data' => ['items' => [$listRow], 'totalItems' => 1],
            ]),
            self::BASE.'/api/v1/invoices/inv-demo-001' => Http::response([
                'status' => 'success', 'data' => $this->invoiceArray() + ['totalAmount' => '109000000.00'],
            ]),
        ]);

        $catalog = $this->providerWithList()->catalog();

        $this->assertCount(1, $catalog);
        $this->assertSame('inv-demo-001', $catalog[0]['invoiceId']);
        $this->assertSame('11000000.00', $catalog[0]['ppnAmount']);
        $this->assertSame('109000000.00', $catalog[0]['totalAmount']);
        $this->assertSame('prj-demo-001', $catalog[0]['projectId']);
        Http::assertSent(fn ($request) => $request->url() === self::BASE.'/api/v1/invoices'
            && $request->hasHeader('Authorization', 'Bearer token-pemanggil-e1'));
    }

    public function test_catalog_tidak_memanggil_detail_bila_daftar_sudah_memuat_ppn(): void
    {
        $row = $this->invoiceArray() + ['totalAmount' => '109000000.00'];
        Http::fake([
            self::BASE.'/api/v1/invoices' => Http::response([
                'status' => 'success', 'data' => ['items' => [$row], 'totalItems' => 1],
            ]),
        ]);

        $catalog = $this->providerWithList()->catalog();

        $this->assertSame(['inv-demo-001'], array_column($catalog, 'invoiceId'));
        Http::assertSentCount(1);
    }

    public function test_catalog_kembali_ke_id_referensi_bila_endpoint_daftar_belum_tersedia(): void
    {
        $row = array_replace($this->invoiceArray(), ['invoiceId' => 'inv-demo-sample']);
        Http::fake([
            self::BASE.'/api/v1/invoices' => Http::response([], 404),
            self::BASE.'/api/v1/invoices/inv-demo-sample' => Http::response(['data' => $row]),
        ]);

        $catalog = $this->providerWithList(fn () => ['inv-demo-sample'])->catalog();

        $this->assertSame(['inv-demo-sample'], array_column($catalog, 'invoiceId'));
    }

    public function test_respons_daftar_invoice_yang_tidak_sesuai_kontrak_ditolak(): void
    {
        Http::fake([
            self::BASE.'/api/v1/invoices' => Http::response(['data' => ['items' => 'bukan-array']]),
        ]);

        $this->expectException(ApiException::class);
        $this->providerWithList()->catalog();
    }

    public function test_item_daftar_invoice_tanpa_invoice_id_ditolak(): void
    {
        Http::fake([
            self::BASE.'/api/v1/invoices' => Http::response([
                'data' => ['items' => [['invoiceNumber' => 'INV-TANPA-ID']]],
            ]),
        ]);

        $this->expectException(ApiException::class);
        $this->providerWithList()->catalog();
    }
}
