<?php

namespace Tests\Feature;

use App\Models\PembayaranPajak;
use App\Models\RiwayatPerubahanPembayaran;
use Database\Seeders\Support\FakeEFakturPdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\Support\InvoiceScenarioSeeder;
use Tests\TestCase;

/** API-KE01-08 (catat pembayaran) dan API-KE01-11 (lengkapi menjadi Terkonfirmasi). */
class TaxPaymentTest extends TestCase
{
    private const URI = '/api/v1/tax-payments';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(InvoiceScenarioSeeder::class);
        $this->createFaktur('inv-demo-001'); // masa pajak 2026-11, PPN 11.000.000,00
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'taxPeriod' => '2026-11',
            'taxYear' => 2026,
            'amountPaid' => '11000000.00',
            'billingId' => 'BILL-202611-001',
            'eBillingFile' => $this->pdfUpload($this->simplePdf(), 'ebilling.pdf'),
        ], $override);
    }

    // ---------------- API-KE01-08 ----------------

    public function test_pembayaran_tanpa_ntpn_dan_bukti_tersimpan_sebagai_draft_incomplete(): void
    {
        $response = $this->post(self::URI, $this->payload(), $this->auth());

        $response->assertOk()
            ->assertJsonPath('code', '200')
            ->assertJsonPath('message', 'Pembayaran tersimpan')
            ->assertJsonPath('data.status', 'INCOMPLETE')
            ->assertJsonPath('data.taxPeriod', '2026-11')
            ->assertJsonPath('data.paymentDifference', '0.00');

        $payment = PembayaranPajak::query()->findOrFail($response->json('data.taxPaymentId'));
        $this->assertNull($payment->ntpn);
        $this->assertNull($payment->payment_proof_uri);
        $this->assertSame('AKN-0002', $payment->created_by_akun_id);
        $history = $payment->history()->sole();
        $this->assertSame('CREATE', $history->action);
        $this->assertSame('AKN-0002', $history->actor_akun_id);
        $this->assertNull($history->before_snapshot);
        $this->assertSame('INCOMPLETE', $history->after_snapshot['status']);
        Storage::disk('local')->assertExists(ltrim(substr($payment->e_billing_uri, strlen('/files/')), '/'));

        $this->assertDatabaseHas('rekap_pajak_bulanan', ['tax_period' => '2026-11', 'payment_status' => 'INCOMPLETE', 'amount_paid' => '11000000.00']);
    }

    public function test_pembayaran_dengan_ntpn_dan_bukti_langsung_confirmed(): void
    {
        $response = $this->post(self::URI, $this->payload([
            'ntpn' => 'NTPN-ABC123',
            'paymentProofFile' => $this->pdfUpload($this->simplePdf(), 'bukti.pdf'),
        ]), $this->auth());

        $response->assertOk()->assertJsonPath('data.status', 'CONFIRMED');

        $this->assertDatabaseHas('rekap_pajak_bulanan', ['tax_period' => '2026-11', 'payment_status' => 'CONFIRMED']);
        $history = RiwayatPerubahanPembayaran::query()->sole();
        $this->assertSame('CREATE', $history->action);
        $this->assertSame('NTPN-ABC123', $history->after_snapshot['ntpn']);
        $this->assertSame('CONFIRMED', $history->after_snapshot['status']);
    }

    public function test_id_billing_duplikat_ditolak_dengan_409(): void
    {
        $this->post(self::URI, $this->payload(), $this->auth())->assertOk();
        $storedFiles = Storage::disk('local')->allFiles();

        $this->post(self::URI, $this->payload(['amountPaid' => '1.00']), $this->auth())
            ->assertStatus(409)
            ->assertExactJson([
                'code' => '409',
                'message' => 'ID / kode billing sudah pernah digunakan',
                'data' => null,
                'errorCode' => 'DUPLICATE_BILLING_ID',
            ]);

        $this->assertSame(1, PembayaranPajak::query()->count());
        $this->assertSame($storedFiles, Storage::disk('local')->allFiles());
    }

    public function test_hanya_ntpn_tanpa_bukti_tetap_incomplete(): void
    {
        $response = $this->post(self::URI, $this->payload(['ntpn' => 'NTPN-ABC123']), $this->auth());

        $response->assertOk()->assertJsonPath('data.status', 'INCOMPLETE');
        $this->assertSame('NTPN-ABC123', PembayaranPajak::query()->findOrFail($response->json('data.taxPaymentId'))->ntpn);
    }

    public function test_jumlah_setor_kurang_dari_total_ppn_tetap_tersimpan_dengan_selisih_minus(): void
    {
        $this->post(self::URI, $this->payload(['amountPaid' => '10000000']), $this->auth())
            ->assertOk()
            ->assertJsonPath('data.paymentDifference', '-1000000.00');

        $this->post(self::URI, $this->payload(['amountPaid' => '1000000.00', 'billingId' => 'BILL-202611-002']), $this->auth())
            ->assertOk()
            ->assertJsonPath('data.paymentDifference', '0.00');

        $this->assertSame(2, PembayaranPajak::query()->where('tax_period', '2026-11')->count());
    }

    public function test_jumlah_setor_yang_membuat_selisih_plus_ditolak(): void
    {
        $before = Storage::disk('local')->allFiles();

        // Satu pembayaran langsung melebihi total PPN.
        $this->post(self::URI, $this->payload(['amountPaid' => '11000000.01']), $this->auth())
            ->assertStatus(400)
            ->assertJsonPath('errorCode', 'INVALID_PAYMENT')
            ->assertJsonPath('message', 'Jumlah setor melebihi total PPN (lebih setor Rp 0,01). Sisa yang boleh disetor: Rp 11.000.000,00.');

        // Gabungan dengan pembayaran sebelumnya melebihi total PPN.
        $this->post(self::URI, $this->payload(['amountPaid' => '10000000']), $this->auth())->assertOk();
        $this->post(self::URI, $this->payload(['amountPaid' => '2500000.50', 'billingId' => 'BILL-202611-002']), $this->auth())
            ->assertStatus(400)
            ->assertJsonPath('errorCode', 'INVALID_PAYMENT')
            ->assertJsonPath('message', 'Jumlah setor melebihi total PPN (lebih setor Rp 1.500.000,50). Sisa yang boleh disetor: Rp 1.000.000,00.');

        $this->assertSame(1, PembayaranPajak::query()->where('tax_period', '2026-11')->count());
        $this->assertDatabaseHas('rekap_pajak_bulanan', ['tax_period' => '2026-11', 'amount_paid' => '10000000.00', 'payment_difference' => '-1000000.00']);
        $this->assertCount(count($before) + 1, Storage::disk('local')->allFiles());   // hanya e-Billing pembayaran yang sah
    }

    public function test_masa_pajak_tanpa_rekap_404(): void
    {
        $this->post(self::URI, $this->payload(['taxPeriod' => '2027-01', 'taxYear' => 2027]), $this->auth())
            ->assertStatus(404)
            ->assertExactJson([
                'code' => '404',
                'message' => 'Masa pajak belum memiliki rekap',
                'data' => null,
                'errorCode' => 'TAX_RECAP_NOT_FOUND',
            ]);
    }

    public function test_masukan_tidak_valid_400_invalid_payment(): void
    {
        $cases = [
            'masa pajak salah' => ['taxPeriod' => '2026-13'],
            'masa pajak kosong' => ['taxPeriod' => null],
            'tahun tidak cocok' => ['taxYear' => 2025],
            'tahun bukan angka' => ['taxYear' => 'dua ribu'],
            'jumlah negatif' => ['amountPaid' => '-1.00'],
            'jumlah bukan angka' => ['amountPaid' => 'banyak'],
            'jumlah kosong' => ['amountPaid' => null],
            'billing kosong' => ['billingId' => '  '],
            'e-billing bukan pdf' => ['eBillingFile' => UploadedFile::fake()->createWithContent('x.pdf', 'bukan pdf')],
            'e-billing tidak ada' => ['eBillingFile' => null],
            'bukti bukan pdf' => ['paymentProofFile' => UploadedFile::fake()->createWithContent('b.pdf', 'bukan pdf')],
            'bukti terlalu besar' => ['paymentProofFile' => UploadedFile::fake()->create('b.pdf', 5121, 'application/pdf')],
        ];

        foreach ($cases as $label => $override) {
            $payload = array_filter($this->payload($override), fn ($v) => $v !== null);
            $response = $this->post(self::URI, $payload, $this->auth());

            $this->assertSame(400, $response->status(), $label);
            $this->assertSame('INVALID_PAYMENT', $response->json('errorCode'), $label);
        }

        $this->assertSame(0, PembayaranPajak::query()->count());
    }

    public function test_peran_tidak_berwenang_403(): void
    {
        $this->post(self::URI, $this->payload(), $this->auth('Finance'))
            ->assertStatus(403)->assertJsonPath('errorCode', 'FORBIDDEN');
    }

    // ---------------- API-KE01-11 ----------------

    private function draft(): string
    {
        return $this->createPayment('2026-11', '11000000.00')['taxPaymentId'];
    }

    public function test_melengkapi_pembayaran_menjadi_confirmed(): void
    {
        $id = $this->draft();

        $response = $this->patchMultipart(self::URI.'/'.$id, ['ntpn' => 'NTPN-ABC123'], [
            'paymentProofFile' => $this->pdfUpload($this->simplePdf(), 'bukti.pdf'),
        ]);

        $response->assertOk()->assertExactJson([
            'code' => '200',
            'message' => 'Pembayaran Terkonfirmasi',
            'data' => ['taxPaymentId' => $id, 'status' => 'CONFIRMED', 'paymentStatus' => 'CONFIRMED'],
        ]);

        $payment = PembayaranPajak::query()->findOrFail($id);
        $this->assertSame('NTPN-ABC123', $payment->ntpn);
        $this->assertStringStartsWith('/files/tax/payment-proof/', $payment->payment_proof_uri);
        $this->assertDatabaseHas('rekap_pajak_bulanan', ['tax_period' => '2026-11', 'payment_status' => 'CONFIRMED']);
    }

    public function test_status_rekap_tetap_incomplete_selama_masih_ada_catatan_draft(): void
    {
        $first = $this->createPayment('2026-11', '10500000.00')['taxPaymentId'];
        $this->createPayment('2026-11', '500000.00', ['billingId' => 'BILL-202611-002']); // tetap draft

        $this->patchMultipart(self::URI.'/'.$first, ['ntpn' => 'NTPN-1'], ['paymentProofFile' => $this->pdfUpload($this->simplePdf())])
            ->assertOk()
            ->assertJsonPath('data.status', 'CONFIRMED')
            ->assertJsonPath('data.paymentStatus', 'INCOMPLETE');
    }

    public function test_pelengkapan_wajib_ntpn_dan_bukti(): void
    {
        $id = $this->draft();

        $this->patchMultipart(self::URI.'/'.$id, [], ['paymentProofFile' => $this->pdfUpload($this->simplePdf())])
            ->assertStatus(400)
            ->assertJsonPath('errorCode', 'INVALID_PAYMENT')
            ->assertJsonPath('message', 'NTPN dan bukti pembayaran wajib diisi untuk Terkonfirmasi');

        $this->patchMultipart(self::URI.'/'.$id, ['ntpn' => 'NTPN-ABC123'])
            ->assertStatus(400)->assertJsonPath('errorCode', 'INVALID_PAYMENT');

        $this->patchMultipart(self::URI.'/'.$id, ['ntpn' => 'NTPN-ABC123'], [
            'paymentProofFile' => UploadedFile::fake()->createWithContent('b.pdf', 'bukan pdf'),
        ])->assertStatus(400)->assertJsonPath('errorCode', 'INVALID_PAYMENT');

        $this->assertSame('INCOMPLETE', PembayaranPajak::query()->findOrFail($id)->status);
    }

    public function test_pembayaran_tidak_dikenal_404(): void
    {
        foreach (['0191f3a0-7c1e-7a52-9d3b-4f6e2a1b8c99', 'bukan-uuid'] as $id) {
            $this->patchMultipart(self::URI.'/'.$id, ['ntpn' => 'N'], ['paymentProofFile' => $this->pdfUpload($this->simplePdf())])
                ->assertStatus(404)
                ->assertJsonPath('errorCode', 'TAX_PAYMENT_NOT_FOUND')
                ->assertJsonPath('message', 'Catatan pembayaran tidak ditemukan');
        }
    }

    public function test_koreksi_lintas_aktor_menyimpan_rantai_snapshot_dan_bukti_lama(): void
    {
        $id = $this->draft();
        $this->patchMultipart(self::URI.'/'.$id, ['ntpn' => 'NTPN-1'], ['paymentProofFile' => $this->pdfUpload($this->simplePdf())])->assertOk();
        $old = PembayaranPajak::query()->findOrFail($id)->payment_proof_uri;

        $this->patchMultipart(self::URI.'/'.$id, ['ntpn' => 'NTPN-2'], ['paymentProofFile' => $this->pdfUpload($this->simplePdf())], $this->auth('CEO', 'AKN-0001'))->assertOk();

        $payment = PembayaranPajak::query()->findOrFail($id);
        $this->assertNotSame($old, $payment->payment_proof_uri);
        $this->assertSame('NTPN-2', $payment->ntpn);
        Storage::disk('local')->assertExists(ltrim(substr($old, strlen('/files/')), '/'));
        $history = $payment->history()->get();
        $this->assertSame(['CREATE', 'COMPLETE', 'CORRECT'], $history->pluck('action')->all());
        $this->assertSame($history[0]->after_snapshot, $history[1]->before_snapshot);
        $this->assertSame($history[1]->after_snapshot, $history[2]->before_snapshot);
        $this->assertSame('AKN-0001', $history[2]->actor_akun_id);
        $this->assertSame('AKN-0002', $payment->created_by_akun_id);
        $this->assertSame('NTPN-1', $history[2]->before_snapshot['ntpn']);
        $this->assertSame($old, $history[2]->before_snapshot['paymentProofUri']);
        $this->assertSame('NTPN-2', $history[2]->after_snapshot['ntpn']);
        $this->assertSame($payment->payment_proof_uri, $history[2]->after_snapshot['paymentProofUri']);
        $this->assertSame('11000000.00', $history[2]->after_snapshot['amountPaid']);
        $this->assertNotNull($history[2]->changed_at);
    }

    public function test_koreksi_pembayaran_lama_tanpa_riwayat_mencatat_snapshot_awal(): void
    {
        $draft = PembayaranPajak::query()->findOrFail($this->draft());
        // Simulasikan pembayaran periode lampau yang sudah ada sebelum migrasi audit.
        $legacy = $draft->replicate()->forceFill([
            'amount_paid' => '0.00', 'billing_id' => 'BILL-LEGACY', 'ntpn' => 'NTPN-LEGACY',
            'payment_proof_uri' => '/files/tax/payment-proof/legacy.pdf', 'status' => 'CONFIRMED',
        ]);
        $legacy->save();
        $id = $legacy->tax_payment_id;
        $this->assertCount(0, $legacy->history);
        $this->travelTo(now()->addMonths(2));
        $this->patchMultipart(self::URI.'/'.$id, ['ntpn' => 'NTPN-CORRECTED'], [
            'paymentProofFile' => $this->pdfUpload($this->simplePdf()),
        ], $this->auth('COO', 'AKN-0003'))->assertOk();

        $history = RiwayatPerubahanPembayaran::query()->where('action', 'CORRECT')->sole();
        $this->assertSame('AKN-0003', $history->actor_akun_id);
        $this->assertSame('NTPN-LEGACY', $history->before_snapshot['ntpn']);
        $this->assertSame('/files/tax/payment-proof/legacy.pdf', $history->before_snapshot['paymentProofUri']);
    }

    public function test_gagal_audit_membatalkan_pembayaran_rekap_dan_berkas_baru(): void
    {
        $id = $this->draft();
        $payment = PembayaranPajak::query()->findOrFail($id);
        $paymentBefore = $payment->getAttributes();
        $auditBefore = $payment->history()->sole();
        $filesBefore = Storage::disk('local')->allFiles();
        $recapBefore = DB::table('rekap_pajak_bulanan')->where('tax_period', '2026-11')->first();
        $this->failNextPaymentAuditWrite();

        $complete = fn () => $this->patchMultipart(self::URI.'/'.$id, ['ntpn' => 'NTPN-AU05'], [
            'paymentProofFile' => $this->pdfUpload($this->simplePdf()),
        ]);
        $complete()->assertStatus(500)->assertJsonPath('errorCode', 'INTERNAL_ERROR');
        $this->assertSame($auditBefore->getAttributes(), $payment->history()->sole()->getAttributes());
        $this->assertSame($paymentBefore, PembayaranPajak::query()->findOrFail($id)->getAttributes());
        $this->assertEquals($recapBefore, DB::table('rekap_pajak_bulanan')->where('tax_period', '2026-11')->first());
        $this->assertSame($filesBefore, Storage::disk('local')->allFiles());

        $complete()->assertOk()
            ->assertJsonPath('data.taxPaymentId', $id)
            ->assertJsonPath('data.paymentStatus', 'CONFIRMED');
        $payment->refresh();
        $this->assertSame('CONFIRMED', $payment->status);
        $this->assertSame('NTPN-AU05', $payment->ntpn);
        Storage::disk('local')->assertExists(substr($payment->payment_proof_uri, strlen('/files/')));
        $this->assertDatabaseHas('rekap_pajak_bulanan', ['tax_period' => '2026-11', 'payment_status' => 'CONFIRMED']);
        $history = $payment->history()->get();
        $this->assertSame(['CREATE', 'COMPLETE'], $history->pluck('action')->all());
        $this->assertSame($auditBefore->after_snapshot, $history[1]->before_snapshot);
        $this->assertSame($payment->payment_proof_uri, $history[1]->after_snapshot['paymentProofUri']);
    }

    public function test_gagal_audit_create_tidak_menyisakan_pembayaran_atau_berkas(): void
    {
        $filesBefore = Storage::disk('local')->allFiles();
        $recapBefore = DB::table('rekap_pajak_bulanan')->where('tax_period', '2026-11')->first();
        $this->failNextPaymentAuditWrite();

        $create = fn () => $this->post(self::URI, $this->payload([
            'ntpn' => 'NTPN-AU05', 'paymentProofFile' => $this->pdfUpload($this->simplePdf()),
        ]), $this->auth());
        $create()->assertStatus(500)->assertJsonPath('errorCode', 'INTERNAL_ERROR');
        $this->assertDatabaseCount('pembayaran_pajak', 0);
        $this->assertDatabaseCount('riwayat_perubahan_pembayaran', 0);
        $this->assertSame($filesBefore, Storage::disk('local')->allFiles());
        $this->assertEquals($recapBefore, DB::table('rekap_pajak_bulanan')->where('tax_period', '2026-11')->first());

        $response = $create()->assertOk()->assertJsonPath('data.status', 'CONFIRMED');
        $payment = PembayaranPajak::query()->sole();
        $this->assertSame($payment->tax_payment_id, $response->json('data.taxPaymentId'));
        $this->assertSame('NTPN-AU05', $payment->ntpn);
        Storage::disk('local')->assertExists([
            substr($payment->e_billing_uri, strlen('/files/')),
            substr($payment->payment_proof_uri, strlen('/files/')),
        ]);
        $this->assertDatabaseHas('rekap_pajak_bulanan', ['tax_period' => '2026-11', 'payment_status' => 'CONFIRMED']);
        $audit = $payment->history()->sole();
        $this->assertSame('CREATE', $audit->action);
        $this->assertSame($payment->payment_proof_uri, $audit->after_snapshot['paymentProofUri']);
    }

    private function failNextPaymentAuditWrite(): void
    {
        $pending = true;
        // Gagal saat INSERT audit sudah terjadi, tetapi transaksi belum commit.
        RiwayatPerubahanPembayaran::created(static function (RiwayatPerubahanPembayaran $audit) use (&$pending): void {
            if ($pending) {
                $pending = false;

                throw new RuntimeException('AU-05 fault-injection: audit pembayaran '.$audit->action);
            }
        });
    }

    public function test_riwayat_dilindungi_dari_update_dan_delete_di_database(): void
    {
        $id = $this->draft();
        foreach (['update', 'delete'] as $operation) {
            try {
                DB::transaction(function () use ($id, $operation): void {
                    $query = DB::table('riwayat_perubahan_pembayaran')->where('tax_payment_id', $id);
                    if ($operation === 'update') {
                        $query->update(['actor_akun_id' => 'AKN-TAMPERED']);
                    } else {
                        $query->delete();
                    }
                });
                $this->fail('Riwayat harus append-only');
            } catch (QueryException $e) {
                $this->assertStringContainsString('append-only', $e->getMessage());
            }
        }
        $this->assertDatabaseHas('riwayat_perubahan_pembayaran', ['tax_payment_id' => $id, 'actor_akun_id' => 'AKN-0002']);
    }

    public function test_ntpn_duplikat_saat_catat_pembayaran_ditolak_409(): void
    {
        $this->post(self::URI, $this->payload([
            'ntpn' => 'NTPN-TEST-001',
            'paymentProofFile' => $this->pdfUpload($this->simplePdf(), 'bukti1.pdf'),
        ]), $this->auth())->assertOk();

        $storedFiles = Storage::disk('local')->allFiles();

        $this->post(self::URI, $this->payload([
            'billingId' => 'BILL-202611-999',
            'ntpn' => 'NTPN-TEST-001',
            'paymentProofFile' => $this->pdfUpload($this->simplePdf(), 'bukti2.pdf'),
        ]), $this->auth())
            ->assertStatus(409)
            ->assertExactJson([
                'code' => '409',
                'message' => 'NTPN sudah pernah digunakan',
                'data' => null,
                'errorCode' => 'DUPLICATE_NTPN',
            ]);

        $this->assertSame(1, PembayaranPajak::query()->count());
        $this->assertSame($storedFiles, Storage::disk('local')->allFiles());
    }

    public function test_ntpn_duplikat_saat_lengkapi_pembayaran_ditolak_409(): void
    {
        $first = $this->createPayment('2026-11', '5000000.00', ['billingId' => 'BILL-1'])['taxPaymentId'];
        $second = $this->createPayment('2026-11', '5000000.00', ['billingId' => 'BILL-2'])['taxPaymentId'];

        $this->patchMultipart(self::URI.'/'.$first, ['ntpn' => 'NTPN-SHARED'], ['paymentProofFile' => $this->pdfUpload($this->simplePdf())])
            ->assertOk();

        $this->patchMultipart(self::URI.'/'.$second, ['ntpn' => 'NTPN-SHARED'], ['paymentProofFile' => $this->pdfUpload($this->simplePdf())])
            ->assertStatus(409)
            ->assertExactJson([
                'code' => '409',
                'message' => 'NTPN sudah pernah digunakan',
                'data' => null,
                'errorCode' => 'DUPLICATE_NTPN',
            ]);
    }

    public function test_lengkapi_pembayaran_dengan_ntpn_milik_sendiri_diizinkan(): void
    {
        $id = $this->createPayment('2026-11', '5000000.00', ['billingId' => 'BILL-SELF'])['taxPaymentId'];

        $this->patchMultipart(self::URI.'/'.$id, ['ntpn' => 'NTPN-SAME'], ['paymentProofFile' => $this->pdfUpload($this->simplePdf())])
            ->assertOk();

        $this->patchMultipart(self::URI.'/'.$id, ['ntpn' => 'NTPN-SAME'], ['paymentProofFile' => $this->pdfUpload($this->simplePdf())])
            ->assertOk();
    }

    public function test_ekstraksi_pdf_ebilling_resmi_mengembalikan_data_billing(): void
    {
        $ebilling = FakeEFakturPdf::ebilling([
            'billingId' => '0282 2927 9977 060',
            'taxPeriod' => '2026-11',
            'taxYear' => 2026,
            'amountPaid' => '11000000.00',
        ]);

        $this->post('/api/ui/tax-payments/extractions', [
            'eBillingFile' => $this->pdfUpload($ebilling, 'ebilling-resmi.pdf'),
        ], $this->auth())
            ->assertOk()
            ->assertJsonPath('data.billingId', '0282 2927 9977 060')
            ->assertJsonPath('data.taxPeriod', '2026-11')
            ->assertJsonPath('data.taxYear', 2026)
            ->assertJsonPath('data.amountPaid', '11000000.00');
    }

    public function test_ekstraksi_pdf_bukan_ebilling_ditolak_400(): void
    {
        $this->post('/api/ui/tax-payments/extractions', [
            'eBillingFile' => $this->pdfUpload($this->simplePdf(), 'bukan-ebilling.pdf'),
        ], $this->auth())
            ->assertStatus(400)
            ->assertJsonPath('errorCode', 'EXTRACTION_FAILED');
    }
}
