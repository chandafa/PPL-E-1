# Setup integrasi E-1, F-1, dan D-2

Jalankan semua perintah dari folder `PPL-E-1`. Setup dan menjalankan layanan menggunakan dua perintah terpisah.

## Prasyarat

Pasang PHP dan ekstensi sesuai `composer.json`, Composer, Git, PostgreSQL, serta Node.js/npm melalui nvm. Linux memerlukan Bash, `setsid`/`nohup` dan PHP `posix`. Windows memakai PowerShell dan nvm-windows; aktifkan versi Node melalui nvm sebelum setup. Ikuti `.nvmrc` bila tersedia.

Pasang dependensi E-1 dengan `composer install`. Untuk build antarmuka, gunakan Node melalui nvm lalu `npm ci` dan `npm run build`. Persiapkan database utama E-1 dan `.env`:

```dotenv
APP_ENV=local
APP_URL=http://127.0.0.1:8087
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=e1_pajak
DB_USERNAME=postgres
DB_PASSWORD="password_postgresql_lokal"
```

Salin `.env.example` hanya jika `.env` belum ada, sesuaikan koneksi, lalu jalankan `php artisan key:generate` sekali. Akun PostgreSQL harus memiliki izin CREATE DATABASE. Jangan menyalin `.env`, `.env.integration`, atau direktori runtime dari laptop lain.

## Setup

```bash
composer integration
```

Perintah ini:

1. Clone branch `main` F-1 ke `storage/app/private/integration/repos/F1` dan branch `Production` D-2 ke `storage/app/private/integration/repos/D2`, jika belum ada. Clone baru maupun checkout terkelola yang sudah ada otomatis menarik commit terbaru (`git pull --ff-only`).
2. Pasang dependensi F-1/D-2 sesuai lockfile.
3. Siapkan profil lokal dan database D-2 terpisah; database utama E-1 tetap dari `.env`.
4. Migrasi E-1/D-2 tanpa reset, seed referensi contoh E-1 dan seed resmi D-2. F-1 menggunakan seed JSON saat server dimulai.
5. Simpan status setup dan selesai tanpa menyalakan layanan.

Checkout terkelola harus berada pada branch target (`main` untuk F-1, `Production` untuk D-2); SHA hanya dicatat sebagai informasi versi yang digunakan. Checkout lama dengan detached HEAD atau branch lain ditolak tanpa diubah. Pindahkan checkout lama secara manual atau tentukan `F1_PATH` dan `D2_PATH` secara eksplisit untuk memakai checkout sendiri. Lokasi override disimpan, sehingga tidak perlu ditentukan lagi saat `run`.

Setup dan `run` memeriksa data seed setiap kali. Baris yang hilang dipulihkan meskipun penanda setup masih ada, sedangkan nilai dan status baris lama dipertahankan dalam transaksi. Konflik seed E-1 menampilkan tabel/ID terkait dan membatalkan transaksi. Periksa data konflik; jangan menghapus database untuk melewati kesalahan tersebut.

## Jalankan dan hentikan layanan

```bash
composer integration run
```

| Layanan | Alamat |
|---|---|
| E-1 / login | http://127.0.0.1:8087/login |
| Swagger E-1 | http://127.0.0.1:8087/docs |
| F-1 | http://127.0.0.1:4100 |
| D-2 | http://127.0.0.1:8026 |

Login fiktif F-1: **super.admin** / **Password123!**. Daftar invoice HTTP dibaca dari `GET /api/v1/invoices` D-2 dan detail/nilai komersial dilengkapi melalui `GET /api/v1/invoices/{invoiceId}`. E-1 tidak menyimpan invoice mock lokal pada mode HTTP. Invoice D-2 tampil pada halaman Invoice D-2 dan pilihan pada form Catat e-Faktur.

`run` memeriksa migrasi dan memulihkan baris seed yang hilang sebelum menyalakan layanan dari setup yang lengkap. Setelah layanan siap, `TaxInvoiceSeeder` membuat faktur demo untuk invoice sumber yang belum mempunyai faktur. PDF, item, audit, dan rekap dibuat melalui layanan E-1; pembayaran tetap dicatat manual. Perintah ini tidak melakukan clone, instalasi, atau reset database. Pemanggilan ulang mempertahankan proses sehat dan menyalakan layanan yang berhenti. Untuk berhenti atau restart:

```bash
composer integration:stop
composer integration run
```

Database dan faktur yang sudah ada dipertahankan; faktur yang dibatalkan tidak dibuat ulang oleh seeder. Faktur demo tampil pada halaman Faktur Pajak. Form Catat e-Faktur hanya menawarkan invoice yang belum memiliki faktur aktif, sehingga invoice yang baru di-seed tidak lagi muncul di pilihan tersebut. F-1 memuat ulang seed JSON setiap prosesnya dimulai ulang. Sebelum mengulang setup atau mengganti mode, hentikan layanan terlebih dahulu.

## Jika F-1 dan D-2 Sudah Berjalan Sendiri (Mis. di Laptop E-2)

Jika F-1 (`4100`) dan D-2 (`8026`) sudah menyala dari proses lain di laptop Anda, **tidak perlu** menjalankan `composer integration` agar tidak bentrok port maupun folder:

1. Salin `.env.example` ke `.env`, lalu isi `DB_*`, `F1_BASE_URL`, `D2_BASE_URL`, dan samakan `F1_JWT_SECRET` dengan `JWT_SECRET` milik F-1 yang berjalan (isi `E1_SUMMARY_EXTRA_ROLES` bila memakai peran di luar `Admin,CEO,COO`).
2. Jalankan `php artisan key:generate` dan `php artisan migrate --force`.
3. Jalankan server E-1 di port terpisah (`127.0.0.1:8080`):
   ```bash
   composer serve
   ```

## Pemulihan

| Pesan/kondisi | Tindakan |
|---|---|
| Setup belum lengkap / konfigurasi berubah | Hentikan layanan, lalu ulang `composer integration`. |
| Port terpakai | Gunakan `composer integration:stop` untuk proses runtime ini; tangani sendiri proses lain. |
| Clone/dependensi gagal | Periksa koneksi dan prasyarat, lalu ulang setup. |
| Tahap database gagal | Periksa log privat `storage/logs/integration-setup.log` pada E-1, konfigurasi PostgreSQL, dan izin CREATE DATABASE. |
| Checkout bukan branch main | Pindahkan checkout lama atau gunakan override path secara eksplisit. |
| Konflik seed | Periksa tabel/ID yang disebutkan; data lama tidak ditimpa. |

Alias Artisan tersedia: `php artisan integration`, `php artisan integration run`, dan `php artisan integration:stop`. Konfigurasi privat tersimpan di `storage/app/private/integration`; jangan ikut memasukkannya ke Git atau bukti pengujian.
