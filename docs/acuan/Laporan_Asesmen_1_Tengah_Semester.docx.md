# **Template asesmen pertama tengah semester**

IF21W0705 \- Proyek Perangkat Lunak 

Gunakan dokumen ini untuk menyiapkan demo minggu 8, menautkan bukti pekerjaan, dan mencatat hasil asesmen setiap mahasiswa. Mahasiswa mengisi bagian A sampai I. Dosen menggunakan bagian J sampai M untuk penilaian dan umpan balik.

Satu kelompok menunjukkan satu alur utama yang berjalan, hasil uji berhasil dan ditolak, serta minimal satu konsumsi API nyata jika memiliki dependensi. Sisa dependensi dapat memakai mock sesuai kontrak dengan rencana penggantian. Kelompok 1 tidak diwajibkan mengonsumsi API.

Gandakan bagian H dan L untuk setiap anggota. Tabel boleh ditambah sesuai kebutuhan. Gunakan ID bukti pada bagian I untuk merujuk file yang sama. Data demo harus fiktif; samarkan token dan rahasia pada bukti.

# **A Identitas dan pelaksanaan**

**Kelas kelompok dan nomor pembagian kerja** *Kelas E; Kelompok 01; Modul 9*

**Nama modul dan proyek** *E-1: Pencatatan e-Faktur dan pajak proyek — Proyek Perangkat Lunak ERP PT Anaheim Nimbus Universal*

**Versi laporan dan tanggal** *v0.1; 2026-11-09*

**Penanggung jawab laporan** *Raihan Azzani Helmawan (233040135)*

**Repositori dan versi demo** *[https\://github.com/chandafa/PPL-E-1*](https://github.com/chandafa/PPL-E-1)*; Branch: dev; Commit:* [eba9dbe](https://github.com/chandafa/PPL-E-1/commit/eba9dbeeab0d507ac74e7ac969db3dc920af50a6)

**Lokasi kumpulan bukti** *Folder Utama [Proyek Perangkat Lunak E-1](https://drive.google.com/drive/folders/14Adr-Dk6JRbFG1GWGm3dEHSTIwT5ReGB)*

| Nama dan NIM | Peran pada proyek | Tanggung jawab saat demo |
| :---- | :---- | :---- |
| Raden Indra Prawirajaya; 233040043 | Koordinator Laporan, Penulis Spesifikasi Fitur Minimum (P2), PIC FTR-KE01-01 / BL-01 (Ekstraksi & Pencatatan PDF e-Faktur Keluaran, API-KE01-01 & API-KE01-02), Reviewer Rekap & Ekspor | Memandu pembukaan konteks modul E-1, memperagakan alur unggah & pratinjau ekstraksi PDF e-Faktur (FTR-KE01-01, UI-KE01-02), validasi duplikasi NSFP (VAL-02), perbaikan UI riwayat faktur, serta dokumentasi bukti uji (B-01 s.d. B-07) |
| Raihan Azzani Helmawan; 233040135 | Penulis Skema Data Awal (P2), PIC FTR-KE01-05 / BL-06 (Pembayaran & Pelaporan Pajak, API-KE01-08 & API-KE01-11), Koordinator Pemeriksaan Kontrak F-1/D-2, Reviewer Koreksi & Ringkasan API | Memperbaiki UI alur pencatatan pembayaran pajak dari Draft (INCOMPLETE) hingga Terkonfirmasi (CONFIRMED) beserta bukti bayar & NTPN (UI-KE01-05), serta menjelaskan kasus penolakan VAL-03, VAL-04 (duplikasi billing), dan VAL-05 (lebih bayar) |
| Ismail Abdul Fathan; 233040070 | PIC FTR-KE01-04 / BL-05 (Rekap Pajak Bulanan, API-KE01-07), Pengembang Integrasi Adapter Sumber Data Invoice D-2, Reviewer Pencarian & Detail Faktur (FTR-KE01-02) | Memperagakan perhitungan otomatis Rekap Pajak Bulanan per masa pajak (UI-KE01-04), pengecualian faktur Dibatalkan/Terganti dari total DPP/PPN, serta membuktikan pemanggilan HTTP nyata ke layanan invoice D-2 (port 8026\) |
| Muhammad Aidil Fikri; 233040059 | Penulis Utama Kontrak OpenAPI (P2/P3/P4), PIC FTR-KE01-03 / BL-02 & BL-03 (Koreksi, Faktur Pengganti, Pembatalan, & Audit Trail, API-KE01-05 & API-KE01-06) serta PIC FTR-KE01-06 / BL-07 (Ekspor XLSX/PDF, API-KE01-09) | Memperagakan koreksi nominal faktur, pembatalan/faktur pengganti, pemeriksaan log riwayat perubahan append-only (UI-KE01-03), ekspor laporan rekap ke Excel/PDF (UI-KE01-06), serta hasil uji regresi otomatis (219 tes) |
| Candra Kirana; 233040037 | Penulis Rancangan Antarmuka Inti (P2), Arsitek Codebase Awal & Integrasi Layanan, PIC FTR-KE01-02 / BL-04 (Pencarian, Filter, & Detail Faktur, API-KE01-03 & API-KE01-04) serta PIC FTR-KE01-07 / BL-08 (API Ringkasan Pajak E-2, API-KE01-10) | Mengimplementasi autentikasi JWT & otorisasi peran F-1 (port 4100, uji akses 200 vs 401/403), pencarian dan filter daftar faktur (UI-KE01-01), penanganan kegagalan dependensi (503), serta respons endpoint API ringkasan pajak untuk E-2 |

## **Isian pelaksanaan oleh dosen**

**Penilai dan mitra bila hadir** *\[nama penilai; mata kuliah dan semester\]*

**Jadwal durasi dan tenggat** *\[dosen menetapkan waktu, durasi, serta tenggat pengumpulan\]*

**Ketentuan pengumpulan** *\[LMS/lokasi unggah; format dan ketentuan tambahan yang ditetapkan\]*

# **B Kebutuhan dan cakupan produk**

Pilih target tengah semester untuk modul kelompok berdasarkan rencana sprint. Jelaskan apa yang sudah dapat dipakai pengguna dan apa yang masih tertunda. Hubungkan setiap fitur yang diklaim dengan sumber kebutuhan serta bukti implementasinya.

**Target modul pada asesmen pertama** *Menyediakan pencatatan dan pencarian Faktur Pajak Keluaran dari ekstraksi PDF e-Faktur yang terhubung ke invoice proyek D-2, koreksi/pembatalan faktur pengganti dengan riwayat audit (append-only), rekapitulasi pajak bulanan per masa pajak (YYYY-MM), pencatatan pembayaran dan pelaporan pajak (kode billing, NTPN, PDF e-Billing, bukti pembayaran) dari status Draft (INCOMPLETE) hingga Terkonfirmasi (CONFIRMED), ekspor laporan rekap ke Excel (.xlsx) dan PDF (.pdf), serta penyediaan API ringkasan pajak untuk modul hilir E-2 ([Spesifikasi Fitur Minimum v0.2](https://drive.google.com/file/d/1ZAMZewtkPB7VdO40fNjXw65Ucg7ooK2O/view?usp=drivesdk); [Backlog Awal v0.3](https://drive.google.com/file/d/1g5nK9LHTrn4St3Ik0SVRb4j3MH5hOLRh/view?usp=drivesdk)).*

**Aktor dan hasil alur utama** *Aktor berwenang: Admin, CEO, dan COO (memakai hak akses setara sementara berdasarkan BL-09 / Q-01 / Q-19 melalui autentikasi JWT F-1; Pemicu: invoice proyek telah tersedia pada modul D-2 dan berkas PDF e-Faktur siap dicatat. Keluaran akhir yang terlihat: faktur pajak keluaran tersimpan berstatus NORMAL dan tertaut ke invoiceId/projectId D-2, riwayat audit CREATE/UPDATE tercatat, rekap masa pajak bulanan menghitung total DPP/PPN faktur aktif secara otomatis, catatan pembayaran beralih dari Draft (INCOMPLETE) menjadi Terkonfirmasi (CONFIRMED) dengan selisih Rp 0,00 setelah NTPN dan PDF bukti pembayaran dilengkapi, serta rekap dapat diekspor ke XLSX/PDF dan dibaca lewat API ringkasan pajak.*

**Batas modul** *Data dan proses milik E-1: entitas FakturPajak (ENT-KE01-01), ItemFaktur (ENT-KE01-02), RekapPajakBulanan (ENT-KE01-03), PembayaranPajak (ENT-KE01-04), dan RiwayatPerubahanFaktur (ENT-KE01-05) beserta ekstraksi PDF e-Faktur, validasi pajak, agregasi rekap bulanan, dan ekspor laporan. Data dari layanan lain: identitas, autentikasi JWT, status aktif akun, dan peran (akunId, kodePeran) dari F-1 (ENT-F1-01, ENT-F1-02); referensi dan nilai komersial invoice (invoiceId, projectId milik D-1, serta clientId milik F-6 bila tersedia) dari D-2 (ENT-K02-04). Di luar cakupan E-1: E-1 tidak memanggil API F-2, F-6, atau D-1 secara langsung; tidak menerbitkan nomor NSFP/e-Faktur; tidak menghitung nilai komersial invoice D-2; tidak melakukan integrasi host-to-host langsung ke DJP (Coretax/PJAP); serta menunda Faktur Pajak Masukan/bukti potong sampai konfirmasi Q-08/Q-20.*

| ID fitur | Kebutuhan dan sumber | Hasil yang diklaim | Status dan bukti |
| :---- | :---- | :---- | :---- |
| FTR-KE01-01 (BL-01) | Pencatatan & unggah PDF e-Faktur Keluaran yang tertaut ke invoice D-2 ([Pembagian Kerja Modul 9](https://drive.google.com/file/d/1HmlR9SBiBtUxBdgaSo7YzmtghtkLQCXg/view?usp=drivesdk); Jawaban Mitra Q-02, Q-04, Q-07; [Spesifikasi Fitur v0.2](https://drive.google.com/file/d/1ZAMZewtkPB7VdO40fNjXw65Ucg7ooK2O/view?usp=drivesdk)) | Pengguna berwenang memilih invoice D-2, mengunggah PDF e-Faktur, melihat pratinjau ekstraksi (API-KE01-01) tanpa simpan parsial, lalu menyimpan faktur keluaran (API-KE01-02) di UI-KE01-02 lengkap dengan item dan relasi projectId. | Selesai teruji; Bukti B-01, B-03, B-04 ([Video B-01.mkv](https://drive.google.com/file/d/1pxD6GnecCJcwIUghJ9T11x7H82WC2u7s/view?usp=drivesdk), [A-02.png](https://drive.google.com/file/d/1V6ruDY7EHKqn2fuucktdJ_-snZmLIf1T/view?usp=drivesdk), [Bukti Catat Faktur](https://drive.google.com/file/d/1bX_lKVHZgoySUP10286UaOIJv0mj8EBY/view?usp=drivesdk)) |
| FTR-KE01-02 (BL-04) | Pencarian, filter, dan tampilan detail faktur pajak berdasarkan NSFP, proyek, klien, masa pajak, dan status (Jawaban Mitra Q-16; [Spesifikasi Fitur v0.2](https://drive.google.com/file/d/1ZAMZewtkPB7VdO40fNjXw65Ucg7ooK2O/view?usp=drivesdk)) | Pengguna berwenang mencari/memfilter daftar faktur (API-KE01-03) di UI-KE01-01 dan membuka rincian identitas, nilai DPP/PPN/PPnBM, rincian barang/jasa, tautan PDF, serta relasi faktur asal/pengganti (API-KE01-04) di UI-KE01-03. | Selesai teruji; Bukti B-02, B-04 ([Video B-02.mkv](https://drive.google.com/file/d/16WVjNbLdyJl3CazicxufxvJstx1QGxAh/view?usp=drivesdk), [Screenshot B-02.png](https://drive.google.com/file/d/1-LfdeZDjUN9bTkfcfXeWEpxgjOf5uTso/view?usp=drivesdk), [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)) |
| FTR-KE01-03 (BL-02, BL-03) | Penandaan status (NORMAL, REPLACEMENT, CANCELLED), penautan faktur pengganti, koreksi nilai e-Faktur, dan riwayat audit perubahan (Jawaban Mitra Q-05, Q-06, Q-07; SOP Traceability) | Pengguna berwenang mengoreksi nominal/atribut faktur atau membatalkan faktur (API-KE01-05), mencatat faktur pengganti yang menonaktifkan faktur asal, serta memeriksa jejak audit before/after secara kronologis (API-KE01-06) di UI-KE01-03. | Selesai teruji; Bukti B-04 ([Video B-03.mkv](https://drive.google.com/file/d/1xtLgbe6sT-RU1CHWLxVUltqsY8-UieCP/view?usp=drivesdk), [Video B-04.mkv](https://drive.google.com/file/d/1sGnkFIBfEyDeQ99wuKsrU8_ZDOY4EnBf/view?usp=drivesdk), [VAL-01.mkv](https://drive.google.com/file/d/1gh-rPxvLf4ilG80rK0JJSugah17hU3WK/view?usp=drivesdk)) |
| FTR-KE01-04 (BL-05) | Rekapitulasi pajak bulanan per masa pajak (YYYY-MM) tanpa tahap approval berjenjang (Jawaban Mitra Q-03, Q-11, Q-12, Q-13, Q-14) | Sistem menghitung otomatis total DPP, PPN, dan PPnBM dari faktur aktif pada masa pajak terpilih (API-KE01-07) di UI-KE01-04, mengecualikan faktur CANCELLED/Terganti (isCounted=false), dan menampilkan selisih setoran. | Selesai teruji; Bukti B-04 ([Video B-06.mkv](https://drive.google.com/file/d/1lbvpUlZcvHCJwrCEmiUN4W7rAsg87p7Z/view?usp=drivesdk), [Video B-07.mkv](https://drive.google.com/file/d/1mZCdd-HlvNJ1Rcyeg5tuDa5NxxMS2s6k/view?usp=drivesdk), [Bukti Pembayaran Pajak](https://drive.google.com/file/d/1wGq21ZPts9MDdIM-z7OD4tAFvV5sZuUh/view?usp=drivesdk)) |
| FTR-KE01-05 (BL-06) | Pencatatan pembayaran dan pelaporan pajak bulanan mencakup jumlah setor, kode billing, NTPN, PDF e-Billing, dan bukti pembayaran (Jawaban Mitra Q-02, Q-09, Q-10) | Pengguna mencatat pembayaran awal berstatus Draft/INCOMPLETE (API-KE01-08) lalu melengkapi NTPN dan PDF bukti pembayaran hingga berstatus Terkonfirmasi/CONFIRMED (API-KE01-11) di UI-KE01-05 dengan validasi anti-duplikasi & anti-lebih bayar. | Selesai teruji; Bukti B-04 ([Video B-05.mkv](https://drive.google.com/file/d/1dIWIHYxi9RBq0W0ebeQPyCXndIzVwizC/view?usp=drivesdk), [VAL-03.mkv](https://drive.google.com/file/d/1wn8zA-ac8SckHv09kbZvMhBzY58wlv7d/view?usp=drivesdk), [VAL-04.mkv](https://drive.google.com/file/d/1MbrikOBXDPQzOBNON61gCroPjuLIYUIJ/view?usp=drivesdk), [VAL-05.mkv](https://drive.google.com/file/d/1vHxQLkF6l4X3w6Hn6jgXSdLgL0IdICRT/view?usp=drivesdk)) |
| FTR-KE01-06 (BL-07) | Ekspor laporan rekap pajak bulanan ke berkas Excel (.xlsx) dan PDF (.pdf) yang identik dengan tampilan layar (Jawaban Mitra Q-13, Q-15) | Pengguna berwenang memilih format XLSX atau PDF pada dialog UI-KE01-06 dan mengunduh berkas laporan rekap masa pajak melalui API-KE01-09; format selain xlsx/pdf ditolak HTTP 400\. | Selesai teruji; Bukti B-03, B-04 ([validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk), [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)) |
| FTR-KE01-07 (BL-08) | Penyediaan API ringkasan pajak per masa pajak dan proyek untuk modul hilir E-2 ([Pembagian Kerja Modul 9 & 10](https://drive.google.com/file/d/1HmlR9SBiBtUxBdgaSo7YzmtghtkLQCXg/view?usp=drivesdk)) | Endpoint GET /api/v1/tax/summary (API-KE01-10) mengembalikan JSON ringkasan pajak aktif yang konsisten dengan rekap bulanan tanpa mengekspos dokumen sensitif/lampiran. | Selesai teruji (diuji melalui HTTP runner E-1; integrasi UI E-2 menunggu kesiapan aplikasi E-2); Bukti B-03, B-04 ([api-ke01-10-success.json](https://drive.google.com/file/d/1wgdS9-V_Ymwfk8gZQNotuCu7kFShJB7B/view?usp=drivesdk), [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)) |
| BL-09 (Lintas Fitur) | Pembatasan akses modul dan operasi pajak berdasarkan identitas dan peran pengguna dari layanan F-1 (Jawaban Mitra Q-01; Slide 2 Pertemuan 2\) | Middleware autentikasi E-1 memvalidasi JWT F-1 dan mengecek peran aktif ke F-1; hanya Admin, CEO, dan COO yang diizinkan (200 OK), sedangkan peran lain ditolak 403 dan tanpa token ditolak 401\. | Selesai teruji; Bukti B-03, B-04 ([A-05.png](https://drive.google.com/file/d/1-6RFlobhRjyQe3ew2PvlDVT7YoskyQDO/view?usp=drivesdk), [A-06.png](https://drive.google.com/file/d/1mMy2j2ZozhSYkn0KQBrMYFtxmhZPrf57/view?usp=drivesdk), [A-07.png](https://drive.google.com/file/d/1Nu8TnNB9uWMbHx7ZmfdJEyKqF_R2f4qQ/view?usp=drivesdk)) |
| BL-10 (Tambahan P2) | Pengaturan tanggal jatuh tempo dan notifikasi pengingat pembayaran pajak bulanan (Jawaban Mitra Q-09, Q-18) | Konfigurasi pengingat pembayaran masa pajak sebelum tanggal 15 bulan berikutnya (ditetapkan di luar cakupan minimum asesmen tengah semester sesuai dokumen spesifikasi fitur v0.2). | Belum dikerjakan (dijadwalkan pasca-asesmen tengah semester setelah seluruh integrasi lintas kelompok P0 stabil); Bukti B-02, B-05 |

Gunakan status selesai teruji, selesai belum teruji, sebagian, atau belum dikerjakan. Status selesai teruji harus mempunyai hasil uji yang dapat diperiksa.

## **Aturan bisnis dan pengecualian**

| Aturan atau pengecualian | Dasar keputusan | Cara memeriksa |
| :---- | :---- | :---- |
| Relasi 1 Invoice : 1 Faktur Aktif & Keunikan NSFP (VAL-02): Satu invoice D-2 hanya boleh memiliki tepat satu faktur berstatus aktif (NORMAL yang belum diganti atau REPLACEMENT), dan nomor seri faktur pajak (NSFP) wajib unik di seluruh sistem. | Keputusan Mitra Q-02 & Q-04 ([Pertanyaan Mitra v0.3](https://drive.google.com/file/d/15WnSkbXFUHii85p2ANPv5PMkGX2bPTfU/view?usp=drivesdk), 14 Okt 2026); BL-01 & FTR-KE01-01. | UJI-02 / VAL-02: Unggah PDF dengan NSFP yang sudah terdaftar atau untuk invoice yang sudah memiliki faktur aktif \-\> ditolak HTTP 409 (DUPLICATE\_NSFP / INVOICE\_ALREADY\_HAS\_ACTIVE\_TAX\_INVOICE) dan jumlah baris tabel tetap. |
| Pratinjau Ekstraksi Tanpa Simpan Parsial & Validasi Referensi D-2: Kegagalan ekstraksi PDF atau ketidaktersediaan layanan/ID invoice D-2 tidak boleh meninggalkan record faktur/file setengah jadi. | Keputusan Mitra Q-02; Rancangan Antarmuka UI-KE01-02 (v0.2, 9 Okt 2026); Kontrak API-KE01-01 & API-KE01-02. | UJI-01 & UJI-04 (UI-01, UI-03, V-02): Panggil POST /api/v1/tax-invoices/extractions \-\> daftar faktur tetap kosong sampai disimpan; matikan D-2 atau kirim ID invoice fiktif \-\> ditolak HTTP 503 D2\_UNAVAILABLE / HTTP 404 INVOICE\_NOT\_FOUND. |
| Koreksi Nominal Non-Negatif & Riwayat Audit Append-Only (VAL-01): Koreksi nilai faktur atau pembatalan tidak pernah menimpa/menghapus jejak lama, melainkan menambah baris RiwayatPerubahanFaktur (CREATE, UPDATE, STATUS\_CHANGE) dengan snapshot before/after. | Keputusan Mitra Q-05, Q-06, Q-07 & SOP Change/Traceability; Skema ENT-KE01-05 (v0.2, 9 Okt 2026). Pembedaan aksi DELETE vs STATUS\_CHANGE masih berupa asumsi terbuka Q-21. | UJI-01 & UJI-02 (B-03, B-04, VAL-01): Kirim PATCH nominal positif \-\> tersimpan & menambah log UPDATE; kirim PATCH nominal negatif (-1.00) \-\> ditolak HTTP 400 INVALID\_CHANGE dan nilai lama tidak berubah. |
| Perhitungan Rekap Bulanan Otomatis & Eksklusi Faktur Batal/Terganti: Rekap masa pajak dihitung langsung tanpa approval berjenjang; faktur berstatus CANCELLED dan faktur asal yang telah diganti tetap tampil di tabel (isCounted=false) namun tidak dijumlahkan ke total DPP/PPN. | Keputusan Mitra Q-03, Q-11, Q-12, Q-13, Q-14 ([Pertanyaan Mitra v0.3](https://drive.google.com/file/d/15WnSkbXFUHii85p2ANPv5PMkGX2bPTfU/view?usp=drivesdk)). | UJI-01 (B-06, B-07): Buka GET /api/v1/tax-recaps/{taxPeriod} \-\> verifikasi totalPpn hanya menjumlahkan faktur dengan isCounted=true. |
| Dua Tahap Pembayaran, Keunikan Billing, & Larangan Lebih Bayar (VAL-03, VAL-04, VAL-05): Pembayaran tanpa NTPN/bukti bayar tersimpan sebagai INCOMPLETE (Draft) dan baru menjadi CONFIRMED jika NTPN \+ PDF bukti bayar lengkap; billingId wajib unik; setoran tidak boleh melebihi kewajiban PPN (selisih \<= 0). | Keputusan Mitra Q-02, Q-09, Q-10; Kebijakan Operasional Pajak FTR-KE01-05 (v0.2) & Kontrak API Final v0.3. | UJI-01 & UJI-02 (B-05, B-06, VAL-03, VAL-04, VAL-05): PATCH konfirmasi tanpa bukti bayar \-\> ditolak HTTP 400 INVALID\_PAYMENT; POST billingId duplikat \-\> ditolak HTTP 409 DUPLICATE\_BILLING\_ID; POST amountPaid \> PPN \-\> ditolak HTTP 400 OVERPAYMENT\_NOT\_ALLOWED. |
| Otorisasi Peran Berbasis Token F-1 (BL-09): Hanya peran Admin, CEO, dan COO dengan akun berstatus aktif di F-1 yang boleh mengakses endpoint dan layar E-1; peran lain atau tanpa token wajib ditolak. | Keputusan Mitra Q-01 & Slide 2 Pertemuan 2; kesetaraan hak penuh antara Admin, CEO, dan COO merupakan asumsi sementara yang menunggu konfirmasi Q-19. | UJI-03 (A-05, A-06, A-07): Request dengan JWT COO/Admin aktif \-\> 200 OK; tanpa token/token rusak \-\> 401 Unauthorized; token EMPLOYEE/CTO atau akun nonaktif \-\> 403 Forbidden. |

**Kebutuhan yang belum pasti** *Enam pertanyaan mitra (Q-19 s.d. Q-24 pada [Pertanyaan Mitra v0.3](https://drive.google.com/file/d/15WnSkbXFUHii85p2ANPv5PMkGX2bPTfU/view?usp=drivesdk)) dan isu kontrak lintas layanan (OPEN-01 s.d. OPEN-09 pada [Kontrak API Final v0.3](https://drive.google.com/file/d/19XI58jcL5sBBR0OIDVWx30C77aKZRUE_/view?usp=drivesdk)): (1) Q-19/OPEN-01: pembedaan matriks hak akses per aksi antara Admin, CEO, dan COO (dampak: sementara ketiga peran diberi hak penuh yang sama sesuai BL-09); (2) Q-20/OPEN-02: kepastian apakah Faktur Pajak Masukan/bukti potong diperlukan dan dokumen sumber penautannya (dampak: tidak dimasukkan ke alur demo tengah semester); (3) Q-21/OPEN-03: penegasan aksi log audit untuk pembatalan/penghapusan operasional apakah cukup STATUS\_CHANGE (CANCELLED) atau memerlukan aksi DELETE terpisah; (4) Q-22/OPEN-04: batasan field publik vs internal pada API ringkasan pajak untuk E-2; (5) Q-23/OPEN-05: kepastian tidak diperlukannya integrasi host-to-host DJP pada tahap lanjut; (6) Q-24/OPEN-06: perlakuan kompensasi kelebihan/kurang bayar lintas masa pajak; (7) OPEN-07 & OPEN-08: penyediaan endpoint daftar seluruh invoice dan atribut clientId pada D-2 serta klaim iss/aud pada JWT F-1. Pemilik keputusan: Mitra/Dosen bersama tim E-1, F-1, D-2, dan E-2; target konfirmasi: Minggu 8–9.*

**Perubahan cakupan sejak backlog awal** *(1) Penyatuan BL-02 (status faktur & penautan faktur pengganti) dan BL-03 (koreksi, pembatalan, & riwayat perubahan) menjadi satu fitur terpadu FTR-KE01-03 agar alur audit dan koreksi di layar detail (UI-KE01-03) tidak terpecah; (2) Pengeluaran Faktur Pajak Masukan/bukti potong (sempat tertulis sebagai FTR-KE01-02 pada draf v0.1) dari cakupan fitur minimum v0.2 karena mitra menjawab 'Skip' pada Q-08 dan masih menunggu kepastian Q-20; (3) Penempatan BL-10 (pengingat jatuh tempo pembayaran pajak berprioritas pada P2) di luar target minimum demo tengah semester agar tim fokus menuntaskan alur inti dan integrasi API dengan prioritas tertinggi (fitur inti/krusial); (4) Penambahan operasi ke-11 (API-KE01-11: PATCH /api/v1/tax-payments/{taxPaymentId}) pada Pertemuan 3–4 untuk memisahkan penyimpanan pembayaran Draft (INCOMPLETE) dan pelengkapan NTPN \+ bukti bayar menjadi Terkonfirmasi (CONFIRMED). Disepakati oleh seluruh anggota tim E-1 berdasarkan review Pertemuan 2–4 ([Spesifikasi Fitur Minimum v0.2](https://drive.google.com/file/d/1ZAMZewtkPB7VdO40fNjXw65Ucg7ooK2O/view?usp=drivesdk), [Kontrak API Final v0.3](https://drive.google.com/file/d/19XI58jcL5sBBR0OIDVWx30C77aKZRUE_/view?usp=drivesdk)).*

# **C Rancangan dan keputusan solusi**

Rujuk rancangan yang sesuai dengan versi aplikasi demo. Jelaskan batas layanan dan alasan keputusan yang memengaruhi alur pengguna. Untuk pilihan teknologi utama, sebutkan alternatif yang pernah dipertimbangkan serta kendala waktu atau kemampuan tim.

**Platform dan komponen utama** *Backend & Antarmuka Web: PHP 8.4.24 dengan framework Laravel 13 (monolitik SSR Blade \+ REST API /api/v1/... pada proyek e1-api, berjalan di port 8087 pada konfigurasi integrasi atau port 8000/8080 pada lokal); Penyimpanan Basis Data: PostgreSQL 18 (database utama e1\_pajak) dan penyimpanan berkas lokal untuk PDF e-Faktur, e-Billing, serta bukti pembayaran; Tooling & Pengujian Otomatis: Node.js untuk asset bundling serta runner pengujian HTTP otomatis dan validasi skema OpenAPI ([Laporan Demo P4](https://drive.google.com/file/d/1qA_J4yxiTFnWpBxUsSQK31zGGzVLk6qP/view?usp=drivesdk), [Laporan Integrasi P6](https://drive.google.com/file/d/1nZW0jPeRRuST0pKYaet3FhUuNnwkmtNk/view?usp=drivesdk)).*

**Batas layanan dan pemilik data** *Layanan E-1 adalah pemilik kanonis atas 5 entitas pajak proyek: FakturPajak (ENT-KE01-01), ItemFaktur (ENT-KE01-02), RekapPajakBulanan (ENT-KE01-03), PembayaranPajak (ENT-KE01-04), dan RiwayatPerubahanFaktur (ENT-KE01-05) dengan seluruh primary key menggunakan string UUID v7. Produsen hulu yang dikonsumsi E-1 melalui HTTP tanpa akses database lintas kelompok: (1) F-1 (port 4100\) sebagai pemilik kanonis Akun (ENT-F1-01, akunId) dan Peran (ENT-F1-02, kodePeran); (2) D-2 (port 8026\) sebagai pemilik kanonis Invoice komersial (ENT-K02-04, invoiceId) yang menyertakan referensi projectId (milik D-1) dan clientId (milik F-6 bila tersedia). Konsumen hilir yang dilayani E-1: E-2 (Arus kas dan dasbor keuangan manajemen) melalui endpoint agregat GET /api/v1/tax/summary.*

**Diagram dan model data** *Bukti B-02 ([03\_Skema\_Data\_Awal\_E-1\_v0.1.docx](https://drive.google.com/file/d/1Vl6UN21x-PkK1vQpGa-XPpkFsqC6L5zx/view?usp=drivesdk)): memuat diagram ERD dan kamus data lengkap untuk ENT-KE01-01 s.d. ENT-KE01-05 beserta entitas rujukan lintas layanan ENT-F1-01, ENT-F1-02, dan ENT-K02-04. Relasi kunci: Invoice D-2 ke FakturPajak (1 : 1 faktur aktif; riwayat batal/pengganti tetap disimpan); FakturPajak asal ke FakturPajak pengganti (1 : 1 melalui replacesTaxInvoiceId); FakturPajak ke ItemFaktur (1 : N); FakturPajak ke RiwayatPerubahanFaktur (1 : N append-only); RekapPajakBulanan ke FakturPajak dan PembayaranPajak (1 : N berdasarkan kunci unik taxPeriod YYYY-MM).*

**Antarmuka dan akses pengguna** *Bukti B-02 ([02\_Rancangan\_Antarmuka\_Inti\_E-1\_v0.2.docx](https://drive.google.com/file/d/1Vr9Q7e9MpcgPbZdcuttivEsSa0UkWkWW/view?usp=drivesdk)): mencakup 6 layar utama yang hanya dapat diakses oleh peran Admin, CEO, dan COO (peran lain ditolak HTTP 403): UI-KE01-01 (Daftar & Pencarian Faktur), UI-KE01-02 (Pencatatan e-Faktur Keluaran & Pratinjau Ekstraksi PDF), UI-KE01-03 (Detail, Koreksi, Faktur Pengganti, Pembatalan, & Riwayat Audit Faktur), UI-KE01-04 (Rekap Pajak Bulanan), UI-KE01-05 (Pencatatan & Konfirmasi Pembayaran Pajak), dan UI-KE01-06 (Dialog Ekspor Rekap XLSX/PDF). API ringkasan pajak (FTR-KE01-07) dikonsumsi sistem E-2 tanpa layar khusus.*

**Kontrak API** *Bukti B-03 ([openapi.yaml di GitHub branch dev](https://github.com/chandafa/PPL-E-1/blob/dev/openapi.yaml) versi v0.2.1 commit b3713bc; salinan Drive [openapi.yaml P3](https://drive.google.com/file/d/1sHqbPcf55nF20LnHMcGPL3jP9dX7pJkg/view?usp=drivesdk), [Tugas OpenAPI Awal P3](https://drive.google.com/file/d/1yqg9fxSGf4G3OoY3yNVLkerI0hVK5tNM/view?usp=drivesdk), dan [Kontrak API Final P4 v0.3](https://drive.google.com/file/d/19XI58jcL5sBBR0OIDVWx30C77aKZRUE_/view?usp=drivesdk)): mendefinisikan 11 operasi REST API yang seluruhnya telah diimplementasikan dan tervalidasi otomatis pada aplikasi: API-KE01-01 (POST /api/v1/tax-invoices/extractions), API-KE01-02 (POST /api/v1/tax-invoices/outgoing), API-KE01-03 (GET /api/v1/tax-invoices), API-KE01-04 (GET /api/v1/tax-invoices/{taxInvoiceId}), API-KE01-05 (PATCH /api/v1/tax-invoices/{taxInvoiceId}), API-KE01-06 (GET /api/v1/tax-invoices/{taxInvoiceId}/history), API-KE01-07 (GET /api/v1/tax-recaps/{taxPeriod}), API-KE01-08 (POST /api/v1/tax-payments), API-KE01-09 (GET /api/v1/tax-recaps/{taxPeriod}/export?format=xlsx\|pdf), API-KE01-10 (GET /api/v1/tax/summary?taxPeriod=YYYY-MM\&projectId={opsional}), dan API-KE01-11 (PATCH /api/v1/tax-payments/{taxPaymentId}).*

## **Keputusan yang memengaruhi produk**

| Keputusan | Alasan dan alternatif | Bukti evaluasi atau review |
| :---- | :---- | :---- |
| Arsitektur Monolitik Laravel 13 (PHP 8.4) \+ PostgreSQL 18 \+ Adapter HTTP Lintas Layanan | Memenuhi kebutuhan ekstraksi PDF, transaksi relasional berintegritas tinggi (UUID v7 & snapshot JSON audit), antarmuka web SSR (Blade), serta penyediaan REST API OpenAPI dalam satu codebase terpadu. Alternatif yang dipertimbangkan: memisahkan frontend SPA (React/Vue) dan backend Node.js/Express atau Go; tidak dipilih karena waktu setup autentikasi/CORS ganda dan seluruh 5 anggota lebih produktif di ekosistem PHP/Laravel. | Terbukti pada eksekusi 219 unit/feature tests dan suite integrasi 42 HTTP requests di port 8087 ([Laporan Demo P4](https://drive.google.com/file/d/1qA_J4yxiTFnWpBxUsSQK31zGGzVLk6qP/view?usp=drivesdk), [bukti-http.json P6](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)). |
| Pemisahan Endpoint Pratinjau Ekstraksi PDF (API-KE01-01) dan Penyimpanan Faktur (API-KE01-02) serta Rekap sebagai Read Model Dinamis (ENT-KE01-03) | Mencegah masuknya data faktur parsial/rusak ke database ketika PDF gagal diekstrak atau referensi invoice D-2 bermasalah, serta memastikan angka rekap bulanan dan API ringkasan E-2 selalu sinkron dengan status faktur terbaru tanpa tabel rekap manual yang rawan selisih. Alternatif: simpan langsung saat upload PDF dan simpan tabel rekap statis. | Diuji pada langkah 3–4 [bukti\_demo\_alur\_lokal\_pertama.json](https://drive.google.com/file/d/1Ut9V3Is2ezDZCUPk53KAGYd0bhMxvpI-/view?usp=drivesdk) dan \`UI-01\` P6: setelah pratinjau ekstraksi, tabel faktur terbukti tetap kosong (totalItems: 0\) hingga pengguna menekan Simpan. |
| Model Dua Tahap Pembayaran Pajak (POST Draft INCOMPLETE di API-KE01-08 lalu PATCH CONFIRMED di API-KE01-11) & Pembatasan Field Publik API-KE01-10 | Menyesuaikan praktik lapangan di mana pembuatan kode e-Billing mendahului terbitnya NTPN dan bukti setor bank, sekaligus menjaga privasi dokumen pajak agar konsumen hilir (E-2) hanya menerima agregat nominal tanpa akses ke file PDF e-Faktur, NTPN, atau bukti bayar. | Penambahan operasi ke-11 pada [Kontrak API Final v0.3](https://drive.google.com/file/d/19XI58jcL5sBBR0OIDVWx30C77aKZRUE_/view?usp=drivesdk) dan validasi penuh 11 operasi pada [validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk) (Bukti B-03, B-04). |

**Kesesuaian rancangan dan implementasi** *Seluruh 6 layar antarmuka (UI-KE01-01 s.d. UI-KE01-06), 5 entitas basis data (ENT-KE01-01 s.d. ENT-KE01-05), dan 11 operasi OpenAPI v0.2.1 (API-KE01-01 s.d. API-KE01-11) telah sesuai antara rancangan dan implementasi (terbukti dari 21 respons JSON dan 2 ekspor biner yang lulus 100% pada [validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk)). Perbedaan yang masih ada berasal dari kesiapan layanan hulu: (1) JWT demo F-1 belum menyertakan klaim iss dan aud (F1-INT-01), sehingga E-1 menyediakan profil verifikasi lokal eksplisit; (2) D-2 baru menyediakan endpoint detail per ID (GET /api/v1/invoices/{invoiceId}) dan belum menyediakan endpoint daftar seluruh invoice (GET /api/v1/invoices mengembalikan 405, D2-REQ-01/02) serta belum mengirimkan clientId, sehingga pemilihan daftar invoice di UI masih dibantu seed/input ID dan clientId disimpan null.*

**Perbaikan berdasarkan masukan** *(1) Masukan mitra pada Q-03 bahwa faktur tidak memerlukan approval berjenjang tetapi butuh akses detail dari halaman rekap \-\> ditindaklanjuti dengan menghapus tahap approval dan menambahkan tombol Detail per faktur pada layar rekap (UI-KE01-04); (2) Evaluasi alur pembayaran pada P3/P4 bahwa kode e-Billing dan NTPN/bukti bayar sering diperoleh pada waktu berbeda \-\> ditindaklanjuti dengan menambah endpoint API-KE01-11 (PATCH /api/v1/tax-payments/{taxPaymentId}) agar pembayaran dapat disimpan sebagai Draft (INCOMPLETE) lalu dikonfirmasi kemudian; (3) Temuan pengujian P5 terhadap duplikasi kode billing dan risiko kelebihan bayar \-\> ditindaklanjuti oleh Raihan dan Raden pada commit [7350465](https://github.com/chandafa/PPL-E-1/commit/7350465e97a0d3fea5e38878838510f43adc9746), [c3e9cfc](https://github.com/chandafa/PPL-E-1/commit/c3e9cfc0128c81708946a322406e2371598645b1), dan [240168f](https://github.com/chandafa/PPL-E-1/commit/240168fa4a722023722f4b41dfa72e4ed4f241f7) dengan menambahkan validasi VAL-04 (409 DUPLICATE\_BILLING\_ID) dan VAL-05 (400 OVERPAYMENT\_NOT\_ALLOWED) serta perbaikan tampilan riwayat perubahan faktur ([8a6e118](https://github.com/chandafa/PPL-E-1/commit/8a6e118fcbd0e71f639baf1ac1e42de9a50f2ae7)); (4) Temuan integrasi P6 terkait 4 migrasi tertinggal dan konfigurasi adapter \-\> diperbaiki pada commit 19334bc sehingga seluruh 219 automated tests dan 42 HTTP integration checks lulus.*

**Pertimbangan sumber daya** *Dengan 5 anggota tim dan waktu pengerjaan 6 minggu efektif sebelum asesmen tengah semester, tim memilih arsitektur monolitik Laravel 13 (menggabungkan REST API dan antarmuka Blade SSR dalam satu repositori) dibandingkan memisahkan repositori SPA frontend dan backend agar tidak terjadi duplikasi waktu setup autentikasi, CORS, dan deployment. Selain itu, karena layanan pasangan F-1 dan D-2 sempat belum siap pada Pertemuan 4–5, tim merancang pola Driver/Adapter (D2\_DRIVER=http\|mock dan E1\_DEV\_LOGIN=true\|false) serta skrip komposer terpadu (composer integration) agar pengembangan dan pengujian anggota tidak terblokir oleh jadwal kelompok lain.*

# **D Skenario demo dan lingkungan uji**

Tulis langkah yang dapat diikuti reviewer dari kondisi awal. Gunakan versi repo yang dicantumkan pada bagian A. Simpan data awal dan cara mengulangnya agar hasil demo dapat diperiksa kembali.

| Persiapan | Isian kelompok |
| :---- | :---- |
| Menjalankan aplikasi | Prasyarat: PHP 8.4.24, Composer, PostgreSQL 18 (DB: \`e1\_pajak\`), dan [Node.js](http://Node.js). Menjalankan perintah berikut di terminal : composer install Konfigurasi \`.env\` utama integrasi: \`APP\_URL=http\://127.0.0.1:8087\`, dan set username dan password dari database lokal anda Perintah Clone F1 dan D2, migrate, seed sekaligus: \`composer integration\`  Jalankan perintah untuk menjalankan ketiga layanan sekaligis“composer integration run”([README Repo E-1](https://github.com/chandafa/PPL-E-1/blob/dev/README.md)). |
| Data awal dan pemulihan | Lokasi seed & fixture: \`database/seeders\` dan folder fixture uji (\`efaktur.pdf\`, \`efaktur-pengganti.pdf\`, \`e-billing-2026-11-001.pdf\`, \`bukti-pembayaran.pdf\` sebagaimana tercatat di [manifest.json](https://drive.google.com/file/d/1iahPiGRxKukjuI4pA1pEX4E_q_dmSs9G/view?usp=drivesdk)). ID fiktif: invoice D-2 \`inv-demo-sample\` \-\> proyek \`prj-demo-001\` (DPP Rp 100.000.000,00; PPN Rp 11.000.000,00; masa pajak \`2026-11\`), serta \`inv-demo-004\` \-\> \`prj-demo-003\` (DPP Rp 120.000.000,00; PPN Rp 13.200.000,00; NSFP \`010.000-26.12345678\`). Cara mengembalikan keadaan awal: jalankan \`php artisan migrate:fresh \--seed\`. |
| Akun dan layanan | Peran uji berwenang: akun F-1 \`yuril.salsabila\` (\`roleCode: COO\`, \`accountId: 01929b4a-6e2a-7b3f-8c71-0ab4e3d9f2a1\`). Peran uji tidak berwenang (untuk demo penolakan 403): \`EMPLOYEE\` (F-1).  Layanan yang harus aktif saat demo integrasi: E-1 di port \`8087\`, F-1 (Node.js) di port \`4100\`, dan D-2 (Laravel/DB) di port \`8026\`. |

**Nama alur dan fitur yang diuji** *Alur Utama End-to-End: Login Identitas F-1 \-\> Pratinjau Ekstraksi PDF e-Faktur & Validasi Invoice Nyata D-2 \-\> Simpan Faktur Pajak Keluaran \-\> Koreksi & Riwayat Audit \-\> Rekap Pajak Bulanan \-\> Pencatatan Pembayaran Draft hingga Konfirmasi NTPN & Bukti Bayar \-\> Ekspor Rekap & API Ringkasan Pajak. Aktor: COO (yuril.salsabila dari F-1) Fitur yang diuji: FTR-KE01-01 s.d. FTR-KE01-07 (BL-01 s.d. BL-09).*

| No | Aksi dan masukan | Hasil yang diharapkan | Hasil latihan dan bukti |
| :---- | :---- | :---- | :---- |
| 1 | Aktor COO (\`yuril.salsabila\`) membuka halaman login E-1 (\`http\://127.0.0.1:8087\`) dan masuk menggunakan kredensial F-1 (\`POST /api/auth/f1/login\` \-\> \`POST http\://127.0.0.1:4100/auth/login\`). | Layanan F-1 mengembalikan HTTP 200 beserta JWT HS256 yang sah; E-1 memverifikasi peran aktif (\`GET /accounts/{id}/role\`) dan menampilkan daftar faktur (\`UI-KE01-01\`). | Lulus (HTTP 200); sesi aplikasi menggunakan JWT F-1 tanpa akun demo lokal. Bukti B-03, B-04 ([A-01.png](https://drive.google.com/file/d/1PCGNLm5se3PCG6z0XUe2rWI5WGif6xDz/view?usp=drivesdk), [A-05.png](https://drive.google.com/file/d/1-6RFlobhRjyQe3ew2PvlDVT7YoskyQDO/view?usp=drivesdk)) |
| 2 | Pada layar \`UI-KE01-02\` (Catat e-Faktur Keluaran), pilih/masukkan referensi invoice D-2 (\`inv-demo-sample\` / \`inv-demo-004\`), unggah berkas PDF e-Faktur fiktif (\`efaktur.pdf\`), lalu klik tombol **Periksa PDF** (\`POST /api/v1/tax-invoices/extractions\`). | E-1 memanggil \`GET /api/v1/invoices/inv-demo-sample\` ke D-2 (port 8026), memetakan \`projectId=prj-demo-001\`, dan menampilkan pratinjau hasil ekstraksi PDF (NSFP, tanggal, masa pajak, DPP Rp 100.000.000,00, PPN Rp 11.000.000,00, PPnBM Rp 0,00, dan item) tanpa menyimpan ke DB. | Lulus (\`UI-01\`, HTTP 200); \`requestId\` berkorelasi di log D-2 dan hash tabel terbukti belum berubah. Bukti B-03, B-04 ([A-02.png](https://drive.google.com/file/d/1V6ruDY7EHKqn2fuucktdJ_-snZmLIf1T/view?usp=drivesdk), [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)) |
| 3 | Klik tombol **Simpan Faktur** (\`POST /api/v1/tax-invoices/outgoing\`), buka halaman Detail & Riwayat Faktur (\`UI-KE01-03\`, \`GET /api/v1/tax-invoices/{id}\`), lalu lakukan koreksi nilai (\`PATCH /api/v1/tax-invoices/{id}\`) dan periksa tab Riwayat (\`GET /api/v1/tax-invoices/{id}/history\`). | Faktur tersimpan berstatus \`NORMAL\` dengan UUID v7 (\`01a190ea-205e-729b-b1d4-5487aab66f6b\`), tertaut ke \`inv-demo-sample\` dan \`prj-demo-001\`, serta setiap koreksi/perubahan status tercatat secara kronologis (append-only) beserta snapshot sebelum dan sesudah. | Lulus (\`UI-02\` & \`B-01\` s.d. \`B-04\`, HTTP 200); data persisten saat halaman dimuat ulang. Bukti B-04 ([A-03.png](https://drive.google.com/file/d/1LcHOmWSgYuZOU-NloOsPhTjO2jgllrHr/view?usp=drivesdk), [Video B-01.mkv](https://drive.google.com/file/d/1pxD6GnecCJcwIUghJ9T11x7H82WC2u7s/view?usp=drivesdk), [Video B-03.mkv](https://drive.google.com/file/d/1xtLgbe6sT-RU1CHWLxVUltqsY8-UieCP/view?usp=drivesdk)) |
| 4 | Buka layar **Rekap Pajak Bulanan** (\`UI-KE01-04\`, \`GET /api/v1/tax-recaps/2026-11\`), klik **Catat Pembayaran** (\`UI-KE01-05\`), simpan pembayaran awal dengan \`billingId\` dan PDF e-Billing tanpa NTPN (\`POST /api/v1/tax-payments\`), lalu lengkapi \`ntpn\` dan PDF bukti pembayaran (\`PATCH /api/v1/tax-payments/{id}\`). | Rekap menampilkan total DPP dan PPN faktur aktif secara akurat; penyimpanan awal menghasilkan status \`INCOMPLETE\` (Draft), dan setelah NTPN \+ bukti bayar dilengkapi status berubah menjadi \`CONFIRMED\` (Terkonfirmasi) dengan selisih Rp 0,00. | Lulus (\`UI-02\` & \`B-05\` s.d. \`B-07\`, HTTP 200); status \`CONFIRMED\` persisten pada rekap. Bukti B-04 ([A-03.png](https://drive.google.com/file/d/1LcHOmWSgYuZOU-NloOsPhTjO2jgllrHr/view?usp=drivesdk), [Video B-05.mkv](https://drive.google.com/file/d/1dIWIHYxi9RBq0W0ebeQPyCXndIzVwizC/view?usp=drivesdk), [Video B-07.mkv](https://drive.google.com/file/d/1mZCdd-HlvNJ1Rcyeg5tuDa5NxxMS2s6k/view?usp=drivesdk)) |
| 5 | Dari layar Rekap (\`UI-KE01-04\`), buka dialog **Ekspor Rekap** (\`UI-KE01-06\`) untuk mengunduh laporan \`.xlsx\` dan \`.pdf\` (\`GET /api/v1/tax-recaps/{taxPeriod}/export?format=xlsx\|pdf\`), serta panggil endpoint ringkasan pajak (\`GET /api/v1/tax/summary?taxPeriod=2026-11\&projectId=prj-demo-001\`). | Berkas Excel dan PDF berhasil diunduh dengan angka yang identik dengan layar rekap, dan endpoint ringkasan pajak mengembalikan JSON agregat yang konsisten untuk konsumen E-2. | Lulus (HTTP 200, tervalidasi pada \`E1-09\` & \`E1-10\`). Bukti B-03, B-04 ([validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk), [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk), [Video B-08](https://drive.google.com/file/d/1cbnYv0SURJ9euZy0RW9JS3Gq3Y4F7yPk/view?usp=drive_link)) |

**Kasus ditolak yang akan diperagakan** *1\. UJI-02a / VAL-02 (Konflik NSFP Duplikat atau Invoice Sudah Berfaktur Aktif): mengunggah PDF e-Faktur dengan NSFP yang sudah terdaftar (010.000-26.12345678) \-\> ditolak HTTP 409 Conflict (DUPLICATE\_NSFP) dengan pesan merah 'NSFP sudah terdaftar' tanpa membuat record faktur, item, audit, atau file baru ([Bukti Gagal P4](https://drive.google.com/file/d/1ZCDeky2w5hRdOHvw07o2-8gokoKKGjxi/view?usp=drivesdk), [VAL-02.mkv](https://drive.google.com/file/d/1RgLh38b0Kad0FOUAYLYHB3IM7vMixfHG/view?usp=drivesdk));*

*2\. UJI-02b / VAL-03, VAL-04, VAL-05 (Penolakan Pembayaran & Koreksi Negatif): konfirmasi pembayaran tanpa melampirkan PDF bukti bayar ditolak HTTP 400 INVALID\_PAYMENT (status tetap INCOMPLETE), penggunaan ulang billingId yang sama ditolak HTTP 409 DUPLICATE\_BILLING\_ID, setoran melebihi PPN ditolak HTTP 400 OVERPAYMENT\_NOT\_ALLOWED, dan koreksi nominal negatif ditolak HTTP 400 INVALID\_CHANGE;* 

*3\. UJI-03 (Penolakan Akses Peran & Token): akses menggunakan peran EMPLOYEE/CTO atau akun nonaktif ditolak HTTP 403 Forbidden ([A-07.png](https://drive.google.com/file/d/1Nu8TnNB9uWMbHx7ZmfdJEyKqF_R2f4qQ/view?usp=drivesdk)), dan akses tanpa token/token rusak ditolak HTTP 401 Unauthorized ([A-06.png](https://drive.google.com/file/d/1mMy2j2ZozhSYkn0KQBrMYFtxmhZPrf57/view?usp=drivesdk));* 

*4\. UJI-04 (Kegagalan Dependensi D-2/F-1): saat proses D-2 (port 8026\) dihentikan lalu pengguna menekan 'Periksa PDF', aplikasi menampilkan pesan gangguan HTTP 503 D2\_UNAVAILABLE dan menonaktifkan tombol Simpan tanpa menulis data parsial ([A-04.png](https://drive.google.com/file/d/12kxrSHS3pl6lZ_KrZNECV_vh6_Z069jY/view?usp=drivesdk)).*

**Bagian nyata dan mock dalam demo** *Bagian Nyata (Aktif pada konfigurasi utama port 8087):*

1. *Seluruh 11 endpoint bisnis E-1, ekstraksi PDF, persistensi PostgreSQL e1\_pajak, audit trail, rekap bulanan, dan ekspor XLSX/PDF;*   
2. *Autentikasi login (POST /auth/login) dan pemeriksaan status/peran akun aktif (GET /accounts/{accountId}/role) secara nyata via HTTP ke layanan F-1 di port 4100 (E1\_DEV\_LOGIN=false);*   
3. *Validasi dan pengambilan detail invoice (GET /api/v1/invoices/{invoiceId}) secara nyata via HTTP ke layanan Laravel/DB D-2 di port 8026 (D2\_DRIVER=http).* 

*Bagian Mock / Simulasi yang Tersisa:* 

1. *Karena D-2 belum menyediakan endpoint daftar seluruh invoice (GET /api/v1/invoices mengembalikan 405), daftar pilihan invoice awal di UI dibantu seed/input ID (inv-demo-sample) dan referensi proyek D-1 di dalam internal D-2 masih berupa mock;*   
2. *Konsumen hilir E-2 belum pernah melakukan uji gabung secara langsung, melainkan tim E-1 hanya memberikan instruksi kepada E-2 untuk melakukan pengetesan API dengan membagikan repositori GitHub E-1, sehingga endpoint GET /api/v1/tax/summary didemokan melalui pemanggilan HTTP langsung/runner. Cara mengenali mode aktif: periksa variabel .env (D2\_DRIVER=http, E1\_DEV\_LOGIN=false) dan korelasi requestId pada log konsol port 8087, 4100, dan 8026\.*

**Rencana jika demo terhenti** 

1. *Diagnosis cepat: periksa status ketiga port layanan (E-1: 8087, F-1: 4100, D-2: 8026\) dan jalankan ulang \`composer integration\` serta reset seed database ke kondisi awal;*   
2. *Fallback konfigurasi lokal terisolasi: jika layanan upstream F-1 atau D-2 mengalami kendala lingkungan saat hari asesmen, ubah flag \`.env\` ke mode fallback lokal (\`E1\_DEV\_LOGIN=true\` dan seeder lokal) yang telah teruji pada Pertemuan 4–5 sehingga seluruh fitur internal E-1 tetap dapat didemokan tanpa terhenti;*   
3. *Bukti cadangan lengkap: tim telah menyiapkan rekaman video demo end-to-end ([Demo-PPL-01.mkv](https://drive.google.com/file/d/126VmpPS0zZQOt7E8Ub_1RQltI9TgX70p/view?usp=drivesdk), video operasi & validasi [B-01.mkv s.d. VAL-05.mkv](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf)), tangkapan layar integrasi ([A-01.png s.d. A-08.png](https://drive.google.com/drive/folders/1wgk_5RQMAUxOuLaecrJzhbj1KKRT1P6F)), serta log eksekusi otomatis ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)).*

Tangkapan layar atau video dapat melengkapi bukti. Saat asesmen, tunjukkan perangkat lunak yang berjalan dan jelaskan keterbatasan yang masih ditemukan.

# **E Integrasi dan kontrak API**

Kelompok yang mempunyai dependensi menunjukkan sekurangnya satu konsumsi API nyata. Produsen mencantumkan endpoint dan konsumen yang telah mencoba. Untuk kelompok 1, jelaskan layanan identitas dan pengujian perannya. Kelompok 15 mengisi bukti aliran data lokal yang setara dan menandai tabel API tidak berlaku.

| Produsen dan konsumen | Operasi dan versi kontrak | Mode serta hasil pemeriksaan |
| :---- | :---- | :---- |
| F-1 (Produsen Identitas) \-\> E-1 (Konsumen) | POST /auth/login; GET /accounts/{accountId}/role (Kontrak OpenAPI F-1 v0.3.0 commit 0feb37a; [Repo F-1](https://github.com/Izra29/PPL_F1/blob/main/openapi/openapi.yaml)) | Nyata; (HTTP aktif di port 4100 \-\> E-1 port 8087): login menghasilkan JWT HS256, verifikasi signature/exp dan cek status/peran akun aktif berjalan nyata; penolakan 401/403 dan 503 saat F-1 mati lulus uji. Bukti B-03, B-04 ([A-01.png](https://drive.google.com/file/d/1PCGNLm5se3PCG6z0XUe2rWI5WGif6xDz/view?usp=drivesdk), [A-05.png](https://drive.google.com/file/d/1-6RFlobhRjyQe3ew2PvlDVT7YoskyQDO/view?usp=drivesdk), [A-08-F1.png](https://drive.google.com/file/d/1DRx1pQOcSsyt-rFEJs3-M91Zbex-O6Et/view?usp=drivesdk)) |
| D-2 (Produsen Invoice) \-\> E-1 (Konsumen) | GET /api/v1/invoices/{invoiceId} (Kontrak OpenAPI D-2 v0.1.0 commit b93fc4d; [Repo D-2](http://github.com/eldyfg/PPL-D-2/blob/main/openapi.yaml)) | Mock; (HTTP aktif di port 8026 \-\> E-1 port 8087, D2\_DRIVER=http): pemanggilan detail invoice \`inv-demo-sample\`, pemetaan \`projectId=prj-demo-001\`, penolakan 404 untuk ID tidak dikenal, dan penanganan 503 saat D-2 mati lulus uji. Endpoint daftar seluruh invoice (\`GET /api/v1/invoices\`) belum tersedia di D-2 (405). Bukti B-03, B-04 ([A-02.png](https://drive.google.com/file/d/1V6ruDY7EHKqn2fuucktdJ_-snZmLIf1T/view?usp=drivesdk), [A-04.png](https://drive.google.com/file/d/12kxrSHS3pl6lZ_KrZNECV_vh6_Z069jY/view?usp=drivesdk), [A-08-D2.png](https://drive.google.com/file/d/15vyPrU3sxqGoWeUJXUURdUKOYO1P4l7E/view?usp=drivesdk)) |
| E-1 (Produsen Agregat Pajak) \-\> E-2 (Konsumen Dasbor Keuangan) | GET /api/v1/tax/summary?taxPeriod=YYYY-MM\&projectId={opsional} (Kontrak OpenAPI E-1 v0.2.1 commit b3713bc; [Repo E-1](https://github.com/chandafa/PPL-E-1/blob/dev/openapi.yaml)) | Nyata; pada sisi produsen E-1 (port 8087): endpoint telah aktif, tervalidasi skema OpenAPI v0.2.1, dan telah dikonfirmasi kecukupan struktur field-nya oleh kelompok E-2 pada review Pertemuan 5; bukti pemanggilan langsung dari UI aplikasi E-2 masih menunggu kesiapan aplikasi E-2. Bukti [B-03](https://drive.google.com/file/d/1xtLgbe6sT-RU1CHWLxVUltqsY8-UieCP/view?usp=drive_link), [B-04](https://drive.google.com/file/d/1sGnkFIBfEyDeQ99wuKsrU8_ZDOY4EnBf/view?usp=drive_link) ([validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk), [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)) |

## **Satu pertukaran data yang dibuktikan**

**Pasangan dan lingkungan** *Pasangan 1 (Identitas): Produsen F-1 (Kelas F Kelompok 1, repo Izra29/PPL\_F1 commit 0feb37a, Node.js/JWT di http\://127.0.0.1:4100) \-\> Konsumen E-1 (repo chandafa/PPL-E-1 branch dev commit 19334bc, PHP 8.4/Laravel 13 di http\://127.0.0.1:8087). Pasangan 2 (Invoice Proyek): Produsen D-2 (Kelas D Kelompok 2, repo eldyfg/PPL-D-2 commit b93fc4d, Laravel/DB di http\://127.0.0.1:8026) \-\> Konsumen E-1 (http\://127.0.0.1:8087).*

**Request dari aplikasi konsumen** *(1) Login & Cek Peran ke F-1: aplikasi E-1 mengirim \`POST /api/auth/f1/login\` yang meneruskan \`POST http\://127.0.0.1:4100/auth/login\` dengan body JSON fiktif \`{"emailAtauUsername": "yuril.salsabila", "password": "\<disamarkan\>"}\`, dilanjutkan \`GET http\://127.0.0.1:4100/accounts/01929b4a-6e2a-7b3f-8c71-0ab4e3d9f2a1/role\` pada setiap request terlindungi; (2) Validasi & Ambil Detail Invoice ke D-2: saat pengguna melakukan pratinjau ekstraksi PDF (\`POST /api/v1/tax-invoices/extractions\`) dan simpan faktur (\`POST /api/v1/tax-invoices/outgoing\`) untuk \`invoiceId=inv-demo-sample\` dan berkas \`efaktur.pdf\`, backend E-1 memanggil \`GET http\://127.0.0.1:8026/api/v1/invoices/inv-demo-sample\` dengan header \`Authorization: Bearer \<token-F1\>\`. Bukti log & tangkapan layar: B-03 / [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk), [A-01.png](https://drive.google.com/file/d/1PCGNLm5se3PCG6z0XUe2rWI5WGif6xDz/view?usp=drivesdk), [A-02.png](https://drive.google.com/file/d/1V6ruDY7EHKqn2fuucktdJ_-snZmLIf1T/view?usp=drivesdk).*

**Identitas dan peran uji** *Menggunakan Bearer token JWT algoritma HS256 yang diterbitkan oleh layanan F-1 saat login (\`yuril.salsabila\`, \`accountId: 01929b4a-6e2a-7b3f-8c71-0ab4e3d9f2a1\`, \`roleCode: COO\`). Middleware E-1 memverifikasi signature HS256, waktu kedaluwarsa (\`exp\`), serta memanggil endpoint \`GET /accounts/{accountId}/role\` milik F-1 untuk memastikan akun masih aktif dan berwenang (\`Admin\`, \`CEO\`, atau \`COO\` sesuai BL-09). Peran \`EMPLOYEE\` atau akun yang dinonaktifkan di F-1 langsung ditolak dengan HTTP 403 Forbidden ([A-07.png](https://drive.google.com/file/d/1Nu8TnNB9uWMbHx7ZmfdJEyKqF_R2f4qQ/view?usp=drivesdk)).*

**Respons dan pemakaian hasil** *(1) F-1 mengembalikan \`HTTP 200 OK\` berisi JWT sah dan status akun aktif (\`roleCode: COO\`); E-1 menyimpan \`accountId\` tersebut sebagai \`createdByAkunId\` dan \`actorAkunId\` pada tabel faktur, pembayaran, dan riwayat audit; (2) D-2 mengembalikan \`HTTP 200 OK\` dengan payload \`data.invoiceId \= "inv-demo-sample"\`, \`data.terkait.projectId \= "prj-demo-001"\`, DPP \`100000000.00\`, dan PPN \`11000000.00\`; E-1 memvalidasi keberadaan invoice tersebut, menampilkan pratinjau ekstraksi PDF (\`UI-01\`), menyimpan faktur keluaran baru (\`taxInvoiceId: 01a190ea-205e-729b-b1d4-5487aab66f6b\`) yang tertaut ke \`prj-demo-001\`, menghitung rekap masa pajak, serta mencatat pembayaran (\`paymentId: 01a190ea-44c1-7369-9bd2-1b3319a7ccd2\`) dari status \`INCOMPLETE\` hingga \`CONFIRMED\` ([A-03.png](https://drive.google.com/file/d/1LcHOmWSgYuZOU-NloOsPhTjO2jgllrHr/view?usp=drivesdk)).*

**Jejak pada produsen** *Tercatat pada log HTTP terpadu (\`bukti-http.json\` dan \`manifest.json\` pada eksekusi 3 November 2026\) di mana \`requestId\` panggilan dari aplikasi E-1 berkorelasi langsung dengan respons layanan F-1 (port 4100\) dan layanan D-2 (port 8026\) pada tahapan \`UI-01\` dan \`UI-02\` ([A-08-F1.png](https://drive.google.com/file/d/1DRx1pQOcSsyt-rFEJs3-M91Zbex-O6Et/view?usp=drivesdk), [A-08-D2.png](https://drive.google.com/file/d/15vyPrU3sxqGoWeUJXUURdUKOYO1P4l7E/view?usp=drivesdk), [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)).*

**Respons gagal** *Diuji pada kasus UJI-04 (\`UI-03\` dan \`A-06\` di bagian F): (1) Ketika layanan D-2 dihentikan dan pengguna menekan 'Periksa PDF' di browser, E-1 menangkap kegagalan koneksi dan mengembalikan \`HTTP 503 D2\_UNAVAILABLE\` disertai pesan gangguan yang jelas dan tombol Simpan dinonaktifkan ([A-04.png](https://drive.google.com/file/d/12kxrSHS3pl6lZ_KrZNECV_vh6_Z069jY/view?usp=drivesdk)); (2) Ketika \`invoiceId\` tidak ditemukan di D-2 (\`V-02\`), D-2 mengembalikan \`404\` dan E-1 menolak penyimpanan dengan \`HTTP 404 INVOICE\_NOT\_FOUND\`; (3) Ketika layanan F-1 dihentikan saat memvalidasi peran aktif (\`A-06\`), E-1 mengembalikan \`HTTP 503 F1\_UNAVAILABLE\`. Pada seluruh skenario gagal tersebut, pemeriksaan hash 5 tabel database, log audit, dan direktori berkas membuktikan tidak ada perubahan data parsial atau fallback tiruan.*

## **Kesesuaian dan dependensi tersisa**

| Pemeriksaan | Hasil atau tindak lanjut |
| :---- | :---- |
| ID, skema, waktu, dan status | Sesuai pada seluruh 11 operasi E-1 (21 respons JSON dan 2 ekspor biner XLSX/PDF lulus validasi terhadap OpenAPI v0.2.1 pada [validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk)): ID internal E-1 menggunakan UUID v7, \`accountId\` F-1 dan \`invoiceId\`/\`projectId\` D-2 (\`inv-demo-sample\` \-\> \`prj-demo-001\`) terpetakan secara konsisten, format tanggal \`YYYY-MM-DD\`, masa pajak \`YYYY-MM\`, waktu \`RFC 3339 UTC\`, nominal desimal 2 angka di belakang titik, serta enum status faktur (\`NORMAL\`, \`REPLACEMENT\`, \`CANCELLED\`) dan pembayaran (\`NOT\_RECORDED\`, \`INCOMPLETE\`, \`CONFIRMED\`). Perbedaan minor upstream: JWT demo F-1 belum memuat klaim \`iss\`/\`aud\` (\`F1-INT-01\`) dan respons invoice D-2 belum memuat \`clientId\` (disimpan \`null\` secara sah). |
| Mock yang belum diganti | (1) \*\*Daftar seluruh invoice D-2 (\`D2-REQ-01/02\`)\*\*: D-2 baru menyediakan endpoint detail per ID (\`GET /api/v1/invoices/{invoiceId}\`) sedangkan \`GET /api/v1/invoices\` masih mengembalikan HTTP 405, serta referensi proyek D-1 di dalam internal D-2 masih berupa mock; alasan: D-2 masih menyelesaikan integrasi hulu dengan D-1; pemilik: Kelompok D-2 bersama E-1; target API nyata & rencana uji ulang: Minggu 8–9 dengan menguji pemilihan daftar invoice langsung di \`UI-KE01-02\`; (2) \*\*Konsumsi langsung dari UI aplikasi E-2 (\`E2-REVIEW\`)\*\*: alasan: aplikasi dasbor E-2 belum tersedia saat sesi uji gabungan Pertemuan 6; pemilik: Kelompok E-2 bersama E-1 (Candra & Raihan); rencana uji ulang: menjalankan request \`GET /api/v1/tax/summary\` dari aplikasi E-2 dan menyimpan log korelasi kedua belah pihak. |

**Bukti lokal untuk produk mandiri** *Kelompok E-1 (Modul 9\) memiliki dependensi hulu ke F-1 dan D-2 yang telah dibuktikan melalui integrasi HTTP nyata di atas. Namun sebagai bukti ketahanan lokal, E-1 juga memiliki rekaman pengujian aliran data lokal penuh pada Pertemuan 4 ([bukti\_demo\_alur\_lokal\_pertama.json](https://drive.google.com/file/d/1Ut9V3Is2ezDZCUPk53KAGYd0bhMxvpI-/view?usp=drivesdk)) dan Pertemuan 5 ([Folder Bukti P5](https://drive.google.com/file/d/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf/view?usp=drivesdk)).*

# **F Pengujian dan mutu implementasi**

Cantumkan hasil aktual, versi aplikasi, dan bukti. Minimal ada satu alur berhasil dan satu kasus gagal atau ditolak yang relevan. Uji akses peran dan kegagalan dependensi disesuaikan dengan modul; tulis alasan bila tidak berlaku.

**Versi lingkungan dan tanggal uji** *Pengujian integrasi P6 dilakukan pada 3 November 2026 menggunakan aplikasi E-1 branch dev, commit 19334bc, dengan kontrak OpenAPI v0.2.1 pada commit b3713bc. Pengujian operasi dan validasi P5 dilakukan pada 24 Oktober 2026 menggunakan commit ea57e08. Lingkungan pengujian menggunakan PHP 8.4.24, Laravel 13, PostgreSQL 18 dengan basis data e1\_pajak, serta Node.js untuk runner integrasi. E-1 berjalan pada port 8087 dengan konfigurasi D2\_DRIVER=http dan E1\_DEV\_LOGIN=false. Layanan F-1 menggunakan commit 0feb37a pada port 4100, sedangkan D-2 menggunakan commit b93fc4d pada port 8026\. Data awal mencakup akun F-1 yuril.salsabila berperan COO, akun uji lokal AKN-0002 berperan Admin, invoice inv-demo-sample untuk proyek prj-demo-001, dan invoice inv-demo-004 untuk proyek prj-demo-003.*

| ID dan skenario | Masukan dan hasil harapan | Hasil aktual | Bukti |
| :---- | :---- | :---- | :---- |
| UJI-01 Berhasil (Alur Utama End-to-End & CRUD) | Pengguna berperan COO melakukan login melalui F-1, melihat pratinjau ekstraksi PDF untuk inv-demo-sample, menyimpan faktur keluaran, lalu membaca dan mengoreksi DPP/PPN. Pengguna kemudian membuka rekap bulanan, menyimpan pembayaran Draft, mengonfirmasinya dengan NTPN dan bukti bayar, mengekspor XLSX/PDF, serta memanggil ringkasan pajak. Sistem diharapkan menyimpan data dan perubahan status, mencatat riwayat perubahan, serta menampilkan hasil yang konsisten setelah halaman dimuat ulang. | Lulus. taxInvoiceId dan taxPaymentId tetap konsisten setelah halaman dimuat ulang. Referensi projectId=prj-demo-001 dan identitas pelaku dari F-1 tersimpan. Koreksi PPN dari Rp13.200.000 menjadi Rp16.500.000 tercatat, beserta jejak audit CREATE dan UPDATE. Status pembayaran berubah dari INCOMPLETE menjadi CONFIRMED dengan selisih 0.00. | Bukti B-04 ([A-01.png](https://drive.google.com/file/d/1PCGNLm5se3PCG6z0XUe2rWI5WGif6xDz/view?usp=drivesdk), [A-02.png](https://drive.google.com/file/d/1V6ruDY7EHKqn2fuucktdJ_-snZmLIf1T/view?usp=drivesdk), [A-03.png](https://drive.google.com/file/d/1LcHOmWSgYuZOU-NloOsPhTjO2jgllrHr/view?usp=drivesdk), [Video B-01.mkv s.d. B-07.mkv](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf), [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)) |
| UJI-02 Ditolak (Validasi Aturan Bisnis VAL-01 s.d. VAL-05) | Tim menguji koreksi faktur dengan dpp="-1.00" dan ppn="-1.00"; penyimpanan faktur dengan NSFP duplikat 010.000-26.12345678 atau invoice yang sudah memiliki faktur aktif; konfirmasi pembayaran dengan ntpn terisi tanpa paymentProofFile; pencatatan pembayaran dengan billingId duplikat BILL-P5-202611-001; serta pembayaran dengan amountPaid melebihi PPN. Sistem diharapkan menolak setiap pelanggaran tanpa mengubah data dan berkas yang sudah tersimpan. | Lulus. Koreksi negatif ditolak dengan 400 INVALID\_CHANGE. NSFP duplikat atau invoice yang sudah memiliki faktur aktif ditolak dengan 409 DUPLICATE\_NSFP atau 409 INVOICE\_ALREADY\_HAS\_ACTIVE\_TAX\_INVOICE. Konfirmasi tanpa bukti bayar ditolak dengan 400 INVALID\_PAYMENT. Duplikasi billing ditolak dengan 409 DUPLICATE\_BILLING\_ID, sedangkan kelebihan bayar ditolak dengan 400 OVERPAYMENT\_NOT\_ALLOWED. Hasil perbandingan hash lima tabel basis data dan berkas menunjukkan tidak ada perubahan setelah penolakan. | Bukti B-04 ([VAL-01.mkv](https://drive.google.com/file/d/1gh-rPxvLf4ilG80rK0JJSugah17hU3WK/view?usp=drivesdk), [VAL-02.mkv](https://drive.google.com/file/d/1RgLh38b0Kad0FOUAYLYHB3IM7vMixfHG/view?usp=drivesdk), [VAL-03.mkv](https://drive.google.com/file/d/1wn8zA-ac8SckHv09kbZvMhBzY58wlv7d/view?usp=drivesdk), [VAL-04.mkv](https://drive.google.com/file/d/1MbrikOBXDPQzOBNON61gCroPjuLIYUIJ/view?usp=drivesdk), [VAL-05.mkv](https://drive.google.com/file/d/1vHxQLkF6l4X3w6Hn6jgXSdLgL0IdICRT/view?usp=drivesdk), [Bukti Gagal P4](https://drive.google.com/file/d/1ZCDeky2w5hRdOHvw07o2-8gokoKKGjxi/view?usp=drivesdk)) |
| UJI-03 Akses peran (Autentikasi & Otorisasi RBAC F-1) | Tim memanggil endpoint E-1 menggunakan JWT sah untuk peran aktif COO dan Admin; tanpa token; menggunakan token dengan signature rusak atau kedaluwarsa; serta menggunakan peran EMPLOYEE, CTO, atau akun yang dinonaktifkan di F-1. Sistem diharapkan mengizinkan peran yang berwenang dan menolak permintaan lainnya tanpa mengubah data maupun audit. | Lulus. Pada endpoint yang diuji, peran COO dan Admin menerima HTTP 200 OK. Permintaan tanpa token atau dengan token tidak sah menerima HTTP 401 Unauthorized. Peran EMPLOYEE, CTO, dan akun nonaktif menerima HTTP 403 Forbidden. Permintaan yang ditolak tidak mengubah data maupun audit. | Bukti B-03, B-04 ([A-05.png](https://drive.google.com/file/d/1-6RFlobhRjyQe3ew2PvlDVT7YoskyQDO/view?usp=drivesdk), [A-06.png](https://drive.google.com/file/d/1mMy2j2ZozhSYkn0KQBrMYFtxmhZPrf57/view?usp=drivesdk), [A-07.png](https://drive.google.com/file/d/1Nu8TnNB9uWMbHx7ZmfdJEyKqF_R2f4qQ/view?usp=drivesdk), [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)) |
| UJI-04 Dependensi (ID Referensi Salah & Layanan Upstream Mati) | Tim mengirim POST /api/v1/tax-invoices/outgoing dengan invoiceId yang tidak terdaftar di D-2; menghentikan D-2 lalu menekan tombol Periksa PDF; serta menghentikan F-1 lalu meminta daftar faktur menggunakan JWT sah. Sistem diharapkan menolak referensi yang tidak ditemukan, menampilkan gangguan layanan, dan mencegah penyimpanan data parsial. | Lulus. Referensi invoice yang tidak ditemukan ditolak dengan 404 INVOICE\_NOT\_FOUND. Ketika D-2 tidak tersedia, sistem mengembalikan 503 D2\_UNAVAILABLE, menampilkan pesan gangguan, dan menonaktifkan tombol Simpan. Ketika F-1 tidak tersedia, sistem mengembalikan 503 F1\_UNAVAILABLE. Pada skenario tersebut, aplikasi tidak beralih ke layanan tiruan dan tidak menyimpan perubahan data parsial. | Bukti B-03, B-04 ([A-04.png](https://drive.google.com/file/d/12kxrSHS3pl6lZ_KrZNECV_vh6_Z069jY/view?usp=drivesdk), [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)) |

## **Tindak lanjut hasil pengujian**

**Data setelah penolakan** *Tim memeriksa konsistensi data dengan membandingkan snapshot hash sebelum dan sesudah setiap permintaan yang ditolak. Pemeriksaan mencakup tabel FakturPajak, ItemFaktur, RekapPajakBulanan, PembayaranPajak, dan RiwayatPerubahanFaktur, serta isi direktori berkas PDF. Seluruh 10 pemeriksaan konsistensi pada kasus dengan respons HTTP 400, 401, 403, 404, 409, dan 503 menunjukkan kondisi data yang sama sebelum dan sesudah penolakan. Pada kasus tersebut, tidak ada faktur atau item yang tersimpan sebagian, penambahan audit akibat tindakan yang ditolak, perubahan nilai DPP/PPN lama, perubahan pembayaran Draft menjadi CONFIRMED tanpa memenuhi persyaratan, maupun berkas PDF yatim. Rincian pemeriksaan terdapat pada bagian stateChecks dalam bukti-http.json dan berkas bukti-konsistensi.json.*

**Perbaikan dan uji ulang** *Pada P5, tim menambahkan validasi keunikan billingId dan larangan pembayaran melebihi PPN melalui commit 7350465, c3e9cfc, dan 240168f. Pengujian ulang menunjukkan duplikasi billing ditolak dengan 409 DUPLICATE\_BILLING\_ID dan kelebihan bayar ditolak dengan 400 OVERPAYMENT\_NOT\_ALLOWED. Bukti hasil terdapat pada VAL-04.mkv dan VAL-05.mkv. Tim juga memperbaiki tampilan riwayat perubahan faktur melalui commit 8a6e118 agar nilai sebelum dan sesudah koreksi terbaca jelas. Pengujian ulang pada B-03.mkv dan B-04.mkv dinyatakan lulus. Pada P6, tim menerapkan empat migrasi basis data yang tertinggal tanpa mereset data lama, mengaktifkan konfigurasi D2\_DRIVER=http dan E1\_DEV\_LOGIN=false, serta menyelaraskan adapter F-1/D-2 pada commit 19334bc. Setelah perbaikan, 219 pengujian otomatis dinyatakan lulus. Pengujian integrasi juga mencatat 42 permintaan HTTP dengan 57 pemeriksaan lulus dalam bukti-http.json.*

**Kontrol versi dan pemeriksaan otomatis** *Pengembangan menggunakan GitHub ([https\://github.com/chandafa/PPL-E-1](https://github.com/chandafa/PPL-E-1)) dengan pemisahan branch fitur/dev dan review silang antaranggota sebelum merge ke \`dev\`/\`main\`. Pemeriksaan otomatis mencakup: (1) Test suite PHPUnit/Pest di Laravel sebanyak \*\*219 pengujian otomatis\*\*; (2) Runner integrasi HTTP otomatis berbasis Node.js (42 request, 57 checks, 10 state-consistency checks) yang menghasilkan [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk); dan (3) Validator skema OpenAPI otomatis terhadap 21 respons JSON dan 2 ekspor biner yang menghasilkan [validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk).*

**Bagian yang belum diuji** *Pemanggilan GET /api/v1/tax/summary dari antarmuka dasbor E-2 secara langsung belum pernah dilakukan dalam uji gabung. Tim E-1 hanya memberikan instruksi kepada E-2 untuk melakukan pengetesan API dengan membagikan repositori GitHub E-1. Pengujian yang sudah dilakukan menggunakan HTTP client atau runner otomatis E-1. Pemilihan invoice melalui daftar dari D-2 juga belum diuji. Pada sesi tersebut, D-2 baru menyediakan GET /api/v1/invoices/{invoiceId}, sedangkan GET /api/v1/invoices mengembalikan HTTP 405\. Pengujian lintas mesin pada jaringan berbeda untuk memeriksa kegagalan jaringan asimetris belum dilakukan. Tim merencanakan pengujian lanjutan bersama E-2, D-2, dan F-1 pada iterasi minggu 8–9.*

**Akses dan data sensitif** *Pengujian akses mencakup peran COO, Admin, CTO, dan EMPLOYEE, akun F-1 nonaktif, serta permintaan tanpa token atau menggunakan token kedaluwarsa dan signature rusak. Pada operasi yang diuji, sistem mengizinkan COO serta Admin, menolak peran yang tidak berwenang dan akun nonaktif dengan HTTP 403, serta menolak token yang tidak sah dengan HTTP 401\. Endpoint GET /api/v1/tax/summary mengembalikan data agregat berupa taxPeriod, invoiceCount, totalDpp, totalPpn, totalPpnbm, dan paymentStatus. Respons yang diperiksa tidak memuat URI PDF e-Faktur, rincian item, kode billing, NTPN, bukti pembayaran, maupun snapshot audit. Tim menyamarkan JWT, kata sandi, dan rahasia pada log bukti bukti-http.json. Pada respons kesalahan 4xx dan 5xx yang diuji, tidak ditemukan stack trace internal.*

Hasil uji mengacu pada kebutuhan dan kontrak yang berlaku. Klaim fitur selesai harus dapat ditunjukkan pada versi demo yang sama.

# **G Kolaborasi dan pembagian pekerjaan**

Gunakan rekam kerja yang benar-benar terjadi sampai asesmen. Tunjukkan bagaimana tim menentukan tugas, memeriksa hasil anggota, dan menyelesaikan hambatan dengan kelompok pasangan.

| Tugas atau tiket | Pemilik dan reviewer | Kriteria selesai | Status dan bukti |
| :---- | :---- | :---- | :---- |
| BL-01 / FTR-KE01-01 (API-KE01-01, API-KE01-02; UI-KE01-02): Pencatatan & ekstraksi PDF e-Faktur Keluaran tertaut ke invoice D-2 | Pemilik: Raden Indra Prawirajaya; Reviewer: Muhammad Aidil Fikri | Pratinjau ekstraksi PDF tanpa simpan parsial, penyimpanan faktur keluaran & item ke DB, penolakan NSFP duplikat/invoice berfaktur aktif (409), dan dokumentasi bukti uji | Selesai teruji; Bukti B-01, B-02, B-04, B-06 ([01\_Spesifikasi\_Fitur\_Minimum\_E-1\_v0.2.docx](https://drive.google.com/file/d/1ZAMZewtkPB7VdO40fNjXw65Ucg7ooK2O/view?usp=drivesdk), commit [7350465](https://github.com/chandafa/PPL-E-1/commit/7350465e97a0d3fea5e38878838510f43adc9746), [8a6e118](https://github.com/chandafa/PPL-E-1/commit/8a6e118fcbd0e71f639baf1ac1e42de9a50f2ae7), [Folder Bukti Raden](https://drive.google.com/drive/folders/1FgSrgDhaHJV7oQJLDUwfZS1gYzh9JZg5)) |
| BL-04 / FTR-KE01-02 (API-KE01-03, API-KE01-04; UI-KE01-01, UI-KE01-03): Pencarian, filter 5 parameter, dan detail faktur pajak | Pemilik: Candra Kirana; Reviewer: Ismail Abdul Fathan | Pencarian/filter daftar faktur (NSFP, proyek, klien, masa pajak, status), paginasi, tampilan detail faktur & item, serta state kosong 'Data tidak ditemukan' | Selesai teruji; Bukti B-01, B-02, B-04, B-06 ([02\_Rancangan\_Antarmuka\_Inti\_E-1\_v0.2.docx](https://drive.google.com/file/d/1Vr9Q7e9MpcgPbZdcuttivEsSa0UkWkWW/view?usp=drivesdk), commit [90e2a44](https://github.com/chandafa/PPL-E-1/commit/90e2a44187c652552d8738908a47635b4f23f0e0), [Folder Bukti Candra](https://drive.google.com/drive/folders/1Y-DM-wThAbeEBlg_MTXpfFz4UYNTd6O1)) |
| BL-02 & BL-03 / FTR-KE01-03 (API-KE01-05, API-KE01-06; UI-KE01-03): Status faktur, faktur pengganti, koreksi, pembatalan, & riwayat audit | Pemilik: Muhammad Aidil Fikri; Reviewer: Raihan Azzani Helmawan | Mendukung status NORMAL/REPLACEMENT/CANCELLED, tautan replacesTaxInvoiceId, koreksi nominal non-negatif (VAL-01), dan log riwayat append-only (before/after snapshot) | Selesai teruji; Bukti B-02, B-03, B-04, B-06 ([Kontrak API Final v0.3](https://drive.google.com/file/d/19XI58jcL5sBBR0OIDVWx30C77aKZRUE_/view?usp=drivesdk), commit [5ea60ae](https://github.com/chandafa/PPL-E-1/commit/5ea60aef4ffb95ae82059c47c6d9e56e2f7efd53), [ea57e08](https://github.com/chandafa/PPL-E-1/commit/ea57e0851a5d087d8b1da919eff74e0fa72b7164), [Bukti Pedil/Aidil](https://drive.google.com/drive/folders/1g7oGyNTNpI-EhIXhVMDP4gP4cfzdV-gt)) |
| BL-05 / FTR-KE01-04 & Integrasi D-2 (API-KE01-07; UI-KE01-04): Rekap pajak bulanan otomatis & adapter HTTP sumber invoice D-2 | Pemilik: Ismail Abdul Fathan; Reviewer: Raden Indra Prawirajaya & Candra Kirana | Agregasi total DPP/PPN/PPnBM faktur aktif per masa pajak, eksklusi faktur batal/terganti (isCounted=false), serta pemanggilan HTTP detail invoice ke layanan D-2 | Selesai teruji; Bukti B-03, B-04, B-06 (commit [fa49be3](https://github.com/chandafa/PPL-E-1/commit/fa49be39dba88cf075a5a80728d038b1ea5f4851), \`5eeb737\`, [Video B-06.mkv](https://drive.google.com/file/d/1lbvpUlZcvHCJwrCEmiUN4W7rAsg87p7Z/view?usp=drivesdk), [A-08-D2.png](https://drive.google.com/file/d/15vyPrU3sxqGoWeUJXUURdUKOYO1P4l7E/view?usp=drivesdk)) |
| BL-06 / FTR-KE01-05 (API-KE01-08, API-KE01-11; UI-KE01-05): Pencatatan pembayaran pajak (Draft \-\> Terkonfirmasi) & validasi pembayaran | Pemilik: Raihan Azzani Helmawan; Reviewer: Candra Kirana | Penyimpanan pembayaran Draft (INCOMPLETE), pelengkapan NTPN \+ bukti bayar menjadi CONFIRMED (VAL-03), validasi anti-duplikasi billing (VAL-04), dan validasi larangan lebih bayar (VAL-05) | Selesai teruji; Bukti B-02, B-04, B-06 ([03\_Skema\_Data\_Awal\_E-1\_v0.1.docx](https://drive.google.com/file/d/1Vl6UN21x-PkK1vQpGa-XPpkFsqC6L5zx/view?usp=drivesdk), commit [c3e9cfc](https://github.com/chandafa/PPL-E-1/commit/c3e9cfc0128c81708946a322406e2371598645b1), [240168f](https://github.com/chandafa/PPL-E-1/commit/240168fa4a722023722f4b41dfa72e4ed4f241f7), [Bukti Raihan](https://drive.google.com/drive/folders/1KtFdYQ7JiTjW4Sm8HASHEeq9EwrBkDGj)) |
| BL-07 / FTR-KE01-06 (API-KE01-09; UI-KE01-06): Ekspor laporan rekap pajak bulanan ke format Excel (.xlsx) dan PDF (.pdf) | Pemilik: Muhammad Aidil Fikri; Reviewer: Raden Indra Prawirajaya | Generator berkas .xlsx dan .pdf untuk masa pajak terpilih dengan isi identik layar rekap, serta penolakan format tidak didukung (HTTP 400\) | Selesai teruji; Bukti B-03, B-04, B-06 ([validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk), commit [5ea60ae](https://github.com/chandafa/PPL-E-1/commit/5ea60aef4ffb95ae82059c47c6d9e56e2f7efd53), [ea57e08](https://github.com/chandafa/PPL-E-1/commit/ea57e0851a5d087d8b1da919eff74e0fa72b7164)) |
| BL-08 & BL-09 / FTR-KE01-07 (API-KE01-10 & Middleware Auth F-1): API ringkasan pajak untuk E-2 & verifikasi JWT/peran aktif F-1 | Pemilik: Candra Kirana; Reviewer: Raihan Azzani Helmawan & Muhammad Aidil Fikri | Endpoint agregat ringkasan pajak per masa pajak/proyek untuk E-2, serta integrasi login & cek peran aktif ke F-1 (port 4100\) dengan penolakan 401/403/503 | Selesai teruji; Bukti B-01, B-03, B-04, B-06 (commit \`2fdb76f\`, \`e64e30f\`, \`1e5cca0\`, \`d1cc9d4\`, \`19334bc\`, [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)) |

**Keputusan pembagian tugas** *Pembagian tugas dirancang sejak Pertemuan 1–2 berdasarkan alur proses berurutan dan ketergantungan data agar setiap anggota memiliki tanggung jawab end-to-end (dokumen rancangan, spesifikasi OpenAPI, kode backend/UI, hingga pengujian) disertai seorang reviewer pendamping: \*\*Raden\*\* menangani titik masuk alur (\`FTR-KE01-01\` ekstraksi & simpan PDF e-Faktur, \`API-KE01-01\`/\`02\`) karena merupakan pemilik spesifikasi fitur minimum; \*\*Candra\*\* membangun fondasi codebase Laravel, pencarian & detail faktur (\`FTR-KE01-02\`, \`API-KE01-03\`/\`04\`), serta API ringkasan pajak untuk E-2 (\`FTR-KE01-07\`, \`API-KE01-10\`) sesuai perannya sebagai perancang antarmuka inti; \*\*Aidil\*\* menangani koreksi, pembatalan, faktur pengganti, dan riwayat audit (\`FTR-KE01-03\`, \`API-KE01-05\`/\`06\`) serta ekspor laporan XLSX/PDF (\`FTR-KE01-06\`, \`API-KE01-09\`) karena menyusun spesifikasi kontrak OpenAPI; \*\*Ismail\*\* menangani agregasi rekap pajak bulanan (\`FTR-KE01-04\`, \`API-KE01-07\`) dan adapter integrasi sumber data invoice D-2; sedangkan \*\*Raihan\*\* menangani pencatatan & konfirmasi pembayaran pajak (\`FTR-KE01-05\`, \`API-KE01-08\`/\`11\`) serta validasi e-Billing/NTPN/selisih bayar sesuai perannya sebagai perancang skema data awal.*

**Penyesuaian tugas** *Pada Pertemuan 5–6 muncul hambatan integrasi karena format token awal F-1 masih berupa placeholder (\`DEP-F1-01\`/\`02\`), endpoint D-2 belum menolak ID fiktif dengan 404 (\`DEP-D2-02\`), dan terdapat 4 migrasi skema yang perlu diselaraskan saat menggabungkan adapter HTTP nyata. Tim menyepakati penyesuaian tugas: \*\*Ismail\*\* dan \*\*Candra\*\* fokus menyelesaikan adapter HTTP D-2 dan penggabungan (merge) cabang integrasi; \*\*Raihan\*\* dan \*\*Raden\*\* membagi tugas refactoring validasi pembayaran (\`VAL-04\` duplikasi billing/NTPN dan \`VAL-05\` larangan lebih bayar) serta perekaman seluruh video/screenshot bukti uji; sementara \*\*Aidil\*\* memperkuat uji regresi otomatis (219 tes) dan audit logika pembayaran. Hasilnya, seluruh target integrasi P6 dan persiapan demo tengah semester selesai tepat waktu.*

## **Koordinasi dan review silang**

| Pihak dan tanggal | Masalah atau masukan | Keputusan dan hasil |
| :---- | :---- | :---- |
| Review Internal Rancangan & Kontrak OpenAPI E-1 (Raden, Aidil, Candra, Raihan, Ismail; 9–16 Okt 2026\) | Ditemukan ketidaksinkronan antara draf kontrak 10 operasi (yang mewajibkan NTPN saat simpan pembayaran awal) dengan kebutuhan lapangan untuk menyimpan pembayaran sebagai Draft terlebih dahulu, serta atribut jenis faktur Masukan di UI yang belum memiliki kepastian Q-08/Q-20. | Menambahkan operasi ke-11 (\`API-KE01-11: PATCH /api/v1/tax-payments/{taxPaymentId}\`), menjadikan NTPN/bukti bayar opsional pada \`API-KE01-08\`, dan menghapus atribut Masukan/Keluaran dari UI detail (\`UI-KE01-03\`). Pemilik: Aidil & Candra; Hasil: Kontrak v0.3 & OpenAPI selaras ([Kontrak API Final v0.3](https://drive.google.com/file/d/19XI58jcL5sBBR0OIDVWx30C77aKZRUE_/view?usp=drivesdk), Bukti B-02, B-03). |
| Koordinasi & Uji Integrasi Hulu bersama Kelompok F-1 dan Kelompok D-2 (24 Okt – 3 Nov 2026\) | Pada P5 ditemukan token mock F-1 masih berupa placeholder (\`DEP-F1-01\`/\`02\`) dan D-2 masih mengembalikan 200 untuk ID invoice tidak dikenal (\`DEP-D2-02\`). Pada P6, JWT F-1 belum memuat klaim \`iss\`/\`aud\` (\`F1-INT-01\`) dan D-2 belum menyediakan endpoint daftar seluruh invoice (\`GET /api/v1/invoices\` 405, \`D2-REQ-01/02\`). | Mengaktifkan integrasi HTTP nyata ke F-1 (port 4100\) dan D-2 (port 8026\) melalui \`composer integration\`, menerapkan profil verifikasi JWT lokal untuk \`F1-INT-01\`, memvalidasi lookup detail \`inv-demo-sample\` (\`prj-demo-001\`) serta respons 404/503, dan melaporkan temuan upstream ke F-1 & D-2. Pemilik: Raihan, Ismail, Candra, Raden; Hasil: 42 HTTP requests LULUS ([Laporan Integrasi P6](https://drive.google.com/file/d/1nZW0jPeRRuST0pKYaet3FhUuNnwkmtNk/view?usp=drivesdk), Bukti B-03, B-04). |
| Review Konsumen Hilir bersama Kelompok E-2 (13–24 Okt 2026\) | Pemeriksaan kecukupan field, filter \`taxPeriod\` & \`projectId\`, serta batas privasi data pada endpoint ringkasan pajak \`GET /api/v1/tax/summary\` (\`API-KE01-10\`) untuk kebutuhan dasbor keuangan manajemen E-2. | Kelompok E-2 mengonfirmasi struktur respons JSON \`TaxSummaryResponse\` sudah mencukupi kebutuhan konsumen tanpa perubahan skema. Pemilik: Candra & Raihan; Hasil: \`API-KE01-10\` lulus validasi kontrak ([Laporan Operasi P5](https://drive.google.com/file/d/1HlksZ5H7ObF1MUSy7oWOhWx_jz6tRbaI/view?usp=drivesdk), Bukti B-03). |

**Cara tim meninjau kemajuan** *Tim melakukan koordinasi mingguan setiap selesai perkuliahan dan melalui grup komunikasi di Whatsapp tim dependensi, serta pull request/commit review di GitHub (\`chandafa/PPL-E-1\`). Setiap perubahan fitur atau kontrak wajib melewati dua gerbang pemeriksaan sebelum dianggap selesai: (1) review berpasangan antara penulis dan reviewer fitur (sesuai matriks Tabel G), dan (2) eksekusi skrip pengujian otomatis (\`219 unit/feature tests\` serta runner \`bukti-http.json\` dan \`validasi-kontrak.json\`). Jika ada tugas yang tertunda akibat ketergantungan kelompok lain (seperti endpoint daftar invoice D-2), tim mencatatnya secara eksplisit di daftar isu integrasi dan menyiapkan mekanisme adapter/seed pendamping.*

**Refleksi kerja tim** *Satu hambatan utama yang dialami tim pada paruh pertama semester adalah perbedaan jadwal kesiapan endpoint dengan kelompok pasangan (F-1 dan D-2) serta sempat tertinggalnya 4 migrasi database pada konfigurasi utama ketika beralih dari mode mock lokal (Pertemuan 4–5) ke mode integrasi HTTP nyata (Pertemuan 6). Dampaknya terlihat pada pengujian awal Pertemuan 5 (\`DEP-F1-02\` 502 Invalid Token dan \`DEP-D2-02\` Contract Gap). Perubahan konkret yang diterapkan dan akan dipertahankan pada paruh kedua semester adalah: menyatukan penyalaan lintas layanan ke dalam satu perintah otomatis (\`composer integration\`) dan menjalankan validasi skema kontrak (\`validasi-kontrak.json\`) setiap kali ada pembaruan commit dari kelompok pasangan.*

# **H Laporan kontribusi individu — 1\. Raden Indra Prawirajaya (233040043)**

Gandakan halaman ini untuk setiap mahasiswa. Isi dengan pekerjaan sendiri dan bukti yang dapat diperiksa. Jumlah commit dapat menjadi petunjuk, tetapi uraian hasil, pengujian, dan penjelasan tetap diperlukan.

**Nama NIM dan kelompok** *Raden Indra Prawirajaya; NIM: 233040043; Kelas E / Kelompok 01 (E-1: Pencatatan e-Faktur dan pajak proyek); Peran: Koordinator Laporan, Penulis Spesifikasi Fitur Minimum (P2), PIC Fitur FTR-KE01-01 / BL-01 (API-KE01-01 & API-KE01-02), dan Reviewer Rekap/Ekspor.*

| Tiket atau tugas | Hasil yang dikerjakan | Bukti kerja dan uji |
| :---- | :---- | :---- |
| FTR-KE01-01 / BL-01 (API-KE01-01, API-KE01-02; UI-KE01-02) & Dokumen SpesifikasiKebutuhan P1–P3 | Menyusun [Pertanyaan Mitra v0.3](https://drive.google.com/file/d/15WnSkbXFUHii85p2ANPv5PMkGX2bPTfU/view?usp=drivesdk) dan [01\_Spesifikasi\_Fitur\_Minimum\_E-1\_v0.2.docx](https://drive.google.com/file/d/1ZAMZewtkPB7VdO40fNjXw65Ucg7ooK2O/view?usp=drivesdk); merancang & menguji alur pratinjau ekstraksi PDF dan simpan faktur keluaran. | Bukti B-02, B-04 ([Video Demo P4](https://drive.google.com/file/d/126VmpPS0zZQOt7E8Ub_1RQltI9TgX70p/view?usp=drivesdk), [B-01.mkv](https://drive.google.com/file/d/1pxD6GnecCJcwIUghJ9T11x7H82WC2u7s/view?usp=drivesdk), [A-02.png](https://drive.google.com/file/d/1V6ruDY7EHKqn2fuucktdJ_-snZmLIf1T/view?usp=drivesdk), [Folder Bukti Raden](https://drive.google.com/drive/folders/1FgSrgDhaHJV7oQJLDUwfZS1gYzh9JZg5)) |
| VAL-04, UI Riwayat Perubahan Faktur, & Seed Integrasi P5–P6 | Melakukan refactor validasi e-Billing, memperbaiki UI riwayat perubahan faktur (\`UI-KE01-03\`), menyiapkan seeder data uji, dan mendokumentasikan video/screenshot bukti pengujian P5 & P6. | Commit [7350465](https://github.com/chandafa/PPL-E-1/commit/7350465e97a0d3fea5e38878838510f43adc9746), [8a6e118](https://github.com/chandafa/PPL-E-1/commit/8a6e118fcbd0e71f639baf1ac1e42de9a50f2ae7), \`473ff49\`, \`3c4961e\`, \`f729b7b\`, \`495c372\`, \`67e08b6\`, \`3a3be05\`, \`4eb63bd\`; Uji \`B-01\` s.d. \`B-07\`, \`VAL-01\` s.d. \`VAL-05\` LULUS. |

**Bagian yang akan diperagakan** *Fitur FTR-KE01-01 (Pencatatan dan unggah PDF e-Faktur Keluaran pada layar \`UI-KE01-02\`) serta tampilan riwayat perubahan faktur pada \`UI-KE01-03\`. Cara memeriksa hasilnya: pilih referensi invoice D-2 (\`inv-demo-sample\` / \`inv-demo-004\`), unggah berkas PDF e-Faktur untuk melihat pratinjau hasil ekstraksi (\`POST /api/v1/tax-invoices/extractions\`) tanpa menambah baris di database, simpan faktur keluaran (\`POST /api/v1/tax-invoices/outgoing\`) hingga terbentuk \`taxInvoiceId\` berstatus \`NORMAL\`, lalu uji penolakan \`HTTP 409 DUPLICATE\_NSFP\` saat mengunggah PDF dengan NSFP yang sama ([Video B-01.mkv](https://drive.google.com/file/d/1pxD6GnecCJcwIUghJ9T11x7H82WC2u7s/view?usp=drivesdk), [VAL-02.mkv](https://drive.google.com/file/d/1RgLh38b0Kad0FOUAYLYHB3IM7vMixfHG/view?usp=drivesdk)).*

**Masalah yang saya perbaiki** 

1. *Pada pengujian Pertemuan 5 ditemukan celah di mana kode \`billingId\` e-Billing yang sama masih berisiko dikirim ulang pada pembuatan draft pembayaran serta tampilan snapshot perubahan pada UI riwayat faktur (\`UI-KE01-03\`) belum merender perbandingan nilai sebelum/sesudah secara rapi;*   
2. *Tindakan: melakukan refactoring validasi keunikan e-Billing pada commit [7350465](https://github.com/chandafa/PPL-E-1/commit/7350465e97a0d3fea5e38878838510f43adc9746) dan memperbaiki komponen UI riwayat perubahan faktur pada commit [8a6e118](https://github.com/chandafa/PPL-E-1/commit/8a6e118fcbd0e71f639baf1ac1e42de9a50f2ae7) serta menyempurnakan modul billing & seeder pada Pertemuan 6 (\`473ff49\`, \`3c4961e\`, \`f729b7b\`, \`495c372\`, \`67e08b6\`, \`3a3be05\`, \`4eb63bd\`);*   
3. *Hasil uji setelah perbaikan: duplikasi \`billingId\` ditolak \`HTTP 409\` (\`VAL-04.mkv\`) dan riwayat perubahan menampilkan nilai sebelum vs sesudah secara akurat (\`B-03.mkv\`, \`B-04.mkv\`).*

**Keterkaitan dengan anggota lain** *Menerima skema entitas \`FakturPajak\` dan \`ItemFaktur\` dari \*\*Raihan\*\* serta struktur kontrak OpenAPI dari \*\*Aidil\*\*, lalu menyerahkan data faktur keluaran yang tersimpan kepada modul Rekap Pajak Bulanan milik \*\*Ismail\*\* (\`FTR-KE01-04\`) dan modul Pencarian/Detail Faktur milik \*\*Candra\*\* (\`FTR-KE01-02\`). Selain itu, berkoordinasi dengan seluruh anggota untuk merekam dan mengorganisasikan bukti video/screenshot pengujian Pertemuan 4, 5, dan 6 ([Folder Bukti P4](https://drive.google.com/drive/folders/1AyRatg-6B_ZEWBFgokQA1YLhJgXIQZZk), [Folder Bukti P5](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf), [Folder Bukti P6](https://drive.google.com/drive/folders/1wgk_5RQMAUxOuLaecrJzhbj1KKRT1P6F)).*

**Keputusan pembagian atau penyesuaian tugas** *Mengusulkan penyatuan \`BL-02\` dan \`BL-03\` ke dalam \`FTR-KE01-03\` serta pengeluaran Faktur Pajak Masukan (\`Q-08\`/\`Q-20\`) dan pengingat jatuh tempo (\`BL-10\`, P2) dari daftar fitur minimum saat menyusun [01\_Spesifikasi\_Fitur\_Minimum\_E-1\_v0.2.docx](https://drive.google.com/file/d/1ZAMZewtkPB7VdO40fNjXw65Ucg7ooK2O/view?usp=drivesdk), agar kapasitas 5 anggota tim terfokus penuh pada penyelesaian 7 fitur wajib (P0/P1) dan integrasi HTTP nyata dengan F-1 dan D-2.*

**Kebutuhan dan rancangan yang saya pahami** *Merujuk pada Pembagian Pekerjaan Modul 9 dan jawaban mitra \`Q-02\`, \`Q-04\`, serta \`Q-07\`: E-1 tidak menerbitkan nomor e-Faktur maupun menghitung nilai komersial invoice (yang menjadi wewenang D-2), melainkan mengekstrak data dari dokumen PDF e-Faktur yang diunggah dan menautkannya secara ketat \`1 invoice : 1 faktur aktif\`. Pemisahan endpoint pratinjau ekstraksi (\`API-KE01-01\`) dan penyimpanan (\`API-KE01-02\`) dirancang agar kegagalan parsing PDF atau ketidakcocokan referensi D-2 tidak pernah mengotori basis data.*

**Review yang saya berikan atau tindak lanjuti** *Me-review dokumen [02\_Rancangan\_Antarmuka\_Inti\_E-1\_v0.2.docx](https://drive.google.com/file/d/1Vr9Q7e9MpcgPbZdcuttivEsSa0UkWkWW/view?usp=drivesdk) yang disusun \*\*Candra\*\* (memberi masukan peletakan informasi filter di bagian atas layar \`UI-KE01-01\` dan penghapusan label Masukan/Keluaran di \`UI-KE01-03\`), serta me-review implementasi agregasi rekap bulanan (\`FTR-KE01-04\`, \`API-KE01-07\`) milik \*\*Ismail\*\* dan fitur ekspor rekap (\`FTR-KE01-06\`, \`API-KE01-09\`) milik \*\*Aidil\*\*.*

**Evaluasi pekerjaan saya** *Hal yang sudah berhasil: alur ekstraksi dan penyimpanan PDF e-Faktur (\`FTR-KE01-01\`), validasi \`1 invoice : 1 faktur aktif\` & keunikan NSFP (\`VAL-02\`), perbaikan UI riwayat faktur, serta dokumentasi bukti uji lintas pertemuan telah selesai dan lulus uji otomatis. Kekurangan berdasarkan bukti: pemilihan invoice pada \`UI-KE01-02\` masih bergantung pada input/seed ID invoice karena endpoint daftar seluruh invoice D-2 (\`GET /api/v1/invoices\`) belum tersedia (\`405\`). Rencana perbaikan: mendampingi integrasi dropdown daftar invoice begitu endpoint daftar invoice D-2 tersedia pada Minggu 9\.*

Mahasiswa dapat menunjukkan kemampuan pembagian/delegasi melalui keputusan kerja yang setara meskipun belum menjabat koordinator. Jelaskan keputusan dan tindak lanjutnya secara konkret.

# **H Laporan kontribusi individu — 2\. Raihan Azzani Helmawan (233040135)**

Gandakan halaman ini untuk setiap mahasiswa. Isi dengan pekerjaan sendiri dan bukti yang dapat diperiksa. Jumlah commit dapat menjadi petunjuk, tetapi uraian hasil, pengujian, dan penjelasan tetap diperlukan.

**Nama NIM dan kelompok** *Raihan Azzani Helmawan; NIM: 233040135; Kelas E / Kelompok 01 (E-1: Pencatatan e-Faktur dan pajak proyek); Peran: Penulis Skema Data Awal (P2), PIC Fitur FTR-KE01-05 / BL-06 (Pembayaran & Pelaporan Pajak, API-KE01-08 & API-KE01-11), Reviewer Koreksi/Riwayat (\`FTR-KE01-03\`) & API Ringkasan (\`FTR-KE01-07\`).*

| Tiket atau tugas | Hasil yang dikerjakan | Bukti kerja dan uji |
| :---- | :---- | :---- |
| 03 Skema Data Awal P2 & FTR-KE01-05 / BL-06 (API-KE01-08, API-KE01-11; UI-KE01-05) | Menyusun [03\_Skema\_Data\_Awal\_E-1\_v0.1.docx](https://drive.google.com/file/d/1Vl6UN21x-PkK1vQpGa-XPpkFsqC6L5zx/view?usp=drivesdk) (ERD & kamus data 5 entitas E-1); merancang dan menguji alur pencatatan pembayaran Draft (\`INCOMPLETE\`) hingga \`CONFIRMED\`. | Bukti B-02, B-04 ([Video B-05.mkv](https://drive.google.com/file/d/1dIWIHYxi9RBq0W0ebeQPyCXndIzVwizC/view?usp=drivesdk), [B-06.mkv](https://drive.google.com/file/d/1lbvpUlZcvHCJwrCEmiUN4W7rAsg87p7Z/view?usp=drivesdk), [VAL-03.mkv](https://drive.google.com/file/d/1wn8zA-ac8SckHv09kbZvMhBzY58wlv7d/view?usp=drivesdk)) |
| Validasi Pembayaran (VAL-04, VAL-05), Refactor UI Rekap, & Uji Respons D-2 (P5–P6) | Mengimplementasikan validasi duplikasi NTPN/billing (\`VAL-04\`), validasi larangan lebih bayar (\`VAL-05\`), refactor UI rekap masa pajak, serta menguji endpoint D-2 (\`DEP-D2-01\`/\`02\`) dan langkah integrasi \`E1-07\`/\`08\`/\`11\`. | Commit [c3e9cfc](https://github.com/chandafa/PPL-E-1/commit/c3e9cfc0128c81708946a322406e2371598645b1), [240168f](https://github.com/chandafa/PPL-E-1/commit/240168fa4a722023722f4b41dfa72e4ed4f241f7), \`059c74f\`; [Folder Bukti Raihan](https://drive.google.com/drive/folders/1KtFdYQ7JiTjW4Sm8HASHEeq9EwrBkDGj) ([DEP-D2-01.png](https://drive.google.com/file/d/1mcIijh1HoXh88EfFhaoMOgGz9O3dP6yZ/view?usp=drivesdk), [DEP-D2-02.png](https://drive.google.com/file/d/1H8yEQAmKdWdck9fV5ssEdWW57yJqylQb/view?usp=drivesdk)) |

**Bagian yang akan diperagakan** *Fitur FTR-KE01-05 (Pencatatan dan pelaporan pembayaran pajak pada layar \`UI-KE01-05\` dan \`UI-KE01-04\`). Cara memeriksa hasilnya: dari halaman rekap masa pajak, simpan pembayaran awal dengan \`billingId\` dan PDF e-Billing (\`POST /api/v1/tax-payments\`) sehingga berstatus \`INCOMPLETE\` (Draft), lalu lengkapi \`ntpn\` dan PDF bukti pembayaran (\`PATCH /api/v1/tax-payments/{id}\`) hingga berstatus \`CONFIRMED\`, serta peragakan penolakan \`VAL-03\` (tanpa bukti bayar), \`VAL-04\` (duplikasi \`billingId\`), dan \`VAL-05\` (kelebihan bayar \`amountPaid \> PPN\`) ([B-05.mkv](https://drive.google.com/file/d/1dIWIHYxi9RBq0W0ebeQPyCXndIzVwizC/view?usp=drivesdk), [VAL-04.mkv](https://drive.google.com/file/d/1MbrikOBXDPQzOBNON61gCroPjuLIYUIJ/view?usp=drivesdk), [VAL-05.mkv](https://drive.google.com/file/d/1vHxQLkF6l4X3w6Hn6jgXSdLgL0IdICRT/view?usp=drivesdk)).*

**Masalah yang saya perbaiki** *(1) Pada implementasi awal pembayaran pajak, sistem belum menolak penggunaan ulang kode billing/NTPN yang sama pada catatan pembayaran baru serta masih mengizinkan input nominal setoran yang melebihi kewajiban PPN (\`paymentDifference \> 0\`); (2) Tindakan: mengimplementasikan refactor validasi duplikasi NTPN/billing pada commit [c3e9cfc](https://github.com/chandafa/PPL-E-1/commit/c3e9cfc0128c81708946a322406e2371598645b1), refactor validasi selisih setoran dikurangi PPN pada commit [240168f](https://github.com/chandafa/PPL-E-1/commit/240168fa4a722023722f4b41dfa72e4ed4f241f7), dan refactor UI rekap masa pajak pada commit \`059c74f\`; (3) Hasil uji setelah perbaikan: duplikasi billing/NTPN ditolak \`HTTP 409 Conflict\` ([validasi duplikasi NTPN.png](https://drive.google.com/file/d/1RgEcgQ7G7NgNug_mrmhdOrr6k54vQM-P/view?usp=drivesdk)) dan kelebihan bayar ditolak \`HTTP 400 Bad Request\` ([selisih setor \- PPN.png](https://drive.google.com/file/d/1wdxXh5THN57uxnKt6z3cTzGgT7i1obT8/view?usp=drivesdk)).*

**Keterkaitan dengan anggota lain** *Menyusun model data dan ERD (\`ENT-KE01-01\` s.d. \`ENT-KE01-05\`) yang menjadi fondasi migrasi database bagi \*\*Candra\*\*, \*\*Raden\*\*, \*\*Ismail\*\*, dan \*\*Aidil\*\*. Pada fitur pembayaran (\`FTR-KE01-05\`), membaca total kewajiban PPN dari modul Rekap Pajak Bulanan milik \*\*Ismail\*\* (\`FTR-KE01-04\`, \`API-KE01-07\`) untuk menghitung \`paymentDifference\` dan memperbarui \`paymentStatus\` rekap yang juga dibaca oleh endpoint ringkasan pajak milik \*\*Candra\*\* (\`API-KE01-10\`).*

**Keputusan pembagian atau penyesuaian tugas** *Pada Pertemuan 5–6 mengambil tanggung jawab pemeriksaan kesesuaian respons endpoint data induk D-2 dan F-1 (\`DEP-D2-01\`, \`DEP-D2-02\`) serta membagi pengerjaan aturan validasi pembayaran bersama \*\*Raden\*\* dan \*\*Candra\*\* agar pengujian integrasi \`E1-07\`, \`E1-08\`, dan \`E1-11\` selesai sebelum tenggat Pertemuan 6\.*

**Kebutuhan dan rancangan yang saya pahami** *Berdasarkan jawaban mitra \`Q-02\`, \`Q-09\`, dan \`Q-10\`: satu pembayaran pajak terkait ke satu masa pajak bulanan (\`taxPeriod\` \`YYYY-MM\`) yang dapat mewakili gabungan beberapa proyek pada bulan tersebut. Entitas \`PembayaranPajak\` (\`ENT-KE01-04\`) harus dipisahkan dari \`RekapPajakBulanan\` (\`ENT-KE01-03\`) karena rekap adalah read model hasil agregasi faktur aktif, sedangkan pembayaran adalah input operasional yang baru sah berstatus \`CONFIRMED\` apabila \`ntpn\` dan berkas \`paymentProofUri\` keduanya lengkap.*

**Review yang saya berikan atau tindak lanjuti** *Me-review implementasi dan kontrak fitur koreksi/pembatalan/riwayat faktur (\`FTR-KE01-03\`, \`API-KE01-05\`, \`API-KE01-06\`) milik \*\*Aidil\*\* serta endpoint ringkasan pajak (\`FTR-KE01-07\`, \`API-KE01-10\`) milik \*\*Candra\*\*, serta menindaklanjuti masukan review \*\*Aidil\*\* pada dokumen [03\_Skema\_Data\_Awal\_E-1\_v0.1.docx](https://drive.google.com/file/d/1Vl6UN21x-PkK1vQpGa-XPpkFsqC6L5zx/view?usp=drivesdk) terkait tipe UUID v7 dan relasi \`replacesTaxInvoiceId\`.*

**Evaluasi pekerjaan saya** *Hal yang sudah berhasil: skema data 5 entitas inti, alur 2 tahap pembayaran (\`API-KE01-08\` & \`API-KE01-11\`), serta 3 aturan validasi pembayaran (\`VAL-03\`, \`VAL-04\`, \`VAL-05\`) telah berjalan stabil dan lulus seluruh pemeriksaan state. Kekurangan berdasarkan bukti: aturan kompensasi kelebihan/kurang bayar lintas masa pajak (\`Q-24\`) masih menunggu konfirmasi mitra sehingga saat ini sistem membatasi setoran maksimal sebesar PPN masa pajak berjalan (\`selisih \<= 0\`). Rencana perbaikan: memperbarui logika kompensasi lintas periode segera setelah mitra mengonfirmasi \`Q-24\`.*

Mahasiswa dapat menunjukkan kemampuan pembagian/delegasi melalui keputusan kerja yang setara meskipun belum menjabat koordinator. Jelaskan keputusan dan tindak lanjutnya secara konkret.

# **H Laporan kontribusi individu — 3\. Ismail Abdul Fathan (233040070)**

Gandakan halaman ini untuk setiap mahasiswa. Isi dengan pekerjaan sendiri dan bukti yang dapat diperiksa. Jumlah commit dapat menjadi petunjuk, tetapi uraian hasil, pengujian, dan penjelasan tetap diperlukan.

**Nama NIM dan kelompok** *Ismail Abdul Fathan; NIM: 233040070; Kelas E / Kelompok 01 (E-1: Pencatatan e-Faktur dan pajak proyek); Peran: PIC Fitur FTR-KE01-04 / BL-05 (Rekap Pajak Bulanan, API-KE01-07), Pengembang Integrasi Adapter Sumber Data Invoice D-2, dan Reviewer Pencarian/Detail Faktur (\`FTR-KE01-02\`).*

| Tiket atau tugas | Hasil yang dikerjakan | Bukti kerja dan uji |
| :---- | :---- | :---- |
| FTR-KE01-04 / BL-05 (API-KE01-07; UI-KE01-04): Rekap Pajak Bulanan per Masa Pajak | Menyusun spesifikasi kontrak \`API-KE01-07\`, mengimplementasikan logika agregasi read model \`RekapPajakBulanan\` (\`ENT-KE01-03\`), eksklusi faktur batal/terganti (\`isCounted\`), dan integrasi status pembayaran. | Bukti B-03, B-04 ([Kontrak API Final v0.3](https://drive.google.com/file/d/19XI58jcL5sBBR0OIDVWx30C77aKZRUE_/view?usp=drivesdk), [api-ke01-07-success.json](https://drive.google.com/file/d/1O78R95ZbmTIreDlTC3RPhORa-WbS8ARt/view?usp=drivesdk), [Video B-06.mkv](https://drive.google.com/file/d/1lbvpUlZcvHCJwrCEmiUN4W7rAsg87p7Z/view?usp=drivesdk), [Video B-07.mkv](https://drive.google.com/file/d/1mZCdd-HlvNJ1Rcyeg5tuDa5NxxMS2s6k/view?usp=drivesdk)) |
| Integrasi Adapter Sumber Data Invoice D-2 & Penggabungan Kode (P5–P6) | Mengimplementasikan adapter HTTP D-2 (\`GET /api/v1/invoices/{invoiceId}\`), pemetaan referensi \`projectId\`, penanganan error 404/503, serta penggabungan kode ke branch utama/dev. | Commit [fa49be3](https://github.com/chandafa/PPL-E-1/commit/fa49be39dba88cf075a5a80728d038b1ea5f4851) dan \`5eeb737\`; Bukti B-04 ([A-02.png](https://drive.google.com/file/d/1V6ruDY7EHKqn2fuucktdJ_-snZmLIf1T/view?usp=drivesdk), [A-08-D2.png](https://drive.google.com/file/d/15vyPrU3sxqGoWeUJXUURdUKOYO1P4l7E/view?usp=drivesdk), [bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)) |

**Bagian yang akan diperagakan** *Fitur FTR-KE01-04 (Rekapitulasi pajak bulanan pada layar \`UI-KE01-04\`, \`GET /api/v1/tax-recaps/{taxPeriod}\`) serta integrasi pengambilan sumber data invoice dari layanan D-2 (\`GET /api/v1/invoices/{invoiceId}\`). Cara memeriksa hasilnya: pilih masa pajak (mis. \`2026-11\`), tunjukkan kartu ringkasan jumlah faktur tercatat vs dihitung, total DPP, total PPN, dan selisih pembayaran; tunjukkan bahwa faktur berstatus \`CANCELLED\` atau faktur asal yang sudah diganti (\`Terganti\`) memiliki \`isCounted=false\` dan tidak masuk ke penjumlahan total PPN, serta tunjukkan korelasi data \`projectId\` dari D-2 ([Video B-06.mkv](https://drive.google.com/file/d/1lbvpUlZcvHCJwrCEmiUN4W7rAsg87p7Z/view?usp=drivesdk), [B-07.mkv](https://drive.google.com/file/d/1mZCdd-HlvNJ1Rcyeg5tuDa5NxxMS2s6k/view?usp=drivesdk), [A-08-D2.png](https://drive.google.com/file/d/15vyPrU3sxqGoWeUJXUURdUKOYO1P4l7E/view?usp=drivesdk)).*

**Masalah yang saya perbaiki** *(1) Pada tahap transisi dari mode mock lokal ke mode integrasi HTTP dengan layanan D-2 (Pertemuan 5 ke Pertemuan 6), diperlukan penyesuaian pemetaan struktur JSON respons D-2 (\`data.terkait.projectId\`) ke entitas \`FakturPajak\` E-1 serta penanganan ketika D-2 belum mengirimkan \`clientId\` atau ketika ID invoice tidak ditemukan; (2) Tindakan: mengimplementasikan integrasi sumber data D-2 ke E-1 dan penggabungan (merge) kode pada commit [fa49be3](https://github.com/chandafa/PPL-E-1/commit/fa49be39dba88cf075a5a80728d038b1ea5f4851) dan \`5eeb737\`; (3) Hasil uji setelah perbaikan: pemanggilan HTTP ke D-2 (port 8026\) berhasil memetakan \`inv-demo-sample\` ke \`prj-demo-001\`, menyimpan \`clientId \= null\` secara aman tanpa error, dan meneruskan respons \`404\` / \`503\` sesuai kontrak (\`UI-01\`, \`UI-02\`, \`UI-03\`, \`V-02\`).*

**Keterkaitan dengan anggota lain** *Mengintegrasikan referensi invoice dari layanan D-2 yang dibutuhkan oleh fitur pencatatan e-Faktur milik \*\*Raden\*\* (\`FTR-KE01-01\`), mengagregasikan data faktur aktif serta status perubahan dari fitur koreksi/pembatalan milik \*\*Aidil\*\* (\`FTR-KE01-03\`) ke dalam \`RekapPajakBulanan\` (\`ENT-KE01-03\`), serta menyediakan angka total kewajiban PPN bulanan yang dipakai oleh modul Pembayaran Pajak milik \*\*Raihan\*\* (\`FTR-KE01-05\`), modul Ekspor milik \*\*Aidil\*\* (\`FTR-KE01-06\`), dan API Ringkasan Pajak milik \*\*Candra\*\* (\`FTR-KE01-07\`).*

**Keputusan pembagian atau penyesuaian tugas** *Ketika tim harus menyiapkan integrasi nyata dengan layanan D-2 pada Pertemuan 5–6, saya mengambil tugas pengembangan adapter integrasi sumber D-2 dan penyelarasan branch (\`fa49be3\`, \`5eeb737\`) bersama \*\*Candra\*\*, sehingga anggota lain dapat fokus menyelesaikan validasi bisnis dan pengujian end-to-end.*

**Kebutuhan dan rancangan yang saya pahami** *Merujuk pada jawaban mitra \`Q-03\`, \`Q-11\`, \`Q-12\`, \`Q-13\`, dan \`Q-14\`: pengelompokan rekap bulanan wajib didasarkan pada atribut \`taxPeriod\` (\`YYYY-MM\`), bukan tanggal input atau tanggal bayar, serta tidak memerlukan alur persetujuan (approval) sebelum masuk ke rekap. Untuk mencegah perhitungan ganda (\`double counting\`), faktur yang dibatalkan (\`CANCELLED\`) dan faktur Normal asal yang sudah memiliki faktur pengganti (\`replacedByTaxInvoiceId \!= null\`) tetap ditampilkan di tabel rekap sebagai jejak audit tetapi dikecualikan dari penjumlahan \`totalDpp\`, \`totalPpn\`, dan \`totalPpnbm\`.*

**Review yang saya berikan atau tindak lanjuti** *Me-review spesifikasi dan implementasi fitur pencarian, filter, dan detail faktur (\`FTR-KE01-02\`, \`API-KE01-03\`, \`API-KE01-04\`) milik \*\*Candra\*\* (memastikan konsistensi parameter filter \`taxPeriod\` dan badge status \`Normal Terganti\`), serta menindaklanjuti masukan review \*\*Raden\*\* pada \`API-KE01-07\` agar respons rekap selalu menyertakan atribut boolean \`isCounted\` pada setiap item faktur.*

**Evaluasi pekerjaan saya** *Hal yang sudah berhasil: perhitungan agregasi rekap pajak bulanan (\`API-KE01-07\`) dan integrasi HTTP detail invoice D-2 telah berjalan akurat dan konsisten dengan angka pada file ekspor maupun API ringkasan pajak. Kekurangan berdasarkan bukti: karena D-2 belum menyediakan endpoint daftar seluruh invoice (\`GET /api/v1/invoices\` mengembalikan 405), adapter D-2 saat ini baru dapat memanggil endpoint detail per \`invoiceId\`. Rencana perbaikan: menambahkan fungsi sinkronisasi daftar invoice pada adapter D-2 segera setelah tim D-2 merilis endpoint daftar invoice pada Minggu 9\.*

Mahasiswa dapat menunjukkan kemampuan pembagian/delegasi melalui keputusan kerja yang setara meskipun belum menjabat koordinator. Jelaskan keputusan dan tindak lanjutnya secara konkret.

# **H Laporan kontribusi individu — 4\. Muhammad Aidil Fikri (233040059)**

Gandakan halaman ini untuk setiap mahasiswa. Isi dengan pekerjaan sendiri dan bukti yang dapat diperiksa. Jumlah commit dapat menjadi petunjuk, tetapi uraian hasil, pengujian, dan penjelasan tetap diperlukan.

**Nama NIM dan kelompok** *Muhammad Aidil Fikri; NIM: 233040059; Kelas E / Kelompok 01 (E-1: Pencatatan e-Faktur dan pajak proyek); Peran: Penulis Utama Kontrak OpenAPI (P2/P3/P4), PIC Fitur FTR-KE01-03 / BL-02 & BL-03 (Koreksi, Faktur Pengganti, Pembatalan, & Riwayat Audit, API-KE01-05 & API-KE01-06), PIC Fitur FTR-KE01-06 / BL-07 (Ekspor Rekap XLSX/PDF, API-KE01-09), serta Reviewer Spesifikasi Fitur & Skema Data.*

| Tiket atau tugas | Hasil yang dikerjakan | Bukti kerja dan uji |
| :---- | :---- | :---- |
| Kontrak OpenAPI P2–P4 (11 Operasi & 21 Contoh JSON) & FTR-KE01-03 / BL-02, BL-03 (API-KE01-05, API-KE01-06) | Menyusun [04 Daftar Kontrak API P2](https://drive.google.com/file/d/1etrrjKEBAP3NNFS9BePPPHw1QI_pyvAa/view?usp=drivesdk), [Tugas OpenAPI Awal P3](https://drive.google.com/file/d/1yqg9fxSGf4G3OoY3yNVLkerI0hVK5tNM/view?usp=drivesdk), [openapi.yaml](https://drive.google.com/file/d/1sHqbPcf55nF20LnHMcGPL3jP9dX7pJkg/view?usp=drivesdk), dan [Kontrak API Final P4 v0.3](https://drive.google.com/file/d/19XI58jcL5sBBR0OIDVWx30C77aKZRUE_/view?usp=drivesdk); mengerjakan fitur koreksi, pembatalan, & riwayat perubahan. | Bukti B-03, B-04 ([Video B-03.mkv](https://drive.google.com/file/d/1xtLgbe6sT-RU1CHWLxVUltqsY8-UieCP/view?usp=drivesdk), [B-04.mkv](https://drive.google.com/file/d/1sGnkFIBfEyDeQ99wuKsrU8_ZDOY4EnBf/view?usp=drivesdk), [VAL-01.mkv](https://drive.google.com/file/d/1gh-rPxvLf4ilG80rK0JJSugah17hU3WK/view?usp=drivesdk)) |
| FTR-KE01-06 / BL-07 (Ekspor XLSX/PDF, API-KE01-09), Keamanan Proses Bisnis, & Uji Regresi P5–P6 | Mengerjakan fitur ekspor rekap pajak ke Excel dan PDF, penyelarasan skema & UI, riwayat perubahan pembayaran, serta pengamanan proses bisnis dan uji regresi otomatis. | Commit [5ea60ae](https://github.com/chandafa/PPL-E-1/commit/5ea60aef4ffb95ae82059c47c6d9e56e2f7efd53), [ea57e08](https://github.com/chandafa/PPL-E-1/commit/ea57e0851a5d087d8b1da919eff74e0fa72b7164), \`f0cca00\`; [Folder Bukti Pedil/Aidil](https://drive.google.com/drive/folders/1g7oGyNTNpI-EhIXhVMDP4gP4cfzdV-gt) & [validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk) |

**Bagian yang akan diperagakan** *Fitur FTR-KE01-03 (Koreksi nominal faktur, pembatalan/faktur pengganti, dan pemeriksaan log riwayat perubahan pada \`UI-KE01-03\`) serta Fitur FTR-KE01-06 (Ekspor laporan rekap pajak bulanan ke \`.xlsx\` dan \`.pdf\` pada \`UI-KE01-06\`). Cara memeriksa hasilnya: lakukan koreksi nilai DPP/PPN melalui \`PATCH /api/v1/tax-invoices/{id}\` (\`B-03\`), periksa tab riwayat perubahan (\`GET /api/v1/tax-invoices/{id}/history\`) untuk membuktikan snapshot nilai sebelum dan sesudah tercatat (\`B-04\`), uji penolakan koreksi bernilai negatif \`HTTP 400 INVALID\_CHANGE\` (\`VAL-01\`), lalu unduh laporan rekap Excel dan PDF melalui \`GET /api/v1/tax-recaps/{taxPeriod}/export\` ([Video B-03.mkv](https://drive.google.com/file/d/1xtLgbe6sT-RU1CHWLxVUltqsY8-UieCP/view?usp=drivesdk), [VAL-01.mkv](https://drive.google.com/file/d/1gh-rPxvLf4ilG80rK0JJSugah17hU3WK/view?usp=drivesdk), [Bukti Pedil/Aidil](https://drive.google.com/drive/folders/1g7oGyNTNpI-EhIXhVMDP4gP4cfzdV-gt)).*

**Masalah yang saya perbaiki** *(1) Pada penyusunan awal kontrak dan implementasi proses bisnis, diperlukan pengamanan agar pembatalan/koreksi faktur yang sudah berstatus \`CANCELLED\` ditolak (\`409 TAX\_INVOICE\_ALREADY\_CANCELLED\`), koreksi angka negatif ditolak (\`400 INVALID\_CHANGE\`), serta pencatatan riwayat perubahan pembayaran dan penguatan suite pengujian regresi; (2) Tindakan: menyelaraskan skema, tampilan antarmuka, dan pengamanan proses bisnis pada commit [5ea60ae](https://github.com/chandafa/PPL-E-1/commit/5ea60aef4ffb95ae82059c47c6d9e56e2f7efd53), [ea57e08](https://github.com/chandafa/PPL-E-1/commit/ea57e0851a5d087d8b1da919eff74e0fa72b7164), dan \`f0cca00\` (riwayat perubahan pembayaran & uji regresi P6); (3) Hasil uji setelah perbaikan: seluruh 21 respons JSON dan 2 ekspor biner lulus 100% terhadap OpenAPI v0.2.1 ([validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk)) dan 219 automated tests lulus.*

**Keterkaitan dengan anggota lain** *Menyusun kontrak OpenAPI (\`API-KE01-01\` s.d. \`API-KE01-11\`) bersama \*\*Candra\*\* sebagai acuan tunggal bagi seluruh anggota tim; menerima data faktur awal dari fitur pencatatan \*\*Raden\*\* (\`FTR-KE01-01\`) untuk dikelola siklus koreksi/penggantian/pembatalannya pada \`FTR-KE01-03\`, serta membaca hasil agregasi \`RekapPajakBulanan\` dari modul \*\*Ismail\*\* (\`FTR-KE01-04\`) dan status pembayaran dari modul \*\*Raihan\*\* (\`FTR-KE01-05\`) untuk dirender menjadi dokumen ekspor Excel dan PDF (\`FTR-KE01-06\`).*

**Keputusan pembagian atau penyesuaian tugas** *Mengusulkan dan menyusun penambahan operasi ke-11 (\`API-KE01-11: PATCH /api/v1/tax-payments/{taxPaymentId}\`) pada spesifikasi [openapi.yaml](https://drive.google.com/file/d/1sHqbPcf55nF20LnHMcGPL3jP9dX7pJkg/view?usp=drivesdk) dan [Kontrak API Final v0.3](https://drive.google.com/file/d/19XI58jcL5sBBR0OIDVWx30C77aKZRUE_/view?usp=drivesdk) agar pemisahan antara pembuatan pembayaran Draft (\`API-KE01-08\`) dan konfirmasi pelengkapan NTPN/bukti bayar memiliki kontrak REST yang bersih dan mudah diuji oleh \*\*Raihan\*\* dan \*\*Candra\*\*.*

**Kebutuhan dan rancangan yang saya pahami** *Merujuk pada jawaban mitra \`Q-05\`, \`Q-06\`, \`Q-07\`, \`Q-13\`, dan \`Q-15\` serta SOP Change Management/Traceability: e-Faktur tidak boleh dihapus secara permanen (\*hard delete\*) dari basis data; setiap koreksi nilai atau pembatalan wajib mempertahankan data sebelumnya di dalam \`RiwayatPerubahanFaktur\` (\`ENT-KE01-05\`) dengan \`beforeSnapshot\` dan \`afterSnapshot\`. Selain itu, laporan rekap bulanan hanya wajib diekspor ke dalam format \`.xlsx\` dan \`.pdf\` dengan nilai yang 100% identik dengan tampilan rekap di layar.*

**Review yang saya berikan atau tindak lanjuti** *Me-review dokumen [01\_Spesifikasi\_Fitur\_Minimum\_E-1\_v0.2.docx](https://drive.google.com/file/d/1ZAMZewtkPB7VdO40fNjXw65Ucg7ooK2O/view?usp=drivesdk) milik \*\*Raden\*\* dan [03\_Skema\_Data\_Awal\_E-1\_v0.1.docx](https://drive.google.com/file/d/1Vl6UN21x-PkK1vQpGa-XPpkFsqC6L5zx/view?usp=drivesdk) milik \*\*Raihan\*\*, serta menindaklanjuti review \*\*Candra\*\* pada penyusunan 21 berkas contoh respons JSON di folder [examples](https://drive.google.com/drive/folders/15STG9JhQtrFmhvHFMWTceSrOgsVu-K6J) agar seluruh kode error (\`400\`, \`401\`, \`403\`, \`404\`, \`409\`) konsisten.*

**Evaluasi pekerjaan saya** *Hal yang sudah berhasil: spesifikasi OpenAPI 11 operasi, fitur koreksi & riwayat audit faktur/pembayaran, generator ekspor XLSX/PDF, serta pengamanan proses bisnis telah berfungsi penuh dan lulus validasi kontrak otomatis. Kekurangan berdasarkan bukti: konfirmasi mitra mengenai apakah diperlukan enum aksi \`DELETE\` terpisah dari \`STATUS\_CHANGE\` (\`CANCELLED\`) pada \`Q-21\` masih terbuka, dan pratinjau sebelum unduh pada dialog ekspor (\`UI-KE01-06\`) masih dapat dipoles. Rencana perbaikan: memfinalkan enum aksi log setelah konfirmasi \`Q-21\` pada Minggu 8–9.*

Mahasiswa dapat menunjukkan kemampuan pembagian/delegasi melalui keputusan kerja yang setara meskipun belum menjabat koordinator. Jelaskan keputusan dan tindak lanjutnya secara konkret.

# **H Laporan kontribusi individu — 5\. Candra Kirana (233040037)**

Gandakan halaman ini untuk setiap mahasiswa. Isi dengan pekerjaan sendiri dan bukti yang dapat diperiksa. Jumlah commit dapat menjadi petunjuk, tetapi uraian hasil, pengujian, dan penjelasan tetap diperlukan.

**Nama NIM dan kelompok** *Candra Kirana; NIM: 233040037; Kelas E / Kelompok 01 (E-1: Pencatatan e-Faktur dan pajak proyek); Peran: Penulis Rancangan Antarmuka Inti (P2), Pemilik Repositori & Arsitek Codebase Awal, PIC Fitur FTR-KE01-02 / BL-04 (Pencarian, Filter, & Detail Faktur, API-KE01-03 & API-KE01-04), PIC Fitur FTR-KE01-07 / BL-08 (API Ringkasan Pajak E-2, API-KE01-10), serta Reviewer Pembayaran & Kontrak OpenAPI.*

| Tiket atau tugas | Hasil yang dikerjakan | Bukti kerja dan uji |
| :---- | :---- | :---- |
| 02 Rancangan Antarmuka Inti P2, Codebase Awal Laravel 13, & FTR-KE01-02 / BL-04 (API-KE01-03, API-KE01-04) | Menyusun [02\_Rancangan\_Antarmuka\_Inti\_E-1\_v0.2.docx](https://drive.google.com/file/d/1Vr9Q7e9MpcgPbZdcuttivEsSa0UkWkWW/view?usp=drivesdk); membangun codebase awal E-1, fitur pencarian/filter & detail faktur, serta demo alur lokal pertama P4. | Commit [90e2a44](https://github.com/chandafa/PPL-E-1/commit/90e2a44187c652552d8738908a47635b4f23f0e0); Bukti B-01, B-02, B-04 ([bukti\_demo\_alur\_lokal\_pertama.json](https://drive.google.com/file/d/1Ut9V3Is2ezDZCUPk53KAGYd0bhMxvpI-/view?usp=drivesdk), [Folder Bukti Candra](https://drive.google.com/drive/folders/1Y-DM-wThAbeEBlg_MTXpfFz4UYNTd6O1)) |
| FTR-KE01-07 / BL-08 (API-KE01-10), Integrasi Auth F-1 (BL-09), & Perbaikan E1-FIX (P5–P6) | Mengimplementasikan endpoint ringkasan pajak untuk E-2, middleware verifikasi JWT & peran aktif F-1, API pembayaran, penggabungan adapter D-2, serta perbaikan konfigurasi/migrasi utama port 8087\. | Commit \`2fdb76f\`, \`e64e30f\`, \`1e5cca0\`, \`d1cc9d4\`, \`19334bc\`; Bukti B-03, B-04 ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk), [A-01.png](https://drive.google.com/file/d/1PCGNLm5se3PCG6z0XUe2rWI5WGif6xDz/view?usp=drivesdk), [A-05.png](https://drive.google.com/file/d/1-6RFlobhRjyQe3ew2PvlDVT7YoskyQDO/view?usp=drivesdk)) |

**Bagian yang akan diperagakan** *Alur autentikasi JWT & pemeriksaan hak akses peran ke layanan F-1 (\`BL-09\`), Fitur FTR-KE01-02 (Pencarian, filter 5 parameter, dan tampilan detail faktur pada \`UI-KE01-01\` & \`UI-KE01-03\`), serta Fitur FTR-KE01-07 (Endpoint ringkasan pajak \`GET /api/v1/tax/summary\` untuk konsumen E-2). Cara memeriksa hasilnya: peragakan login F-1 (\`A-01\`), uji penolakan akses tanpa token (\`401\`, \`A-06\`) dan peran \`EMPLOYEE\`/\`CTO\` (\`403\`, \`A-07\`), gunakan filter pencarian faktur di \`UI-KE01-01\` (\`API-KE01-03\`) dan buka detail faktur (\`API-KE01-04\`, \`B-02\`), serta tunjukkan respons JSON \`GET /api/v1/tax/summary?taxPeriod=2026-11\&projectId=prj-demo-001\` (\`API-KE01-10\`) yang konsisten dengan rekap bulanan ([A-05.png](https://drive.google.com/file/d/1-6RFlobhRjyQe3ew2PvlDVT7YoskyQDO/view?usp=drivesdk), [A-07.png](https://drive.google.com/file/d/1Nu8TnNB9uWMbHx7ZmfdJEyKqF_R2f4qQ/view?usp=drivesdk), [Folder Bukti Candra](https://drive.google.com/drive/folders/1Y-DM-wThAbeEBlg_MTXpfFz4UYNTd6O1)).*

**Masalah yang saya perbaiki** *(1) Pada integrasi Pertemuan 6 ditemukan bahwa konfigurasi utama aplikasi sebelumnya masih mengarah ke driver mock, terdapat 4 migrasi database yang belum dijalankan pada environment integrasi, serta JWT dari server demo F-1 belum memiliki klaim \`iss\`/\`aud\` (\`F1-INT-01\`); (2) Tindakan: memperbaiki fondasi arsitektur adapter F-1 dan D-2, mengaktifkan \`.env\` HTTP utama (\`D2\_DRIVER=http\`, \`E1\_DEV\_LOGIN=false\`), menerapkan 4 migrasi tanpa mereset data lama, dan menyiapkan skrip \`composer integration\` pada commit \`2fdb76f\`, \`e64e30f\`, \`1e5cca0\`, \`d1cc9d4\`, dan \`19334bc\`; (3) Hasil uji setelah perbaikan: layanan E-1 (port 8087), F-1 (port 4100), dan D-2 (port 8026\) berjalan serentak, 219 automated tests lulus, dan 42 HTTP integration checks lulus 100% ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk)).*

**Keterkaitan dengan anggota lain** *Menyiapkan repositori GitHub ([chandafa/PPL-E-1](https://github.com/chandafa/PPL-E-1)), struktur arsitektur Laravel 13, middleware autentikasi F-1, dan rancangan 6 layar antarmuka ([02\_Rancangan\_Antarmuka\_Inti\_E-1\_v0.2.docx](https://drive.google.com/file/d/1Vr9Q7e9MpcgPbZdcuttivEsSa0UkWkWW/view?usp=drivesdk)) yang digunakan oleh \*\*Raden\*\*, \*\*Raihan\*\*, \*\*Ismail\*\*, dan \*\*Aidil\*\*; serta mengintegrasikan cabang kode D-2 dari \*\*Ismail\*\* dan modul pembayaran bersama \*\*Raihan\*\*.*

**Keputusan pembagian atau penyesuaian tugas** *Merancang pemisahan mode lingkungan menggunakan variabel konfigurasi (\`D2\_DRIVER\` dan \`E1\_DEV\_LOGIN\`) serta runner pengujian otomatis terpusat sejak Pertemuan 4 ([90e2a44](https://github.com/chandafa/PPL-E-1/commit/90e2a44187c652552d8738908a47635b4f23f0e0)), dan pada Pertemuan 6 mengambil alih penyelarasan akhir adapter F-1/D-2 serta penggabungan 4 migrasi tertinggal (\`E1-FIX\`) agar seluruh pekerjaan anggota dapat berjalan mulus di port utama \`8087\`.*

**Kebutuhan dan rancangan yang saya pahami** *Berdasarkan jawaban mitra \`Q-01\`, \`Q-16\`, dan \`Q-22\` serta Slide 2 Pertemuan 2: seluruh layar (\`UI-KE01-01\` s.d. \`UI-KE01-06\`) dan operasi API E-1 wajib memverifikasi token dan peran aktif ke layanan identitas F-1 tanpa menyimpan tabel master kredensial pengguna di E-1. Pencarian faktur (\`FTR-KE01-02\`) wajib mendukung kombinasi 5 parameter filter (NSFP, proyek, klien, masa pajak, status), sedangkan endpoint ringkasan pajak (\`FTR-KE01-07\`, \`API-KE01-10\`) hanya boleh membagikan data agregat ke modul E-2 tanpa membocorkan dokumen PDF atau NTPN.*

**Review yang saya berikan atau tindak lanjuti** *Me-review spesifikasi kontrak OpenAPI (\`04\_Daftar\_Kontrak\_API\`, \`Tugas\_Pertemuan\_3\_OpenAPI\`, dan \`Kontrak\_API\_Final\_v0.3\`) yang disusun \*\*Aidil\*\* serta fitur pembayaran pajak (\`FTR-KE01-05\`, \`API-KE01-08\`, \`API-KE01-11\`) yang dikerjakan \*\*Raihan\*\*, dan menindaklanjuti masukan review \*\*Raden\*\* pada dokumen rancangan antarmuka (\`UI-KE01-01\` s.d. \`UI-KE01-06\`).*

**Evaluasi pekerjaan saya** *Hal yang sudah berhasil: fondasi codebase Laravel 13, 6 layar antarmuka, fitur pencarian & detail faktur (\`API-KE01-03\`/\`04\`), endpoint ringkasan pajak (\`API-KE01-10\`), serta integrasi HTTP nyata dengan F-1 dan D-2 telah berjalan lengkap dan lulus seluruh suite pengujian otomatis. Kekurangan berdasarkan bukti: pengujian konsumsi \`API-KE01-10\` baru dilakukan dari runner HTTP E-1 karena belum pernah dilakukan uji gabung secara langsung dengan E-2, melainkan tim E-1 hanya memberikan instruksi kepada E-2 untuk melakukan pengetesan API dengan membagikan repositori GitHub E-1. Rencana perbaikan: melaksanakan pengujian end-to-end langsung dari aplikasi E-2 dan mencabut profil pengecualian \`iss\`/\`aud\` lokal setelah F-1 memperbarui klaim JWT-nya pada Minggu 9\.*

Mahasiswa dapat menunjukkan kemampuan pembagian/delegasi melalui keputusan kerja yang setara meskipun belum menjabat koordinator. Jelaskan keputusan dan tindak lanjutnya secara konkret.

# **I Keterbatasan revisi dan indeks bukti**

| ID dan keterbatasan | Dampak atau cara mengulang | Perbaikan berikutnya |
| :---- | :---- | :---- |
| D2-REQ-01/02 & D2-INT-01: Endpoint daftar seluruh invoice D-2 belum tersedia & verifikasi JWT di D-2 masih simulasi | Alur pemilihan daftar invoice pada \`UI-KE01-02\`: pemanggilan \`GET /api/v1/invoices\` ke D-2 (port 8026\) mengembalikan HTTP 405 Method Not Allowed, \`clientId\` belum dikirim pada payload D-2, dan D-2 masih menerima request dengan token simulasi. Saat ini E-1 memakai input/seed ID invoice (\`inv-demo-sample\`) dan menyimpan \`clientId \= null\`. | Koordinasi dengan Kelompok D-2 untuk menyediakan endpoint \`GET /api/v1/invoices\`, menyertakan atribut \`clientId\`, dan mengaktifkan middleware JWT F-1 di D-2; pemilik: Ismail, Raihan, & Candra bersama D-2; target: Minggu 9; hasil harapan: dropdown invoice di \`UI-KE01-02\` terisi penuh dari API D-2. |
| F1-INT-01 & F1-INT-02: JWT demo F-1 belum memuat klaim iss/aud & mutasi akun F-1 belum memakai Bearer token | Verifikasi token ketat di E-1: login ke F-1 (port 4100\) menghasilkan JWT HS256 dengan \`exp\`, \`accountId\`, dan \`roleCode\` yang sah namun tanpa klaim \`iss\`/\`aud\`, serta endpoint \`POST/PUT /accounts\` di server F-1 masih terbuka tanpa Bearer (\`F1-GAP-01/02\`). | Menyepakati klaim \`iss\`/\`aud\` standar dengan Kelompok F-1 agar pengecualian profil lokal E-1 dapat dicabut, serta meminta F-1 mengaktifkan proteksi Bearer pada mutasi akun; pemilik: Raihan & Candra bersama F-1; target: Minggu 9\. |
| E2-REVIEW: Bukti pemanggilan langsung dari UI aplikasi konsumen E-2 belum dilampirkan | Alur konsumsi hilir \`API-KE01-10\` (\`GET /api/v1/tax/summary\`): endpoint di E-1 telah aktif dan tervalidasi kontrak (\`E1-10\`), namun belum pernah dilakukan uji gabung secara langsung dengan E-2. Tim E-1 hanya memberikan instruksi kepada E-2 untuk melakukan pengetesan API dengan membagikan repositori GitHub E-1. | Melaksanakan sesi uji integrasi langsung bersama Kelompok E-2 setelah aplikasi E-2 siap, lalu mencatat korelasi log request/response dari kedua aplikasi; pemilik: Candra & Raihan bersama E-2; target: Minggu 9\. |
| ASUMSI-Q19-Q24: Enam pertanyaan konfirmasi mitra lanjutan (Q-19 s.d. Q-24) masih berstatus terbuka | Mencakup pembedaan hak per aksi antara Admin, CEO, dan COO (\`Q-19\`), kepastian ditiadakannya Faktur Pajak Masukan (\`Q-20\`), detail enum log hapus vs batal (\`Q-21\`), batas field publik \`API-KE01-10\` (\`Q-22\`), integrasi DJP (\`Q-23\`), dan kompensasi kurang/lebih bayar lintas periode (\`Q-24\`). | Mengajukan konfirmasi final kepada Mitra/Dosen saat sesi asesmen tengah semester Minggu 8 dan menyesuaikan konfigurasi matriks RBAC/rekonsiliasi bila ada perubahan keputusan; pemilik: Raden & Aidil; target: Minggu 8–9. |

**Prioritas setelah asesmen** *Prioritas Minggu 9 pasca-asesmen tengah semester: (1) \*\*Menuntaskan endpoint daftar invoice bersama D-2 (\`D2-REQ-01/02\` & \`D2-INT-01\`)\*\*: berkoordinasi dengan D-2 agar menyediakan \`GET /api/v1/invoices\` (filter invoice yang belum berfaktur aktif), menyertakan atribut \`clientId\`/nama klien, serta mengaktifkan verifikasi JWT F-1 pada D-2 (alasan urutan: menghilangkan ketergantungan pada input/seed ID invoice manual di \`UI-KE01-02\`); (2) \*\*Menyelaraskan klaim JWT & keamanan mutasi akun bersama F-1 (\`F1-INT-01\` & \`F1-INT-02\`)\*\*: menyepakati klaim \`iss\`/\`aud\` standar pada JWT F-1 sehingga pengecualian profil lokal E-1 dapat dicabut; (3) \*\*Uji integrasi langsung bersama aplikasi E-2 (\`E2-REVIEW\`)\*\*: mendampingi kelompok E-2 memanggil \`GET /api/v1/tax/summary\` langsung dari antarmuka dasbor keuangan E-2 dan mencatat bukti log dua arah; (4) \*\*Konfirmasi aturan bisnis terbuka (\`Q-19\` s.d. \`Q-24\`) & fitur tambahan (\`BL-10\`)\*\*: memfinalkan matriks izin per aksi (\`Admin\` vs \`CEO\` vs \`COO\`) dan mengimplementasikan pengingat jatuh tempo pembayaran pajak (\`BL-10\`) bila seluruh alur integrasi P0 telah stabil. Kriteria selesai: seluruh kasus uji integrasi dengan F-1, D-2, dan E-2 lulus tanpa fallback dummy serta \`validasi-kontrak.json\` tetap 100% PASS.*

## **Indeks bukti yang dikumpulkan**

| ID | Artefak | Lokasi dan versi |
| :---- | :---- | :---- |
| B-01 | Repo dan README menjalankan aplikasi | Repositori GitHub: [https\://github.com/chandafa/PPL-E-1](https://github.com/chandafa/PPL-E-1) (Branch \`dev\`, commit integrasi P6 \`19334bc\`, commit kontrak \`b3713bc\`, commit validasi P5 [ea57e08](https://github.com/chandafa/PPL-E-1/commit/ea57e0851a5d087d8b1da919eff74e0fa72b7164), commit demo lokal P4 [90e2a44](https://github.com/chandafa/PPL-E-1/commit/90e2a44187c652552d8738908a47635b4f23f0e0)); Panduan & seed: [README.md](https://github.com/chandafa/PPL-E-1/blob/dev/README.md) dan \`docs/integrasi/UJI\_KELOMPOK.md\`. |
| B-02 | Kebutuhan dan rancangan | Folder [Pertemuan 1](https://drive.google.com/drive/folders/1a1Rlcupsxw-zTPRSZGRsA4yzM6Jvggk_) & [Pertemuan 2](https://drive.google.com/drive/folders/1eWGXKVlPQ9YKpAL0bOP8yP6kTqoscRwg): [Pembagian Pekerjaan ERP](https://drive.google.com/file/d/1HmlR9SBiBtUxBdgaSo7YzmtghtkLQCXg/view?usp=drivesdk), [SOP1.pptx](https://drive.google.com/file/d/1pzIar9Ly4jglG02xe2u626b_CiPjyagB/view?usp=drivesdk), [Jawaban Mitra E-1](https://drive.google.com/file/d/1dk_RnJZ-aUo-KGU2TEUe_EMr5ReXCRvP/view?usp=drivesdk),  [Pertanyaan Mitra v0.3](https://drive.google.com/file/d/15WnSkbXFUHii85p2ANPv5PMkGX2bPTfU/view?usp=drivesdk), [Peta Aktor & Proses v0.4](https://drive.google.com/file/d/1nTrN_zjGelEyw84mCyZDh_YruuLfkMae/view?usp=drivesdk), [01 Spesifikasi Fitur Minimum v0.2](https://drive.google.com/file/d/1ZAMZewtkPB7VdO40fNjXw65Ucg7ooK2O/view?usp=drivesdk), [02 Rancangan Antarmuka Inti v0.2](https://drive.google.com/file/d/1Vr9Q7e9MpcgPbZdcuttivEsSa0UkWkWW/view?usp=drivesdk), dan [03 Skema Data Awal v0.2](https://drive.google.com/file/d/1Vl6UN21x-PkK1vQpGa-XPpkFsqC6L5zx/view?usp=drivesdk). |
| B-03 | OpenAPI dan integrasi | Folder [Pertemuan 3](https://drive.google.com/drive/folders/1iRWKIEzuyLRm4CH9sJM-LodloNpd4yGe), [Pertemuan 4](https://drive.google.com/drive/folders/1Tufz1gdiaARjCuaRN89RPafyIMc57L_1), & [Pertemuan 6](https://drive.google.com/drive/folders/1akxsvG36qjOQts6jF9-liq_WK6FxRKPX): [openapi.yaml v0.2.1 di GitHub](https://github.com/chandafa/PPL-E-1/blob/dev/openapi.yaml) ([Salinan Drive P3](https://drive.google.com/file/d/1sHqbPcf55nF20LnHMcGPL3jP9dX7pJkg/view?usp=drivesdk)), [Folder 21 Examples JSON](https://drive.google.com/drive/folders/15STG9JhQtrFmhvHFMWTceSrOgsVu-K6J), [Tugas OpenAPI Awal P3](https://drive.google.com/file/d/1yqg9fxSGf4G3OoY3yNVLkerI0hVK5tNM/view?usp=drivesdk), [Kontrak API Final P4 v0.3](https://drive.google.com/file/d/19XI58jcL5sBBR0OIDVWx30C77aKZRUE_/view?usp=drivesdk), [Laporan Integrasi API P6 v0.3](https://drive.google.com/file/d/1nZW0jPeRRuST0pKYaet3FhUuNnwkmtNk/view?usp=drivesdk), dan [validasi-kontrak.json](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drivesdk). |
| B-04 | Hasil pengujian | Folder Bukti Lintas Pertemuan: [Bukti Demo Lokal P4](https://drive.google.com/drive/folders/1AyRatg-6B_ZEWBFgokQA1YLhJgXIQZZk) ([Video Demo-PPL-01.mkv](https://drive.google.com/file/d/126VmpPS0zZQOt7E8Ub_1RQltI9TgX70p/view?usp=drivesdk), [bukti\_demo\_alur\_lokal\_pertama.json](https://drive.google.com/file/d/1Ut9V3Is2ezDZCUPk53KAGYd0bhMxvpI-/view?usp=drivesdk)), [Laporan Operasi & Validasi P5](https://drive.google.com/file/d/1HlksZ5H7ObF1MUSy7oWOhWx_jz6tRbaI/view?usp=drivesdk) beserta [Folder Video Bukti P5 B-01 s.d. VAL-05](https://drive.google.com/drive/folders/1meDceV6rTzOmR1MAgahRxSGSKeAChGwf), dan [Folder Bukti Integrasi P6](https://drive.google.com/drive/folders/1wgk_5RQMAUxOuLaecrJzhbj1KKRT1P6F) ([bukti-http.json](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drivesdk), [manifest.json](https://drive.google.com/file/d/1iahPiGRxKukjuI4pA1pEX4E_q_dmSs9G/view?usp=drivesdk), \`A-01.png\` s.d. \`A-08.png\`). |
| B-05 | Backlog dan keputusan tim | [Backlog Awal Proyek E-1 v0.3](https://drive.google.com/file/d/1g5nK9LHTrn4St3Ik0SVRb4j3MH5hOLRh/view?usp=drivesdk), [04 Daftar Kontrak API P2 v0.2](https://drive.google.com/file/d/1etrrjKEBAP3NNFS9BePPPHw1QI_pyvAa/view?usp=drivesdk), [Laporan Demo Alur Lokal Pertama P4](https://drive.google.com/file/d/1qA_J4yxiTFnWpBxUsSQK31zGGzVLk6qP/view?usp=drivesdk), serta rekam review & tindak lanjut pada laporan Pertemuan 5 dan Pertemuan 6\. |
| B-06 | Kontribusi individu | Uraian Bagian H.1 s.d. H.5 pada dokumen ini beserta folder bukti masing-masing anggota: [Bukti Raden](https://drive.google.com/drive/folders/1FgSrgDhaHJV7oQJLDUwfZS1gYzh9JZg5), [Bukti Raihan](https://drive.google.com/drive/folders/1KtFdYQ7JiTjW4Sm8HASHEeq9EwrBkDGj), [Bukti Aidil](https://drive.google.com/drive/folders/1g7oGyNTNpI-EhIXhVMDP4gP4cfzdV-gt), [Bukti Candra](https://drive.google.com/drive/folders/1Y-DM-wThAbeEBlg_MTXpfFz4UYNTd6O1), dan riwayat commit GitHub [chandafa/PPL-E-1](https://github.com/chandafa/PPL-E-1). |

## **Pemeriksaan sebelum pengumpulan**

\[x\] Versi demo, data fiktif, dan petunjuk menjalankan cocok dengan bukti.

\[x\] Alur utama serta uji berhasil dan ditolak dapat diulang.

\[x\] API nyata, mock tersisa, dan keterbatasan dinyatakan sesuai kondisi.

\[x\] Semua anggota mengisi bagian H dan seluruh tautan dapat dibuka penilai.

Nama laporan: Asesmen\_1\_E1.docx (disesuaikan pada berkas Template\_Laporan\_Asesmen\_1\_Tengah\_Semester.docx). Pengumpulan mengikuti ketentuan dosen pada bagian A. Video, collection, dan tangkapan layar telah ditautkan melalui indeks bukti di atas.

# **J Panduan penilaian dosen**

Bagian J sampai M diisi dosen. Skor diberikan per mahasiswa berdasarkan demo, artefak, kontribusi, dan tanya jawab. Bukti kelompok menjadi konteks; skor akhir tiap anggota perlu didukung bukti individu.

| Skor | Patokan umum untuk Sub CPMK 02 sampai 07 |
| :---- | :---- |
| 0 | Tidak ada bukti yang dapat diperiksa atau mahasiswa tidak dapat menjelaskan pekerjaannya. |
| 1 | Ada aktivitas, tetapi keluaran utama belum terbentuk atau tidak terkait indikator. |
| 2 | Keluaran minimum ada, tetapi masih ada kesalahan penting atau belum diuji/review. |
| 3 | Indikator inti terpenuhi, bukti terlacak, dan mahasiswa menjelaskan keputusan serta hasil. |
| 4 | Skor 3 terpenuhi disertai evaluasi/perbaikan berdasarkan uji atau umpan balik yang relevan. |

## **Bobot komponen asesmen pertama**

Tabel menyalin bobot usulan pada RPS yang tersedia. Dosen menetapkan bobot yang berlaku sebelum menilai. Jika menggunakan bobot lain, ubah tabel ini, salin ke bagian L, dan hitung ulang jumlahnya.

| Sub CPMK | CPL | Aspek | Bobot usulan |
| :---- | :---- | :---- | :---- |
| 02.1 | CPL04 | Kolaborasi tim | 4% |
| 03.1 | CPL04 | Tanggung jawab individu | 3% |
| 04.1 | CPL04 | Pembagian dan delegasi | 3% |
| 05.1 | CPL09 | Analisis kebutuhan dan proses | 6% |
| 06.1 | CPL10 | Rancangan dan pilihan solusi | 5% |
| 07.1 | CPL11 | Implementasi dan penggunaan kakas | 4% |
| Jumlah |  | Kontribusi asesmen pertama pada nilai semester | 25% |

**Bobot yang berlaku** *\[menggunakan usulan RPS / disesuaikan; sumber penetapan dan penilai\]*

Kehadiran 01.1 dan keaktifan 01.2 dicatat terpisah pada bagian M. Skor 02.1 sampai 07.1 minggu 8 masuk komponen asesmen pertama dan tidak dihitung lagi sebagai skor proses mingguan.

# **K Indikator khusus asesmen pertama**

Gunakan patokan umum bagian J untuk skor 0 sampai 2\. Indikator berikut menjelaskan bukti inti skor 3 dan bukti evaluasi/perbaikan untuk skor 4\. Kode Sub-CPMK mengikuti operasional RPS; CPMK resminya menggunakan awalan IF21W0705-CPMK.

## **Kolaborasi tim**

02.1; CPMK02; CPL04. Skor 3: Tim mendemokan alur yang disepakati. Mahasiswa menjelaskan keterkaitan tugasnya dengan anggota atau kelompok pasangan melalui bukti koordinasi. Skor 4: Mahasiswa menunjukkan bagaimana hasil review/koordinasi mengatasi hambatan atau memperbaiki alur, beserta hasilnya.

## **Tanggung jawab individu**

03.1; CPMK03; CPL04. Skor 3: Mahasiswa menunjukkan bagian yang dikerjakan sendiri, hasil uji, serta masalah yang diperbaiki. Tiket dan artefak mendukung penjelasannya. Skor 4: Mahasiswa mengevaluasi hasil kerja, menjelaskan penyebab masalah, dan membuktikan perbaikan melalui uji ulang atau review.

## **Pembagian dan delegasi**

04.1; CPMK04; CPL04. Skor 3: Tugas memiliki pemilik, reviewer, dan kriteria selesai. Mahasiswa menjelaskan satu keputusan pembagian atau penyesuaian tugas dengan alasan yang jelas. Skor 4: Mahasiswa menunjukkan penyesuaian pembagian kerja berdasarkan hasil pemantauan, lalu memeriksa apakah penyesuaian itu menyelesaikan hambatan.

## **Analisis kebutuhan dan proses**

05.1; CPMK05; CPL09. Skor 3: Fitur minimum ditelusuri ke PRD/SOP atau keputusan mitra. Mahasiswa menjelaskan aktor, aturan, batas modul, asumsi, dan kebutuhan yang belum pasti. Skor 4: Mahasiswa mengevaluasi kebutuhan atau risiko berdasarkan bukti demo/review dan memperbarui prioritas atau analisis beserta alasannya.

## **Rancangan dan pilihan solusi**

06.1; CPMK06; CPL10. Skor 3: Platform, model data, UI, dan API sesuai alur demo. Mahasiswa menjelaskan alasan pilihan, alternatif yang dipertimbangkan, dan hasil review. Skor 4: Mahasiswa mengevaluasi rancangan terhadap kebutuhan/kendala dan membuktikan perbaikan desain setelah percobaan, review, atau temuan integrasi.

## **Implementasi dan penggunaan kakas**

07.1; CPMK07; CPL11. Skor 3: Produk berjalan dan memiliki uji berhasil serta ditolak. Kelompok berdependensi membuktikan minimal satu konsumsi API nyata; mock tersisa memiliki rencana penggantian. Skor 4: Mahasiswa menggunakan hasil uji atau umpan balik untuk memperbaiki implementasi dan menunjukkan hasil uji ulang yang dapat ditelusuri.

Untuk kelompok 1, periksa layanan identitas dan akses tanpa syarat konsumsi API. Pada kelompok 15, indikator 07.1 memakai konsistensi antarmodul dan aliran data lokal sebagai bukti setara. Bobot dan tuntutan penjelasan individu tetap mengikuti penetapan dosen.

# **L Lembar penilaian individu — 1\. Raden Indra Prawirajaya (233040043)**

Gandakan untuk setiap mahasiswa. Gunakan bobot yang sudah ditetapkan pada bagian J. Tulis alasan skor dengan merujuk artefak, hasil demo, atau jawaban mahasiswa.

**Mahasiswa dan kelompok** *Raden Indra Prawirajaya; 233040043; Kelas E; Kelompok 01 (E-1)*

**Penilai tanggal dan versi demo** *\[nama penilai; tanggal; commit/tag\]*

| Sub CPMK | Bobot | Skor 0 sampai 4 | Kontribusi | Bukti dan alasan skor |
| :---- | :---- | :---- | :---- | :---- |
| 02.1 | 4 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 03.1 | 3 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 04.1 | 3 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 05.1 | 6 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 06.1 | 5 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 07.1 | 4 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| Jumlah | 25 |  | \[  \] | Bobot angka di atas masih salinan usulan RPS. |

Perhitungan: bagi skor tiap baris dengan 4, lalu kalikan bobotnya. Jumlah kontribusi adalah poin untuk nilai semester. Untuk nilai asesmen pada skala 100, bagi jumlah kontribusi dengan jumlah bobot, lalu kalikan 100\. Sesuaikan penyebut bila bobot berubah.

Contoh dengan usulan RPS: seluruh skor 3 menghasilkan kontribusi 18,75 dari 25 poin semester dan nilai asesmen 75,00 dari 100\. Contoh ini bukan nilai mahasiswa.

**Nilai asesmen pertama** *\[hasil pada skala 0 sampai 100\]*

**Kontribusi pada nilai semester** *\[jumlah kontribusi; jumlah bobot yang berlaku\]*

## **Catatan tanya jawab**

| Pertanyaan dan Sub CPMK | Ringkasan jawaban | Bukti atau tindak lanjut |
| :---- | :---- | :---- |
| \[Pertanyaan tentang pekerjaan/keputusan; kode\] | \[Jawaban inti mahasiswa\] | \[Artefak yang ditunjukkan; temuan\] |
| \[Pertanyaan lanjutan bila perlu\] | \[Ringkasan jawaban\] | \[Bukti; koreksi atau tindak lanjut\] |

**Catatan keputusan penilai** *\[kekuatan; bagian belum terbukti; alasan penyesuaian skor bila ada\]*

# **L Lembar penilaian individu — 2\. Raihan Azzani Helmawan (233040135)**

Gandakan untuk setiap mahasiswa. Gunakan bobot yang sudah ditetapkan pada bagian J. Tulis alasan skor dengan merujuk artefak, hasil demo, atau jawaban mahasiswa.

**Mahasiswa dan kelompok** *Raihan Azzani Helmawan; 233040135; Kelas E; Kelompok 01 (E-1)*

**Penilai tanggal dan versi demo** *\[nama penilai; tanggal; commit/tag\]*

| Sub CPMK | Bobot | Skor 0 sampai 4 | Kontribusi | Bukti dan alasan skor |
| :---- | :---- | :---- | :---- | :---- |
| 02.1 | 4 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 03.1 | 3 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 04.1 | 3 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 05.1 | 6 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 06.1 | 5 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 07.1 | 4 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| Jumlah | 25 |  | \[  \] | Bobot angka di atas masih salinan usulan RPS. |

Perhitungan: bagi skor tiap baris dengan 4, lalu kalikan bobotnya. Jumlah kontribusi adalah poin untuk nilai semester. Untuk nilai asesmen pada skala 100, bagi jumlah kontribusi dengan jumlah bobot, lalu kalikan 100\. Sesuaikan penyebut bila bobot berubah.

Contoh dengan usulan RPS: seluruh skor 3 menghasilkan kontribusi 18,75 dari 25 poin semester dan nilai asesmen 75,00 dari 100\. Contoh ini bukan nilai mahasiswa.

**Nilai asesmen pertama** *\[hasil pada skala 0 sampai 100\]*

**Kontribusi pada nilai semester** *\[jumlah kontribusi; jumlah bobot yang berlaku\]*

## **Catatan tanya jawab**

| Pertanyaan dan Sub CPMK | Ringkasan jawaban | Bukti atau tindak lanjut |
| :---- | :---- | :---- |
| \[Pertanyaan tentang pekerjaan/keputusan; kode\] | \[Jawaban inti mahasiswa\] | \[Artefak yang ditunjukkan; temuan\] |
| \[Pertanyaan lanjutan bila perlu\] | \[Ringkasan jawaban\] | \[Bukti; koreksi atau tindak lanjut\] |

**Catatan keputusan penilai** *\[kekuatan; bagian belum terbukti; alasan penyesuaian skor bila ada\]*

# **L Lembar penilaian individu — 3\. Ismail Abdul Fathan (233040070)**

Gandakan untuk setiap mahasiswa. Gunakan bobot yang sudah ditetapkan pada bagian J. Tulis alasan skor dengan merujuk artefak, hasil demo, atau jawaban mahasiswa.

**Mahasiswa dan kelompok** *Ismail Abdul Fathan; 233040070; Kelas E; Kelompok 01 (E-1)*

**Penilai tanggal dan versi demo** *\[nama penilai; tanggal; commit/tag\]*

| Sub CPMK | Bobot | Skor 0 sampai 4 | Kontribusi | Bukti dan alasan skor |
| :---- | :---- | :---- | :---- | :---- |
| 02.1 | 4 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 03.1 | 3 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 04.1 | 3 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 05.1 | 6 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 06.1 | 5 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 07.1 | 4 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| Jumlah | 25 |  | \[  \] | Bobot angka di atas masih salinan usulan RPS. |

Perhitungan: bagi skor tiap baris dengan 4, lalu kalikan bobotnya. Jumlah kontribusi adalah poin untuk nilai semester. Untuk nilai asesmen pada skala 100, bagi jumlah kontribusi dengan jumlah bobot, lalu kalikan 100\. Sesuaikan penyebut bila bobot berubah.

Contoh dengan usulan RPS: seluruh skor 3 menghasilkan kontribusi 18,75 dari 25 poin semester dan nilai asesmen 75,00 dari 100\. Contoh ini bukan nilai mahasiswa.

**Nilai asesmen pertama** *\[hasil pada skala 0 sampai 100\]*

**Kontribusi pada nilai semester** *\[jumlah kontribusi; jumlah bobot yang berlaku\]*

## **Catatan tanya jawab**

| Pertanyaan dan Sub CPMK | Ringkasan jawaban | Bukti atau tindak lanjut |
| :---- | :---- | :---- |
| \[Pertanyaan tentang pekerjaan/keputusan; kode\] | \[Jawaban inti mahasiswa\] | \[Artefak yang ditunjukkan; temuan\] |
| \[Pertanyaan lanjutan bila perlu\] | \[Ringkasan jawaban\] | \[Bukti; koreksi atau tindak lanjut\] |

**Catatan keputusan penilai** *\[kekuatan; bagian belum terbukti; alasan penyesuaian skor bila ada\]*

# **L Lembar penilaian individu — 4\. Muhammad Aidil Fikri (233040059)**

Gandakan untuk setiap mahasiswa. Gunakan bobot yang sudah ditetapkan pada bagian J. Tulis alasan skor dengan merujuk artefak, hasil demo, atau jawaban mahasiswa.

**Mahasiswa dan kelompok** *Muhammad Aidil Fikri; 233040059; Kelas E; Kelompok 01 (E-1)*

**Penilai tanggal dan versi demo** *\[nama penilai; tanggal; commit/tag\]*

| Sub CPMK | Bobot | Skor 0 sampai 4 | Kontribusi | Bukti dan alasan skor |
| :---- | :---- | :---- | :---- | :---- |
| 02.1 | 4 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 03.1 | 3 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 04.1 | 3 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 05.1 | 6 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 06.1 | 5 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 07.1 | 4 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| Jumlah | 25 |  | \[  \] | Bobot angka di atas masih salinan usulan RPS. |

Perhitungan: bagi skor tiap baris dengan 4, lalu kalikan bobotnya. Jumlah kontribusi adalah poin untuk nilai semester. Untuk nilai asesmen pada skala 100, bagi jumlah kontribusi dengan jumlah bobot, lalu kalikan 100\. Sesuaikan penyebut bila bobot berubah.

Contoh dengan usulan RPS: seluruh skor 3 menghasilkan kontribusi 18,75 dari 25 poin semester dan nilai asesmen 75,00 dari 100\. Contoh ini bukan nilai mahasiswa.

**Nilai asesmen pertama** *\[hasil pada skala 0 sampai 100\]*

**Kontribusi pada nilai semester** *\[jumlah kontribusi; jumlah bobot yang berlaku\]*

## **Catatan tanya jawab**

| Pertanyaan dan Sub CPMK | Ringkasan jawaban | Bukti atau tindak lanjut |
| :---- | :---- | :---- |
| \[Pertanyaan tentang pekerjaan/keputusan; kode\] | \[Jawaban inti mahasiswa\] | \[Artefak yang ditunjukkan; temuan\] |
| \[Pertanyaan lanjutan bila perlu\] | \[Ringkasan jawaban\] | \[Bukti; koreksi atau tindak lanjut\] |

**Catatan keputusan penilai** *\[kekuatan; bagian belum terbukti; alasan penyesuaian skor bila ada\]*

# **L Lembar penilaian individu — 5\. Candra Kirana (233040037)**

Gandakan untuk setiap mahasiswa. Gunakan bobot yang sudah ditetapkan pada bagian J. Tulis alasan skor dengan merujuk artefak, hasil demo, atau jawaban mahasiswa.

**Mahasiswa dan kelompok** *Candra Kirana; 233040037; Kelas E; Kelompok 01 (E-1)*

**Penilai tanggal dan versi demo** *\[nama penilai; tanggal; commit/tag\]*

| Sub CPMK | Bobot | Skor 0 sampai 4 | Kontribusi | Bukti dan alasan skor |
| :---- | :---- | :---- | :---- | :---- |
| 02.1 | 4 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 03.1 | 3 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 04.1 | 3 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 05.1 | 6 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 06.1 | 5 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| 07.1 | 4 | \[  \] | \[  \] | \[ID bukti; alasan\] |
| Jumlah | 25 |  | \[  \] | Bobot angka di atas masih salinan usulan RPS. |

Perhitungan: bagi skor tiap baris dengan 4, lalu kalikan bobotnya. Jumlah kontribusi adalah poin untuk nilai semester. Untuk nilai asesmen pada skala 100, bagi jumlah kontribusi dengan jumlah bobot, lalu kalikan 100\. Sesuaikan penyebut bila bobot berubah.

Contoh dengan usulan RPS: seluruh skor 3 menghasilkan kontribusi 18,75 dari 25 poin semester dan nilai asesmen 75,00 dari 100\. Contoh ini bukan nilai mahasiswa.

**Nilai asesmen pertama** *\[hasil pada skala 0 sampai 100\]*

**Kontribusi pada nilai semester** *\[jumlah kontribusi; jumlah bobot yang berlaku\]*

## **Catatan tanya jawab**

| Pertanyaan dan Sub CPMK | Ringkasan jawaban | Bukti atau tindak lanjut |
| :---- | :---- | :---- |
| \[Pertanyaan tentang pekerjaan/keputusan; kode\] | \[Jawaban inti mahasiswa\] | \[Artefak yang ditunjukkan; temuan\] |
| \[Pertanyaan lanjutan bila perlu\] | \[Ringkasan jawaban\] | \[Bukti; koreksi atau tindak lanjut\] |

**Catatan keputusan penilai** *\[kekuatan; bagian belum terbukti; alasan penyesuaian skor bila ada\]*

# **M Presensi keaktifan dan umpan balik**

01.1 mencatat kehadiran dari presensi resmi. 01.2 menilai keaktifan kelas dan LMS secara terpisah pada skala 0 sampai 2 per kanal. Keduanya masuk komponen proses sesuai RPS, bukan bobot asesmen pertama pada bagian L.

Untuk setiap kanal: 0 berarti tidak ada kontribusi relevan; 1 berarti pertanyaan, jawaban, atau pembaruan relevan; 2 berarti kontribusi itu disertai alasan/bukti atau tanggapan yang membantu perbaikan. Presensi dan konsekuensinya mengikuti aturan akademik yang berlaku.

| Mahasiswa | 01.1 Presensi | Kelas 0 sampai 2 | LMS 0 sampai 2 | Bukti 01.2 |
| :---- | :---- | :---- | :---- | :---- |
| Raden Indra Prawirajaya; 233040043 | \[Status resmi\] | \[  \] | \[  \] | \[Jawaban/tanggapan kelas; tautan refleksi LMS\] |
| Raihan Azzani Helmawan; 233040135 | \[Status resmi\] | \[  \] | \[  \] | \[Jawaban/tanggapan kelas; tautan refleksi LMS\] |
| Ismail Abdul Fathan; 233040070 | \[Status resmi\] | \[  \] | \[  \] | \[Jawaban/tanggapan kelas; tautan refleksi LMS\] |
| Muhammad Aidil Fikri; 233040059 | \[Status resmi\] | \[  \] | \[  \] | \[Jawaban/tanggapan kelas; tautan refleksi LMS\] |
| Candra Kirana; 233040037 | \[Status resmi\] | \[  \] | \[  \] | \[Jawaban/tanggapan kelas; tautan refleksi LMS\] |

## **Umpan balik kelompok dan rencana perbaikan**

**Hasil yang sudah terbukti** *\[fitur/keputusan/kerja tim yang memenuhi target; ID bukti\]*

**Perbaikan paling mendesak** *\[masalah yang menghalangi alur atau ketepatan data; dampaknya\]*

| Tindakan setelah asesmen | Pemilik dan target | Kriteria selesai dan cara memeriksa |
| :---- | :---- | :---- |
| \[ID revisi; pekerjaan minggu 9\] | \[Nama/kelompok; tanggal\] | \[Hasil yang harus terlihat; uji/review\] |
| \[Revisi berikutnya\] | \[Pemilik; target\] | \[Kriteria selesai\] |

**Refleksi LMS sesudah asesmen** *\[tautan refleksi mahasiswa; keputusan yang ditindaklanjuti; bukti perbaikan\]*

**Penilai dan tanggal finalisasi** *\[nama; tanggal; catatan yang perlu dikonfirmasi\]*