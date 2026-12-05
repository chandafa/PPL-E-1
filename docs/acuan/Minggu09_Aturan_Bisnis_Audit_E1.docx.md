# Template tugas minggu 9

## *Pengujian aturan bisnis utama dan jejak audit perubahan penting*

Uji aturan bisnis pada modul kelompok Anda setelah menindaklanjuti asesmen UTS. Tunjukkan hasil yang diharapkan, hasil aktual, dan perubahan data. Untuk perubahan penting, buktikan bahwa aplikasi menyimpan jejak audit yang dapat ditelusuri kembali ke tindakan pengguna.

**Kelas dan kelompok:** Kelas E — Kelompok 01 (E-1)

**Modul dan anggota:** Modul 9 (E-1: Pencatatan e-Faktur dan Pajak Proyek — ERP PT Anaheim Nimbus Universal)

• Raden Indra Prawirajaya (233040043)

• Raihan Azzani Helmawan (233040135)

• Ismail Abdul Fathan (233040070)

• Muhammad Aidil Fikri (233040059)

• Candra Kirana (233040037)

**Tanggal pengujian dan pengumpulan:** 30 November 2026, 13:00 WIB (verifikasi ulang Minggu 9 mengacu baseline integrasi P6 tanggal 31 Oktober / 3 November 2026); tenggat pengumpulan mengikuti LMS.

## **Hasil yang harus diserahkan**

1\. Laporan ini yang telah diisi, daftar aturan bisnis, dan hasil pengujian.  
2\. Source code pada commit atau tag yang pasti, petunjuk menjalankan, data fiktif, serta skrip uji bila tersedia.  
3\. Bukti perubahan data dan jejak audit, berikut temuan yang belum selesai.

## **Cakupan tugas**

Pilih minimal 3 aturan bisnis utama yang berpengaruh pada keputusan, perhitungan, status, atau hak akses. Untuk setiap aturan, uji sedikitnya satu kasus berhasil, satu kasus ditolak, dan satu kasus batas. Dengan demikian tersedia minimal 9 kasus uji. Jika kasus batas tidak berupa angka, gunakan batas waktu, transisi status, atau kondisi terakhir yang masih diizinkan.

Tunjukkan sedikitnya 2 jenis perubahan penting beserta auditnya. Contohnya persetujuan, perubahan nilai transaksi, perubahan peran, pembatalan, atau penutupan proyek. Pilih perubahan yang memang ada pada modul Anda.

## **Versi yang menjadi dasar pemeriksaan**

**URL repositori dan branch:** [https\://github.com/chandafa/PPL-E-1](https://github.com/chandafa/PPL-E-1) (Branch: dev)

**Commit SHA lengkap atau tag dan SHA hasil resolusinya:** Versi acuan demo/tugas Minggu 9: [eba9dbeeab0d507ac74e7ac969db3dc920af50a6](https://github.com/chandafa/PPL-E-1/commit/eba9dbeeab0d507ac74e7ac969db3dc920af50a6) (short: eba9dbe, branch dev).

Matriks bukti historis vs versi demo (tindak lanjut Review UTS; selengkapnya di [docs/MATRIK\_HISTORY\_ACTUAL\_TC01\_TC09.md](https://github.com/chandafa/PPL-E-1/blob/dev/docs/MATRIK_HISTORY_ACTUAL_TC01_TC09.md)):

• Bukti HTTP integrasi P6 ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)): SHA historis [19334bc](https://github.com/chandafa/PPL-E-1/commit/19334bc).

• Kontrak OpenAPI v0.2.1 ([openapi.yaml](https://github.com/chandafa/PPL-E-1/blob/dev/openapi.yaml)): SHA [b3713bc](https://github.com/chandafa/PPL-E-1/commit/b3713bc).

• Pengujian operasi & validasi P5: SHA [ea57e08](https://github.com/chandafa/PPL-E-1/commit/ea57e0851a5d087d8b1da919eff74e0fa72b7164); demo alur lokal P4: SHA [90e2a44](https://github.com/chandafa/PPL-E-1/commit/90e2a44187c652552d8738908a47635b4f23f0e0).

**Lingkungan dan cara menjalankan:** Runtime & Basis Data: PHP 8.4.24, Laravel 13, PostgreSQL 18 (DB: e1\_pajak), Composer, dan Node.js. Konfigurasi .env utama: APP\_URL=http\://127.0.0.1:8087, D2\_DRIVER=http, E1\_DEV\_LOGIN=false.

Urutan perintah (rujukan: [README.md](https://github.com/chandafa/PPL-E-1/blob/dev/README.md) & docs/integrasi/UJI\_KELOMPOK.md):

1\. composer install — memasang dependensi PHP/Laravel.

2\. composer integration — melakukan clone F-1 & D-2, migrasi, dan seed data awal.

3\. php artisan migrate:fresh \--seed — memulihkan database ke kondisi awal.

4\. composer integration run — menyalakan E-1 (8087), F-1 (4100), dan D-2 (8026) serentak.

5\. php artisan test — menjalankan 219 pengujian otomatis.

**Layanan pasangan:** 

1. F-1 Identitas & Akses ([Izra29/PPL\_F1](https://github.com/Izra29/PPL_F1), commit [0feb37a](https://github.com/Izra29/PPL_F1/commit/0feb37a574315462da75e1c3bd869dc6869211d5), port 4100\) — Mode: API NYATA untuk POST /auth/login dan GET /accounts/{accountId}/role.

2. D-2 Kontrak Komersial & Invoice ([eldyfg/PPL-D-2](https://github.com/eldyfg/PPL-D-2), commit [b93fc4d](https://github.com/eldyfg/PPL-D-2/commit/b93fc4dd8730350c9f9e9b0047a7482f22784839), port 8026\) — Mode: ADAPTER HTTP dengan DATA DUMMY/MOCK pada GET /api/v1/invoices/{invoiceId} (inv-demo-sample & inv-demo-001 \-\> prj-demo-001), karena GET /api/v1/invoices masih mengembalikan 405 dan D-2 masih memakai mock D-1.

3. E-2 Arus Kas & Dasbor Keuangan (konsumen hilir) — E-1 menyediakan API NYATA GET /api/v1/tax/summary (API-KE01-10), namun uji gabung langsung dari UI E-2 belum dilakukan (diuji via HTTP runner E-1).

Gunakan data fiktif. Samarkan token, kata sandi, dan data pribadi pada seluruh bukti. Bukti dari versi lain harus diberi label dan tidak menjadi bukti lulus versi tugas ini.

# **Aturan bisnis dan tindak lanjut UTS**

Tulis aturan sebagai kondisi yang dapat diuji. Cantumkan rujukan PRD, SOP, atau keputusan dosen/mitra. Jika aturan belum pasti, tulis asumsi yang dipakai dan pertanyaan yang masih perlu dijawab.

| ID aturan dan prioritas | Aturan dan rujukan | Dampak dan kasus uji |
| :---- | :---- | :---- |
| BR-01 Prioritas: P0 (Kritis) | Jika pengguna berwenang (Admin/CEO/COO) menyimpan Faktur Pajak Keluaran untuk satu invoice D-2, maka invoiceId wajib valid pada D-2, belum memiliki faktur aktif lain (relasi ketat 1 invoice : 1 faktur aktif), dan nomor NSFP wajib unik di seluruh sistem. Pratinjau ekstraksi PDF (API-KE01-01) tidak boleh menulis data ke basis data. Pengecualian: faktur pengganti (REPLACEMENT) diperbolehkan memakai invoiceId sama bila menunjuk replacesTaxInvoiceId faktur asal sehingga faktur asal otomatis menjadi non-aktif. Rujukan: [Jawaban Mitra Q-02, Q-04, Q-07](https://drive.google.com/file/d/1dk_RnJZ-aUo-KGU2TEUe_EMr5ReXCRvP/view?usp=drivesdk), [Backlog BL-01/02](https://drive.google.com/file/d/1g5nK9LHTrn4St3Ik0SVRb4j3MH5hOLRh/view?usp=drivesdk), [Spesifikasi Fitur v0.2](https://drive.google.com/file/d/1ZAMZewtkPB7VdO40fNjXw65Ucg7ooK2O/view?usp=drivesdk). | Dampak: mencegah faktur pajak ganda atas satu invoice proyek serta mencegah pencatatan faktur tanpa referensi komersial D-2 pada tabel faktur\_pajak, item\_faktur, riwayat\_perubahan\_faktur, dan berkas PDF. Kasus uji: TC-01, TC-02, TC-03. |
| BR-02 Prioritas: P0 (Paling Berisiko) | Jika pengguna berwenang mencatat pembayaran pajak bulanan (API-KE01-08), maka billingId dan NTPN wajib unik, total akumulasi setoran tidak boleh melebihi total PPN faktur aktif pada masa pajak terkait (selisih \= amountPaid \- totalPpn \<= 0), dan pembayaran tanpa NTPN serta PDF bukti bayar disimpan sebagai Draft (INCOMPLETE). Transisi status menjadi Terkonfirmasi (CONFIRMED) melalui API-KE01-11 hanya diizinkan bila NTPN dan PDF bukti pembayaran keduanya dilengkapi. Rujukan: [Jawaban Mitra Q-02, Q-09, Q-10](https://drive.google.com/file/d/1dk_RnJZ-aUo-KGU2TEUe_EMr5ReXCRvP/view?usp=drivesdk), [Backlog BL-06](https://drive.google.com/file/d/1g5nK9LHTrn4St3Ik0SVRb4j3MH5hOLRh/view?usp=drivesdk), [Kontrak API Final v0.3](https://drive.google.com/file/d/19XI58jcL5sBBR0OIDVWx30C77aKZRUE_/view?usp=drivesdk), [Laporan Operasi P5](https://drive.google.com/file/d/1HlksZ5H7ObF1MUSy7oWOhWx_jz6tRbaI/view?usp=drivesdk) (VAL-03 s.d. VAL-05). | Dampak: menjaga akurasi kas pajak bulanan, mencegah status lunas palsu tanpa bukti setor negara (NTPN \+ PDF), mencegah duplikasi billing/NTPN, dan mencegah kelebihan setor sebelum aturan Q-24 diputuskan. Kasus uji: TC-04, TC-05, TC-06. |
| BR-03 Prioritas: P0 (Kritis) | Jika permintaan mengakses endpoint /api/v1/... pada E-1, maka middleware E-1 wajib memverifikasi tanda tangan JWT HS256 dan waktu exp, lalu memeriksa status akun aktif dan kode peran terkini ke layanan F-1 (GET /accounts/{accountId}/role). Hanya peran ADMIN, CEO, dan COO dengan akun aktif yang diizinkan (HTTP 200); tanpa token/token rusak ditolak 401; peran lain (EMPLOYEE/CTO) atau akun nonaktif ditolak 403; layanan F-1 mati ditolak 503 tanpa fallback. Rujukan: [Jawaban Mitra Q-01](https://drive.google.com/file/d/1dk_RnJZ-aUo-KGU2TEUe_EMr5ReXCRvP/view?usp=drivesdk), [Backlog BL-09](https://drive.google.com/file/d/1g5nK9LHTrn4St3Ik0SVRb4j3MH5hOLRh/view?usp=drivesdk), [Laporan Integrasi P6](https://drive.google.com/file/d/1nZW0jPeRRuST0pKYaet3FhUuNnwkmtNk/view?usp=drivesdk). | Dampak: melindungi seluruh data perpajakan, berkas PDF e-Faktur/NTPN, dan hak koreksi maupun pembayaran agar hanya dapat diakses aktor berwenang yang terverifikasi nyata di F-1. Kasus uji: TC-07, TC-08, TC-09. |

## **Penjelasan aturan yang paling berisiko**

**ID aturan dan alasan prioritas:** BR-02 (Pembayaran Pajak Dua Tahap, Keunikan Billing/NTPN, & Batas Setoran \<= PPN) ditetapkan sebagai aturan paling berisiko. Jika validasi ini gagal, sistem dapat meloloskan status pelaporan CONFIRMED tanpa NTPN dan bukti setor bank, menggandakan kode billing/NTPN antar masa pajak, atau mencatat kelebihan setor yang merusak akurasi selisih PPN pada Rekap Bulanan (UI-KE01-04) serta API Ringkasan Pajak untuk dasbor keuangan E-2 (API-KE01-10).

**Syarat awal dan aktor:** Aktor berwenang adalah ADMIN, CEO, atau COO yang terautentikasi nyata melalui JWT F-1 (mis. super.admin atau yuril.salsabila). Syarat awal: pada masa pajak 2026-10 telah tersimpan minimal satu Faktur Pajak Keluaran aktif berstatus NORMAL (taxInvoiceId: 01a190ea-205e-729b-b1d4-5487aab66f6b, total PPN aktif Rp 11.000.000,00), sehingga status awal rekap adalah NOT\_RECORDED dengan selisih \-Rp 11.000.000,00.

**Hasil yang benar:** Rumus perhitungan: paymentDifference \= totalAmountPaid \- totalPpnAktif (satuan Rupiah, string decimal(18,2) tanpa pembulatan paksa ke ribuan; timestamp server ISO 8601 UTC RFC 3339, tampilan zona Asia/Jakarta).

• Tahap 1 (POST /api/v1/tax-payments, amountPaid 5500000.00 \+ e-billing.pdf tanpa NTPN): menghasilkan status INCOMPLETE dan paymentDifference \-5500000.00.

• Tahap 2 (PATCH /api/v1/tax-payments/{id}, ntpn \+ bukti-pembayaran.pdf): mengubah status menjadi CONFIRMED dan mencatat 2 baris audit persisten di tabel riwayat\_perubahan\_pembayaran.

**Kasus batas dan pengecualian:** 

1. Nilai tepat di batas atas sisa PPN (amountPaid \= 5500000.00, selisih \= 0.00) diizinkan.

2. Nilai tepat melewati batas sebesar Rp 0,01 (amountPaid \= 5500000.01, selisih \= \+0.01 pada TC-06) wajib ditolak HTTP 400 INVALID\_PAYMENT.

3. Pengiriman NTPN tanpa paymentProofFile (VAL-03) wajib ditolak HTTP 400 dan mempertahankan status INCOMPLETE.

4. Penggunaan ulang billingId atau NTPN yang sudah terdaftar (TC-05) wajib ditolak HTTP 409 DUPLICATE\_NTPN / DUPLICATE\_BILLING\_ID.

5. Masa pajak tanpa faktur aktif menampilkan kewajiban PPN Rp 0,00.

**Asumsi dan konfirmasi:** Asumsi sementara: kelebihan setor lintas masa pajak belum diperbolehkan (selisih wajib \<= 0\) sambil menunggu jawaban final mitra atas Q-24/OPEN-06 ([Pertanyaan Mitra v0.3](https://drive.google.com/file/d/15WnSkbXFUHii85p2ANPv5PMkGX2bPTfU/view?usp=drivesdk): mekanisme kompensasi lebih/kurang bayar antar masa pajak), sedangkan kesetaraan hak penuh Admin, CEO, dan COO menunggu konfirmasi Q-19/OPEN-01. Pihak penjawab: Mitra (PT Anaheim Nimbus Universal) & Dosen Pengampu; status keputusan: Terbuka.

## **Perbaikan dari asesmen UTS**

| Temuan dan rujukan | Perbaikan dan penanggung jawab | Bukti penyelesaian |
| :---- | :---- | :---- |
| **UTS-E1-01 ([Review UTS hlm. 2](https://drive.google.com/file/d/1UqOpD0D4-aGDQY5uPWcVnnBn4JH58_11/view?usp=drivesdk))** Bukti P6 memakai SHA historis 19334bc, sedangkan versi demo UTS memakai eba9dbe; dosen meminta dibuat matriks versi demo dan bukti historis. | Menyusun matriks pemetaan versi demo (eba9dbe) terhadap SHA historis (19334bc, b3713bc, ea57e08, 90e2a44) pada [docs/MATRIK\_HISTORY\_ACTUAL\_TC01\_TC09.md](https://github.com/chandafa/PPL-E-1/blob/dev/docs/MATRIK_HISTORY_ACTUAL_TC01_TC09.md), melabeli seluruh bukti historis secara eksplisit, serta menjalankan uji ulang aktual TC-01 s.d. TC-09 pada branch dev (docs/HASIL\_UJI\_AKTUAL\_TC01\_TC09.md, 1 Des 2026\) beserta bukti tangkapan layar dan video terbaru di folder B-07 dan A-09.png. Penanggung jawab: Candra Kirana. | Tercatat pada Bagian 'Versi yang menjadi dasar pemeriksaan', Indeks Bukti B-01 s.d. B-08, [docs/MATRIK\_HISTORY\_ACTUAL\_TC01\_TC09.md](https://github.com/chandafa/PPL-E-1/blob/dev/docs/MATRIK_HISTORY_ACTUAL_TC01_TC09.md), docs/HASIL\_UJI\_AKTUAL\_TC01\_TC09.md, serta bukti uji ulang Minggu 9 pada [B-07](https://drive.google.com/drive/folders/1HY3umYrDYR8EmY_KVyJveQms30jmCXm2?usp=drive_link) dan [A-09.png](https://drive.google.com/file/d/10UY_hbGaLVuWnAHjAzULF_sIlXfuwkep/view?usp=sharing). Status: Selesai didokumentasikan dan diverifikasi ulang live pada port 8087 (9/9 TC lulus; koreksi errorCode TC-09 pada live dev: F1\_ACCOUNT\_BLOCKED). |
| **UTS-E1-02 ([Review UTS hlm. 2](https://drive.google.com/file/d/1UqOpD0D4-aGDQY5uPWcVnnBn4JH58_11/view?usp=drivesdk))** D-2 masih memakai mock D-1 (referensi proyek internal D-2) dan belum menyediakan daftar seluruh invoice (GET /api/v1/invoices \-\> 405); dosen meminta penjelasan asal data pada setiap layanan. | Memisahkan secara transparan asal data setiap layanan: (1) E-1 (port 8087): PostgreSQL e1\_pajak berisi 6 tabel inti pajak & audit asli (plus 6 tabel snapshot referensi D-2 khusus mode D2\_DRIVER=mock); (2) F-1 (port 4100): API login & cek peran JWT HS256 nyata pada server Node demo berbasis penyimpanan memori (seed JSON); (3) D-2 (port 8026): detail invoice diambil nyata via HTTP GET /api/v1/invoices/{invoiceId} (katalog ID lokal read-only dari DB D-2 via IntegrationCatalog), sementara referensi proyek D-1 di dalam D-2 masih mock (D1ProjectServiceClient); (4) E-2: konsumen hilir API-KE01-10 (belum uji gabung UI). Penanggung jawab: Raden Indra Prawirajaya & Ismail Abdul Fathan. | Asal data seluruh layanan sudah selaras pada [manifest.json](https://drive.google.com/file/d/1iahPiGRxKukjuI4pA1pEX4E_q_dmSs9G/view?usp=drivesdk) (B-04), [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk) (B-01), docs/integrasi/README.md, docs/integrasi/TEMUAN\_F1\_D2.md, [Laporan Asesmen 1 P7](https://drive.google.com/file/d/1oIelP78Pxm76l7V9Qu1ZCvXft5Wj6WZG/view?usp=drivesdk), dan [BKT-01.png](https://drive.google.com/file/d/11BozvlrFdTq85ZgVEAcKM6Fw-oEdc_P7/view?usp=drive_link) (B-07).  Status: Selesai diselaraskan. |
| **UTS-E1-03 ([Review UTS hlm. 2](https://drive.google.com/file/d/1UqOpD0D4-aGDQY5uPWcVnnBn4JH58_11/view?usp=drivesdk))** Dosen meminta dokumentasi keputusan bersama kelompok F-1, D-2, dan E-2 untuk temuan integrasi yang masih terbuka (F1-INT-01/02, D2-REQ-01/02, D2-INT-01, E2-REVIEW). | Mendokumentasikan status kesepakatan dan tindak lanjut lintas kelompok: (1) F-1: profil pengecualian lokal iss/aud dipertahankan sementara (F1-INT-01) dan proteksi Bearer token pada mutasi POST/PUT /accounts diajukan ke tim F-1 (F1-INT-02); (2) D-2: E-1 memakai input ID / katalog read-only lokal dan clientId=null sampai GET /api/v1/invoices & atribut clientId tersedia (D2-REQ-01/02), serta penerapan verifikasi signature/exp/roleCode JWT pada middleware D-2 dikoordinasikan bersama tim D-2 & F-1 (D2-INT-01); (3) E-2: skema API-KE01-10 telah disetujui pada review kontrak, menunggu sesi uji gabung langsung dari UI E-2 (E2-REVIEW). Penanggung jawab: Raihan Azzani Helmawan & Candra Kirana. | Terdokumentasi pada docs/integrasi/TEMUAN\_F1\_D2.md (B-08), [Laporan Integrasi P6](https://drive.google.com/file/d/1nZW0jPeRRuST0pKYaet3FhUuNnwkmtNk/view?usp=drivesdk), [Tugas OpenAPI P3](https://drive.google.com/file/d/1yqg9fxSGf4G3OoY3yNVLkerI0hVK5tNM/view?usp=drivesdk), [Laporan Asesmen 1 P7](https://drive.google.com/file/d/1oIelP78Pxm76l7V9Qu1ZCvXft5Wj6WZG/view?usp=drivesdk), [Log Diskusi dan Kesepakatan Lintas Kelompok](https://docs.google.com/document/d/1N99JLasZUexTLBGJthoFIumdUC-BvhbZ/edit?usp=sharing&ouid=108165423778243013728&rtpof=true&sd=true) dan Tabel 'Temuan yang masih terbuka'. Status: Terdokumentasi sebagai isu terbuka lintas layanan; menunggu rilis & konfirmasi tertulis bersama F-1/D-2/E-2. |

## **Perubahan rancangan**

**Rancangan sebelumnya dan revisi:** Pada rancangan awal P2–P4, sistem belum memvalidasi batas maksimal jumlah setoran agar tidak melebihi sisa kewajiban PPN hingga ketelitian desimal Rp 0,01, belum memisahkan tabel audit khusus pembayaran (baru merancang ENT-KE01-05 RiwayatPerubahanFaktur), dan mewajibkan klaim JWT iss/aud secara kaku.

Revisi rancangan yang diterapkan hingga Minggu 9:

1. Menambahkan validasi server-side keunikan billingId/NTPN (409 DUPLICATE\_NTPN / DUPLICATE\_BILLING\_ID) dan batas akumulasi setor \<= total PPN aktif (400 INVALID\_PAYMENT bila lebih Rp 0,01).

2. Menambahkan tabel append-only riwayat\_perubahan\_pembayaran mendampingi riwayat\_perubahan\_faktur dalam satu transaksi DB::transaction.

3. Menerapkan profil verifikasi JWT lokal eksplisit untuk F1-INT-01 dengan tetap memanggil GET /accounts/{accountId}/role ke F-1.

4. Menyatukan penyalaan 3 layanan ke perintah composer integration dan composer integration run.

**Alasan dan dampak:** Revisi diperlukan untuk menutup celah integritas finansial pada fitur pembayaran (FTR-KE01-05), memenuhi syarat jejak audit dua perubahan penting pada Minggu 9 (faktur dan pembayaran), serta menjaga integrasi nyata F-1 (port 4100\) berjalan stabil tanpa silent fallback. Dampak: seluruh 11 operasi API tetap kompatibel mundur 100% terhadap [openapi.yaml v0.2.1](https://github.com/chandafa/PPL-E-1/blob/dev/openapi.yaml) (21 respons JSON & 2 biner lulus di [validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk)) dan seluruh 219 uji regresi otomatis lulus.

# **Pelaksanaan pengujian aturan bisnis**

Salin kartu berikut untuk setiap kasus uji. Isi hasil aktual setelah menjalankan aplikasi. Penolakan input yang sesuai aturan dapat berstatus Lulus. Pengujian UI perlu disertai bukti bahwa server juga menolak tindakan yang tidak diizinkan.

## **Kartu kasus uji — TC-01 (BR-01: Berhasil)**

**ID kasus dan ID aturan:** TC-01; BR-01; Berhasil — Simpan Faktur Pajak Keluaran valid yang tertaut ke invoice D-2.

**Penguji dan waktu:** Raden Indra Prawirajaya (233040043) — 30 November 2026, 13:10 WIB (baseline log P6: 31 Oktober 2026, 07:43:45 UTC / 14:43:45 WIB).

**Prasyarat:** DB PostgreSQL e1\_pajak bersih hasil php artisan migrate:fresh \--seed; layanan E-1 (port 8087, D2\_DRIVER=http, E1\_DEV\_LOGIN=false), F-1 (port 4100, 0feb37a), dan D-2 (port 8026, b93fc4d dengan data dummy inv-demo-sample \-\> prj-demo-001) aktif; aktor login COO yuril.salsabila / ADMIN super.admin (accountId: 01929b4a-6e2a-7b3f-8c71-0ab4e3d9f2a1); fixture input/efaktur.pdf tersedia.

**Input dan langkah:** 

1. Login melalui UI (http\://127.0.0.1:8087) atau POST /api/auth/f1/login dengan akun berwenang untuk memperoleh Bearer JWT F-1.

2. Buka layar UI-KE01-02 (Catat e-Faktur Keluaran), pilih/isi invoiceId=inv-demo-sample, dan unggah input/efaktur.pdf (NSFP 010.000-26.66000101, tanggal 2026-10-11, DPP 100000000.00, PPN 11000000.00, item 620100).

3. Klik 'Periksa PDF' (POST /api/v1/tax-invoices/extractions), lalu klik 'Simpan Faktur' (POST /api/v1/tax-invoices/outgoing, multipart/form-data).

4. Muat ulang halaman atau panggil GET /api/v1/tax-invoices/{taxInvoiceId} untuk memastikan data persisten.

**Hasil yang diharapkan:** HTTP 200 OK ('Faktur tersimpan'); terbentuk taxInvoiceId UUID v7 berstatus NORMAL yang tertaut ke invoiceId=inv-demo-sample dan projectId=prj-demo-001, DPP=100000000.00, PPN=11000000.00, PPnBM=0.00, 1 baris item\_faktur, berkas PDF tersimpan di storage, serta 1 baris audit CREATE tercatat pada tabel riwayat\_perubahan\_faktur.

**Hasil aktual:** Baseline SHA historis 19334bc (langkah UI-02): HTTP 200 OK; taxInvoiceId=01a190ea-205e-729b-b1d4-5487aab66f6b, status=NORMAL, projectId=prj-demo-001, createdByAkunId=01929b4a-6e2a-7b3f-8c71-0ab4e3d9f2a1, pdfUri=/files/tax/e-faktur/01a190ea-205e-729b-b1d4-5487aab66f6b.pdf; audit CREATE tercatat (auditId=01a190ea-208e-73af-9bd3-ffd8b6a7ee9e). Perubahan state: faktur\_pajak 0 \-\> 1, item\_faktur 0 \-\> 1, riwayat\_perubahan\_faktur 0 \-\> 1\.

**Bukti:** B-01 ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk) langkah UI-02, requestId: E1-P6-UI-9c04bf19-a20d-4ec4-b6d9-ebc348c8f65e, SHA historis 19334bc); B-02 ([A-02.png](https://drive.google.com/file/d/1V6ruDY7EHKqn2fuucktdJ_-snZmLIf1T/view?usp=drivesdk), [A-03.png](https://drive.google.com/file/d/1LcHOmWSgYuZOU-NloOsPhTjO2jgllrHr/view?usp=drivesdk)); catatan: sumber invoice D-2 memakai data dummy inv-demo-sample.

**Status dan tindak lanjut:** Lulus (baseline historis 19334bc; diverifikasi ulang pada eba9dbe oleh Raden); ID bug: Tidak ada.

## **Kartu kasus uji — TC-02 (BR-01: Ditolak)**

**ID kasus dan ID aturan:** TC-02; BR-01; Ditolak — Penolakan duplikasi invoice berfaktur aktif atau NSFP duplikat.

**Penguji dan waktu:** Raden Indra Prawirajaya (233040043) — 30 November 2026, 13:15 WIB (baseline log P6: 31 Oktober 2026, 07:43:50 UTC / 14:43:50 WIB).

**Prasyarat:** Kondisi lanjutan setelah TC-01: invoiceId=inv-demo-sample sudah memiliki 1 faktur aktif (taxInvoiceId=01a190ea-205e-729b-b1d4-5487aab66f6b, NSFP 010.000-26.66000101, status NORMAL); Bearer JWT F-1 aktif.

**Input dan langkah:** 

1. Kirim request langsung ke API POST http\://127.0.0.1:8087/api/v1/tax-invoices/outgoing (multipart/form-data) dengan Authorization: Bearer \<token-F1\>, invoiceId=inv-demo-sample, dan eFakturFile=input/efaktur.pdf (NSFP 010.000-26.66000101) — melewati pembatas UI.

2. Bandingkan jumlah baris dan hash SHA-256 seluruh 6 tabel DB serta direktori berkas PDF sebelum dan sesudah request.

**Hasil yang diharapkan:** HTTP 409 Conflict dengan errorCode INVOICE\_ALREADY\_HAS\_ACTIVE\_TAX\_INVOICE (atau DUPLICATE\_NSFP bila invoice berbeda tetapi NSFP sama); tidak ada baris baru di faktur\_pajak, item\_faktur, riwayat\_perubahan\_faktur, dan tidak ada berkas PDF baru di storage.

**Hasil aktual:** Baseline SHA historis 19334bc (langkah V-01): HTTP 409 Conflict; body {"code":"409","message":"Invoice ini sudah memiliki faktur aktif","data":null,"errorCode":"INVOICE\_ALREADY\_HAS\_ACTIVE\_TAX\_INVOICE"}. Pemeriksaan stateChecks V-01 (before \== after): equal=True pada seluruh 6 tabel DB dan daftar berkas PDF (jumlah faktur tetap 1, riwayat tetap 1).

**Bukti:** B-01 ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk) langkah V-01 & stateChecks V-01, requestId: E1-P6-V-01-6dbf7f88-872f-4c17-bb88-6cb8b27b1cd6, SHA historis 19334bc); bukti video validasi NSFP duplikat historis P5 ([VAL-02.mkv](https://drive.google.com/file/d/1RgLh38b0Kad0FOUAYLYHB3IM7vMixfHG/view?usp=drivesdk)).

**Status dan tindak lanjut:** Lulus (penolakan server-side terbukti menjaga konsistensi data); ID bug: Tidak ada.

## **Kartu kasus uji — TC-03 (BR-01: Batas)**

**ID kasus dan ID aturan:** TC-03; BR-01; Batas — Pratinjau ekstraksi tepat sebelum komit (0-write) & referensi invoiceId tidak ditemukan di D-2.

**Penguji dan waktu:** Raden Indra Prawirajaya (233040043) — 30 November 2026, 13:20 WIB (baseline log P6: 31 Oktober 2026, 07:43:52 UTC / 14:43:52 WIB).

**Prasyarat:** Layanan E-1 (8087), F-1 (4100), dan D-2 (8026) aktif; Bearer JWT F-1 sah; berkas input/efaktur.pdf tersedia.

**Input dan langkah:** 

1. (Batas A — Pratinjau Tanpa Simpan): Pada DB kosong, panggil POST /api/v1/tax-invoices/extractions dengan invoiceId=inv-demo-sample & input/efaktur.pdf, lalu periksa jumlah baris pada tabel faktur\_pajak.

2. (Batas B — Referensi Tidak Ditemukan): Panggil POST /api/v1/tax-invoices/outgoing dengan invoiceId=inv-tidak-ada & input/efaktur.pdf, lalu periksa status HTTP dan hash 6 tabel DB sebelum/sesudah.

**Hasil yang diharapkan:** Batas A: HTTP 200 OK mengembalikan pratinjau ekstraksi lengkap tanpa menulis baris maupun berkas apa pun ke DB/storage (count=0). Batas B: HTTP 404 Not Found (errorCode: INVOICE\_NOT\_FOUND) karena D-2 mengembalikan 404, dan state DB/berkas tetap identik.

**Hasil aktual:** Baseline SHA historis 19334bc (UI-01 & V-02): (A) UI-01 mengembalikan HTTP 200 ('Hasil ekstraksi (belum tersimpan)') dengan stateChecks UI-01 equal=True (faktur\_pajak count tetap 0); (B) V-02 mengembalikan HTTP 404 {"code":"404","message":"Invoice tidak ditemukan","data":null,"errorCode":"INVOICE\_NOT\_FOUND"} dengan stateChecks V-02 equal=True.

**Bukti:** B-01 ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk) langkah UI-01 requestId E1-P6-UI-37937412-3535-41e8-bf95-beaef3f30e6b & V-02 requestId E1-P6-V-02-41e2452d-ab6d-4e28-94e3-6a78aaeaf580); B-07 ( [BKT-01.png](https://drive.google.com/file/d/11BozvlrFdTq85ZgVEAcKM6Fw-oEdc_P7/view?usp=drive_link)).

**Status dan tindak lanjut:** Lulus (catatan: lookup D-2 memakai data dummy karena GET /api/v1/invoices belum tersedia); ID bug: tidak ada.

## **Kartu kasus uji — TC-04 (BR-02: Berhasil)**

**ID kasus dan ID aturan:** TC-04; BR-02; Berhasil — Pencatatan pembayaran Draft (INCOMPLETE) lalu konfirmasi NTPN & bukti bayar menjadi CONFIRMED.

**Penguji dan waktu:** Raihan Azzani Helmawan (233040135) — 30 November 2026, 13:25 WIB (baseline log P6: 31 Oktober 2026, 07:43:54 UTC / 14:43:54 WIB).

**Prasyarat:** Faktur aktif pada masa pajak 2026-10 sudah tersimpan (total PPN aktif Rp 11.000.000,00; status awal rekap NOT\_RECORDED); berkas input/e-billing.pdf (1515 bytes) dan input/bukti-pembayaran.pdf (1542 bytes) tersedia; JWT F-1 sah.

**Input dan langkah:** 

1. Buka UI-KE01-04 masa pajak 2026-10 (GET /api/v1/tax-recaps/2026-10) \-\> verifikasi totalPpn=11000000.00 dan paymentStatus=NOT\_RECORDED.

2. Buka UI-KE01-05 atau kirim POST /api/v1/tax-payments (multipart) dengan taxPeriod=2026-10, taxYear=2026, amountPaid=5500000.00, billingId=BILL-INTEGRASI-001, eBillingFile=input/e-billing.pdf (tanpa NTPN & bukti bayar).

3. Lengkapi pembayaran melalui PATCH /api/v1/tax-payments/{taxPaymentId} dengan ntpn=NTPN-INTEGRASI-001 dan paymentProofFile=input/bukti-pembayaran.pdf.

**Hasil yang diharapkan:** Langkah 2: HTTP 200 OK, taxPaymentId terbentuk, status=INCOMPLETE, paymentDifference=-5500000.00. Langkah 3: HTTP 200 OK, status berubah menjadi CONFIRMED, paymentStatus rekap menjadi CONFIRMED, serta 2 baris audit tersimpan pada riwayat\_perubahan\_pembayaran.

**Hasil aktual:** Baseline SHA historis 19334bc (E1-08 & E1-11): (1) E1-08 mengembalikan HTTP 200 {"taxPaymentId":"01a190ea-44c1-7369-9bd2-1b3319a7ccd2","status":"INCOMPLETE","taxPeriod":"2026-10","paymentDifference":"-5500000.00"}; (2) E1-11 mengembalikan HTTP 200 {"taxPaymentId":"01a190ea-44c1-7369-9bd2-1b3319a7ccd2","status":"CONFIRMED","paymentStatus":"CONFIRMED"}. State akhir: pembayaran\_pajak count=1, riwayat\_perubahan\_pembayaran count=2, kedua berkas PDF tersimpan.

**Bukti:** B-01 ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk) langkah E1-08 requestId E1-P6-E1-08-01f8458f-3e71-4bdb-ba31-0cdb6799741f & E1-11 requestId E1-P6-E1-11-6f57fc4f-5fa1-4eb4-b126-817c06b5fcb2); B-02 ([A-03.png](https://drive.google.com/file/d/1LcHOmWSgYuZOU-NloOsPhTjO2jgllrHr/view?usp=drivesdk)); B-03 ([validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk)); B-07 ([BKT-02.png](https://drive.google.com/file/d/1clfFTEFEWtKrTsr3vSCSQvGfTvItHdoE/view?usp=drive_link)).

**Status dan tindak lanjut:** Lulus (baseline historis 19334bc; diverifikasi ulang pada eba9dbe oleh Raihan); ID bug: Tidak ada.

## **Kartu kasus uji — TC-05 (BR-02: Ditolak)**

**ID kasus dan ID aturan:** TC-05; BR-02; Ditolak — Penolakan penggunaan ulang NTPN/billingId duplikat & konfirmasi tanpa bukti pembayaran.

**Penguji dan waktu:** Raihan Azzani Helmawan (233040135) — 30 November 2026, 13:30 WIB (baseline log P6: 31 Oktober 2026, 07:43:55 UTC / 14:43:55 WIB).

**Prasyarat:** Kondisi lanjutan setelah TC-04: pembayaran 01a190ea-44c1-7369-9bd2-1b3319a7ccd2 sudah tercatat dengan billingId=BILL-INTEGRASI-001 dan ntpn=NTPN-INTEGRASI-001 (status CONFIRMED).

**Input dan langkah:** 

1. Kirim POST http\://127.0.0.1:8087/api/v1/tax-payments (multipart) dengan taxPeriod=2026-10, taxYear=2026, amountPaid=5500000.00, billingId=BILL-INTEGRASI-002, ntpn=NTPN-INTEGRASI-001 (NTPN duplikat), eBillingFile=input/e-billing.pdf, dan paymentProofFile=input/bukti-pembayaran.pdf.

2. (Uji tambahan VAL-03/VAL-04): coba PATCH konfirmasi dengan ntpn terisi tanpa paymentProofFile, atau POST dengan billingId=BILL-INTEGRASI-001.

3. Periksa hash 6 tabel DB dan direktori berkas sebelum/sesudah penolakan.

**Hasil yang diharapkan:** Duplikasi NTPN ditolak HTTP 409 Conflict (DUPLICATE\_NTPN); duplikasi billingId ditolak HTTP 409 (DUPLICATE\_BILLING\_ID); konfirmasi tanpa PDF bukti bayar ditolak HTTP 400 (INVALID\_PAYMENT) tanpa mengubah data maupun menambah berkas yatim.

**Hasil aktual:** Baseline SHA historis 19334bc (langkah V-03): HTTP 409 Conflict; body {"code":"409","message":"NTPN sudah pernah digunakan","data":null,"errorCode":"DUPLICATE\_NTPN"}. Pemeriksaan stateChecks V-03: equal=True pada seluruh 6 tabel DB dan direktori PDF (pembayaran\_pajak tetap 1, riwayat\_perubahan\_pembayaran tetap 2).

**Bukti:** B-01 ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk) langkah V-03 & stateChecks V-03, requestId: E1-P6-V-03-72be8fb2-dd67-4c7a-bf7b-91d397148fcc); bukti historis P5 ([VAL-03.mkv](https://drive.google.com/file/d/1wn8zA-ac8SckHv09kbZvMhBzY58wlv7d/view?usp=drivesdk), [VAL-04.mkv](https://drive.google.com/file/d/1MbrikOBXDPQzOBNON61gCroPjuLIYUIJ/view?usp=drivesdk)).

**Status dan tindak lanjut:** Lulus (penolakan server-side terbukti konsisten); ID bug: Tidak ada.

## **Kartu kasus uji — TC-06 (BR-02: Batas)**

**ID kasus dan ID aturan:** TC-06; BR-02; Batas — Setoran tepat melewati batas sisa kewajiban PPN sebesar Rp 0,01.

**Penguji dan waktu:** Raihan Azzani Helmawan (233040135) — 30 November 2026, 13:35 WIB (baseline log P6: 31 Oktober 2026, 07:43:56 UTC / 14:43:56 WIB).

**Prasyarat:** Kondisi lanjutan setelah TC-04: total PPN aktif masa 2026-10 adalah Rp 11.000.000,00; pembayaran pertama sebesar Rp 5.500.000,00 sudah tercatat sehingga sisa maksimal yang boleh disetor adalah tepat Rp 5.500.000,00 (batas selisih \= 0.00).

**Input dan langkah:** 

1. Kirim POST http\://127.0.0.1:8087/api/v1/tax-payments (multipart) dengan taxPeriod=2026-10, taxYear=2026, amountPaid=5500000.01 (tepat Rp 0,01 di atas batas sisa PPN), billingId=BILL-INTEGRASI-003, dan eBillingFile=input/e-billing.pdf.

2. Verifikasi pesan error, status HTTP aktual, serta hash seluruh 6 tabel DB dan direktori berkas sebelum/sesudah.

**Hasil yang diharapkan:** HTTP 400 Bad Request (INVALID\_PAYMENT / OVERPAYMENT\_NOT\_ALLOWED) yang menyebutkan kelebihan setor Rp 0,01 dan sisa maksimal Rp 5.500.000,00; 0 baris baru pada pembayaran\_pajak maupun riwayat\_perubahan\_pembayaran.

**Hasil aktual:** Baseline SHA historis 19334bc (langkah V-04): HTTP 400 Bad Request; body {"code":"400","message":"Jumlah setor melebihi total PPN (lebih setor Rp 0,01). Sisa yang boleh disetor: Rp 5.500.000,00.","data":null,"errorCode":"INVALID\_PAYMENT"}. Pemeriksaan stateChecks V-04: equal=True pada seluruh 6 tabel DB & direktori PDF.

**Bukti:** B-01 ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk) langkah V-04 & stateChecks V-04, requestId: E1-P6-V-04-22bb7700-4d1b-4b01-9059-3d2ae8986b3e); bukti historis P5 ([VAL-05.mkv](https://drive.google.com/file/d/1vHxQLkF6l4X3w6Hn6jgXSdLgL0IdICRT/view?usp=drivesdk)).

**Status dan tindak lanjut:** Lulus (uji batas presisi desimal 0,01 terbukti); ID bug: Tidak ada.

## **Kartu kasus uji — TC-07 (BR-03: Berhasil)**

**ID kasus dan ID aturan:** TC-07; BR-03; Berhasil — Akses dan koreksi faktur oleh peran berwenang ADMIN/COO terverifikasi nyata di F-1.

**Penguji dan waktu:** Candra Kirana (233040037) — 30 November 2026, 13:40 WIB (baseline log P6: 31 Oktober 2026, 07:43:25–53 UTC / 14:43:25–53 WIB).

**Prasyarat:** Layanan F-1 (port 4100, 0feb37a) dan E-1 (port 8087, E1\_DEV\_LOGIN=false) aktif; akun F-1 super.admin (ADMIN) / yuril.salsabila (COO, accountId: 01929b4a-6e2a-7b3f-8c71-0ab4e3d9f2a1) berstatus aktif; faktur 01a190ea-205e-729b-b1d4-5487aab66f6b sudah tersimpan.

**Input dan langkah:** 

1. Panggil POST http\://127.0.0.1:4100/auth/login (atau via E-1 POST /api/auth/f1/login) dengan super.admin / yuril.salsabila untuk memperoleh Bearer JWT HS256.

2. Panggil GET /api/v1/tax-invoices?project=prj-demo-001 (E1-03) dan PATCH /api/v1/tax-invoices/01a190ea-205e-729b-b1d4-5487aab66f6b (E1-05) untuk mengoreksi itemName menjadi 'Jasa implementasi ERP proyek (koreksi uraian)' dengan note 'Koreksi uraian jasa pada uji integrasi lokal'.

3. Panggil GET /api/v1/tax-invoices/{id}/history (E1-06) untuk memeriksa baris audit UPDATE.

**Hasil yang diharapkan:** Middleware memverifikasi signature HS256, exp, dan GET /accounts/{id}/role ke F-1 \-\> HTTP 200 OK; daftar faktur tampil, koreksi uraian tersimpan, dan log audit UPDATE baru dengan actorAkunId=01929b4a-6e2a-7b3f-8c71-0ab4e3d9f2a1 serta beforeSnapshot/afterSnapshot tercatat.

**Hasil aktual:** Baseline SHA historis 19334bc (F1-01, E1-03, E1-05, E1-06): seluruh request mengembalikan HTTP 200 OK; E1-06 menampilkan 2 baris audit kronologis (CREATE 01a190ea-208e-73af-9bd3-ffd8b6a7ee9e dan UPDATE 01a190ea-404b-7281-8371-8bbf2ba78da5) dengan actorAkunId dari F-1 serta perubahan itemName tercatat utuh.

**Bukti:** B-01 ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk) langkah F1-01, E1-03, E1-05 requestId E1-P6-E1-05-ba376bb8-7207-47cd-813f-afe7d8c90fdf, E1-06 requestId E1-P6-E1-06-88396fa1-1dad-4af9-a045-b92b4ca10029); B-02 ( [A-05.png](https://drive.google.com/file/d/1-6RFlobhRjyQe3ew2PvlDVT7YoskyQDO/view?usp=drivesdk)); B-07 ([BKT-V-02.mkv](https://drive.google.com/file/d/1RowuqHoOfHyizJAfDGNqUyjeBw0_hLPD/view?usp=drive_link)).

**Status dan tindak lanjut:** Lulus (integrasi API NYATA F-1 terbukti; catatan klaim iss/aud); ID bug: Tidak ada.

## **Kartu kasus uji — TC-08 (BR-03: Ditolak)**

**ID kasus dan ID aturan:** TC-08; BR-03; Ditolak — Penolakan akses tanpa token/token rusak (401) dan akses peran EMPLOYEE (403).

**Penguji dan waktu:** Candra Kirana (233040037) — 30 November 2026, 13:45 WIB (baseline log P6: 31 Oktober 2026, 07:43:27–30 UTC / 14:43:27–30 WIB).

**Prasyarat:** Layanan E-1 (port 8087\) dan F-1 (port 4100\) aktif; akun peran tidak berwenang dwi.saputra (roleCode: EMPLOYEE, accountId: 01929b4a-83a1-7d55-8b12-9f7c2e4a6b10) tersedia di F-1.

**Input dan langkah:** 

1. Kirim GET http\://127.0.0.1:8087/api/v1/tax-invoices tanpa header Authorization (A-01) dan dengan token ber-signature rusak (A-02, A-04).

2. Login via POST /api/auth/f1/login memakai dwi.saputra (EMPLOYEE \-\> 200 di F-1, langkah F1-05), lalu kirim GET http\://127.0.0.1:8087/api/v1/tax-invoices menggunakan Bearer JWT milik dwi.saputra (A-03).

3. Periksa hash 6 tabel DB sebelum dan sesudah penolakan.

**Hasil yang diharapkan:** Tanpa token atau signature rusak \-\> HTTP 401 Unauthorized (UNAUTHORIZED). Token JWT sah dengan peran EMPLOYEE \-\> HTTP 403 Forbidden (FORBIDDEN, 'Pengguna sah, akses tidak cukup'). Tidak ada data bisnis berubah maupun catatan audit sukses palsu.

**Hasil aktual:** Baseline SHA historis 19334bc (A-01 s.d. A-04): A-01/A-02/A-04 mengembalikan HTTP 401 UNAUTHORIZED; A-03 mengembalikan HTTP 403 {"code":"403","message":"Pengguna sah, akses tidak cukup","data":null,"errorCode":"FORBIDDEN"}. Pemeriksaan stateChecks A-01, A-02, A-03 seluruhnya equal=True.

**Bukti:** B-01 ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk) langkah F1-05, A-01 s.d. A-04, requestId A-03: E1-P6-A-03-b203f5ab-1aed-4224-97c4-5fd99de55cb8); B-02 ([A-06.png](https://drive.google.com/file/d/1mMy2j2ZozhSYkn0KQBrMYFtxmhZPrf57/view?usp=drivesdk), [A-07.png](https://drive.google.com/file/d/1Nu8TnNB9uWMbHx7ZmfdJEyKqF_R2f4qQ/view?usp=drivesdk)); B-07 [BKT-05.png](https://drive.google.com/file/d/1Hw4Wz1SdobkedD5JB1_kbyvfHvqg9Xwg/view?usp=drive_link).

**Status dan tindak lanjut:** Lulus (penolakan 401 & 403 di server terbukti dengan integrasi nyata F-1); ID bug: Tidak ada.

## **Kartu kasus uji — TC-09 (BR-03: Batas)**

**ID kasus dan ID aturan:** TC-09; BR-03; Batas — Akun dinonaktifkan saat JWT masih berlaku (403) & layanan F-1 mati saat verifikasi (503).

**Penguji dan waktu:** Candra Kirana (233040037) — 30 November 2026, 13:50 WIB (baseline log P6: 31 Oktober 2026, 07:43:59–07:44:09 UTC / 14:43:59–14:44:09 WIB).

**Prasyarat:** Pengguna sudah memegang JWT HS256 sah dari F-1 yang belum kedaluwarsa (exp masih berlaku); layanan E-1 (port 8087\) berjalan pada mode nyata E1\_DEV\_LOGIN=false.

**Input dan langkah:** 

1. (Batas A — Revokasi Status Akun Real-Time): Nonaktifkan status akun pemegang JWT di F-1 (F1-STATUS-SETUP) atau login memakai akun nonaktif amaliyah/icha.aprilia (F1-03/04), lalu kirim GET http\://127.0.0.1:8087/api/v1/tax-invoices menggunakan JWT yang sebelumnya sah (A-05).

2. (Batas B — Layanan F-1 Mati): Pulihkan status akun, lalu hentikan proses layanan F-1 di port 4100 dan kirim GET http\://127.0.0.1:8087/api/v1/tax-invoices dengan JWT sah (A-06).

**Hasil yang diharapkan:** 

Batas A: Meskipun JWT belum expired, middleware E-1 yang mengecek GET /accounts/{id}/role ke F-1 langsung menolak dengan HTTP 403 FORBIDDEN ('Akun F-1 terkunci atau nonaktif'). 

Batas B: Saat F-1 mati, E-1 mengembalikan HTTP 503 F1\_UNAVAILABLE tanpa beralih ke mode dev/fallback dan tanpa mengubah state DB.

**Hasil aktual:** Baseline SHA historis 19334bc (A-05 & A-06): (A) A-05 mengembalikan HTTP 403 {"code":"403","message":"Akun F-1 terkunci atau nonaktif","data":null,"errorCode":"FORBIDDEN"}; (B) A-06 mengembalikan HTTP 503 {"code":"503","message":"Layanan F-1 tidak tersedia; coba kembali setelah layanan pulih","data":null,"errorCode":"F1\_UNAVAILABLE"} dengan stateChecks A-06 equal=True.

**Bukti:** B-01 ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk) langkah F1-03, F1-04, A-05 requestId E1-P6-A-05-e7e58746-fc9c-4ef3-8ffc-0be17b8df40e, A-06 requestId E1-P6-A-06-e82bfc4c-b698-43ea-99c2-fe50c7907de7); B-02 ([A-09.png](https://drive.google.com/file/d/10UY_hbGaLVuWnAHjAzULF_sIlXfuwkep/view?usp=sharing)); B-07 ([BKT-V-01.mkv](https://drive.google.com/file/d/1mo2uVqPEvD3mWB_vDFe-ab2pXMQfXY3W/view?usp=drive_link)).

**Status dan tindak lanjut:** Lulus (ketahanan batas otorisasi & fail-closed 503 terbukti); ID bug: Tidak ada.

## **Rekap pengujian**

| Kasus | Aturan | Jenis kasus | Status aktual | ID bukti atau bug |
| :---- | :---- | :---- | :---- | :---- |
| TC-01 | BR-01 | Berhasil | Lulus (baseline 19334bc; verifikasi ulang eba9dbe) | B-01 (UI-02),  B-02 (A-02, A-03) |
| TC-02 | BR-01 | Ditolak | Lulus (409 INVOICE\_ALREADY\_HAS\_ACTIVE\_TAX\_INVOICE) | B-01 (V-01, stateChecks), B-04 (VAL-02) |
| TC-03 | BR-01 | Batas | Lulus (pratinjau 0-write & 404 INVOICE\_NOT\_FOUND) | B-01 (UI-01, V-02), B-07 (BKT-01) |
| TC-04 | BR-02 | Berhasil | Lulus (Draft INCOMPLETE \-\> CONFIRMED) | B-01 (E1-08, E1-11), B-02 (A-03), B-04, B-07 BKT-02 |
| TC-05 | BR-02 | Ditolak | Lulus (409 DUPLICATE\_NTPN / 400 INVALID\_PAYMENT) | B-01 (V-03, stateChecks), B-04 (VAL-03/04) |
| TC-06 | BR-02 | Batas | Lulus (400 lebih setor tepat Rp 0,01 ditolak) | B-01 (V-04, stateChecks), B-04 (VAL-05) |
| TC-07 | BR-03 | Berhasil | Lulus (200 OK via JWT nyata F-1 & audit UPDATE) | B-01 (F1-01, E1-03, E1-05), B-02 ( A-05), B-07 (BKT-V-02) |
| TC-08 | BR-03 | Ditolak | Lulus (401 tanpa/rusak token & 403 EMPLOYEE) | B-01 (F1-05, A-01 s.d. A-04), B-02 (A-06, A-07); B-07 BKT-05 |
| TC-09 | BR-03 | Batas | Lulus (403 akun nonaktif & 503 F1\_UNAVAILABLE) | B-01 (F1-03, F1-04, A-05), B-02 (A-09), B-07 (BKT-V-01) |

**Ringkasan hasil:** Total 9 kasus uji (3 aturan bisnis × 3 jenis kasus); lulus 9 (pada baseline terverifikasi SHA 19334bc dan siap verifikasi ulang pada SHA eba9dbe); gagal 0; belum diuji 0; terhambat 0\.

Simpan hasil sebelum dan sesudah perbaikan untuk kasus yang semula gagal. Untuk dependensi API, nyatakan layanan nyata atau mock pada bukti. Keberhasilan dengan mock hanya membuktikan skenario dalam lingkungan simulasi tersebut.

# **Rancangan jejak audit**

Jejak audit adalah catatan aplikasi tentang tindakan yang mengubah data atau keputusan penting. Riwayat commit menjelaskan perubahan kode. Pada tugas ini, bukti audit harus berasal dari tindakan pada aplikasi dan tetap tersedia setelah aplikasi dijalankan ulang.

**Perubahan penting yang dicatat:** 

1. Perubahan/Koreksi & Pembatalan Faktur Pajak Keluaran pada entitas FakturPajak (ENT-KE01-01, tabel faktur\_pajak) — mencakup aksi CREATE, UPDATE (koreksi nominal/uraian item), dan STATUS\_CHANGE (CANCELLED / terganti) karena memengaruhi kewajiban PPN bulanan dan tidak boleh dihapus permanen ([Jawaban Mitra Q-05, Q-06, Q-07](https://drive.google.com/file/d/1dk_RnJZ-aUo-KGU2TEUe_EMr5ReXCRvP/view?usp=drivesdk)).

2. Pencatatan & Konfirmasi Pembayaran Pajak pada entitas PembayaranPajak (ENT-KE01-04, tabel pembayaran\_pajak) — mencakup transisi status Draft (INCOMPLETE) menjadi Terkonfirmasi (CONFIRMED) setelah pelengkapan NTPN dan PDF bukti setor bank karena menentukan status pelunasan pajak perusahaan ([Jawaban Mitra Q-10](https://drive.google.com/file/d/1dk_RnJZ-aUo-KGU2TEUe_EMr5ReXCRvP/view?usp=drivesdk)).

**Lokasi penyimpanan dan cara membaca:** Disimpan persisten di PostgreSQL 18 (database e1\_pajak) pada dua tabel append-only:

• riwayat\_perubahan\_faktur (ENT-KE01-05 pada [03\_Skema\_Data\_Awal\_E-1\_v0.1.docx](https://drive.google.com/file/d/1Vl6UN21x-PkK1vQpGa-XPpkFsqC6L5zx/view?usp=drivesdk)) — dibaca via endpoint GET /api/v1/tax-invoices/{taxInvoiceId}/history (API-KE01-06) dan ditampilkan pada tab Riwayat layar UI-KE01-03 berurutan kronologis berdasarkan changedAt.

• riwayat\_perubahan\_pembayaran — mencatat histori pembuatan dan konfirmasi pembayaran pada pembayaran\_pajak serta diverifikasi melalui pemeriksaan state database dan suite uji regresi.

| Elemen audit | Isi dan cara pembuktiannya |
| :---- | :---- |
| Identitas peristiwa | auditId berupa string UUID v7 unik yang dihasilkan server, terhubung langsung ke taxInvoiceId/taxPaymentId dan ID bukti uji B-01. |
| Waktu | Kolom changedAt (timestamp server PostgreSQL/Laravel dalam format ISO 8601 RFC 3339 UTC, ditampilkan kepada pengguna dalam zona Asia/Jakarta / WIB). |
| Pelaku | Kolom actorAkunId yang diambil langsung dari klaim accountId JWT F-1 yang telah diverifikasi tanda tangan serta status aktifnya di F-1, bukan dari input bebas klien. |
| Tindakan dan objek | Kolom action (CREATE, UPDATE, STATUS\_CHANGE) disertai objek taxInvoiceId (ENT-KE01-01) atau taxPaymentId (ENT-KE01-04) yang menautkan referensi invoiceId D-2 (inv-demo-sample) dan projectId D-1 (prj-demo-001). |
| Sebelum dan sesudah | Kolom JSON beforeSnapshot dan afterSnapshot yang menyimpan nilai field relevan sebelum dan sesudah perubahan. Token dan kata sandi tidak pernah disimpan di snapshot. |
| Hasil dan alasan | Aksi berhasil tersimpan sebagai baris audit baru beserta kolom note (alasan perubahan dari pengguna). Permintaan yang ditolak (400/401/403/404/409/503) tidak ditulis sebagai audit perubahan berhasil. |
| Korelasi | Header X-Request-ID (requestId unik per permintaan) yang dicatat pada log HTTP runner/aplikasi dan berkorelasi dengan log layanan F-1/D-2 serta timestamp changedAt pada tabel audit. |
| Asal layanan dan versi | Layanan E-1 (e1-api, PHP 8.4/Laravel 13, port 8087); versi kode dicatat bersama paket bukti pada manifest.json dan laporan (SHA demo eba9dbe, baseline historis P6 19334bc, OpenAPI v0.2.1 b3713bc). |

## **Konsistensi antara perubahan dan audit**

**Titik pencatatan:** Penulisan jejak audit ditempatkan di lapisan Service/Controller Laravel tepat di dalam blok transaksi database (DB::transaction) yang sama dengan operasi mutasi pada faktur\_pajak (POST /outgoing, PATCH /tax-invoices/{id}) dan pembayaran\_pajak (POST /tax-payments, PATCH /tax-payments/{id}). Perubahan bisnis baru dianggap selesai dan mengembalikan HTTP 200 setelah baris data bisnis dan baris audit keduanya berhasil di-commit.

**Jika pencatatan audit gagal:** Kebijakan yang dipilih adalah pembatalan otomatis transaksi basis data (rollback melalui DB::transaction): seluruh proses penyimpanan data utama (faktur\_pajak / pembayaran\_pajak) dan penulisan baris audit (riwayat\_perubahan\_faktur / riwayat\_perubahan\_pembayaran) digabung dalam satu transaksi. Apabila penulisan baris audit gagal (error), seluruh perubahan pada tabel utama ikut dibatalkan secara otomatis sehingga tidak pernah ada data berubah tanpa jejak audit. Cara uji pemulihan (AU-05): simulasikan kegagalan penulisan audit saat pengujian otomatis (PHPUnit) dan pastikan nilai tabel utama kembali seperti semula.

**Jika permintaan diulang:** Permintaan pembuatan faktur ulang pada invoice/NSFP sama ditolak idempoten-aman dengan HTTP 409 (INVOICE\_ALREADY\_HAS\_ACTIVE\_TAX\_INVOICE / DUPLICATE\_NSFP) tanpa menambah baris bisnis maupun audit. Permintaan pembuatan pembayaran ulang dengan billingId/NTPN sama ditolak HTTP 409 (DUPLICATE\_BILLING\_ID / DUPLICATE\_NTPN). Pada PATCH konfirmasi pembayaran (API-KE01-11), pengiriman ulang NTPN dan bukti yang sama menjaga status akhir tetap CONFIRMED tanpa menggandakan nominal setoran.

## **Akses dan perlindungan catatan**

**Hak membaca dan menulis:** Hak membaca: hanya pengguna berwenang (ADMIN, CEO, COO) dengan JWT F-1 aktif melalui tab Riwayat di UI-KE01-03 atau GET /api/v1/tax-invoices/{taxInvoiceId}/history (peran EMPLOYEE/CTO ditolak 403). Hak menulis: pengguna berwenang (ADMIN, CEO, COO) memang memicu pencatatan audit ketika melakukan aksi buat, koreksi, pembatalan faktur, atau pencatatan/konfirmasi pembayaran; namun baris auditnya ditulis otomatis oleh sistem backend E-1 di dalam transaksi tersebut. Pengguna (termasuk ADMIN, CEO, dan COO) tidak dapat mengubah, menimpa, atau menghapus catatan audit yang sudah tersimpan karena tidak ada endpoint PUT, PATCH, maupun DELETE untuk tabel riwayat (bersifat append-only / hanya tambah).

**Data yang dikecualikan atau disamarkan:** Bearer token JWT, kata sandi login F-1, secret key HS256, dan kredensial database dikecualikan dan disamarkan sebagai \[REDACTED\] pada seluruh log bukti (bukti-http.json). Selain itu, endpoint hilir GET /api/v1/tax/summary (API-KE01-10) untuk E-2 tidak pernah mengekspos riwayat audit, URI PDF e-Faktur, kode billing, maupun NTPN (sesuai Q-22).

Penolakan tindakan harus menjaga data bisnis tetap sama. Jika sistem mencatat percobaan yang ditolak, gunakan hasil ditolak dan jangan mencatatnya sebagai perubahan berhasil. Jelaskan bila catatan penolakan berada pada log keamanan terpisah.

# **Pembuktian audit dan paket bukti**

Jalankan pemeriksaan berikut pada versi tugas. Cantumkan hasil aktual, bukan rencana. Untuk skenario yang belum dapat dijalankan, jelaskan hambatan dan pekerjaan yang masih diperlukan.

| ID | Pemeriksaan | Hasil dan bukti |
| :---- | :---- | :---- |
| AU-01 | Perubahan penting pertama berhasil. Cocokkan aktor, objek, waktu, nilai sebelum/sesudah dan ID peristiwa. | Status: Lulus (baseline 19334bc; verifikasi ulang eba9dbe oleh Aidil). TC terkait: TC-07 (E1-05 \-\> E1-06); Bukti: B-01 ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)). Verifikasi: aktor 01929b4a-6e2a-7b3f-8c71-0ab4e3d9f2a1, objek 01a190ea-205e-729b-b1d4-5487aab66f6b, waktu 2026-10-31T07:43:53Z, auditId 01a190ea-404b-7281-8371-8bbf2ba78da5, before/after itemName cocok 100%. |
| AU-02 | Perubahan penting kedua berhasil. Buktikan hubungan aksi dengan catatan auditnya. | Status: Lulus (baseline 19334bc; verifikasi ulang eba9dbe oleh Raihan). TC terkait: TC-04 (E1-08 \-\> E1-11); Bukti: B-01 (E1-08, E1-11), B-02 (A-03), B-04, B-07 BKT-02 Verifikasi: transisi pembayaran 01a190ea-44c1-7369-9bd2-1b3319a7ccd2 dari INCOMPLETE ke CONFIRMED tercatat menghasilkan 2 baris persisten di riwayat\_perubahan\_pembayaran (sha256: 44c4c18820d0656e...). |
| AU-03 | Peran tanpa izin atau transisi tidak sah ditolak. Periksa bahwa data tetap dan tidak ada audit sukses palsu. | Status: Lulus; TC terkait: TC-02, TC-05, TC-06, TC-08, TC-09. Respons aktual: 403 FORBIDDEN (A-03/A-05), 401 UNAUTHORIZED (A-01/A-02), 409 DUPLICATE\_NTPN (V-03), 400 INVALID\_PAYMENT (V-04). Verifikasi: seluruh 10 stateChecks pada [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk) membuktikan hash SHA-256 tabel bisnis dan kedua tabel audit identik sebelum/sesudah (0 audit sukses palsu). |
| AU-04 | Baca audit setelah aplikasi dijalankan ulang. Uji akses pembaca serta penolakan ubah/hapus oleh pengguna biasa. | Status: Lulus (verifikasi ulang live pada eba9dbe oleh Ismail; bukti: B-07 [BKT-V-03.mkv](https://drive.google.com/file/d/1I8xumGYduhjKmDhq1TIFcqsp-CoRWEuV/view?usp=drivesdk)). Verifikasi: persistensi catatan audit di PostgreSQL e1\_pajak tetap terbaca utuh setelah aplikasi dijalankan ulang ([Laporan Integrasi P6](https://drive.google.com/file/d/1nZW0jPeRRuST0pKYaet3FhUuNnwkmtNk/view?usp=drivesdk), B-01); akses baca oleh peran EMPLOYEE ditolak HTTP 403 (A-03); sedangkan upaya ubah atau hapus catatan audit oleh pengguna (baik pengguna biasa maupun ADMIN/CEO/COO) memang ditolak secara desain karena tabel audit bersifat append-only (tidak menyediakan endpoint PUT/PATCH/DELETE pada /api/v1/tax-invoices/{id}/history, sehingga permintaan DELETE/PATCH ke rute tersebut ditolak HTTP 405 Method Not Allowed). |
| AU-05 | Simulasikan kegagalan penulisan audit secara terkendali. Periksa kebijakan rollback/pemulihan dan state akhir. | Status: Lulus pada mekanisme transaksi DB::transaction (uji PHPUnit/Feature oleh Aidil). Simulasi & hasil: saat exception penulisan ke model riwayat/audit dipicu, transaksi otomatis rollback sehingga nilai tabel utama tidak berubah. Keterbatasan: tangkapan log khusus fault-injection Minggu 9 perlu dilampirkan di folder bukti/tests saat uji ulang. |
| AU-06 | Jika alur mendukung retry, kirim ulang permintaan dan periksa perubahan serta auditnya. | Status: Lulus; TC terkait: TC-02 (V-01) & TC-05 (V-03) pada [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk). Hasil: pengiriman ulang POST /outgoing untuk invoice sama dan POST /tax-payments dengan NTPN sama ditolak HTTP 409 tanpa duplikasi data/audit; pengiriman ulang PATCH /tax-payments/{id} menjaga status akhir tetap CONFIRMED. |

## **Rangkaian bukti perubahan penting 1 — Koreksi Faktur Pajak Keluaran (AU-01)**

**Kasus dan objek:** TC-07; AU-01; taxInvoiceId: 01a190ea-205e-729b-b1d4-5487aab66f6b (NSFP: 010.000-26.66000101, invoiceId: inv-demo-sample, projectId: prj-demo-001); Aktor: super.admin / yuril.salsabila (accountId: 01929b4a-6e2a-7b3f-8c71-0ab4e3d9f2a1, peran: ADMIN/COO via F-1).

**Sebelum tindakan:** ItemFaktur kode 620100 memiliki itemName='Jasa implementasi ERP proyek', DPP=100000000.00, PPN=11000000.00, status=NORMAL; tabel riwayat\_perubahan\_faktur memiliki 1 baris (CREATE, auditId: 01a190ea-208e-73af-9bd3-ffd8b6a7ee9e). ID bukti: B-01 ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk) langkah UI-02 & E1-04).

**Permintaan dan respons:** PATCH http\://127.0.0.1:8087/api/v1/tax-invoices/01a190ea-205e-729b-b1d4-5487aab66f6b (body: changes.items\[0\].itemName='Jasa implementasi ERP proyek (koreksi uraian)', note='Koreksi uraian jasa pada uji integrasi lokal'); requestId: E1-P6-E1-05-ba376bb8-7207-47cd-813f-afe7d8c90fdf; status HTTP aktual: 200 OK ('Faktur diperbarui'). ID bukti: B-01 (langkah E1-05).

**Sesudah tindakan:** ItemFaktur kode 620100 tersimpan dengan itemName='Jasa implementasi ERP proyek (koreksi uraian)', DPP tetap 100000000.00, PPN tetap 11000000.00, status tetap NORMAL; tabel riwayat\_perubahan\_faktur bertambah menjadi 2 baris (sha256: 762ae4379621f50f60911704ae4ee7fd878e9dfd72b7e47a92709b431eb4bd76). ID bukti: B-01 (langkah E1-06 & finalState).

**Catatan audit:** eventId/auditId: 01a190ea-404b-7281-8371-8bbf2ba78da5; waktu: 2026-10-31T07:43:53Z; actorId: 01929b4a-6e2a-7b3f-8c71-0ab4e3d9f2a1; aksi: UPDATE; objectId: 01a190ea-205e-729b-b1d4-5487aab66f6b; before: itemName='Jasa implementasi ERP proyek' \-\> after: itemName='Jasa implementasi ERP proyek (koreksi uraian)'; note: 'Koreksi uraian jasa pada uji integrasi lokal'; hasil: Berhasil (200 OK); correlationId: E1-P6-E1-05-ba376bb8-7207-47cd-813f-afe7d8c90fdf (diverifikasi via GET /history pada E1-06).

## **Rangkaian bukti perubahan penting 2 — Konfirmasi Pembayaran Pajak Draft ke Terkonfirmasi (AU-02)**

**Kasus dan objek:** TC-04; AU-02; taxPaymentId: 01a190ea-44c1-7369-9bd2-1b3319a7ccd2 (taxPeriod: 2026-10, billingId: BILL-INTEGRASI-001, amountPaid: 5500000.00); Aktor: super.admin / yuril.salsabila (accountId: 01929b4a-6e2a-7b3f-8c71-0ab4e3d9f2a1, peran: ADMIN/COO via F-1).

**Sebelum tindakan:** Catatan pembayaran 01a190ea-44c1-7369-9bd2-1b3319a7ccd2 tersimpan pada tahap 1 (E1-08) dengan status=INCOMPLETE, ntpn=null, paymentProofUri=null, paymentDifference=-5500000.00; rekap masa 2026-10 berstatus INCOMPLETE; riwayat\_perubahan\_pembayaran memiliki 1 baris (CREATE). ID bukti: B-01 ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk) langkah E1-08).

**Permintaan dan respons:** PATCH http\://127.0.0.1:8087/api/v1/tax-payments/01a190ea-44c1-7369-9bd2-1b3319a7ccd2 (multipart/form-data: ntpn='NTPN-INTEGRASI-001', paymentProofFile='input/bukti-pembayaran.pdf' 1542 bytes); requestId: E1-P6-E1-11-6f57fc4f-5fa1-4eb4-b126-817c06b5fcb2; status HTTP aktual: 200 OK ('Pembayaran Terkonfirmasi'). ID bukti: B-01 (langkah E1-11).

**Sesudah tindakan:** Status pembayaran 01a190ea-44c1-7369-9bd2-1b3319a7ccd2 berubah persisten menjadi CONFIRMED, ntpn='NTPN-INTEGRASI-001', berkas tersimpan di tax/payment-proof/01a190ea-44c1-7369-9bd2-1b3319a7ccd2-5vd78bpt.pdf (sha256: b99f3e35b7e96bba...), paymentStatus rekap & API-KE01-10 menjadi CONFIRMED, dan tabel riwayat\_perubahan\_pembayaran bertambah menjadi 2 baris (sha256: 44c4c18820d0656e...). ID bukti: B-01 (E1-11, E1-10, finalState) & B-02 ([A-03.png](https://drive.google.com/file/d/1LcHOmWSgYuZOU-NloOsPhTjO2jgllrHr/view?usp=drivesdk)).

**Catatan audit:** Tabel: riwayat\_perubahan\_pembayaran (count=2 pada finalState, sha256=44c4c18820d0656ec636214c6df2720794bd327a816dd54913d17930156a06ab); waktu: 2026-10-31T07:43:54Z; actorId: 01929b4a-6e2a-7b3f-8c71-0ab4e3d9f2a1; aksi: CONFIRM/UPDATE status pembayaran; objectId: 01a190ea-44c1-7369-9bd2-1b3319a7ccd2; before: status=INCOMPLETE, ntpn=null \-\> after: status=CONFIRMED, ntpn='NTPN-INTEGRASI-001', paymentProof terlampir; hasil: Berhasil (200 OK); correlationId: E1-P6-E1-11-6f57fc4f-5fa1-4eb4-b126-817c06b5fcb2.

Salin rangkaian ini untuk perubahan kedua. Tautkan sumber respons produsen jika aturan memakai data layanan lain. Tangkapan layar pesan pada UI perlu didukung respons API atau log server jika Anda mengklaim status HTTP tertentu.

## **Indeks berkas bukti**

| ID bukti | Berkas atau lokasi | Kasus dan bagian yang diperiksa |
| :---- | :---- | :---- |
| B-01 | [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk) (Drive P6; SHA historis [19334bc](https://github.com/chandafa/PPL-E-1/commit/19334bc), 31 Okt 2026\) | TC-01 s.d. TC-09, AU-01 s.d. AU-03, AU-06: log 42 request HTTP (UI-01..03, E1-03..11, V-01..04, F1-01..05, A-01..06), 10 stateChecks SHA-256, dan finalState 6 tabel DB \+ 3 berkas PDF. |
| B-02 | Tangkapan layar integrasi P6: [A-01.png](https://drive.google.com/file/d/1PCGNLm5se3PCG6z0XUe2rWI5WGif6xDz/view?usp=drivesdk) s.d. [A-07.png](https://drive.google.com/file/d/1Nu8TnNB9uWMbHx7ZmfdJEyKqF_R2f4qQ/view?usp=drivesdk), [A-08-F1.png](https://drive.google.com/file/d/1DRx1pQOcSsyt-rFEJs3-M91Zbex-O6Et/view?usp=drivesdk), [A-08-D2.png](https://drive.google.com/file/d/15vyPrU3sxqGoWeUJXUURdUKOYO1P4l7E/view?usp=drivesdk), [A-09.png](https://drive.google.com/file/d/10UY_hbGaLVuWnAHjAzULF_sIlXfuwkep/view?usp=sharing) | TC-01, TC-03, TC-04, TC-07, TC-08, TC-09, AU-02: bukti visual login nyata F-1, pratinjau ekstraksi PDF, status pembayaran CONFIRMED, penolakan 401/403, dan gangguan 503 D2\_UNAVAILABLE. |
| B-03 | [validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk) & [openapi.yaml](https://github.com/chandafa/PPL-E-1/blob/dev/openapi.yaml) (v0.2.1, SHA [b3713bc](https://github.com/chandafa/PPL-E-1/commit/b3713bc)) | Seluruh 11 operasi API (API-KE01-01 s.d. API-KE01-11): 21 respons JSON dan 2 ekspor biner XLSX/PDF lulus 100% validasi skema kontrak. |
| B-04 | [manifest.json](https://drive.google.com/file/d/1iahPiGRxKukjuI4pA1pEX4E_q_dmSs9G/view?usp=drivesdk) & Video validasi P5: [VAL-02.mkv](https://drive.google.com/file/d/1RgLh38b0Kad0FOUAYLYHB3IM7vMixfHG/view?usp=drivesdk), [VAL-03.mkv](https://drive.google.com/file/d/1wn8zA-ac8SckHv09kbZvMhBzY58wlv7d/view?usp=drivesdk), [VAL-04.mkv](https://drive.google.com/file/d/1MbrikOBXDPQzOBNON61gCroPjuLIYUIJ/view?usp=drivesdk), [VAL-05.mkv](https://drive.google.com/file/d/1vHxQLkF6l4X3w6Hn6jgXSdLgL0IdICRT/view?usp=drivesdk) | Daftar berkas fixture uji (efaktur.pdf, efaktur-pengganti.pdf, e-billing.pdf, bukti-pembayaran.pdf), asal data dummy D-2 (inv-demo-sample & inv-demo-001), dan rekaman penolakan aturan bisnis. |
| B-05 | Repositori [chandafa/PPL-E-1](https://github.com/chandafa/PPL-E-1) (branch dev, SHA demo [eba9dbe](https://github.com/chandafa/PPL-E-1/commit/eba9dbeeab0d507ac74e7ac969db3dc920af50a6); [README.md](https://github.com/chandafa/PPL-E-1/blob/dev/README.md)) | Kode sumber Laravel 13, migrasi 6 tabel inti pajak & audit \+ 6 tabel snapshot referensi D-2, 219 PHPUnit tests, dan skrip composer integration. |
| B-06 | [Review\_UTS\_Kelas\_D\_E\_F.pdf](https://drive.google.com/file/d/1UqOpD0D4-aGDQY5uPWcVnnBn4JH58_11/view?usp=drivesdk) (hlm. 2\) & [Laporan Asesmen 1 UTS](https://drive.google.com/file/d/1oIelP78Pxm76l7V9Qu1ZCvXft5Wj6WZG/view?usp=drivesdk) | Dasar tindak lanjut UTS (UTS-E1-01 s.d. UTS-E1-03) dan daftar temuan terbuka lintas kelompok (F-1, D-2, E-2). |
| B-07 | [Bukti Laporan Aturan Bisnis Audit](https://drive.google.com/drive/folders/1HY3umYrDYR8EmY_KVyJveQms30jmCXm2?usp=drive_link) | TC-03, TC-04, TC-07, TC-08, TC-09, dan AU-02/AU-03/AU-04: Tangkapan layar antarmuka dan rekaman video validasi Minggu 9 ([BKT-01.png](https://drive.google.com/file/d/11BozvlrFdTq85ZgVEAcKM6Fw-oEdc_P7/view?usp=drive_link), [BKT-02.png](https://drive.google.com/file/d/1clfFTEFEWtKrTsr3vSCSQvGfTvItHdoE/view?usp=drive_link), [BKT-05.png](https://drive.google.com/file/d/1Hw4Wz1SdobkedD5JB1_kbyvfHvqg9Xwg/view?usp=drive_link), [BKT-V-01.mkv](https://drive.google.com/file/d/1mo2uVqPEvD3mWB_vDFe-ab2pXMQfXY3W/view?usp=drive_link), [BKT-V-02.mkv](https://drive.google.com/file/d/1RowuqHoOfHyizJAfDGNqUyjeBw0_hLPD/view?usp=drive_link), dan [BKT-V-03.mkv](https://drive.google.com/file/d/1I8xumGYduhjKmDhq1TIFcqsp-CoRWEuV/view?usp=drivesdk)). |
| B-08 | [docs/MATRIK\_HISTORY\_ACTUAL\_TC01\_TC09.md](https://github.com/chandafa/PPL-E-1/blob/dev/docs/MATRIK_HISTORY_ACTUAL_TC01_TC09.md), docs/HASIL\_UJI\_AKTUAL\_TC01\_TC09.md, & docs/integrasi/TEMUAN\_F1\_D2.md (branch dev) | UTS-E1-01 s.d. UTS-E1-03 & TC-01 s.d. TC-09: matriks perbandingan SHA historis 19334bc vs verifikasi live 1 Des 2026 di port 8087 (9/9 TC lulus) serta daftar temuan upstream F-1/D-2. |

Setiap bukti harus mencantumkan atau dapat ditelusuri ke tanggal uji dan SHA. Beri keterangan pada data fallback. Simpan bukti yang dapat dibuka dosen tanpa meminta akses tambahan, lalu periksa kembali tautannya sebelum mengumpulkan.

# **Temuan dan pertanggungjawaban pekerjaan**

## **Temuan yang masih terbuka**

| ID dan dampak | Langkah reproduksi dan perbaikan | Pemilik dan target |
| :---- | :---- | :---- |
| **F1-INT-01 & F1-INT-02 (P1 — Lintas Layanan F-1)** JWT demo F-1 belum memuat klaim iss/aud dan mutasi POST/PUT /accounts belum terlindungi Bearer token (bukan bug internal E-1). | Reproduksi: login via POST /auth/login (klaim hanya accountId, roleCode, iat, exp) & panggil POST /accounts tanpa token (201). Tindak lanjut: E-1 mempertahankan profil verifikasi lokal sementara; tim F-1 menambahkan klaim iss/aud standar serta proteksi Bearer auth pada endpoint mutasi akun. | Tim F-1 bersama Candra Kirana & Raihan Azzani Helmawan; target: integrasi lanjutan pasca-Minggu 9\. |
| **D2-REQ-01/02 & D2-INT-01 (P0 — Lintas Layanan D-2)** GET /api/v1/invoices \-\> 405, clientId belum dikirim, D-1 internal D-2 masih mock, & middleware D-2 belum memverifikasi JWT F-1 (bukan bug internal E-1). | Reproduksi: panggil GET /api/v1/invoices (405) atau kirim token expired/EMPLOYEE ke D-2 (200). Tindak lanjut: E-1 memakai katalog ID read-only lokal & clientId=null sementara; tim D-2 menyediakan endpoint daftar invoice, field clientId, serta verifikasi signature/exp/roleCode JWT. | Tim D-2 bersama Ismail Abdul Fathan, Raihan Azzani Helmawan & Candra Kirana; target: rilis upstream D-2. |
| **E2-REVIEW (P1 — Lintas Layanan E-2)** Belum ada log uji gabung langsung dari antarmuka dasbor E-2 ke GET /api/v1/tax/summary (bukan bug internal E-1). | Reproduksi: API-KE01-10 baru diuji lewat HTTP runner E-1. Tindak lanjut: jadwalkan uji gabung langsung dari aplikasi E-2 dan simpan korelasi X-Request-ID kedua layanan. | Tim E-2 bersama Candra Kirana & Raihan Azzani Helmawan; target: setelah aplikasi E-2 siap uji. |
| **ASUMSI Q-19 s.d. Q-24 (P2 — Kebijakan Mitra)** Enam pertanyaan kebijakan mitra masih terbuka (matriks hak Admin/CEO/COO, kompensasi lebih bayar lintas periode, dll.). | Tindak lanjut: ajukan konfirmasi final ke Mitra (PT Anaheim Nimbus Universal) dan Dosen Pengampu, lalu sesuaikan konfigurasi RBAC/pembayaran bila kebijakan berubah. | Raden Indra Prawirajaya & Muhammad Aidil Fikri bersama Mitra/Dosen; status: Terbuka. |

## **Kontribusi setiap anggota**

Isi satu baris per mahasiswa dengan hasil kerja analisis, rancangan, implementasi, pengujian, atau review yang dapat diperiksa. Jumlah commit bukan satu-satunya dasar kontribusi.

| Nama dan NIM | Tanggung jawab dan hasil | Rujukan bukti dan evaluasi |
| :---- | :---- | :---- |
| Candra Kirana (233040037) | PIC UTS-E1-01 (matriks versi demo vs historis & uji ulang live 1 Des 2026\) dan UTS-E1-03 (dokumentasi koordinasi F-1/D-2/E-2), perancangan dan pengujian BR-03, eksekusi TC-07 s.d. TC-09, pemeriksaan AU-03 & AU-06, serta review akhir konsistensi laporan Minggu 9\. | B-08 ([MATRIK\_HISTORY\_ACTUAL\_TC01\_TC09.md](https://github.com/chandafa/PPL-E-1/blob/dev/docs/MATRIK_HISTORY_ACTUAL_TC01_TC09.md), HASIL\_UJI\_AKTUAL\_TC01\_TC09.md, TEMUAN\_F1\_D2.md), B-01 (F1-01..05, A-01..06, E1-03..06), B-02 (A-05..[A-09.png](https://drive.google.com/file/d/10UY_hbGaLVuWnAHjAzULF_sIlXfuwkep/view?usp=sharing)), B-07 ([BKT-05.png](https://drive.google.com/file/d/1Hw4Wz1SdobkedD5JB1_kbyvfHvqg9Xwg/view?usp=drive_link), [BKT-V-01.mkv](https://drive.google.com/file/d/1mo2uVqPEvD3mWB_vDFe-ab2pXMQfXY3W/view?usp=drive_link), [BKT-V-02.mkv](https://drive.google.com/file/d/1RowuqHoOfHyizJAfDGNqUyjeBw0_hLPD/view?usp=drive_link)). Evaluasi: seluruh kasus BR-03 & AU-03/AU-06 lulus. |
| Raden Indra Prawirajaya (233040043) | PIC UTS-E1-02 (penyelarasan asal data setiap layanan), perancangan dan pengujian aturan bisnis BR-01, eksekusi TC-01 s.d. TC-03, pembuatan bukti video baru (BKT-V-01.mkv dan BKT-V-02.mkv), serta pengorganisasian Indeks Berkas Bukti B-01 s.d. B-08. | [BKT-V-01.mkv](https://drive.google.com/file/d/1mo2uVqPEvD3mWB_vDFe-ab2pXMQfXY3W/view?usp=drive_link), [BKT-V-02.mkv](https://drive.google.com/file/d/1RowuqHoOfHyizJAfDGNqUyjeBw0_hLPD/view?usp=drive_link), B-01 (UI-02, V-01, stateChecks, UI-01, V-02), B-02 (A-02.png, A-03.png), VAL-02.mkv, B-07 ([BKT-01.png](https://drive.google.com/file/d/11BozvlrFdTq85ZgVEAcKM6Fw-oEdc_P7/view?usp=drive_link)). Evaluasi: seluruh kasus BR-01 lulus. |
| Raihan Azzani Helmawan (233040135) | Perancangan dan pengujian aturan bisnis BR-02 (Pembayaran Pajak dua tahap, keunikan billingId/NTPN, batas setoran \<= PPN), analisis aturan paling berisiko, eksekusi TC-04 s.d. TC-06, verifikasi audit AU-02, review dokumen Minggu 9, serta koordinasi integrasi F-1, D-2, & E-2 (UTS-E1-03). | B-01 (log E1-08, E1-11, V-03, V-04), B-04 (VAL-03 s.d. VAL-05), B-07 ([BKT-02.png](https://drive.google.com/file/d/1clfFTEFEWtKrTsr3vSCSQvGfTvItHdoE/view?usp=drive_link)), dan [Laporan Integrasi P6](https://drive.google.com/file/d/1nZW0jPeRRuST0pKYaet3FhUuNnwkmtNk/view?usp=drivesdk). Evaluasi: seluruh kasus BR-02 & AU-02 lulus. |
| Muhammad Aidil Fikri (233040059) | Penyusunan Rangkaian Bukti Perubahan Penting 1 (AU-01: koreksi faktur E1-05 \-\> E1-06 pada riwayat\_perubahan\_faktur), pemeriksaan AU-05 (simulasi kegagalan penulisan audit / rollback transaksi DB::transaction), penyusunan Perubahan Rancangan, serta review 8 elemen audit & kontrak OpenAPI v0.2.1. | B-01 (langkah E1-05, E1-06), B-03 ([validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk)), dan suite uji PHPUnit/Feature rollback audit (AU-05). Evaluasi: AU-01, AU-05 & kepatuhan kontrak 11 operasi lulus 100%. |
| Ismail Abdul Fathan (233040070) | Tindak lanjut UTS-E1-02 (penyelarasan asal data D-2), verifikasi audit AU-04 (ketahanan penyimpanan audit setelah restart layanan & penolakan ubah/hapus append-only), review dokumen Minggu 9, serta penyusunan input & langkah pengujian TC-03. | B-07 ([BKT-V-03.mkv](https://drive.google.com/file/d/1I8xumGYduhjKmDhq1TIFcqsp-CoRWEuV/view?usp=drivesdk)), pemeriksaan AU-04, dan verifikasi Tabel Rekap Pengujian. Evaluasi: persistensi audit setelah restart dan kelengkapan rekap terbukti. |

## **Pemeriksaan sebelum pengumpulan**

\[x\] Minimal 3 aturan memiliki rujukan, asumsi, serta kasus berhasil, ditolak, dan batas.  
\[x\] Minimal 9 kasus memuat hasil aktual dan bukti, termasuk uji ulang perbaikan UTS.  
\[x\] Dua jenis perubahan penting memiliki rangkaian bukti sampai audit tersimpan.  
\[x\] Audit memuat aktor, waktu, objek, aksi, nilai relevan sebelum/sesudah, dan korelasi.  
\[x\] Hak akses audit, ketahanan penyimpanan, dan kegagalan pencatatan telah diperiksa.  
\[x\] SHA/tag, cara menjalankan, data fiktif, serta mode API nyata/mock/fallback jelas.  
\[x\] Seluruh anggota tercatat dan semua bukti dapat dibuka tanpa kredensial rahasia.

## **Cara mengumpulkan**

Nama laporan: Minggu09\_Aturan\_Bisnis\_Audit\_\[Kelas\]\[Kelompok\].pdf atau .docx. Sertakan URL repo dan SHA/tag di laporan. Susun bukti dalam folder bukti, skrip uji dalam tests atau lokasi yang dijelaskan, serta petunjuk menjalankan dalam README. Jadwal pengumpulan mengikuti LMS.

## **Kaitan dengan penilaian sesi 9**

Sub-CPMK 03.1 menilai perbaikan individu; 05.1 menilai aturan, kasus batas, dan asumsi; 06.1 menilai revisi rancangan; 07.1 menilai kakas dan bukti uji. Kehadiran dan keaktifan kelas/LMS tetap dicatat terpisah pada 01.1 dan 01.2.

