<?php

namespace App\Services\Invoices;

use App\Exceptions\ApiException;
use App\Models\Invoice;
use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Pemanggil layanan D-2 sebenarnya (D2_DRIVER=http). Daftar invoice dibaca dari
 * GET /api/v1/invoices yang diterbitkan D-2; detail pelengkap tetap diambil dari
 * GET /api/v1/invoices/{invoiceId}. Pemetaan toleran terhadap `{data: {...}}`,
 * objek invoice langsung, serta versi D-2 lama yang belum punya endpoint daftar.
 */
class HttpInvoiceProvider implements InvoiceProvider
{
    private ?string $requestId = null;

    public function __construct(
        private readonly string $baseUrl,
        private readonly string $invoicePath,
        private readonly int $timeout,
        private readonly ?string $bearerToken = null,
        private readonly ?Closure $catalogIds = null,
        private readonly ?string $invoiceListPath = null,
    ) {}

    public function find(string $invoiceId): ?InvoiceData
    {
        $path = str_replace('{invoiceId}', rawurlencode($invoiceId), $this->invoicePath);
        $response = $this->get($path);

        if ($response->status() === 404) {
            return null;
        }

        if (! $response->successful()) {
            throw $this->unavailable('http', $response->status());
        }

        $json = $response->json();
        $row = is_array($json) ? ($json['data'] ?? $json) : null;

        if (! is_array($row)) {
            throw $this->unavailable();
        }

        return $this->toInvoiceData($row, $invoiceId);
    }

    /** @return list<array<string, mixed>> */
    public function catalog(): array
    {
        if ($this->invoiceListPath !== null) {
            $rows = $this->listInvoices();
            if ($rows !== null) {
                return $this->catalogFromRows($rows);
            }
        }

        return $this->catalogFromIds();
    }

    /**
     * D-2 mengirim ringkasan invoice tanpa PPN. Nilai yang belum ada dilengkapi
     * dari endpoint detail agar seed e-Faktur dan konteks invoice E-1 tetap utuh.
     *
     * @param  list<mixed>  $rows
     * @return list<array<string, mixed>>
     */
    private function catalogFromRows(array $rows): array
    {
        $invoices = [];
        $seen = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                throw $this->unavailable();
            }
            $invoice = $this->toInvoiceData($row);
            if (isset($seen[$invoice->invoiceId])) {
                throw $this->unavailable();
            }
            $seen[$invoice->invoiceId] = true;

            if ($invoice->ppnAmount === null) {
                $detail = $this->find($invoice->invoiceId);
                if ($detail === null) {
                    continue;
                }
                $invoice = $this->merge($invoice, $detail);
            }

            $invoices[] = get_object_vars($invoice);
        }

        return $invoices;
    }

    /** @return list<array<string, mixed>> */
    private function catalogFromIds(): array
    {
        $ids = $this->catalogIds !== null
            ? ($this->catalogIds)()
            : Invoice::query()->orderBy('invoice_id')->pluck('invoice_id')->all();
        $invoices = [];
        foreach (array_unique($ids) as $id) {
            $invoice = $this->find($id);
            if ($invoice !== null) {
                $invoices[] = get_object_vars($invoice);
            }
        }

        return $invoices;
    }

    /**
     * @return list<mixed>|null Null bila D-2 belum menyediakan endpoint daftar.
     */
    private function listInvoices(): ?array
    {
        $response = $this->get((string) $this->invoiceListPath);

        // D-2 lama hanya punya GET /invoices/{invoiceId}; pakai fallback ID.
        if (in_array($response->status(), [404, 405], true)) {
            return null;
        }

        if (! $response->successful()) {
            throw $this->unavailable('http', $response->status());
        }

        $json = $response->json();
        $data = is_array($json) ? ($json['data'] ?? null) : null;
        $rows = null;
        if (is_array($data)) {
            if (isset($data['items']) && is_array($data['items'])) {
                $rows = $data['items'];
            } elseif (array_is_list($data)) {
                $rows = $data;
            } elseif (isset($data['invoiceId'])) {
                $rows = [$data];
            }
        } elseif (is_array($json) && isset($json['items']) && is_array($json['items'])) {
            $rows = $json['items'];
        } elseif (is_array($json) && array_is_list($json)) {
            $rows = $json;
        }

        if ($rows === null || ! array_is_list($rows)) {
            throw $this->unavailable();
        }

        return $rows;
    }

    /** @param array<string, mixed> $row */
    private function toInvoiceData(array $row, ?string $expectedId = null): InvoiceData
    {
        if (! isset($row['invoiceId']) || ! is_string($row['invoiceId']) || $row['invoiceId'] === '') {
            throw $this->unavailable();
        }
        if ($expectedId !== null && $row['invoiceId'] !== $expectedId) {
            throw $this->unavailable();
        }

        if (isset($row['terkait']) && ! is_array($row['terkait'])) {
            throw $this->unavailable();
        }
        $related = $row['terkait'] ?? [];
        foreach (['projectId', 'projectName', 'clientId', 'clientName'] as $field) {
            if (isset($related[$field])) {
                if (! is_string($related[$field]) || (isset($row[$field]) && $row[$field] !== $related[$field])) {
                    throw $this->unavailable();
                }
                $row[$field] = $related[$field];
            }
        }

        foreach (['invoiceNumber', 'invoiceDate', 'status', 'projectId', 'projectName', 'clientId', 'clientName', 'dppAmount', 'ppnAmount', 'totalAmount'] as $field) {
            if (isset($row[$field]) && ! is_string($row[$field])) {
                throw $this->unavailable();
            }
        }

        if (isset($row['latestHistory']) && ! is_array($row['latestHistory'])) {
            throw $this->unavailable();
        }

        return new InvoiceData(
            invoiceId: $row['invoiceId'],
            invoiceNumber: $row['invoiceNumber'] ?? null,
            invoiceDate: $row['invoiceDate'] ?? null,
            dppAmount: isset($row['dppAmount']) ? (string) $row['dppAmount'] : null,
            ppnAmount: isset($row['ppnAmount']) ? (string) $row['ppnAmount'] : null,
            totalAmount: isset($row['totalAmount']) ? (string) $row['totalAmount'] : null,
            status: $row['status'] ?? null,
            projectId: $row['projectId'] ?? null,
            projectName: $row['projectName'] ?? null,
            clientId: $row['clientId'] ?? null,
            clientName: $row['clientName'] ?? null,
        );
    }

    private function merge(InvoiceData $list, InvoiceData $detail): InvoiceData
    {
        return new InvoiceData(
            invoiceId: $detail->invoiceId,
            invoiceNumber: $detail->invoiceNumber ?? $list->invoiceNumber,
            invoiceDate: $detail->invoiceDate ?? $list->invoiceDate,
            dppAmount: $detail->dppAmount ?? $list->dppAmount,
            ppnAmount: $detail->ppnAmount ?? $list->ppnAmount,
            totalAmount: $detail->totalAmount ?? $list->totalAmount,
            status: $detail->status ?? $list->status,
            projectId: $detail->projectId ?? $list->projectId,
            projectName: $detail->projectName ?? $list->projectName,
            clientId: $detail->clientId ?? $list->clientId,
            clientName: $detail->clientName ?? $list->clientName,
        );
    }

    // D-2 belum menyediakan pencarian proyek/klien; filter nama berdasar ID persis.
    public function projectIdsMatching(string $term): array
    {
        return [$term];
    }

    public function clientIdsMatching(string $term): array
    {
        return [$term];
    }

    public function projectExists(string $projectId): bool
    {
        return false;
    }

    private function get(string $path): Response
    {
        try {
            return $this->client()->get(rtrim($this->baseUrl, '/').$path);
        } catch (ConnectionException) {
            throw $this->unavailable('connection');
        }
    }

    private function client(): PendingRequest
    {
        // Jangan meneruskan Bearer ke tujuan redirect dari upstream.
        $client = Http::acceptJson()->withoutRedirecting()->timeout($this->timeout);
        $requestId = (string) request()->header('X-Request-ID', '');
        $this->requestId = preg_match('/^[A-Za-z0-9._:-]{1,100}$/D', $requestId) === 1
            ? $requestId : (string) Str::uuid7();
        $client = $client->withHeaders(['X-Request-ID' => $this->requestId]);

        return $this->bearerToken !== null ? $client->withToken($this->bearerToken) : $client;
    }

    private function unavailable(string $reason = 'invalid_response', ?int $upstreamStatus = null): ApiException
    {
        Log::warning('Permintaan invoice D-2 gagal', [
            'reason' => $reason, 'upstream_status' => $upstreamStatus,
            'request_id' => $this->requestId,
        ]);
        $message = match ($reason) {
            'http' => 'Layanan D-2 mengembalikan HTTP '.$upstreamStatus,
            'invalid_response' => 'Format respons invoice D-2 tidak sesuai kontrak',
            default => 'Layanan D-2 tidak dapat dihubungi',
        };

        return ApiException::make(503, 'D2_UNAVAILABLE', $message);
    }
}
