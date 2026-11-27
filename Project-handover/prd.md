# PRODUCT REQUIREMENTS DOCUMENT (PRD)
## Sistem Informasi Penjualan dan Pengelolaan Pesanan Kue — Toko Berkat Ikhtiar

| Atribut | Keterangan |
|---|---|
| Dokumen | `prd.md` |
| Versi | **1.1 — revisi stack PHP Native** |
| Tanggal | 27 November 2026 |
| Status | **Draft implementasi (direvisi)** — stack PHP Native telah diputuskan; keputusan bisnis terbuka tetap ditandai eksplisit |
| Objek | Toko Berkat Ikhtiar, Batu Piring, Kecamatan Paringin Selatan, Kabupaten Balangan, Kalimantan Selatan |
| Judul penelitian | *Rancang Bangun Sistem Informasi Penjualan dan Pengelolaan Pesanan Kue Berbasis Web pada Toko Berkat Ikhtiar* |
| Target | Aplikasi web responsif **PHP Native + HTML/CSS/JavaScript + MySQL** untuk pemilik, kasir/karyawan, dan pelanggan tanpa akun |
| Bahasa & waktu | Bahasa Indonesia; zona waktu **Asia/Makassar (WITA, UTC+08:00)** |

> **Status keputusan:** `[DISETUJUI]` = disepakati dalam rancangan; `[RENCANA]` = arah implementasi, belum dibangun; `[VALIDASI]` = memerlukan persetujuan/konfirmasi sebelum dianggap kebutuhan final. Contoh nama pelanggan, harga, jumlah, tanggal transaksi, dan screenshot bersifat **data simulasi**, bukan data riil toko.

### Riwayat perubahan dokumen

| Versi | Tanggal | Perubahan |
|---|---|---|
| 1.0 | 27 November 2026 | Baseline kebutuhan produk, UI, alur bisnis, dan rancangan data. |
| **1.1** | **27 November 2026** | **Stack final pengembangan diubah menjadi PHP Native + HTML/CSS/JavaScript + MySQL**; arsitektur, struktur folder, autentikasi, routing, integrasi dan fase fondasi disesuaikan. Seluruh kebutuhan produk, pembagian peran, dan aturan bisnis tetap berlaku. |

> **Keputusan teknologi [DISETUJUI]:** backend **PHP Native, tanpa Laravel**. Frontend baseline menggunakan **HTML + CSS + JavaScript (vanilla)** dengan halaman PHP server-rendered. MySQL tetap menjadi database. React dan Inertia.js **tidak digunakan pada baseline ini**. Library frontend ringan, misalnya Leaflet untuk peta, dapat digunakan sesuai fungsi; penggunaan library bukan berarti beralih ke framework backend.

---

## 1. Ringkasan produk

Aplikasi Toko Berkat Ikhtiar adalah sistem informasi berbasis web untuk **mencatat transaksi penjualan kue harian**, **menyajikan menu dan jumlah kue yang tercatat tersedia**, **mengelola pengajuan serta jadwal pesanan kue**, dan **menyediakan laporan penjualan dari transaksi yang dicatat**. Pengguna internal masuk melalui satu halaman login, sedangkan pelanggan menjelajahi informasi dan mengajukan pesanan **tanpa akun**.

Aplikasi dibagi ke dalam tiga pengalaman pengguna:

1. **Pemilik/Admin Toko:** memantau ringkasan operasional; mengelola produk, pesanan terjadwal, riwayat pesanan; dan melihat laporan penjualan.
2. **Kasir/Karyawan:** melakukan transaksi penjualan langsung dan melihat **pesanan intraday** yang diajukan untuk pemenuhan di hari yang sama.
3. **Pelanggan tanpa akun:** melihat beranda, katalog kue yang dapat dipesan, kue yang dijual hari ini, serta mengajukan dan mengecek pesanan.

**Batas penting:** laporan penjualan membantu pemilik **mencocokkan penjualan dan kas secara manual**. Aplikasi **tidak** melakukan rekonsiliasi otomatis dan **tidak** menyimpan hasil pencocokan/selisih kas.

## 2. Latar belakang dan masalah

Temuan studi pendahuluan yang menjadi dasar produk:

- Pencatatan penjualan harian tidak dilakukan secara konsisten sehingga data transaksi dan laporan tidak selalu tersedia.
- Jadwal dan perubahan pesanan sebagian masih mengandalkan ingatan, berisiko terlambat atau salah jumlah/jenis/tanggal.
- Pemilik membandingkan penjualan dengan kas secara manual; hasil pencocokan tidak didokumentasikan.
- Informasi menu melalui Status WhatsApp belum menjangkau semua pelanggan, dan pelanggan masih menanyakan ketersediaan kue.

Aplikasi berfokus pada **dua proses bisnis inti**: (a) penjualan kue harian dan (b) pengelolaan pesanan kue. Katalog dan informasi ketersediaan adalah fungsi pendukung.

## 3. Tujuan produk dan indikator keberhasilan

### 3.1 Tujuan

- Memudahkan kasir mencatat transaksi tunai maupun QRIS statis dengan total dan kembalian terhitung otomatis.
- Menyediakan data produk, harga, dan jumlah kue harian yang dapat ditampilkan kepada pelanggan.
- Mencatat pengajuan pesanan beserta produk, jumlah, jadwal, dan perubahan yang disetujui.
- Memisahkan penanganan pesanan **intraday** oleh kasir dari pesanan terjadwal berikutnya oleh pemilik.
- Menyediakan laporan penjualan berbasis transaksi yang dapat dipakai pemilik untuk pemeriksaan manual.

### 3.2 Indikator penerimaan fungsional

- Transaksi yang valid dapat disimpan sekali dan muncul di daftar transaksi/laporan.
- Penjualan yang berhasil tersimpan mengurangi jumlah kue harian yang tercatat, tanpa stok negatif.
- Pengajuan pesanan menyimpan rincian dan jadwal serta menghasilkan kode untuk pelacakan tanpa akun.
- Pesanan intraday diarahkan ke daftar kasir dan tidak masuk antrean konfirmasi pemilik.
- Pesanan bertanggal mendatang diarahkan ke pengelolaan pemilik.
- Pembatasan akses dijalankan pada **backend**, bukan hanya menyembunyikan menu UI.
- Fitur yang dinyatakan di dalam cakupan lulus skenario **Black Box Testing**.

Tidak menetapkan target peningkatan pendapatan, konversi, atau waktu layanan numerik sebelum tersedia data pengukuran awal.

## 4. Ruang lingkup

### 4.1 Dalam cakupan — versi pertama

- Autentikasi satu pintu untuk pemilik dan kasir; otorisasi berdasarkan role.
- Pengelolaan katalog produk, kategori, harga dan stok harian.
- POS/penjualan harian: pilih produk, jumlah, total, pembayaran tunai/QRIS, hitung uang diterima dan kembalian, simpan transaksi.
- Daftar transaksi hari ini dan detail transaksi.
- Dashboard pemilik: empat KPI dan **satu donut chart status pesanan**.
- Pengelolaan pesanan terjadwal oleh pemilik, beserta status dan rincian yang dicatat.
- Riwayat pesanan yang telah diserahkan/diambil.
- Halaman pesanan intraday khusus kasir.
- Laporan penjualan transaksi dan produk terjual terbanyak.
- Halaman publik: Beranda, Katalog Semua Kue, Kue Hari Ini, Form Pesanan, Konfirmasi Pengajuan, dan Cek Status Pesanan.
- Form pengajuan dengan nama, email, alamat, geotag, rincian kue dan jumlah, jadwal, catatan, metode pembayaran, serta pilihan diambil/diantar **dengan catatan validasi pada opsi diantar**.

### 4.2 Tidak dalam cakupan versi pertama

- Registrasi atau login pelanggan; akun pelanggan.
- Payment gateway, verifikasi QRIS otomatis, dan transfer otomatis.
- Reservasi stok otomatis karena pelanggan baru membuka formulir/menekan tombol Pesan.
- Modul akuntansi, laba-rugi, biaya operasional, penggajian, bahan baku, pemasok, atau gudang kompleks.
- Rekonsiliasi penjualan-kas otomatis, formulir selisih kas, atau penyimpanan hasil pencocokan.
- Sistem kurir, pelacakan pengiriman, ongkir berdasarkan jarak, atau integrasi Google Maps API berbayar.
- Fitur promo, voucher, loyalty, testimoni fiktif, dan chatbot.
- Konfigurator desain kue custom yang kompleks.
- Penambahan role di luar pemilik dan kasir.

### 4.3 Tambahan yang direncanakan dan harus divalidasi

- **Google Sheets:** tombol `Lihat Spreadsheet` di Laporan Penjualan telah diminta dalam desain. Sinkronisasi otomatis dari MySQL ke Google Sheets termasuk **fase integrasi tambahan**, bukan kebutuhan yang diasumsikan sudah berfungsi.
- **Pengantaran:** desain form memuat `Diantar` dan `Diambil`, tetapi mekanisme pengantaran dan siapa petugasnya perlu dikonfirmasi agar sesuai proses usaha.
- **Custom Kue:** pernah diusulkan sebagai jalur konsultasi/pengajuan khusus; tidak otomatis menjadi fitur wajib sebelum mekanisme disepakati.
- **Bukti pembayaran QRIS:** pernah dibahas pada prototipe awal, tetapi revisi form terbaru tidak menampilkan unggahan. Belum wajib untuk versi pertama; jika disetujui, gambar maksimal 5 MB dan harus diverifikasi petugas.

## 5. Persona dan hak akses

| Pengguna | Perlu login? | Fokus | Akses utama |
|---|---|---|---|
| Pemilik / Admin Toko | Ya | Kelola penjualan yang tercatat, data produk, pesanan terjadwal, laporan | Dashboard; Kelola Produk; Kelola Pesanan; Riwayat Pesanan; Laporan Penjualan |
| Karyawan / Kasir | Ya | Catat penjualan langsung, lihat pengajuan intraday | Penjualan; Pesanan Hari Ini |
| Pelanggan | Tidak | Cari kue, lihat ketersediaan, mengajukan dan melacak pesanan | Beranda; Katalog Semua Kue; Kue Hari Ini; Pesanan / Cek Status |

**Aturan RBAC:** pengguna tidak memilih role di halaman login. Role dibaca dari akun yang terautentikasi. Endpoint admin menolak kasir, endpoint kasir menolak pelanggan publik, dan data pribadi pelanggan tidak dipublikasikan tanpa pengamanan.

## 6. Arsitektur pengalaman dan navigasi

### 6.1 Internal — Pemilik

```text
Login Sistem Toko
└── Dashboard Pemilik
    ├── Kelola Produk
    ├── Kelola Pesanan (terjadwal)
    ├── Riwayat Pesanan
    └── Laporan Penjualan
```

- Sidebar kiri hijau pinus `#184C3A`, active state krem `#F4F0E8`, memiliki toggle **expand/collapse**.
- **Dashboard Pemilik V3.0:** KPI `Penjualan Tercatat`, `Transaksi Hari Ini`, `Menunggu Konfirmasi`, `Pesanan Diproses`; hanya **donut chart Status Pesanan**. Tidak ada diagram batang Tren Penjualan, tabel Jadwal Pengambilan Terdekat, atau panel Perlu Konfirmasi.
- **Kelola Produk:** pencarian, filter kategori, satu filter jenis `Penjualan/Pesanan`, aksi `Edit/Hapus`, kolom `Stok` (bukan `Stok/Ketersediaan`); form tambah/edit berbentuk modal tengah.
- **Kelola Pesanan:** daftar dan detail pesanan terjadwal; status, jadwal, rincian dan catatan; pengurutan berdasarkan jadwal paling dekat.
- **Riwayat Pesanan:** daftar pesanan yang telah `Diambil`, filter dan detail read-only. Tidak otomatis memindahkan pesanan terlambat yang belum diserahkan.
- **Laporan Penjualan:** dua KPI, grafik horizontal **Produk Terjual Terbanyak**, filter periode dan pembayaran, tabel transaksi, pagination, dan tombol **Lihat Spreadsheet** di kanan atas daftar transaksi. Tidak ada catatan kasir dan bukan laporan kas rekonsiliasi.

### 6.2 Internal — Kasir

```text
Login Sistem Toko
└── Penjualan Harian  ← bottom navigation →  Pesanan Hari Ini (Intraday)
```

- **Tidak ada sidebar kasir.** Dua menu pada bottom navigation: `Penjualan` dan `Pesanan`.
- Pada POS, `Penjualan` aktif; pada daftar intraday, `Pesanan` aktif.
- Navigasi dipertahankan saat scroll dengan ruang bawah cukup agar tidak menutupi tombol atau tabel.

### 6.3 Publik — Pelanggan

```text
Beranda (navbar horizontal)
├── Kue Hari Ini
├── Lihat Katalog Semua Kue
│   └── Pilih produk → Pesanan
└── Pesanan
    ├── Form Pengajuan
    ├── Konfirmasi + kode pesanan
    └── Cek Status Pesanan
```

- Tidak ada sidebar pelanggan. Navbar `Beranda`, `Kue Hari Ini`, `Pesanan`, dengan active state.
- **Beranda:** hero foto bakery, jam operasional **07.00–13.00 WITA**, section `Sekilas Tentang Toko`, cuplikan katalog, alamat toko (tanpa alamat detail fiktif), dan kontak WhatsApp jika nomor resmi tersedia.
- **Katalog Semua Kue:** produk yang dapat dibuat/dipesan; **bukan** daftar stok harian; search, kategori, kartu foto/harga, tombol Pesan.
- **Kue Hari Ini:** produk yang dijual hari ini, harga, status, dan jumlah per produk; search; label `8 Kue Tersedia` berarti **jenis**, bukan jumlah unit; tidak memuat panel jam operasional atau footer kontak pada desain final.
- **Pesanan:** formulir dan ringkasan dinamis; pelanggan tidak membuat akun.

## 7. Alur bisnis

### 7.1 Penjualan kue harian (POS)

1. Pemilik/karyawan menetapkan produk dan jumlah kue untuk penjualan hari itu.
2. Kasir membuka halaman `Penjualan`, mencari produk dan menambah kuantitas ke panel transaksi.
3. Sistem memvalidasi jumlah terhadap stok tercatat, menghitung subtotal dan total.
4. Kasir memilih `Tunai` atau `QRIS Statis`.
5. Kasir dapat mengisi `Uang Pembeli`, menekan `Uang Pas`, atau memilih nominal cepat; sistem menghitung kembalian agar kasir tidak perlu menghitung manual. Penggunaan form serupa pada mode QRIS adalah keputusan UI prototype, **bukan bukti verifikasi pembayaran QRIS**.
6. Setelah transaksi sah disimpan, sistem menyimpan satu transaksi, detail item dan pembayarannya, serta mengurangi stok produk harian secara atomik.
7. Transaksi muncul di daftar `Transaksi Hari Ini` dan `Laporan Penjualan`.
8. Pemilik secara manual membandingkan nilai laporan dengan uang kas/pembayaran nyata. Sistem tidak menyimpan hasil pencocokan.

### 7.2 Pesanan terjadwal (hari mendatang)

1. Pelanggan memilih produk dari katalog atau membuka formulir Pesanan.
2. Pelanggan mengisi identitas, alamat/geotag, produk dan jumlah, tanggal/jam, catatan, pembayaran, serta metode penerimaan.
3. Sistem membuat pengajuan dan kode pesanan, dengan status awal menunggu pemeriksaan/konfirmasi.
4. Bila tanggal pemenuhan **setelah** tanggal pengajuan lokal, pengajuan muncul pada `Kelola Pesanan` milik pemilik.
5. Pemilik memeriksa rincian dan jadwal; jika disetujui, status diperbarui sesuai proses. Perubahan jumlah/jenis/jadwal harus tercatat.
6. Pemilik memprioritaskan pengerjaan berdasarkan **jadwal pemenuhan paling dekat**.
7. Setelah pesanan siap dan kemudian diserahkan/diambil, status berubah hingga `Diambil`; data terlihat pada `Riwayat Pesanan`.

### 7.3 Pesanan intraday (hari yang sama)

1. Pelanggan membuat pengajuan **pada tanggal yang sama** dengan tanggal pemenuhan yang diajukan (berdasarkan WITA).
2. Sistem mengklasifikasikan pengajuan sebagai `intraday` dan mengarahkannya ke `Pesanan Hari Ini` milik kasir, **bukan antrean konfirmasi pemilik**.
3. Kasir melihat nomor pesanan, pemesan, produk dan jumlah, waktu, serta detail; **kasir tetap memeriksa ketersediaan dan kelayakan jadwal** sebelum menerima/menyiapkan pengajuan. Pengajuan tidak otomatis diterima atau mengurangi stok.
4. UI daftar menggunakan kelompok contoh `Menunggu Disiapkan`, `Siap Diambil`, dan `Selesai Diambil`. Pemetaan kelompok ini ke status backend dan kewenangan perubahan status **harus divalidasi** sebelum pengkodean.
5. Saat pelanggan mengambil pesanan, petugas memastikan penyerahan benar; jika pembayaran juga dicatat sebagai transaksi penjualan, hindari duplikasi pencatatan atau pengurangan stok.

> **Catatan keputusan:** definisi intraday yang disepakati adalah **tanggal pengajuan = tanggal pemenuhan**. Pesanan lama yang baru akan diambil hari ini tidak otomatis berubah menjadi intraday. Jam operasional biasa 07.00–13.00 WITA; sistem harus menghindari janji otomatis bahwa pengajuan di luar jam tersebut dapat dipenuhi.

### 7.4 Status dan riwayat

Untuk alur pemilik, empat status UI yang sudah digunakan adalah `Menunggu Konfirmasi`, `Diproses`, `Selesai` (siap diambil), dan `Diambil` (diserahkan). Status historis hanya muncul setelah `Diambil`.

Untuk alur kasir intraday, desain terbaru memperlihatkan `Menunggu Disiapkan`, `Siap Diambil`, dan `Selesai Diambil`. **Jangan membuat dua mekanisme status yang bertentangan.** Gunakan satu state machine yang terdefinisi dan tentukan mapping label sesuai konteks setelah validasi bersama pemilik/kasir.

Jika pilihan **Diantar** diaktifkan, istilah status akhir `Diambil` perlu disesuaikan menjadi status serah terima yang relevan. Jangan menganggap status pengantaran sudah final.

## 8. Kebutuhan fungsional (FR)

Prioritas: **P0** = wajib untuk alur inti; **P1** = penting untuk prototype lengkap; **P2** = integrasi/penambahan setelah validasi.

| ID | Prioritas | Pengguna | Kebutuhan / perilaku yang harus tersedia |
|---|---|---|---|
| FR-01 | P0 | Internal | Login dengan username dan password; role ditentukan backend, bukan dropdown login. |
| FR-02 | P0 | Internal | Pemeriksaan session dan role pada setiap endpoint PHP terproteksi; akses tidak sah ditolak pada sisi server. |
| FR-03 | P0 | Pemilik | Tambah/edit/hapus atau nonaktifkan produk, kategori, harga, satuan, foto, dan jenis penawaran. |
| FR-04 | P0 | Pemilik/Kasir | Kelola jumlah kue yang tersedia untuk penjualan pada hari tertentu. |
| FR-05 | P0 | Kasir | Pilih produk, tambah/kurangi jumlah, hapus item, kosongkan transaksi. |
| FR-06 | P0 | Kasir | Hitung total otomatis; tunai atau QRIS statis; uang diterima, Uang Pas, pilihan nominal, dan kembalian. |
| FR-07 | P0 | Kasir | Simpan transaksi secara atomik dan cegah penyimpanan ganda/stok negatif. |
| FR-08 | P0 | Kasir | Lihat transaksi harian beserta nomor, waktu WITA, item, metode, total, status. |
| FR-09 | P0 | Publik | Lihat `Kue Hari Ini`, harga dan jumlah yang tercatat; pencarian; status tersedia/habis. |
| FR-10 | P0 | Publik | Lihat `Katalog Semua Kue` yang dapat dibuat/dipesan; pencarian dan kategori. |
| FR-11 | P0 | Publik | Form Pesanan: nama, email, alamat, geotag, pilihan beberapa jenis kue, kuantitas, tanggal/jam, catatan, pembayaran, diambil/diantar. |
| FR-12 | P0 | Publik | Ringkasan pesanan dan estimasi total diperbarui sesuai rincian; validasi sebelum kirim. |
| FR-13 | P0 | Backend | Simpan pengajuan pesanan, nomor unik, detail, jadwal, status awal dan klasifikasi scheduled/intraday. |
| FR-14 | P0 | Pemilik | Lihat dan kelola pesanan terjadwal, konfirmasi dan pembaruan data yang disetujui. |
| FR-15 | P0 | Kasir | Lihat daftar pesanan **intraday** khusus kasir tanpa memasukkannya ke antrean pemilik. |
| FR-16 | P1 | Internal | Lihat detail pesanan sesuai hak akses dan alur status yang telah divalidasi. |
| FR-17 | P0 | Publik | Konfirmasi setelah pengajuan berhasil dan fasilitas cek status tanpa akun. |
| FR-18 | P1 | Pemilik | Lihat riwayat pesanan status `Diambil` secara read-only. |
| FR-19 | P0 | Pemilik | Laporan penjualan dari transaksi tersimpan: periode, pembayaran, tabel, total, jumlah, produk terjual terbanyak. |
| FR-20 | P1 | Pemilik | Dashboard empat KPI dan satu donut chart Status Pesanan; tanpa grafik batang dan panel jadwal. |
| FR-21 | P1 | Internal | Sidebar pemilik (5 menu) dan bottom navigation kasir (2 menu) memiliki active state sesuai halaman. |
| FR-22 | P2 | Pemilik | Tombol `Lihat Spreadsheet` menuju Google Sheets **setelah** integrasi tersedia; sinkronisasi tidak boleh diklaim sukses tanpa verifikasi. |
| FR-23 | P2 | Publik | Jalur konsultasi/permintaan custom kue jika disetujui operasional toko. |
| FR-24 | P2 | Publik/Internal | Unggah bukti QRIS maksimal 5 MB dan pemeriksaan manual **jika** kebutuhan dikonfirmasi. |

## 9. Spesifikasi halaman (ringkas)

### 9.1 Login Internal
- Split-screen desktop: branding/foto aneka kue di kiri dengan lengkungan organik; form putih di kanan.
- Hanya `Username`, `Password` (show/hide), dan tombol `Login`.
- Username/password salah menghasilkan pesan umum; tanpa pilihan role dan tanpa registrasi.

### 9.2 POS Kasir — Penjualan
- Header horizontal, grid produk kiri, panel transaksi kanan, daftar transaksi di bawah.
- Stok pada kartu; jumlah dapat diubah langsung pada panel transaksi dengan `−/+`.
- Pilihan pembayaran Tunai dan QRIS statis, Uang Pembeli, Uang Pas, nominal cepat, kembalian; tombol `Simpan Transaksi`.
- Bottom navigation `Penjualan` **aktif**, `Pesanan` tidak aktif.

### 9.3 Kasir — Pesanan Hari Ini
- Header identik POS; judul `Pesanan Hari Ini (Intraday)`.
- KPI `Total Pesanan Hari Ini`, `Menunggu Disiapkan`, `Siap Diambil`, `Selesai Diambil`.
- Pencarian nomor/nama, filter hari ini, tabel nomor pemesan, produk/jumlah, waktu pengambilan, status, tombol `Lihat`, detail modal, pagination.
- Bottom navigation `Pesanan` **aktif**.
- Data contoh wajib berada pada periode yang dipilih; tidak ada sidebar.

### 9.4 Dashboard Pemilik
- Sidebar 5 menu; empat KPI di satu baris; satu donut chart status pesanan dalam kartu lebar dan tombol ke Kelola Pesanan.
- **Tidak ada** tren penjualan bar chart, Jadwal Pengambilan Terdekat, atau Perlu Konfirmasi panel.

### 9.5 Kelola Produk
- Filter `Semua Kategori` dan **satu dropdown jenis** (`Semua`, `Penjualan`, `Pesanan`).
- Tabel produk: foto/nama, kategori, harga/satuan, jenis, stok, `Edit`, `Hapus`.
- Form tambah/edit di tengah, bukan drawer samping.
- Catatan klasifikasi: produk yang dapat dijual harian **dan** dipesan memerlukan keputusan pemodelan eksplisit (lihat §15).

### 9.6 Kelola Pesanan / Riwayat
- Kelola Pesanan difokuskan pada antrean terjadwal mendatang; detail nama, kontak yang tersimpan, alamat dan link peta, rincian, jadwal, catatan, status.
- Riwayat menampilkan data akhir `Diambil`, pencarian/filter tanggal, detail **read-only**.

### 9.7 Laporan Penjualan
- KPI `Total Penjualan Tercatat` dan `Jumlah Transaksi`.
- Diagram batang horizontal `Produk Terjual Terbanyak` (bukan grafik tren waktu).
- Filter tanggal/metode; tabel transaksi, detail struk, pagination.
- Tombol `Lihat Spreadsheet` di pojok kanan atas section `Daftar Transaksi`, **di atas** kolom Total/Aksi; bukan di dalam header tabel.
- Tidak ada catatan kasir, fitur selisih kas, atau rekonsiliasi.

### 9.8 Halaman Publik
- **Beranda:** navbar pil, hero, jam operasional hanya di Beranda, section pengenalan toko, empat katalog preview, lokasi umum toko, WhatsApp bila valid.
- **Katalog:** semua kue yang dapat dipesan atau dibuat; search/kategori, tombol Pesan, tidak menampilkan stok harian.
- **Kue Hari Ini:** hero foto kue + gradasi; search, jumlah jenis tersedia, grid foto/harga/jumlah stok; tidak ada jam operasional atau section kontak di bawah.
- **Form Pesanan:** nama, email, alamat, geotag, dropdown kue, jumlah dan tombol tambah jenis, tanggal/jam, catatan, `Cash/QRIS`, `Diantar/Diambil`, panel ringkasan dan tombol `Pesan Sekarang`.
- **Konfirmasi/Cek Status:** kode diberikan **setelah** server berhasil menyimpan pengajuan, bukan kode palsu sejak form kosong.

## 10. Aturan bisnis dan validasi (BR)

| ID | Aturan |
|---|---|
| BR-01 | Semua perbandingan tanggal intraday menggunakan **tanggal lokal Asia/Makassar**, bukan hanya waktu browser. |
| BR-02 | Pesanan `tanggal_pengajuan = tanggal_pemenuhan` diarahkan ke antrean kasir; `tanggal_pemenuhan > tanggal_pengajuan` ke antrean pemilik. Tanggal lampau ditolak. |
| BR-03 | Pengajuan intraday **tidak otomatis diterima**; kasir mengecek ketersediaan dan jadwal secara manual. |
| BR-04 | Perubahan jumlah/produk/jadwal yang disetujui harus memperbarui data dan jejak perubahannya. |
| BR-05 | Pelanggan tidak boleh melihat stok negatif; transaksi POS ditolak jika stok tidak cukup pada saat penyimpanan. |
| BR-06 | Harga transaksi dan harga item pesanan disimpan sebagai **snapshot** saat transaksi/pengajuan dibuat. Mengubah harga produk tidak mengubah data historis. |
| BR-07 | `Total Kue` pada halaman publik = penjumlahan **sisa kuantitas** produk penjualan harian; `Jenis Kue` = jumlah jenis produk yang ditawarkan hari tersebut. |
| BR-08 | Ketersediaan publik berasal dari data yang dicatat toko; jangan menyebutnya verifikasi stok fisik otomatis. |
| BR-09 | QRIS statis **tidak** memiliki callback payment gateway; status pembayaran tidak boleh ditandai berhasil secara otomatis karena gambar QR ditampilkan. |
| BR-10 | Laporan Penjualan hanya menghitung transaksi yang benar-benar dicatat; pengajuan pesanan saja tidak otomatis menjadi pendapatan tercatat. |
| BR-11 | Jika pesanan dicatat sebagai penjualan, hubungkan transaksi ke pesanan dan cegah pencatatan serta pengurangan stok ganda. |
| BR-12 | Pesanan hanya pindah ke Riwayat ketika diserahkan/diambil secara tercatat, bukan hanya karena jadwal telah lewat. |
| BR-13 | Peran kasir tidak dapat membuka operasi khusus pemilik meskipun URL diakses secara langsung. |
| BR-14 | Detail lokasi dan kontak pelanggan hanya tersedia bagi petugas berwenang, bukan halaman publik yang dapat ditebak. |
| BR-15 | Jam operasional biasa toko adalah **07.00–13.00 WITA**; jadwal di luar rentang ini harus diberi peringatan/pemeriksaan, bukan otomatis dijanjikan. |

## 11. Data dan rancangan database MySQL (usulan teknis)

Rancangan ini merupakan **baseline awal**, bukan ERD final. Nama tabel/kolom dapat disesuaikan setelah model UML dan alur status tervalidasi.

| Tabel | Kolom penting | Catatan |
|---|---|---|
| `users` | `id`, `name`, `username` (unik), `password_hash`, `role`, `is_active`, timestamps | Role `owner` atau `cashier`; password selalu di-hash. |
| `product_categories` | `id`, `name`, timestamps | Kategori produk katalog. |
| `products` | `id`, `category_id`, `name`, `description`, `unit`, `price`, `image_path`, `is_active`, `offer_type`/flags, timestamps | Jenis `Penjualan/Pesanan`; kebijakan produk untuk dua jalur perlu divalidasi. |
| `daily_product_stocks` | `id`, `product_id`, `stock_date`, `quantity_initial`, `quantity_remaining`, timestamps | Unik pada `(product_id, stock_date)`; bukan modul gudang/bahan baku. |
| `sales_transactions` | `id`, `transaction_no` (unik), `cashier_id`, `order_id` (nullable, unik jika digunakan), `payment_method`, `amount_received`, `total`, `change_amount`, `sold_at`, timestamps | Sumber data utama Laporan Penjualan. |
| `sales_transaction_items` | `id`, `sales_transaction_id`, `product_id`, `product_name_snapshot`, `unit_snapshot`, `unit_price`, `quantity`, `subtotal` | Detail transaksi bersifat historis. |
| `orders` | `id`, `order_no` (unik, tidak mudah ditebak untuk akses publik), `customer_name`, `customer_email`, `address`, `latitude`, `longitude`, `order_placed_at`, `scheduled_at`, `order_kind`, `fulfillment_method`, `payment_method`, `notes`, `status`, `estimated_total`, timestamps | `order_kind`: `intraday`/`scheduled`. Koordinat nullable jika pengisian belum sah. |
| `order_items` | `id`, `order_id`, `product_id`, `product_name_snapshot`, `unit_snapshot`, `unit_price`, `quantity`, `subtotal` | Mendukung beberapa jenis kue. |
| `order_status_logs` | `id`, `order_id`, `actor_user_id` (nullable), `from_status`, `to_status`, `reason`, `created_at` | Jejak perubahan status dan persetujuan; bukan hasil rekonsiliasi kas. |
| `order_change_logs` (opsional) | `id`, `order_id`, `changed_fields`, `actor_user_id`, `created_at` | Untuk perubahan jumlah/jenis/jadwal yang disetujui; implementasi dapat digabung audit log. |
| `sheet_sync_jobs` (P2) | `id`, `sales_transaction_id`, `status`, `attempts`, `last_error`, timestamps | Hanya jika Google Sheets API diaktifkan. |

### 11.1 Integritas transaksi

- Gunakan transaksi database saat menyimpan penjualan dan mengurangi stok; gunakan row lock atau mekanisme konsistensi setara untuk mencegah overselling saat kasir ganda.
- Terapkan validasi sisi server untuk kuantitas, harga, satuan, waktu, dan akses.
- Gunakan `DECIMAL`/integer rupiah untuk nilai uang; **jangan** menyimpan nominal uang dengan floating point.
- Gunakan foreign key dan indeks pada tanggal, status, dan pencarian nomor pesanan/transaksi.
- Simpan semua waktu secara konsisten di backend dan konversi ke **WITA** saat ditampilkan.
- Simpan perubahan terotorisasi pada pesanan; tidak perlu membuat tabel rekonsiliasi kas.

## 12. Stack dan arsitektur implementasi — PHP Native (keputusan terbaru)

**Keputusan implementasi [DISETUJUI]:** menggunakan **PHP Native tanpa framework Laravel** untuk logika server dan HTML/CSS/JavaScript untuk antarmuka. Backend dan antarmuka dapat disajikan dalam **satu aplikasi PHP berbasis website**, bukan dua proyek yang wajib terpisah. Keputusan ini menggantikan rencana stack pada PRD versi 1.0; **fitur fungsional, desain dan aturan bisnis tidak berubah**.

| Lapisan | Pilihan untuk implementasi |
|---|---|
| Bahasa server | **PHP Native** (disarankan PHP 8.2+ pada lingkungan yang mendukung) |
| Tampilan halaman | **HTML5 + CSS3 + JavaScript vanilla**; template PHP (`.php`) untuk rendering server-side |
| CSS | CSS modular/custom mengikuti token UI; Tailwind CSS *opsional* jika membantu, tanpa mengubah backend menjadi framework |
| Interaksi dinamis | JavaScript Fetch API untuk pencarian, jumlah pesanan, modal, dan pembaruan bagian halaman yang perlu AJAX; jangan wajibkan SPA |
| Database | **MySQL** (engine InnoDB untuk foreign key dan transaksi) |
| Akses database | **PDO MySQL** dengan prepared statement dan exception handling; gunakan transaksi database bila menyimpan transaksi/stok |
| Autentikasi | **PHP Session** (`session_start`, regenerasi session ID setelah login), `password_hash()` dan `password_verify()` |
| Otorisasi | Fungsi pemeriksaan login dan role pada **setiap request/endpoint server** (pemilik vs. kasir), bukan sekadar menyembunyikan menu |
| Routing | Front controller `public/index.php` dengan dispatcher/router PHP sederhana; atau file route terpisah jika hosting memerlukannya |
| Peta/geotag | **Leaflet + OpenStreetMap**, tanpa kewajiban API key Google Maps |
| QRIS | Gambar QRIS statis resmi toko, tanpa payment gateway atau klaim verifikasi otomatis |
| Desain | Google Stitch/Figma hanya sebagai referensi UI; implementasi HTML/CSS tidak menggunakan screenshot antarmuka sebagai konten halaman |
| Pengembangan/uji demo | PHP local server/XAMPP atau Apache + MySQL; **Cloudflare Tunnel** opsional saat perlu menguji di perangkat lain |
| Spreadsheet (P2) | Integrasi Google Sheets dari PHP Native via API resmi, *jika* divalidasi; dapat menggunakan HTTP client/cURL atau SDK PHP sesuai kebutuhan |

### 12.1 Prinsip struktur aplikasi PHP Native

- Pisahkan **entry point/routing**, pemrosesan bisnis, akses database, dan tampilan. Hindari file halaman yang mencampur SQL, autentikasi, manipulasi stok, dan HTML secara tidak terkendali.
- `public/` menjadi **document root** pada hosting yang mendukung, agar konfigurasi, kode internal, dan kredensial tidak bisa diakses secara langsung lewat URL.
- Setiap URL yang mengubah data harus divalidasi dan memeriksa otorisasi di server; permintaan berbasis `fetch()` juga wajib diperiksa seperti request halaman biasa.
- Jangan membuat semua fitur dalam satu file `index.php`; gunakan pemisahan sederhana agar tetap mudah diuji dan dirawat tanpa framework.
- Kode PHP menggunakan prepared statement PDO untuk seluruh input dari pengguna, *escaping* output HTML (`htmlspecialchars`), serta token CSRF pada form perubahan data.
- Operasi simpan penjualan dan pengurangan stok harus menggunakan transaksi MySQL dan penanganan konkurensi; jangan mengandalkan validasi JavaScript saja.

### 12.2 Contoh struktur folder proyek (baseline, dapat disesuaikan)

```text
berkat-ikhtiar/
├── app/
│   ├── Config/
│   │   ├── database.php            # koneksi PDO dari environment
│   │   └── app.php                 # pengaturan aplikasi/zona waktu
│   ├── Core/
│   │   ├── Router.php              # dispatcher route sederhana
│   │   ├── Auth.php                # session, login/logout, role guard
│   │   ├── Csrf.php                # token dan verifikasi CSRF
│   │   └── View.php                # helper render/escape
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── OwnerController.php
│   │   ├── ProductController.php
│   │   ├── CashierController.php
│   │   ├── OrderController.php
│   │   └── ReportController.php
│   ├── Services/
│   │   ├── SalesService.php        # transaksi penjualan + stok
│   │   └── OrderService.php        # validasi & klasifikasi pesanan
│   └── Views/
│       ├── layouts/
│       │   ├── owner.php           # sidebar pemilik (5 menu)
│       │   ├── cashier.php         # bottom nav kasir (2 menu)
│       │   ├── public.php          # navbar pelanggan
│       │   └── auth.php            # login split-screen
│       ├── auth/login.php
│       ├── owner/                 # dashboard, produk, pesanan, riwayat, laporan
│       ├── cashier/               # penjualan, pesanan-hari-ini
│       └── customer/              # beranda, katalog, kue-hari-ini, pesan, cek status
├── public/
│   ├── index.php                   # satu entry point HTTP
│   ├── .htaccess                   # rewrite untuk Apache jika digunakan
│   └── assets/
│       ├── css/
│       ├── js/
│       └── images/
├── database/
│   ├── schema.sql                  # DDL tabel & constraint
│   └── seed_demo.sql               # data simulasi untuk dev saja
├── storage/
│   ├── logs/                       # di luar document root
│   └── uploads/                    # unggahan terlindungi
├── routes/
│   └── web.php                     # definisi rute + role
├── .env.example                    # nama konfigurasi, tanpa secret
├── .gitignore
├── README.md
└── prd.md
```

**Catatan deployment:** jika menggunakan shared hosting yang tidak dapat mengarah ke folder `public/`, konfigurasi perlu disesuaikan agar folder `app/`, `storage/`, `.env`, dan file database *tidak* bisa diakses dari web. Contoh struktur di atas adalah rekomendasi arsitektur, bukan perintah membuat seluruh file sebelum diperlukan. Tidak dibutuhkan perintah `artisan`, Laravel migrations, Inertia, atau Node.js hanya untuk menjalankan backend PHP Native.

### 12.3 Routing fungsional (URL konseptual; realisasi oleh router PHP)

| Area | Metode/URL contoh | Proteksi server |
|---|---|---|
| Login | `GET /login`, `POST /login`, `POST /logout` | Login publik; logout membutuhkan session aktif |
| Beranda | `GET /` | Publik |
| Katalog | `GET /katalog` | Publik |
| Kue hari ini | `GET /kue-hari-ini` | Publik |
| Pengajuan pesanan | `GET /pesanan`, `POST /pesanan` | Publik; CSRF, validasi server dan anti-spam |
| Konfirmasi/cek status | `GET /pesanan/konfirmasi/{token}`, `GET/POST /cek-pesanan` | Publik; token/verifikasi kepemilikan menurut keputusan keamanan |
| Dashboard | `GET /pemilik/dashboard` | Session `owner` |
| Produk | `GET/POST /pemilik/produk...` | Session `owner`, validasi dan CSRF untuk perubahan |
| Pesanan terjadwal | `/pemilik/pesanan...` | Session `owner` |
| Riwayat | `GET /pemilik/riwayat-pesanan` | Session `owner` |
| Laporan | `GET /pemilik/laporan-penjualan` | Session `owner` |
| POS | `GET /kasir/penjualan`, `POST /kasir/transaksi` | Session `cashier`; POST memerlukan CSRF dan transaksi DB |
| Pesanan intraday | `GET /kasir/pesanan-hari-ini` | Session `cashier` |

Router PHP boleh memakai pola `routes/web.php` + `public/index.php` dengan Apache rewrite. Jika menggunakan PHP built-in development server, aktifkan router script bila dibutuhkan. Metode `PATCH` dan `DELETE` tidak wajib; operasi edit/hapus dapat menggunakan `POST` dengan intent yang dibatasi dan CSRF.

### 12.4 Keamanan minimal yang wajib diimplementasikan

1. **Password:** simpan hash dari `password_hash()`, verifikasi dengan `password_verify()`; dilarang menyimpan plaintext atau menampilkan kredensial demo.
2. **Session:** pakai cookie `HttpOnly`, `SameSite` yang sesuai, `Secure` saat HTTPS; regenerasi ID setelah login dan hapus session saat logout; lakukan cek role untuk tiap halaman dan setiap endpoint AJAX.
3. **CSRF:** validasi token pada semua form POST/perubahan data, termasuk request JavaScript Fetch.
4. **SQL dan output:** gunakan PDO prepared statements dan `htmlspecialchars()` saat menampilkan data teks agar mengurangi risiko SQL injection/XSS.
5. **Transaksi & stok:** jalankan `beginTransaction()`/`commit()`/`rollBack()` dengan lock/update bersyarat dan constraint MySQL; cegah penyimpanan ganda dengan nomor unik atau idempotency key.
6. **File:** foto/unggahan hanya menerima tipe MIME dan ukuran yang diizinkan; beri nama acak, simpan di lokasi terlindungi, dan jangan jalankan file unggahan sebagai PHP.
7. **Konfigurasi:** jangan simpan password database, API key, atau secret di repository ataupun folder publik; gunakan environment yang terlindungi.
8. **Integrasi opsional:** Google Sheets tidak boleh menerima kredensial dari browser publik. Simpan token di sisi server dan lakukan pencatatan hasil/gagal sinkronisasi bila fitur disetujui.
9. **Waktu:** set timezone aplikasi ke `Asia/Makassar` dan normalisasi penyimpanan tanggal; klasifikasi intraday wajib berdasarkan tanggal server yang konsisten.

### 12.5 Dependensi tambahan tidak wajib

- **Composer** hanya jika diperlukan untuk memasang pustaka PHP (misalnya SDK Google), bukan untuk menjalankan core PHP Native.
- **Tailwind build tool** tidak wajib; bila dipakai, jangan menjadikan React/Inertia sebagai prasyarat.
- **Google Sheets** pada P2 dapat disinkronkan melalui request PHP ketika transaksi tersimpan, dengan antrian/outbox sederhana dan/atau cron bila kebutuhan ketahanan sinkronisasi sudah disetujui; jangan mengasumsikan job queue Laravel.
- **Cloudflare Tunnel** hanya untuk akses demo/pengujian sementara. Tetap gunakan HTTPS dan hindari mengekspose database atau endpoint admin tanpa autentikasi.

## 13. Kebutuhan nonfungsional (NFR)

| ID | Area | Ketentuan |
|---|---|---|
| NFR-01 | Responsivitas | Desktop dan smartphone; pelanggan diprioritaskan mobile; internal tetap efektif pada desktop. |
| NFR-02 | Keterbacaan | Font input dan tombol terbaca; kontras memadai; active state bukan mengandalkan warna saja. |
| NFR-03 | Konsistensi | Gunakan komponen dan token desain yang sama di semua halaman. |
| NFR-04 | Keamanan | Password hash, HTTPS saat deployment, CSRF protection, validasi server, otorisasi per-route, rate limiting login dan form publik. |
| NFR-05 | Privasi | Minimalkan data pelanggan; jangan menaruh nomor, alamat, geotag atau email di URL publik; akses data dengan verifikasi yang memadai. |
| NFR-06 | Integritas data | Idempotensi saat penyimpanan transaksi/pesanan untuk mencegah duplikasi akibat klik atau retry. |
| NFR-07 | Ketahanan | Jika integrasi Sheets gagal, transaksi MySQL tetap tersimpan dan dapat dicoba sinkron ulang tanpa menggandakan baris. |
| NFR-08 | Zona waktu | Format tanggal dan jam konsisten dalam WITA. |
| NFR-09 | Media | Foto produk teroptimasi; validasi jenis/ukuran unggahan jika fitur upload nantinya diaktifkan. |
| NFR-10 | Aksesibilitas | Label input, pesan error, fokus keyboard, tombol yang dapat diakses, dan modal dapat ditutup secara jelas. |

### 13.1 Token UI yang disepakati

| Token | Nilai |
|---|---|
| Primary Green | `#184C3A` |
| Deep Green | `#0B3D2B` |
| Background | `#FCFBF7` |
| Cream / active sidebar | `#F4F0E8` |
| Main text | `#25302B` |
| Accent | `#C47A35` |
| Border | `#E4E5DF` |
| Typeface antarmuka | Plus Jakarta Sans / Inter |
| Typeface hero publik/login | Playfair Display atau serif elegan |

**Visual kasir:** bukan sidebar; produk dan transaksi dua area utama, riwayat transaksi di bawah, navbar bawah untuk berpindah POS/Intraday. **Visual pemilik:** sidebar gelap collapsible. **Visual pelanggan:** navbar horizontal tanpa sidebar.

## 14. Pengujian dan acceptance criteria (Black Box Testing)

| Skenario | Kriteria lulus |
|---|---|
| BB-01 Login valid pemilik | Masuk ke Dashboard Pemilik; sidebar memiliki lima menu. |
| BB-02 Login valid kasir | Masuk ke POS; bottom nav Penjualan aktif. |
| BB-03 Login salah/akses lintas role | Ditolak dengan aman; kasir tidak dapat menjalankan endpoint pemilik. |
| BB-04 Produk baru & edit | Nama, kategori, harga, tipe, dan stok ditampilkan konsisten setelah simpan. |
| BB-05 Stok tidak cukup | Transaksi tidak tersimpan; stok tidak negatif. |
| BB-06 Pembayaran tunai | Total dan kembalian benar, termasuk tombol Uang Pas dan input nominal. |
| BB-07 QRIS statis | Gambar QRIS dapat dilihat; transaksi **tidak** otomatis dinyatakan terverifikasi hanya karena QR ditampilkan. |
| BB-08 Simpan transaksi | Tercatat sekali; stok berkurang sesuai item; tampil pada daftar/laporan. |
| BB-09 Publik Kue Hari Ini | Menampilkan produk harian dan jumlah tersisa dari data sistem; nol tampil Habis. |
| BB-10 Publik Katalog | Memuat produk yang dapat dipesan tanpa menampilkan stok harian sebagai syarat. |
| BB-11 Form multi-produk | Tambah/hapus jenis kue dan ubah jumlah memperbarui estimasi total. |
| BB-12 Geotag | Pilih titik pada peta, preview dan simpan koordinat sesuai pilihan; tidak mengarang koordinat. |
| BB-13 Klasifikasi intraday | Pengajuan dan jadwal tanggal sama muncul pada daftar kasir, tidak pada antrean pemilik. |
| BB-14 Klasifikasi terjadwal | Jadwal hari mendatang masuk antrean pemilik, tidak pada daftar intraday kasir. |
| BB-15 Tracking tanpa akun | Pelanggan dapat mengecek status dengan verifikasi yang disepakati; data pelanggan lain tidak terbuka. |
| BB-16 Status & riwayat | Setelah benar-benar diserahkan, riwayat tampil; belum diserahkan tetap dalam pengelolaan. |
| BB-17 Laporan | Total, transaksi dan produk terjual dihitung dari transaksi tercatat tanpa duplikasi. |
| BB-18 Navigasi | Active state, rute dan pembatasan sesuai peran; navbar kasir tidak menutupi konten. |
| BB-19 Sheets (jika P2 aktif) | Data tersinkron sesuai kunci unik; kegagalan sinkron tidak menghilangkan transaksi MySQL. |
| BB-20 Ponsel | Katalog, form dan modal dapat dipakai tanpa horizontal overflow. |

**Metode uji sesuai keputusan penelitian saat ini:** **Black Box Testing** untuk fungsi yang diimplementasikan. Tidak memasukkan UAT sebagai metode pengujian wajib. Proses desain prototype dapat menggunakan revisi visual bertahap; nama metode pengembangan yang dicantumkan pada naskah skripsi perlu diselaraskan dengan keputusan akhir pembimbing (lihat §15).

## 15. Keputusan terbuka / hal yang harus dikonfirmasi

| No. | Prioritas | Pertanyaan/keputusan | Dampak |
|---|---|---|---|
| D-01 | **Tinggi** | Apakah role kasir hanya **melihat** pesanan intraday atau juga **menerima, mengubah status dan menandai sudah diserahkan**? | Menentukan aksi pada modal/detail dan state machine. |
| D-02 | **Disetujui pada Fase 7F** | Tunai atau QRIS saat pengajuan atau pengambilan, untuk pesanan intraday dan terjadwal. Petugas mengonfirmasi penerimaan secara manual. | Status pembayaran terpisah dari pengerjaan dan penyerahan. |
| D-03 | **Disetujui pada Fase 7F** | Konfirmasi pembayaran membuat satu penjualan tertaut per pesanan. | Konfirmasi penyerahan tidak membuat transaksi, dan pembayaran pesanan tidak mengurangi stok harian. |
| D-04 | **Tinggi** | Bagaimana menangani pesanan yang diajukan di luar jam operasional atau stok tidak tersedia? | Alur penolakan/negosiasi jadwal tanpa janji otomatis. |
| D-05 | **Tinggi** | Opsi `Diantar`: apakah benar layanan aktif? Siapa yang mengantar, bagaimana jadwal, dan apa status penyerahannya? | Ruang lingkup dan status akhir pesanan. |
| D-06 | **[DISETUJUI]** | Produk dapat ditawarkan untuk **Penjualan** dan **Pesanan** sekaligus. | Dua atribut independen, `is_daily_sale` dan `is_orderable`. |
| D-07 | Sedang | Apakah validasi cek status hanya kode atau kombinasi kode + bukti kepemilikan (misalnya email)? | Perlindungan informasi pelanggan. |
| D-08 | Sedang | Bagaimana mekanisme pesanan custom dan perubahan pesanan? | Perlu data/field dan alur persetujuan bila benar digunakan. |
| D-09 | Sedang | Integrasi Google Sheets: spreadsheet milik siapa, aksesnya siapa, sinkron satu/dua arah, dan interval update? | Scope API, service account, job, dan keamanan. |
| D-10 | Sedang | Apakah bukti bayar QRIS perlu upload? | Jika aktif: hanya file gambar yang valid, batas 5 MB dan pemeriksaan manual. |
| D-11 | Sedang | Final metodologi penelitian: prototyping UI iteratif versus metode pengembangan Waterfall yang sebelumnya dibahas dalam naskah. | Konsistensi BAB I–III dan tahapan pelaporan penelitian. |
| D-12 | Sedang | Kontak WhatsApp resmi, koordinat/alamat toko yang diizinkan untuk publik, foto produk dan harga yang benar. | Mencegah publikasi data simulasi/fiktif. |

**Kebijakan pengembangan:** keputusan `[VALIDASI]` tidak boleh diperlakukan sebagai fitur yang sudah final hanya karena sudah muncul pada mockup Stitch.

## 16. Tahapan implementasi yang disarankan

| Fase | Fokus | Keluaran |
|---|---|---|
| 0. Konsolidasi | Validasi keputusan kritis, audit UI/UX, sitemap, role matrix, perapian desain final | PRD tervalidasi dan backlog implementasi |
| 1. Fondasi | **PHP Native**, HTML/CSS/JavaScript, MySQL, `schema.sql`, koneksi PDO, router PHP, PHP Session, helper role/CSRF dan template layout | Proyek berjalan, login owner/kasir terproteksi tanpa framework |
| 2. Produk & POS | Produk/kategori, stok harian, POS kasir, transaksi, daftar transaksi harian | Alur penjualan harian end-to-end |
| 3. Pelanggan | Beranda, katalog, Kue Hari Ini, form/geotag, konfirmasi, cek status | Pengajuan pesanan publik tanpa akun |
| 4. Pengelolaan pesanan | Routing intraday/terjadwal, tampilan kasir, pengelolaan pemilik, riwayat dan perubahan | Alur pengelolaan pesanan end-to-end |
| 5. Ringkasan & laporan | Dashboard 4 KPI + donut, laporan dan produk terlaris, filter | Data pemilik konsisten dengan transaksi |
| 6. Integrasi opsional | Google Sheets, bukti QRIS, custom/delivery hanya jika disetujui | Fitur tambahan yang tervalidasi |
| 7. Finalisasi | Black Box Testing, audit role, validasi data, responsivitas, deployment/demo, dokumentasi | Artefak pengujian, screenshot, materi seminar/skripsi |

### 16.1 Definition of Done (per fitur)

Fitur dinyatakan selesai bila: (1) UI mengikuti desain yang disetujui, (2) validasi server dan otorisasi tepat, (3) data tersimpan dan dibaca kembali secara konsisten, (4) state kosong/loading/error ditangani, (5) diuji dengan skenario Black Box, (6) tidak melanggar batasan proses bisnis dan tidak menggunakan data simulasi sebagai data nyata.

## 17. Glosarium

- **Penjualan Harian:** pembelian langsung kue yang tersedia pada hari tersebut dan dicatat kasir.
- **Katalog Semua Kue:** kumpulan kue yang dapat dibuat/dipesan, bukan daftar sisa stok hari ini.
- **Kue Hari Ini:** daftar produk penjualan hari itu beserta jumlah kue yang tercatat tersisa.
- **Total Kue:** penjumlahan seluruh kuantitas tersisa pada data penjualan harian.
- **Intraday:** pengajuan dan rencana pemenuhan dilakukan **pada tanggal yang sama**, ditangani melalui daftar kasir.
- **Pesanan Terjadwal:** pesanan dengan jadwal pemenuhan pada hari mendatang; dikelola pemilik.
- **Selesai:** pesanan telah disiapkan/siap diambil, belum tentu telah diserahkan.
- **Diambil:** pesanan telah benar-benar diserahkan kepada pelanggan; masuk riwayat.
- **Laporan Penjualan:** informasi dari transaksi penjualan yang dicatat; **bukan** laporan akuntansi penuh.
- **Pencocokan Penjualan dan Kas:** kegiatan manual pemilik membandingkan laporan dengan uang kas/penerimaan nyata; **bukan** fitur rekonsiliasi otomatis.

---

**Catatan penutup:** dokumen ini adalah PRD untuk mengawali pengembangan aplikasi **PHP Native + MySQL** berdasarkan desain serta keputusan yang telah dibahas sampai 27 November 2026. Setelah validasi proses intraday, pembayaran, pengantaran, dan pelacakan tanpa akun, perbarui versi dokumen sebelum menjadikannya kontrak implementasi final.
