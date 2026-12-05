# **Laporan demo alur lokal pertama — E-1**

Demo lokal 21 Oktober 2026 memperlihatkan alur faktur pajak keluaran dari PDF fiktif sampai pembayaran Terkonfirmasi. Bukti respons HTTP tersimpan pada berkas JSON yang dirujuk di bawah.

Alur dijalankan melalui REST API E-1. Login F-1 dan invoice D-2 memakai mock lokal; hasil aktual dan selisih terhadap OpenAPI Pertemuan 3 dicatat apa adanya.

# **Identitas dan tautan**

**Kelas dan kelompok:**  *E1*

**Nama modul dan anggota penyusun:**  *Pencatatan e-Faktur dan pajak proyek; Raden, Aidil, Candra, Ismail, Raihan.*

**Tanggal demo dan versi laporan:**  *2026-10-20 / v0.1*

**Repositori dan commit demo:**  *[https\://github.com/chandafa/PPL-E-1*](https://github.com/chandafa/PPL-E-1) *dan [https\://github.com/chandafa/PPL-E-1/commit/90e2a44187c652552d8738908a47635b4f23f0e0](https://github.com/chandafa/PPL-E-1/commit/90e2a44187c652552d8738908a47635b4f23f0e0)* 

**Panduan menjalankan aplikasi:**  *[https\://github.com/chandafa/PPL-E-1/blob/main/README.md*](https://github.com/chandafa/PPL-E-1/blob/main/README.md) 

**Lokasi bukti: [https\://drive.google.com/drive/folders/1AyRatg-6B\_ZEWBFgokQA1YLhJgXIQZZk?usp=sharing](https://drive.google.com/drive/folders/1AyRatg-6B_ZEWBFgokQA1YLhJgXIQZZk?usp=sharing)** 

# **Alur yang dipilih**

**Nama alur dan ID backlog:**  *Catat faktur keluaran dari PDF sampai pembayaran terkonfirmasi; BL-01, BL-05, BL-06 (FTR-KE01-01, 04, 05).*

**Aktor dan tujuan:**  *Admin E-1 menautkan PDF e-Faktur ke invoice D-2, memeriksa rekap November 2026, mencatat pembayaran Draft, lalu melengkapinya dengan NTPN dan bukti.*

**Pemicu dan kondisi awal:**  *PostgreSQL lokal aktif; database demo baru kosong dan dimigrasi; APP\_ENV=local, E1\_DEV\_LOGIN=true; fixture inv-demo-004 dan PDF contoh tersedia.*

**Hasil akhir yang terlihat:**  *Faktur NORMAL tercatat; rekap 2026-12 berisi beberapa faktur, dengan total PPN 19.800.000,00; pembayaran di lakukan di rekap 2026-11 berubah INCOMPLETE → CONFIRMED,*

**Batas demo:**  *Backend API nyata diuji lewat HTTP. Data Invoice dan Akun masih mock yang di buat oleh E-1 ; integrasi E-2 dan DJP tidak termasuk uji ini.*

# **Persiapan demo**

| Komponen | Isian kelompok |
| :---- | :---- |
| Cara menjalankan | Klik tombol catat e-faktur di halaman http\://127.0.0.1:8000/tax-invoices?page=1\&pageSize=20 Lalu akan di arahkan ke halaman Catat e-Faktur Keluaran di [http\://ppl-e-1.test/tax-invoices/create](http://ppl-e-1.test/tax-invoices/create) Di halaman tersebut baru pilih invoice nya dan upload PDF e-Faktur nya Dan klik simpan faktur jika sudah sesuai, maka akan di arahkan ke halaman detailnya yaitu [http\://ppl-e-1.test/tax-invoices/01a1597c-3d76-73df-861d-633eab1d4835](http://ppl-e-1.test/tax-invoices/01a1597c-3d76-73df-861d-633eab1d4835)  Setelah itu masuk ke halaman rekap masa pajak di [http\://ppl-e-1.test/tax-recaps/2026-10](http://ppl-e-1.test/tax-recaps/2026-10) maka klik tombol catat pembayaran Setelah di klik akan di arahkan ke halaman [http\://ppl-e-1.test/tax-recaps/2026-10/payments/create](http://ppl-e-1.test/tax-recaps/2026-10/payments/create) lalu mengisi NTPN dengan manual, lalu upload PDF e-Billing dan upload juga Bukti pembayaran (PDF) setelah semua di isi maka klik simpan pembayaran Maka akan kembali di arahkan ke halaman Rekap Masa Pajak untuk melihat data yang berhasil di catat |
| Data fiktif | AKN-0002/Admin; invoice mock inv-demo-004; efaktur-inv-demo-004.pdf, e-billing.pdf, bukti-pembayaran.pdf; taxPeriod 2026-11, 2026-12. |
| Lingkungan uji | PHP 8.4.24, Laravel 13, PostgreSQL 18, Node.js, port 8080; APP\_ENV=local, E1\_DEV\_LOGIN=true; e1\_pajak tidak diubah. |

# **Hasil demo alur berhasil**

Urutan berikut benar-benar dijalankan pada 21 Oktober 2026\. Nomor bukti menunjuk urutan entri steps di berkas JSON; nominal aktual mengikuti tampilan aplikasi lokal.

| No | Aksi dan masukan | Hasil yang diharapkan | Hasil yang terlihat dan bukti |
| :---- | :---- | :---- | :---- |
| 1 | POST simpan faktur keluaran (API-KE01-02); GET rekap 2026-11, 2026-12 (API-KE01-07). | HTTP 200; faktur NORMAL; invoiceCount=1; paymentStatus=NOT\_RECORDED. | HTTP 200; faktur NORMAL; count=1, totalPpn=13.200.000,00, NOT\_RECORDED. Bukti : [https\://drive.google.com/file/d/1bX\_lKVHZgoySUP10286UaOIJv0mj8EBY/view?usp=drive\_link](https://drive.google.com/file/d/1bX_lKVHZgoySUP10286UaOIJv0mj8EBY/view?usp=drive_link)  |
| 2 | POST pembayaran tanpa NTPN/bukti (API-KE01-08); PATCH NTPN+bukti (API-KE01-11); GET rekap. | HTTP 200; Draft/INCOMPLETE → CONFIRMED; status rekap CONFIRMED;. | HTTP 200; INCOMPLETE → CONFIRMED; rekap CONFIRMED dan selisih 0,00. Bukti : [https\://drive.google.com/file/d/1wGq21ZPts9MDdIM-z7OD4tAFvV5sZuUh/view?usp=drive\_link](https://drive.google.com/file/d/1wGq21ZPts9MDdIM-z7OD4tAFvV5sZuUh/view?usp=drive_link)  |

**Kesimpulan kasus berhasil:**  *Alur lokal berhasil sampai pembayaran CONFIRMED sesuai hasil demo. Pengujian masih memakai simulasi internal E-1; kesesuaian integrasi dan kontrak lintas kelompok belum diuji.*

# **Hasil demo alur gagal atau ditolak**

Kasus gagal dipilih dari aturan E-faktur: Dimana NSFP tidak boleh duplikat.

| Kondisi uji | Hasil yang diharapkan | Hasil yang terlihat dan bukti |
| :---- | :---- | :---- |
| Pada Draft dari langkah 1, POST /api/v1/tax-invoices/extractions, TNdakannya Periksa E-faktur | HTTP 409 DUPLICATE\_NSFP. | DUPLICATE\_NSFP: NSFP pada PDF sudah terdaftar; 409; Bukti : [https\://drive.google.com/file/d/1ZCDeky2w5hRdOHvw07o2-8gokoKKGjxi/view?usp=drive\_link](https://drive.google.com/file/d/1ZCDeky2w5hRdOHvw07o2-8gokoKKGjxi/view?usp=drive_link)  |

**Perilaku setelah gagal:**  *Akan menampilkan pesan Bahwa NSFP sudah terdaftar. Dan User bisa menggati PDF E-fakturnya*

# **Pemakaian API dan mock**

Dependensi yang direncanakan adalah F-1 dan D-2. Demo memakai simulasi internal E-1; belum memakai mock kelompok lain atau integrasi antaraplikasi. Operasi E-1 yang dirujuk: API-KE01-01, 02, 03, 07, 08, dan 11\.

| Produsen → konsumen | Operasi dan versi OpenAPI | Mode dan bukti kesesuaian |
| :---- | :---- | :---- |
| F-1 → E-1 | Rencana: token dan peran dari F-1. Mock F-1 belum diterima; kontrak integrasi belum direview bersama. POST /api/dev/f1/login merupakan fasilitas internal E-1. | Simulasi akun AKN-0002/Admin dibuat oleh E-1 untuk demo lokal. Belum memakai mock dari F-1 dan belum terintegrasi dengan F-1; kesesuaian kontrak F-1 belum diuji. |
| D-2 → E-1 | Rencana: referensi invoice dari D-2. inv-demo-004 adalah data fiktif internal E-1; mock D-2 belum diterima dan kontrak integrasi belum direview bersama. | Data invoice dan proyek dibuat oleh E-1 untuk demo lokal. Belum memakai mock dari D-2 dan belum terintegrasi dengan D-2; kesesuaian kontrak D-2 belum diuji. |

**Kasus ketika layanan tidak siap:**  *Belum diuji karena integrasi F-1 dan D-2 belum dilakukan. Setelah integrasi tersedia, uji kegagalan autentikasi atau layanan invoice dan pastikan tidak ada data faktur tersimpan parsial.*

**Bagian yang akan diganti API nyata:**  *Simulasi akun/token dan data invoice internal akan diganti dengan layanan F-1 dan D-2 setelah kontrak diterima dan direview bersama. Selanjutnya hubungkan API ringkasan E-1 ke E-2 dan ulangi uji alur berhasil serta gagal.*

# **Review silang kontrak produsen dan konsumen**

Review silang belum dilakukan dari kedua pihak: kontrak E-1 belum direview kelompok lain, dan E-1 belum mereview kontrak kelompok lain. Tabel berikut mencatat status dan rencana tindak lanjut, bukan hasil review atau persetujuan.

| Reviewer dan kontrak | Temuan atau keputusan | Tindak lanjut |
| :---- | :---- | :---- |
| F-1 dan D-2 → E-1; review oleh E-1 belum dilakukan | E-1 belum menerima mock untuk integrasi dan belum mereview kontrak F-1/D-2. Format token, field invoice, serta respons berhasil/gagal sudah disepakati bersama. | Tim E-1: minta kontrak dan mock F-1/D-2, review kebutuhan data dan akses, lalu catat temuan serta keputusan bersama pemilik API. |
| E-1 → E-2; review oleh kelompok konsumen belum dilakukan | Kontrak E-1 belum direview oleh kelompok lain, termasuk E-2 sebagai calon konsumen API ringkasan. Belum ada temuan atau persetujuan konsumen. | Tim E-1: ajukan OpenAPI dan contoh respons kepada E-2, lakukan review bersama, lalu catat temuan, revisi, dan versi yang disepakati. |

**Versi kontrak untuk asesmen tengah semester:**  *Acuan internal: kontrak P4 v0.3 dan OpenAPI P3 v0.1.0. Review silang dan kesepakatan versi lintas kelompok belum dilakukan; versi integrasi belum dibekukan bersama.*

**Perubahan setelah versi ini:**  *Belum ada perubahan berdasarkan review silang karena review belum dilakukan. Perubahan hasil koordinasi dan pengujian integrasi akan dicatat beserta alasan, pemilik, dan versi kontraknya.*

# **Temuan dan langkah lanjut**

| ID | Keterbatasan atau masalah yang terlihat | Perbaikan dan pemilik |
| :---- | :---- | :---- |
| T-01 | Mock dari F-1/D-2 belum di integrasikan antaraplikasi.  Demo masih memakai simulasi akun dan invoice buatan E-1. | Tim E-1 bersama F-1/D-2: koordinasikan kontrak dan mock, sepakati pemetaan data, lalu uji alur berhasil serta gagal sebelum integrasi dinyatakan selesai. |
| T-02 | Review silang belum dilakukan: kelompok lain belum mereview kontrak E-1, dan E-1 belum mereview kontrak kelompok lain. Belum ada kesepakatan versi integrasi. | Tim E-1 bersama F-1/D-2/E-2: lakukan review dua arah, catat temuan dan tindak lanjut, lalu sepakati versi kontrak sebelum pembekuan. |

# **Checklist sebelum dikumpulkan**

\[x\] Aplikasi dapat dijalankan dari instruksi README dan commit yang dicantumkan.

\[x\] Kasus berhasil dan gagal/ditolak mempunyai hasil aktual serta bukti yang dapat dibuka.

\[x\] Data demo fiktif dan dapat diulang; tidak ada data pribadi atau kredensial asli mitra.

\[ \] Mock mengikuti versi OpenAPI produsen untuk ID, field, status, dan bentuk kesalahan.

\[ \] Hasil review silang dan perubahan kontrak dicatat bersama pemilik tindak lanjut.

Pengumpulan: unggah dokumen ini pada LMS sesuai tenggat dosen, bersama tautan repositori dan bukti demo. 