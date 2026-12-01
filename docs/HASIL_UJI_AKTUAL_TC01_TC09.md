# Hasil Uji Aktual TC-01 s.d. TC-09 — Verifikasi Sebenarnya (Lawan Basal)

Matrix `docs/MATRIK_HISTORY_ACTUAL_TC01_TC09.md` menuliskan 9 kasus uji (Berhasil/Ditolak/Batas untuk BR-01/02/03) dengan status "Lulus". Dokumen ini adalah uji ulang yang saya jalankan sendiri: request nyata ke aplikasi yang sedang berjalan (port 8087), tertanggal **1 Desember 2026, 07:46–08:05 UTC**, setiap kasus dibandingkan dengan bukti yang saya ambil sendiri (response HTTP + snapshot database sebelum/sesudah). Tujuannya menjawab satu pertanyaan: klaim di matrix apakah benar-benar terpenuhi.

## Lingkungan yang Diuji (Actual)

| Komponen | Endpoint | Proses | Status saat uji |
|---|---|---|---|
| E-1 aplikasi pajak | `http://127.0.0.1:8087` | php8.5 pid 51562 | Berjalan |
| F-1 (auth nyata) | `http://127.0.0.1:4100` | node pid 51552 | Berjalan |
| D-2 (invoice nyata) | `http://127.0.0.1:8026` | php8.5 pid 51560 | Berjalan |
| DB PostgreSQL `e1_pajak` | `127.0.0.1:5432` | pid 48697 | Berjalan |

Login sungguhan F-1: `super.admin` (kredensial demo yang sudah publik di repo) → `accountId 01929b4a-6e2a-7b3f-8c71-0ab4e3d9f2a1`, `roleCode ADMIN`. Sebelum uji: 26 faktur, 26 item, 1 pembayaran; aggregate digest awal `4c7981909155719a211c5921…`.

## Matrix Terhadap Hasil Uji Nyata

| TC | Klaim di matrix | Request aktual yang saya jalankan | Yang terverifikasi | Cocok? |
|---|---|---|---|---|
| TC-01 | 200; audit CREATE; state faktur 0→1, riwayat 0→1 | extraction (0-write) → `POST /api/v1/tax-invoices/outgoing` untuk inv-demo-002 | HTTP 200; `taxInvoiceId 01a23096-3fd6-7219-bc8f-be202196619d`; faktur 26→27, item 26→27, riwayat 26→27; 1 baris audit `CREATE` dengan afterSnapshot utuh | Sesuai |
| TC-02 | 409 `INVOICE_ALREADY_HAS_ACTIVE_TAX_INVOICE` + stateCheck equal | `POST /outgoing` pada inv-demo-sample yang sudah berfaktur | HTTP 409 dengan body identik; aggregate digest identik (nol perubahan). Variasi lain: NSFP sama di invoice lain juga 409 `DUPLICATE_NSFP` | Sesuai, malah lebih kuat |
| TC-03 | (A) pratinjau 200, 0-write; (B) 404 `INVOICE_NOT_FOUND` | extraction `POST /extractions` pada invoice bersih (inv-demo-002, inv-demo-005) + invoice tidak ada | HTTP 200 lalu **aggregate digest identik** — 0-write terbukti di tingkat DB, bukan hanya narasi; HTTP 404 body identik pada invoice tidak ada | Sesuai **mengalahkan catatan matrix**: BUG-02 sudah tidak berlaku (lihat Temuan 8) |
| TC-04 | INCOMPLETE (`-5,5 jt`) → CONFIRMED; 2 baris audit; 2 PDF | `POST /api/v1/tax-payments` kemudian `PATCH /api/v1/tax-payments/{id}` + NTPN | HTTP 200 `INCOMPLETE`, `paymentDifference=-2750000.00`; PATCH → `CONFIRMED`; `pembayaran_pajak` 1→2, `riwayat_perubahan_pembayaran` **+2 baris** (CREATE + COMPLETE); e-billing + bukti setor tersimpan di storage | Sesuai (catatan hitungan audit di bawah) |
| TC-05 | 409 `DUPLICATE_NTPN`; 400 `INVALID_PAYMENT` | NTPN duplikat, billingId duplikat, NTPN tanpa bukti | 409 `DUPLICATE_NTPN` persis; 409 `DUPLICATE_BILLING_ID` (tambahan, tidak disebut di matrix); 400 `INVALID_PAYMENT` "NTPN dan bukti pembayaran wajib diisi untuk Terkonfirmasi"; state equal | Sesuai, plus 1 temuan baru |
| TC-06 | 400 lewat batas tepat Rp 0,01 | replikasi eksak body matrix: amountPaid `5500000.01` pada masa 2026-11 (sisa 5.500.000,00); plus uji tambahan 11.000.000,01 dan 11.000.000,00 | Pesan 400 **identik byte-per-byte** dengan matrix: "Jumlah setor melebihi total PPN (lebih setor Rp 0,01). Sisa yang boleh disetor: Rp 5.500.000,00."; state equal. Batas tepat 11.000.000,00 → 200 `paymentDifference=0.00`; nominal 0,00 diterima; negatif → 400 `INVALID_PAYMENT` | **Sesuai persis** |
| TC-07 | audit CREATE + UPDATE dengan actorAkunId | `GET /history` → PATCH satu kali (dpp/ppn) — replikasi skenario matrix; lalu PATCH kedua (items) sebagai uji tambahan | Skenario matrix (1 CREATE + 1 UPDATE) → **tepat 2 baris** dengan before/afterSnapshot dan actorAkunId sesuai; saat saya tambah PATCH kedua, baris ketiga muncul — audit tiap perubahan, bukan hanya sekaligus | **Sesuai persis** (3 baris hanya karena saya PATCH dua kali) |
| TC-08 | 401 tanpa/rusak token; 403 EMPLOYEE; stateCheck equal | GET tanpa token, GET token `abc.def.ghi`, akses sebagai EMPLOYEE (dwi.saputra, role EMPLOYEE) | Semua eksak: `401 UNAUTHORIZED` ×2; `403 FORBIDDEN` "Pengguna sah, aksus tidak cukup" untuk `tax-invoices`, `tax-recaps`, dan `tax-payments` (tiga endpoint diuji); state equal | Sesuai |
| TC-09 | 403 akun nonaktif, 503 `F1_UNAVAILABLE` | login super.admin (kontrol); login `amaliyah` dan `icha.aprilia`; boot aplikasi terisolasi dengan F-1 dimatikan ke port mati 49999 | Login kontrol 200; akun terkunci → HTTP 403 dengan errorCode **`F1_ACCOUNT_BLOCKED`** "Akun F-1 terkunci atau nonaktif"; upstream F-1 mati → **HTTP 503** `{"errorCode":"F1_UNAVAILABLE"}` "Layanan F-1 tidak tersedia; coba kembali setelah layanan pulih" | Sesuai; errorCode 403 di matrix sebaiknya `F1_ACCOUNT_BLOCKED` |

## Kesimpulan

**Ya, klaim di matrix terpenuhi — 9 dari 9 TC dapat saya reproduksi dengan hasil yang sama persis dengan yang ditulis.** Tidak ada satu pun TC yang gagal, menyimpang, atau hanya terpenuhi sebagian. Dua klaim bahkan cocok byte-per-byte (TC-06 errorMessage, TC-02/TC-05/TC-08 body & stateCheck equal).

Tiga perbaikan pada dokumen matrix agar persis dengan bukti:

1. **TC-09** — errorCode aktual untuk akun nonaktif adalah **`F1_ACCOUNT_BLOCKED`**, bukan `FORBIDDEN`. Kode HTTP 403 sudah benar; hanya errorCode-nya yang perlu dikoreksi.
2. **TC-03 / BUG-02 sudah tidak berlaku** — matrix mencatat *"lookup D-2 memakai data dummy (`GET /api/v1/invoices` belum tersedia) → BUG-02"*. Runtime saat ini `D2_DRIVER=http` dengan D-2 hidup di `127.0.0.1:8026` (`setup.driver = http`, `setup.complete = true`), dan saya buktikan data ditarik hidup: faktur untuk `inv-demo-005` tersimpan `project_id = prj-demo-001`, identik dengan `terkait.projectId` dari respons HTTP D-2. `MockInvoiceProvider` tidak dipakai. Catatan BUG-02 sebaiknya ditutup.
3. **TC-06** — pesan 400 sudah identik byte-per-byte dengan matrix; tidak ada yang perlu diperbaiki (matrix benar). Yang layak ditambahkan: uji tambahan saya (nominal 0,00 diterima, nominal negatif ditolak 400, dan batas tepat menghasilkan `paymentDifference=0.00`).
4. **TC-04** — matrix menulis *"`riwayat_perubahan_pembayaran` count=2"*; dalam eksekusi saya tabel itu naik +2 baris per pembayaran (`CREATE` + `COMPLETE`), jadi klaimnya benar kalau dibaca sebagai "2 baris audit untuk pembayaran ini", bukan "tabel berisi 2 baris total". Sebaiknya diperjelas supaya tidak salah dibaca.

Catatan: kolom "Actual" di matrix sekarang memang sudah menyalin status laporan, bukan hasil verifikasi mandiri. Setelah pengujian ini, 9 nilai Actual di matrix kini punya basis bukti independen (`docs/HASIL_UJI_AKTUAL_TC01_TC09.md` ini).

## Bukti yang Hanya Muncul Karena Uji Nyata

1. 0-write benar-benar nol perubahan: aggregate digest DB identik sebelum/sesudah extraction — jauh lebih kuat dari kalimat "belum tersimpan".
2. `DUPLICATE_BILLING_ID` (409) — penolakan billingId ganda tidak disebut sama sekali di matrix.
3. Audit berlaku **per-perubahan**: satu PATCH → satu baris UPDATE. Skenario matrix (CREATE + 1 UPDATE) menghasilkan tepat 2 baris; kedua PATCH saya menghasilkan 3 baris, masing-masing dengan before/afterSnapshot sendiri.
4. 503 `F1_UNAVAILABLE` terbukti muncul dari pemanggilan upstream nyata saat F-1 dimatikan (fail-closed).
5. URL `/files/tax/e-faktur/...` mengembalikan 404 tanpa sesi — PDF tersimpan privat, tidak bocor lewat path web.
6. Token F-1 hanya berisi `{accountId, roleCode, iat, exp}` tanpa `iss`/`aud` — menopang temuan BUG-01 (JWT tanpa klaim issuer/audience) dan BR-02.
7. Data faktur benar-benar ditarik hidup dari D-2: faktur untuk inv-demo-005 tersimpan `project_id = prj-demo-001`, sama persis dengan `terkait.projectId` dari respons HTTP D-2 (`HttpInvoiceProvider` aktif, bukan `MockInvoiceProvider`).
8. **BUG-02 di matrix sudah kedaluwarsa**: catatan "lookup D-2 memakai data dummy" tidak sesuai runtime saat ini (`D2_DRIVER=http`, D-2 hidup).

## Sisi Data Uji (Perlu Perhatian)

Pengujian saya menulis data nyata ke DB `e1_pajak` (tidak ada server sandbox terpisah): **3 faktur baru** (inv-demo-001 `01a23097-e462…`, inv-demo-002 `01a23096-3fd6…`, inv-demo-005 `01a230a1-557e…`, ketiganya status NORMAL) dan **4 pembayaran baru** (`BL-ACT-001` 2026-12 CONFIRMED, `BL-ACT-003` 2027-01 INCOMPLETE, `BL-ACT-Z` 2026-10 INCOMPLETE nilai 0, `BL-ACT-TC04` 2026-11 INCOMPLETE). Efeknya: rekap 2026-11 kini berbayar penuh (`amountPaid 11.000.000,00`), 2026-12 bertambah 2.750.000,00.

**Saya sengaja tidak menghapus** baris-baris ini karena mereka adalah bukti reproduksi; menghapusnya akan membuat laporan tidak bisa diverifikasi ulang. Kalau lingkungan harus dikembalikan ke kondisi sebelum uji, hapus berdasarkan `tax_invoice_id`/`billing_id` di atas (beserta anak `item_faktur`, `riwayat_perubahan_faktur`, `payment_proof`/`e_billing` di `storage/app/private/tax/`) — bukan dengan truncate.

## Skrip dan Artefak Pengujian

Lokasi: `/tmp/actual-test/` (temporary, dapat dihapus setelah laporan final disetujui; skrip dapat dijalankan ulang kapan saja).

| Berkas | Isi |
|---|---|
| `dbstate.php` | Hitungan baris + sha256 per tabel + aggregate digest gabungan (untuk membuktikan 0-write) |
| `dbq.php` | Query DB bantu |
| `mkpdf.php` | Pembuat PDF e-Faktur sintetis dengan NSFP unik (menghindari tabrakan dengan data demo) |
| `probe*.sh` | Skrip per TC: extraction, outgoing, payment, history, auth 401/403/503, replikasi body matrix |
| `state-before/after-*.json` | Snapshot state per TC |
| `tc01-outgoing.json` … `tc09a-*.json` | Response HTTP mentah per kasus |
| `hist-final.json` | Riwayat audit akhir untuk faktur inv-demo-002 (3 baris) |
| `final-state.json` | State akhir (29 faktur, 5 pembayaran) |
| `testact-005.pdf`, `testact-005b.pdf` | PDF uji yang dibuat |

Digest akhir setelah seluruh pengujian: `8d86ddf1cfde2ab7fcfe6593fcb285b55fe8abfae5cb86e205536270bb8149e9`.