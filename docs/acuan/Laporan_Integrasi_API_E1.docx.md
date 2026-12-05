# **Laporan integrasi API awal**

Tugas pertemuan 6 mata kuliah Proyek Perangkat Lunak

Laporkan penggunaan API nyata antarkelompok pada satu alur aplikasi, disertai satu kasus berhasil dan satu kegagalan yang ditangani. Sertakan bukti request dan respons, pemeriksaan akses, serta temuan yang perlu diperbaiki bersama pasangan integrasi.

# **Petunjuk pengisian**

Prioritas minggu 6: kelompok 3/4 memakai API 2; kelompok 7 memakai API 6; kelompok 8/11 memakai API 7; kelompok 12 memakai API 11\. Kelompok 1 mendampingi pemeriksaan identitas dan hak akses pada layanan awal.

Isi sesuai peran sebagai produsen, konsumen, atau penyedia identitas. Produsen mencantumkan konsumen yang mencoba API. Kelompok di luar prioritas mencatat progres proses utama dan status dependensinya. Tandai bagian yang belum terbukti serta rencana penyelesaiannya. Kelompok 15, bila ada, tetap mandiri tanpa syarat API.

Gunakan data fiktif. Samarkan token, kata sandi, dan rahasia pada bukti. Gandakan rincian integrasi dan kasus uji bila diperlukan; pertahankan path serta skema OpenAPI yang disepakati.

# **Identitas dan versi demo**

**Kelas kelompok dan modul** *E / 01 — E-1: Pencatatan e-Faktur dan pajak proyek.*

**Peran dan penyusun laporan** *Konsumen F-1/D-2; produsen agregat untuk E-2. Raden, Raihan, Ismail, Aidil, Candra.*

**Tanggal demo dan versi laporan** *2026-11-3; v0.3; integrasi aktif pada konfigurasi utama dan uji ulang.*

**Repositori dan versi aplikasi** *https\://github.com/chandafa/PPL-E-1; Branch : dev; Commit : 19334bc*

**Cara menjalankan dan lokasi bukti** *Jalankan composer integration; E-1 8087, F-1 4100, D-2 8026\. docs/integrasi/UJI\_KELOMPOK.md; bukti-http.json dan aktif-utama.json.*

# **Inventaris dependensi pada alur demo**

**Alur pengguna dan ID backlog** *Admin F-1: PDF, validasi invoice D-2, simpan, rekap dan pembayaran (BL-01/04/05/06/09; agregat BL-08). E-1 mencatat keluaran, tanpa penerbitan invoice/DJP atau faktur masukan.*

| Produsen dan konsumen | Endpoint dan mode | Status dan tindak lanjut |
| :---- | :---- | :---- |
| F-1 → E-1 | POST /auth/login; GET /accounts/{accountId}/role; Node demo HTTP 4100\. | Utama 8087: JWT/cek akun aktif. Masalah klaim/mutasi dilaporkan; kode F-1 tetap. |
| D-2 → E-1 | GET /api/v1/invoices/{invoiceId}; Laravel/database HTTP 8026\. | Utama 8087: invoice HTTP, proyek/404/persistensi sesuai; JWT/peran menjadi temuan D-2. |
| E-1 → E-2 | GET /api/v1/tax/summary; agregat proyek/periode. | E1-10 diuji langsung; aplikasi E-2 belum tersedia pada uji ini. |

# **Bukti satu integrasi nyata**

Diisi bersama pasangan integrasi. Tunjukkan pemanggilan dari aplikasi konsumen dan kecocokannya dengan respons atau log produsen. HTTP client dapat membantu pengujian ulang. Tandai belum tersedia bila bukti panggilan nyata belum diperoleh.

**Pasangan dan versi aplikasi** *E-1 memanggil F-1 0feb37a (Node/JWT/memori) dan D-2 b93fc4d (Laravel/DB) melalui HTTP.*

**Endpoint dan lingkungan** *Login: POST/api/auth/f1/login E-1 → POST /auth/login F-1; cek GET/accounts/{accountId}/role. Pratinjau/simpan →  D-2 GET /api/v1/invoices/{invoiceId}.*

**Kontrak yang dipakai** *E-1: https\://github.com/chandafa/PPL-E-1/blob/dev/openapi.yaml; F-1: https\://github.com/Izra29/PPL\_F1/blob/main/openapi/openapi.yaml; D-2: http\://github.com/eldyfg/PPL-D-2/blob/main/openapi.yaml; versi commit: E-1: b3713bc; F-1: 0feb37a; D-2: b93fc4d.*

**Data awal** *Seed yuril.salsabila/COO; inv-demo-sample → prj-demo-001. Invoice/PDF 2026-11-1, masa 2026-11; DPP Rp 100.000.000,00, PPN Rp 11.000.000,00, PPnBM jasa 0.00. PDF fiktif: e-billing-2026-11-001.pdf.*

**Penggantian mock** *.env utama: login/cek akun F-1, accountId/roleCode; D2\_DRIVER=http, E1\_DEV\_LOGIN=false. DB utama tetap; suite 8087; D-1 internal mock.*

# **Alur berhasil dari aplikasi konsumen**

| Tahap | Tindakan dan masukan | Hasil yang diharapkan | Hasil aktual dan bukti |
| :---- | :---- | :---- | :---- |
| login | COO login F-1 dari E-1.  memakai DB kosong; alamat kerja kelompok di backend port 8087\. | JWT F-1 sah; akun demo E-1 tidak digunakan. | Login browser 200; JWT F-1 dipakai. A-01 [https\://drive.google.com/file/d/1PCGNLm5se3PCG6z0XUe2rWI5WGif6xDz/view?usp=drive\_link](https://drive.google.com/file/d/1PCGNLm5se3PCG6z0XUe2rWI5WGif6xDz/view?usp=drive_link)  |
| Panggil | Periksa PDF → GET D-2 inv-demo-sample. | 200; masa 2026-11, PPN 11.000.000.00, PPnBM 0.00; belum simpan. | UI-01: 200; GET produsen berkorelasi, hash tetap. A-02[https\://drive.google.com/file/d/1V6ruDY7EHKqn2fuucktdJ\_-snZmLIf1T/view?usp=drive\_link](https://drive.google.com/file/d/1V6ruDY7EHKqn2fuucktdJ_-snZmLIf1T/view?usp=drive_link)  |
| Gunakan | Simpan, lihat detail/rekap; catat dan lengkapi pembayaran. | Invoice/proyek/aktor F-1 tersimpan; Draft → CONFIRMED. | UI-02: yuril.salsabila; projectId=prj-demo-001. A-03[https\://drive.google.com/file/d/1LcHOmWSgYuZOU-NloOsPhTjO2jgllrHr/view?usp=drive\_link](https://drive.google.com/file/d/1LcHOmWSgYuZOU-NloOsPhTjO2jgllrHr/view?usp=drive_link)  |

**Jejak panggilan di produsen** *Repo E-1 tidak mengubah logika awal. Berdasarkan riwayat dari F1 dan D2: requestId cocok UI-01/02; Untuk login dari F1 sudah bisa, namun data seluruh invoice dari D2 masih belum ada. Maka, E1 masih menggunakan API dummy.*

# **Kasus gagal yang ditangani**

**Skenario dan cara memicu** *UI-03: hentikan proses D-2 runtime; lalu Periksa PDF dari browser. A-06: hentikan F-1, panggil daftar E-1 dengan JWT sah. Gangguan sebelum tukan timeout setelah commit.*

| Hasil yang diharapkan | Hasil aktual pada aplikasi dan data | Bukti dan kesimpulan |
| :---- | :---- | :---- |
| 503 D2\_UNAVAILABLE/F1\_UNAVAILABLE; ulang setelah pulih. | Pesan gangguan; Simpan mati. Hash tabel/audit/berkas tetap; tanpa fallback tiruan. | UI-03/A-04 dan hash keadaan lulus. [https\://drive.google.com/file/d/12kxrSHS3pl6lZ\_KrZNECV\_vh6\_Z069jY/view?usp=drive\_link](https://drive.google.com/file/d/12kxrSHS3pl6lZ_KrZNECV_vh6_Z069jY/view?usp=drive_link)  |

**Pengulangan request bila relevan** *V-01: validasi simpan ulang invoice aktif → 409, hash tabel/audit/file tetap. Invoice hilang 404; NTPN ganda 409; lebih setor 400\.*

**Kesimpulan integrasi** *Integrasi aktif di E-1 utama 8087: login/otorisasi F-1 dan invoice HTTP D-2. Suite 42 request/57 pemeriksaan serta 18 pemeriksaan utama lulus.*

# **Pemeriksaan identitas dan hak akses**

Gunakan mekanisme yang disepakati dengan kelompok 1\. Periksa akses pada endpoint layanan, termasuk melalui request langsung. Sesuaikan pengujian dengan operasi dan hak objek; beri alasan bila suatu kasus tidak berlaku.

**Autentikasi dan peran** *JWT menggunakan algoritma HS256: dengan signature/expire wajib, accountId/roleCode; status/peran terkini dicek. Admin/CEO/COO sementara Q-19. Demo F-1 tanpa issuer/audience; pengecualian eksplisit pada lokal E-1 (F1-INT-01), bukan kesepakatan produksi.*

**Reviewer akses** *Internal E-1, 2026-11-03; sudah review F-1. Hak objek/per aksi masih Q-19; E-1 tidak mengirim X-User-Role untuk menaikkan hak.*

| Kondisi uji | Harapan menurut kontrak | Hasil aktual dan bukti |
| :---- | :---- | :---- |
| Identitas dan peran sah | JWT F-1 sah, akun aktif dan peran berwenang boleh memproses. | COO dari F-1: UI-01/02. A-05 [https\://drive.google.com/file/d/1-6RFlobhRjyQe3ew2PvlDVT7YoskyQDO/view?usp=drive\_link](https://drive.google.com/file/d/1-6RFlobhRjyQe3ew2PvlDVT7YoskyQDO/view?usp=drive_link)  |
| Identitas tidak sah | Tanpa token, signature rusak, atau expired ditolak 401 atau bisa disebut email atau password nya salah. | A-06: 401; data/audit/berkas tidak ditulis.  [https\://drive.google.com/file/d/1mMy2j2ZozhSYkn0KQBrMYFtxmhZPrf57/view?usp=drive\_link](https://drive.google.com/file/d/1mMy2j2ZozhSYkn0KQBrMYFtxmhZPrf57/view?usp=drive_link) |
| Izin tidak cukup | EMPLOYEE dan akun nonaktif ditolak; status/peran terkini dari F-1. | A-07: 403 pada E-1. [https\://drive.google.com/file/d/1Nu8TnNB9uWMbHx7ZmfdJEyKqF\_R2f4qQ/view?usp=drive\_link](https://drive.google.com/file/d/1Nu8TnNB9uWMbHx7ZmfdJEyKqF_R2f4qQ/view?usp=drive_link)  |

# **Kesesuaian implementasi dengan kontrak**

Isi hasil pemeriksaan sebagai sesuai, belum sesuai, atau belum diuji. Sertakan contoh field/request yang memperlihatkan hasilnya.

| Bagian | Hasil pemeriksaan | Bukti atau revisi yang diperlukan |
| :---- | :---- | :---- |
| ID dan referensi | List daftar Invoice/proyek D-2 belum ada dan aktor UUID F-1 sesuai. | inv-demo-sample → prj-demo-001; aktor dari accountId. A-08-F1 [https\://drive.google.com/file/d/1DRx1pQOcSsyt-rFEJs3-M91Zbex-O6Et/view?usp=drive\_link](https://drive.google.com/file/d/1DRx1pQOcSsyt-rFEJs3-M91Zbex-O6Et/view?usp=drive_link) A-08-D2 [https\://drive.google.com/file/d/15vyPrU3sxqGoWeUJXUURdUKOYO1P4l7E/view?usp=drive\_link](https://drive.google.com/file/d/15vyPrU3sxqGoWeUJXUURdUKOYO1P4l7E/view?usp=drive_link)  |
| Skema respons | 21 JSON sesuai OpenAPI 0.2.1; 11 operasi termasuk ekspor dicakup. | validasi-kontrak.json; [https\://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drive\_link](https://drive.google.com/file/d/1RgXyHEp8aJhGPixuRVPDjQ1eYiaqoJKq/view?usp=drive_link)  |
| Waktu dan status | Invoice dari D-2 belum ada, sehingga statusnya tidak berstatus CONFIRMED dan saat ini masih menggunakan data invoice dummy dari E-1. | input/manifest.json, E1-08/11; [https\://drive.google.com/file/d/1iahPiGRxKukjuI4pA1pEX4E\_q\_dmSs9G/view?usp=drive\_link](https://drive.google.com/file/d/1iahPiGRxKukjuI4pA1pEX4E_q_dmSs9G/view?usp=drive_link) . |
| Respons kesalahan | E-1: 400/401/403/404/409, 502/503 dependensi; tanpa rahasia. | bukti-http.json;  [https\://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drive\_link](https://drive.google.com/file/d/1K7wQbyKmLRwpRmXwyLFTPa3I8LNk5l4c/view?usp=drive_link)  |

**Perubahan kontrak** *E-1 0.2.0 → 0.2.1: tambah 502/503 pemeriksaan F-1; tetap 11 operasi dan field aktor E-1, dipetakan dari accountId. Kontrak upstream dan Pertemuan 1–5 tetap; belum persetujuan pasangan.*

# **Review pasangan dan masalah integrasi**

**Pelaksana dan tanggal review** *Pemeriksaan internal E-1 pada 3 November 2026\. Belum ada review dua arah/konfirmasi perbaikan F-1 atau D-2. P5 mencatat kebutuhan E-2 sudah dikonfirmasi; request aplikasi E-2 dan reviewer bertanggal belum dilampirkan, sehingga konsumsi nyata E-2 belum diklaim.*

| ID dan gejala | Cara mengulang dan dampak | Pemilik perbaikan dan status |
| :---- | :---- | :---- |
| F1-INT-01: iss/aud belum ada | Login demo menghasilkan JWT tanpa kedua klaim; profil verifikasi ketat menolak. | F-1: sepakati klaim/kunci. Profil lokal eksplisit; produksi belum disetujui. |
| F1-INT-02: mutasi akun tanpa token | F1-GAP-01/02: POST akun 201, PUT 200 tanpa Bearer; sumber hak akses belum terlindungi. | F-1: terbuka; E-1 tidak mengubah kode upstream. |
| D2-INT-01: JWT/peran simulasi | D2-04/05/06: token acak/expired/EMPLOYEE → 200; harapan 401/403. | D-2 belum memiliki invoice dan saat ini masih menggunakan data invoice dummy dari E-1; D-2/F-1 terbuka, minta verifikasi dan kesepakatan peran baca. |
| D2-REQ-01/02: D-2 belum memiliki invoice | GET daftar invoice mengembalikan 405; D-2 belum memiliki invoice dan saat ini masih menggunakan data invoice dummy dari E-1. | D-2/E-1: koordinasi kebutuhan; E-1 menerima ID manual dan null yang sah. |
| E1-FIX: konfigurasi, schema, adapter | Utama masih mock; empat migrasi tertinggal. Adapter dan integritas ikut diperbaiki. | E-1: .env HTTP aktif, migrasi tanpa reset; 219 tes lulus, utama 8087 siap diuji. |
| E2-REVIEW: bukti pemakaian | Agregat diuji langsung; belum request aplikasi E-2 atau reviewer pasangan. | E-1/E-2: lengkapi menuju P7. Target usulan, belum persetujuan tim lain. |

**Keputusan dan uji ulang** *E-1: adapter diperbaiki, .env utama diaktifkan, empat migrasi tertinggal diterapkan tanpa mengubah data lama. composer integration menjalankan ketiga layanan; restart mempertahankan invoice D-2. Temuan upstream hanya dilaporkan; belum keputusan pasangan.*

# **Kontribusi anggota**

| Anggota | Tugas yang diselesaikan | Bukti kerja dan pengujian |
| :---- | :---- | :---- |
| Raden | Billing, dokumentasi, seed (bukti kerja terdahulu). | Commit 473ff49,3c4961e, f729b7b, 495c372, 67e08b6, 3a3be05, 4eb63bd, 8a6e118  |
| Raihan | NTPN, selisih bayar−PPN dan UI rekap. | Commit c3e9cfc, 240168f, 059c74f. P6 E1-07/08/11 menguji bagian terkait validasi duplikasi NTPN, validasi selisih setor \- PPN, refactor ui rekap masa pajak. |
| Ismail | Integrasi sumber D-2 dan penggabungan kode. | Commit fa49be, 5eeb737. |
| Aidil | UI/tes serta riwayat perubahan pembayaran. | Commit 5ea60ae, ea57e08, f0cca00. P6 regresi dan audit logic pembayaran.  |
| Candra | API pembayaran, fondasi dan penggabungan D-2. | Commit 2fdb76f, e64e30f, 1e5cca0, d1cc9d4, 90e2a44 |

# **Pekerjaan menuju pertemuan 7**

**Prioritas berikutnya** *Usulan menuju P7: F-1 melindungi mutasi akun dan menyepakati iss/aud/kunci; D-2 memverifikasi JWT serta hak baca E-1. dan juga meminta D-2 untuk membuat api untuk daftar list semau inovice. E-1 mengulang kasus temuan setelah versi upstream baru, meminta review pasangan dan bukti konsumsi E-2.*

# **Checklist sebelum pengumpulan**

\[x\] Repo, commit demo, kontrak, dan seed data memungkinkan pasangan mengulang uji.

\[x\] Bukti API nyata menghubungkan request aplikasi dengan respons/log produsen.

\[x\] Kasus berhasil dan gagal memuat hasil aktual serta keadaan data setelah uji.

\[x\] Hasil akses token/peran, review kontrak, dan status dependensi dicatat jujur.

\[x\] Masalah mempunyai pemilik; kontribusi anggota dan bukti tanpa rahasia tersedia.

# **Pengumpulan**

Simpan sebagai Laporan\_Integrasi\_API\_\[Kelas\]\[NoKelompok\].docx, contoh Laporan\_Integrasi\_API\_F3.docx. Unggah pada LMS sesuai tenggat dosen. Sertakan tautan repo, OpenAPI, serta bukti request/response dan hasil aplikasi. Collection atau log dapat dilampirkan; video demo bersifat tambahan.