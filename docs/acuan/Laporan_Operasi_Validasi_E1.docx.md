# **Laporan operasi data dan validasi dasar**

Tugas pertemuan 5 mata kuliah Proyek Perangkat Lunak

Laporkan operasi buat, lihat, dan ubah yang benar-benar berjalan pada modul kelompok. Tunjukkan hasil yang tersimpan, satu kasus validasi berhasil dan satu ditolak, serta status endpoint data induk yang dimiliki atau digunakan. Gunakan data fiktif dan bukti yang dapat diperiksa dosen.

# **Petunjuk pengisian**

* Pilih objek atau alur prioritas sesuai backlog. Gandakan bagian operasi dan pengujian bila melaporkan lebih dari satu objek.  
* Kelompok 1 melaporkan login dan peran. Kelompok 2, 6, dan 7 melaporkan endpoint referensi SDM, klien, dan proyek. Kelompok lain mencatat dependensi yang digunakan beserta mode nyata atau mock.  
* Modul agregasi melaporkan pembacaan sumber dan operasi data lokal yang dimilikinya. Tulis alasan untuk operasi yang tidak relevan. Kelompok 15, bila ada, mengisi tanpa syarat dependensi API.

# **Identitas dan versi pekerjaan**

**Kelas dan kelompok** *E; 01*

**Modul dan penyusun** *Pencatatan e-Faktur dan pajak proyek; Raden, Raihan, Ismail, Aidil, Candra*

**Tanggal demo dan versi laporan** *24 Oktober 2026; v0.1;*

**Repositori dan versi demo** *[https\://github.com/chandafa/PPL-E-1*](https://github.com/chandafa/PPL-E-1)*; ea57e08 [https\://github.com/chandafa/PPL-E-1/commit/ea57e0851a5d087d8b1da919eff74e0fa72b7164](https://github.com/chandafa/PPL-E-1/commit/ea57e0851a5d087d8b1da919eff74e0fa72b7164)*

**Instruksi menjalankan** *[https\://github.com/chandafa/PPL-E-1/blob/dev/README.md*](https://github.com/chandafa/PPL-E-1/blob/dev/README.md) *(run tanpa laravel herd)*

# **Objek dan batas laporan**

**Objek atau alur dan ID backlog** *FakturPajak: catat PDF, baca, koreksi dan audit (BL-01, BL-03, BL-04, BL-05; FTR-KE01-01 s.d. 04). PembayaranPajak: Draft lalu konfirmasi (BL-04, BL-06; FTR-KE01-05). Rekap, ekspor dan ringkasan menjadi pembuktian turunan, bukan CRUD bebas.*

**Aktor dan kewenangan** *Admin, CEO dan COO boleh membuat, membaca serta mengubah; hak sama masih asumsi sementara Q-19. Uji: Admin AKN-0002; CTO AKN-0009 ditolak 403; tanpa Bearer ditolak 401\. Token uji diterbitkan lokal E-1, bukan bukti login F-1 berhasil.*

**Pemilik data dan batas modul** *E-1 memiliki faktur, item, riwayat perubahan, pembayaran dan rekap bulanan. Identitas milik F-1; invoice dibaca dari D-2, termasuk projectId D-1 dan clientId F-6 bila tersedia. Tidak memanggil F-2/F-6/D-1 langsung; tidak menerbitkan e-Faktur, menghitung invoice komersial atau mengintegrasikan DJP.*

**Data awal yang dipakai** *DB e1\_pajak awalnya kosong; ketika menjalankan seeder data utama maka akan muncul Data demo invoice, daftar faktur dan login user di database.*

# **Bukti operasi buat lihat dan ubah**

**ID objek dan peran uji** *FakturPajak 01a16e06-7a23-704e-98ba-a1b231a2500c8; Admin AKN-0002.* 

| Operasi | Masukan atau tindakan | Hasil yang diharapkan | Hasil aktual dan bukti |
| :---- | :---- | :---- | :---- |
| Buat | POST /tax-invoices/outgoing; invoiceId inv-demo-004 \+ PDF fixture (multipart). | HTTP 200; ID baru, status NORMAL; DPP 120000000.00; PPN 13200000.00; PPnBM 0.00. | B-01: 200, ID faktur terbentuk; PDF dan 1 item tersimpan. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link)  |
| Lihat | GET /tax-invoices/{ID} memakai ID hasil B-01. Semua path tabel berawalan /api/v1. | Identitas dan nilai sama dengan hasil buat. | B-02: 200; ID sama; proyek prj-demo-003; clientId 0191f3a0-7c1e-7a52-9d3b-4f6e2a1b8c02  sesuai D-2. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link)  |
| Ubah | PATCH /tax-invoices/{ID}; changes dpp="150000000.00", ppn="16500000.00" | 200; ID tetap; perubahan nominal dan audit tersimpan. | B-03: 200; DPP 150.000.000; PPN 16.500.000. PPnBM tetap 0.00. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link)  |
| Lihat ulang | GET /tax-invoices/{ID} baru setelah PATCH, lalu riwayat dan rekap. | Koreksi persisten, bukan hanya perubahan tampilan. | B-04: 200; ID sama, nilai baru tetap.[https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link)  |

**Kesimpulan operasi** *Lulus pada E-1 nyata lokal: ID tetap setelah request baru; audit B-01 dan B-03 menyimpan CREATE dan UPDATE (PPN 13.200.000 → 16.500.000). Dan data tetap tersimpan ketika muat ulang.*

# **Bukti operasi buat lihat dan ubah — PembayaranPajak**

**ID objek dan peran uji** *PembayaranPajak 01a16e2f-726b-71ca-8c96-2435ad2494b0; Admin AKN-0002; masa 2026-12, tahun 2026\.*

| Operasi | Masukan atau tindakan | Hasil yang diharapkan | Hasil aktual dan bukti |
| :---- | :---- | :---- | :---- |
| Buat | POST /api/v1/tax-payments; masa 2026-12, tahun 2026, amountPaid="16500000.00", billingId BILL-P5-202611-001 \+ PDF e-Billing. | 200; pembayaran Draft/INCOMPLETE; NTPN dan bukti bayar boleh belum ada. | B-05: 200 INCOMPLETE; taxPaymentId terbentuk. PDF e-Billing fiktif bertanggal 2 Desember 2026\. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link)  |
| Lihat | GET /api/v1/tax-recaps/2026-11 pada request baru. | Pembayaran tercantum dengan ID tadi dan status Draft. | B-06: 200; ID sama, INCOMPLETE; selisih setoran terhadap PPN 0.00. Draft belum berarti terkonfirmasi. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link)  |
| Ubah | PATCH /api/v1/tax-payments/{ID}; ntpn=NTPN-P5-202611-001 \+ paymentProofFile (multipart). | 200; ID tetap; status CONFIRMED jika kedua syarat lengkap. | B-06: 200 CONFIRMED; bukti fiktif tanggal 10 Desember 2026\. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link)  |
| Lihat ulang | GET /api/v1/tax-recaps/2026-11 baru sesudah pelengkapan. | Status dan setoran persisten. | B-07: 200; ID sama, CONFIRMED; setor 16500000.00 dan selisih 0.00; [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link)  |

**Kesimpulan operasi** *Lulus untuk Draft → Terkonfirmasi sesuai BL-06/Q-10. Rekap menjumlahkan semua setoran tercatat termasuk Draft; status tetap dibedakan. Selisih \= total setoran − PPN; Pembayaran dicatat lokal, bukan transaksi setor ke DJP.*

# **Bukti validasi dasar**

Pilih aturan yang relevan, misalnya field wajib, format/nilai, ID unik, referensi, urutan tanggal, hak akses, atau status proses. Gandakan tabel ini untuk aturan penting lainnya. Aturan yang belum dikonfirmasi ditandai sebagai asumsi atau pertanyaan.

**Aturan dan sumber** *VAL-01 — nominal harus string desimal non negatif; koreksi diizinkan dan diaudit. Sumber: Q-05, skema data awal pada Pertemuan 2, kontrak API pada Pertemuan 3 MoneyInput dan perubahan faktur.*

**Lokasi validasi** *API PATCH /api/v1/tax-invoices/{taxInvoiceId}; pemeriksaan server sebelum transaksi simpan, terlepas dari formulir.*

| Kasus | Masukan atau tindakan | Hasil yang diharapkan | Hasil aktual dan bukti |
| :---- | :---- | :---- | :---- |
| Valid | PATCH changes.ppn="16500000.00", dpp="150000000.00". | 200; koreksi tersimpan. | Lulus B-03; baca ulang nilai baru. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link)  |
| Ditolak | PATCH changes.ppn="-1.00", dpp=”-1.00”,  pada ID faktur sama. | 400 INVALID\_CHANGE; data lama tetap.6 | Lulus VAL-01; respons errorCode sesuai, hash data/berkas tetap. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link)  |

**Uji melalui API langsung** *Node HTTP client mengirim JSON langsung. B-03 diterima; V-01 ditolak 400 INVALID\_CHANGE. Request lengkap dapat ditelusuri pada runner; respons aktual pada bukti-http.json.*

**Kondisi data setelah penolakan** *V-01: hash seluruh lima tabel dan berkas sama sebelum/sesudah. Nilai PPN tetap 16500000.00; tidak menambah riwayat UPDATE.* 

**Aturan dan sumber** *VAL-02 — NSFP unik dan satu invoice hanya satu faktur aktif; Q-02/Q-04, BL-01 serta FTR-KE01-01 P2.*

**Lokasi validasi** *API POST /api/v1/tax-invoices/outgoing, multipart invoiceId dan eFakturFile.*

| Kasus | Masukan atau tindakan | Hasil yang diharapkan | Hasil aktual dan bukti |
| :---- | :---- | :---- | :---- |
| Valid | Invoice inv-demo-004 dan NSFP baru 010.000-26.12345678. | 200; satu faktur aktif. | B-01: diterima dan ID tersimpan. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link) |
| Ditolak | Invoice inv-demo-002 \+ PDF dengan NSFP sama.  | 409 DUPLICATE\_NSFP atau INVOICE\_ALREADY\_HAS\_ACTIVE\_TAX\_INVOICE. | VAL-02: status dan kode tepat; tidak membuat faktur, item, audit atau file tambahan. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link) |

**Uji melalui API langsung** *Kedua request dikirim HTTP langsung, melewati pembatas pilihan invoice di UI.*

**Kondisi data setelah penolakan** *Pasangan snapshot V-02/V-03 identik sebelum/sesudah (bukti-konsistensi.json). Tidak ada faktur ganda atau tidak memiliki referensi.*

**Aturan dan sumber** *VAL-03 — konfirmasi memerlukan NTPN dan PDF bukti pembayaran bersama; Q-10, BL-06, keputusan P3/P4 tentang Draft lalu lengkapi.*

**Lokasi validasi** *API PATCH /api/v1/tax-payments/{taxPaymentId}; multipart.*

| Kasus | Masukan atau tindakan | Hasil yang diharapkan | Hasil aktual dan bukti |
| :---- | :---- | :---- | :---- |
| Valid | ntpn=NTPN-P5-202611-001 dan paymentProofFile valid. | 200 CONFIRMED; ID pembayaran sama. | B-09: diterima; terbaca kembali Terkonfirmasi. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link) |
| Ditolak | NTPN diisi tetapi paymentProofFile tidak dikirim, saat masih Draft. | 400 INVALID\_PAYMENT; tetap INCOMPLETE. | VAL-03: ditolak; tidak ada NTPN/status/lampiran parsial yang tersimpan. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link) |

**Uji melalui API langsung** *VAL-03 membuktikan syarat ditegakkan API walau formulir tidak digunakan; pengiriman lengkap B-09 kemudian berhasil.*

**Kondisi data setelah penolakan** *Hash tabel dan berkas VAL-03 sebelum/sesudah sama; pembayaran tetap Draft. ID tetap sama saat akhirnya dikonfirmasi pada B-09.*

**Aturan dan sumber** *VAL-04 — e-billing atau billingId harus unik dan tidak boleh digunakan ganda; BL-06, FTR-KE01-05. Perekaman ulang billingId yang sama untuk pembayaran lain akan ditolak.*

**Lokasi validasi** *API POST /api/v1/tax-payments; pemeriksaan keunikan billingId di database server sebelum draft pembayaran dibuat.*

| Kasus | Masukan atau tindakan | Hasil yang diharapkan | Hasil aktual dan bukti |
| :---- | :---- | :---- | :---- |
| Valid | POST /api/v1/tax-payments dengan billingId BILL-P5-202611-002 (baru). | 200; pembayaran draft berhasil dibuat. | B-05; draft tersimpan dengan billingId baru. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link) |
| Ditolak | POST /api/v1/tax-payments dengan billingId BILL-P5-202611-001 (sudah pernah dipakai pada B-05). | 409 Conflict (DUPLICATE\_BILLING\_ID); pembuatan draft ditolak. | Lulus VAL--04; status 409 sesuai respons, tidak ada data pembayaran ganda yang tersimpan. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link) |

**Uji melalui API langsung** *Pengujian dikirim via HTTP langsung. BILL-P5-202611-002 diterima (200), sedangkan percobaannya kembali menggunakan BILL-P5-202611-001 menghasilkan respons 409 Conflict.*

**Kondisi data setelah penolakan** *Snapshot data sebelum dan sesudah penolakan 409 tetap konsisten. Tidak ada penambahan record pembayaran ganda di database.*

**Aturan dan sumber** *VAL-05 — selisih antara jumlah setoran dan kewajiban PPN tidak boleh bernilai positif (kelebihan bayar); ketika menyimpan draft pembayaran, sistem menolak jika selisih bernilai positif (\> 0\) untuk mencegah kerugian. Jika selisih bernilai nol atau negatif (kurang bayar), sistem mengizinkan penyimpanan. Sumber: Kebijakan Operasional Pajak & FTR-KE01-05.*

**Lokasi validasi** *API POST /api/v1/tax-payments; pemeriksaan server sebelum draft pembayaran dibuat.*

| Kasus | Masukan atau tindakan | Hasil yang diharapkan | Hasil aktual dan bukti |
| :---- | :---- | :---- | :---- |
| Valid | POST /api/v1/tax-payments dengan amountPaid \<= PPN (selisih \<= 0). | 200; draft pembayaran berhasil disimpan. | B-05; draft tersimpan dengan nilai setoran valid. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link) |
| Ditolak | POST /api/v1/tax-payments dengan amountPaid \> PPN (selisih \> 0 / kelebihan bayar). | 400 Bad Request (OVERPAYMENT\_NOT\_ALLOWED); pembuatan draft ditolak. | Lulus VAL-05; status 400 sesuai respons, tidak ada draft pembayaran lebih bayar yang tersimpan. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link) |

**Uji melalui API langsung** *Pengujian dikirim via HTTP langsung. Setoran dengan selisih nol atau negatif diterima (200), sedangkan percobaan pembuatan draft dengan selisih positif menghasilkan respons 400 Bad Request.*

**Kondisi data setelah penolakan** *Snapshot data sebelum dan sesudah penolakan 400 tetap konsisten. Tidak ada penambahan record pembayaran kelebihan bayar di database.*

# **Kesiapan endpoint data induk**

Isi hanya baris yang dimiliki atau digunakan dalam alur kelompok. Tulis “tidak digunakan” pada baris lain. Catat kesiapan yang sudah terbukti, beserta hambatan bila endpoint belum dapat dipanggil.

| Pemilik | Kemampuan | Status dan alamat uji | Bukti atau hambatan |
| :---- | :---- | :---- | :---- |
| (F-1) | Identitas, login, dan peran | Mock Prism http\://127.0.0.1:4015/auth/login; E-1 /api/auth/f1/login. | DEP-F1-01: 200 tetapi token placeholder; DEP-F1-02: 502 F1\_INVALID\_TOKEN. Pemilik F-1 perlu JWT sah; |
| (F-6) | Referensi klien dan kontak | Tidak digunakan langsung. | clientId hanya dibaca lewat invoice D-2 bila tersedia; respons uji tidak mengirimkannya. Tidak memanggil /clients. |
| (D-1) | Referensi proyek kanonis | Tidak digunakan langsung. | projectId prj-demo-001 didapat dari D-2; E-1 tidak mengelola master proyek atau memanggil /projects. |
| (D-2) | Kontrak komersial, termin, dan invoice. | http\://127.0.0.1:8000/api/v1/ | Menunggu kesiapan dari D1 untuk bisa membuat invoice |

Pilihan status: nyata dan terjangkau konsumen; nyata tetapi baru lokal; mock; belum tersedia; atau tidak digunakan. Untuk status terjangkau, sertakan bukti panggilan dari kelompok konsumen dan alamat selain localhost bila pengujian melibatkan mesin berbeda.

# **Rincian satu endpoint yang diperiksa — D2**

Gandakan bagian ini untuk endpoint lain yang digunakan. Pertahankan path, ID, field, status, dan autentikasi sesuai OpenAPI yang disepakati. Samarkan token dan rahasia pada bukti.

**Produsen dan konsumen** *D-2 produsen invoice; E-1 konsumen. Diuji internal pada 24 Oktober 2026, bukan review bersama pemilik D-2. Invoice merupakan referensi proses, bukan endpoint master milik E-1.*

**Operasi dan versi kontrak** *GET /api/v1/invoices/{invoiceId}; OpenAPI D-2 0.1.0 pada \_integrasi/D2/openapi.yaml;*

**Mode dan akses** *Mock Laravel resmi D-2, http\://127.0.0.1:8000. Request memakai Bearer Admin lokal E-1; mock belum membuktikan validasi token F-1 atau hak akses. E-1 memakai D2\_DRIVER=http dan memetakan data.terkait.projectId.*

**ID data contoh** *invoiceId inv-demo-001; projectId prj-demo-001. D-2 tidak memberi clientId/nama proyek/nama klien pada respons ini; E-1 menyimpan null, tidak mengarang ID.*

| Skenario dan request | Respons yang diperiksa | Bukti dan kesimpulan |
| :---- | :---- | :---- |
| Berhasil: GET /api/v1/invoices/inv-demo-001 dengan Bearer uji. | 200; data.invoiceId sama; data.terkait.projectId=prj-demo-001; clientId tidak tersedia. | DEP-D2-01 dan B-02: pemetaan proyek terbukti pada E-1. Hanya mock lokal; bukan bukti keberadaan invoice nyata. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link)  |
| Gagal: GET /api/v1/invoices/id-tidak-dikenal-p5. | Kontrak mengharapkan 404; aktual mock mengembalikan 200 dengan data contoh. | DEP-D2-02: CONTRACT\_GAP. Tidak dinyatakan lulus validasi referensi; perlu perbaikan pemilik D-2 dan uji ulang. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link)  |

**Rencana mengganti mock atau membuka akses** *Usulan sebelum P6, belum disepakati mitra: D-2 memperbaiki lookup/404 dan autentikasi, F-1 menyediakan JWT sah. Raden, Aidil, Candra menguji ulang field, ID salah, token dan akses lintas laptop.*

# **Rincian satu endpoint yang diperiksa — F-1**

Gandakan bagian ini untuk endpoint lain yang digunakan. Pertahankan path, ID, field, status, dan autentikasi sesuai OpenAPI yang disepakati. Samarkan token dan rahasia pada bukti.

**Produsen dan konsumen** *F-1 produsen identitas; E-1 konsumen; uji internal 24 Oktober 2026\. Review bersama belum terverifikasi.*

**Operasi dan versi kontrak** *POST /auth/login; OpenAPI F-1 0.3.0 pada \_integrasi/F1/openapi/openapi.yaml;*

**Mode dan akses** *Mock Prism http\://127.0.0.1:8000; login JSON emailAtauUsername dan password tanpa Bearer. API bisnis E-1 tetap meminta JWT sah. Rahasia disamarkan pada log.*

**ID data contoh** *Akun contoh yuril.salsabila@unpas.co.id; respons akun.id milik F-1 tidak dipaksakan menjadi AKN-0002. AKN-0002/Admin hanya aktor lokal untuk uji operasi E-1.*

| Skenario dan request | Respons yang diperiksa | Bukti dan kesimpulan |
| :---- | :---- | :---- |
| Berhasil menghubungi mock: POST /auth/login dengan akun contoh dan sandi fiktif. | 200; ada accessToken, tetapi berisi placeholder dan bukan JWT tiga segmen yang sah. | DEP-F1-01: HTTP terhubung. Belum lulus autentikasi nyata; penerimaan kredensial oleh mock bukan bukti login. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link)  |
| Gagal dipakai E-1: POST /api/auth/f1/login meneruskan akun yang sama. | 502 F1\_INVALID\_TOKEN; JWT placeholder ditolak verifikator E-1. | DEP-F1-02: penolakan token tidak valid sesuai perilaku adaptor. Integrasi autentikasi penuh masih terhambat. [https\://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive\_link](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf?usp=drive_link)  |

**Rencana mengganti mock atau membuka akses** *Pemilik F-1 menyediakan JWT sah serta akun/peran yang konsisten; Aidil/Candra menguji tanda tangan, exp, iss, aud dan 401/403. Usulan sebelum P6.*

# **Review produsen dan konsumen**

Catat review dengan kelompok pasangan. Periksa kecukupan field, konsistensi ID/status, hak akses, dan perilaku saat request gagal. Pemilik layanan mencatat konsumen yang telah mencoba endpoint.

| Pasangan dan tanggal | Temuan atau keputusan | Tindak lanjut |
| :---- | :---- | :---- |
| F-1 → E-1 dan D-2 → E-1; uji internal 24-10-2026. Review bersama: belum terverifikasi. | Token F-1 bukan JWT ; lookup D-2 belum menolak ID salah; proyek terpetakan, klien null. Ini temuan internal, belum keputusan mitra. | Koordinasi F-1/D-2 oleh Raihan; usulan sebelum P6. Bukti DEP-F1-01/02, DEP-D2-01/02. |
| E-1 → E-2; tanggal review bersama belum tersedia. | Konfirmasi E-2: Struktur dan endpoint yang digunakan sudah cukup dan tidak ada perubahan kebutuhan dari sisi konsumen (tetap menggunakan endpoint yang sama). | Mempertahankan kontrak API E-1 yang ada untuk konsumsi E-2 dan mencatat persetujuan konsumen secara resmi. |

**Versi kontrak yang dipakai** *E-1: PPL-E-1/openapi.yaml v0.2.0, 11 operasi (termasuk PATCH pembayaran). P3 serta kontrak P4 memuat 11; kontrak utama P4 masih 10 sehingga tidak dijadikan inventaris mutakhir. Validasi 23 respons bisnis mencakup 11 operasi: Bukti/validasi-kontrak.json. F-1 0.3.0; D-2 0.1.0; versi/commit dalam versi-demo.json.*

# **Kontribusi anggota**

| Anggota | Tugas dan hasil | Bukti yang dapat diperiksa |
| :---- | :---- | :---- |
| Raden | Penulis spesifikasi fitur P2; PIC FTR-01/BL-01 pencatatan PDF. Reviewer FTR-04, API F-1, mendokumentasikan semua bukti dan kesesuaian dokumen. Dan Refactor Validasi E-billing dan Fix UI dari Riwayat perubahan faktur | [https\://drive.google.com/drive/folders/1FgSrgDhaHJV7oQJLDUwfZS1gYzh9JZg5?usp=sharing](https://drive.google.com/drive/folders/1FgSrgDhaHJV7oQJLDUwfZS1gYzh9JZg5?usp=sharing)  Refactor Validasi E-billing[https\://github.com/chandafa/PPL-E-1/commit/7350465e97a0d3fea5e38878838510f43adc9746](https://github.com/chandafa/PPL-E-1/commit/7350465e97a0d3fea5e38878838510f43adc9746) Fix UI dari Riwayat perubahan faktur:[https\://github.com/chandafa/PPL-E-1/commit/8a6e118fcbd0e71f639baf1ac1e42de9a50f2ae7](https://github.com/chandafa/PPL-E-1/commit/8a6e118fcbd0e71f639baf1ac1e42de9a50f2ae7)  |
| Raihan | Penulis skema data P2; PIC FTR-05/BL-06 pembayaran; reviewer FTR-03, refactor validasi duplikasi pada NTPN dan selisih antara setor \- PPN; API D-2 dan kesesuaian respon API. | Skema data pertemuan 2: [https\://docs.google.com/document/d/1Vl6UN21x-PkK1vQpGa-XPpkFsqC6L5zx/edit?usp=drive\_link\&ouid=105287293946911050648\&rtpof=true\&sd=true](https://docs.google.com/document/d/1Vl6UN21x-PkK1vQpGa-XPpkFsqC6L5zx/edit?usp=drive_link&ouid=105287293946911050648&rtpof=true&sd=true)  PIC FTR-05 pencatatan pembayaran dan pelaporan pajak; reviewer FTR-03 Koreksi, pembatalan, dan riwayat faktur [https\://docs.google.com/document/d/1ZAMZewtkPB7VdO40fNjXw65Ucg7ooK2O/edit?usp=drive\_link\&ouid=105287293946911050648\&rtpof=true\&sd=true](https://docs.google.com/document/d/1ZAMZewtkPB7VdO40fNjXw65Ucg7ooK2O/edit?usp=drive_link&ouid=105287293946911050648&rtpof=true&sd=true)  Refactor validasi duplikasi NTPN [https\://github.com/chandafa/PPL-E-1/commit/c3e9cfc0128c81708946a322406e2371598645b1](https://github.com/chandafa/PPL-E-1/commit/c3e9cfc0128c81708946a322406e2371598645b1)  Refactor validasi selisih setor \- PPN [https\://github.com/chandafa/PPL-E-1/commit/240168fa4a722023722f4b41dfa72e4ed4f241f7](https://github.com/chandafa/PPL-E-1/commit/240168fa4a722023722f4b41dfa72e4ed4f241f7)  Kesesuaian respon API D-2 [https\://drive.google.com/drive/folders/1KtFdYQ7JiTjW4Sm8HASHEeq9EwrBkDGj?usp=drive\_link](https://drive.google.com/drive/folders/1KtFdYQ7JiTjW4Sm8HASHEeq9EwrBkDGj?usp=drive_link)  |
| Ismail | PIC FTR-04/BL-05 rekap; reviewer pencarian/detail FTR-02 dan integrasi API D-2. | P2 dokumen 01, baris FTR-02/FTR-04; hasil agregat B-06/B-11 dan ekspor B-12/B-13. Integrassi D-2 ke E-1 :[https\://github.com/chandafa/PPL-E-1/commit/fa49be39dba88cf075a5a80728d038b1ea5f4851](https://github.com/chandafa/PPL-E-1/commit/fa49be39dba88cf075a5a80728d038b1ea5f4851) |
| Aidil | Penulis kontrak P2/P3; PIC FTR-03 koreksi dan FTR-06 ekspor; reviewer skema, tampilan antarmuka dan kesesuaian keamanan proses bisnis. | P2 dokumen 01/03/04; P3 laporan kontrak; bukti bersama B-03/B-05/B-12/B-13. reviewer skema, tampilan antarmuka [https\://github.com/chandafa/PPL-E-1/commit/5ea60aef4ffb95ae82059c47c6d9e56e2f7efd53](https://github.com/chandafa/PPL-E-1/commit/5ea60aef4ffb95ae82059c47c6d9e56e2f7efd53) keamanan proses bisnis. [https\://github.com/chandafa/PPL-E-1/commit/ea57e0851a5d087d8b1da919eff74e0fa72b7164](https://github.com/chandafa/PPL-E-1/commit/ea57e0851a5d087d8b1da919eff74e0fa72b7164) |
| Candra | Penulis rancangan antarmuka P2; PIC FTR-02 pencarian/detail dan FTR-07 ringkasan; reviewer pembayaran dan pelaporan pajak dan initial codebase API E-1. | [https\://drive.google.com/drive/folders/1Y-DM-wThAbeEBlg\_MTXpfFz4UYNTd6O1?usp=drive\_link](https://drive.google.com/drive/folders/1Y-DM-wThAbeEBlg_MTXpfFz4UYNTd6O1?usp=drive_link)  |

Dasar tabel: kepenulisan dan penugasan yang tercatat pada dokumen P2/P3, bukan klaim bahwa setiap anggota menulis kode atau menjalankan uji P5 sendiri. Hasil P5 merupakan bukti bersama; atribusi implementasi individu belum lengkap pada Git. Nama mengikuti konfirmasi pengguna.

# **Masalah terbuka dan rencana berikutnya**

**Masalah yang masih menghambat** *F-1 placeholder token → E-1 502 F1\_INVALID\_TOKEN; D-2 ID tidak dikenal → 200, belum 404; metadata klien kosong. Integrasi masih lokal/mock; perubahan integrasi belum di-commit. Q-19 s.d. Q-24 belum seluruhnya dikonfirmasi; tidak mengklaim kompensasi Q-24. Riwayat P3 menyebut review E-2, tetapi P4 terbaru belum menguatkan dengan bukti pasangan.*

**Pekerjaan menuju pertemuan 6** *Usulan P6:Raihankoordinasi kontrak F-1 dan review E-2;Aidil/Candra ulang pembayaran; Ismail/Raden cocokkan agregat. Minta bukti konsumen E-2, alamat lintas laptop, penolakan upstream dan commit integrasi yang disepakati. Target sebelum demo P6, belum janji mitra. Kode lama tidak diubah dalam penyusunan laporan ini.*

# **Checklist sebelum pengumpulan**

\[x\] Versi demo dan cara menjalankan aplikasi dapat diperiksa dari repositori.

\[x\] Hasil buat, lihat, ubah, dan baca ulang memakai ID yang konsisten.

\[x\] Kasus valid dan ditolak memuat hasil aktual serta bukti konsistensi data.

\[x\] Status endpoint nyata/lokal/mock dan hasil review pasangan tercatat sesuai kondisi.

\[x\] Data uji fiktif, bukti tanpa rahasia, dan kontribusi anggota tercantum.

