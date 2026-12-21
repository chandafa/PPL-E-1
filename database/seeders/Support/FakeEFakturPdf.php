<?php

namespace Database\Seeders\Support;

use App\Support\Money;
use Carbon\CarbonImmutable;
use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Pembuat PDF e-Faktur dan e-Billing mengikuti templat resmi DJP
 * (Coretax Faktur Pajak dan Cetakan Kode Billing).
 */
final class FakeEFakturPdf
{
    /**
     * @param  array{
     *   nsfp?: string, date?: string, place?: string,
     *   items?: list<array{code: string, name: string, amount: string, discount?: string}>,
     *   discount?: string, advance?: string, dpp?: string, ppn?: string, ppnbm?: string|null,
     *   seller?: string, sellerAddress?: string, sellerNpwp?: string, sellerNitku?: string,
     *   buyer?: string, buyerAddress?: string, buyerNpwp?: string, buyerNitku?: string,
     *   signer?: string, invoiceNumber?: string
     * }  $o  nominal diberikan sebagai string "100000000.00"
     */
    public static function make(array $o = []): string
    {
        $o += [
            'nsfp' => '010.000-26.12345678',
            'date' => '1 November 2026',
            'place' => 'KOTA BANDUNG',
            'items' => [['code' => '620100', 'name' => 'Jasa Pengembangan Perangkat Lunak Termin 1', 'amount' => '100000000.00']],
            'discount' => '0.00',
            'advance' => '0.00',
            'dpp' => '100000000.00',
            'ppn' => '11000000.00',
            'ppnbm' => '0.00',
            'seller' => 'ANAHEIM NIMBUS UNIVERSAL',
            'sellerAddress' => 'JL. P.H.H. MUSTOFA NO.39, SURAPATI CORE BLOK M-30, RT 004, RW 010, PASIRLAYUNG, CIBEUNYING KIDUL, KOTA BANDUNG, JAWA BARAT 40128',
            'sellerNpwp' => '0941041741423000',
            'sellerNitku' => '0941041741423000000000',
            'buyer' => 'TELEMATIKA ASET MONITORING',
            'buyerAddress' => 'JALAN CIPUTAT RAYA NO.4G, RT 001, RW 009, KEBAYORAN LAMA SELATAN, KEBAYORAN LAMA, KOTA ADM. JAKARTA SELATAN, DKI JAKARTA 12240',
            'buyerNpwp' => '0994226595013000',
            'buyerNitku' => '0994226595013000000000',
            'signer' => 'MUHAMMAD YUNUS ARIAKUSUMAH',
        ];

        $fmt = static fn (string $v): string => self::id($v);
        $sum = '0.00';
        $rows = '';
        foreach ($o['items'] as $i => $item) {
            $sum = bcadd($sum, $item['amount'], 2);
            $itemDiscount = $item['discount'] ?? '0.00';
            $rows .= '<tr>'
                .'<td class="c">'.($i + 1).'</td>'
                .'<td class="c">'.htmlspecialchars($item['code']).'</td>'
                .'<td>'
                .htmlspecialchars($item['name'])
                .'<br>Rp '.$fmt($item['amount']).' x 1,00 Kegiatan'
                .'<br>Potongan Harga = Rp '.$fmt($itemDiscount)
                .'<br>PPnBM (0,00%) = Rp 0,00'
                .'</td>'
                .'<td class="r">'.$fmt($item['amount']).'</td>'
                .'</tr>';
        }

        $advanceCell = bccomp($o['advance'], '0.00', 2) === 0 ? '' : $fmt($o['advance']);
        $referensi = isset($o['invoiceNumber']) && $o['invoiceNumber'] !== ''
            ? '<p class="ref">(Referensi: '.htmlspecialchars($o['invoiceNumber']).')</p>'
            : '';
        $ppnbmRow = $o['ppnbm'] === null
            ? ''
            : '<tr><td colspan="3">Jumlah PPnBM (Pajak Penjualan atas Barang Mewah)</td><td class="r">'.$fmt($o['ppnbm']).'</td></tr>';

        $html = '<!DOCTYPE html><html><head><meta charset="utf-8"><style>
            @page { margin: 24px 28px; }
            body { font-family: Helvetica, Arial, sans-serif; font-size: 9px; color: #111; line-height: 1.35; }
            .hdr { margin-bottom: 6px; }
            .hdr-title { font-size: 13px; font-weight: bold; margin: 0 0 2px; }
            .hdr-meta { font-size: 8.5px; margin: 0; }
            table.box { width: 100%; border-collapse: collapse; }
            table.box td, table.box th { border: 1px solid #333; padding: 4px 6px; vertical-align: top; }
            table.box th { background: #f4f4f4; font-weight: bold; text-align: center; }
            .sec-title { font-weight: bold; margin-bottom: 2px; }
            .kv { width: 100%; border-collapse: collapse; }
            .kv td { border: none !important; padding: 1px 0 !important; vertical-align: top; }
            .kv td.k { width: 88px; }
            .kv td.sep { width: 10px; }
            .c { text-align: center; }
            .r { text-align: right; }
            .sign-box { padding: 8px 6px !important; }
            .sign-right { text-align: right; margin-top: 8px; }
            .sign-name { font-weight: bold; margin-top: 22px; }
            .ref { margin: 4px 0 0; font-size: 8.5px; }
            .notice { font-size: 7.5px; color: #222; margin-top: 6px; text-align: justify; }
            .pager { font-size: 8px; text-align: right; margin-top: 4px; }
        </style></head><body>
            <div class="hdr">
                <div class="hdr-title">Faktur Pajak</div>
                <p class="hdr-meta">Nama: '.htmlspecialchars($o['seller']).'</p>
                <p class="hdr-meta">Alamat: '.htmlspecialchars($o['sellerAddress']).'</p>
                <p class="hdr-meta">#'.htmlspecialchars($o['sellerNitku']).'</p>
            </div>
            <table class="box">
                <tr><td colspan="4">Kode dan Nomor Seri Faktur Pajak: '.htmlspecialchars($o['nsfp']).'</td></tr>
                <tr><td colspan="4">
                    <div class="sec-title">Pengusaha Kena Pajak:</div>
                    <table class="kv">
                        <tr><td class="k">Nama</td><td class="sep">:</td><td>'.htmlspecialchars($o['seller']).'</td></tr>
                        <tr><td class="k">Alamat</td><td class="sep">:</td><td>'.htmlspecialchars($o['sellerAddress']).'</td></tr>
                        <tr><td class="k">NPWP</td><td class="sep">:</td><td>'.htmlspecialchars($o['sellerNpwp']).'</td></tr>
                    </table>
                </td></tr>
                <tr><td colspan="4">
                    <div class="sec-title">Pembeli Barang Kena Pajak/Penerima Jasa Kena Pajak:</div>
                    <table class="kv">
                        <tr><td class="k">Nama</td><td class="sep">:</td><td>'.htmlspecialchars($o['buyer']).'</td></tr>
                        <tr><td class="k">Alamat</td><td class="sep">:</td><td>'.htmlspecialchars($o['buyerAddress']).' #'.htmlspecialchars($o['buyerNitku']).'</td></tr>
                        <tr><td class="k">NPWP</td><td class="sep">:</td><td>'.htmlspecialchars($o['buyerNpwp']).'</td></tr>
                        <tr><td class="k">NIK</td><td class="sep">:</td><td>-</td></tr>
                        <tr><td class="k">Nomor Paspor</td><td class="sep">:</td><td>-</td></tr>
                        <tr><td class="k">Identitas Lain</td><td class="sep">:</td><td>-</td></tr>
                        <tr><td class="k">Email</td><td class="sep">:</td><td>-</td></tr>
                    </table>
                </td></tr>
                <tr>
                    <th style="width:26px">No.</th>
                    <th style="width:68px">Kode Barang/<br>Jasa</th>
                    <th>Nama Barang Kena Pajak / Jasa Kena Pajak</th>
                    <th style="width:128px">Harga Jual / Penggantian /<br>Uang Muka / Termin<br>(Rp)</th>
                </tr>
                '.$rows.'
                <tr><td colspan="3">Harga Jual / Penggantian / Uang Muka / Termin</td><td class="r">'.$fmt($sum).'</td></tr>
                <tr><td colspan="3">Dikurangi Potongan Harga</td><td class="r">'.$fmt($o['discount']).'</td></tr>
                <tr><td colspan="3">Dikurangi Uang Muka yang telah diterima</td><td class="r">'.$advanceCell.'</td></tr>
                <tr><td colspan="3">Dasar Pengenaan Pajak</td><td class="r">'.$fmt($o['dpp']).'</td></tr>
                <tr><td colspan="3">Jumlah PPN (Pajak Pertambahan Nilai)</td><td class="r">'.$fmt($o['ppn']).'</td></tr>
                '.$ppnbmRow.'
                <tr><td colspan="4" class="sign-box">
                    <div>Sesuai dengan ketentuan yang berlaku, Direktorat Jenderal Pajak mengatur bahwa Faktur Pajak ini telah ditandatangani secara elektronik sehingga tidak diperlukan tanda tangan basah pada Faktur Pajak ini.</div>
                    <div class="sign-right">
                        <div>'.htmlspecialchars($o['place']).', '.htmlspecialchars($o['date']).'</div>
                        <div>Ditandatangani secara elektronik</div>
                        <div class="sign-name">'.htmlspecialchars($o['signer']).'</div>
                        '.$referensi.'
                    </div>
                </td></tr>
            </table>
            <div class="notice">Pemberitahuan: Faktur Pajak ini telah dilaporkan ke Direktorat Jenderal Pajak dan telah memperoleh persetujuan sesuai dengan ketentuan peraturan perpajakan yang berlaku. PERINGATAN: PKP yang membuat Faktur Pajak yang tidak sesuai dengan keadaan yang sebenarnya dan/atau sesungguhnya sebagaimana dimaksud dalam Pasal 13 ayat (9) UU PPN dikenai sanksi sesuai dengan Pasal 14 ayat (4) UU KUP.</div>
            <div class="pager">1 dari 1</div>
        </body></html>';

        return self::renderHtml($html);
    }

    /**
     * Membuat PDF Cetakan Kode Billing resmi DJP (e-Billing).
     *
     * @param  array{
     *   billingId?: string, taxPeriod?: string, taxYear?: int|string, amountPaid?: string,
     *   npwp?: string, nama?: string, alamat?: string, nop?: string,
     *   jenisPajak?: string, jenisSetoran?: string, nomorKetetapan?: string,
     *   uraian?: string, masaAktif?: string
     * }  $o
     */
    public static function ebilling(array $o = []): string
    {
        $o += [
            'billingId' => '0282 2927 9977 060',
            'taxPeriod' => '2026-11',
            'taxYear' => 2026,
            'amountPaid' => '11000000.00',
            'npwp' => '94.104.174.1-423.000',
            'nama' => 'ANAHEIM NIMBUS UNIVERSAL',
            'alamat' => 'JL. P.H.H. MUSTOFA NO.39, SURAPATI CORE BLOK M-30',
            'nop' => '-',
            'jenisPajak' => '411211',
            'jenisSetoran' => '900',
            'nomorKetetapan' => '-',
            'uraian' => null,
            'masaAktif' => null,
        ];

        $period = (string) $o['taxPeriod'];
        $month = preg_match('/^\d{4}-(\d{2})$/', $period, $m) === 1 ? $m[1] : '01';
        $masaPajak = "{$month}-{$month}";
        $taxYear = (string) $o['taxYear'];
        $amountNorm = Money::normalize((string) $o['amountPaid']);
        [$intPart, $decPart] = explode('.', $amountNorm);
        $amountFormatted = number_format((int) $intPart, 0, ',', '.').($decPart !== '00' ? ','.$decPart : '');
        $terbilang = self::terbilang((int) $intPart).' Rupiah';
        $uraian = $o['uraian'] ?? "Pembayaran PPN Masa Pajak {$period}";
        $masaAktif = $o['masaAktif'] ?? CarbonImmutable::createFromFormat('!Y-m', $period)
            ->addMonth()
            ->day(22)
            ->setTime(12, 1, 36)
            ->format('d/m/Y H:i:s');

        $html = '<!DOCTYPE html><html><head><meta charset="utf-8"><style>
            @page { margin: 28px 34px; }
            body { font-family: Helvetica, Arial, sans-serif; font-size: 10px; color: #111; line-height: 1.4; }
            .top { border-bottom: 2px solid #111; padding-bottom: 8px; margin-bottom: 14px; }
            .ministry { font-size: 10px; font-weight: bold; }
            .djp { font-size: 11px; font-weight: bold; }
            .title { font-size: 14px; font-weight: bold; margin-top: 6px; letter-spacing: 0.4px; }
            table.info { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
            table.info td { padding: 3px 4px; vertical-align: top; }
            table.info td.k { width: 145px; font-weight: bold; }
            table.info td.s { width: 12px; text-align: center; }
            .billing-box { border: 1.5px solid #111; padding: 10px 12px; margin: 14px 0; background: #fafafa; }
            .billing-lead { font-weight: bold; font-size: 9.5px; margin-bottom: 6px; }
            .note { font-size: 8.5px; color: #333; border-top: 1px solid #999; padding-top: 8px; margin-top: 12px; }
        </style></head><body>
            <div class="top">
                <div class="ministry">KEMENTERIAN KEUANGAN R.I.</div>
                <div class="djp">DIREKTORAT JENDERAL PAJAK</div>
                <div class="title">CETAKAN KODE BILLING</div>
            </div>
            <table class="info">
                <tr><td class="k">NPWP</td><td class="s">:</td><td>'.htmlspecialchars($o['npwp']).'</td></tr>
                <tr><td class="k">NAMA</td><td class="s">:</td><td>'.htmlspecialchars($o['nama']).'</td></tr>
                <tr><td class="k">ALAMAT</td><td class="s">:</td><td>'.htmlspecialchars($o['alamat']).'</td></tr>
                <tr><td class="k">NOP</td><td class="s">:</td><td>'.htmlspecialchars($o['nop']).'</td></tr>
                <tr><td class="k">JENIS PAJAK</td><td class="s">:</td><td>'.htmlspecialchars($o['jenisPajak']).'</td></tr>
                <tr><td class="k">JENIS SETORAN</td><td class="s">:</td><td>'.htmlspecialchars($o['jenisSetoran']).'</td></tr>
                <tr><td class="k">MASA PAJAK</td><td class="s">:</td><td>'.htmlspecialchars($masaPajak).'</td></tr>
                <tr><td class="k">TAHUN PAJAK</td><td class="s">:</td><td>'.htmlspecialchars($taxYear).'</td></tr>
                <tr><td class="k">NOMOR KETETAPAN</td><td class="s">:</td><td>'.htmlspecialchars($o['nomorKetetapan']).'</td></tr>
                <tr><td class="k">JUMLAH SETOR</td><td class="s">:</td><td>Rp. '.htmlspecialchars($amountFormatted).'</td></tr>
                <tr><td class="k">TERBILANG</td><td class="s">:</td><td>'.htmlspecialchars($terbilang).'</td></tr>
                <tr><td class="k">URAIAN</td><td class="s">:</td><td>'.htmlspecialchars($uraian).'</td></tr>
                <tr><td class="k">NPWP PENYETOR</td><td class="s">:</td><td>'.htmlspecialchars($o['npwp']).'</td></tr>
                <tr><td class="k">NAMA PENYETOR</td><td class="s">:</td><td>'.htmlspecialchars($o['nama']).'</td></tr>
            </table>
            <div class="billing-box">
                <div class="billing-lead">GUNAKAN KODE BILLING DI BAWAH INI UNTUK MELAKUKAN PEMBAYARAN.</div>
                <table class="info" style="margin-bottom:0">
                    <tr><td class="k">ID BILLING</td><td class="s">:</td><td><strong>'.htmlspecialchars($o['billingId']).'</strong></td></tr>
                    <tr><td class="k">MASA AKTIF</td><td class="s">:</td><td>'.htmlspecialchars($masaAktif).'</td></tr>
                </table>
            </div>
            <div class="note">Catatan : Apabila ada kesalahan dalam isian Kode Billing atau masa berlakunya berakhir, Kode Billing dapat dibuat kembali. Tanggung jawab isian Kode Billing ada pada Wajib Pajak yang namanya tercantum di dalamnya.</div>
        </body></html>';

        return self::renderHtml($html);
    }

    /** PDF sah yang bukan e-Faktur (tanpa label pajak). */
    public static function unrelated(): string
    {
        return self::renderHtml('<html><body><h1>Surat penawaran</h1><p>Bukan faktur pajak.</p></body></html>');
    }

    /** Lampiran bukti pembayaran resmi ringkas. */
    public static function attachment(string $title, array $fields = []): string
    {
        $html = '<html><head><meta charset="utf-8"><style>body{font-family:Helvetica,Arial,sans-serif;font-size:10px}table{width:100%;border-collapse:collapse}td{border:1px solid #444;padding:4px 6px}</style></head><body><h2>'.htmlspecialchars($title).'</h2><table>';
        foreach ($fields as $key => $value) {
            $html .= '<tr><td style="width:180px"><b>'.htmlspecialchars((string) $key).'</b></td><td>'.htmlspecialchars((string) $value).'</td></tr>';
        }

        return self::renderHtml($html.'</table></body></html>');
    }

    /** "100000000.00" -> "100.000.000,00" */
    public static function id(string $value): string
    {
        return Money::display($value);
    }

    private static function renderHtml(string $html): string
    {
        $options = new Options;
        $options->set('isRemoteEnabled', false);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4');
        $dompdf->render();

        return $dompdf->output();
    }

    private static function terbilang(int $angka): string
    {
        if ($angka === 0) {
            return 'Nol';
        }
        $satuan = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
        $calc = static function (int $n) use (&$calc, $satuan): string {
            if ($n < 12) {
                return $satuan[$n];
            }
            if ($n < 20) {
                return $satuan[$n - 10].' Belas';
            }
            if ($n < 100) {
                return trim($satuan[intdiv($n, 10)].' Puluh '.$calc($n % 10));
            }
            if ($n < 200) {
                return trim('Seratus '.$calc($n - 100));
            }
            if ($n < 1000) {
                return trim($satuan[intdiv($n, 100)].' Ratus '.$calc($n % 100));
            }
            if ($n < 2000) {
                return trim('Seribu '.$calc($n - 1000));
            }
            if ($n < 1000000) {
                return trim($calc(intdiv($n, 1000)).' Ribu '.$calc($n % 1000));
            }
            if ($n < 1000000000) {
                return trim($calc(intdiv($n, 1000000)).' Juta '.$calc($n % 1000000));
            }
            if ($n < 1000000000000) {
                return trim($calc(intdiv($n, 1000000000)).' Miliar '.$calc($n % 1000000000));
            }

            return trim($calc(intdiv($n, 1000000000000)).' Triliun '.$calc($n % 1000000000000));
        };

        return $calc($angka);
    }
}
