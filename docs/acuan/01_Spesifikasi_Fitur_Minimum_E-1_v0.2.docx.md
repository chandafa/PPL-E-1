# **Spesifikasi fitur minimum**

Fitur yang wajib/utama untuk demo minggu 8 dan keterkaitannya dengan kebutuhan pengguna serta keputusan mitra.

**Kelompok dan kelas:** 01 / E

**Modul atau proyek:** Pencatatan e-Faktur dan pajak proyek

**Penyusun dan reviewer:** Raden / Aidil

**Tanggal dan versi:** 2026-10-09 / v0.2

Dokumen ini diisi berdasarkan Backlog Awal E-1 v0.2, Peta Aktor dan Proses E-1 v0.4, dan Skema Data Awal E-1 v0.1. Bagian yang belum diputuskan ditandai sebagai pertanyaan terbuka.

# **Tujuan dan batas modul**

**Masalah pengguna:** Pengguna berwenang (Admin, CEO, COO) membutuhkan pencatatan e-Faktur dan pajak proyek yang dapat ditelusuri: faktur keluaran, NSFP, kode billing, NTPN, bukti pembayaran, rekap masa pajak per bulan, serta keterkaitan faktur keluaran dengan invoice proyek dari D-2. Identitas dan hak akses pengguna memakai F-1.

**Alur minimum demo minggu 8:** Admin, CEO, atau COO masuk ke E-1 dengan identitas dan hak akses dari F-1. Pengguna berwenang (Admin, CEO, atau COO) memilih invoice dari D-2 dan mengunggah PDF e-Faktur, lalu sistem mengekstrak data dan menyimpan faktur yang tertaut ke invoice. Pengguna berwenang (Admin, CEO, atau COO) dapat mengoreksi, membatalkan, atau menautkan faktur pengganti dengan riwayat perubahan tersimpan. Pengguna berwenang melihat rekap per masa pajak bulanan, Pengguna berwenang (Admin, CEO, atau COO) mencatat pembayaran dan pelaporan pajak (jumlah setor, ID billing, NTPN, e-Billing, bukti pembayaran), dan rekap dapat diekspor ke Excel atau PDF. Pencarian faktur dan API ringkasan pajak untuk E-2 ditunda sampai alur inti selesai.

**Di luar cakupan:** Integrasi langsung (API/host-to-host) dari E-1 ke sistem DJP, yaitu E-1 terhubung ke DJP secara otomatis; saat ini data hanya dicatat dari PDF e-Faktur yang dibuat di luar sistem. Juga di luar cakupan: penerbitan e-Faktur; perhitungan komersial invoice (milik D-2); pengelolaan rentang/alokasi NSFP; pencatatan Faktur Pajak Masukan/bukti potong (menunggu kepastian Q-08); dan pengingat jatuh tempo pembayaran (BL-10, prioritas tambahan bila waktu cukup).

# **Daftar fitur minimum**

| ID fitur | Nama dan aktor | Sumber kebutuhan | Prioritas dan alasan |
| :---- | :---- | :---- | :---- |
| FTR-KE01-01 | Pencatatan dan unggah e-Faktur Keluaran; Admin, CEO, COO | BL-01; Peta Aktor dan Proses E-1 (Langkah 2–3) | Wajib; inti pencatatan faktur dan relasi 1 invoice : 1 faktur aktif dengan invoice D-2. |
| FTR-KE01-02 | Pencarian, filter, dan detail faktur; Admin, CEO, COO | BL-04; Peta Aktor dan Proses E-1 (Langkah 6\) | Wajib;  pencarian faktur termasuk hasil minimum yang wajib didemokan. |
| FTR-KE01-03 | Koreksi, pembatalan, dan riwayat faktur; Admin, CEO, COO | BL-02, BL-03; Peta Aktor dan Proses E-1 (Langkah 4–5) | Wajib; e-Faktur rentan revisi, sehingga status Pengganti/Dibatalkan dan jejak perubahan dibutuhkan agar rekap tidak salah hitung. |
| FTR-KE01-04 | Rekap pajak per masa pajak bulanan; Admin, CEO, COO | BL-05; Peta Aktor dan Proses E-1 (Langkah 7\) | Wajib; ringkasan pajak bulanan untuk pengawasan manajemen dan dasar pencatatan pembayaran. |
| FTR-KE01-05 | Pencatatan pembayaran dan pelaporan pajak; Admin, CEO, COO | BL-06; Peta Aktor dan Proses E-1 (Langkah 8\) | Wajib; kode billing, NTPN, e-Billing, dan bukti pembayaran adalah data inti pelacakan pembayaran pajak. |
| FTR-KE01-06 | Ekspor rekap pajak; Admin, CEO, COO | BL-07; Peta Aktor dan Proses E-1 (Langkah 9\) | Wajib; laporan harus dapat dipakai di luar sistem, dengan format Excel dan PDF. |
| FTR-KE01-07 | API ringkasan pajak; sistem ERP (konsumen hilir, termasuk E-2) | BL-08; Peta Aktor dan Proses E-1 (Langkah 10\) | Wajib; API ringkasan pajak disebut eksplisit sebagai hasil minimum. |

# **Hasil review kebutuhan**

**Keputusan dosen atau mitra:**  \[Keputusan, pemberi keputusan, dan tanggal\]

**Asumsi atau pertanyaan terbuka:** 

**Q-19 —** Hak akses per aksi (melihat, mencatat, mengubah, membatalkan, mengekspor) untuk Admin, CEO, dan COO. Dampak: matriks izin belum final; sementara ketiga peran memakai hak penuh yang sama (BL-09), dan kriteria akses BL-04, BL-07, BL-09 perlu disesuaikan jika mitra membedakan hak. Pemilik tindak lanjut: tim E-1.  
**Asumsi**: Semua role punya hak akses yang sama

**Q-20 —** Sumber dan kepastian faktur masukan. Dampak: selama belum dijawab, Faktur Pajak Masukan/bukti potong tidak masuk fitur, backlog, maupun entitas data; jika mitra memutuskan diperlukan, baris backlog, fitur, dan entitas baru dibuat. Pemilik tindak lanjut: tim E-1.

# **Rincian fitur — FTR-KE01-01**

**Kelompok**: 01 / E    **Modul**:  Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID dan nama fitur:** FTR-KE01-01 — Pencatatan dan unggah e-Faktur Keluaran

**Kebutuhan pengguna:** Sebagai Pengguna berwenang (Admin, CEO, dan COO), saya dapat memilih satu invoice dari D-2 dan mengunggah PDF e-Faktur agar data Faktur Pajak Keluaran tercatat serta terhubung ke invoice proyek.

**Pemilik dan reviewer:** Raden / Aidil

**Prasyarat dan hak akses:** Pengguna terautentikasi lewat F-1. Admin, CEO, dan COO memakai hak yang sama untuk sementara (BL-09); hak per aksi final menunggu Q-19. Invoice tersedia dari D-2 dan belum memiliki faktur aktif; PDF e-Faktur tersedia (dibuat di luar sistem).

## **Kriteria penerimaan**

| Kondisi awal | Tindakan pengguna | Hasil yang diharapkan |
| :---- | :---- | :---- |
| Invoice D-2 valid dan belum berfaktur aktif; PDF e-Faktur tersedia (valid) | Pengguna berwenang memilih invoice, mengunggah PDF, lalu menyimpan | Sistem mengekstrak NSFP, kode dan nama barang/jasa, nilai harga/penggantian/uang muka/termin, potongan, uang muka diterima, DPP, PPN, PPnBM, dan tanggal; faktur tersimpan dan tertaut ke invoice. |
| Invoice sudah memiliki faktur aktif atau invoice (tidak valid) | Pengguna berwenang mencoba menyimpan faktur keluaran | Sistem menolak penyimpanan dan menjelaskan konflik relasi 1 invoice : 1 faktur aktif; data lama tidak berubah. |
| PDF memuat NSFP yang sudah terdaftar di sistem (tidak valid) | Pengguna berwenang mengunggah PDF tersebut | Sistem menolak dan menampilkan pesan error duplikasi NSFP; data lama tidak berubah. |
| PDF rusak atau formatnya tidak sesuai struktur standar (tidak valid) | Pengguna berwenang mengunggah PDF tersebut | Muncul pesan error ekstraksi gagal; tidak dibuat catatan faktur parsial. |
| Hasil ekstraksi tidak sesuai isi PDF (tidak valid) | Pengguna berwenang mengoreksi data hasil ekstraksi lewat fitur koreksi (FTR-KE01-03) | Data hasil koreksi tersimpan dan riwayat nilai sebelum dan sesudah tercatat. |
| Pengguna berperan selain Admin, CEO, dan COO (mis. PM atau Developer) (akses tidak berwenang) | Masuk ke modul E-1 | Akses ditolak (HTTP 403); fitur dan data pajak tidak ditampilkan kepada pengguna. |

**UI dan data terkait:** UI-KE01-01, UI-KE01-02, ENT-KE01-01, ENT-KE01-02, ENT-KE01-05

**Dependensi:** F-1 (identitas, autentikasi, peran, dan izin); D-2 (daftar invoice yang belum berfaktur dan detail invoice: nilai, DPP, PPN, proyek, klien). Path/field integrasi invoice disepakati lewat kontrak API.

**Tugas sprint berikutnya:** Tugas: Backend: endpoint unggah, ekstraksi, dan simpan. Frontend: pemilih invoice, unggah, dan pratinjau. Pemilik: Raden. Reviewer: Aidil. Tenggat: mengikuti jadwal Pertemuan 3/Edlink. Kriteria selesai: tiga uji BL-01 lulus (unggah valid, duplikat NSFP, format gagal) dan akses ditolak untuk peran selain Admin, CEO, COO.

## **Checklist review dosen**

**\[ \]** Sumber dan batas fitur jelas, serta aktor memperoleh manfaat yang disebutkan.

**\[ \]** Alur berhasil dan penolakan memiliki kriteria yang dapat diuji.

**\[ \]** Pemilik tugas, referensi UI/data, dan dependensi tercatat.

# **Rincian fitur — FTR-KE01-02**

**Kelompok**: 01 / E    **Modul**:  Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID dan nama fitur:** FTR-KE01-02 — Pencarian, filter, dan detail faktur

**Kebutuhan pengguna:** Sebagai pengguna berwenang (Admin, CEO, COO), saya dapat mencari dan memfilter faktur agar catatan tertentu mudah ditemukan.

**Pemilik dan reviewer:** Candra / Ismail

**Prasyarat dan hak akses:**Pengguna terautentikasi lewat F-1 dengan peran Admin, CEO, atau COO; data faktur sudah ada. Filter yang didukung: nomor faktur/NSFP, nama/ID proyek, nama klien, periode masa pajak, dan status faktur.

## **Kriteria penerimaan**

| Kondisi awal | Tindakan pengguna | Hasil yang diharapkan |
| :---- | :---- | :---- |
| Data faktur tersedia (valid) | Pengguna Berwenang mencari atau memfilter dengan nomor faktur, proyek, klien, periode, atau status | Daftar hanya menampilkan data yang sesuai dan pengguna dapat membuka detail faktur beserta item-nya. |
| Ada faktur pada beberapa periode dan status (valid) | Pengguna Berwenang memilih periode “Januari 2026” dan status “Normal” | Hanya faktur Normal bulan Januari yang muncul. |
| Tidak ada data yang cocok (tidak valid) | Pengguna memasukkan kata kunci acak | Tampil pesan “Data tidak ditemukan”; filter dan data tidak berubah. |
| Pengguna berperan selain Admin, CEO, dan COO, sebelum memperoleh hasil pencarian (akses tidak berwenang) | Masuk ke modul E-1 | Akses ditolak (HTTP 403); data faktur tidak ditampilkan kepada pengguna. |

**UI dan data terkait:**  UI-KE01-01, UI-KE01-03;ENT-KE01-01,  ENT-KE01-02, ENT-KE01-05

**Dependensi:** F-1 (identitas, autentikasi, peran, dan izin); D-2 (referensi invoice, proyek, dan klien yang disepakati lewat kontrak API).

**Tugas sprint berikutnya:** Tugas: Backend: query dan filter. Frontend: daftar, filter, dan detail faktur. Pemilik: Candra. Reviewer: Ismail. Tenggat: mengikuti jadwal Pertemuan 3/Edlink. Kriteria selesai: tiga uji BL-04 lulus (kata kunci, filter kombinasi, pencarian kosong).

## **Checklist review dosen**

**\[ \]** Sumber dan batas fitur jelas, serta aktor memperoleh manfaat yang disebutkan.

**\[ \]** Alur berhasil dan penolakan memiliki kriteria yang dapat diuji.

**\[ \]** Pemilik tugas, referensi UI/data, dan dependensi tercatat.

# **Rincian fitur — FTR-KE01-03**

**Kelompok**: 01 / E    **Modul**:  Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID dan nama fitur:** FTR-KE01-03 — Koreksi, pembatalan, dan riwayat faktur

**Kebutuhan pengguna:** Sebagai Pengguna berwenang (Admin, CEO, dan COO), saya dapat menandai status faktur dan menautkan faktur pengganti ke faktur asalnya agar rekap tidak salah hitung. Sebagai Pengguna berwenang (Admin, CEO, dan COO), saya dapat mengoreksi atau menghapus catatan e-Faktur dan melihat riwayatnya agar perubahan tetap dapat ditelusuri.

**Pemilik dan reviewer:** Aidil / Raihan

**Prasyarat dan hak akses:** Faktur sudah tercatat; pengguna terautentikasi lewat F-1. Admin, CEO, dan COO memakai hak yang sama untuk sementara (BL-09); hak per aksi final menunggu Q-19. Status yang didukung: Normal, Pengganti, Dibatalkan. Perubahan nilai invoice dilakukan di D-2, bukan di modul pajak.

## **Kriteria penerimaan**

| Kondisi awal | Tindakan pengguna | Hasil yang diharapkan |
| :---- | :---- | :---- |
| Faktur ada dan perlu dikoreksi atau dibatalkan (valid) | Pengguna Berwenang mengubah data atau membatalkan faktur | Versi terbaru tersimpan atau status menjadi Dibatalkan; riwayat sebelumnya tetap tersedia dengan waktu, pengguna, aksi, dan nilai sebelum/sesudah. |
| Faktur dibatalkan atau dihapus secara operasional (valid) | Pengguna Berwenang membatalkan atau menghapus faktur | Catatan tidak hilang dari audit trail; status Dibatalkan dan jejaknya dapat dilihat, dan faktur tidak dihitung pada rekap. |
| Faktur asal sudah tercatat (valid) | Pengguna Berwenang menginput faktur pengganti dan menautkannya ke faktur asal | Faktur pengganti tertaut ke faktur asal; faktur asal menjadi non-aktif/terganti; label status Normal/Pengganti/Dibatalkan tampil jelas. |
| Faktur pengganti diinput tanpa menunjuk faktur asal (tidak valid) | Pengguna Berwenang menyimpan faktur pengganti | Sistem menolak karena faktur pengganti wajib tertaut ke 1 faktur asal; data lama tidak berubah. |
| Pengguna berperan selain Admin, CEO, dan COO (mis. PM atau Developer) (akses tidak berwenang) | Masuk ke modul E-1 | Akses ditolak (HTTP 403); fitur dan data pajak tidak ditampilkan kepada pengguna. |

**UI dan data terkait:** UI-KE01-03; ENT-KE01-01, ENT-KE01-05

**Dependensi:** F-1 (identitas, autentikasi, peran, dan izin); D-2 (membaca detail invoice beserta waktu perubahan terakhir; event perubahan/pembatalan bersifat opsional).

**Tugas sprint berikutnya:** Tugas: Backend: audit trail dan perubahan status. Frontend: tab riwayat. Pemilik: Aidil. Reviewer: Raihan. Tenggat: mengikuti jadwal Pertemuan 3/Edlink. Kriteria selesai: uji BL-02 (taut faktur pengganti, status di UI) dan uji BL-03 (edit data tercatat di riwayat, hapus/batal tetap tercatat di log) lulus; reviewer memastikan tidak ada riwayat yang tertimpa.

## **Checklist review dosen**

**\[ \]** Sumber dan batas fitur jelas, serta aktor memperoleh manfaat yang disebutkan.

**\[ \]** Alur berhasil dan penolakan memiliki kriteria yang dapat diuji.

**\[ \]** Pemilik tugas, referensi UI/data, dan dependensi tercatat.

# **Rincian fitur — FTR-KE01-04**

**Kelompok**: 01 / E    **Modul**:  Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID dan nama fitur:** FTR-KE01-04 — Rekap pajak per masa pajak bulanan

**Kebutuhan pengguna:** Sebagai pengguna berwenang (Admin, CEO, COO), saya dapat melihat rekap e-Faktur per masa pajak setiap bulan dan membuka detail faktur pada bulan tersebut.

**Pemilik dan reviewer:** Ismail / Raden

**Prasyarat dan hak akses:** Melakukan pembayaran dan pencatatan pajak, Pengguna terautentikasi lewat F-1 dengan peran Admin, CEO, atau COO; data faktur tersedia. Rekapan bulanan berjalan manual dengan approval.

## **Kriteria penerimaan**

| Kondisi awal | Tindakan pengguna | Hasil yang diharapkan |
| :---- | :---- | :---- |
| Periode dipilih dan ada faktur aktif pada bulan tersebut (valid) | Pengguna Berwenang  membuka rekap bulan tertentu | Sistem menampilkan total DPP, PPN, dan daftar detail faktur per masa pajak; total PPN sama dengan jumlah PPN faktur aktif; tersedia navigasi ke pencatatan pembayaran pajak; tidak ada tahap approval faktur. |
| Ada faktur pada bulan X yang akan dibatalkan (valid) | Pengguna Berwenang membatalkan satu faktur di bulan X lalu membuka rekap | Total PPN rekap bulan X berkurang otomatis sebesar nilai faktur tersebut; faktur Dibatalkan dan Pengganti lama tidak dijumlahkan, tetapi statusnya tetap terlihat. |
| Periode belum memiliki data (tidak valid) | Pengguna Berwenang membuka rekap | Sistem menampilkan rekap kosong tanpa membuat data fiktif. |
| Pengguna berperan selain Admin, CEO, dan COO (akses tidak berwenang) | Masuk ke modul E-1 | Akses ditolak (HTTP 403); rekap tidak ditampilkan kepada pengguna. |

**UI dan data terkait:** UI-KE01-04, UI-KE01-03; ENT-KE01-01, ENT-KE01-03, ENT-KE01-04

**Dependensi:** F-1 (identitas, autentikasi, peran, dan izin). Angka rekap harus konsisten dengan ekspor (FTR-KE01-06) dan API ringkasan (FTR-KE01-07).

**Tugas sprint berikutnya:** Tugas: Backend: agregasi per masa pajak. Frontend: kartu ringkasan dan detail faktur. Pemilik: Ismail. Reviewer: Raden. Tenggat: mengikuti jadwal Pertemuan 3/Edlink. Kriteria selesai: uji BL-05 lulus (cek perhitungan total PPN, eksklusi faktur Dibatalkan/Pengganti).

## **Checklist review dosen**

**\[ \]** Sumber dan batas fitur jelas, serta aktor memperoleh manfaat yang disebutkan.

**\[ \]** Alur berhasil dan penolakan memiliki kriteria yang dapat diuji.

**\[ \]** Pemilik tugas, referensi UI/data, dan dependensi tercatat.

# **Rincian fitur — FTR-KE01-05**

**Kelompok**: 01 / E    **Modul**:  Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID dan nama fitur:** FTR-KE01-05 — Pencatatan pembayaran dan pelaporan pajak

**Kebutuhan pengguna:** Sebagai Pengguna berwenang (Admin, CEO, dan COO), saya dapat mencatat pembayaran dan pelaporan pajak dari rekap bulanan agar kode billing, NTPN, e-Billing, dan bukti pembayaran terdokumentasi.

**Pemilik dan reviewer:** Raihan / Candra

**Prasyarat dan hak akses:** Klien sudah membayar baik, masa pajak sudah mau berakhir; pengguna terautentikasi lewat F-1. Admin, CEO, dan COO memakai hak yang sama untuk sementara (BL-09); hak per aksi final menunggu Q-01.

## **Kriteria penerimaan**

| Kondisi awal | Tindakan pengguna | Hasil yang diharapkan |
| :---- | :---- | :---- |
| Rekap bulan tersedia (valid) | Pengguna Berwenang mengisi jumlah setor, masa pajak, tahun pajak, ID/kode billing, NTPN, serta mengunggah PDF e-Billing dan bukti pembayaran | Catatan pembayaran tersimpan, terhubung ke masa pajak yang dipilih, dan berstatus Terkonfirmasi. |
| NTPN atau bukti pembayaran belum lengkap (tidak valid) | Pengguna Berwenang menyimpan | Data tersimpan sebagai Draft/Belum Konfirmasi dan tidak ditampilkan Terkonfirmasi sampai NTPN terisi dan bukti pembayaran terunggah. |
| Jumlah setor berbeda dari total PPN rekap (tidak valid) | Pengguna Berwenang menyimpan | Data tetap tersimpan dan angka selisih ditampilkan dengan jelas. |
| Satu pembayaran mencakup beberapa proyek pada bulan yang sama (valid) | Pengguna Berwenang menyimpan dari rekap periode | Catatan periode dapat mewakili gabungan proyek; detail proyek mengikuti data faktur pada masa pajak tersebut. |
| Pengguna berperan selain Admin, CEO, dan COO (mis. PM atau Developer) (akses tidak berwenang) | Masuk ke modul E-1 | Akses ditolak (HTTP 403); fitur dan data pajak tidak ditampilkan kepada pengguna. |

**UI dan data terkait:** UI-KE01-04, UI-KE01-05; ENT-KE01-03, ENT-KE01-04, ENT-KE01-05

**Dependensi:** F-1 (identitas, autentikasi, peran, dan izin). Tidak ada integrasi langsung ke DJP pada hasil minimum.

**Tugas sprint berikutnya:** Tugas: Backend: pembayaran dan lampiran. Frontend: form dan status kelengkapan. Pemilik: Raihan. Reviewer: Candra. Tenggat: mengikuti jadwal Pertemuan 3/Edlink. Kriteria selesai: tiga uji BL-06 lulus (simpan tanpa NTPN, konfirmasi lengkap, cek selisih).

## **Checklist review dosen**

**\[ \]** Sumber dan batas fitur jelas, serta aktor memperoleh manfaat yang disebutkan.

**\[ \]** Alur berhasil dan penolakan memiliki kriteria yang dapat diuji.

**\[ \]** Pemilik tugas, referensi UI/data, dan dependensi tercatat.

# **Rincian fitur — FTR-KE01-06**

**Kelompok**: 01 / E    **Modul**:  Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID dan nama fitur:** FTR-KE01-06 — Ekspor rekap pajak

**Kebutuhan pengguna:** Sebagai pengguna berwenang (Admin, CEO, COO), saya dapat mengekspor rekap pajak bulanan agar laporan dapat digunakan di luar sistem.

**Pemilik dan reviewer:** Aidil / Raden

**Prasyarat dan hak akses:** Periode rekap dipilih; pengguna terautentikasi lewat F-1 dengan peran Admin, CEO, atau COO.

## **Kriteria penerimaan**

| Kondisi awal | Tindakan pengguna | Hasil yang diharapkan |
| :---- | :---- | :---- |
| Rekap bulan terpilih tersedia (valid) | Pengguna Berwenang memilih format Excel atau PDF | File dihasilkan untuk periode yang sama; susunan kolom, isi, dan total identik dengan rekap di layar. |
| Format selain Excel atau PDF diminta (tidak valid) | Pengguna Berwenang meminta ekspor | Sistem menolak format yang tidak didukung; CSV tidak dijadikan format wajib. |
| Pengguna berperan selain Admin, CEO, dan COO (akses tidak berwenang) | Masuk ke modul E-1 atau menekan ekspor | Akses ditolak (HTTP 403); tidak ada file yang dihasilkan. |

**UI dan data terkait:** UI-KE01-04, UI-KE01-06; ENT-KE01-03, ENT-KE01-04

**Dependensi:** F-1 (identitas, autentikasi, peran, dan izin). Contoh dokumen pajak dari mitra masih ditunggu (Q-17).

**Tugas sprint berikutnya:** Tugas: Backend: generator XLSX dan PDF. Frontend: dialog pilihan format. Pemilik: Aidil. Reviewer: Raden. Tenggat: mengikuti jadwal Pertemuan 3/Edlink. Kriteria selesai: dua uji BL-07 lulus (unduh file, integritas data sama dengan UI).

## **Checklist review dosen**

**\[ \]** Sumber dan batas fitur jelas, serta aktor memperoleh manfaat yang disebutkan.

**\[ \]** Alur berhasil dan penolakan memiliki kriteria yang dapat diuji.

**\[ \]** Pemilik tugas, referensi UI/data, dan dependensi tercatat.

# **Rincian fitur — FTR-KE01-07**

**Kelompok**: 01 / E    **Modul**:  Pencatatan e-Faktur dan pajak proyek    **Versi**: v0.2

**ID dan nama fitur:** FTR-KE01-07 — API ringkasan pajak

**Kebutuhan pengguna:** Sebagai sistem ERP, E-1 menyediakan API ringkasan pajak agar ringkasan data pajak dapat digunakan oleh modul lain yang membutuhkan, termasuk E-2 sebagai konsumen hilir.

**Pemilik dan reviewer:** Candra / Raihan

**Prasyarat dan hak akses:** Sudah disepakatinya data-data yang menjadi ringkasan API, Token F-1 valid, Periode: Valid; Modul E-2

## **Kriteria penerimaan**

| Kondisi awal | Tindakan pengguna | Hasil yang diharapkan |
| :---- | :---- | :---- |
| Periode valid dan token F-1 memenuhi izin (valid) | Konsumen meminta ringkasan pajak | API mengembalikan JSON ringkasan yang bernilai sama dengan rekap di UI. |
| Parameter periode salah atau tidak tersedia (tidak valid) | Konsumen meminta ringkasan pajak | API mengembalikan respons kesalahan terstruktur atau data kosong sesuai kontrak; tidak mengarang angka. |
| Pemanggil tanpa token F-1 yang valid atau tanpa izin (akses tidak berwenang) | Konsumen memanggil API | API menolak dengan 401 (token tidak valid) atau 403 (tidak berwenang); data pajak tidak dikirim. |

**UI dan data terkait:** ENT-KE01-03, ENT-KE01-01, ENT-KE01-04

**Dependensi:** F-1 (identitas, autentikasi, peran, dan izin); konsumen hilir termasuk E-2 (bukan dependensi E-1).

**Tugas sprint berikutnya:** Tugas: Backend: kontrak dan endpoint ringkasan. Reviewer konsumen mengecek field pada Pertemuan 3/OpenAPI. Pemilik: Candra. Reviewer: Raihan. Tenggat: mengikuti jadwal Pertemuan 3/Edlink. Kriteria selesai: uji BL-08 lulus (401 tanpa token valid, respons sama dengan UI).

## **Checklist review dosen**

**\[ \]** Sumber dan batas fitur jelas, serta aktor memperoleh manfaat yang disebutkan.

**\[ \]** Alur berhasil dan penolakan memiliki kriteria yang dapat diuji.

**\[ \]** Pemilik tugas, referensi UI/data, dan dependensi tercatat.