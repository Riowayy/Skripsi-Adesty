# TECHNICAL REQUIREMENTS DOCUMENT (TRD)
## Sistem Informasi Penjualan dan Pengelolaan Pesanan Kue — Toko Berkat Ikhtiar

| Atribut | Keterangan |
|---|---|
| Dokumen | `trd.md` |
| Versi | **1.0 — baseline teknis PHP Native** |
| Tanggal | 27 November 2026 |
| Status | **Draft teknis untuk pengembangan; tidak semua aturan bisnis telah divalidasi** |
| Acuan utama | `prd.md` **versi 1.1 (27 November 2026)** |
| Proyek | Sistem Informasi Penjualan dan Pengelolaan Pesanan Kue pada Toko Berkat Ikhtiar |
| Stack dasar | **PHP Native + HTML5/CSS3/JavaScript vanilla + MySQL (InnoDB)** |
| Pengguna | Pemilik/Admin Toko, Karyawan/Kasir, Pelanggan tanpa akun |
| Bahasa/zona waktu | Bahasa Indonesia; **Asia/Makassar (WITA, UTC+08:00)** |
| Fokus keluaran | Aplikasi web responsif, pengelolaan penjualan dan pesanan, laporan berbasis transaksi |

> **Cara membaca status:** **[TETAP]** = sesuai keputusan PRD; **[REKOMENDASI TEKNIS]** = pendekatan implementasi yang disarankan, masih dapat disesuaikan; **[VALIDASI]** = bergantung pada keputusan bisnis, **jangan** dianggap final ataupun otomatis diimplementasikan; **[P2]** = fitur integrasi/tambahan, di luar baseline pertama. Dokumen ini menjabarkan cara membangun produk berdasarkan PRD, **bukan mengubah cakupan atau membuat fitur baru tanpa persetujuan**.

---

## 1. Tujuan dan batas TRD

TRD ini menjadi acuan teknis bagi pengembang atau asisten coding untuk membangun aplikasi web Toko Berkat Ikhtiar secara bertahap. Fokusnya adalah spesifikasi struktur proyek, komponen PHP, routing, hak akses, database, logika transaksi, validasi, keamanan, interaksi UI, integrasi, deployment, dan pengujian.

### 1.1 Tujuan implementasi

1. Menghasilkan aplikasi **PHP Native** terstruktur tanpa Laravel, React, Inertia, atau kewajiban SPA.
2. Mencatat transaksi penjualan kue harian dan menjaga konsistensi stok **yang tercatat dalam sistem**.
3. Menerima pengajuan pesanan pelanggan tanpa akun; memisahkan **intraday** (kasir) dan **terjadwal** (pemilik).
4. Menyediakan status pesanan, riwayat setelah penyerahan, dan laporan penjualan berbasis transaksi yang dicatat.
5. Menjalankan otorisasi pemilik/kasir di **server**, bukan hanya pada navigasi antarmuka.
6. Mempertahankan antarmuka yang telah disetujui pada Google Stitch/Figma sebagai referensi implementasi.
7. Menyediakan dasar pengujian fungsional menggunakan **Black Box Testing**.

### 1.2 Di luar cakupan baseline

Tidak membangun payment gateway; verifikasi QRIS otomatis; registrasi/login pelanggan; pengiriman dan pelacakan kurir; ongkir otomatis; manajemen bahan baku/gudang kompleks; laba rugi; penggajian; CRM, promo atau loyalty; rekonsiliasi penjualan-kas otomatis; penyimpanan selisih kas; atau konfigurator kue custom kompleks.

**Google Sheets, unggah bukti QRIS, dan konsultasi custom kue hanya [P2/VALIDASI].** Tampilan tombol yang pernah dibuat tidak berarti integrasinya sudah disetujui atau berfungsi.

### 1.3 Sumber kebenaran dan prioritas perubahan

- **Kebutuhan bisnis dan keputusan produk:** `prd.md` v1.1.
- **Perincian teknis:** `trd.md` ini; jika bertentangan dengan PRD, **PRD dan keputusan eksplisit pengguna terbaru yang berlaku**.
- **Referensi visual:** gambar UI yang telah disetujui; gambar **bukan** data nyata produk ataupun instruksi untuk menaruh screenshot di dalam komponen.
- **Data produksi:** database MySQL, bukan data simulasi layar.
- Perubahan kebutuhan dicatat dengan nomor versi dan diperiksa pengaruhnya terhadap DB, endpoint, pengujian, dan BAB penelitian.

---

## 2. Arsitektur sistem

### 2.1 Stack teknis

| Lapisan | Teknologi/strategi | Status |
|---|---|---|
| Bahasa server | **PHP Native**; PHP 8.2+ direkomendasikan sesuai kemampuan hosting | TETAP / rekomendasi versi |
| Server web | Apache + `mod_rewrite` atau server PHP lokal untuk pengembangan | REKOMENDASI TEKNIS |
| Antarmuka | HTML5, CSS3, JavaScript vanilla; halaman PHP server-rendered | TETAP |
| Interaksi dinamis | `fetch()` hanya untuk bagian yang memerlukannya (keranjang POS, filter, ringkasan, modal) | REKOMENDASI TEKNIS |
| Database | MySQL dengan engine **InnoDB** | TETAP |
| Akses database | PDO MySQL, prepared statements, exceptions, transaction | REKOMENDASI TEKNIS |
| Autentikasi | PHP Session, `password_hash()` / `password_verify()` | REKOMENDASI TEKNIS |
| Otorisasi | Guard session + role pada tiap request/aksi | TETAP |
| Peta/geotag | Leaflet + OpenStreetMap, tanpa Google Maps API berbayar | RENCANA SESUAI PRD |
| Pembayaran | Tunai dan gambar QRIS **statis**, pemeriksaan manual sesuai aturan yang disepakati | TETAP / VALIDASI proses |
| Google Sheets | Integrasi server-side API resmi, **P2** setelah persetujuan | P2 |
| Pengujian | **Black Box Testing** | TETAP |
| Demo dari perangkat lain | Cloudflare Tunnel opsional, HTTPS, tidak mengekspos database | REKOMENDASI TEKNIS |

Tidak ada perintah `artisan`, migration Laravel, Eloquent, Blade, Inertia, atau build React dalam baseline.

### 2.2 Gaya arsitektur

Gunakan **monolit PHP modular** dengan pemisahan tugas:

```text
Browser (pelanggan / pemilik / kasir)
          |
       HTTPS
          |
public/index.php  →  Router  →  Controller
                              |           |
                      Auth + CSRF       Service (aturan bisnis)
                                          |
                                       Repository / PDO
                                          |
                                    MySQL InnoDB
                              |
                            View PHP + CSS + JS
```

- **Controller**: mengambil input request, mengecek sesi/otorisasi, memanggil Service, memilih tampilan/JSON.
- **Service**: aturan harga, total, klasifikasi pesanan, status, transaksi dan stok.
- **Repository/PDO**: query tersentralisasi; tidak membuat HTML dan tidak menentukan role.
- **View**: presentasi; wajib escape konten pelanggan.
- **Router**: menerima rute yang terdaftar; tidak langsung memasukkan path pengguna ke `include`.

### 2.3 Struktur folder yang disarankan

```text
berkat-ikhtiar/
├── app/
│   ├── Config/
│   │   ├── app.php
│   │   └── database.php
│   ├── Core/
│   │   ├── Router.php
│   │   ├── Request.php
│   │   ├── Response.php
│   │   ├── Auth.php
│   │   ├── Csrf.php
│   │   ├── Validator.php
│   │   └── View.php
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── PublicController.php
│   │   ├── ProductController.php
│   │   ├── CashierController.php
│   │   ├── OrderController.php
│   │   ├── OwnerController.php
│   │   └── ReportController.php
│   ├── Services/
│   │   ├── ProductService.php
│   │   ├── StockService.php
│   │   ├── SalesService.php
│   │   ├── OrderService.php
│   │   ├── OrderStatusService.php
│   │   └── ReportService.php
│   ├── Repositories/
│   │   ├── ProductRepository.php
│   │   ├── SalesRepository.php
│   │   └── OrderRepository.php
│   └── Views/
│       ├── layouts/      # owner.php, cashier.php, customer.php, auth.php
│       ├── auth/         # login.php
│       ├── owner/        # dashboard, produk, pesanan, riwayat, laporan
│       ├── cashier/      # penjualan, pesanan-hari-ini
│       └── customer/     # beranda, katalog, kue-hari-ini, pesan, cek-status
├── routes/
│   └── web.php
├── public/                # DOCUMENT ROOT
│   ├── index.php
│   ├── .htaccess
│   └── assets/
│       ├── css/          # tokens.css, owner.css, cashier.css, customer.css
│       ├── js/           # pos.js, order-form.js, maps.js, tables.js
│       └── images/       # foto publik yang sudah diperiksa
├── database/
│   ├── schema.sql
│   └── seed_demo.sql      # HANYA development
├── storage/
│   ├── logs/
│   └── uploads/          # media private, bila diperlukan
├── tests/
│   └── blackbox/         # kasus, data, hasil, bukti
├── .env.example
├── .gitignore
├── README.md
├── prd.md
└── trd.md
```

**Kontrak keamanan:** `.env`, `app/`, `routes/`, `database/`, `storage/`, dan `tests/` tidak dapat diakses langsung dari internet. Jika shared hosting tidak mengizinkan document root ke `public/`, perlu penataan deployment khusus sebelum online. Jangan menjadikan seluruh root proyek dapat diakses web.

---

## 3. Modul dan tanggung jawab

| Modul | Tanggung jawab teknis | Pengguna |
|---|---|---|
| Auth & RBAC | Login tunggal, session, logout, redirect role, guard endpoint | Pemilik, kasir |
| Kategori & produk | CRUD/penonaktifan produk, foto, harga, penawaran, kategori | Pemilik |
| Stok harian | Jumlah awal saat produk dibuat, sisa menurut tanggal lokal, pengurangan atomik oleh POS, baca publik | Pemilik membuat stok awal; POS Kasir mengurangi stok |
| POS | Item, kuantitas, total, pembayaran, kembalian, simpan atomik, riwayat hari ini | Kasir |
| Pesanan publik | Data pemesan, multi-item, alamat, geotag, jadwal, catatan, metode bayar/penerimaan | Pelanggan |
| Routing pesanan | Klasifikasi `intraday` vs `scheduled` dari tanggal lokal server | Sistem |
| Pesanan terjadwal | Antrean, detail, perubahan disetujui, status, prioritas jadwal terdekat | Pemilik |
| Pesanan intraday | Daftar dan detail pengajuan tanggal sama; tindakan petugas masih divalidasi | Kasir |
| Tracking & riwayat | Cek status terproteksi; riwayat `Diambil` read-only | Pelanggan / pemilik |
| Dashboard | 4 KPI dan **1 donut** status pesanan | Pemilik |
| Laporan penjualan | Agregasi transaksi, filter, barang terlaris, detail transaksi | Pemilik |
| Spreadsheet (P2) | Sinkronisasi keluar MySQL → Sheets, tautan lihat | Pemilik |

### 3.1 Pembatasan modul

- **Modul POS** tidak mengelola pesanan terjadwal milik pemilik.
- **Modul intraday** tidak menjadi dashboard kasir baru; halaman tersendiri dengan **bottom navigation** dua menu.
- **Modul laporan** tidak merekonsiliasi kas, mengukur selisih kas, atau mencatat hasil pencocokan.
- **Modul pesanan publik** tidak langsung menagih kartu/rekening atau memesan stok melalui payment gateway.

---

## 4. Role-based access control (RBAC)

| Aksi / halaman | Publik | Pemilik (`owner`) | Kasir (`cashier`) |
|---|:---:|:---:|:---:|
| Beranda, katalog, Kue Hari Ini | Ya | Ya | Ya |
| Ajukan pesanan dan cek status terverifikasi | Ya | Ya | Ya |
| Login sistem internal | Ya | Ya | Ya |
| Dashboard pemilik | Tidak | **Ya** | Tidak |
| Tambah/edit/nonaktifkan produk | Tidak | **Ya** | Tidak |
| Isi stok awal saat menambah produk / baca sisa stok | Tidak | **Ya** | Baca stok POS; penjualan mengurangi stok otomatis |
| Kelola pesanan terjadwal | Tidak | **Ya** | Tidak |
| Riwayat pesanan terjadwal | Tidak | **Ya** | Tidak |
| Laporan penjualan dan tautan Sheets | Tidak | **Ya** | Tidak |
| Input transaksi POS dan lihat transaksi kasir | Tidak | Tidak* | **Ya** |
| Daftar/detail intraday | Tidak | Tidak* | **Ya** |
| Mengubah status intraday | Tidak | Tidak* | **[VALIDASI D-01]** |

\* Baseline navigasi memisahkan pengalaman pemilik dan kasir. **Hak pengecualian operasional** jika pemilik juga bertindak sebagai kasir harus diputuskan sebelum dibuka, bukan otomatis diberikan berdasarkan kepemilikan role.

**Pemeriksaan wajib:** route, handler `POST`, AJAX/API, dan unduhan/export melakukan guard server-side. Tidak cukup dengan menyembunyikan menu. Default adalah **deny**. Respons: `401` jika belum login; `403` jika role tidak memiliki hak.

---

## 5. Rute web dan kontrak endpoint (usulan)

Routing berikut adalah **kontrak teknis awal**, bukan bukti endpoint sudah dibuat. `GET` halaman dapat merender PHP; request aksi memakai `POST`, respons JSON untuk interaksi `fetch()`, dan redirect untuk form tradisional.

### 5.1 Publik

| Metode | URL | Kegunaan | Proteksi |
|---|---|---|---|
| GET | `/` | Beranda | Publik |
| GET | `/katalog` | Katalog kue dapat dipesan | Publik |
| GET | `/kue-hari-ini` | Produk dan sisa stok harian | Publik |
| GET | `/pesanan` | Form pengajuan | Publik |
| POST | `/pesanan` | Simpan pengajuan sekali | CSRF, validasi, anti-spam, idempotensi |
| GET | `/pesanan/konfirmasi/{token}` | Konfirmasi setelah submit | Token acak yang aman; bukan ID numerik |
| GET | `/cek-pesanan` | Form cek status | Publik |
| POST | `/cek-pesanan` | Cari status dengan verifikasi yang disepakati | CSRF, throttle, minimisasi hasil |
| GET | `/api/katalog` | Data produk katalog (opsional Fetch) | Publik, hanya field aman |
| GET | `/api/kue-hari-ini` | Data produk/kuantitas harian (opsional Fetch) | Publik, hanya field aman |

### 5.2 Autentikasi internal

| Metode | URL | Kegunaan | Akses |
|---|---|---|---|
| GET | `/login` | Halaman login split-screen | Publik |
| POST | `/login` | Verifikasi username/password | CSRF, throttle |
| POST | `/logout` | Terminasi session | Internal, CSRF |

### 5.3 Pemilik

| Metode | URL | Kegunaan | Akses |
|---|---|---|---|
| GET | `/pemilik/dashboard` | KPI dan donut chart | owner |
| GET | `/pemilik/produk` | Daftar/filter produk | owner |
| POST | `/pemilik/produk` | Tambah produk | owner + CSRF |
| POST | `/pemilik/produk/{id}/ubah` | Edit produk | owner + CSRF |
| POST | `/pemilik/produk/{id}/nonaktifkan` | Nonaktif/hapus sesuai kebijakan historis | owner + CSRF |
| GET | `/pemilik/pesanan` | Antrean scheduled | owner |
| GET | `/pemilik/pesanan/{id}` | Detail terjadwal | owner |
| POST | `/pemilik/pesanan/{id}/status` | Perbarui status sesuai transisi sah | owner + CSRF |
| POST | `/pemilik/pesanan/{id}/ubah` | Perubahan rincian terotorisasi | owner + CSRF |
| GET | `/pemilik/riwayat-pesanan` | Hanya pesanan diserahkan/diambil | owner |
| GET | `/pemilik/riwayat-pesanan/ekspor` | Unduh XLSX riwayat dengan filter bulan/pencarian | owner |
| GET | `/pemilik/laporan-penjualan` | Tabel, agregasi, filter, grafik horizontal | owner |
| GET | `/pemilik/transaksi/{id}` | Detail transaksi/struk | owner |

### 5.4 Kasir

| Metode | URL | Kegunaan | Akses |
|---|---|---|---|
| GET | `/kasir/penjualan` | POS dan transaksi hari ini | cashier |
| POST | `/kasir/transaksi` | Simpan sale + item + stok atomik | cashier + CSRF + idempotensi |
| GET | `/kasir/transaksi/{id}` | Detail transaksi yang diizinkan | cashier |
| GET | `/kasir/pesanan-hari-ini` | Antrean intraday | cashier |
| GET | `/kasir/pesanan-hari-ini/{id}` | Detail intraday | cashier |
| POST | `/kasir/pesanan-hari-ini/{id}/status` | **Hanya setelah D-01 disetujui** | [VALIDASI] |

### 5.5 Standar respons untuk permintaan AJAX

- Respons sukses: HTTP `200`/`201` + `success`, `message`, `data`.
- Gagal validasi: `422` + daftar pesan error per field.
- Belum login / tanpa izin: `401` / `403`.
- Tidak ditemukan: `404` tanpa membuka data sensitif.
- Konflik stok, versi data, atau idempotensi: `409`.
- Gagal server: `500`, pesan umum; log rinci berada di server.
- Untuk HTML, tampilkan pesan kesalahan dekat field; untuk JSON, hindari HTML debug/stack trace.

Contoh bentuk JSON (data **simulasi**):

```json
{
  "success": false,
  "message": "Jumlah kue yang tersedia tidak mencukupi.",
  "errors": { "items.0.quantity": ["Sisa stok tersedia: 3 pcs."] }
}
```

Jangan mengirim `password_hash`, token session, detail kredensial, atau data pelanggan lain yang tidak diminta oleh halaman terkait.

---

## 6. Skema database MySQL — rancangan logis

### 6.1 Ketentuan umum

- Mesin tabel **InnoDB**, character set `utf8mb4`.
- Primary key: `BIGINT UNSIGNED AUTO_INCREMENT` pada tabel inti.
- Money: `DECIMAL(14,2)` atau integer rupiah **secara konsisten**; tidak memakai `FLOAT`/`DOUBLE` untuk uang.
- Jumlah: integer positif; stok sisa tidak negatif.
- Semua foreign key harus memiliki indeks yang sesuai.
- Waktu disimpan secara konsisten (disarankan UTC pada kolom timestamp), **ditampilkan dan dipakai untuk klasifikasi hari lokal dalam Asia/Makassar**.
- Setiap kode transaksi/pesanan **unik**. Identitas publik tidak bergantung pada ID urut dan bukan satu-satunya bukti kepemilikan pesanan.
- Data harga/nama produk di detail penjualan/pesanan adalah **snapshot historis**.

### 6.2 Tabel inti dan kolom

#### `users`

| Kolom | Jenis disarankan | Syarat |
|---|---|---|
| `id` | BIGINT UNSIGNED | PK |
| `name` | VARCHAR(120) | NOT NULL |
| `username` | VARCHAR(80) | UNIQUE, NOT NULL |
| `password_hash` | VARCHAR(255) | NOT NULL |
| `role` | ENUM('owner','cashier') atau VARCHAR + validasi | NOT NULL |
| `is_active` | BOOLEAN/TINYINT(1) | DEFAULT 1 |
| `created_at`, `updated_at` | DATETIME | NOT NULL |

Tidak menyimpan password asli. Data seed user demo **tidak** boleh digunakan pada production.

#### `product_categories`

`id` PK; `name` unik sesuai kebutuhan; `created_at`, `updated_at`.

#### `products`

| Kolom | Jenis disarankan | Syarat |
|---|---|---|
| `id`, `category_id` | BIGINT UNSIGNED | PK/FK |
| `name` | VARCHAR(160) | Wajib |
| `description` | TEXT NULL | Opsional |
| `unit` | VARCHAR(20) | Mis. `pcs`, `roll`, `loyang` |
| `price` | DECIMAL(14,2) | >= 0 |
| `image_path` | VARCHAR(255) NULL | Asset relatif yang telah diverifikasi |
| `is_active` | BOOLEAN | Default aktif |
| `is_daily_sale`, `is_orderable` | TINYINT, masing-masing 0/1 | **[DISETUJUI D-06]** kedua atribut independen dan dapat sama-sama aktif. |
| `created_at`, `updated_at` | DATETIME | Audit dasar |

**Keputusan D-06 (Fase 7B)** menetapkan produk dapat dijual harian sekaligus dipesan. Katalog memakai `is_orderable`. Kue Hari Ini memakai `is_daily_sale` dan catatan stok pada tanggal WITA berjalan. Kedua halaman hanya menampilkan produk aktif.

#### `daily_product_stocks`

`id`; `product_id` FK; `stock_date DATE`; `quantity_initial INT UNSIGNED`; `quantity_remaining INT UNSIGNED`; `created_at`, `updated_at`; **UNIQUE (`product_id`, `stock_date`)**. Satu baris mewakili stok produk harian yang tercatat, bukan ketersediaan fisik terverifikasi otomatis. Stok awal dibuat bersama produk. Setelah itu sisa stok hanya berubah atomik bersama transaksi POS; tidak ada koreksi manual melalui UI Pemilik.

#### `sales_transactions`

| Kolom | Jenis disarankan | Catatan |
|---|---|---|
| `id`, `transaction_no` | BIGINT PK, VARCHAR UNIQUE | Nomor unik |
| `cashier_id` | BIGINT FK `users` | Pencatat transaksi |
| `order_id` | BIGINT FK nullable, UNIQUE | Penjualan pesanan tertaut. Penjualan langsung tetap menggunakan NULL. |
| `payment_method` | ENUM('cash','qris') | Tunai/QRIS statis |
| `total` | DECIMAL(14,2) | Nilai valid hasil server |
| `amount_received`, `change_amount` | DECIMAL(14,2) NULL | QRIS memakai NULL. Tunai pesanan mencatat nominal penuh yang dikonfirmasi. |
| `sold_at` | DATETIME | Waktu transaksi |
| `status` | VARCHAR(30) | Hanya status sah yang diatur server |
| `idempotency_key` | VARCHAR(100) UNIQUE | Cegah POST ganda; rekomendasi |
| `created_at`, `updated_at` | DATETIME | Audit dasar |

**D-02/D-03 (Fase 7F).** Transaksi tertaut dengan status `completed` mencatat konfirmasi manual. `cashier_id` menyimpan petugas pencatat, termasuk Pemilik untuk pesanan terjadwal. Konfirmasi menggunakan total snapshot rincian dan mencatat waktu konfirmasi dalam UTC.

#### `sales_transaction_items`

`id`, `sales_transaction_id` FK, `product_id` FK nullable (untuk data historis bila produk nonaktif), `product_name_snapshot`, `unit_snapshot`, `unit_price`, `quantity`, `subtotal`.

#### `orders`

| Kolom | Jenis disarankan | Catatan |
|---|---|---|
| `id`, `order_no` | BIGINT PK, VARCHAR UNIQUE | Nomor pesanan internal/pelanggan |
| `customer_name` | VARCHAR(120) | Wajib |
| `customer_email` | VARCHAR(254) | Wajib sesuai desain terakhir |
| `address` | TEXT | Wajib sesuai form yang disetujui |
| `latitude`, `longitude` | DECIMAL(10,7) NULL | Hanya dari pilihan geotag valid |
| `order_placed_at`, `scheduled_at` | DATETIME | Dibandingkan berdasarkan tanggal WITA |
| `order_kind` | ENUM('intraday','scheduled') | Dihitung server |
| `fulfillment_method` | ENUM('pickup','delivery') | `delivery` bergantung D-05 |
| `payment_method` | ENUM('cash','qris') | Tidak = sudah lunas |
| `notes` | TEXT NULL | Satu catatan per pesanan |
| `status` | VARCHAR(32) | State machine tunggal, lihat §9 |
| `estimated_total` | DECIMAL(14,2) | Snapshot estimasi server |
| `created_at`, `updated_at` | DATETIME | Audit dasar |

#### `order_items`

`id`, `order_id` FK, `product_id` FK, `product_name_snapshot`, `unit_snapshot`, `unit_price`, `quantity`, `subtotal`. Mendukung multi-produk dan total dari snapshot harga saat pengajuan; jangan percaya nominal yang dikirim browser.

#### `order_status_logs`

`id`, `order_id`, `actor_user_id NULL` (sistem saat pengajuan), `from_status`, `to_status`, `reason NULL`, `created_at`. Gunakan log untuk menelusuri perubahan status, tidak untuk menyimpan rekonsiliasi kas.

#### `order_change_logs` [REKOMENDASI TEKNIS]

`id`, `order_id`, `actor_user_id`, `changed_fields_json` atau struktur audit yang setara, `created_at`. Mencatat perubahan **yang telah disetujui** atas jumlah/jenis/jadwal, tanpa menambah field baru di UI pelanggan.

#### Tabel tambahan bersyarat

| Tabel | Status | Tujuan |
|---|---|---|
| `order_access_tokens` | REKOMENDASI / D-07 | Token acak **di-hash**, kedaluwarsa/ditukar sesuai skema cek status yang dipilih |
| `idempotency_requests` | REKOMENDASI | Kunci unik request, jenis operasi, hasil awal, membantu retry aman |
| `stock_adjustment_logs` | Dipakai | Audit jumlah stok awal yang dicatat saat produk dibuat |
| `sheet_sync_jobs` | P2 / D-09 | Outbox sinkronisasi Sheets dengan jumlah retry dan error |
| `payment_proofs` | P2 / D-10 | Metadata unggahan bukti bayar (jika disetujui) |

Jangan membuat tabel hasil pencocokan penjualan-kas, selisih kas, atau laba rugi.

### 6.3 Indeks yang dibutuhkan

| Tabel | Indeks |
|---|---|
| `users` | UNIQUE `username` |
| `products` | `category_id`, `is_active`, kolom jenis penawaran yang dipilih |
| `daily_product_stocks` | UNIQUE (`product_id`,`stock_date`); indeks `stock_date` |
| `sales_transactions` | UNIQUE `transaction_no`; UNIQUE `idempotency_key`; (`sold_at`, `payment_method`); `cashier_id` |
| `sales_transaction_items` | `sales_transaction_id`, `product_id` |
| `orders` | UNIQUE `order_no`; (`order_kind`,`scheduled_at`); (`status`,`scheduled_at`); `order_placed_at` |
| `order_items`, `order_status_logs` | `order_id` dan foreign key terkait |
| `sheet_sync_jobs` (P2) | UNIQUE `sales_transaction_id` per tujuan sinkron, `status` |

### 6.4 Relasi data

```mermaid
flowchart LR
    U[users] --> ST[sales_transactions]
    C[product_categories] --> P[products]
    P --> DS[daily_product_stocks]
    ST --> SI[sales_transaction_items]
    P --> SI
    O[orders] --> OI[order_items]
    P --> OI
    O --> OL[order_status_logs]
    U --> OL
    O -. order_id nullable .-> ST
```

Relasi item dapat mempertahankan snapshot walaupun produk dinonaktifkan. **Nonaktifkan produk yang pernah memiliki transaksi** lebih aman daripada menghapus catatan historis dan melanggar foreign key.

---

## 7. Alur teknis penjualan harian (POS)

### 7.1 Kontrak input

- Frontend mengirim `product_id` + `quantity` untuk setiap item, `payment_method`, `amount_received` bila relevan, serta `idempotency_key` dan token CSRF.
- **Harga, subtotal, total, satuan dan jumlah kembalian dihitung ulang server** berdasarkan data produk pada saat penyimpanan; nilai UI hanya estimasi.
- Kuantitas wajib integer positif; product harus aktif, valid untuk penjualan harian, dan memiliki baris stok pada tanggal WITA saat transaksi.
- Item produk berulang dalam satu transaksi harus digabung atau ditolak secara deterministik.

### 7.2 Prosedur atomik saat `Simpan Transaksi`

1. Guard role `cashier`, validasi CSRF, dan idempotency key.
2. Validasi payload dan batas jumlah item; ambil tanggal **server WITA**.
3. Mulai transaksi InnoDB (`PDO::beginTransaction()`).
4. Kunci baris stok yang terkait (`SELECT ... FOR UPDATE`) **dengan urutan produk konsisten** untuk mengurangi risiko deadlock.
5. Validasi stok cukup **setelah baris dikunci**; validasi produk dan harga yang berlaku.
6. Hitung total dari harga server; validasi uang diterima untuk mode tunai dan aturan QRIS yang telah disetujui.
7. Buat transaksi (`sales_transactions`) beserta `sales_transaction_items`, gunakan nomor transaksi unik dan idempotency key unik.
8. Kurangi `quantity_remaining` secara kondisional agar tidak pernah menjadi negatif; bila satu item gagal, batalkan seluruh transaksi.
9. Commit. Kirim konfirmasi serta data transaksi terbaru.
10. Jika Google Sheets P2 aktif, tulis event outbox dalam transaksi yang sama dan lakukan sinkronisasi **setelah** commit; kegagalan Sheets **tidak membatalkan** penjualan MySQL.

**Jangan** mengurangi stok saat pelanggan melihat katalog, menekan `Pesan`, atau menyusun keranjang POS sebelum transaksi tersimpan.

### 7.3 Contoh logika SQL stok (ilustrasi, bukan skema final)

```sql
-- Dijalankan setelah baris stok dikunci di DALAM transaksi SQL.
UPDATE daily_product_stocks
SET quantity_remaining = quantity_remaining - :qty,
    updated_at = UTC_TIMESTAMP()
WHERE product_id = :product_id
  AND stock_date = :stock_date
  AND quantity_remaining >= :qty;
-- Pastikan rowCount() == 1, jika tidak ROLLBACK.
```

Gunakan parameter PDO terikat; jangan menggabungkan nilai input langsung ke SQL. Nomor transaksi dibuat berdasarkan generator server dengan UNIQUE constraint, bukan hanya angka urut di browser.

### 7.4 Tunai dan QRIS

- **Tunai:** kasir mengetik `amount_received`; `change_amount = amount_received - total`; tolak apabila `amount_received < total`.
- **QRIS statis:** tampilkan gambar QRIS resmi toko dari penyimpanan aman. **Menampilkan QR bukan konfirmasi pembayaran.** Proses pemeriksaan merchant/transaksi oleh petugas mengikuti D-02; jika belum diputuskan, jangan menandai transaksi lunas otomatis.
- Form `Uang Pembeli` pada mode QRIS pernah disepakati di prototype; semantik jumlah uang yang diterima/kembalian **perlu diselaraskan** dengan prosedur operasional sebelum dianggap valid dalam backend.

### 7.5 Mencegah pencatatan ganda

- Tombol simpan dinonaktifkan saat request berjalan **sebagai UX saja**, bukan satu-satunya pencegah.
- `idempotency_key` ditentukan sekali per draft transaksi, digunakan lagi saat retry; kunci sama tidak boleh menghasilkan dua transaksi.
- UNIQUE constraint DB mencegah transaksi duplikat pada request yang bersamaan.
- Bila idempotency key sama tetapi payload berbeda, respons `409`.
- Bila operasi gagal, stok dan transaksi harus tetap seperti sebelum operasi.
- Konfirmasi pembayaran pesanan memakai `order_id` unik tanpa pengurangan stok harian. Daftar POS penjualan langsung memakai `order_id IS NULL`.

---

## 8. Alur teknis pengajuan pesanan pelanggan

### 8.1 Field form berdasarkan keputusan UI terakhir

| Field | Input/format | Validasi dasar |
|---|---|---|
| Nama | Text | Wajib, trim, panjang wajar |
| Email | `type=email` | Wajib, validasi server email |
| Alamat lengkap | Text/textarea | Wajib, tanpa memasukkan alamat fiktif otomatis |
| Geotag | Pilih titik peta | Lat −90..90, lon −180..180; wajib/opsional harus sesuai keputusan final form |
| Rincian kue | Dropdown multi-item | Minimal satu jenis, `product_id` valid dan dapat dipesan |
| Jumlah | Stepper/input integer | >= 1, unit dari produk |
| Jadwal pesanan | Date + time | Waktu lokal WITA, tanggal lampau ditolak |
| Catatan | Textarea | Opsional, panjang dibatasi |
| Pembayaran | Tunai / QRIS statis | Wajib memilih salah satu; **tidak otomatis lunas** |
| Penerimaan | Diambil / Diantar | Opsi Diantar masih **D-05** |

Tidak membuat input **nomor WhatsApp** atau patokan alamat terpisah pada baseline form terakhir; jangan menambahkannya diam-diam. Email tidak dianggap otomatis terverifikasi hanya karena valid secara sintaks.

### 8.2 Prosedur server pengajuan

1. Terapkan CSRF, rate limit/anti-spam, validasi identitas & field.
2. Ambil **waktu sekarang** dari server dengan zona WITA; tafsir jadwal input sebagai WITA secara konsisten.
3. Validasi tanggal/jam tidak lampau; jadwal di luar jam operasional biasa **07.00–13.00 WITA** diberi peringatan/pemeriksaan sesuai BR-15 (bukan otomatis dijanjikan).
4. Validasi item terhadap produk yang bisa dipesan, ambil harga dari database dan hitung `estimated_total` server.
5. Tentukan `order_kind` berdasarkan tanggal lokal:
   - tanggal pengajuan = tanggal jadwal → `intraday` (antrean kasir);
   - tanggal jadwal > tanggal pengajuan → `scheduled` (antrean pemilik);
   - tanggal jadwal < tanggal pengajuan → tolak.
6. Simpan pesanan, item snapshot, dan status awal dalam **satu transaksi database**; tidak mengurangi stok harian saat sekadar mengajukan.
7. Hasilkan `order_no` unik serta token konfirmasi/akses yang aman **setelah** penyimpanan sah.
8. Tampilkan halaman konfirmasi dan cara cek status tanpa membuat akun.
9. **Intraday tidak masuk daftar konfirmasi pemilik**, tetapi pengajuannya belum berarti disetujui kasir.

### 8.3 Pseudocode klasifikasi (semantik tanggal)

```php
$tz = new DateTimeZone('Asia/Makassar');
$placedAtLocal = new DateTimeImmutable('now', $tz);
$scheduledLocal = DateTimeImmutable::createFromFormat(
    '!Y-m-d H:i', $dateInput . ' ' . $timeInput, $tz
);
// Validasi juga hasil getLastErrors(), format dan round-trip tanggal/waktu.
// Timestamp jadwal tidak boleh lebih kecil dari sekarang.
$kind = $scheduledLocal->format('Y-m-d') === $placedAtLocal->format('Y-m-d')
    ? 'intraday' : 'scheduled';
```

Pseudocode ini mengilustrasikan klasifikasi saja; wajib menangani error parsing, validasi jam, dan timezone secara nyata. Waktu database boleh disimpan UTC, tetapi **jangan** membandingkan tanggal UTC untuk menentukan intraday.

### 8.4 Perubahan pesanan dan konsistensi estimasi

- Perubahan produk, jumlah, atau jadwal hanya dilakukan oleh petugas sesuai kewenangan yang disetujui.
- Simpan **snapshot sebelum/sesudah** di audit perubahan beserta actor dan waktu.
- Perbarui total estimasi dengan harga sesuai kebijakan perubahan; perubahan tarif historis tidak mengubah data lama secara diam-diam.
- Jika jadwal berubah lintas hari, klasifikasi/antrean perlu ditinjau sesuai kebijakan sebelum perubahan disimpan; jangan memindahkan tanggung jawab kasir/pemilik tanpa jejak.

---

## 9. Status pesanan, riwayat, dan konflik istilah

### 9.1 State machine backend — **usulan yang perlu validasi**

PRD memakai label berbeda pada antrean pemilik dan kasir. Untuk mencegah dua mekanisme yang bertentangan, **direkomendasikan** satu rangkaian state backend:

```text
submitted → processing → ready → handed_over
    |           |         |
    +----- [jalur perubahan/penolakan hanya jika disetujui] ----+
```

| State backend usulan | Label pemilik (scheduled) | Label kasir (intraday) | Catatan |
|---|---|---|---|
| `submitted` | Menunggu Konfirmasi | Menunggu Disiapkan* | *Tidak berarti otomatis diterima; perlu pemeriksaan kasir* |
| `processing` | Diproses | **[Perlu keputusan apakah tampil]** | Petugas sudah mulai menangani |
| `ready` | Selesai (siap diambil) | Siap Diambil | Barang siap diserahterimakan |
| `handed_over` | Diambil | Selesai Diambil | Riwayat setelah benar-benar diserahkan |

**[VALIDASI D-01]** Desain kasir memperlihatkan tiga status, sementara backend mungkin memerlukan `processing` untuk alur yang dapat diaudit. Jangan menghilangkan pemeriksaan kasir atau langsung melompat ke `ready` hanya demi mengikuti screenshot. Mapping di atas adalah rancangan sementara, **bukan keputusan bisnis final**.

**[VALIDASI D-05]** Jika diantar, label `Diambil` dan mekanisme serah terima harus disesuaikan setelah prosedur antar dikonfirmasi. Jangan mencatat "telah diambil" untuk pesanan yang belum benar-benar diserahkan.

### 9.2 Aturan peralihan minimum

1. Saat pengajuan tersimpan, status awal tercatat beserta event system.
2. Hanya aktor berwenang dapat memajukan status sesuai antrean miliknya.
3. Peralihan ditolak bila state sudah berubah oleh request lain; gunakan lock atau optimistic version sesuai implementasi.
4. Catat `from_status`, `to_status`, actor, waktu dan alasan bila perlu.
5. `handed_over` **hanya setelah** penyerahan tercatat; tidak berdasarkan jam yang sudah lewat.
6. Riwayat Pemilik menampilkan `handed_over` sebagai read-only; perlu aturan retensi dan pembatalan apabila kemudian disetujui.

### 9.3 Penanganan pesanan yang tidak terpenuhi

**[VALIDASI D-04]** Untuk stok atau waktu tidak memungkinkan, tidak boleh menjanjikan pemenuhan otomatis. Alur alternatif (tolak/minta ubah jadwal/diskusikan pelanggan) **belum disetujui**; antarmuka dan kode status tambahannya tidak boleh dianggap wajib pada MVP hingga ada keputusan operasional.

---

## 10. Pelacakan tanpa akun dan privasi

Pengajuan membutuhkan cara agar pelanggan mengetahui status tanpa login, tetapi **nomor pesanan urut saja tidak cukup** untuk membuka nama, email, alamat, geotag, ataupun rincian pembayaran.

**[REKOMENDASI TEKNIS untuk D-07]:** gunakan token akses acak yang kuat, disimpan dalam bentuk hash di database; tampilkan token sekali di halaman konfirmasi, beri kemungkinan verifikasi tambahan sesuai keputusan akhir. Alternatif kombinasi nomor pesanan + email harus dilengkapi mitigasi brute force, rate limit, dan minimisasi informasi.

- Token harus dibuat dengan CSPRNG (`random_bytes()`), bukan `uniqid()` atau nomor transaksi.
- URL token boleh membuka **status minimal** dengan kontrol ketat; detail pribadi tidak ditaruh dalam query string ataupun respons terbuka.
- Batasi jumlah percobaan dan jangan menunjukkan apakah email tertentu terdaftar.
- Jangan mengirim token atau data pribadi ke log akses, analytics, atau link pihak ketiga tanpa kebutuhan.
- Kebijakan kedaluwarsa, rotasi token, dan penyimpanan data pribadi **[VALIDASI]** perlu ditetapkan sebelum production.

---

## 11. Perhitungan dashboard dan laporan penjualan

### 11.1 Sumber data

- **Penjualan Tercatat** dan **Transaksi Hari Ini** dihitung dari `sales_transactions` yang sah; jangan menghitung form pesanan masuk sebagai penjualan.
- **Produk Terjual Terbanyak** dihitung dari `sales_transaction_items` yang tergabung dengan transaksi sah, memakai agregasi quantity, **bukan perkiraan popularitas**.
- **Status Pesanan** donut dihitung dari data `orders` menurut status backend, lalu dipetakan ke 4 label pemilik; jangan menggandakan status kasir dan pemilik.
- Filter laporan berdasarkan tanggal/waktu WITA dan metode `cash` / `qris`.
- Daftar transaksi dan agregat harus memakai definisi status transaksi yang **sama** agar KPI, total, dan jumlah baris konsisten.

### 11.2 Contoh bentuk query laporan (ilustratif)

```sql
-- Batas waktu disiapkan server (awal inklusif, akhir eksklusif).
SELECT COUNT(*) AS transaction_count,
       COALESCE(SUM(total), 0) AS recorded_sales
FROM sales_transactions
WHERE sold_at >= :start_utc
  AND sold_at < :end_utc
  AND status = :reportable_status;
```

**Penting:** tanggal dari `Hari Ini` diterjemahkan menjadi rentang WITA lalu dikonversi ke UTC apabila timestamp disimpan UTC. Jangan membuat rentang hanya dari jam lokal database tanpa aturan timezone.

### 11.3 Komponen visual final

- Dashboard pemilik: empat kartu KPI dan **satu donut chart**. **Dilarang** menambah grafik Tren Penjualan, Jadwal Pengambilan Terdekat, atau panel Perlu Konfirmasi yang sudah dihapus.
- Laporan Penjualan: dua KPI, **horizontal bar chart Produk Terjual Terbanyak**, filter, tabel detail transaksi, pagination. Grafik laporan tersebut **bukan** grafik tren waktu di dashboard.
- Tautan `Lihat Spreadsheet` di atas kolom Total/Aksi: **[P2]** jangan tampil seolah telah sinkron jika belum dihubungkan.

### 11.4 Tidak ada modul pencocokan kas

Pemilik melakukan pembandingan penjualan dan kas **secara manual di luar aplikasi**. Sistem **tidak** menghitung selisih antara uang kas fisik dan penjualan serta **tidak** menyimpan hasil pencocokan. Jangan membuat tabel, form, endpoint, atau KPI untuk reconciled/unreconciled cash.

---

## 12. Kontrak UI/UX dan rendering halaman

### 12.1 Tampilan pemilik

- Sidebar kiri `#184C3A`, active state krem `#F4F0E8`, expandable/collapsible dan profil pemilik di bawah.
- **Lima menu:** Dashboard, Kelola Produk, Kelola Pesanan, Riwayat Pesanan, Laporan Penjualan.
- Kelola Produk: search, kategori, filter jenis **Penjualan/Pesanan** satu dropdown, kolom **Stok**, aksi **Edit/Hapus**, modal tambah/edit **di tengah**.
- Kelola Pesanan: jadwal terdekat lebih dahulu dan detail pesanan; riwayat final **read-only**.

### 12.2 Tampilan kasir

- Tidak ada sidebar; header logo toko dan kasir.
- Dua menu **bottom navigation**: `Penjualan` (aktif pada POS) dan `Pesanan` (aktif pada intraday).
- POS: grid produk, panel transaksi dengan pengatur kuantitas seragam, tunai/QRIS, kembalian, daftar transaksi harian.
- Intraday: kartu jumlah/status, pencarian, tanggal, tabel pesanan dan tombol `Lihat` untuk detail.
- Pada layout fixed/sticky, berikan padding bawah supaya navbar tidak menutup tabel/tombol.

### 12.3 Tampilan pelanggan

- Navbar pil horizontal **Beranda / Kue Hari Ini / Pesanan**; tidak ada sidebar, login ataupun registrasi.
- Beranda: hero foto, **jam operasional hanya di sini**, section **Sekilas Tentang Toko**, katalog preview, alamat umum dan kontak WA bila valid.
- Katalog Semua Kue: produk **yang dapat dipesan/dibuat**, tidak menampilkan stok harian.
- Kue Hari Ini: produk penjualan hari itu dengan jumlah yang tercatat; **tanpa** panel jam operasional dan footer kontak.
- Form Pesanan: nama, email, alamat, geotag, rincian multi-kue, jadwal, catatan, tunai/QRIS, diambil/diantar, ringkasan dan tombol **Pesan Sekarang**.
- Jangan memakai screenshot antarmuka sebagai gambar hero atau foto produk. Aset produk harus sesuai nama kue.

### 12.4 Token desain

| Token | Nilai |
|---|---|
| Primary green | `#184C3A` |
| Deep green | `#0B3D2B` |
| Background | `#FCFBF7` |
| Cream / active | `#F4F0E8` |
| Text | `#25302B` |
| Accent | `#C47A35` |
| Border | `#E4E5DF` |
| UI typography | Plus Jakarta Sans / Inter |
| Hero publik/login | Playfair Display atau serif elegan |

### 12.5 State UI yang minimal

- **Default, hover, focus, disabled, loading, success, error, empty** pada komponen relevan.
- Validasi form memiliki pesan spesifik dan terhubung ke field (`label`, `aria-describedby`).
- Modal dapat ditutup dengan tombol yang jelas, mengelola fokus keyboard, dan tidak membiarkan konten di belakang interaktif tanpa kontrol.
- Harga/jumlah di browser boleh responsif, tetapi **backend menghitung ulang**.
- Hindari pemanggilan Fetch yang mengubah data hanya karena page refresh atau hover.

---

## 13. Validasi, keamanan, dan perlindungan data

### 13.1 Validasi input server

| Input | Aturan yang disarankan |
|---|---|
| Username | Required, format dibatasi, panjang maksimal ditentukan |
| Password | Required; tidak dibocorkan lewat log/URL |
| Nama pelanggan | Trim; panjang 2–120 karakter (contoh usulan) |
| Email | Validasi format dan panjang maksimal 254 karakter; tidak menyiratkan kepemilikan email |
| Alamat | Required; panjang dibatasi; hanya tampil ke petugas berwenang |
| Latitude/longitude | Parse numerik dalam rentang sah, simpan hanya pilihan benar |
| Produk | ID ada, aktif, dan sesuai penawaran (sale/order) |
| Jumlah | Integer positif, batas wajar server, cek stok saat POS commit |
| Tanggal/jam | Format ketat; timezone WITA; tanggal lampau ditolak |
| Pembayaran | Pilihan eksplisit `cash` atau `qris` |
| Penerimaan | `pickup` atau `delivery`, dengan pembatasan D-05 |
| Catatan | Opsional, batas panjang; output HTML di-escape |
| Foto | MIME/ukuran/dimensi divalidasi di server, nama acak, tidak executable |

Panjang field di atas adalah **usulan teknis**, bukan kebijakan bisnis yang sudah disetujui. Hindari membangun fitur berbeda hanya untuk menyiasati validasi.

### 13.2 Kontrol keamanan wajib

1. **SQL Injection:** semua query dengan parameter PDO; identifier dinamis berasal dari allowlist, bukan input bebas.
2. **XSS:** escape output HTML (`htmlspecialchars` dengan UTF-8) dan jangan menaruh teks pengguna ke `innerHTML` tanpa sanitasi.
3. **CSRF:** token server untuk semua POST/perubahan state (termasuk AJAX); cookie session bukan satu-satunya pengaman.
4. **Session:** session ID baru setelah login (`session_regenerate_id(true)`), `HttpOnly`, `SameSite`, `Secure` ketika HTTPS; logout menghancurkan state session.
5. **Brute force:** throttling login, pengajuan publik, dan cek status; error login umum.
6. **RBAC/IDOR:** guard role dan kepemilikan/otorisasi akses setiap detail/transaksi; jangan hanya mengecek ID ada.
7. **File upload:** validasi dengan `finfo_file`/decoder, batas ukuran, penamaan acak, nonaktifkan eksekusi skrip di direktori unggahan.
8. **Konfigurasi rahasia:** `.env`/password DB/API token tidak berada di document root dan tidak dikomit ke repository.
9. **HTTPS:** wajib untuk penggunaan online termasuk tunnel; cookie `Secure` sesuai konteks koneksi/proxy tepercaya.
10. **Kesalahan:** jangan tampilkan stack trace, SQL, DSN, path internal, atau isi email/alamat pada pesan publik.
11. **Audit:** log perubahan status/harga/stok yang relevan tanpa mencatat password, QR secret, CSRF token, atau hasil rekonsiliasi kas.
12. **Privasi:** data alamat dan geotag tidak ditampilkan pada laporan umum/pelanggan lain; batasi retensi dan backup berizin.

### 13.3 Upload QRIS opsional [P2]

Jika D-10 disetujui: hanya file gambar JPG/PNG (atau format lain yang disetujui), **maksimal 5 MB**, periksa MIME konten dan dimensi, simpan file di path aman, buat tautan akses terotorisasi, dan tetapkan verifikasi manual petugas. **Form final saat ini tidak mewajibkan upload.**

---

## 14. Non-functional requirements (NFR) dan kriteria teknis

| ID PRD | Implementasi/kriteria pemeriksaan |
|---|---|
| NFR-01 Responsivitas | Desktop internal 1440 px; publik nyaman pada ponsel ±390 px; tidak ada horizontal overflow yang tidak diperlukan. |
| NFR-02 Keterbacaan | Label input jelas, ukuran tombol cukup untuk interaksi, pesan status tidak hanya berupa warna. |
| NFR-03 Konsistensi | Layout per peran memakai template; komponen dan token CSS dipakai ulang. |
| NFR-04 Keamanan | Auth/session, CSRF, PDO, role guard, rate limit, HTTPS dan upload aman. |
| NFR-05 Privasi | Cek status terlindungi, field pribadi tidak tersaji lewat endpoint publik massal. |
| NFR-06 Integritas | Transaksi atomik dan idempotency terhadap klik ganda/retry; stok tidak negatif. |
| NFR-07 Ketahanan Sheets | Kegagalan Sheets (jika P2) tidak menghilangkan transaksi MySQL; retry tidak menggandakan baris. |
| NFR-08 Zona waktu | Semua UI WITA dan logika tanggal server konsisten. |
| NFR-09 Media | Gambar produk relevan dan teroptimasi; fallback jika media gagal dimuat. |
| NFR-10 Aksesibilitas | Keyboard, focus indicator, label, teks error, modal dan navbar dapat digunakan. |

**Target kinerja kuantitatif** (misalnya p95 latensi atau jumlah pengguna bersamaan) belum ditetapkan PRD karena tidak ada baseline pengukuran. Ukur selama pengujian, jangan mengklaim angka tanpa data.

---

## 15. Integrasi tambahan [P2] dan kegagalan layanan

### 15.1 Google Sheets untuk laporan

Rencana alur **satu arah** dari **MySQL → layanan PHP server-side → Google Sheets** bila D-09 disetujui. **MySQL tetap sumber data utama.**

1. Transaksi penjualan sah di-commit ke MySQL.
2. Tulis record outbox/sync job dengan referensi transaksi unik.
3. Worker sederhana/cron PHP mencoba menulis/memperbarui baris Sheets dengan `transaction_no` sebagai kunci deduplikasi.
4. Catat waktu/status sync dan retry terbatas; credential/API secret hanya di server.
5. Tombol **Lihat Spreadsheet** tampil sebagai tautan hanya setelah URL yang sah dikonfigurasi dan hak pemilik terverifikasi; jika belum, tampilkan status belum tersedia, bukan tautan palsu.

Hal yang belum final: kepemilikan file Sheet, siapa yang boleh melihat/mengedit, refresh interval, satu/dua arah, kebutuhan SDK versus cURL, dan kebijakan akses data pelanggan. **Jangan** mengirim alamat, email, atau geotag tanpa kebutuhan yang jelas.

### 15.2 OpenStreetMap/Leaflet

- Menampilkan peta dan memilih koordinat; simpan lat/long hanya setelah pilihan pengguna.
- Harus ada penanganan kondisi peta gagal dimuat; form alamat tetap jelas.
- Gunakan tile provider sesuai kebijakan penggunaan/atribusi saat deployment; jangan mengasumsikan layanan tile publik cocok untuk traffic produksi tanpa batas.
- Jangan meminta Google Maps API key berbayar sebagai prasyarat.

### 15.3 WhatsApp, foto, QRIS statis

- Nomor WhatsApp resmi dan koordinat toko belum boleh direkayasa; aktifkan tautan setelah diverifikasi.
- Foto hero/katalog hanya asset valid dengan rasio dan alternative text yang sesuai.
- QRIS statis wajib menggunakan gambar resmi dari toko; desain placeholder tidak boleh dianggap kode pembayaran produksi.

---

## 16. Logging, backup, dan deployment

### 16.1 Konfigurasi runtime

Contoh nama variabel **tanpa nilai rahasia**:

```dotenv
APP_ENV=local
APP_DEBUG=false
APP_URL=https://contoh-domain-valid
APP_TIMEZONE=Asia/Makassar
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=berkat_ikhtiar
DB_USERNAME=isi_di_server
DB_PASSWORD=isi_di_server
SESSION_SECURE_COOKIE=true
# GOOGLE_SHEETS_* hanya jika integrasi P2 disetujui
```

`.env.example` adalah daftar variabel, bukan tempat password sebenarnya. Jangan mengaktifkan `APP_DEBUG=true` pada sistem yang bisa diakses pengguna luar.

### 16.2 Log

- Log error aplikasi, gagal autentikasi (tanpa password), konflik stok, percobaan akses ditolak, kegagalan sinkronisasi P2.
- Log perubahan status pesanan beserta actor dan waktu.
- Jangan log alamat/geotag/email lengkap kecuali diperlukan untuk incident terbatas dan diatur aksesnya.
- Pisahkan log development dan production; lakukan rotasi dan batasi izin file.

### 16.3 Backup dan pemulihan

- Backup database MySQL secara berkala dengan pembatasan akses dan enkripsi bila memungkinkan.
- Backup foto/berkas unggahan penting secara terpisah; database saja belum tentu memuat file.
- Uji **restore** setidaknya sekali sebelum go-live; pencadangan tanpa verifikasi restore belum memadai.
- Frekuensi backup/retensi disepakati dengan pemilik sesuai kebutuhan operasional.

### 16.4 Alur deployment

1. Siapkan PHP, ekstensi `pdo_mysql`, MySQL InnoDB, dan server web HTTPS.
2. Konfigurasi document root ke `public/`; masukkan konfigurasi rahasia di luar folder publik.
3. Jalankan `schema.sql`; jalankan `seed_demo.sql` **hanya** di development/test.
4. Buat akun internal menggunakan skrip seed aman dengan password di-hash dan kredensial yang kemudian diganti.
5. Periksa session cookie, CSRF, kontrol akses lintas role, izin file, dan backup.
6. Uji alur POS, stok, pesanan, laporan, dan pengisian peta pada perangkat yang ditargetkan.
7. Jika menggunakan Cloudflare Tunnel untuk demo, jangan publikasikan MySQL/port admin; tetap gunakan autentikasi dan pengaturan host/proxy yang aman.

---

## 17. Tahapan pembangunan yang dapat diberikan ke Codex

| Fase | Ruang pengerjaan | Kriteria selesai / keluaran |
|---|---|---|
| **0. Konsolidasi** | Finalisasi D-01/D-02/D-03/D-05/D-07 dan daftar data asli; audit desain | Keputusan kritis tertulis dan PRD/TRD konsisten |
| **1. Fondasi** | Project PHP Native, router, PDO, config, layout, error handling, CSRF/session/RBAC | Login pemilik/kasir dan route guard berjalan |
| **2. Produk & stok** | Kategori, produk, stok harian, foto, filter owner & publik | CRUD dan jumlah harian konsisten |
| **3. POS** | Grid, panel item, input manual nominal tunai, QRIS, simpan atomik, riwayat harian | Transaksi sekali, stok tidak negatif, gagal rollback |
| **4. Pelanggan** | Beranda, katalog, Kue Hari Ini, form, peta, ringkasan | Pengajuan aman dan menghasilkan kode sesudah commit |
| **5. Pesanan** | Routing intraday/scheduled, antrean kasir/pemilik, detail, status, log, riwayat | Pemisahan role benar, tidak ada penerimaan otomatis |
| **6. Ringkasan & laporan** | Dashboard 4 KPI + donut, laporan transaksi, produk terlaris | Data agregat konsisten dengan transaksi |
| **7. Integrasi P2** | Sheets/unggah bukti/custom/antar setelah validasi | Implementasi hanya sesuai persetujuan terbaru |
| **8. Black Box & rilis** | Skenario uji, regresi, akses, backup, demo | Bukti pengujian dan seluruh temuan kritis ditangani |

### 17.1 Aturan pengerjaan untuk asisten coding

1. Baca `prd.md` dan `trd.md` sebelum memodifikasi aplikasi.
2. Kerjakan **satu modul/fase per perubahan**; jangan mengaktifkan modul P2 tanpa persetujuan.
3. Tulis struktur file, perubahan SQL, route, izin role, dan skenario uji yang terdampak.
4. Gunakan `seed_demo.sql` dan label data demo; jangan menanam contoh harga/nama sebagai data nyata.
5. Jangan mengubah layout yang disetujui kecuali ada permintaan desain baru.
6. Jangan mencampur akun publik dengan pemilik/kasir; pelanggan tetap tanpa akun.
7. Implementasi aksi yang mengubah status/kas/produk harus selalu tervalidasi server.
8. Setiap perubahan schema disertai skrip SQL yang dapat dipahami dan rencana migrasi/manual upgrade; jangan menimpa database produksi dengan seed.

---

## 18. Matriks keterlacakan PRD → TRD

| FR PRD | Modul / bagian teknis | Prioritas |
|---|---|---|
| FR-01 Login internal | §4, §5.2, §13 | P0 |
| FR-02 Guard session/role | §4, §13 | P0 |
| FR-03 Produk CRUD | §3, §5.3, §6.2 | P0 |
| FR-04 Stok harian | §6.2, §7 | P0 |
| FR-05 POS items | §7.1, §12.2 | P0 |
| FR-06 Total/tunai/QRIS | §7.3–7.4 | P0 |
| FR-07 Simpan atomik | §7.2, §7.5 | P0 |
| FR-08 Riwayat transaksi kasir | §5.4, §12.2 | P0 |
| FR-09 Kue Hari Ini | §5.1, §6.2, §12.3 | P0 |
| FR-10 Katalog | §5.1, §12.3 | P0 |
| FR-11 Form pesanan | §8.1 | P0 |
| FR-12 Ringkasan & validasi | §8.2, §12.5 | P0 |
| FR-13 Persist/nomor/klasifikasi | §6.2, §8.2–8.3 | P0 |
| FR-14 Kelola terjadwal | §4, §5.3, §9 | P0 |
| FR-15 Antrean intraday | §4, §5.4, §8.2, §9 | P0 |
| FR-16 Detail internal | §5.3–5.4, §12 | P1 |
| FR-17 Konfirmasi & cek status | §5.1, §8.2, §10 | P0 |
| FR-18 Riwayat diserahkan | §5.3, §9.2 | P1 |
| FR-19 Laporan penjualan | §11 | P0 |
| FR-20 Dashboard pemilik | §11.3, §12.1 | P1 |
| FR-21 Navigasi peran | §12.1–12.3 | P1 |
| FR-22 Spreadsheet | §15.1 | P2 |
| FR-23 Custom kue | §1.2, §19 | P2 |
| FR-24 Bukti QRIS | §13.3 | P2 |

---

## 19. Skenario pengujian teknis dan Black Box

Metode evaluasi formal aplikasi mengikuti **Black Box Testing** yang ditetapkan pada PRD. Unit test/integration check boleh dipakai pengembang sebagai kontrol kualitas internal bila perlu, namun **tidak** mengganti metode uji skripsi tanpa keputusan terbaru.

| ID | Kasus / kondisi | Ekspektasi |
|---|---|---|
| BB-01 | Login owner valid | Redirect ke Dashboard Pemilik; sidebar 5 menu |
| BB-02 | Login cashier valid | Redirect POS; bottom nav Penjualan aktif |
| BB-03 | Login salah/akses URL silang | Ditolak dengan pesan umum/HTTP 403; tanpa kebocoran data |
| BB-04 | Produk tambah/edit | Tersimpan, harga/satuan/jenis/kategori tepat |
| BB-05 | POS stok kurang | Simpan ditolak, transaksi tidak terbuat, stok tidak negatif |
| BB-06 | Tunai/input manual | Total, nilai diterima, kembalian sesuai |
| BB-07 | QRIS statis | QR resmi dapat ditampilkan; tidak otomatis terverifikasi |
| BB-08 | Simpan POS | Satu transaksi, stok berkurang tepat, laporan berubah |
| BB-09 | Publik Kue Hari Ini | Jumlah harian valid; stok 0 diberi label Habis |
| BB-10 | Katalog | Produk orderable tampil tanpa stok harian |
| BB-11 | Form beberapa produk | Tambah/hapus/ubah jumlah menghitung ulang estimasi |
| BB-12 | Geotag | Koordinat mengikuti titik pilihan, preview sesuai, tanpa koordinat palsu |
| BB-13 | Intraday | Tanggal pengajuan = jadwal → antrean kasir saja |
| BB-14 | Scheduled | Tanggal jadwal berikutnya → antrean pemilik saja |
| BB-15 | Cek status | Akses sah menampilkan status, token tidak sah tidak membuka data lain |
| BB-16 | Status & riwayat | Riwayat hanya pesanan yang benar-benar telah diserahkan |
| BB-17 | Laporan | KPI, tabel, produk terjual menghitung transaksi yang sama tanpa dobel |
| BB-18 | Navigasi | Active state per peran benar, URL lintas peran ditolak |
| BB-19 | Sheets jika aktif | Sync retry idempotent; MySQL tetap tersimpan saat API gagal |
| BB-20 | Ponsel | Form/katalog responsif, modal/tombol dapat diakses |
| T-01 | Klik `Simpan` dua kali cepat | Hanya satu transaksi/stok turun sekali |
| T-02 | Dua request POS stok terakhir bersamaan | Paling banyak jumlah yang tersedia dapat terjual; tidak negatif |
| T-03 | Harga produk berubah setelah pesanan historis | Harga snapshot transaksi/pesanan lama tetap |
| T-04 | Boundary 23:59/00:00 WITA | Klasifikasi menggunakan tanggal lokal server dengan tepat |
| T-05 | Perubahan status bersamaan | Tidak ada lost update; log konsisten |
| T-06 | HTTP 500/DB error saat POS | Transaksi rollback, tidak ada item/stock partial |
| T-07 | Coba akses detail pesanan orang lain tanpa hak | Tidak membuka data pribadi |
| T-08 | File upload salah jenis/besar (jika aktif) | Ditolak tanpa menyimpan file executable |

**Bukti hasil uji:** tabel kasus, data awal, langkah, hasil aktual, hasil yang diharapkan, status lulus/gagal, tanggal pengujian, dan screenshot/log yang relevan (tanpa mengekspos data sensitif).

### 19.1 Definition of Done

Fitur dinyatakan selesai jika:

- [ ] UI sesuai desain final dan menampilkan state loading/error/empty.
- [ ] Route, controller, service dan query dipisah dengan jelas.
- [ ] Validasi server, session/role guard, CSRF, dan output escaping sesuai.
- [ ] Transaksi dan stok konsisten setelah normal flow, retry, dan error.
- [ ] Tidak membocorkan data pribadi ke endpoint publik.
- [ ] Menggunakan data nyata dari database untuk UI, bukan hardcode demo pada production.
- [ ] Skenario Black Box yang relevan lulus dan terdokumentasi.
- [ ] Tidak menambahkan fitur luar cakupan atau rekonsiliasi kas.

---

## 20. Daftar keputusan yang masih terbuka (diadopsi dari PRD v1.1)

| ID | Prioritas | Hal yang perlu persetujuan | Implikasi teknis |
|---|---|---|---|
| **D-01** | Tinggi | Kasir intraday hanya lihat atau dapat menerima/mengubah status/menyerahkan? | RBAC, tombol modal, state machine, audit |
| **D-02** | Disetujui pada Fase 7F | Tunai dan QRIS dikonfirmasi manual oleh petugas sesuai antrean. Pelanggan memilih waktu pembayaran. | Simpan `orders.payment_timing` dan tampilkan status pembayaran terpisah. |
| **D-03** | Disetujui pada Fase 7F | Konfirmasi pembayaran, bukan penyerahan, mencatat satu penjualan per pesanan. | Kunci unik `order_id`, snapshot item, dan pencatatan atomik tanpa perubahan stok. |
| **D-04** | Tinggi | Pesanan di luar jam operasional / permintaan tak tersedia | Kebijakan persetujuan/penjadwalan atau penolakan |
| **D-05** | Tinggi | Layanan Diantar aktif? Siapa menyerahkan dan bagaimana status akhir? | Validasi form, label status, akses geotag |
| D-06 | **[DISETUJUI]** | Produk dapat sekaligus Penjualan dan Pesanan. | `is_daily_sale` dan `is_orderable` independen. |
| D-07 | Sedang | Verifikasi cek status tanpa akun | Token akses, lifetime, minimisasi data |
| D-08 | Sedang | Perubahan pesanan dan custom kue | Audit perubahan, bentuk pengajuan |
| D-09 | Sedang | Spreadsheet: pemilik, izin, arah dan frekuensi sinkron | Outbox/cron/API/credential |
| D-10 | Sedang | Apakah bukti QRIS perlu diunggah? | Form, upload aman, pemeriksaan manual |
| D-11 | Sedang | Metode penelitian final (Prototype vs Waterfall) | Konsistensi penulisan BAB; bukan perubahan stack |
| D-12 | Sedang | Kontak WA, koordinat toko, foto dan harga resmi | Konfigurasi data production |

> **Kebijakan:** keputusan tinggi yang memengaruhi pencatatan uang, stok, dan kewenangan petugas **harus diputuskan sebelum alur terkait dirilis**. Sementara belum diputuskan, gunakan mock data/design state yang **jelas berlabel simulasi** atau batasi aksi; jangan menciptakan perilaku backend diam-diam.

---

## 21. Checklist awal proyek untuk pengembangan

- [ ] Buat repository proyek dengan root terproteksi dan document root `public/`.
- [ ] Siapkan PHP Native, PDO MySQL, MySQL InnoDB, timezone `Asia/Makassar`.
- [ ] Buat `.env.example`, konfigurasi runtime aman, logging tidak mengekspos secrets.
- [ ] Implementasi router, template, session auth, CSRF, role guard.
- [ ] Buat `schema.sql` **berdasarkan keputusan DB yang sudah divalidasi**.
- [ ] Siapkan data demo terpisah, jangan dipakai sebagai data operasional.
- [ ] Bangun halaman Login yang sudah disetujui dan redirect sesuai role.
- [ ] Uji akses owner/cashier/public sebelum membuat transaksi.
- [ ] Bangun produk/stok dan kemudian POS secara atomik.
- [ ] Bangun form publik, routing intraday/scheduled, status/riwayat.
- [ ] Bangun dashboard/laporan tanpa pencocokan kas otomatis.
- [ ] Tutup seluruh celah pengujian Black Box sebelum demonstrasi/produksi.

---

**Penutup:** TRD v1.0 adalah rancangan teknis pelaksanaan **PRD v1.1** menggunakan **PHP Native + MySQL**. Ia tidak menyiratkan bahwa fitur, autentikasi, pembayaran, sinkronisasi Sheets, atau deployment telah diimplementasikan. Setiap perubahan bisnis harus diterapkan **serempak** pada PRD, TRD, skema SQL, kontrak endpoint, dan skenario pengujian.
