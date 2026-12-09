# E-1 — Pencatatan e-Faktur dan Pajak Proyek

<p align="center">
  <img src="docs/assets/thumbnail.svg" alt="E-1 Pajak Proyek" width="100%">
</p>

Aplikasi web dan REST API untuk mencatat PDF e-Faktur keluaran, menghubungkannya dengan invoice proyek, serta mendokumentasikan rekap dan pembayaran pajak.

**Capstone Proyek Perangkat Lunak · Kelas E · Kelompok 1**

ERP PT Anaheim Nimbus Universal · Laravel 13 · Blade · Tailwind CSS · PostgreSQL

## Kebutuhan sebelum instalasi

| Perangkat | Versi yang digunakan | Kegunaan |
|---|---|---|
| **PHP** | 8.4 atau 8.5 | Menjalankan Laravel (`bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `gd`, `mbstring`, `openssl`, `pdo`, `pdo_pgsql`, `session`, `tokenizer`, `xml`, `xmlreader`, `xmlwriter`, `zip`) |
| **Composer** | 2.x | Memasang dependensi PHP proyek |
| **Node.js dan npm** | Disarankan **24 LTS** (atau >= 22.12) melalui **nvm** / **nvm-windows** | Membangun aset frontend (CSS/JS) |
| **PostgreSQL** | 16 atau lebih baru (lokal atau via `podman compose`) | Basis data utama E-1 (dan DB integrasi D-2 khusus untuk `composer integration`) |
| **Git** | Versi stabil | Mengambil kode proyek dan dependensi integrasi |

## Instalasi proyek

Semua perintah dijalankan dari folder **PPL-E-1**.

### 1. Ambil kode proyek

```bash
git clone https://github.com/chandafa/PPL-E-1.git
cd PPL-E-1
```

### 2. Pasang dependensi dan build tampilan

```bash
composer install
```

Aktifkan Node melalui `nvm` (atau `nvm-windows`), lalu jalankan:

```bash
npm ci
npm run build
```

### 3. Siapkan konfigurasi `.env` dan database

Salin `.env.example` menjadi `.env`, lalu sesuaikan koneksi database dan aplikasi:

```dotenv
APP_NAME="E-1 Pajak Proyek"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8087

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=e1_pajak
DB_USERNAME=postgres
DB_PASSWORD="ganti_dengan_password_lokal_anda"
```

> Jika memakai PostgreSQL container lewat Podman (`compose.yaml`), gunakan `DB_PORT=15439`, jalankan `podman compose up -d`, dan pastikan database `e1_pajak` sudah siap. Untuk anggota E-1 yang memakai `composer integration`, akun PostgreSQL juga memerlukan hak `CREATE DATABASE`.

Jika `APP_KEY` pada `.env` masih kosong, jalankan:

```bash
php artisan key:generate
```

---

### 4. Jalankan aplikasi (Anggota E-1 vs Kelompok Lain)

Perlakuan instalasi dibedakan antara **anggota kelompok E-1** dan **kelompok lain** agar tidak terjadi bentrok layanan maupun folder di laptop masing-masing:

| Kondisi Pengguna | Perlu `composer integration`? | Cara Menjalankan | Port & Layanan |
|---|---|---|---|
| **Anggota Kelompok E-1** | **Ya (wajib)** | `composer integration` lalu `composer integration run` | F-1 (`4100`), D-2 (`8026`), dan E-1 (`8087`) dijalankan otomatis bersama |
| **Kelompok Lain (selain E-1, mis. E-2)** | **Tidak perlu** | Setup normal (`php artisan migrate --force` lalu `composer serve`) | Hanya E-1 (`8080`), terhubung ke F-1 (`4100`) dan D-2 (`8026`) yang sudah berjalan di laptop Anda |

#### A. Untuk Anggota Kelompok E-1

Anggota kelompok E-1 **harus** menjalankan `composer integration` agar repo **F-1** (branch `main`) dan **D-2** (branch `Production`) otomatis di-clone ke folder terisolasi `storage/app/private/integration/repos/`, disiapkan database D-2, dimigrasi, di-seed, lalu dijalankan sekaligus:

```bash
# 1. Setup / perbarui checkout F-1 & D-2, dependensi, migrasi, dan seed
composer integration

# 2. Jalankan layanan F-1 (4100), D-2 (8026), dan E-1 (8087)
composer integration run
```

- Login aplikasi: **http://127.0.0.1:8087/login** (akun demo F-1: `super.admin` / `Password123!`)
- Swagger UI: **http://127.0.0.1:8087/docs** · OpenAPI: **http://127.0.0.1:8087/docs/openapi.yaml**
- Hentikan semua layanan integrasi:
  ```bash
  composer integration:stop
  ```

#### B. Untuk Kelompok Lain (Selain E-1, misalnya E-2)

Jika Anda dari kelompok lain yang hanya men-clone repo E-1 (dan sudah memiliki layanan **F-1** di port `4100` serta **D-2** di port `8026` yang berjalan sendiri), **jangan/tidak perlu menjalankan `composer integration`**. Cukup jalankan setup Laravel biasa:

1. Pastikan `.env` mengarah ke layanan F-1 dan D-2 yang sudah Anda jalankan (samakan `F1_JWT_SECRET` dengan `JWT_SECRET` milik F-1, dan isi `E1_SUMMARY_EXTRA_ROLES` jika mengakses `GET /api/v1/tax/summary` memakai peran di luar `Admin,CEO,COO`):
   ```dotenv
   APP_URL=http://127.0.0.1:8080
   F1_API_ENABLED=true
   F1_BASE_URL=http://127.0.0.1:4100
   F1_JWT_SECRET="samakan_dengan_jwt_secret_f1"
   E1_SUMMARY_EXTRA_ROLES=
   D2_DRIVER=http
   D2_BASE_URL=http://127.0.0.1:8026
   ```
2. Jalankan migrasi database E-1:
   ```bash
   php artisan migrate --force
   ```
3. Jalankan server E-1 seperti biasa di port `127.0.0.1:8080` (aman dan tidak bentrok dengan port `4100` maupun `8026`):
   ```bash
   composer serve
   ```
   Aplikasi dan Swagger UI dapat diakses di **http://127.0.0.1:8080**.

Panduan integrasi lebih rinci tersedia di [docs/integrasi/SETUP_ANGGOTA.md](docs/integrasi/SETUP_ANGGOTA.md).

## Alur proses

```mermaid
flowchart TD
    A["Masuk sebagai Admin, CEO, atau COO"] --> B["Pilih invoice proyek D-2"]
    B --> C["Unggah PDF e-Faktur dan klik Periksa PDF"]
    C --> D{"PDF dan invoice valid?"}
    D -- "Belum" --> E["Perbaiki pilihan invoice atau PDF"]
    E --> B
    D -- "Ya" --> F["Periksa hasil ekstraksi lalu simpan faktur"]
    F --> G["Lihat rekap berdasarkan masa pajak"]
    G --> H["Catat pembayaran dan unggah e-Billing"]
    H --> I{"NTPN dan bukti pembayaran lengkap?"}
    I -- "Belum" --> J["Simpan sebagai Draft / Belum Konfirmasi"]
    J --> K["Lengkapi NTPN dan PDF bukti pembayaran"]
    K --> L["Catatan pembayaran Terkonfirmasi"]
    I -- "Ya" --> L
    L --> M["Rekap diperbarui"]
    G --> N["Ekspor rekap ke Excel atau PDF"]
    G --> O["Ringkasan pajak untuk E-2"]
```

Pratinjau PDF belum menyimpan faktur. Koreksi, pembatalan, dan pencatatan pengganti dilakukan melalui detail faktur; setiap perubahan mempunyai riwayat.

## Daftar 11 API

| ID | Metode | Endpoint | Fungsi |
|---|---|---|---|
| API-KE01-01 | `POST` | `/api/v1/tax-invoices/extractions` | Periksa PDF dan tampilkan pratinjau tanpa menyimpan |
| API-KE01-02 | `POST` | `/api/v1/tax-invoices/outgoing` | Simpan faktur keluaran atau pengganti |
| API-KE01-03 | `GET` | `/api/v1/tax-invoices` | Cari, filter, dan tampilkan daftar faktur |
| API-KE01-04 | `GET` | `/api/v1/tax-invoices/{taxInvoiceId}` | Tampilkan detail faktur |
| API-KE01-05 | `PATCH` | `/api/v1/tax-invoices/{taxInvoiceId}` | Koreksi atau batalkan faktur |
| API-KE01-06 | `GET` | `/api/v1/tax-invoices/{taxInvoiceId}/history` | Tampilkan riwayat perubahan |
| API-KE01-07 | `GET` | `/api/v1/tax-recaps/{taxPeriod}` | Tampilkan rekap masa pajak |
| API-KE01-08 | `POST` | `/api/v1/tax-payments` | Catat pembayaran Draft atau Terkonfirmasi |
| API-KE01-09 | `GET` | `/api/v1/tax-recaps/{taxPeriod}/export` | Unduh rekap Excel atau PDF |
| API-KE01-10 | `GET` | `/api/v1/tax/summary` | Baca ringkasan pajak untuk modul lain |
| API-KE01-11 | `PATCH` | `/api/v1/tax-payments/{taxPaymentId}` | Lengkapi NTPN dan bukti pembayaran |

API-09 memerlukan query `format=xlsx` atau `format=pdf`. API-10 memerlukan `taxPeriod=YYYY-MM`; `projectId` bersifat opsional.

## Dokumentasi lanjutan

| Kebutuhan | Dokumen |
|---|---|
| Memahami halaman dan penggunaan website | [Panduan UI](docs/panduan/UI_BLADE.md) |
| Menguji API dengan koleksi Postman | [Panduan Postman](docs/api/POSTMAN.md) |
| Melihat respons berhasil dan gagal setiap API | [Referensi respons API](docs/api/RESPON_API.md) |
| Membaca kontrak API | [OpenAPI](openapi.yaml) |
| Melihat seluruh dokumen dan acuan tugas | [Folder dokumentasi](docs/README.md) |

## Tim

**Kelas E · Kelompok 1**

| Anggota |
|---|
| Raden Indra Prawirajaya |
| Muhammad Aidil Fikri |
| Candra Kirana |
| Ismail Abdul Fathan |
| Raihan Azzani Helmawan |

Dependensi: **F-1** untuk identitas dan hak akses, **D-2** untuk invoice proyek. Konsumen ringkasan pajak: **E-2**.
