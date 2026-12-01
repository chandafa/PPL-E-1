# Matriks History vs Actual — TC-01 s.d. TC-09

## Referensi Versi

| Label | SHA / Versi | Keterangan |
|---|---|---|
| History (baseline) | `19334bc` | Bukti HTTP integrasi P6 (`bukti-http.json`, 31 Okt 2026) |
| Actual (demo tugas) | `eba9dbe` | Versi acuan demo/tugas Minggu 9 (branch `dev`) |
| OpenAPI | `b3713bc` | Kontrak API v0.2.1 |
| Repo | `https://github.com/chandafa/PPL-E-1` | Branch `dev` |

## Legenda Kolom

- **History**: hasil yang tercatat pada baseline historis SHA `19334bc`.
- **Actual**: hasil aktual/verifikasi ulang pada SHA `eba9dbe` (atau catatan status dari laporan).
- **Status**: `Lulus` / `Lulus dengan catatan` berdasarkan laporan.

## Matriks Ringkas

| TC | Aturan | Jenis Kasus | History (baseline `19334bc`) | Actual (verifikasi `eba9dbe`) | Bukti | Status |
|---|---|---|---|---|---|---|
| TC-01 | BR-01 | Berhasil | HTTP 200 OK; `taxInvoiceId=01a190ea-205e-729b-b1d4-5487aab66f6b`, status `NORMAL`, `projectId=prj-demo-001`, createdByAkunId `01929b4a-6e2a-7b3f-8c71-0ab4e3d9f2a1`, PDF tersimpan, audit `CREATE` tercatat (`auditId=01a190ea-208e-73af-9bd3-ffd8b6a7ee9e`); state `faktur_pajak 0->1`, `item_faktur 0->1`, `riwayat_perubahan_faktur 0->1` | Lulus; diverifikasi ulang pada `eba9dbe` oleh Raden Indra Prawirajaya | B-01 (UI-02), B-02 (A-02, A-03) | Lulus |
| TC-02 | BR-01 | Ditolak | HTTP 409 Conflict; body `{"code":"409","message":"Invoice ini sudah memiliki faktur aktif","data":null,"errorCode":"INVOICE_ALREADY_HAS_ACTIVE_TAX_INVOICE"}`; `stateChecks` equal=True pada 6 tabel DB dan direktori PDF (faktur tetap 1, riwayat tetap 1) | Lulus; penolakan server-side terbukti menjaga konsistensi data | B-01 (V-01, stateChecks), B-04 (VAL-02) | Lulus |
| TC-03 | BR-01 | Batas | (A) HTTP 200 pratinjau ekstraksi tanpa simpan; `stateChecks` equal=True (`faktur_pajak` tetap 0). (B) HTTP 404 `{"code":"404",...,"errorCode":"INVOICE_NOT_FOUND"}`; `stateChecks` equal=True | Lulus; catatan: lookup D-2 memakai data dummy (`GET /api/v1/invoices` belum tersedia) → BUG-02 | B-01 (UI-01, V-02), B-07 (BKT-01) | Lulus (catatan BUG-02) |
| TC-04 | BR-02 | Berhasil | (1) E1-08 HTTP 200 `{"taxPaymentId":"01a190ea-44c1-7369-9bd2-1b3319a7ccd2","status":"INCOMPLETE",...,"paymentDifference":"-5500000.00"}`. (2) E1-11 HTTP 200 `{"...","status":"CONFIRMED","paymentStatus":"CONFIRMED"}`. Final: `pembayaran_pajak` count=1, `riwayat_perubahan_pembayaran` count=2, 2 PDF tersimpan | Lulus; diverifikasi ulang pada `eba9dbe` oleh Raihan Azzani Helmawan | B-01 (E1-08, E1-11), B-02 (A-03), B-04, B-07 (BKT-02) | Lulus |
| TC-05 | BR-02 | Ditolak | HTTP 409 Conflict; body `{"code":"409","message":"NTPN sudah pernah digunakan",...,"errorCode":"DUPLICATE_NTPN"}`; `stateChecks` equal=True (pembayaran tetap 1, riwayat tetap 2) | Lulus; penolakan server-side terbukti konsisten | B-01 (V-03, stateChecks), B-04 (VAL-03/04) | Lulus |
| TC-06 | BR-02 | Batas | HTTP 400 Bad Request; body `{"code":"400","message":"Jumlah setor melebihi total PPN (lebih setor Rp 0,01). Sisa yang boleh disetor: Rp 5.500.000,00.",...,"errorCode":"INVALID_PAYMENT"}`; `stateChecks` equal=True | Lulus; uji batas presisi desimal Rp 0,01 terbukti | B-01 (V-04, stateChecks), B-04 (VAL-05) | Lulus |
| TC-07 | BR-03 | Berhasil | Semua request HTTP 200 OK; E1-06 menampilkan 2 baris audit kronologis (`CREATE` `01a190ea-208e-73af-9bd3-ffd8b6a7ee9e` dan `UPDATE` `01a190ea-404b-7281-8371-8bbf2ba78da5`) dengan `actorAkunId` dari F-1 dan perubahan `itemName` tercatat utuh | Lulus; integrasi API nyata F-1 terbukti; catatan klaim `iss/aud` lihat BUG-01 | B-01 (F1-01, E1-03, E1-05, E1-06), B-02 (A-05), B-07 (BKT-V-02) | Lulus (catatan BUG-01) |
| TC-08 | BR-03 | Ditolak | A-01/A-02/A-04 → HTTP 401 `UNAUTHORIZED`; A-03 → HTTP 403 `{"code":"403","message":"Pengguna sah, akses tidak cukup",...,"errorCode":"FORBIDDEN"}`; `stateChecks` A-01/A-02/A-03 equal=True | Lulus; penolakan 401 & 403 di server terbukti dengan integrasi nyata F-1 | B-01 (F1-05, A-01 s.d. A-04), B-02 (A-06, A-07), B-07 (BKT-05) | Lulus |
| TC-09 | BR-03 | Batas | (A) A-05 → HTTP 403 `{"code":"403","message":"Akun F-1 terkunci atau nonaktif",...,"errorCode":"FORBIDDEN"}`. (B) A-06 → HTTP 503 `{"code":"503","message":"Layanan F-1 tidak tersedia; coba kembali setelah layanan pulih",...,"errorCode":"F1_UNAVAILABLE"}`; `stateChecks` A-06 equal=True | Lulus; ketahanan batas otorisasi & fail-closed 503 terbukti | B-01 (F1-03, F1-04, A-05, A-06), B-02 (A-09), B-07 (BKT-V-01) | Lulus |

## Ringkasan Status

| Metrik | Nilai |
|---|---|
| Total kasus uji | 9 (3 aturan × 3 jenis) |
| Lulus | 9 |
| Gagal | 0 |
| Belum diuji | 0 |
| Terhambat | 0 |
| Catatan terbuka | BUG-01 (F-1 JWT iss/aud), BUG-02 (D-2 mock/data dummy), BUG-03 (E-2 belum uji gabung langsung) |

## Temuan Terbuka Terkait Matrix

| ID | Dampak | Prioritas | Status |
|---|---|---|---|
| BUG-01 (F1-INT-01/02) | Klaim JWT & mutasi akun di F-1; `iss/aud` standar belum diterapkan | P1 | Terbuka |
| BUG-02 (D2-REQ-01/02, D2-INT-01) | D-2 masih memakai data dummy/mock; `GET /api/v1/invoices` mengembalikan 405 | P0 | Terbuka |
| BUG-03 (E2-REVIEW, Q-19 s.d. Q-24) | Belum ada log uji gabung langsung dari UI E-2; pertanyaan mitra terbuka | P1 | Terbuka |

## Catatan Pembuktian

- Semua hasil aktual pada kolom **History** berasal dari `bukti-http.json` SHA historis `19334bc`.
- Kolom **Actual** mengacu pada status verifikasi ulang pada SHA `eba9dbe` yang tercatat di laporan (beberapa TC diverifikasi ulang oleh penguji tertentu, lihat kolom bukti).
- Layanan hulu/hilir: F-1 API nyata (port 4100), D-2 adapter HTTP dengan data dummy (port 8026), E-1 PostgreSQL `e1_pajak` (port 8087).
- Token, kata sandi, dan data pribadi disamarkan pada seluruh bukti (`[REDACTED]`).

## Sumber

- `Minggu09_Aturan_Bisnis_Audit_E 1.docx.pdf` (21 halaman)
- `docs/integrasi/bukti/2026-10-31T07-43-25-100Z/bukti-http.json`
- `docs/integrasi/bukti/2026-10-31T07-43-25-100Z/validasi-kontrak.json`
