# BowlMate

BowlMate adalah aplikasi pemesanan makanan dine-in untuk restoran rice bowl. Pelanggan memilih outlet dan meja, memesan menu, lalu memantau status pesanan. Pengelola outlet menerima pesanan, mengonfirmasi pembayaran, mengatur stok dan promo, menangani masukan pelanggan, lalu melihat laporan penjualan.

Proyek ini dibuat untuk UAS Praktikum Pemrograman Berbasis Framework dengan Laravel 13 dan PostgreSQL 17.

## Anggota Kelompok

| Anggota | NIM | Tanggung jawab utama | Master | Transaksi |
|---|---|---|---|---|
| Romi Fajari Athallah Yuliandi (Ketua, Anggota 1) | 434251086 | Pengelolaan repository dan branch, autentikasi, RBAC, seeder akun | M1 Kategori | T1 Pemesanan |
| Rangga Radhitya (Anggota 2) | 434251094 | Layout Blade, halaman Guest, dashboard setiap role | M2 Menu | T2 Proses pesanan |
| Leora Shieny Nethania (Anggota 3) | 434251079 | Pengujian otomatis, README dan ERD, Docker | M3 Meja | T3 Konfirmasi pembayaran |
| Nafisa Layla Khayru Nabila (Anggota 4) | 434251091 | Laporan dengan Query Builder, review pull request | - | T4 Stok masuk, T5 Masukan & saran |

## Catatan

- ERD paling nyaman dibaca lewat halaman repository GitHub karena diagram Mermaid dirender langsung di sana.
- Jumlah baris diff pada commit Leora terlihat paling besar karena ia yang melakukan init project Laravel.
- Daftar commit lengkap per anggota bisa dilihat lewat tautan berikut, bukan lewat menu Contributors di halaman repo:
  - https://github.com/romifajari/bowlmate-final/commits?author=romifajari
  - https://github.com/romifajari/bowlmate-final/commits?author=nafisalyl24
  - https://github.com/romifajari/bowlmate-final/commits?author=shienynethania
  - https://github.com/romifajari/bowlmate-final/commits?author=rangga-radhitya

## Fitur

### Guest

- Halaman landing dengan hero, menu favorit, daftar outlet, dan cara pesan.
- Katalog menu publik dengan pencarian, filter kategori, filter outlet, dan pagination.
- Status Tersedia/Habis dan harga promo tampil di katalog serta detail menu.
- Detail menu publik tanpa perlu akun.
- Tombol masuk dan daftar akun pelanggan.

### Pelanggan

- Registrasi, login, logout, dan pengelolaan profil.
- Memilih outlet dan meja, termasuk membuka meja lewat tautan QR `?no=`.
- Memilih jumlah kursi (1&ndash;6) saat booking meja.
- Meja yang sedang dipakai pelanggan lain ditandai abu-abu dan tidak bisa diklik.
- Melihat menu, mencari menu, memfilter kategori, dan mengurutkan menu menurut rating.
- Harga promo tampil di katalog, detail menu, keranjang, checkout, dan rincian pesanan.
- Keranjang dengan pembatasan stok dan jumlah; menu habis tidak bisa ditambahkan.
- Checkout dengan pembayaran QRIS atau tunai.
- Memantau status pesanan dan status pembayaran.
- Melihat riwayat pesanan.
- Memberi rating dan ulasan menu setelah pesanan selesai.
- Mengirim masukan positif atau negatif setelah pesanan selesai.

### Pengelola

- Dashboard outlet dengan kartu ringkasan yang bisa diklik: pesanan, pendapatan, stok, dan masukan.
- Halaman rincian pendapatan: transaksi lunas, tanggal bayar, item, diskon promo, dan total per hari.
- Daftar pesanan aktif dan pesanan selesai dengan pencarian serta pagination.
- Memproses pesanan satu tahap setiap kali: pending, confirmed, processing, ready, done. Status selesai hanya bisa setelah pembayaran lunas.
- Melihat riwayat perubahan status pesanan.
- Mengonfirmasi pembayaran pelanggan.
- CRUD kategori global.
- CRUD menu milik outlet sendiri, termasuk stok, foto, dan status ketersediaan.
- CRUD promo persen atau nominal untuk menu outlet sendiri.
- CRUD meja milik outlet sendiri, lengkap dengan status terisi/kosong.
- Mencatat stok masuk beserta rincian menu. Sisa stok direset setelah outlet tutup (stok untuk pesanan aktif tetap disisakan) dan diisi lagi lewat stok masuk.
- Menangani masukan positif/negatif pelanggan dan menulis tanggapan.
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
    orders ||--o{ feedbacks : memiliki
    users ||--o{ feedbacks : mengirim
    users ||--o{ feedbacks : menangani
    outlets ||--o{ promotions : memiliki
    promotions }o--o{ menus : berlaku_untuk
    users ||--o{ reviews : menulis
    orders ||--o{ reviews : dinilai
    menus ||--o{ reviews : menerima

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
        date last_stock_reset_on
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
        decimal rating_avg
        integer rating_count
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
        integer seats
        string status
        integer subtotal
        integer discount
        integer total
    }
    order_items {
        bigint id PK
        bigint order_id FK
        bigint menu_id FK
        integer quantity
        integer price
        integer discount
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
    feedbacks {
        bigint id PK
        bigint order_id FK
        bigint user_id FK
        bigint handled_by FK
        string type
        text content
        string status
        text response
        timestamp handled_at
    }
    promotions {
        bigint id PK
        bigint outlet_id FK
        string name
        string type
        integer value
        timestamp starts_at
        timestamp ends_at
        boolean is_active
    }
    menu_promotion {
        bigint promotion_id FK
        bigint menu_id FK
    }
    reviews {
        bigint id PK
        bigint order_id FK
        bigint user_id FK
        bigint menu_id FK
        integer rating
        text comment
    }
```

## Master Data

| Kode | Master | Tabel | Relasi dan catatan |
|---|---|---|---|
| M1 | Kategori | `categories` | Satu kategori memiliki banyak menu. Kategori dipakai bersama semua outlet. |
| M2 | Menu | `menus` | Milik satu outlet dan satu kategori. Memiliki stok serta status ketersediaan. |
| M3 | Meja | `tables` | Milik satu outlet. Nomor meja unik per outlet. |

Outlet bukan master keempat. Data outlet diedit oleh pengelola yang ditugaskan ke outlet tersebut. Promo juga bukan master: promo dikelola pengelola per outlet lewat tabel `promotions` dan `menu_promotion`, lalu menempel ke menu outletnya.

## Transaksi

| Kode | Transaksi | Aktor | Tabel utama | Catatan teknis |
|---|---|---|---|---|
| T1 | Pemesanan | Pelanggan | `orders`, `order_items`, `order_status_logs` | Header dan detail, harga dibaca ulang dari database (termasuk promo). Stok belum dikurangi saat checkout, tetapi stok yang sudah dipegang pesanan aktif ikut dihitung supaya tidak terjadi pesanan melebihi stok. |
| T2 | Proses pesanan | Pengelola | `orders`, `order_status_logs` | Status naik satu tahap, stok dikurangi saat status berubah menjadi `confirmed`, status `done` ditolak bila pembayaran belum lunas, setiap perubahan dicatat dengan user pelaku. |
| T3 | Konfirmasi pembayaran | Pengelola | `payments` | Pembayaran terpisah dari pesanan, mencatat waktu bayar dan pengelola yang mengonfirmasi. |
| T4 | Stok masuk | Pengelola | `stock_ins`, `stock_in_items` | Header dan detail, stok menu ditambah, total kuantitas disimpan. Sisa stok direset setelah outlet tutup, menyisakan stok untuk pesanan aktif. |
| T5 | Masukan & saran | Pelanggan dan pengelola | `feedbacks` | Hanya untuk pesanan selesai; jenis positif/negatif, pengelola menanggapi dan mengubah status. |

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
| T5 Masukan & saran | - | CR, miliknya | RU |
| Rating & ulasan menu | - | CR, miliknya | R |
| Promo | - | R | CRUD, outlet sendiri |
| Pendapatan | - | - | R |
| Laporan | - | - | R |
| Profil | - | RU | RU |

Hak akses diperiksa di server dengan middleware `role`. Pengguna yang sudah masuk tetapi salah role mendapat respons 403. Guest yang membuka halaman terlindungi diarahkan ke halaman login.

## Menjalankan dengan Docker

Cara utama menjalankan proyek ini adalah Docker. PHP dan PostgreSQL sama-sama berjalan di container, jadi host hanya perlu Docker Desktop atau Docker Engine dengan Compose.

```sh
docker compose up -d --build
```

Buka http://localhost:3000.

Container aplikasi menjalankan migrasi dan seeder secara otomatis saat start. Seeders bersifat idempotent, jadi restart tidak menggandakan data. Scheduler juga ikut berjalan di container untuk mereset stok harian setelah outlet tutup.

Perintah lainnya yang mungkin berguna:

```sh
docker compose ps
docker compose logs -f app
docker compose exec app php artisan migrate:status
docker compose exec db psql -U bowlmate -d bowlmate
docker compose exec app php artisan stock:reset-daily
docker compose exec app php artisan db:seed --class=ReviewSeeder
docker compose exec app php artisan db:seed --class=FeedbackSeeder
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
   php artisan db:seed --class=ReviewSeeder
   php artisan db:seed --class=FeedbackSeeder
   php artisan storage:link
   ```

5. Jalankan server.

   ```sh
   php artisan serve
   ```

6. Jalankan scheduler (opsional, untuk reset stok harian) di terminal terpisah.

   ```sh
   php artisan schedule:work
   ```

7. Jalankan pengujian otomatis.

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

1. **Promo (pengelola).** Masuk `pengelola.a@bowlmate.test` → Promo → tambah promo 10% untuk Matcha Latte → buka `/katalog`, kartu menampilkan `Promo -10%` dan harga coret.
2. **Pesan (pelanggan).** Masuk `pelanggan@bowlmate.test` → pilih outlet Kampus A → pilih meja → atur jumlah kursi (1–6) → pilih menu promo → checkout QRIS. Halaman checkout menampilkan meja, jumlah kursi, subtotal, diskon, dan total.
3. **Proses pesanan (pengelola).** Masuk `pengelola.a@bowlmate.test` → Pesanan masuk → Terima pesanan → Mulai dibuat → Siap diantar. Di tahap ini tombol selesai terkunci menjadi "Bayar dulu" karena pembayaran belum lunas.
4. **Konfirmasi pembayaran.** Buka Transaksi → Konfirmasi pembayaran pesanan tadi → kembali ke detail pesanan, tombol "Selesaikan" aktif → proses sampai status Selesai.
5. **Masukan (pelanggan).** Buka halaman pesanan yang sudah selesai → Beri masukan → pilih Positif atau Negatif, isi masukan → kirim. Satu pesanan hanya bisa mengirim satu masukan.
6. **Rating (pelanggan).** Dari halaman pesanan yang sama → Beri rating → nilai satu menu per halaman (1–5 dan komentar). Setelah dikirim, rating tidak bisa diubah dan langsung muncul di kartu menu, detail menu, serta rata-rata outlet.
7. **Tanggapan (pengelola).** Masukan → pilih masukan → ubah status dan tulis tanggapan. Pelanggan melihat tanggapan di halaman masukan.
8. **Pendapatan dan laporan.** Dashboard → klik kartu Pendapatan untuk rincian transaksi lunas (tanggal, item, diskon, total per hari, per metode). Lanjut ke Laporan untuk rekap per menu, kategori, dan hari.
9. **Stok (pengelola).** Menu → ubah stok sampai status Habis atau Stok masuk untuk menambah stok. Setelah outlet tutup, `stock:reset-daily` mengosongkan sisa stok (stok pesanan aktif disisakan); dashboard menampilkan stok menipis, total porsi, dan menu habis.

## Struktur Singkat

```text
app/Console/Commands/ResetDailyStock.php  reset stok harian
app/Http/Controllers/
  Auth/          autentikasi Breeze
  Customer/      menu, outlet, keranjang, pesanan, masukan, rating
  Staff/         pesanan, transaksi, promo, menu, kategori, meja, stok, masukan, laporan, pendapatan, outlet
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
  customer/     halaman pelanggan (termasuk masukan dan rating)
  staff/        halaman pengelola (termasuk promo, masukan, pendapatan)
  dashboard/    dashboard per role
  errors/       halaman 403, 404, 419, 429, 500, 503
  layouts/      layout public, auth, customer, staff
routes/web.php                          route aplikasi
Dockerfile
docker-compose.yml
docker/entrypoint.sh
```
