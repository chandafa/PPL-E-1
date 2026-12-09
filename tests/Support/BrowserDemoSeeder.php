<?php

namespace Tests\Support;

use App\Services\Auth\F1Identity;
use App\Support\Demo\DemoFixtureWriter;
use Database\Seeders\IntegrationDemoSeeder;
use Database\Seeders\Support\DemoDataset;
use Database\Seeders\Support\DemoSampleValidator;
use Database\Seeders\Support\FakeEFakturPdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class BrowserDemoSeeder extends Seeder
{
    public function run(DemoFixtureWriter $writer, DemoSampleValidator $validator): void
    {
        if (! app()->environment('testing') || ! str_ends_with(DB::connection()->getDatabaseName(), '_test')) {
            throw new RuntimeException('Browser fixtures require a separate testing database.');
        }
        $this->call(IntegrationDemoSeeder::class);
        $this->call(InvoiceScenarioSeeder::class);
        $fixtures = DemoDataset::invoices();
        $fixtures['inv-demo-004']['cancel'] = true;
        $payments = array_values(array_filter(DemoDataset::payments(), fn (array $row): bool => $row['taxPeriod'] === '2026-11'));
        foreach ($payments as &$payment) {
            unset($payment['ntpn']);
        }
        unset($payment);
        $writer->write($fixtures, $payments, new F1Identity('AKN-0002', 'Admin'));
        $this->command->call('demo:samples', ['--path' => 'storage/framework/testing/e1-browser-samples']);
        $folder = storage_path('framework/testing/e1-browser-samples');
        // PPnBM is an explicit PDF test input, separate from the D-2 commercial reference.
        $fixture = DemoDataset::invoices(invoiceIds: ['inv-manual-ppnbm-001'])['inv-manual-ppnbm-001'];
        $fixture['pdf']['ppnbm'] = '750000000.00';
        $binary = FakeEFakturPdf::make($fixture['pdf']);
        $validator->validate($binary, $fixture);
        File::put($folder.'/'.$fixture['file'], $binary);
        $manifest = json_decode(File::get($folder.'/manifest.json'), true, flags: JSON_THROW_ON_ERROR);
        foreach ($manifest as &$sample) {
            if ($sample['file'] === $fixture['file']) {
                $sample['ppnbm'] = '750000000.00';
                $sample['sha256'] = hash('sha256', $binary);
            }
        }
        unset($sample);
        File::put($folder.'/manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        File::copy(glob($folder.'/e-billing-2026-11-*.pdf')[0], $folder.'/e-billing.pdf');
        File::copy(glob($folder.'/bukti-pembayaran-2026-11-*.pdf')[0], $folder.'/bukti-pembayaran.pdf');
    }
}
