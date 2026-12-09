<?php

namespace App\Providers;

use App\Services\Auth\F1TokenVerifier;
use App\Services\Invoices\HttpInvoiceProvider;
use App\Services\Invoices\IntegrationCatalog;
use App\Services\Invoices\InvoiceProvider;
use App\Services\Invoices\MockInvoiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Dibaca tiap resolusi (bukan singleton) agar konfigurasi uji dapat diubah.
        $this->app->bind(F1TokenVerifier::class, fn () => F1TokenVerifier::fromConfig());
        $this->app->bind(IntegrationCatalog::class, fn () => new IntegrationCatalog(base_path()));

        $this->app->bind(InvoiceProvider::class, function ($app) {
            $config = (array) config('e1.d2');

            if (($config['driver'] ?? 'mock') === 'http') {
                /** @var Request $request */
                $request = $app->make('request');

                return new HttpInvoiceProvider(
                    baseUrl: (string) $config['base_url'],
                    invoicePath: (string) $config['invoice_path'],
                    timeout: (int) $config['timeout'],
                    bearerToken: $request->bearerToken(),
                    catalogIds: ($config['integration_catalog'] ?? false) && $this->app->environment(['local', 'testing'])
                        && ($config['base_url'] ?? '') === 'http://127.0.0.1:8026'
                        ? fn () => $app->make(IntegrationCatalog::class)->ids() : null,
                    invoiceListPath: $config['invoice_list_path'] ?? null,
                );
            }

            return new MockInvoiceProvider;
        });
    }

    public function boot(): void
    {
        if ($this->app->environment('testing')) {
            // Uji browser memakai build tetap; Vite pengembang tidak me-reload halaman uji.
            Vite::useHotFile(storage_path('framework/testing/vite.hot'));
        }
    }
}
