<?php

namespace App\Services\EBilling;

use App\Exceptions\ApiException;
use App\Support\Money;
use Smalot\PdfParser\Parser;
use Throwable;

/**
 * Mengekstrak data dari PDF Cetakan Kode Billing (e-Billing DJP).
 *
 * Menangani variasi posisi tanda titik dua pada cetakan resmi DJP
 * (mis. "JUMLAH SETOR 7.425.000:" dan "MASA PAJAK :09-09").
 */
class EBillingPdfParser
{
    /**
     * @throws ApiException 400 EXTRACTION_FAILED bila PDF tidak dapat diproses
     */
    public function parse(string $pdfBinary): ExtractedEBilling
    {
        $lines = $this->lines($pdfBinary);

        $billingId = $this->field($lines, 'ID\s+BILLING');
        $rawPeriod = $this->field($lines, 'MASA\s+PAJAK');
        $rawYear = $this->field($lines, 'TAHUN\s+PAJAK');
        $rawAmount = $this->field($lines, 'JUMLAH\s+SETOR');

        if ($billingId === null || $rawPeriod === null || $rawAmount === null) {
            throw $this->failed();
        }

        $billingId = preg_replace('/\s+/u', ' ', trim($billingId)) ?? trim($billingId);
        if ($billingId === '') {
            throw $this->failed();
        }

        $taxYear = $this->year($rawYear, $rawPeriod);
        $taxPeriod = $this->period($rawPeriod, $taxYear);
        $amountPaid = $this->amount($rawAmount);

        if ($taxYear === null || $taxPeriod === null || $amountPaid === null) {
            throw $this->failed();
        }

        return new ExtractedEBilling(
            billingId: $billingId,
            taxPeriod: $taxPeriod,
            taxYear: $taxYear,
            amountPaid: $amountPaid,
            npwp: $this->npwp($lines),
            nama: $this->field($lines, 'NAMA(?!\s+PENYETOR)'),
            jenisPajak: $this->field($lines, 'JENIS\s+PAJAK'),
            jenisSetoran: $this->field($lines, 'JENIS\s+SETORAN'),
            uraian: $this->field($lines, 'URAIAN'),
            masaAktif: $this->field($lines, 'MASA\s+AKTIF'),
        );
    }

    /** @return list<string> */
    private function lines(string $pdfBinary): array
    {
        try {
            $text = (new Parser)->parseContent($pdfBinary)->getText();
        } catch (Throwable) {
            throw $this->failed();
        }

        $text = str_replace(["\u{00A0}", "\r"], [' ', "\n"], $text);
        $lines = [];
        foreach (explode("\n", $text) as $line) {
            $line = trim((string) preg_replace('/[ \t]+/u', ' ', $line));
            if ($line !== '') {
                $lines[] = $line;
            }
        }

        if ($lines === []) {
            throw $this->failed();
        }

        return $lines;
    }

    /**
     * @param  list<string>  $lines
     */
    private function field(array $lines, string $labelPattern): ?string
    {
        foreach ($lines as $line) {
            if (preg_match('/^'.$labelPattern.'\b(.*)$/iu', $line, $m) === 1) {
                $value = trim($m[1], " \t:");

                return $value !== '' ? $value : null;
            }
        }

        return null;
    }

    /**
     * @param  list<string>  $lines
     */
    private function npwp(array $lines): ?string
    {
        $direct = $this->field($lines, 'NPWP(?!\s+PENYETOR)');
        if ($direct !== null) {
            return $direct;
        }

        foreach ($lines as $line) {
            if (preg_match('/([0-9]{2}\.[0-9]{3}\.[0-9]{3}\.[0-9]-[0-9]{3}\.[0-9]{3})\s*NPWP\s+PENYETOR/iu', $line, $m) === 1) {
                return $m[1];
            }
        }

        return null;
    }

    private function year(?string $rawYear, string $rawPeriod): ?int
    {
        if ($rawYear !== null && preg_match('/\b(20[0-9]{2})\b/', $rawYear, $m) === 1) {
            return (int) $m[1];
        }

        if (preg_match('/^(20[0-9]{2})-(0[1-9]|1[0-2])$/', $rawPeriod, $m) === 1) {
            return (int) $m[1];
        }

        return null;
    }

    private function period(string $rawPeriod, ?int $taxYear): ?string
    {
        if (preg_match('/^(20[0-9]{2})-(0[1-9]|1[0-2])$/', $rawPeriod, $m) === 1) {
            return $m[0];
        }

        if ($taxYear !== null && preg_match('/^(0?[1-9]|1[0-2])(?:\s*-\s*(0?[1-9]|1[0-2]))?$/', $rawPeriod, $m) === 1) {
            return sprintf('%04d-%02d', $taxYear, (int) $m[1]);
        }

        return null;
    }

    private function amount(string $raw): ?string
    {
        $raw = trim((string) preg_replace('/^Rp\.?\s*/iu', '', $raw));
        $raw = rtrim($raw, " \t:");

        if (preg_match('/^([0-9]+)(?:[.,]([0-9]{1,2}))?$/D', $raw, $parts) === 1) {
            $integer = $parts[1];
            $fraction = $parts[2] ?? '00';
        } elseif (preg_match('/^([0-9]{1,3}(?:\.[0-9]{3})+)(?:,([0-9]{1,2}))?$/D', $raw, $parts) === 1) {
            $integer = str_replace('.', '', $parts[1]);
            $fraction = $parts[2] ?? '00';
        } elseif (preg_match('/^([0-9]{1,3}(?:,[0-9]{3})+)(?:\.([0-9]{1,2}))?$/D', $raw, $parts) === 1) {
            $integer = str_replace(',', '', $parts[1]);
            $fraction = $parts[2] ?? '00';
        } else {
            return null;
        }

        $value = $integer.'.'.str_pad($fraction, 2, '0');

        return Money::isValid($value) ? Money::normalize($value) : null;
    }

    private function failed(): ApiException
    {
        return ApiException::badRequest('EXTRACTION_FAILED', 'PDF e-Billing tidak dapat diproses');
    }
}
