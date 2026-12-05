# Tugas OpenAPI versi awal

Gunakan dokumen ini untuk menjelaskan kontrak API yang akan dipakai kelompok lain. Berkas OpenAPI (YAML atau JSON) adalah artefak utama; isian di sini membantu dosen dan kelompok konsumen memeriksa keputusan serta contoh responsnya.

**Kelompok dan kelas:** Kelompok 1 / Kelas E

**Modul atau layanan:** Pencatatan e-Faktur dan pajak proyek.

**Penyusun dan reviewer internal:** Aidil / Candra

**Tanggal dan versi kontrak:** 2026-10-13 / v0.1

**Tautan repositori dan lokasi OpenAPI:** https\://github.com/chandafa/PPL-E-1 \| /openapi.yaml

Tugas pertemuan 3: pemilik API pada dokumen pembagian pekerjaan menyiapkan spesifikasi OpenAPI dan contoh respons. Kelompok konsumen memberi review. Kelompok 10 dan 14 memprioritaskan review kontrak data sumber; kelompok 15, bila ada, tidak wajib berintegrasi dengan kelompok lain.

# **Berkas yang dikumpulkan**

| Artefak | Isi yang dapat diperiksa |
| :---- | :---- |
| openapi.yaml atau openapi.json | Versi OpenAPI, info, servers, paths, skema, autentikasi, serta contoh respons. |
| examples/ | Contoh JSON fiktif untuk sedikitnya satu keberhasilan dan satu kegagalan yang relevan. |
| Dokumen ini | Cakupan layanan, keputusan lintas layanan, rincian operasi awal, dan catatan review. |
| README / tautan repo | Cara membuka spesifikasi dan menjalankan mock atau endpoint dasar bila sudah ada. |

# **Keputusan lintas layanan**

Salin hasil kesepakatan pertemuan 2\. Jika belum disepakati, tulis “terbuka”, pemilik keputusan, dan tanggal target. Jangan menetapkan format sepihak ketika API akan dikonsumsi kelompok lain.

| Topik | Keputusan yang dipakai pada kontrak | Sumber / status |
| :---- | :---- | :---- |
| employeeId / clientId / projectId | Tipe string; ID diterbitkan layanan pemilik dan tidak berubah. Yang dipakai E-1: projectId (pemilik D-1, dibaca lewat invoice D-2; contoh prj-demo-001); clientId (pemilik F-6, opsional; contoh CLI-0001 memakai prefix konvensi F-1); invoiceId (pemilik D-2; contoh inv-demo-001); akunId (pemilik F-1; contoh AKN-0002). employeeId tidak dipakai E-1. ID milik E-1 berupa string UUID v7 (contoh 01a1950c-b380-73a9-91c4-7e20d5b86f14). | Usulan Slide 2: string UUID v7 dari pemilik. Terbuka: F-1 ber-prefix (AKN-0001), D-2 string demo (inv-demo-001). Pemilik: F-1, D-2, D-1, F-6; paling lambat Pertemuan 4\. |
| Tanggal dan waktu | Tanggal kalender YYYY-MM-DD; masa pajak YYYY-MM (satu bulan kalender, tanpa tanggal awal/akhir); waktu kejadian RFC 3339 UTC, contoh 2026-11-01T03:00:00Z; tampilan zona Asia/Jakarta (08.00 WIB \= 01.00 UTC); nominal decimal(18,2); null berarti belum diisi atau tidak berlaku. | Usulan Slide 2; sejalan dengan konvensi F-1 dan D-2 (ISO 8601 UTC, tampil WIB). Tidak ada perbedaan. |
| Status proses | Faktur: NORMAL, REPLACEMENT, CANCELLED (Q-07). NORMAL menjadi CANCELLED saat dibatalkan; faktur pengganti berstatus REPLACEMENT dan menunjuk faktur asal, yang menjadi non-aktif/terganti. Pembayaran: INCOMPLETE menjadi CONFIRMED bila NTPN dan bukti pembayaran lengkap (Q-10). Status pembayaran per masa pajak: NOT\_RECORDED, INCOMPLETE, CONFIRMED. Aksi riwayat: CREATE, UPDATE, DELETE, STATUS\_CHANGE. Label UI berbahasa Indonesia (Normal, Pengganti, Dibatalkan; Draft/Belum Konfirmasi, Terkonfirmasi). | Pemilik proses: E-1 (Slide 2). Usulan, belum ditinjau konsumen. Terbuka: F-1 memakai status huruf kecil Indonesia, D-2 huruf besar. Q-21 menentukan aksi log (hapus atau batal). |
| Autentikasi | Bearer token diterbitkan F-1 saat login; dikirim lewat header Authorization: Bearer \<token\>; layanan memeriksa tanda tangan, iss, aud, dan exp. Peran yang boleh mengakses: Admin, CEO, COO (hak sama untuk sementara, BL-09; per aksi menunggu Q-19); peran lain 403, token tidak ada atau tidak sah 401\. Konsumen layanan (E-2) memakai token layanan atau pengguna dari F-1. | Slide 2 (autentikasi bersama). Terbuka, pemilik F-1: satu metode, pemilik kunci, masa token, perilaku logout, izin token layanan untuk konsumen; paling lambat Pertemuan 4\. |

# **Inventaris operasi API**

Daftarkan operasi yang kelompok Anda terbitkan untuk fitur minimum. Tulis ID operasi yang stabil. Jika suatu operasi hanya untuk UI layanan sendiri, tandai “internal”. Tambah baris seperlunya.

| ID | Metode dan path | Tujuan / konsumen | Hak akses | Status |
| :---- | :---- | :---- | :---- | :---- |
| API-KE01-01 | POST /api/v1/tax-invoices/extractions | Internal (UI-KE01-02); pratinjau hasil ekstraksi PDF e-Faktur untuk invoice D-2 tanpa menyimpan (FTR-KE01-01) | Admin, CEO, COO | Draf; di openapi.yaml |
| API-KE01-02 | POST /api/v1/tax-invoices/outgoing | Internal (UI-KE01-02, UI-KE01-03); simpan faktur keluaran atau faktur pengganti (FTR-KE01-01, FTR-KE01-03) | Admin, CEO, COO | Draf; di openapi.yaml |
| API-KE01-03 | GET /api/v1/tax-invoices | Internal (UI-KE01-01); cari dan filter faktur: NSFP, proyek, klien, masa pajak, status (FTR-KE01-02) | Admin, CEO, COO | Draf; di openapi.yaml |
| API-KE01-04 | GET /api/v1/tax-invoices/{taxInvoiceId} | Internal (UI-KE01-03); detail faktur, item, dan tautan faktur asal/pengganti (FTR-KE01-02) | Admin, CEO, COO | Draf; di openapi.yaml |
| API-KE01-05 | PATCH /api/v1/tax-invoices/{taxInvoiceId} | Internal (UI-KE01-03); koreksi data atau pembatalan faktur dengan riwayat (FTR-KE01-03) | Admin, CEO, COO | Draf; di openapi.yaml |
| API-KE01-06 | GET /api/v1/tax-invoices/{taxInvoiceId}/history | Internal (UI-KE01-03); riwayat perubahan faktur (FTR-KE01-03) | Admin, CEO, COO | Draf; di openapi.yaml |
| API-KE01-07 | GET /api/v1/tax-recaps/{taxPeriod} | Internal (UI-KE01-04); rekap faktur aktif, daftar faktur, dan pembayaran per masa pajak (FTR-KE01-04) | Admin, CEO, COO | Draf; di openapi.yaml |
| API-KE01-08 | POST /api/v1/tax-payments | Internal (UI-KE01-05); catat jumlah setor, billing, NTPN, e-Billing, dan bukti pembayaran (FTR-KE01-05) | Admin, CEO, COO | Draf; di openapi.yaml |
| API-KE01-09 | GET /api/v1/tax-recaps/{taxPeriod}/export?format=xlsx\|pdf | Internal (UI-KE01-06); ekspor rekap ke Excel atau PDF (FTR-KE01-06) | Admin, CEO, COO | Draf; di openapi.yaml |
| API-KE01-10 | GET /api/v1/tax/summary?taxPeriod=YYYY-MM\&projectId={opsional} | Konsumen: E-2 (arus kas dan dasbor keuangan) dan modul ERP berwenang; ringkasan pajak tanpa akses basis data langsung (FTR-KE01-07) | Token F-1 valid; konsumen berwenang (izin menunggu Q-22) | Draf; di openapi.yaml |
| API-KE01-11 | PATCH /api/v1/tax-payments/{taxPaymentId} | Internal (UI-KE01-05); lengkapi pembayaran Draft menjadi Terkonfirmasi bila NTPN dan bukti ada (FTR-KE01-05) | Admin, CEO, COO | Draf; di openapi.yaml |

# **Rincian satu operasi**

**ID operasi, fitur, dan sumber kebutuhan:** API-KE01-01 / FTR-KE01-01 / Backlog BL-01; Peta Aktor dan Proses E-1 (Langkah 2–3); jawaban mitra Q-02 dan Q-04

**Pemilik API dan konsumen:** Kelas E Kelompok 1 (E-1) / antarmuka web E-1 sendiri (UI-KE01-02; internal, belum ada konsumen kelompok lain). Pemilik tugas / reviewer: Raden / Aidil (Daftar Kontrak API).

**Metode, path, dan tujuan:** POST /api/v1/tax-invoices/extractions (multipart/form-data) — hasil ekstraksi PDF e-Faktur untuk invoice D-2 yang dipilih ditampilkan sebagai pratinjau sebelum faktur disimpan; tidak menyimpan data

**Autentikasi dan otorisasi:** Bearer token F-1 (Authorization: Bearer \<token\>; tanda tangan, iss, aud, exp diperiksa). Peran: Admin, CEO, COO (hak sama untuk sementara, BL-09; per aksi menunggu Q-19); peran lain 403, token tidak sah 401\.

| Masukan | Lokasi / tipe / wajib | Aturan dan contoh fiktif |
| :---- | :---- | :---- |
| Authorization | header / string / ya | Bearer \<token\> dari login F-1 (tanda tangan, iss, aud, exp diperiksa). Tanpa token atau token tidak sah: 401\. |
| invoiceId | body (multipart/form-data) / string / ya | invoiceId D-2 yang belum memiliki faktur aktif (Q-04), dikirim sebagai field teks; contoh inv-demo-001. |
| eFakturFile | body (multipart/form-data) / file / ya | Berkas PDF e-Faktur yang dibuat di luar sistem (multipart/form-data); batas ukuran ditetapkan saat implementasi. |

| Respons | Skema / field penting | Contoh dan dampak bagi konsumen |
| :---- | :---- | :---- |
| 200 | ExtractionResult: invoiceId, taxInvoiceNumber (kode dan NSFP), taxInvoiceDate, taxPeriod, dpp, ppn, ppnbm (string decimal(18,2), boleh null), items (array of ItemFaktur: itemCode, itemName, saleReplacementAdvanceTermAmount, discountAmount, receivedAdvanceAmount). Data mengikuti daftar ekstraksi Q-02. | examples/api-ke01-01-success.json; Dipakai UI-KE01-02 untuk memeriksa hasil ekstraksi sebelum menyimpan lewat API-KE01-02. |
| 400 / 401 / 403 / 404 / 409 | Error {code, message} sesuai Slide 8\.  400 INVALID\_FILE: berkas bukan PDF;  400 EXTRACTION\_FAILED: struktur PDF tidak sesuai standar sehingga ekstraksi gagal (tidak dibuat catatan faktur parsial);  401 UNAUTHORIZED: token tidak ada atau tidak sah;  403 FORBIDDEN: peran bukan Admin, CEO, atau COO; 404 INVOICE\_NOT\_FOUND: invoiceId tidak dikenal D-2;  409 INVOICE\_ALREADY\_HAS\_ACTIVE\_TAX\_INVOICE: invoice sudah memiliki faktur aktif (1 invoice : 1 faktur, Q-04);  409 DUPLICATE\_NSFP: NSFP pada PDF sudah terdaftar; 409 | examples/api-ke01-01-error.json (400 EXTRACTION\_FAILED); contoh lain ada di openapi.yaml. UI-KE01-02 menampilkan pesan "PDF e-Faktur tidak dapat diproses" dan meminta unggah ulang (02); data lama tidak berubah. |

**Aturan paging/filter/urut (jika perlu):** ada paging, filter, atau urut: satu hasil ekstraksi per permintaan.

**Idempotensi atau pengulangan request (jika relevan):** Tidak menyimpan data sehingga aman diulang; PDF yang sama menghasilkan hasil ekstraksi yang sama.

**ID operasi, fitur, dan sumber kebutuhan:** API-KE01-02 / FTR-KE01-01, FTR-KE01-03 / Backlog BL-01, BL-02; Peta Aktor dan Proses E-1 (Langkah 2–5); jawaban mitra Q-02, Q-04, Q-07

**Pemilik API dan konsumen:** Kelas E Kelompok 1 (E-1) / antarmuka web E-1 sendiri (UI-KE01-02, UI-KE01-03; internal, belum ada konsumen kelompok lain). Pemilik tugas / reviewer: Raden / Aidil (Daftar Kontrak API).

**Metode, path, dan tujuan:** POST /api/v1/tax-invoices/outgoing (multipart/form-data) — Faktur Pajak Keluaran tersimpan dan tertaut ke invoice D-2 dari PDF e-Faktur, atau faktur pengganti yang wajib menunjuk faktur asalnya

**Autentikasi dan otorisasi:** Bearer token F-1 (Authorization: Bearer \<token\>; tanda tangan, iss, aud, exp diperiksa). Peran: Admin, CEO, COO (hak sama untuk sementara, BL-09; per aksi menunggu Q-19); peran lain 403, token tidak sah 401\.

| Masukan | Lokasi / tipe / wajib | Aturan dan contoh fiktif |
| :---- | :---- | :---- |
| Authorization | header / string / ya | Bearer \<token\> dari login F-1 (tanda tangan, iss, aud, exp diperiksa). Tanpa token atau token tidak sah: 401\. |
| invoiceId | body (multipart/form-data) / string / ya | invoiceId D-2 (contoh inv-demo-001), dikirim sebagai field teks; untuk faktur pengganti sama dengan invoiceId faktur asal. |
| eFakturFile | body (multipart/form-data) / file / ya | PDF e-Faktur yang sama dengan pratinjau API-KE01-01 (multipart/form-data). |
| replacesTaxInvoiceId | body (multipart/form-data) / string UUID v7 / tidak | Hanya untuk faktur pengganti: ID faktur asal (contoh 01a18abf-fb80-72f6-bb81-c9d0a347e5b2), yang lalu menjadi non-aktif/terganti. Bila diisi, status faktur baru REPLACEMENT. |

| Respons | Skema / field penting | Contoh dan dampak bagi konsumen |
| :---- | :---- | :---- |
| 200 | TaxInvoiceCreated: taxInvoiceId (UUID v7), invoiceId, status (NORMAL, atau REPLACEMENT bila replacesTaxInvoiceId diisi), replacesTaxInvoiceId (null bila bukan pengganti), taxInvoiceNumber, taxInvoiceDate, taxPeriod, dpp, ppn, ppnbm (boleh null), items (array of ItemFaktur: itemCode, itemName, saleReplacementAdvanceTermAmount, discountAmount, receivedAdvanceAmount), createdByAkunId, createdAt. Jejak CREATE dicatat di ENT-KE01-05. | examples/api-ke01-02-success.json; Dipakai UI-KE01-02 untuk membuka UI-KE01-03 (detail) setelah simpan; E-1 tidak mengubah nilai invoice D-2. |
| 400 / 401 / 403 / 404 / 409 | Error {code, message} sesuai Slide 8\. 400 INVALID\_FILE: berkas bukan PDF; 400  EXTRACTION\_FAILED: struktur PDF tidak sesuai standar sehingga ekstraksi gagal (tidak dibuat catatan faktur parsial); 400  REPLACEMENT\_INVOICE\_MISMATCH: invoiceId faktur pengganti berbeda dari faktur asal; 401  UNAUTHORIZED: token tidak ada atau tidak sah; 403  FORBIDDEN: peran bukan Admin, CEO, atau COO; 404  INVOICE\_NOT\_FOUND: invoiceId tidak dikenal D-2; 404  TAX\_INVOICE\_NOT\_FOUND: replacesTaxInvoiceId tidak dikenal; 409  INVOICE\_ALREADY\_HAS\_ACTIVE\_TAX\_INVOICE: invoice sudah memiliki faktur aktif (bukan faktur pengganti); 409  DUPLICATE\_NSFP: NSFP pada PDF sudah terdaftar. | examples/api-ke01-02-error.json (409 INVOICE\_ALREADY\_HAS\_ACTIVE\_TAX\_INVOICE); contoh lain ada di openapi.yaml. UI-KE01-02 menampilkan "Invoice ini sudah memiliki faktur aktif" dan mengarahkan ke faktur yang ada atau Koreksi/Catat Faktur Pengganti (02); data lama tidak berubah. |

**Aturan paging/filter/urut (jika perlu):** Tidak ada paging, filter, atau urut.

**Idempotensi atau pengulangan request (jika relevan):** Permintaan yang diulang tidak membuat faktur ganda: NSFP unik dan relasi 1 invoice : 1 faktur aktif menghasilkan 409 (Q-04, FTR-KE01-01). Kunci idempotensi khusus belum dipakai pada versi awal.

**ID operasi, fitur, dan sumber kebutuhan:** API-KE01-03 / FTR-KE01-02 / Backlog BL-04; Peta Aktor dan Proses E-1 (Langkah 6); jawaban mitra Q-16

**Pemilik API dan konsumen:** Kelas E Kelompok 1 (E-1) / antarmuka web E-1 sendiri (UI-KE01-01; internal, belum ada konsumen kelompok lain). Pemilik tugas / reviewer: Candra / Ismail (Daftar Kontrak API).

**Metode, path, dan tujuan:** GET /api/v1/tax-invoices — daftar faktur dicari dan difilter berdasarkan nomor faktur/NSFP, proyek, klien, masa pajak, dan status

**Autentikasi dan otorisasi:** Bearer token F-1 (Authorization: Bearer \<token\>; tanda tangan, iss, aud, exp diperiksa). Peran: Admin, CEO, COO (hak sama untuk sementara, BL-09; per aksi menunggu Q-19); peran lain 403, token tidak sah 401\.

| Masukan | Lokasi / tipe / wajib | Aturan dan contoh fiktif |
| :---- | :---- | :---- |
| Authorization | header / string / ya | Bearer \<token\> dari login F-1 (tanda tangan, iss, aud, exp diperiksa). Tanpa token atau token tidak sah: 401\. |
| taxInvoiceNumber | query / string / tidak | Nomor faktur/NSFP; contoh 010.000-26.12345678. |
| project | query / string / tidak | ID atau nama proyek (referensi dari invoice D-2); contoh prj-demo-001. |
| client | query / string / tidak | ID atau nama klien (referensi dari invoice D-2). |
| taxPeriod | query / string YYYY-MM / tidak | Masa pajak; contoh 2026-11. |
| status | query / enum / tidak | NORMAL, REPLACEMENT, atau CANCELLED (label UI Normal, Pengganti, Dibatalkan). |
| page | query / integer / tidak | Halaman hasil, mulai 1 (default 1). |
| pageSize | query / integer / tidak | Ukuran halaman; default 20, maksimum 100 (usulan, 04 menyerahkannya ke OpenAPI). |

| Respons | Skema / field penting | Contoh dan dampak bagi konsumen |
| :---- | :---- | :---- |
| 200 | TaxInvoiceList: items (array of TaxInvoiceSummary: taxInvoiceId, taxInvoiceNumber, taxInvoiceDate, invoiceId, projectId, clientId (boleh null), taxPeriod, dpp, ppn, status, replacedByTaxInvoiceId (boleh null; penanda Terganti)), pagination (page, pageSize, totalItems). | examples/api-ke01-03-success.json; Dipakai UI-KE01-01 untuk tabel hasil pencarian; items kosong menampilkan "Data tidak ditemukan" (02). |
| 400 / 401 / 403 | Error {code, message} sesuai Slide 8\. 400  INVALID\_FILTER: taxPeriod bukan YYYY-MM atau status di luar enum; 401  UNAUTHORIZED: token tidak ada atau tidak sah; 403  FORBIDDEN: peran bukan Admin, CEO, atau COO. Tidak ada 404 pada operasi ini. | examples/api-ke01-03-error.json (400 INVALID\_FILTER); contoh lain ada di openapi.yaml. UI-KE01-01 menandai filter yang salah (02: input tidak valid) tanpa mengubah hasil sebelumnya. |

**Aturan paging/filter/urut (jika perlu):** Filter opsional boleh dipakai sendiri atau digabung (02); tanpa filter semua faktur yang dapat diakses. page default 1, pageSize default 20 maksimum 100\.

**Idempotensi atau pengulangan request (jika relevan):** GET hanya membaca sehingga aman diulang.

**ID operasi, fitur, dan sumber kebutuhan:** API-KE01-04 / FTR-KE01-02 / Backlog BL-04; Peta Aktor dan Proses E-1 (Langkah 6); jawaban mitra Q-03, Q-07, Q-16

**Pemilik API dan konsumen:** Kelas E Kelompok 1 (E-1) / antarmuka web E-1 sendiri (UI-KE01-03; internal, belum ada konsumen kelompok lain). Pemilik tugas / reviewer: Candra / Ismail (Daftar Kontrak API).

**Metode, path, dan tujuan:** GET /api/v1/tax-invoices/{taxInvoiceId} — detail satu faktur beserta item, status, dan tautan faktur asal/pengganti ditampilkan, termasuk detail yang dibuka dari rekap

**Autentikasi dan otorisasi:** Bearer token F-1 (Authorization: Bearer \<token\>; tanda tangan, iss, aud, exp diperiksa). Peran: Admin, CEO, COO (hak sama untuk sementara, BL-09; per aksi menunggu Q-19); peran lain 403, token tidak sah 401\.

| Masukan | Lokasi / tipe / wajib | Aturan dan contoh fiktif |
| :---- | :---- | :---- |
| Authorization | header / string / ya | Bearer \<token\> dari login F-1 (tanda tangan, iss, aud, exp diperiksa). Tanpa token atau token tidak sah: 401\. |
| taxInvoiceId | path / string UUID v7 / ya | ID faktur; contoh 01a1950c-b380-73a9-91c4-7e20d5b86f14. |

| Respons | Skema / field penting | Contoh dan dampak bagi konsumen |
| :---- | :---- | :---- |
| 200 | TaxInvoiceDetail: taxInvoice (FakturPajak: taxInvoiceId, invoiceId, projectId, clientId, taxInvoiceNumber, taxInvoiceDate, taxPeriod, dpp, ppn, ppnbm, status, pdfUri, createdByAkunId, createdAt, updatedAt), items (array of ItemFaktur: itemCode, itemName, saleReplacementAdvanceTermAmount, discountAmount, receivedAdvanceAmount), replacesTaxInvoiceId (faktur asal; boleh null), replacedByTaxInvoiceId (faktur pengganti; boleh null). | examples/api-ke01-04-success.json; Dipakai UI-KE01-03 untuk identitas, nilai, item, status, dan tautan faktur asal/pengganti. |
| 401 / 403 / 404 | Error {code, message} sesuai Slide 8\. 401  UNAUTHORIZED: token tidak ada atau tidak sah; 403  FORBIDDEN: peran bukan Admin, CEO, atau COO; 404  TAX\_INVOICE\_NOT\_FOUND: taxInvoiceId tidak dikenal. | examples/api-ke01-04-error.json (404 TAX\_INVOICE\_NOT\_FOUND); contoh lain ada di openapi.yaml. UI-KE01-03 menampilkan pesan faktur tidak ditemukan dan kembali ke daftar. |

**Aturan paging/filter/urut (jika perlu):** Tidak ada paging, filter, atau urut: satu faktur per permintaan.

**Idempotensi atau pengulangan request (jika relevan):** GET hanya membaca sehingga aman diulang.

**ID operasi, fitur, dan sumber kebutuhan:** API-KE01-05 / FTR-KE01-03 / Backlog BL-02, BL-03; Peta Aktor dan Proses E-1 (Langkah 4–5); jawaban mitra Q-05, Q-06, Q-07

**Pemilik API dan konsumen:** Kelas E Kelompok 1 (E-1) / antarmuka web E-1 sendiri (UI-KE01-03; internal, belum ada konsumen kelompok lain). Pemilik tugas / reviewer: Aidil / Raihan (Daftar Kontrak API).

**Metode, path, dan tujuan:** PATCH /api/v1/tax-invoices/{taxInvoiceId} — data faktur hasil ekstraksi dikoreksi atau faktur dibatalkan (status CANCELLED) tanpa menghilangkan riwayat lama

**Autentikasi dan otorisasi:** Bearer token F-1 (Authorization: Bearer \<token\>; tanda tangan, iss, aud, exp diperiksa). Peran: Admin, CEO, COO (hak sama untuk sementara, BL-09; per aksi menunggu Q-19); peran lain 403, token tidak sah 401\.

| Masukan | Lokasi / tipe / wajib | Aturan dan contoh fiktif |
| :---- | :---- | :---- |
| Authorization | header / string / ya | Bearer \<token\> dari login F-1 (tanda tangan, iss, aud, exp diperiksa). Tanpa token atau token tidak sah: 401\. |
| taxInvoiceId | path / string UUID v7 / ya | ID faktur; contoh 01a1950c-b380-73a9-91c4-7e20d5b86f14. |
| changes | body (JSON) / object / ya | Field yang boleh dikoreksi: taxInvoiceNumber, taxInvoiceDate, taxPeriod, dpp, ppn, ppnbm, items; atau status CANCELLED untuk pembatalan. invoiceId dan nilai invoice D-2 tidak dapat diubah. |
| note | body (JSON) / string / tidak | Alasan koreksi atau pembatalan; disimpan sebagai note di ENT-KE01-05. |

| Respons | Skema / field penting | Contoh dan dampak bagi konsumen |
| :---- | :---- | :---- |
| 200 | TaxInvoiceUpdated: taxInvoice (FakturPajak versi terbaru, field seperti API-KE01-04), auditId (UUID v7; jejak UPDATE untuk koreksi atau STATUS\_CHANGE untuk pembatalan, berisi beforeSnapshot dan afterSnapshot). | examples/api-ke01-05-success.json; Dipakai UI-KE01-03 untuk menampilkan versi terbaru dan menambah baris riwayat; nilai lama tetap tercatat (Q-05). |
| 400 / 401 / 403 / 404 / 409 | Error {code, message} sesuai Slide 8\. 400  INVALID\_CHANGE: field di luar yang diizinkan atau nilai tidak valid; 401  UNAUTHORIZED: token tidak ada atau tidak sah; 403  FORBIDDEN: peran bukan Admin, CEO, atau COO; 404  TAX\_INVOICE\_NOT\_FOUND: taxInvoiceId tidak dikenal; 409  TAX\_INVOICE\_ALREADY\_CANCELLED: faktur sudah Dibatalkan sehingga tidak dapat diubah lagi; 409  DUPLICATE\_NSFP: taxInvoiceNumber hasil koreksi sudah terdaftar pada faktur lain. | examples/api-ke01-05-error.json (409 TAX\_INVOICE\_ALREADY\_CANCELLED); contoh lain ada di openapi.yaml. UI-KE01-03 menolak aksi, menjelaskan konflik, dan tidak mengubah data (02: konflik data). |

**Aturan paging/filter/urut (jika perlu):** Tidak ada paging, filter, atau urut.

**Idempotensi atau pengulangan request (jika relevan):** Setiap permintaan berhasil menambah satu baris riwayat (ENT-KE01-05); pembatalan faktur yang sudah Dibatalkan ditolak 409 sehingga tidak ganda.

**ID operasi, fitur, dan sumber kebutuhan:** API-KE01-06 / FTR-KE01-03 / Backlog BL-02, BL-03; Peta Aktor dan Proses E-1 (Langkah 4–5); jawaban mitra Q-05, Q-06, Q-07

**Pemilik API dan konsumen:** Kelas E Kelompok 1 (E-1) / antarmuka web E-1 sendiri (UI-KE01-03; internal, belum ada konsumen kelompok lain). Pemilik tugas / reviewer: Aidil / Raihan (Daftar Kontrak API).

**Metode, path, dan tujuan:** GET /api/v1/tax-invoices/{taxInvoiceId}/history — riwayat perubahan faktur ditampilkan secara kronologis (waktu, pengguna, aksi, nilai sebelum dan sesudah)

**Autentikasi dan otorisasi:** Bearer token F-1 (Authorization: Bearer \<token\>; tanda tangan, iss, aud, exp diperiksa). Peran: Admin, CEO, COO (hak sama untuk sementara, BL-09; per aksi menunggu Q-19); peran lain 403, token tidak sah 401\.

| Masukan | Lokasi / tipe / wajib | Aturan dan contoh fiktif |
| :---- | :---- | :---- |
| Authorization | header / string / ya | Bearer \<token\> dari login F-1 (tanda tangan, iss, aud, exp diperiksa). Tanpa token atau token tidak sah: 401\. |
| taxInvoiceId | path / string UUID v7 / ya | ID faktur; contoh 01a1950c-b380-73a9-91c4-7e20d5b86f14. |

| Respons | Skema / field penting | Contoh dan dampak bagi konsumen |
| :---- | :---- | :---- |
| 200 | TaxInvoiceHistory: history (array of HistoryEntry: auditId, action (CREATE, UPDATE, DELETE, STATUS\_CHANGE), actorAkunId, changedAt, beforeSnapshot (object, null pada CREATE), afterSnapshot (object, null pada DELETE), note (boleh null)), urut kronologis. | examples/api-ke01-06-success.json; Dipakai tab riwayat UI-KE01-03; riwayat tidak dapat diubah atau ditimpa lewat API (append-only). |
| 401 / 403 / 404 | Error {code, message} sesuai Slide 8\. 401  UNAUTHORIZED: token tidak ada atau tidak sah; 403  FORBIDDEN: peran bukan Admin, CEO, atau COO; 404 TAX\_INVOICE\_NOT\_FOUND: taxInvoiceId tidak dikenal. | examples/api-ke01-06-error.json (404 TAX\_INVOICE\_NOT\_FOUND); contoh lain ada di openapi.yaml. UI-KE01-03 menampilkan pesan faktur tidak ditemukan. |

**Aturan paging/filter/urut (jika perlu):** Tidak ada paging atau filter pada versi awal; urut kronologis (lama ke baru).

**Idempotensi atau pengulangan request (jika relevan):** GET hanya membaca sehingga aman diulang.

**ID operasi, fitur, dan sumber kebutuhan:** API-KE01-07 / FTR-KE01-04 / Backlog BL-05; Peta Aktor dan Proses E-1 (Langkah 7); jawaban mitra Q-03, Q-12, Q-13

**Pemilik API dan konsumen:** Kelas E Kelompok 1 (E-1) / antarmuka web E-1 sendiri (UI-KE01-04; internal, belum ada konsumen kelompok lain). Pemilik tugas / reviewer: Ismail / Raden (Daftar Kontrak API).

**Metode, path, dan tujuan:** GET /api/v1/tax-recaps/{taxPeriod} — rekap per masa pajak bulanan ditampilkan: ringkasan faktur aktif, daftar faktur periode, dan pembayaran

**Autentikasi dan otorisasi:** Bearer token F-1 (Authorization: Bearer \<token\>; tanda tangan, iss, aud, exp diperiksa). Peran: Admin, CEO, COO (hak sama untuk sementara, BL-09; per aksi menunggu Q-19); peran lain 403, token tidak sah 401\.

| Masukan | Lokasi / tipe / wajib | Aturan dan contoh fiktif |
| :---- | :---- | :---- |
| Authorization | header / string / ya | Bearer \<token\> dari login F-1 (tanda tangan, iss, aud, exp diperiksa). Tanpa token atau token tidak sah: 401\. |
| taxPeriod | path / string YYYY-MM / ya | Masa pajak satu bulan (Q-12); contoh 2026-11. |

| Respons | Skema / field penting | Contoh dan dampak bagi konsumen |
| :---- | :---- | :---- |
| 200 | TaxRecap: recap (RekapPajakBulanan: taxPeriod, invoiceCount, totalDpp, totalPpn, totalPpnbm (boleh null), amountPaid, paymentDifference, paymentStatus, computedAt), invoices (array of RecapInvoice: taxInvoiceId, taxInvoiceNumber, invoiceId, projectId, clientId, status, dpp, ppn, ppnbm, isCounted), payments (array of RecapPayment: taxPaymentId, amountPaid, billingId, ntpn, status, createdAt). Total hanya dari faktur aktif (Q-13). | examples/api-ke01-07-success.json; Dipakai UI-KE01-04 (kartu ringkasan, daftar faktur, status pembayaran); faktur Dibatalkan dan asal yang sudah diganti tetap terlihat dengan isCounted \= false. |
| 400 / 401 / 403 | Error {code, message} sesuai Slide 8\. 400  INVALID\_TAX\_PERIOD: taxPeriod bukan YYYY-MM; 401 UNAUTHORIZED: token tidak ada atau tidak sah; 403  FORBIDDEN: peran bukan Admin, CEO, atau COO. Tidak ada 404 pada operasi ini. | examples/api-ke01-07-error.json (400 INVALID\_TAX\_PERIOD); contoh lain ada di openapi.yaml. UI-KE01-04 meminta pengguna memilih masa pajak yang valid. |

**Aturan paging/filter/urut (jika perlu):** Tidak ada paging atau filter pada versi awal. Masa pajak tanpa faktur.

**Idempotensi atau pengulangan request (jika relevan):** GET hanya membaca sehingga aman diulang; rekap dihitung otomatis dari faktur dan pembayaran, tidak dapat diedit manual.

**ID operasi, fitur, dan sumber kebutuhan:** API-KE01-08 / FTR-KE01-05 / Backlog BL-06; Peta Aktor dan Proses E-1 (Langkah 8); jawaban mitra Q-02, Q-09, Q-10

**Pemilik API dan konsumen:** Kelas E Kelompok 1 (E-1) / antarmuka web E-1 sendiri (UI-KE01-05; internal, belum ada konsumen kelompok lain). Pemilik tugas / reviewer: Raihan / Candra (Daftar Kontrak API).

**Metode, path, dan tujuan:** POST /api/v1/tax-payments (multipart/form-data) — pembayaran dan pelaporan pajak untuk masa pajak yang dibuka dari rekap tercatat: jumlah setor, masa dan tahun pajak, kode billing, NTPN, e-Billing, dan bukti pembayaran

**Autentikasi dan otorisasi:** Bearer token F-1 (Authorization: Bearer \<token\>; tanda tangan, iss, aud, exp diperiksa). Peran: Admin, CEO, COO (hak sama untuk sementara, BL-09; per aksi menunggu Q-19); peran lain 403, token tidak sah 401\.

| Masukan | Lokasi / tipe / wajib | Aturan dan contoh fiktif |
| :---- | :---- | :---- |
| Authorization | header / string / ya | Bearer \<token\> dari login F-1 (tanda tangan, iss, aud, exp diperiksa). Tanpa token atau token tidak sah: 401\. |
| taxPeriod | body (multipart/form-data) / string YYYY-MM / ya | Masa pajak dari rekap yang dibuka; contoh 2026-11. |
| taxYear | body (multipart/form-data) / integer / ya | Tahun pajak (Q-02), terisi dari masa pajak; contoh 2026\. |
| amountPaid | body (multipart/form-data) / string decimal(18,2) / ya | Jumlah setor; tidak boleh negatif; contoh 11000000.00. |
| billingId | body (multipart/form-data) / string / ya | ID/kode billing (Q-02, Q-09); contoh BILL-202611-001. |
| ntpn | body (multipart/form-data) / string / tidak | Tidak wajib pada pencatatan awal (dicatat sebagai Draft/INCOMPLETE); dilengkapi lewat API-KE01-11. Wajib bersama bukti pembayaran agar CONFIRMED (Q-10); contoh NTPN-ABC123. |
| eBillingFile | body (multipart/form-data) / file / ya | Berkas PDF e-Billing (multipart/form-data). |
| paymentProofFile | body (multipart/form-data) / file / tidak | Berkas PDF bukti pembayaran (multipart/form-data); tidak wajib pada pencatatan awal (Draft/INCOMPLETE), dilengkapi lewat API-KE01-11. Wajib bersama NTPN agar CONFIRMED (Q-10). |

| Respons | Skema / field penting | Contoh dan dampak bagi konsumen |
| :---- | :---- | :---- |
| 200 | TaxPaymentCreated: taxPaymentId (UUID v7), status (INCOMPLETE \= Draft/Belum Konfirmasi bila NTPN atau bukti belum ada; CONFIRMED \= Terkonfirmasi hanya bila NTPN dan bukti pembayaran lengkap, Q-10), taxPeriod, paymentDifference (string decimal(18,2); amountPaid dikurangi totalPpn rekap masa pajak). | examples/api-ke01-08-success.json; Dipakai UI-KE01-05 untuk kembali ke UI-KE01-04 dan menampilkan status (Draft/Belum Konfirmasi pada contoh karena NTPN dan bukti belum dikirim) serta selisih; bila jumlah setor berbeda dari total PPN, data tetap tersimpan dan selisihnya dikembalikan (FTR-KE01-05). |
| 400 / 401 / 403 / 404 | Error {code, message} sesuai Slide 8\. 400  INVALID\_PAYMENT: field wajib kosong, angka negatif, atau lampiran bukan PDF; 401  UNAUTHORIZED: token tidak ada atau tidak sah; 403  FORBIDDEN: peran bukan Admin, CEO, atau COO; 404 TAX\_RECAP\_NOT\_FOUND: masa pajak belum memiliki rekap. | examples/api-ke01-08-error.json (404 TAX\_RECAP\_NOT\_FOUND); contoh lain ada di openapi.yaml. UI-KE01-05 menampilkan pesan dan tetap berada pada form; input yang sudah diisi dipertahankan (02). |

**Aturan paging/filter/urut (jika perlu):** Tidak ada paging, filter, atau urut.

**Idempotensi atau pengulangan request (jika relevan):** Aturan duplikasi pembayaran belum disepakati (Daftar Kontrak API: 409 hanya bila aturan duplikasi disepakati); satu rekap boleh memiliki lebih dari satu catatan pembayaran (Skema Data Awal). Permintaan yang diulang dapat membuat catatan ganda sampai aturan ditetapkan.

**ID operasi, fitur, dan sumber kebutuhan:** API-KE01-09 / FTR-KE01-06 / Backlog BL-07; Peta Aktor dan Proses E-1 (Langkah 9); jawaban mitra Q-15, Q-17

**Pemilik API dan konsumen:** Kelas E Kelompok 1 (E-1) / antarmuka web E-1 sendiri (UI-KE01-06; internal, belum ada konsumen kelompok lain). Pemilik tugas / reviewer: Aidil / Raden (Daftar Kontrak API).

**Metode, path, dan tujuan:** GET /api/v1/tax-recaps/{taxPeriod}/export?format=xlsx\|pdf — file rekap masa pajak dihasilkan dalam format Excel atau PDF; susunan kolom, isi, dan total identik dengan rekap di layar

**Autentikasi dan otorisasi:** Bearer token F-1 (Authorization: Bearer \<token\>; tanda tangan, iss, aud, exp diperiksa). Peran: Admin, CEO, COO (hak sama untuk sementara, BL-09; per aksi menunggu Q-19); peran lain 403, token tidak sah 401\.

| Masukan | Lokasi / tipe / wajib | Aturan dan contoh fiktif |
| :---- | :---- | :---- |
| Authorization | header / string / ya | Bearer \<token\> dari login F-1 (tanda tangan, iss, aud, exp diperiksa). Tanpa token atau token tidak sah: 401\. |
| taxPeriod | path / string YYYY-MM / ya | Masa pajak yang sedang dilihat; contoh 2026-11. |
| format | query / enum xlsx / pdf / ya | Hanya xlsx atau pdf (Q-15); CSV dan format lain ditolak 400\. |

| Respons | Skema / field penting | Contoh dan dampak bagi konsumen |
| :---- | :---- | :---- |
| 200 | Berkas biner: .xlsx (Content-Type application/vnd.openxmlformats-officedocument.spreadsheetml.sheet) atau .pdf (application/pdf) berisi ringkasan, daftar faktur dengan status, dan status pembayaran masa pajak; Content-Disposition attachment. | Tidak ada contoh JSON (respons biner). Dipakai UI-KE01-06 untuk mengunduh file; angka sama dengan API-KE01-07 dan API-KE01-10. |
| 400 / 401 / 403 | Error {code, message} sesuai Slide 8\. 400  INVALID\_FORMAT: format selain xlsx atau pdf, atau taxPeriod tidak valid; 401  UNAUTHORIZED: token tidak ada atau tidak sah; 403  FORBIDDEN: peran bukan Admin, CEO, atau COO. Tidak ada 404 pada operasi ini. | examples/api-ke01-09-error.json (400 INVALID\_FORMAT); contoh lain ada di openapi.yaml. UI-KE01-06 menampilkan pesan gagal dan tidak ada file yang dihasilkan (02). |

**Aturan paging/filter/urut (jika perlu):** Tidak ada paging atau filter; satu berkas per masa pajak dan format.

**Idempotensi atau pengulangan request (jika relevan):** GET hanya membaca sehingga aman diulang; isi berkas mengikuti rekap saat diminta.

**ID operasi, fitur, dan sumber kebutuhan:** API-KE01-10 / FTR-KE01-07 / Backlog BL-08; Peta Aktor dan Proses E-1 (Langkah 10); hasil minimum E-1 pada Pembagian Pekerjaan (API ringkasan pajak); jawaban mitra Q-22

**Pemilik API dan konsumen:** Kelas E Kelompok 1 (E-1) / Kelas E Kelompok 2 (E-2, arus kas dan dasbor keuangan manajemen) dan modul ERP berwenang lainnya. Pemilik tugas / reviewer: Candra / Raihan (Daftar Kontrak API).

**Metode, path, dan tujuan:** GET /api/v1/tax/summary?taxPeriod=YYYY-MM\&projectId={opsional} — ringkasan pajak (jumlah faktur aktif, total DPP, PPN, PPnBM, dan status pembayaran) per masa pajak untuk modul ERP lain, termasuk E-2 (arus kas dan dasbor keuangan)

**Autentikasi dan otorisasi:** Bearer token F-1 (Authorization: Bearer \<token\> layanan atau pengguna; tanda tangan, iss, aud, exp diperiksa). Peran: Admin, CEO, COO (hak sama untuk sementara, BL-09; per aksi menunggu Q-19) dan konsumen hilir berwenang termasuk E-2 (izin konsumen menunggu F-1 dan Q-22); 401 tanpa token sah, 403 tanpa izin.

| Masukan | Lokasi / tipe / wajib | Aturan dan contoh fiktif |
| :---- | :---- | :---- |
| Authorization | header / string / ya | Bearer \<token\> dari login F-1 (tanda tangan, iss, aud, exp diperiksa). Tanpa token atau token tidak sah: 401\. |
| taxPeriod | query / string YYYY-MM / ya | Masa pajak satu bulan (Q-12); contoh 2026-11. |
| projectId | query / string / tidak | ID kanonis proyek milik D-1; contoh prj-demo-001. Bila dihilangkan, seluruh proyek pada masa pajak dihitung. |

| Respons | Skema / field penting | Contoh dan dampak bagi konsumen |
| :---- | :---- | :---- |
| 200 | TaxSummary, semua wajib: taxPeriod, invoiceCount (integer, 0 atau lebih), totalDpp dan totalPpn (string decimal(18,2)), totalPpnbm (string decimal(18,2), boleh null), paymentStatus (NOT\_RECORDED, INCOMPLETE, CONFIRMED). Hanya faktur aktif yang dihitung (Q-13). | examples/api-ke01-10-success.json; Dipakai E-2 sebagai agregat pajak pada dasbor per bulan dan per proyek (arus kas); selaras dengan invoice inv-demo-001 di D-2. |
| 400 / 401 / 403 | Error {code, message} sesuai Slide 8\. 400  INVALID\_TAX\_PERIOD: taxPeriod bukan YYYY-MM; 400  INVALID\_PROJECT\_ID: projectId tidak valid; 401  UNAUTHORIZED: token tidak ada atau tidak sah; 403  FORBIDDEN: konsumen atau pengguna tidak berwenang membaca ringkasan pajak. Tidak ada 404 pada operasi ini. | examples/api-ke01-10-error.json (400 INVALID\_TAX\_PERIOD); contoh lain ada di openapi.yaml. Konsumen memperbaiki parameter; 401 meminta token baru dari F-1; 403 menampilkan akses ditolak tanpa mencoba ulang (usulan). |

**Aturan paging/filter/urut (jika perlu):** Tanpa paging atau urut: satu objek ringkasan per permintaan. Masa pajak atau proyek tanpa faktur aktif: 200 dengan invoiceCount 0 dan total 0.00, tanpa mengarang angka. paymentStatus mengikuti masa pajak, bukan proyek, karena pembayaran dicatat per masa pajak dan dapat mewakili gabungan proyek (Q-09).

**Idempotensi atau pengulangan request (jika relevan):** GET hanya membaca sehingga aman diulang.

**ID operasi, fitur, dan sumber kebutuhan:** API-KE01-11 / FTR-KE01-05 / Backlog BL-06; Peta Aktor dan Proses E-1 (Langkah 8); jawaban mitra Q-02 (update data dari rekap), Q-10

**Pemilik API dan konsumen:** Kelas E Kelompok 1 (E-1) / antarmuka web E-1 sendiri (UI-KE01-05; internal, belum ada konsumen kelompok lain). Pemilik tugas / reviewer: Raihan / Candra (Daftar Kontrak API).

**Metode, path, dan tujuan:** PATCH /api/v1/tax-payments/{taxPaymentId} (multipart/form-data) — catatan pembayaran berstatus Draft/INCOMPLETE dilengkapi menjadi Terkonfirmasi (CONFIRMED); pelengkapan hanya dapat dilakukan bila NTPN dan bukti pembayaran ada

**Autentikasi dan otorisasi:** Bearer token F-1 (Authorization: Bearer \<token\>; tanda tangan, iss, aud, exp diperiksa). Peran: Admin, CEO, COO (hak sama untuk sementara, BL-09; per aksi menunggu Q-19); peran lain 403, token tidak sah 401\.

| Masukan | Lokasi / tipe / wajib | Aturan dan contoh fiktif |
| :---- | :---- | :---- |
| Authorization | header / string / ya | Bearer \<token\> dari login F-1 (tanda tangan, iss, aud, exp diperiksa). Tanpa token atau token tidak sah: 401\. |
| taxPaymentId | path / string UUID v7 / ya | ID catatan pembayaran berstatus INCOMPLETE; contoh 01a25dad-c900-79c2-a6e1-b45d08af7362. |
| ntpn | body (multipart/form-data) / string / ya | NTPN; wajib untuk melengkapi pembayaran menjadi CONFIRMED (Q-10); contoh NTPN-ABC123. |
| paymentProofFile | body (multipart/form-data) / file / ya | Berkas PDF bukti pembayaran (multipart/form-data); wajib bersama NTPN untuk CONFIRMED (Q-10). Berkas lama tidak dihapus saat diganti. |

| Respons | Skema / field penting | Contoh dan dampak bagi konsumen |
| :---- | :---- | :---- |
| 200 | TaxPaymentCompleted: taxPaymentId (UUID v7), status (CONFIRMED), paymentStatus (NOT\_RECORDED, INCOMPLETE, CONFIRMED; status pembayaran rekap setelah dihitung ulang). | examples/api-ke01-11-success.json; Dipakai UI-KE01-05 untuk mengubah label dari Draft/Belum Konfirmasi menjadi Terkonfirmasi; rekap masa pajak dihitung ulang. |
| 400 / 401 / 403 / 404 | Error {code, message} sesuai Slide 8\. 400  INVALID\_PAYMENT: ntpn atau bukti pembayaran tidak ada, atau lampiran bukan PDF; 401  UNAUTHORIZED: token tidak ada atau tidak sah; 403  FORBIDDEN: peran bukan Admin, CEO, atau COO; 404  TAX\_PAYMENT\_NOT\_FOUND: taxPaymentId tidak dikenal. | examples/api-ke01-11-error.json (400 INVALID\_PAYMENT); contoh lain ada di openapi.yaml. UI-KE01-05 menandai field yang belum diisi dan status tetap Draft/Belum Konfirmasi (02: pembayaran belum lengkap). |

**Aturan paging/filter/urut (jika perlu):** Tidak ada paging, filter, atau urut.

**Idempotensi atau pengulangan request (jika relevan):** Mengirim NTPN dan bukti yang sama berulang menghasilkan keadaan akhir yang sama (CONFIRMED); perubahan catatan pembayaran sebaiknya tercatat dan bukti lama tidak dihapus, mekanisme audit difinalkan saat implementasi (Skema Data Awal).

# **Contoh respons dan batas data**

Tempel contoh JSON fiktif lengkap pada berkas di folder examples. Cantumkan tautan relatifnya di sini. Contoh harus sesuai tipe, field wajib, dan status HTTP pada OpenAPI; jangan memakai data pribadi atau kredensial mitra.

**Respons berhasil:** examples/api-ke01-NN-success.json (NN \= nomor API 01 sampai 11, kecuali 09 berupa berkas biner); HTTP 200; skema pada components/schemas di openapi.yaml (nama skema per API ada pada tabel Respons)

**Respons gagal:** examples/api-ke01-NN-error.json (NN \= nomor API 01 sampai 11); HTTP 400, 404, atau 409 sesuai API; code pada tabel Respons masing-masing API; 401 dan 403 didefinisikan di openapi.yaml

**Alasan memilih kasus gagal:** Input salah (API 01, 03, 07, 09, 10, 11), ID tidak dikenal (04, 06, 08), dan konflik status (02, 05); 404 dibedakan dari 403 (Slide 8\)

**Field yang sengaja tidak dikirim:** Data akun F-1 (kredensial, nama, email), field invoice D-2 di luar kebutuhan (pphAmount, totalAmount), serta lampiran pembayaran, NTPN, dan kode billing pada API ringkasan; alasan: data pajak dengan akses terbatas Admin, CEO, COO (Q-22)

# **Review produsen dan konsumen**

Mintalah sedikitnya satu kelompok konsumen mencoba membuat request atau mock dari kontrak tanpa penjelasan lisan tambahan. Catat perubahan yang disepakati dan siapa yang mengerjakannya.

| Reviewer / kelompok | Temuan pada kontrak | Keputusan dan pemilik tindak lanjut |
| :---- | :---- | :---- |
| E-2 (Kelas E Kelompok 2), konsumen API-KE01-10 | Berdasarkan hasil uji coba request/mock awal, struktur data dan field pada skema API-KE01-10 saat ini sudah mencukupi kebutuhan integrasi modul E-2. Belum ada temuan atau usulan perubahan field | Kontrak API-KE01-10 disetujui dalam versi saat ini (tanpa perubahan awal). Apabila E-2 menemukan kekurangan data di kemudian hari, E-2 akan menyampaikan usulan pembaruan sebelum batas waktu pembekuan kontrak pada Pertemuan 4  |
| Reviewer internal E-1 per operasi: Aidil (API-KE01-01, 02), Ismail (03, 04), Raihan (05, 06, 10), Raden (07, 09), Candra (08, 11\) | Belum ada temuan; draf kontrak ini baru disusun. | Masing-masing reviewer memeriksa request-response, enum, error, dan contoh (Tugas minggu 3 di Daftar Kontrak API); tenggat mengikuti jadwal Pertemuan 3/Edlink. |

# **Pertanyaan terbuka**

| ID | Keputusan yang belum tersedia | Pemilik keputusan dan batas waktu |
| :---- | :---- | :---- |
| OPEN-01 | Q-19: apakah Admin, CEO, dan COO berhak sama untuk melihat, mencatat, mengubah, membatalkan, dan mengekspor. Menentukan security per operasi di openapi.yaml. | Mitra (PO) lewat tim E-1; paling lambat Pertemuan 4 (sebelum kontrak dibekukan). |
| OPEN-02 | Q-20: apakah faktur masukan memang tidak diperlukan. Menentukan skema FakturPajak (field type dan vendorName di Skema Data Awal); API faktur masukan tidak dibuat. | Mitra (PO) lewat tim E-1; paling lambat Pertemuan 4 (sebelum kontrak dibekukan). |
| OPEN-03 | Q-21: aksi yang masuk log: pembatalan (CANCELLED), penghapusan, atau keduanya. Menentukan enum action pada riwayat dan perlu tidaknya operasi DELETE (pada versi awal tidak ada). | Mitra (PO) lewat tim E-1; paling lambat Pertemuan 4 (sebelum kontrak dibekukan). |
| OPEN-04 | Q-22: data pajak yang boleh dibagikan ke modul lain dan yang tetap internal. Menentukan field final respons API-KE01-10. | Mitra (PO) lewat tim E-1; paling lambat Pertemuan 4 (sebelum kontrak dibekukan). |
| OPEN-05 | Q-23: perlu tidaknya integrasi langsung ke DJP (Coretax atau PJAP). Pembagian pekerjaan menempatkannya di luar hasil minimum sampai mitra mengonfirmasi. | Mitra (PO) lewat tim E-1; paling lambat Pertemuan 4 (sebelum kontrak dibekukan). |
| OPEN-06 | Q-24: Perlu mengetahui proses jika pembayaran terjadi Kelebihan / Kurang Bayar & dan bagaimana perhitungan Kompensasi nya? | Mitra (PO) lewat tim E-1; paling lambat Pertemuan 4 (sebelum kontrak dibekukan). |
| OPEN-07 | D-2: clientId belum ada di kontrak (Q-D2-01); akses invoice hanya untuk petugas keuangan (Q-D2-06); path dan field API invoice yang dikonsumsi E-1; serta nama proyek dan nama klien untuk filter dan tampilan UI-KE01-01 dan UI-KE01-04 (E-1 hanya menyimpan projectId dan clientId). | Kelas D Kelompok 2 (D-2) bersama tim E-1; paling lambat Pertemuan 4 (sebelum kontrak dibekukan). |
| OPEN-08 | F-1: pemilik kunci/JWKS, masa token, perilaku logout, izin token layanan untuk konsumen E-2, dan format akunId (AKN-0001 atau UUID). | Kelas F Kelompok 1 (F-1); paling lambat Pertemuan 4 (sebelum kontrak dibekukan). |
| OPEN-09 | Aturan duplikasi pembayaran dan jumlah catatan pembayaran per masa pajak (Daftar Kontrak API: 409 hanya bila disepakati; Skema Data Awal: satu rekap boleh lebih dari satu catatan). | Dosen  lewat tim E-1; paling lambat Pertemuan 4 (sebelum kontrak dibekukan). |

# **Checklist sebelum pengumpulan**

\[x\] OpenAPI dapat dibuka dan valid sebagai YAML/JSON; openapi, info, servers, paths, dan components/schemas ada.

\[x\] Setiap operasi terpilih memiliki operationId unik, metode, path, parameter/body, serta respons berhasil dan gagal.

\[x\] Skema field, contoh JSON, ID, tanggal/waktu, status, serta autentikasi konsisten.

\[x\] Respons untuk konsumen tidak memuat data sensitif di luar kebutuhannya.

\[x\] Satu kelompok konsumen sudah mereview dan temuan utamanya tercatat.

\[x\] Repositori memuat README, data fiktif, dan bukti satu halaman atau endpoint dasar yang berjalan.

