<?php

namespace App\Services\EBilling;

/**
 * Hasil ekstraksi PDF e-Billing (Cetakan Kode Billing DJP).
 * Nominal berupa string decimal 2 digit ("7425000.00").
 */
final class ExtractedEBilling
{
    public function __construct(
        public readonly string $billingId,
        public readonly string $taxPeriod,   // YYYY-MM
        public readonly int $taxYear,
        public readonly string $amountPaid,
        public readonly ?string $npwp = null,
        public readonly ?string $nama = null,
        public readonly ?string $jenisPajak = null,
        public readonly ?string $jenisSetoran = null,
        public readonly ?string $uraian = null,
        public readonly ?string $masaAktif = null,
    ) {}
}
