<?php

namespace Tests\Feature;

use Database\Seeders\D2SourceDemoSeeder;
use Database\Seeders\IntegrationDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class IntegrationDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['e1.d2.driver' => 'http']);
    }

    public function test_seeds_supporting_references_without_local_invoice_mock(): void
    {
        $this->seed(IntegrationDemoSeeder::class);
        $this->assertDatabaseHas('contracts', ['contract_id' => 'ktr-demo-sample']);
        $this->assertDatabaseHas('termins', ['termin_id' => 'trm-demo-sample']);
        $this->assertDatabaseHas('tax_parameters', ['tax_param_id' => 'pjk-demo-001']);
        $this->assertDatabaseCount('invoices', 0);
        $this->assertDatabaseCount('invoice_histories', 0);

        DB::table('contracts')->where('contract_id', 'ktr-demo-sample')->update(['contract_value' => '999.00']);
        $before = [];
        foreach (['contracts', 'tax_parameters', 'termins', 'invoices', 'invoice_histories'] as $table) {
            $before[$table] = DB::table($table)->get()->toJson();
        }
        $this->seed(IntegrationDemoSeeder::class);
        foreach ($before as $table => $json) {
            $this->assertSame($json, DB::table($table)->get()->toJson());
        }
        $this->assertDatabaseHas('contracts', ['contract_id' => 'ktr-demo-sample', 'contract_value' => '999.00']);
        $this->assertDatabaseCount('invoices', 0);
        $this->assertDatabaseCount('invoice_histories', 0);
    }

    public function test_conflicting_identity_rolls_back_new_reference_rows(): void
    {
        $this->seed(IntegrationDemoSeeder::class);
        $contract = (array) DB::table('contracts')->first();
        $contract['contract_id'] = 'other-contract';
        $contract['contract_number'] = 'OTHER';
        DB::table('contracts')->insert($contract);
        DB::table('tax_parameters')->update(['contract_id' => 'other-contract']);
        DB::table('invoice_histories')->delete();
        DB::table('invoices')->delete();
        DB::table('termins')->delete();
        DB::table('contracts')->where('contract_id', 'ktr-demo-sample')->delete();
        try {
            $this->seed(IntegrationDemoSeeder::class);
            $this->fail('Expected identity conflict');
        } catch (RuntimeException $error) {
            $this->assertStringContainsString('Konflik seed integrasi', $error->getMessage());
        }
        $this->assertDatabaseMissing('contracts', ['contract_id' => 'ktr-demo-sample']);
        $this->assertDatabaseHas('tax_parameters', ['contract_id' => 'other-contract']);
    }

    public function test_http_seed_leaves_existing_sqlite_invoice_snapshot_untouched(): void
    {
        config(['e1.d2.driver' => 'mock', 'e1.d2.mock_dataset' => 'sqlite']);
        $this->seed(D2SourceDemoSeeder::class);
        $invoices = DB::table('invoices')->get()->toJson();
        $histories = DB::table('invoice_histories')->get()->toJson();
        config(['e1.d2.driver' => 'http']);
        $this->seed(IntegrationDemoSeeder::class);
        $this->assertSame($invoices, DB::table('invoices')->get()->toJson());
        $this->assertSame($histories, DB::table('invoice_histories')->get()->toJson());
    }

    public function test_mock_mode_is_rejected(): void
    {
        config(['e1.d2.driver' => 'mock']);
        $this->expectException(RuntimeException::class);
        $this->seed(IntegrationDemoSeeder::class);
    }
}
