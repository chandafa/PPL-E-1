<div align="center">

<img src="docs/assets/thumbnail.svg" alt="E-1 — Pencatatan e-Faktur dan Pajak Proyek" width="100%">

# E-1 · Pencatatan e-Faktur & Pajak Proyek

**Aplikasi Web & REST API · ERP PT Anaheim Nimbus Universal**  
Capstone Proyek Perangkat Lunak · Kelas E · Kelompok 1

![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP 8.4+](https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![PostgreSQL 16+](https://img.shields.io/badge/PostgreSQL-16%2B-4169E1?style=flat-square&logo=postgresql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![OpenAPI 3.0](https://img.shields.io/badge/OpenAPI-3.0-6BA539?style=flat-square&logo=openapiinitiative&logoColor=white)

[Tentang](#tentang-aplikasi) · [Prasyarat](#prasyarat) · [Instalasi](#instalasi-proyek) · [Cara Menjalankan](#cara-menjalankan-aplikasi) · [Alur Proses](#alur-proses) · [Daftar API](#daftar-11-api) · [Dokumentasi](#dokumentasi-lanjutan) · [Tim](#tim)

</div>

---

## Tentang Aplikasi

Modul **E-1** membantu tim keuangan dan manajemen mencatat **e-Faktur keluaran** dari PDF, menghubungkannya dengan **invoice proyek dari D-2**, serta menyusun **rekap dan pembayaran pajak** per masa pajak.

- **Ekstraksi & Pencatatan e-Faktur** — membaca isi PDF e-Faktur otomatis, memvalidasi NSFP agar tidak ganda, serta mendukung koreksi, pembatalan, dan faktur pengganti beserta riwayat perubahannya.
- **Terhubung Langsung ke D-2** — daftar dan detail invoice diambil langsung melalui API layanan D-2 tanpa data mock lokal.
- **Rekap & Pembayaran Pajak** — mencatat pembayaran berstatus *Draft* (`INCOMPLETE`) maupun *Terkonfirmasi* (`CONFIRMED`) dengan NTPN dan bukti PDF, serta ekspor rekap ke **Excel** dan **PDF**.
- **Integrasi F-1 & E-2** — autentikasi dan hak akses (`Admin`, `CEO`, `COO`) melalui layanan **F-1**, serta endpoint ringkasan pajak untuk modul **E-2**.

---

## Prasyarat

| Perangkat | Versi | Keterangan |
|---|---|---|
| **PHP** | `8.4` / `8.5` | Aktifkan ekstensi `bcmath`, `curl`, `fileinfo`, `gd`, `mbstring`, `openssl`, `pdo_pgsql`, `xml`, `zip` |
| **Composer** | `2.x` | Mengelola dependensi PHP dan perintah proyek |
| **Node.js & npm** | `24 LTS` *(min. `22.12`)* | Dipasang melalui `nvm` / `nvm-windows` untuk membangun aset frontend |
| **PostgreSQL** | `16+` | Database lokal atau container (`podman compose`) |
| **Git** | Stabil | Clone repositori |

---

## Instalasi Proyek

Jalankan seluruh perintah dari dalam folder **`PPL-E-1`**:

### 1. Ambil Kode & Pasang Dependensi

```bash
git clone https://github.com/chandafa/PPL-E-1.git
cd PPL-E-1

composer install
```

Aktifkan Node.js melalui `nvm` / `nvm-windows`, lalu build tampilan frontend:

```bash
npm ci
npm run build
```

### 2. Atur `.env` & Database

Salin `.env.example` menjadi `.env`, lalu isi konfigurasi database lokal Anda:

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

Jika `APP_KEY` masih kosong, jalankan:

```bash
php artisan key:generate
```

<details>
<summary>Menggunakan PostgreSQL Container (Podman)? Lihat pengaturannya di sini</summary>

1. Ubah `DB_PORT=15439` pada `.env`.
2. Jalankan container PostgreSQL:
   ```bash
   podman compose up -d
   ```
3. Khusus pengguna `composer integration`, akun PostgreSQL memerlukan hak `CREATE DATABASE`.

</details>

---

## Cara Menjalankan Aplikasi

> [!IMPORTANT]
> Cara menjalankan aplikasi dibedakan antara **Anggota Kelompok E-1** dan **Kelompok Lain (selain E-1)** agar tidak terjadi bentrok folder maupun port layanan.

| Peran | Perlu `composer integration`? | Perintah Menjalankan | Port yang Aktif |
|---|---|---|---|
| **Anggota Kelompok E-1** | **Ya (Wajib)** | `composer integration` lalu `composer integration run` | F-1 (`4100`), D-2 (`8026`), E-1 (`8087`) |
| **Kelompok Lain (mis. E-2)** | **Tidak Perlu** | `php artisan migrate --force` lalu `composer serve` | Hanya E-1 (`8080`), terhubung ke F-1 & D-2 milik Anda |

### Untuk Anggota Kelompok E-1

Anggota kelompok E-1 **wajib** menjalankan `composer integration` agar layanan **F-1** (branch `main`) dan **D-2** (branch `Production`) otomatis di-clone terisolasi di `storage/app/private/integration/repos/`, disiapkan database-nya, dimigrasi, di-seed, dan dijalankan bersama:

```bash
# 1. Setup awal / perbarui repo F-1 & D-2, dependensi, migrasi, dan seed
composer integration

# 2. Jalankan layanan F-1 (4100), D-2 (8026), dan E-1 (8087)
composer integration run
```

- **Aplikasi & Login:** http://127.0.0.1:8087/login *(akun demo F-1: `super.admin` / `Password123!`)*
- **Swagger UI:** http://127.0.0.1:8087/docs
- **Kontrak OpenAPI:** http://127.0.0.1:8087/docs/openapi.yaml

Untuk menghentikan semua layanan integrasi:

```bash
composer integration:stop
```

### Untuk Kelompok Lain (Selain E-1, mis. E-2)

Jika Anda dari kelompok lain yang men-clone repo E-1 dan sudah menyalakan **F-1** (`4100`) serta **D-2** (`8026`) sendiri, **tidak perlu menjalankan `composer integration`**. Gunakan setup Laravel biasa:

1. Sesuaikan `.env` agar mengarah ke F-1 dan D-2 yang sudah berjalan di laptop Anda *(samakan `F1_JWT_SECRET` dengan `JWT_SECRET` F-1, serta isi `E1_SUMMARY_EXTRA_ROLES` jika memanggil `/api/v1/tax/summary` dengan peran selain `Admin,CEO,COO`)*:
   ```dotenv
   APP_URL=http://127.0.0.1:8080

   F1_API_ENABLED=true
   F1_BASE_URL=http://127.0.0.1:4100
   F1_JWT_SECRET="samakan_dengan_jwt_secret_f1_anda"
   E1_SUMMARY_EXTRA_ROLES=

   D2_DRIVER=http
   D2_BASE_URL=http://127.0.0.1:8026
   ```
2. Jalankan migrasi database E-1:
   ```bash
   php artisan migrate --force
   ```
3. Jalankan server E-1 pada port `8080`:
   ```bash
   composer serve
   ```

> [!TIP]
> Aplikasi E-1 berjalan di **http://127.0.0.1:8080** dan tidak akan bentrok dengan layanan F-1 (`4100`) maupun D-2 (`8026`) milik Anda. Panduan integrasi lengkap tersedia di [docs/integrasi/SETUP_ANGGOTA.md](docs/integrasi/SETUP_ANGGOTA.md).

---

## Alur Proses

```mermaid
flowchart LR
    A["Login F-1 (Admin/CEO/COO)"] --> B["Pilih Invoice D-2"]
    B --> C["Unggah & Periksa PDF e-Faktur"]
    C --> D{"Valid?"}
    D -- "Belum" --> B
    D -- "Ya" --> E["Simpan Faktur"]
    E --> F["Rekap Masa Pajak"]
    F --> G["Catat Pembayaran & e-Billing"]
    G --> H{"NTPN & Bukti Lengkap?"}
    H -- "Belum" --> I["Draft (INCOMPLETE)"]
    I --> J["Lengkapi NTPN & Bukti PDF"]
    J --> K["Terkonfirmasi (CONFIRMED)"]
    H -- "Ya" --> K
    F --> L["Ekspor Excel / PDF"]
    F --> M["Summary API untuk E-2"]
```

> [!NOTE]
> Pratinjau PDF belum menyimpan data. Koreksi, pembatalan, dan faktur pengganti dilakukan dari halaman detail faktur dan tercatat otomatis dalam riwayat perubahan.

---

## Daftar 11 API

| ID | Metode | Endpoint | Fungsi |
|---|---|---|---|
| `API-KE01-01` | `POST` | `/api/v1/tax-invoices/extractions` | Periksa PDF & tampilkan pratinjau tanpa menyimpan |
| `API-KE01-02` | `POST` | `/api/v1/tax-invoices/outgoing` | Simpan faktur keluaran atau pengganti |
| `API-KE01-03` | `GET` | `/api/v1/tax-invoices` | Cari, filter, & tampilkan daftar faktur |
| `API-KE01-04` | `GET` | `/api/v1/tax-invoices/{taxInvoiceId}` | Tampilkan detail faktur |
| `API-KE01-05` | `PATCH` | `/api/v1/tax-invoices/{taxInvoiceId}` | Koreksi atau batalkan faktur |
| `API-KE01-06` | `GET` | `/api/v1/tax-invoices/{taxInvoiceId}/history` | Tampilkan riwayat perubahan faktur |
| `API-KE01-07` | `GET` | `/api/v1/tax-recaps/{taxPeriod}` | Tampilkan rekap masa pajak |
| `API-KE01-08` | `POST` | `/api/v1/tax-payments` | Catat pembayaran Draft atau Terkonfirmasi |
| `API-KE01-09` | `GET` | `/api/v1/tax-recaps/{taxPeriod}/export` | Unduh rekap Excel (`format=xlsx`) atau PDF (`format=pdf`) |
| `API-KE01-10` | `GET` | `/api/v1/tax/summary` | Baca ringkasan pajak untuk modul lain (`taxPeriod=YYYY-MM`) |
| `API-KE01-11` | `PATCH` | `/api/v1/tax-payments/{taxPaymentId}` | Lengkapi NTPN dan bukti pembayaran |

---

## Dokumentasi Lanjutan

| Topik | Dokumen |
|---|---|
| Panduan Antarmuka Web (Blade UI) | [docs/panduan/UI_BLADE.md](docs/panduan/UI_BLADE.md) |
| Panduan Pengujian Postman | [docs/api/POSTMAN.md](docs/api/POSTMAN.md) |
| Referensi Respon Sukses & Error API | [docs/api/RESPON_API.md](docs/api/RESPON_API.md) |
| Kontrak Spesifikasi OpenAPI | [openapi.yaml](openapi.yaml) |
| Indeks Seluruh Dokumentasi | [docs/README.md](docs/README.md) |

---

## Tim

**Capstone Proyek Perangkat Lunak · Kelas E · Kelompok 1**

- Raden Indra Prawirajaya
- Muhammad Aidil Fikri
- Candra Kirana
- Ismail Abdul Fathan
- Raihan Azzani Helmawan

<sub>Dependensi: <b>F-1</b> (identitas & hak akses) · <b>D-2</b> (invoice proyek) · Konsumen: <b>E-2</b> (ringkasan pajak)</sub>
