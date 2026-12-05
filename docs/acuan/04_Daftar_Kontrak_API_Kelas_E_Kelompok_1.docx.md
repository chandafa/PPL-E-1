# **Daftar kontrak API yang akan dibuat**

Rencana API yang disediakan dan dikonsumsi untuk menjalankan fitur minimum. Detail OpenAPI difinalkan pada Pertemuan 3\.

**Kelompok dan kelas:** 01 / E

**Modul atau proyek:** Pencatatan e-Faktur dan pajak proyek

**Penyusun dan reviewer:** Aidil / Candra

**Tanggal dan versi:** 2026-10-09 / v0.2

Dokumen ini diisi berdasarkan pembagian pekerjaan resmi, jawaban mitra, SOP proyek, backlog/peta proses yang telah direvisi, arahan Pertemuan 2 (Slide 2), serta Spesifikasi Fitur Minimum (01), Rancangan Antarmuka Inti (02), dan Skema Data Awal (03). Bagian yang belum diputuskan sumber ditandai sebagai pertanyaan terbuka.

# **API yang disediakan kelompok**

| ID API dan fitur | Metode dan path usulan | Konsumen dan tujuan | Pemilik tugas |
| :---- | :---- | :---- | :---- |
| API-KE01-01; FTR-KE01-01 | POST /api/v1/tax-invoices/extractions | UI-KE01-02 (internal); pratinjau ekstraksi PDF tanpa menyimpan | Raden / Aidil |
| API-KE01-02; FTR-KE01-01, 03 | POST /api/v1/tax-invoices/outgoing | UI-KE01-02, UI-KE01-03 (internal); simpan faktur keluaran atau faktur pengganti | Raden / Aidil |
| API-KE01-03; FTR-KE01-02 | GET /api/v1/tax-invoices | UI-KE01-01 (internal); pencarian/filter nomor, proyek, klien, masa pajak, status | Candra / Ismail |
| API-KE01-04; FTR-KE01-02 | GET /api/v1/tax-invoices/{taxInvoiceId} | UI-KE01-03 (internal); detail faktur, item, dan tautan asal/pengganti | Candra / Ismail |
| API-KE01-05; FTR-KE01-03 | PATCH /api/v1/tax-invoices/{taxInvoiceId} | UI-KE01-03 (internal); koreksi atau pembatalan dengan riwayat | Aidil / Raihan |
| API-KE01-06; FTR-KE01-03 | GET /api/v1/tax-invoices/{taxInvoiceId}/history | UI-KE01-03 (internal); melihat riwayat perubahan | Aidil / Raihan |
| API-KE01-07; FTR-KE01-04 | GET /api/v1/tax-recaps/{taxPeriod} | UI-KE01-04 (internal); rekap faktur aktif dan status pembayaran per masa pajak | Ismail / Raden |
| API-KE01-08; FTR-KE01-05 | POST /api/v1/tax-payments | UI-KE01-05 (internal); jumlah setor, billing, NTPN, dan lampiran | Raihan / Candra |
| API-KE01-09; FTR-KE01-06 | GET /api/v1/tax-recaps/{taxPeriod}/export?format=xlsx\|pdf | UI-KE01-06 (internal); menghasilkan Excel/PDF rekap | Aidil / Raden |
| API-KE01-10; FTR-KE01-07 | GET /api/v1/tax/summary?taxPeriod=YYYY-MM\&projectId={opsional} | Modul ERP berwenang, termasuk E-2; membaca ringkasan pajak tanpa akses basis data langsung | Candra / Raihan; reviewer konsumen E-2 |

# **API yang dikonsumsi kelompok**

| API atau data | Kelompok pemilik | Fitur pengguna | Kesiapan dan rencana |
| :---- | :---- | :---- | :---- |
| API-ID menunggu F-1; validasi token dan peran (akunId, kodePeran) | Kelas F Kelompok 1 — Identitas, akun, dan hak akses | Semua fitur (FTR-KE01-01 s.d. FTR-KE01-07); identitas dan otorisasi | Bearer token; validasi signature, iss, aud, exp, lalu membaca akunId dan kodePeran (ENT-F1-01, ENT-F1-02). Endpoint/JWKS final disepakati pemilik; mock token dipakai sebelum integrasi siap. |
| API-ID menunggu D-2; daftar invoice (usulan GET /api/v1/invoices) | Kelas D Kelompok 2 — Kontrak komersial, termin, dan invoice | FTR-KE01-01, 02 | Invoice D-2 (ENT-K02-04) untuk dipilih di UI-KE01-02; hanya invoice tanpa faktur aktif yang ditampilkan (Q-04). Path, filter, dan field disepakati dengan D-2, yang kini membatasi akses invoice ke petugas keuangan (Q-D2-06). |
| API-ID menunggu D-2; detail invoice (usulan GET /api/v1/invoices/{invoiceId}) | Kelas D Kelompok 2 — Kontrak komersial, termin, dan invoice | FTR-KE01-01, 02, 03 | Validasi invoiceId; mengambil nomor, tanggal, DPP, PPN, termin, dan projectId. clientId belum ada di kontrak D-2 (Q-D2-01); waktu perubahan terakhir untuk FTR-KE01-03 perlu disepakati. E-1 tidak mengubah invoice. |

# **Kesepakatan lintas layanan**

**Identitas data:** ID milik E-1 (taxInvoiceId, taxInvoiceItemId, recapId, taxPaymentId, auditId) berupa string UUID v7 sesuai usulan Slide 2 dan diterbitkan E-1. ID rujukan mengikuti pemiliknya: akunId diterbitkan F-1 (contoh AKN-0002) dan invoiceId diterbitkan D-2 (contoh inv-demo-001); projectId (D-1) dan clientId (F-6) hanya disimpan sebagai referensi bila tersedia lewat invoice D-2. Nama field mengikuti Skema Data Awal (03); tanpa akses database lintas kelompok.

**Waktu dan status:** Tanggal kalender YYYY-MM-DD; masa pajak YYYY-MM; timestamp RFC 3339 UTC; tampilan zona Asia/Jakarta; nominal decimal(18,2); null dipakai bila belum diisi atau tidak berlaku. Enum faktur NORMAL/REPLACEMENT/CANCELLED (Q-07); pembayaran INCOMPLETE/CONFIRMED (Q-10); status pembayaran rekap NOT\_RECORDED/INCOMPLETE/CONFIRMED; aksi riwayat CREATE/UPDATE/DELETE/STATUS\_CHANGE. Label UI berbahasa Indonesia; nilai API mengikuti enum dan masih dapat diselaraskan saat OpenAPI.

**Autentikasi dan otorisasi:** Mengikuti Slide 2: klien mengirim Authorization: Bearer \<token\> dari F-1; layanan memvalidasi tanda tangan, iss, aud, dan exp, lalu memeriksa peran (kodePeran) terhadap objek yang diminta. Admin, CEO, dan COO memakai hak yang sama untuk sementara (BL-09) sampai matriks per aksi Q-19 diputuskan; token tidak valid ditolak 401 dan peran lain ditolak 403\.

**Keputusan dan koordinasi:** Koordinasi utama dengan F-1 untuk token/claim dan D-2 untuk daftar/detail invoice, referensi proyek/klien, serta field yang boleh dibaca E-1 (Q-D2-01, Q-D2-06). API-KE01-12 direview bersama E-2 sebagai konsumen hilir. Faktur Pajak Masukan tidak disediakan API karena berada di luar cakupan file 01 (Q-20), dan integrasi langsung ke DJP di luar hasil minimum (Q-23). Path dan field berstatus usulan hingga OpenAPI Pertemuan 3 disetujui.

# **Rencana kontrak — API-KE01-01**

**Kelompok**: 01 / E    **Modul**: Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID API dan fitur:** API-KE01-01 / FTR-KE01-01

**Tujuan dan aktor:** Mengekstrak PDF e-Faktur untuk invoice D-2 yang dipilih dan mengembalikan hasilnya sebagai pratinjau sebelum disimpan (UI-KE01-02); tidak menyimpan data. Aktor: pengguna berwenang (Admin, CEO, COO).

**Provider dan konsumen:** Tim Kelas E Kelompok 1 / Antarmuka web modul pencatatan e-Faktur dan pajak (UI-KE01-02; internal)

**Metode dan path:** POST /api/v1/tax-invoices/extractions (multipart/form-data; path usulan Pertemuan 2\)

## **Masukan request**

| Field dan lokasi | Tipe dan wajib | Aturan atau contoh |
| :---- | :---- | :---- |
| Authorization; header | string; Ya | Bearer \<token\> dari login F-1 |
| invoiceId; body | string; Ya | invoiceId D-2 yang belum memiliki faktur aktif (Q-04); dikirim sebagai field teks. Contoh: inv-demo-001 |
| eFakturFile; body | file biner (multipart/form-data); Ya | Berkas PDF e-Faktur yang dibuat di luar sistem; batas ukuran ditetapkan saat implementasi |

## **Keluaran response**

| Field | Tipe dan arti | Sumber data |
| :---- | :---- | :---- |
| invoiceId | string; invoice D-2 yang dipilih | ENT-K02-04 (D-2) |
| taxInvoiceNumber | string; kode dan NSFP hasil ekstraksi | PDF e-Faktur (Q-02) → ENT-KE01-01 |
| taxInvoiceDate | date YYYY-MM-DD; tanggal e-Faktur | PDF e-Faktur (Q-02) → ENT-KE01-01 |
| taxPeriod | string YYYY-MM; masa pajak dari bulan tanggal e-Faktur (Q-09, Q-12) | ENT-KE01-01 |
| dpp, ppn, ppnbm | decimal(18,2); nilai pajak hasil ekstraksi | PDF e-Faktur (Q-02) → ENT-KE01-01 |
| items | object\[\] (ItemFaktur: itemCode, itemName, saleReplacementAdvanceTermAmount, discountAmount, receivedAdvanceAmount) | PDF e-Faktur (Q-02) → ENT-KE01-02 |

**Keberhasilan dan kesalahan:** 200 hasil ekstraksi dikembalikan dan belum tersimpan. 400 berkas bukan PDF atau ekstraksi gagal karena struktur PDF tidak sesuai; 401 token tidak valid; 403 peran tidak berwenang; 404 invoiceId tidak dikenal D-2; 409 invoice sudah memiliki faktur aktif atau NSFP sudah terdaftar. Detail format error difinalkan di OpenAPI Pertemuan 3\.

**Hak akses dan data yang dibatasi:** Admin, CEO, dan COO memakai hak yang sama untuk sementara (BL-09; hak per aksi menunggu Q-19); token tidak valid ditolak 401 dan peran lain ditolak 403\. Peran dibaca dari kodePeran F-1. Endpoint ini tidak membuat catatan faktur; penyimpanan dilakukan lewat API-KE01-02 dengan PDF yang sama.

**Tugas minggu 3:** Raden menuliskan OpenAPI untuk kontrak ini; Aidil mereview request-response, enum, error, dan contoh; tenggat mengikuti jadwal Pertemuan 3/Edlink.

## **Checklist review dosen**

**\[ \]** API mendukung fitur minimum dan provider/konsumen jelas.

**\[ \]** ID, waktu, status, autentikasi, serta hak akses konsisten.

**\[ \]** Request, response, kesalahan, dan pertanyaan terbuka dapat ditindaklanjuti.

# **Rencana kontrak — API-KE01-02**

**Kelompok**: 01 / E    **Modul**: Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID API dan fitur:** API-KE01-02 / FTR-KE01-01, FTR-KE01-03

**Tujuan dan aktor:** Menyimpan Faktur Pajak Keluaran dari invoice D-2 dan PDF e-Faktur (UI-KE01-02), atau faktur pengganti yang wajib menunjuk faktur asal (UI-KE01-03). Aktor: pengguna berwenang.

**Provider dan konsumen:** Tim Kelas E Kelompok 1 / Antarmuka web modul pencatatan e-Faktur dan pajak (UI-KE01-02, UI-KE01-03; internal)

**Metode dan path:** POST /api/v1/tax-invoices/outgoing (multipart/form-data; path usulan Pertemuan 2\)

## **Masukan request**

| Field dan lokasi | Tipe dan wajib | Aturan atau contoh |
| :---- | :---- | :---- |
| Authorization; header | string; Ya | Bearer \<token\> dari login F-1 |
| invoiceId; body | string; Ya | Contoh inv-demo-001 (field teks); untuk faktur pengganti sama dengan faktur asal. |
| eFakturFile; body | file biner (multipart/form-data); Ya | PDF e-Faktur yang sama dengan pratinjau API-KE01-01 |
| replacesTaxInvoiceId; body | string UUID v7; Tidak | Hanya untuk faktur pengganti: ID faktur asal (contoh 0192f2f0-4a6d-7f18-9c25-1b8e3d7a5c06), yang lalu menjadi terganti. |

## **Keluaran response**

| Field | Tipe dan arti | Sumber data |
| :---- | :---- | :---- |
| taxInvoiceId | string UUID v7; ID faktur baru | ENT-KE01-01 |
| invoiceId | string; invoice D-2 tertaut; tidak null | ENT-KE01-01 (ref ENT-K02-04) |
| status | enum; NORMAL, atau REPLACEMENT bila replacesTaxInvoiceId diisi | ENT-KE01-01 |
| replacesTaxInvoiceId | string UUID v7; null bila bukan faktur pengganti | ENT-KE01-01 |
| taxInvoiceNumber, taxInvoiceDate, taxPeriod | string; date YYYY-MM-DD; string YYYY-MM | ENT-KE01-01 |
| dpp, ppn | decimal(18,2) | ENT-KE01-01 |
| ppnbm | decimal(18,2); null | ENT-KE01-01 |
| items | object\[\] (ItemFaktur, field sama dengan API-KE01-01) | ENT-KE01-02 |
| createdByAkunId, createdAt | string; datetime RFC 3339 UTC | ENT-KE01-01 |

**Keberhasilan dan kesalahan:** 200 faktur berhasil tersimpan; jejak CREATE dicatat di ENT-KE01-05. 400 berkas bukan PDF, ekstraksi gagal (tanpa catatan parsial), atau invoiceId pengganti berbeda dari faktur asal; 401 token tidak valid; 403 peran tidak berwenang; 404 invoiceId atau replacesTaxInvoiceId tidak dikenal; 409 invoice sudah memiliki faktur acktif (bukan faktur pengganti) atau NSFP sudah terdaftar.

**Hak akses dan data yang dibatasi:** Admin, CEO, dan COO memakai hak yang sama untuk sementara (BL-09; hak per aksi menunggu Q-19); token tidak valid ditolak 401 dan peran lain ditolak 403\. Peran dibaca dari kodePeran F-1. Nilai invoice tetap milik D-2 dan tidak diubah.

**Tugas minggu 3:** Raden menuliskan OpenAPI untuk kontrak ini termasuk faktur pengganti (FTR-KE01-03); Aidil mereview request-response, enum, error, dan contoh; tenggat mengikuti jadwal Pertemuan 3/Edlink.

## **Checklist review dosen**

**\[ \]** API mendukung fitur minimum dan provider/konsumen jelas.

**\[ \]** ID, waktu, status, autentikasi, serta hak akses konsisten.

**\[ \]** Request, response, kesalahan, dan pertanyaan terbuka dapat ditindaklanjuti.

# **Rencana kontrak — API-KE01-03**

**Kelompok**: 01 / E    **Modul**: Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID API dan fitur:** API-KE01-03 / FTR-KE01-02

**Tujuan dan aktor:** Mencari dan memfilter faktur berdasarkan nomor faktur/NSFP, proyek, klien, masa pajak, dan status (Q-16) untuk daftar UI-KE01-01. Aktor: pengguna berwenang (Admin, CEO, COO).

**Provider dan konsumen:** Tim Kelas E Kelompok 1 / Antarmuka web modul pencatatan e-Faktur dan pajak (UI-KE01-01; internal)

**Metode dan path:** GET /api/v1/tax-invoices

## **Masukan request**

| Field dan lokasi | Tipe dan wajib | Aturan atau contoh |
| :---- | :---- | :---- |
| Authorization; header | string; Ya | Bearer \<token\> dari login F-1 |
| taxInvoiceNumber; query | string; Tidak | Nomor faktur/NSFP; contoh 010.000-26.12345678 |
| project; query | string; Tidak | ID atau nama proyek (referensi dari invoice D-2) |
| client; query | string; Tidak | ID atau nama klien (referensi dari invoice D-2) |
| taxPeriod; query | string YYYY-MM; Tidak | Masa pajak; contoh 2026-09 |
| status; query | enum NORMAL/REPLACEMENT/CANCELLED; Tidak | Label UI Normal/Pengganti/Dibatalkan |
| page; query | integer; Tidak | Halaman hasil, mulai 1; ukuran halaman ditetapkan di OpenAPI |

## **Keluaran response**

| Field | Tipe dan arti | Sumber data |
| :---- | :---- | :---- |
| items | object\[\] (ringkasan FakturPajak: taxInvoiceId, taxInvoiceNumber, taxInvoiceDate, invoiceId, projectId, clientId, taxPeriod, dpp, ppn, status, replacedByTaxInvoiceId untuk label Terganti) | ENT-KE01-01 |
| pagination | object (page, pageSize, totalItems) | Rancangan API |

**Keberhasilan dan kesalahan:** 200 berhasil load data terfilter, termasuk items kosong (UI menampilkan "Data tidak ditemukan"); 400 filter tidak valid, misalnya taxPeriod bukan YYYY-MM atau status di luar enum; 401 token tidak valid; 403 peran tidak berwenang.

**Hak akses dan data yang dibatasi:** Admin, CEO, dan COO memakai hak yang sama untuk sementara (BL-09; hak per aksi menunggu Q-19); token tidak valid ditolak 401 dan peran lain ditolak 403\. Peran dibaca dari kodePeran F-1.

**Tugas minggu 3:** Candra menuliskan OpenAPI untuk kontrak ini; Ismail mereview request-response, enum, error, dan contoh; tenggat mengikuti jadwal Pertemuan 3/Edlink.

## **Checklist review dosen**

**\[ \]** API mendukung fitur minimum dan provider/konsumen jelas.

**\[ \]** ID, waktu, status, autentikasi, serta hak akses konsisten.

**\[ \]** Request, response, kesalahan, dan pertanyaan terbuka dapat ditindaklanjuti.

# **Rencana kontrak — API-KE01-04**

**Kelompok**: 01 / E    **Modul**: Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID API dan fitur:** API-KE01-04 / FTR-KE01-02

**Tujuan dan aktor:** Mengambil detail satu faktur beserta item, status, dan tautan faktur asal/pengganti untuk UI-KE01-03, termasuk detail yang dibuka dari rekap (Q-03). Aktor: pengguna berwenang (Admin, CEO, COO).

**Provider dan konsumen:** Tim Kelas E Kelompok 1 / Antarmuka web modul pencatatan e-Faktur dan pajak (UI-KE01-03; internal)

**Metode dan path:** GET /api/v1/tax-invoices/{taxInvoiceId}

## **Masukan request**

| Field dan lokasi | Tipe dan wajib | Aturan atau contoh |
| :---- | :---- | :---- |
| Authorization; header | string; Ya | Bearer \<token\> dari login F-1 |
| taxInvoiceId; path | string UUID v7; Ya | ID faktur; contoh 0192f3a1-7b4c-7d52-8e10-3c5a9f2b6d01 |

## **Keluaran response**

| Field | Tipe dan arti | Sumber data |
| :---- | :---- | :---- |
| taxInvoice | object (FakturPajak: taxInvoiceId, invoiceId, projectId, clientId, taxInvoiceNumber, taxInvoiceDate, taxPeriod, dpp, ppn, ppnbm, status, pdfUri, createdByAkunId, createdAt, updatedAt) | ENT-KE01-01 |
| items | object\[\] (ItemFaktur: itemCode, itemName, saleReplacementAdvanceTermAmount, discountAmount, receivedAdvanceAmount) | ENT-KE01-02 |
| replacesTaxInvoiceId | string UUID v7; faktur asal yang digantikan; null bila tidak ada | ENT-KE01-01 |
| replacedByTaxInvoiceId | string UUID v7; faktur pengganti, diturunkan dari faktur yang merujuk ke faktur asal; null bila belum diganti | ENT-KE01-01 |

**Keberhasilan dan kesalahan:** 200 berhasil load detail; 401 token tidak valid; 403 peran tidak berwenang; 404 taxInvoiceId tidak dikenal.

**Hak akses dan data yang dibatasi:** Admin, CEO, dan COO memakai hak yang sama untuk sementara (BL-09; hak per aksi menunggu Q-19); token tidak valid ditolak 401 dan peran lain ditolak 403\. Peran dibaca dari kodePeran F-1. PDF e-Faktur (pdfUri) hanya untuk pengguna berwenang dan tidak dikirim lewat API ringkasan.

**Tugas minggu 3:** Candra menuliskan OpenAPI untuk kontrak ini; Ismail mereview request-response, enum, error, dan contoh; tenggat mengikuti jadwal Pertemuan 3/Edlink.

## **Checklist review dosen**

**\[ \]** API mendukung fitur minimum dan provider/konsumen jelas.

**\[ \]** ID, waktu, status, autentikasi, serta hak akses konsisten.

**\[ \]** Request, response, kesalahan, dan pertanyaan terbuka dapat ditindaklanjuti.

# **Rencana kontrak — API-KE01-05**

**Kelompok**: 01 / E    **Modul**: Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID API dan fitur:** API-KE01-05 / FTR-KE01-03

**Tujuan dan aktor:** Mengoreksi data faktur hasil ekstraksi atau membatalkan faktur (status CANCELLED) dari UI-KE01-03 tanpa menghilangkan riwayat lama (Q-05, Q-07). Aktor: pengguna berwenang (Admin, CEO, COO).

**Provider dan konsumen:** Tim Kelas E Kelompok 1 / Antarmuka web modul pencatatan e-Faktur dan pajak (UI-KE01-03; internal)

**Metode dan path:** PATCH /api/v1/tax-invoices/{taxInvoiceId}

## **Masukan request**

| Field dan lokasi | Tipe dan wajib | Aturan atau contoh |
| :---- | :---- | :---- |
| Authorization; header | string; Ya | Bearer \<token\> dari login F-1 |
| taxInvoiceId; path | string UUID v7; Ya | ID faktur; contoh 0192f3a1-7b4c-7d52-8e10-3c5a9f2b6d01 |
| changes; body | object; Ya | Field yang boleh dikoreksi (taxInvoiceNumber, taxInvoiceDate, taxPeriod, dpp, ppn, ppnbm, items) atau status CANCELLED untuk pembatalan. invoiceId dan nilai invoice D-2 tidak dapat diubah. |
| note; body | string; Tidak | Alasan koreksi atau pembatalan; disimpan sebagai note di ENT-KE01-05 |

## **Keluaran response**

| Field | Tipe dan arti | Sumber data |
| :---- | :---- | :---- |
| taxInvoice | object (FakturPajak); versi terbaru | ENT-KE01-01 |
| auditId | string UUID v7; jejak aksi UPDATE (koreksi) atau STATUS\_CHANGE (pembatalan) beserta beforeSnapshot dan afterSnapshot | ENT-KE01-05 |

**Keberhasilan dan kesalahan:** 200 berhasil update status dan perubahan value ; 400 field tidak boleh diubah atau nilai tidak valid; 401 token tidak valid; 403 peran tidak berwenang; 404 taxInvoiceId tidak dikenal; 409 konflik status atau relasi, misalnya faktur sudah Dibatalkan.

**Hak akses dan data yang dibatasi:** Admin, CEO, dan COO memakai hak yang sama untuk sementara (BL-09; hak per aksi menunggu Q-19); token tidak valid ditolak 401 dan peran lain ditolak 403\. Peran dibaca dari kodePeran F-1. Perubahan nilai invoice dilakukan di D-2, bukan di endpoint ini (FTR-KE01-03). Faktur yang dibatalkan tetap terlihat dan tidak dihitung pada rekap (Q-13).

**Tugas minggu 3:** Aidil menuliskan OpenAPI untuk kontrak ini; Raihan mereview request-response, enum, error, dan contoh; tenggat mengikuti jadwal Pertemuan 3/Edlink.

## **Checklist review dosen**

**\[ \]** API mendukung fitur minimum dan provider/konsumen jelas.

**\[ \]** ID, waktu, status, autentikasi, serta hak akses konsisten.

**\[ \]** Request, response, kesalahan, dan pertanyaan terbuka dapat ditindaklanjuti.

# **Rencana kontrak — API-KE01-06**

**Kelompok**: 01 / E    **Modul**: Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID API dan fitur:** API-KE01-06 / FTR-KE01-03

**Tujuan dan aktor:** Menampilkan riwayat perubahan faktur secara kronologis (waktu, pengguna, aksi, nilai sebelum/sesudah) di UI-KE01-03. Aktor: pengguna berwenang (Admin, CEO, COO).

**Provider dan konsumen:** Tim Kelas E Kelompok 1 / Antarmuka web modul pencatatan e-Faktur dan pajak (UI-KE01-03; internal)

**Metode dan path:** GET /api/v1/tax-invoices/{taxInvoiceId}/history

## **Masukan request**

| Field dan lokasi | Tipe dan wajib | Aturan atau contoh |
| :---- | :---- | :---- |
| Authorization; header | string; Ya | Bearer \<token\> dari login F-1 |
| taxInvoiceId; path | string UUID v7; Ya | ID faktur; contoh 0192f3a1-7b4c-7d52-8e10-3c5a9f2b6d01 |

## **Keluaran response**

| Field | Tipe dan arti | Sumber data |
| :---- | :---- | :---- |
| history | object\[\] (RiwayatPerubahanFaktur: auditId, action, actorAkunId, changedAt, beforeSnapshot, afterSnapshot, note), urut kronologis | ENT-KE01-05 |

**Keberhasilan dan kesalahan:** 200 berhasil (minimal berisi jejak CREATE); 401 token tidak valid; 403 peran tidak berwenang; 404 taxInvoiceId tidak dikenal.

**Hak akses dan data yang dibatasi:** Admin, CEO, dan COO memakai hak yang sama untuk sementara (BL-09; hak per aksi menunggu Q-19); token tidak valid ditolak 401 dan peran lain ditolak 403\. Peran dibaca dari kodePeran F-1. Riwayat bersifat append-only dan tidak dapat diubah lewat API. beforeSnapshot dan afterSnapshot tidak dikirim lewat API ringkasan.

**Tugas minggu 3:** Aidil menuliskan OpenAPI untuk kontrak ini; Raihan mereview request-response, enum, error, dan contoh; tenggat mengikuti jadwal Pertemuan 3/Edlink.

## **Checklist review dosen**

**\[ \]** API mendukung fitur minimum dan provider/konsumen jelas.

**\[ \]** ID, waktu, status, autentikasi, serta hak akses konsisten.

**\[ \]** Request, response, kesalahan, dan pertanyaan terbuka dapat ditindaklanjuti.

# **Rencana kontrak — API-KE01-07**

**Kelompok**: 01 / E    **Modul**: Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID API dan fitur:** API-KE01-07 / FTR-KE01-04

**Tujuan dan aktor:** Mengambil rekap per masa pajak bulanan untuk UI-KE01-04: ringkasan faktur aktif, daftar faktur periode, dan status pembayaran. Rekap dibentuk otomatis tanpa approval (Q-03, Q-12). Aktor: pengguna berwenang (Admin, CEO, COO).

**Provider dan konsumen:** Tim Kelas E Kelompok 1 / Antarmuka web modul pencatatan e-Faktur dan pajak (UI-KE01-04; internal)

**Metode dan path:** GET /api/v1/tax-recaps/{taxPeriod}

## **Masukan request**

| Field dan lokasi | Tipe dan wajib | Aturan atau contoh |
| :---- | :---- | :---- |
| Authorization; header | string; Ya | Bearer \<token\> dari login F-1 |
| taxPeriod; path | string YYYY-MM; Ya | Masa pajak; contoh 2026-09 |

## **Keluaran response**

| Field | Tipe dan arti | Sumber data |
| :---- | :---- | :---- |
| recap | object (RekapPajakBulanan: taxPeriod, invoiceCount, totalDpp, totalPpn, totalPpnbm, amountPaid, paymentDifference, paymentStatus, computedAt) | ENT-KE01-03 |
| invoices | object\[\] (ringkasan FakturPajak periode: taxInvoiceId, taxInvoiceNumber, invoiceId, projectId, clientId, status, dpp, ppn, ppnbm, isCounted) | ENT-KE01-01 |
| payments | object\[\] (PembayaranPajak periode: taxPaymentId, amountPaid, billingId, ntpn, status, createdAt) | ENT-KE01-04 |

**Keberhasilan dan kesalahan:** 200 berhasil load rekap per masa pajak, termasuk rekap kosong dengan total 0.00 tanpa data fiktif; 400 taxPeriod bukan YYYY-MM; 401 token tidak valid; 403 peran tidak berwenang.

**Hak akses dan data yang dibatasi:** Admin, CEO, dan COO memakai hak yang sama untuk sementara (BL-09; hak per aksi menunggu Q-19); token tidak valid ditolak 401 dan peran lain ditolak 403\. Peran dibaca dari kodePeran F-1. Total hanya dari faktur aktif: faktur Dibatalkan dan faktur asal yang sudah diganti tetap terlihat (isCounted \= false) tetapi tidak dijumlahkan (Q-13, FTR-KE01-04). Rekap hanya dibaca, tidak diedit manual.

**Tugas minggu 3:** Ismail menuliskan OpenAPI untuk kontrak ini; Raden mereview request-response, enum, error, dan contoh; tenggat mengikuti jadwal Pertemuan 3/Edlink.

## **Checklist review dosen**

**\[ \]** API mendukung fitur minimum dan provider/konsumen jelas.

**\[ \]** ID, waktu, status, autentikasi, serta hak akses konsisten.

**\[ \]** Request, response, kesalahan, dan pertanyaan terbuka dapat ditindaklanjuti.

# **Rencana kontrak — API-KE01-08**

**Kelompok**: 01 / E    **Modul**: Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID API dan fitur:** API-KE01-08 / FTR-KE01-05

**Tujuan dan aktor:** Mencatat pembayaran dan pelaporan pajak untuk masa pajak yang dibuka dari rekap (UI-KE01-05, Q-02): jumlah setor, masa dan tahun pajak, ID/kode billing, NTPN, PDF e-Billing, dan bukti pembayaran. Aktor: pengguna berwenang (Admin, CEO, COO).

**Provider dan konsumen:** Tim Kelas E Kelompok 1 / Antarmuka web modul pencatatan e-Faktur dan pajak (UI-KE01-05; internal)

**Metode dan path:** POST /api/v1/tax-payments (multipart/form-data)

## **Masukan request**

| Field dan lokasi | Tipe dan wajib | Aturan atau contoh |
| :---- | :---- | :---- |
| Authorization; header | string; Ya | Bearer \<token\> dari login F-1 |
| taxPeriod; body | string YYYY-MM; Ya | Masa pajak dari rekap yang dibuka; contoh 2026-09 |
| taxYear; body | integer; Ya | Tahun pajak (Q-02), terisi dari masa pajak; contoh 2026 |
| amountPaid; body | decimal(18,2); Ya | Jumlah setor; tidak boleh negatif |
| billingId; body | string; Ya | ID/kode billing (Q-02, Q-09) |
| ntpn; body | string; Ya | Wajib bersama bukti pembayaran agar CONFIRMED (Q-10) |
| eBillingFile; body | file biner (multipart/form-data); Ya | Berkas PDF e-Billing |
| paymentProofFile; body | file biner (multipart/form-data); Ya | Berkas PDF bukti pembayaran; boleh menyusul, wajib bersama NTPN agar CONFIRMED (Q-10) |

## **Keluaran response**

| Field | Tipe dan arti | Sumber data |
| :---- | :---- | :---- |
| taxPaymentId | string UUID v7 | ENT-KE01-04 |
| status | enum INCOMPLETE/CONFIRMED; label UI Draft/Belum Konfirmasi atau Terkonfirmasi | ENT-KE01-04 |
| taxPeriod | string YYYY-MM | ENT-KE01-04 |
| paymentDifference | decimal(18,2); amountPaid dikurangi totalPpn rekap masa pajak | ENT-KE01-03 |

**Keberhasilan dan kesalahan:** 200 berhasil tersimpan; bila jumlah setor berbeda dari total PPN, data tetap tersimpan dan selisihnya dikembalikan. 400 field wajib kosong, angka negatif, atau lampiran bukan PDF; 401 token tidak valid; 403 peran tidak berwenang; 404 masa pajak belum memiliki rekap.

**Hak akses dan data yang dibatasi:** Admin, CEO, dan COO memakai hak yang sama untuk sementara (BL-09; hak per aksi menunggu Q-19); token tidak valid ditolak 401 dan peran lain ditolak 403\. Peran dibaca dari kodePeran F-1. Status CONFIRMED hanya bila NTPN dan bukti pembayaran lengkap (Q-10). Satu pembayaran dapat mewakili gabungan proyek pada masa pajak yang sama (Q-09). Lampiran tidak dikirim lewat API ringkasan.

**Tugas minggu 3:** Raihan menuliskan OpenAPI untuk kontrak ini; Candra mereview request-response, enum, error, dan contoh; tenggat mengikuti jadwal Pertemuan 3/Edlink.

## **Checklist review dosen**

**\[ \]** API mendukung fitur minimum dan provider/konsumen jelas.

**\[ \]** ID, waktu, status, autentikasi, serta hak akses konsisten.

**\[ \]** Request, response, kesalahan, dan pertanyaan terbuka dapat ditindaklanjuti.

# **Rencana kontrak — API-KE01-09**

**Kelompok**: 01 / E    **Modul**: Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID API dan fitur:** API-KE01-09 / FTR-KE01-06

**Tujuan dan aktor:** Menghasilkan file rekap masa pajak dalam format Excel atau PDF (Q-15) dari UI-KE01-06; susunan kolom, isi, dan total identik dengan rekap di layar. Aktor: pengguna berwenang (Admin, CEO, COO).

**Provider dan konsumen:** Tim Kelas E Kelompok 1 / Antarmuka web modul pencatatan e-Faktur dan pajak (UI-KE01-06; internal)

**Metode dan path:** GET /api/v1/tax-recaps/{taxPeriod}/export?format=xlsx\|pdf

## **Masukan request**

| Field dan lokasi | Tipe dan wajib | Aturan atau contoh |
| :---- | :---- | :---- |
| Authorization; header | string; Ya | Bearer \<token\> dari login F-1 |
| taxPeriod; path | string YYYY-MM; Ya | Masa pajak yang sedang dilihat; contoh 2026-09 |
| format; query | enum xlsx/pdf; Ya | Hanya Excel (.xlsx) atau PDF (.pdf) sesuai Q-15; CSV dan format lain ditolak |

## **Keluaran response**

| Field | Tipe dan arti | Sumber data |
| :---- | :---- | :---- |
| file | string (binary); berkas .xlsx atau .pdf berisi ringkasan, daftar faktur dengan status, dan status pembayaran masa pajak | ENT-KE01-01, ENT-KE01-03, ENT-KE01-04 |

**Keberhasilan dan kesalahan:** 200 file diunduh; 400 format selain xlsx/pdf atau taxPeriod tidak valid; 401 token tidak valid; 403 peran tidak berwenang dan tidak ada file yang dihasilkan.

**Hak akses dan data yang dibatasi:** Admin, CEO, dan COO memakai hak yang sama untuk sementara (BL-09; hak per aksi menunggu Q-19); token tidak valid ditolak 401 dan peran lain ditolak 403\. Peran dibaca dari kodePeran F-1. Angka di file sama dengan API-KE01-08 dan API-KE01-12.

**Tugas minggu 3:** Aidil menuliskan OpenAPI untuk kontrak ini; Raden mereview request-response, enum, error, dan contoh; tenggat mengikuti jadwal Pertemuan 3/Edlink.

## **Checklist review dosen**

**\[ \]** API mendukung fitur minimum dan provider/konsumen jelas.

**\[ \]** ID, waktu, status, autentikasi, serta hak akses konsisten.

**\[ \]** Request, response, kesalahan, dan pertanyaan terbuka dapat ditindaklanjuti.

# **Rencana kontrak — API-KE01-10**

**Kelompok**: 01 / E    **Modul**: Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID API dan fitur:** API-KE01-10 / FTR-KE01-07

**Tujuan dan aktor:** Menyediakan ringkasan pajak per masa pajak kepada modul ERP lain, termasuk E-2 (arus kas/dasbor) sebagai konsumen hilir, dengan angka yang sama dengan rekap di UI.

**Provider dan konsumen:** Tim Kelas E Kelompok 1 / Modul ERP berwenang, termasuk E-2 sebagai konsumen hilir

**Metode dan path:** GET /api/v1/tax/summary?taxPeriod=YYYY-MM\&projectId={opsional}

## **Masukan request**

| Field dan lokasi | Tipe dan wajib | Aturan atau contoh |
| :---- | :---- | :---- |
| Authorization; header | string; Ya | Bearer \<token\> layanan atau pengguna dari F-1 |
| taxPeriod; query | string YYYY-MM; Ya | Masa pajak; contoh 2026-09 |
| projectId; query | string; Tidak | Filter proyek (milik D-1, referensi lewat D-2); contoh prj-demo-001 |

## **Keluaran response**

| Field | Tipe dan arti | Sumber data |
| :---- | :---- | :---- |
| taxPeriod | string YYYY-MM | ENT-KE01-03 |
| invoiceCount | integer; jumlah faktur pada masa pajak | ENT-KE01-03 |
| totalDpp, totalPpn | decimal(18,2); hanya faktur aktif (Q-13) | ENT-KE01-03 |
| totalPpnbm | decimal(18,2); hanya faktur aktif (Q-13); null | ENT-KE01-03 |
| paymentStatus | enum NOT\_RECORDED/INCOMPLETE/CONFIRMED | ENT-KE01-03 |

**Keberhasilan dan kesalahan:** 200 berhasil; masa pajak tanpa data mengembalikan ringkasan bernilai 0 tanpa mengarang angka; 400 taxPeriod atau projectId tidak valid; 401 token tidak valid; 403 konsumen tidak berwenang.

**Hak akses dan data yang dibatasi:** Konsumen tidak mendapat akses basis data langsung. PDF, rincian item, lampiran pembayaran, NTPN, dan riwayat tidak dikirim; field final yang boleh dibagikan menunggu Q-22.

**Tugas minggu 3:** Candra menuliskan OpenAPI untuk kontrak ini; Raihan dan reviewer konsumen E-2 mereview field ringkasan, enum, error, dan contoh; tenggat mengikuti jadwal Pertemuan 3/Edlink.

## **Checklist review dosen**

**\[ \]** API mendukung fitur minimum dan provider/konsumen jelas.

**\[ \]** ID, waktu, status, autentikasi, serta hak akses konsisten.

**\[ \]** Request, response, kesalahan, dan pertanyaan terbuka dapat ditindaklanjuti.