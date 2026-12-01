# BowlMate

BowlMate adalah aplikasi pemesanan makanan dine-in untuk restoran rice bowl. Pelanggan memilih outlet dan meja, memesan menu, lalu memantau status pesanan. Pengelola outlet menerima pesanan, mengonfirmasi pembayaran, mengatur stok, menangani komplain, dan melihat laporan penjualan.

Proyek ini dibuat untuk UAS Praktikum Pemrograman Berbasis Framework dengan Laravel 13 dan PostgreSQL 17.

## Anggota Kelompok

| Anggota | NIM | Tanggung jawab utama | Master | Transaksi |
|---|---|---|---|---|
| Romi Fajari Athallah Yuliandi (Ketua, Anggota 1) | 434251086 | Pengelolaan repository dan branch, autentikasi, RBAC, seeder akun | M1 Kategori | T1 Pemesanan |
| Rangga Radhitya (Anggota 2) | 434251094 | Layout Blade, halaman Guest, dashboard setiap role | M2 Menu | T2 Proses pesanan |
| Leora Shieny Nethania (Anggota 3) | 434251079 | Pengujian otomatis, README dan ERD, Docker | M3 Meja | T3 Konfirmasi pembayaran |
| Nafisa Layla Khayru Nabila (Anggota 4) | 434251091 | Laporan dengan Query Builder, review pull request | - | T4 Stok masuk, T5 Komplain |

## Fitur

### Guest

- Halaman landing dengan hero, menu favorit, daftar outlet, dan cara pesan.
- Katalog menu publik dengan pencarian, filter kategori, filter outlet, dan pagination.
- Detail menu publik tanpa perlu akun.
- Tombol masuk dan daftar akun pelanggan.

### Pelanggan

- Registrasi, login, logout, dan pengelolaan profil.
- Memilih outlet dan meja, termasuk membuka meja lewat tautan QR `?no=`.
- Meja yang sedang dipakai pelanggan lain ditandai terisi dan tidak bisa dipilih.
- Melihat menu, mencari menu, dan memfilter kategori.
- Keranjang dengan pembatasan stok dan jumlah.
- Checkout dengan pembayaran QRIS atau tunai.
- Memantau status pesanan dan status pembayaran.
- Melihat riwayat pesanan.
- Mengajukan komplain untuk pesanan miliknya.

### Pengelola

- Dashboard outlet dengan ringkasan pesanan, pendapatan lunas, stok rendah, dan komplain aktif.
- Daftar pesanan aktif dan pesanan selesai dengan pencarian serta pagination.
- Memproses pesanan satu tahap setiap kali: pending, confirmed, processing, ready, done.
- Melihat riwayat perubahan status pesanan.
- Mengonfirmasi pembayaran pelanggan.
- CRUD kategori global.
- CRUD menu milik outlet sendiri, termasuk stok, foto, dan status ketersediaan.
- CRUD meja milik outlet sendiri.
- Mencatat stok masuk beserta rincian menu.
- Menangani komplain pelanggan dan menulis tanggapan.
- Melihat laporan penjualan dengan Query Builder.
- Mengubah informasi outlet sendiri.

## Teknologi

- PHP 8.5 di container aplikasi.
- Laravel 13.
- PostgreSQL 17 di container database.
- Blade, Bootstrap 5.3, Bootstrap Icons, dan JavaScript biasa.
- Composer 2 untuk dependensi PHP.
- Docker Compose untuk menjalankan aplikasi dan database.

## Arsitektur Data

```mermaid
erDiagram
    roles ||--o{ users : memiliki
    outlets ||--o{ users : menaungi
    outlets ||--o{ menus : memiliki
    categories ||--o{ menus : mengelompokkan
    outlets ||--o{ tables : memiliki
    users ||--o{ orders : membuat
    outlets ||--o{ orders : menerima
    tables ||--o{ orders : dipakai
    orders ||--o{ order_items : berisi
    menus ||--o{ order_items : dipesan
    orders ||--|| payments : memiliki
    users ||--o{ payments : mengonfirmasi
    orders ||--o{ order_status_logs : mencatat
    users ||--o{ order_status_logs : menulis
    outlets ||--o{ stock_ins : menerima
    users ||--o{ stock_ins : mencatat
    stock_ins ||--o{ stock_in_items : berisi
    menus ||--o{ stock_in_items : ditambah
    orders ||--o{ complaints : memiliki
    users ||--o{ complaints : mengirim
    users ||--o{ complaints : menangani

    roles {
        bigint id PK
        string slug UK
        string name
    }
    users {
        bigint id PK
        string name
        string email UK
        string phone
        string password
        bigint role_id FK
        bigint outlet_id FK
    }
    outlets {
        bigint id PK
        string name
        string address
        string open_hours
        string phone
    }
    categories {
        bigint id PK
        string name UK
    }
    menus {
        bigint id PK
        bigint outlet_id FK
        bigint category_id FK
        string name
        integer price
        integer stock
        boolean is_available
    }
    tables {
        bigint id PK
        bigint outlet_id FK
        string table_number
        integer capacity
    }
    orders {
        bigint id PK
        bigint user_id FK
        bigint outlet_id FK
        bigint table_id FK
        string status
        integer total
    }
    order_items {
        bigint id PK
        bigint order_id FK
        bigint menu_id FK
        integer quantity
        integer price
    }
    payments {
        bigint id PK
        bigint order_id FK
        string method
        string status
        timestamp paid_at
        bigint confirmed_by FK
    }
    order_status_logs {
        bigint id PK
        bigint order_id FK
        bigint user_id FK
        string from_status
        string to_status
    }
    stock_ins {
        bigint id PK
        bigint outlet_id FK
        bigint user_id FK
        date received_date
        integer total_quantity
    }
    stock_in_items {
        bigint id PK
        bigint stock_in_id FK
        bigint menu_id FK
        integer quantity
    }
    complaints {
        bigint id PK
        bigint order_id FK
        bigint user_id FK
        bigint handled_by FK
        string subject
        string status
        text response
        timestamp handled_at
    }
```

## Master Data

| Kode | Master | Tabel | Relasi dan catatan |
|---|---|---|---|
| M1 | Kategori | `categories` | Satu kategori memiliki banyak menu. Kategori dipakai bersama semua outlet. |
| M2 | Menu | `menus` | Milik satu outlet dan satu kategori. Memiliki stok serta status ketersediaan. |
| M3 | Meja | `tables` | Milik satu outlet. Nomor meja unik per outlet. |

Outlet bukan master keempat. Data outlet diedit oleh pengelola yang ditugaskan ke outlet tersebut.

## Transaksi

| Kode | Transaksi | Aktor | Tabel utama | Catatan teknis |
|---|---|---|---|---|
| T1 | Pemesanan | Pelanggan | `orders`, `order_items`, `order_status_logs` | Header dan detail, stok belum dikurangi saat checkout, harga dibaca ulang dari database. |
| T2 | Proses pesanan | Pengelola | `orders`, `order_status_logs` | Status naik satu tahap, stok dikurangi saat status berubah menjadi `confirmed`, setiap perubahan dicatat dengan user pelaku. |
| T3 | Konfirmasi pembayaran | Pengelola | `payments` | Pembayaran terpisah dari pesanan, mencatat waktu bayar dan pengelola yang mengonfirmasi. |
| T4 | Stok masuk | Pengelola | `stock_ins`, `stock_in_items` | Header dan detail, stok menu ditambah, total kuantitas disimpan. |
| T5 | Komplain | Pelanggan dan pengelola | `complaints` | Pelanggan mengirim, pengelola menanggapi dan mengubah status. |

## Hak Akses

| Fitur | Guest | Pelanggan | Pengelola |
|---|---|---|---|
| Landing dan katalog publik | R | R | R |
| Kategori | - | R | CRUD |
| Menu | - | R | CRUD, outlet sendiri |
| Meja | - | R | CRUD, outlet sendiri |
| Outlet | R | R | RU, outlet sendiri |
| T1 Pemesanan | - | CR, miliknya | R |
| T2 Proses pesanan | - | R, miliknya | RU |
| T3 Konfirmasi pembayaran | - | R, miliknya | RU |
| T4 Stok masuk | - | - | CR |
| T5 Komplain | - | CR, miliknya | RU |
| Laporan | - | - | R |
| Profil | - | RU | RU |

Hak akses diperiksa di server dengan middleware `role`. Pengguna yang sudah masuk tetapi salah role mendapat respons 403. Guest yang membuka halaman terlindungi diarahkan ke halaman login.

## Menjalankan dengan Docker

Cara utama menjalankan proyek ini adalah Docker. PHP dan PostgreSQL sama-sama berjalan di container, jadi host hanya perlu Docker Desktop atau Docker Engine dengan Compose.

```sh
docker compose up -d --build
```

Buka http://localhost:3000.

Container aplikasi menjalankan migrasi dan seeder secara otomatis saat start. Seeders bersifat idempotent, jadi restart tidak menggandakan data.

Perintah lainnya yang mungkin berguna:

```sh
docker compose ps
docker compose logs -f app
docker compose exec app php artisan migrate:status
docker compose exec db psql -U bowlmate -d bowlmate
docker compose down
```

Untuk menghapus database dan volume, jalankan:

```sh
docker compose down -v
```

## Menjalankan Tanpa Docker

Kebutuhan: PHP 8.3 atau lebih baru, Composer, PostgreSQL, dan Node.js.

1. Pasang dependensi PHP dan JavaScript.

   ```sh
   composer install
   npm install
   npm run build
   ```

2. Salin environment dan buat application key.

   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

3. Buat database PostgreSQL bernama `bowlmate` dengan user `bowlmate`, lalu sesuaikan `.env` bila perlu.

4. Jalankan migrasi, seeder, dan storage link.

   ```sh
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. Jalankan server.

   ```sh
   php artisan serve
   ```

6. Jalankan pengujian otomatis.

   ```sh
   php artisan test
   ```

Pengujian memakai SQLite in-memory sesuai `phpunit.xml`. Aplikasi yang berjalan memakai PostgreSQL.

## Akun Demo

Semua akun memakai password `password`.

| Peran | Email | Outlet |
|---|---|---|
| Pengelola | `pengelola.a@bowlmate.test` | BowlMate Kampus A |
| Pengelola | `pengelola.b@bowlmate.test` | BowlMate Kampus B |
| Pengelola | `pengelola.c@bowlmate.test` | BowlMate Kampus C |
| Pelanggan | `pelanggan@bowlmate.test` | - |
| Pelanggan | `pelanggan2@bowlmate.test` | - |

Akun `pelanggan2@bowlmate.test` sengaja dibuat tanpa riwayat pesanan, berguna untuk mencoba alur pemesanan dari awal sekaligus menguji bahwa pelanggan hanya melihat data miliknya sendiri.

## Alur Demo

1. Pelanggan masuk dengan akun `pelanggan@bowlmate.test`, memilih outlet Kampus A, memilih meja, menambah menu, lalu checkout dengan QRIS.
2. Pengelola masuk dengan akun `pengelola.a@bowlmate.test`, membuka Transaksi, lalu mengonfirmasi pembayaran.
3. Pengelola membuka Pesanan, memproses status dari pending sampai done.
4. Pelanggan membuka halaman pesanan, melihat status dan pembayaran berubah, lalu mengajukan komplain.
5. Pengelola membuka Komplain, menulis tanggapan, dan menyelesaikan komplain.
6. Pengelola membuka Laporan untuk melihat jumlah pesanan, pendapatan, penjualan per menu, per kategori, dan per hari.

## Struktur Singkat

```text
app/Http/Controllers/
  Auth/          autentikasi Breeze
  Customer/      menu, outlet, keranjang, pesanan, komplain
  Staff/         pesanan, transaksi, menu, kategori, meja, stok, komplain, laporan, outlet
  DashboardController.php
  LandingController.php
  PublicCatalogController.php
app/Http/Middleware/RoleMiddleware.php
app/Http/Requests/                      validasi form
app/Models/                             model Eloquent
database/migrations/                    struktur tabel
database/seeders/                       data awal
resources/views/
  public/       landing, katalog, detail menu
  customer/     halaman pelanggan
  staff/        halaman pengelola
  dashboard/    dashboard per role
  layouts/      layout public, auth, customer, staff
routes/web.php                          route aplikasi
Dockerfile
docker-compose.yml
docker/entrypoint.sh
```
