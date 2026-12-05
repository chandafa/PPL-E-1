# **backlog awal proyek**

Gunakan dokumen ini pada minggu 1–2 untuk mencatat pekerjaan yang berasal dari PRD atau SOP. Satu baris harus cukup jelas untuk diprioritaskan, ditugaskan, dan diperiksa hasilnya.

| Kelompok | Kelompok 1 \| Kelas E | Modul | Pencatatan e-Faktur dan pajak proyek. |
| :---- | :---- | :---- | :---- |
| **Proyek** | ERP PT Anaheim Nimbus Universal | **Tanggal dan versi** | 03 Oktober 2026  \|  v0.3 |

# **Tujuan dan batas modul**

**Masalah pengguna**  Pengguna berwenang(Admin,CEO,COO) membutuhkan pencatatan e-Faktur dan pajak proyek yang tertelusuri: faktur keluaran, NSFP, kode billing, NTPN, bukti pembayaran, rekap masa pajak per bulan, serta keterkaitan faktur keluaran dengan invoice proyek dari D-2.

**Hasil minimum**  Pencatatan dan pencarian faktur, relasi ke invoice, rekap per bulan, pencatatan pembayaran pajak (kode billing, NTPN, bukti pembayaran), ekspor laporan, dan API ringkasan pajak. Integrasi langsung ke DJP berada di luar hasil minimum sampai mitra mengkonfirmasi kebutuhannya.

**Di luar cakupan saat ini**  Integrasi langsung (host-to-host/API) ke sistem DJP. Berdasarkan konfirmasi yang ada, E-1 mencatat data e-Faktur/pajak dan menggunakan layanan F-1 serta D-2; E-1 tidak mengambil alih fungsi perhitungan komersial invoice milik D-2. E-1 tidak menerbitkan e-Faktur; e-Faktur dibuat di luar sistem dan E-1 hanya mencatat dari PDF-nya (Q-02). Perubahan nilai invoice dilakukan melalui D-2 (Q-05). Pencatatan Faktur Pajak Masukan/bukti potong tidak masuk backlog dan dikeluarkan dari cakupan modul E-1 untuk saat ini karena jawaban dari mitra belum terdapat kepastian pada Q-08, yang masih terbuka menunggu konfirmasi apakah faktur masukan memang tidak ada atau tidak diperlukan.

Tulis kebutuhan dengan kata kerja dan hasil yang bisa diamati. Baris pertama adalah contoh dan boleh dihapus. Gandakan baris sesuai kebutuhan.

| ID | Kebutuhan atau user story | Sumber | Prioritas | Kriteria selesai | Pemilik | Dependensi API | Status |
| :---- | :---- | :---- | :---- | :---- | :---- | :---- | :---- |
| BL-01 | Sebagai Admin, saya dapat memilih satu invoice dari D-2 dan mengunggah PDF e-Faktur agar data Faktur Pajak Keluaran tercatat serta terhubung ke invoice proyek. | Pembagian E-1; Jawaban Mitra Q-02, Q-04, Q-07, Q-17  | P0 | Hasil: Data e-Faktur (NSFP, nama barang/jasa, DPP, PPN, PPnBM, tanggal, dll.) terekstraksi dari PDF, tersimpan di database E-1, dan terhubung ke ID invoice D-2. Validasi: Invoice dari D-2 harus valid dan belum memiliki faktur aktif lain (1 invoice \= 1 faktur aktif). PDF e-Faktur wajib diekstraksi sesuai struktur standar. Jika ekstraksi gagal, sistem menampilkan pesan error. Sistem menolak nomor e-Faktur (NSFP) yang sudah terdaftar sebagai duplikat. Uji: Unggah Valid: Pilih invoice D-2 tanpa faktur aktif → Unggah PDF e-Faktur valid → Data terekstraksi tepat dan terhubung. Duplikat NSFP: Unggah PDF dengan NSFP yang sudah ada di sistem → Sistem menolak dan muncul pesan *error* duplikasi. Format Gagal: Unggah file PDF rusak/format tidak sesuai → Muncul pesan error ekstraksi gagal. | Tim E-1 (ditetapkan saat Sprint Planning) | D-2 (daftar invoice yang belum berfaktur; detail invoice: nilai, DPP, PPN, proyek, klien); F-1 (autentikasi dan izin)  | Belum mulai |
| BL-02 | Sebagai Admin, saya dapat menandai status faktur dan menautkan faktur pengganti ke faktur asalnya agar rekap tidak salah hitung.  | Jawaban Mitra Q-04, Q-07, Q-13  | P1 | Hasil: Status faktur (Normal, Pengganti, atau Dibatalkan) tercatat dan faktur pengganti terhubung secara histori ke faktur asal. Validasi: Sistem mendukung 3 status: *Normal*, *Pengganti*, dan *Dibatalkan*. Faktur pengganti wajib menunjuk/tertaut ke 1 faktur asal yang digantikannya. Saat faktur pengganti masuk, faktur asal berubah statusnya menjadi non-aktif/terganti. Uji: Taut Faktur Pengganti: Input faktur pengganti → Verifikasi faktur pengganti tertaut ke faktur asal. Status di UI: Buka pencarian & rekap → Pastikan label status (Normal/Pengganti/Dibatalkan) tampil dengan jelas. | Tim E-1 (ditetapkan saat Sprint Planning) | F-1  | Belum mulai |
| BL-03 | Sebagai Admin, saya dapat mengoreksi atau menghapus catatan e-Faktur dan melihat riwayatnya agar perubahan tetap dapat ditelusuri.  | Jawaban Mitra Q-05, Q-06, Q-07; SOP perubahan/traceability". Prioritas: P0 (dikerjakan setelah BL-03a).  | P0 | Hasil: Catatan riwayat log audit (*who, when, before-after*) dan status pembatalan tersimpan di halaman khusus riwayat. Validasi: Perubahan data tidak menimpa (*overwrite*) riwayat asli. Penghapusan/pembatalan tidak menghapus jejak log audit dari sistem. Koreksi nilai invoice dilakukan di modul D-2, E-1 hanya mencatat koreksi e-Faktur. Uji: Edit Data: Ubah data e-Faktur → Cek halaman riwayat → Log mencatat nama pengguna, waktu, dan nilai sebelum vs sesudah. Hapus/Batal: Lakukan pembatalan faktur → Faktur berubah status Dibatalkan dan tetap tercatat di log. | Tim E-1 (ditetapkan saat Sprint Planning) | F-1; D-2 (baca detail invoice beserta waktu perubahan terakhir; event perubahan/pembatalan bersifat opsional)  | Belum mulai |
| BL-04 | Sebagai pengguna berwenang(Admin,CEO,COO), saya dapat mencari dan memfilter faktur agar catatan tertentu mudah ditemukan. | Pembagian E-1; Jawaban Mitra Q-16 | P0 | Hasil: Tampilan daftar e-Faktur yang tersaring sesuai parameter pencarian/filter, atau pesan *empty state* jika tidak ditemukan. Validasi: Filter mendukung parameter: Nomor Faktur/NSFP, Nama/ID Proyek, Nama Klien, Periode Masa Pajak, dan Status Faktur. Hanya dapat diakses oleh peran berwenang (Admin, CEO, COO). Uji: Pencarian Kata Kunci: Masukkan NSFP atau Nama Proyek → Tampil data faktur yang sesuai. Filter Kombinasi: Pilih Periode "Januari 2026" \+ Status "Normal" → Hanya faktur normal bulan Januari yang muncul. Pencarian Kosong: Masukkan kata kunci acak → Tampil pesan "Data tidak ditemukan". | Tim E-1 (ditetapkan saat Sprint Planning) | F-1; D-2 untuk referensi invoice/proyek | Belum mulai |
| BL-05 | Sebagai pengguna berwenang(Admin,CEO,COO), saya dapat melihat rekap e-Faktur per masa pajak setiap bulan dan membuka detail faktur pada bulan tersebut. | Pembagian E-1; Jawaban Mitra Q-03, Q-09, Q-11, Q-12, Q-13, Q-14  | P0 | Hasil: Tampilan rekap bulanan yang mengelompokkan total DPP, PPN, dan daftar detail faktur per masa pajak. Validasi: Pengelompokan bulanan berjalan otomatis tanpa tahap persetujuan (*approval*). Faktur berstatus Dibatalkan dan Pengganti lama otomatis dikeluarkan dari penjumlahan total DPP/PPN. Terdapat tombol/navigasi langsung menuju pencatatan pembayaran pajak (BL-06). Uji: Cek Perhitungan: Buka rekap bulan X → Verifikasi total PPN sama dengan jumlah PPN dari faktur-faktur aktif. Eksklusi Faktur Batal/Pengganti: Batalkan satu faktur di bulan X → Total PPN rekap bulan X otomatis berkurang sebesar nilai faktur tersebut.  | Tim E-1 (ditetapkan saat Sprint Planning) | F-1 | Belum mulai |
| BL-06 | Sebagai Admin, saya dapat mencatat pembayaran dan pelaporan pajak dari rekap bulanan agar kode billing, NTPN, e-Billing, dan bukti pembayaran terdokumentasi. | Pembagian E-1; Jawaban Mitra Q-02, Q-09, Q-10 | P0 | Hasil: Catatan dokumen pembayaran pajak bulanan tersimpan (menyimpan jumlah setor, masa/tahun pajak, ID Billing, NTPN, PDF e-Billing, dan PDF bukti bayar). Validasi: Status pembayaran baru menjadi Terkonfirmasi jika kolom NTPN diisi dan PDF bukti bayar telah terunggah. Menampung pembayaran gabungan untuk beberapa proyek dalam satu masa pajak. Jika jumlah setor beda dengan total PPN rekap, sistem tetap menyimpan dan menampilkan selisihnya. Uji: Simpan Tanpa NTPN: Simpan pembayaran tanpa NTPN/bukti bayar → Status tersimpan sebagai *Draft* / Belum Konfirmasi. Konfirmasi Lengkap: Isi NTPN dan unggah PDF bukti bayar → Status berubah menjadi *Terkonfirmasi*. Cek Selisih: Input jumlah setor yang berbeda dari PPN rekap → Sistem menyimpan data dan menampilkan angka selisih secara jelas. .  | Tim E-1 (ditetapkan saat Sprint Planning) | F-1 | Belum mulai |
| BL-07 | Sebagai pengguna berwenang(Admin,CEO,COO), saya dapat mengekspor rekap pajak bulanan agar laporan dapat digunakan di luar sistem. | Pembagian E-1; Jawaban Mitra Q-13, Q-15, Q-17  | P0 | Hasil: File laporan berformat Excel (.xlsx) dan PDF (.pdf) yang siap diunduh. Validasi: Susunan kolom, isi data, dan nilai total agregat pada file hasil ekspor harus identik 100% dengan rekap yang ada di layar aplikasi. Ekspor hanya dapat dijalankan oleh pengguna berwenang (CEO, COO, Admin). Uji: Unduh File: Klik tombol "Ekspor Excel" dan "Ekspor PDF" pada rekap bulan terpilih → File berhasil terunduh. Integritas Data: Buka file terunduh → Bandingkan nilai PPN, DPP, dan daftar faktur dengan tampilan web UI → Seluruh data cocok.  | Tim E-1 (ditetapkan saat Sprint Planning) | F-1 | Belum mulai |
| BL-08 | Sebagai sistem ERP, E-1 menyediakan API ringkasan pajak agar ringkasan data pajak dapat digunakan oleh modul lain yang membutuhkan, termasuk E-2 sebagai konsumen hilir. | Pembagian E-1 dan E-2; target minimum E-1 | P0 | Hasil: Endpoints API (JSON) yang menyediakan data ringkasan pajak bulanan untuk dikonsumsi modul lain (E-2). Validasi: Aturan kalkulasi angka pada API harus konsisten dengan rekap bulanan di BL-05. Akses API dilindungi oleh autentikasi dan otorisasi F-1. Uji: Uji Otentikasi: Panggil API tanpa token F-1 valid → Mengembalikan *error 401 Unauthorized*. Uji Respons Data: Panggil API dengan token F-1 valid untuk periode bulan X → Data JSON yang keluar bernilai sama dengan rekap di UI.  | Tim E-1 (ditetapkan saat Sprint Planning) | F-1; output dikonsumsi E-2 | Belum mulai |
| BL-09 | Sebagai sistem ERP, E-1 membatasi akses fitur sesuai peran agar hanya pengguna berwenang yang dapat mengakses data pajak.  | Pembagian E-1; Jawaban Mitra Q-01, Q-03  | P0 | Hasil: Akses antarmuka dan API modul E-1 terlindungi sesuai dengan *role* pengguna. Validasi: Hanya peran CEO, COO, dan Admin yang memiliki hak akses ke modul E-1. Tidak ada pembatasan hak aksi antar ketiga peran berwenang ini (semua memiliki hak penuh). Peran di luar ketiga role tersebut ditolak oleh sistem. Uji: Akses Berwenang: Login sebagai Admin / CEO / COO → Dapat membuka seluruh fitur E-1. Akses Ditolak: Login sebagai role lain (misal PM / Developer) → Muncul pesan *Access Denied* (HTTP 403).  | Tim E-1 (ditetapkan saat Sprint Planning) | F-1 (autentikasi, peran, izin modul pajak)  | Belum mulai |
| BL-10 | Sebagai Admin, saya dapat mengatur pengingat jatuh tempo pembayaran pajak agar pembayaran masa pajak sebelumnya tidak terlewat. | Jawaban Mitra Q-09, Q-18  | P2 | Hasil: Pengaturan tanggal batas bayar tersimpan dan notifikasi pengingat terkirim sesuai jadwal. Validasi: Tanggal batas bayar dan jadwal pengingat dapat dikonfigurasi (*configurable*) oleh Admin per masa pajak, tidak di-hardcode. Notifikasi dikirimkan ke Admin melalui saluran pengingat (*in-app notification* / email). Uji: Atur Jadwal: Atur batas bayar tanggal 15 dan pengingat H-3 → Sistem menyimpan konfigurasi. Simulasi Notifikasi: Jalankan pemicu pengingat pada H-3 → Notifikasi pengingat pembayaran pajak masuk ke akun Admin.  | Tim E-1 (ditetapkan saat Sprint Planning) | F-1 (penerima pengingat)  | Belum mulai |

# **Kesepakatan prioritas dan tindak lanjut**

P0 \= wajib untuk alur inti; P1 \= penting setelah alur inti; P2 \= tambahan bila waktu cukup. Ubah prioritas melalui review sprint dan catat alasannya.

**Pertanyaan/keputusan terbuka** 

* **Q-01 (hak akses):** Mitra menjawab CEO, COO, dan Admin. Tim masih perlu memastikan apakah ketiga peran memiliki hak yang sama pada semua aksi (melihat, mencatat, mengubah, membatalkan, dan mengekspor).  
  * Sementara itu BL-09 memakai asumsi hak penuh yang sama untuk ketiga peran.  
  * BL-04 dan BL-07 mengikuti daftar peran yang sama.  
  * Jika mitra membedakan hak, kriteria akses pada baris-baris tersebut perlu disesuaikan.  
* **Q-08 (sumber faktur masukan):** Mitra menjawab "Skip". Tim masih perlu memastikan apakah faktur masukan memang tidak diperlukan karena memang tidak ada faktur masukan.  
  * Selama belum dijawab, Faktur Pajak Masukan/bukti potong tidak masuk backlog.  
  * Pencatatan bukti potong pada Q-02 mengikuti keputusan ini.  
  * Baris backlog baru dibuat hanya jika mitra memutuskan faktur masukan diperlukan.

**Keputusan acuan**  

* **Pencatatan e-Faktur (Q-02):** Admin memilih invoice dari D-2 dan mengunggah PDF e-Faktur. Sistem mengambil data dari PDF:  
  * kode dan nomor seri faktur pajak  
  * kode dan nama barang/jasa  
  * harga jual/penggantian/uang muka/termin  
  * potongan harga  
  * uang muka yang telah diterima  
  * DPP, PPN, dan PPnBM  
  * tanggal e-Faktur  
* **NSFP (Q-02):** NSFP dicatat dari PDF. E-1 tidak mengelola rentang atau alokasi NSFP.  
* **Pembayaran dan pelaporan (Q-02):** Dicatat dari halaman rekap bulanan dengan data jumlah setor, masa pajak, tahun pajak, ID billing, NTPN, serta unggahan PDF e-Bill dan bukti pembayaran.  
* **Approval (Q-03):** Tidak ada approval faktur sebelum rekap. Tersedia tombol untuk melihat detail e-Faktur per bulan.  
* **Relasi faktur dan invoice (Q-04, Q-07):** 1 invoice : 1 faktur aktif. Faktur pengganti/dibatalkan tersimpan sebagai riwayat.  
* **Perubahan (Q-05):** Admin dapat mengubah faktur maupun invoice, dengan data sebelumnya tetap tercatat.  
* **Penghapusan (Q-06):** e-Faktur dapat dihapus dan datanya tetap tersimpan di log.  
* **Status faktur (Q-07):** Normal, Pengganti, dan Dibatalkan, dengan halaman riwayat.  
* **Relasi billing dan NTPN (Q-09):**  
  * Satu kode billing dan NTPN dapat mencakup satu proyek atau gabungan beberapa proyek, sesuai bulan e-Faktur dibuat.  
  * Pembayaran e-Bill dilakukan di bulan berikutnya.  
  * Mitra menyarankan pengaturan pengingat (contoh: pajak Januari dibayar sebelum 15 Februari).  
* **Konfirmasi pembayaran (Q-10):** Pembayaran memerlukan NTPN dan bukti pembayaran.  
* **Koreksi setelah rekap (Q-11, Q-14):** Mengikuti rekap e-Faktur yang ada, dengan e-Bill DJP sebagai acuan.  
* **Periode rekap (Q-12):** Berdasarkan masa pajak bulanan.  
* **Format rekap (Q-13):** Faktur Dibatalkan dan faktur lama yang sudah diganti tidak dihitung pada rekap.  
* **Ekspor (Q-15):** Format Excel dan PDF.  
* **Pencarian (Q-16):** Berdasarkan nomor faktur, proyek, klien, periode, dan status.  
* **Contoh dokumen (Q-17):** Mitra akan menyediakan contoh dokumen pajak yang disamarkan.  
* **Perubahan aturan pajak (Q-18):** Perubahan kebijakan DJP diikuti mitra, sehingga aturan yang dapat berubah dibuat dapat dikonfigurasi.  
* **Batas integrasi:** Integrasi langsung ke DJP tetap di luar hasil minimum.

