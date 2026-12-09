<?php

namespace Tests\Feature;

use App\Models\FakturPajak;
use App\Services\Auth\F1Identity;
use App\Services\Tax\TaxInvoiceService;
use App\Support\Integration\DemoIdentity;
use Database\Seeders\TaxInvoiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Mockery;
use RuntimeException;

class TaxInvoiceSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    private function httpSource(): void
    {
        config(['e1.d2.driver' => 'http', 'e1.d2.base_url' => 'http://127.0.0.1:8026', 'e1.d2.integration_catalog' => false]);
        $identity = Mockery::mock(DemoIdentity::class);
        $identity->shouldReceive('authenticate')->once()->andReturn(['accountId' => 'f1-admin-current', 'roleCode' => 'ADMIN', 'accessToken' => 'current-token']);
        $this->app->instance(DemoIdentity::class, $identity);
    }

    public function test_http_seed_uses_real_actor_and_fresh_source_instead_of_local_snapshot(): void
    {
        $this->httpSource();
        $invoice = [
            'invoiceId' => 'live-source-invoice', 'invoiceNumber' => 'INV-LIVE-2027',
            'invoiceDate' => '2027-03-15', 'dppAmount' => '250000000.00', 'ppnAmount' => '27500000.00',
            'status' => 'TERTAGIH', 'projectId' => 'live-project',
        ];
        Http::fake([
            'http://127.0.0.1:8026/api/v1/invoices' => Http::response(['status' => 'success', 'data' => [
                'items' => [$invoice], 'totalItems' => 1,
            ]]),
            'http://127.0.0.1:8026/api/v1/invoices/live-source-invoice' => Http::response(['status' => 'success', 'data' => $invoice]),
        ]);
        $this->seed(TaxInvoiceSeeder::class);
        $this->assertDatabaseCount('faktur_pajak', 1);
        $this->assertDatabaseHas('faktur_pajak', [
            'invoice_id' => 'live-source-invoice', 'tax_invoice_date' => '2027-03-15', 'tax_period' => '2027-03',
            'dpp' => '250000000.00', 'ppn' => '27500000.00', 'created_by_akun_id' => 'f1-admin-current',
        ]);
        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer current-token'));
        Http::assertSent(fn ($request) => $request->url() === 'http://127.0.0.1:8026/api/v1/invoices');
        $this->assertNull(request()->headers->get('Authorization'));
        $this->assertFalse(config('e1.d2.integration_catalog'));
        $this->assertDatabaseCount('invoices', 0);
    }

    public function test_http_failure_leaves_no_tax_transactions_or_documents(): void
    {
        $this->httpSource();
        Http::fake(['http://127.0.0.1:8026/*' => Http::response([], 503)]);
        try {
            $this->seed(TaxInvoiceSeeder::class);
            $this->fail('Expected source failure');
        } catch (RuntimeException) {
            $this->assertDatabaseCount('faktur_pajak', 0);
            $this->assertSame([], Storage::disk('local')->allFiles());
            $this->assertNull(request()->headers->get('Authorization'));
        }
    }

    public function test_every_http_request_including_invoice_creation_uses_the_fresh_token(): void
    {
        $this->httpSource();
        request()->headers->set('Authorization', 'Bearer stale-token');
        Http::fake(['http://127.0.0.1:8026/*' => function ($request) {
            if (! $request->hasHeader('Authorization', 'Bearer current-token')) {
                return Http::response([], 401);
            }

            return Http::response(['data' => [
                'invoiceId' => 'live-source-invoice', 'invoiceNumber' => 'INV-LIVE-2027',
                'invoiceDate' => '2027-03-15', 'dppAmount' => '250000000.00', 'ppnAmount' => '27500000.00',
                'status' => 'TERTAGIH', 'projectId' => 'live-project',
            ]]);
        }]);
        $this->artisan('db:seed', ['--class' => TaxInvoiceSeeder::class, '--force' => true])->assertSuccessful();
        Http::assertSentCount(2);
        Http::assertNotSent(fn ($request) => ! $request->hasHeader('Authorization', 'Bearer current-token'));
        $this->assertDatabaseHas('faktur_pajak', ['invoice_id' => 'live-source-invoice', 'created_by_akun_id' => 'f1-admin-current']);
        $this->assertSame('Bearer stale-token', request()->headers->get('Authorization'));
        $this->assertFalse(config('e1.d2.integration_catalog'));
    }

    public function test_production_is_not_seeded(): void
    {
        $this->app['env'] = 'production';
        $this->artisan('db:seed', ['--class' => TaxInvoiceSeeder::class, '--force' => true])->assertSuccessful();
        $this->assertDatabaseCount('faktur_pajak', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }
}
