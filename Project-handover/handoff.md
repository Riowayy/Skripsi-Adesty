# Handoff pengembangan Toko Berkat Ikhtiar

Dokumen ini merangkum pekerjaan sampai Fase 7G. Proyek berjalan di `C:/xampp/htdocs/skripsi-adesty` dengan PHP Native, PDO, MariaDB/MySQL InnoDB, HTML, CSS dan JavaScript vanilla. Aturan tanggal bisnis memakai `Asia/Makassar` (WITA).

## Mulai sesi berikutnya

1. Baca [AGENTS.md](AGENTS.md), [codex.md](codex.md), [skills.md](skills.md), [PRD](prd.md), dan [TRD](trd.md). Gunakan [DESIGN.md](DESIGN.md) dan halaman yang berjalan sebagai acuan visual.
2. Jalankan `git status --short` dan `git log --oneline`. Commit `e06ae55` adalah baseline frontend sebelum Fase 7A. Fondasi Fase 7A–7C dan fase integrasi berikutnya dicatat di commit terpisah.
3. Jalankan Apache dan MariaDB di XAMPP. Buka `http://127.0.0.1/skripsi-adesty/login/login.php`. Pemilik masuk ke Dashboard Pemilik dan Kasir masuk ke Penjualan Harian. Halaman [Beranda Pelanggan](../pelanggan/dashboard_pelanggan.php) tersedia tanpa akun.
4. Database lokal `berkat_ikhtiar` memakai skema dasar dan migrasi 002–003. Untuk instalasi baru, ikuti [README database](../database/README.md). Buat akun melalui [CLI](../bin/create-user.php) bila diperlukan. Konfigurasi PDO web/CLI dan unggahan foto produk berada di `C:/xampp/berkat-ikhtiar`, di luar document root.

## Riwayat perubahan

| Fase | Hasil |
| --- | --- |
| 1–2 | Baseline refactor frontend memisahkan stylesheet dan script halaman dari markup, termasuk Login dan POS Penjualan Harian. Desain acuan tetap menjadi dasar untuk refactor per area. |
| 3 | Kedua halaman Kasir memakai PHP dan [navbar bawah bersama](../kasir/partials/navbar.php). CSS dan JS Pesanan Hari Ini dipindah ke aset halaman. Tautan Penjualan/Pesanan memakai rute PHP dengan active state. |
| 4 | Dashboard Pemilik menjadi acuan [sidebar bersama](../dashboard%20owner/partials/sidebar.php) pada lima halaman. Pertahankan profil, collapse/expand, warna, ikon, dan active state. CSS/JS halaman dipisah dan CSS tabel yang berulang dipakai bersama. |
| 5 | Empat halaman Pelanggan beralih ke PHP, dengan [navbar Beranda sebagai partial bersama](../pelanggan/partials/navbar.php). Aset dan tautan PHP dibenahi, serta tampilan, form, dan interaksi demo dipertahankan. |
| 6 | Audit dari Login sampai Pelanggan pada desktop 1440 px dan smoke test 390 px. Foto Login diperbaiki ke [foto-kue-tradisional.jpg](../assets/img/foto-kue-tradisional.jpg) dan teruji HTTP 200. CTA Dashboard Pemilik, judul beberapa halaman, label WITA, dan wrapping navbar publik diperbaiki. [Laporan audit](../FRONTEND_AUDIT.md) adalah catatan historis sebelum integrasi backend. |
| 7A | Menambahkan skema awal 11 tabel, konfigurasi PDO di luar folder web, login tunggal Pemilik/Kasir, hash kata sandi, sesi, regenerasi ID, CSRF, pembatasan percobaan login, RBAC, logout dan CLI akun awal. Rute lama Login `.html` dialihkan melalui rewrite Apache ke PHP. |
| 7B | Pemilik mengelola kategori, produk, foto, harga, dan status. D-06 disetujui dengan dua flag independen `is_daily_sale` dan `is_orderable`. Stok terpisah per produk dan tanggal WITA dengan audit koreksi. Katalog dan Kue Hari Ini membaca MySQL. Migrasi 002 menambah satu tabel audit dan mempertahankan data lama. Pengujian Playwright terisolasi mencatat 68 pemeriksaan lulus. |
| 7C | POS menampilkan stok tersedia dari MySQL, menghitung harga dan kembalian di server, menyimpan header serta detail secara atomik dengan pengurangan stok, dan menampilkan Transaksi Hari Ini dari basis data menurut WITA. Kasir mengonfirmasi QRIS secara manual setelah melihat pembayaran masuk pada sarana resmi toko. |
| 7D | Form publik menyimpan pengajuan dan harga snapshot beserta peristiwa awal `submitted`. Kasir melihat pengajuan intraday hari ini dan Pemilik melihat pengajuan terjadwal menurut WITA. Detail internal bersifat baca-saja sesuai role. |
| 7E | Pemilik menangani pesanan terjadwal dan Kasir menangani intraday hari berjalan. Tahap pengambilan di toko bergerak melalui `submitted → processing → ready → handed_over`. Serah terima memerlukan konfirmasi eksplisit. Status dan log aktor/waktu disimpan bersama. Riwayat Pemilik menampilkan serah terima pesanan terjadwal. |
| 7F | Pelanggan memilih bayar saat pengajuan atau pengambilan. Konfirmasi manual Tunai/QRIS oleh petugas menghasilkan satu penjualan tertaut dengan snapshot item. Pembayaran, pengerjaan, dan penyerahan ditampilkan sebagai keadaan terpisah. |
| 7G | Dashboard V3.0 dan Laporan Penjualan membaca data MySQL. Laporan menggabungkan transaksi POS dan pembayaran pesanan, dengan filter periode/metode, produk terlaris, pagination, serta detail snapshot. Dashboard memiliki empat KPI dan satu donut status. |

## Titik masuk dan aturan yang perlu dijaga

- [Bootstrap sesi](../app/bootstrap.php), [autentikasi](../app/auth.php), dan [koneksi PDO](../app/database.php) dipakai ulang. `.htaccess` melindungi direktori internal serta berkas konfigurasi dan dokumen.
- [Kelola Produk](../dashboard%20owner/kelola_produk.php) memakai [layanan katalog Pemilik](../app/owner-catalog.php). Produk dinonaktifkan agar riwayat terjaga. Kategori yang masih dirujuk produk tidak dapat dihapus. Koreksi stok memerlukan alasan dan jejak akun Pemilik. [Katalog publik](../pelanggan/katalog.php) memakai flag pesanan. [Kue Hari Ini](../pelanggan/kue_harian.php) membaca stok tanggal WITA, termasuk kartu Habis.
- [POS Kasir](../kasir/bt_input_penjualan.php) memakai [layanan penjualan](../app/pos.php) dan [JavaScript POS](../assets/js/pages/kasir-penjualan.js). POST memerlukan role kasir serta CSRF. Server membaca harga dari database dan memakai nominal dalam satuan sen untuk perhitungan desimal. Data transaksi menyimpan snapshot nama, satuan dan harga.
- Skema 7A sudah memiliki `uq_sales_idempotency` dan nomor transaksi unik. POS mengunci produk dan stok dalam urutan ID, lalu menyimpan penjualan, item, dan pengurangan stok dalam satu transaksi. Gunakan kunci draft yang sama saat retry. Harga yang berubah atau stok kurang menghasilkan konflik tanpa penyimpanan parsial.
- `sold_at` tersimpan dalam UTC dan `stock_date` adalah tanggal bisnis WITA. Batas daftar harian berasal dari awal hari WITA yang dikonversi ke UTC. Status `completed` menandai penjualan tercatat. Tunai memiliki jumlah diterima dan kembalian. Pada QRIS kedua kolom tersebut `NULL`.
- [Form Pesanan](../pelanggan/form_pesanan.php) memakai [layanan pengajuan](../app/orders.php) dengan CSRF, pembatasan pengajuan per IP, serta draft idempoten yang terikat sesi. Alamat dan geotag wajib sesuai desain. Geotag dapat dipilih melalui peta Leaflet/OpenStreetMap atau diisi sebagai koordinat. Produk harus aktif dan `is_orderable`. Form menampilkan konfirmasi setelah commit tanpa menyediakan pencarian detail publik.
- [Antrean Kasir](../kasir/pesanan_harian.php) dan [Antrean Pemilik](../dashboard%20owner/kelola_pesanan.php) memakai [layanan antrean](../app/order-queue.php). Detail dimuat setelah pemeriksaan role dan jenis pesanan cocok. `submitted` berarti **Menunggu Pemeriksaan**, dengan jadwal di luar jam biasa ditandai pada detail.
- Instruksi Fase 7E menetapkan cakupan D-01 untuk pengambilan di toko. Kasir dapat memeriksa, memajukan status, dan mengonfirmasi penyerahan pada antrean intraday hari WITA berjalan. Tampilan Kasir mengelompokkan `submitted` dan `processing` di filter Menunggu / Diproses, dengan label berbeda pada setiap baris. Pesanan intraday yang melewati hari tetap tersimpan. Kebijakan penanganannya masih menunggu D-04.
- [Riwayat Pemilik](../dashboard%20owner/riwayat.php) bersifat baca-saja, terbatas pada pesanan terjadwal dengan log serah terima. Estimasi yang tampil berasal dari pengajuan. Ekspor masih belum tersedia.
- D-02/D-03 ditetapkan pada 7F. [Layanan konfirmasi pembayaran](../app/order-payments.php) mengunci pesanan dan menyimpan penjualan serta detail secara atomik. `sales_transactions.order_id` unik dan nullable. POS langsung memakai `NULL`. Status bayar berasal dari transaksi tertaut, sedangkan status `handed_over` berasal dari konfirmasi penyerahan. Pesanan terjadwal yang sudah diserahkan dan pembayarannya belum terkonfirmasi tetap tersedia di antrean Pemilik untuk konfirmasi. Riwayat menunjukkan status bayar yang sama secara baca-saja.
- Migrasi 003 mempertahankan waktu bayar pesanan lama sebagai `NULL`. Jika pembayaran lama pernah dicatat secara manual sebagai transaksi POS langsung, cocokkan dengan riwayat sebelum mengonfirmasi pesanan agar pencatatan historis tidak terhitung dua kali.
- [Laporan Penjualan](../dashboard%20owner/laporan.php) dan [Dashboard](../dashboard%20owner/dashboard.php) menggunakan [query laporan bersama](../app/sales-report.php). Transaksi `completed` dihitung sekali dari header. Snapshot item menyediakan nama, harga, satuan, dan jumlah. Filter periode memakai batas hari WITA yang dikonversi ke UTC. Dashboard menampilkan penjualan hari berjalan dan seluruh pesanan pada empat status pengerjaan yang berlaku, lintas jenis pesanan. Ringkasan transaksi dan detailnya hanya dapat diakses Pemilik.

## Verifikasi integrasi

- Fase 7G lulus 7 skenario Playwright/XAMPP, termasuk agregasi tanpa duplikasi, batas hari WITA, filter, pagination, snapshot detail, Dashboard V3.0, dan RBAC. Lint tiga PHP serta satu JavaScript yang diubah lulus. Tidak ada artefak browser atau migrasi baru.
- Fase 7F lulus 8 skenario Playwright/XAMPP, mencakup migrasi data lama, pengajuan, tunai dan QRIS, riwayat, RBAC, CSRF, pengiriman ulang oleh dua petugas, serta rollback detail. Stok harian dan status pengerjaan tetap sesuai sebelum konfirmasi. Lint terbatas pada file yang diubah. Pengujian tidak menghasilkan artefak browser.
- Fase 7E lulus 7 skenario Playwright/XAMPP untuk kedua antrean, riwayat, batas WITA, RBAC, CSRF, transisi tidak sah atau berulang, serta rollback saat log gagal. Pemeriksaan SQL memastikan stok, pembayaran dan POS tetap sama. Empat PHP dan satu JavaScript yang diubah lulus lint. Pengujian tidak menghasilkan artefak browser.
- Fase 7D lulus 61 pemeriksaan Playwright di XAMPP terisolasi. Uji mencakup form publik, pemuatan peta, validasi geotag, klasifikasi WITA, konfirmasi sesudah simpan, penolakan akses lintas role, CSRF, pembatasan pengajuan, duplikasi, serta rollback header dan item. Database uji membuktikan pengajuan tidak mengubah stok atau membuat transaksi POS.
- Enam pemeriksaan tambahan menguji ulang POS sesudah helper nominal dipakai bersama. Sintaks lulus untuk 34 PHP dan 10 JavaScript. Arsip `fase7d-evidence.zip` pada sesi Fase 7D memuat hasil dan tangkapan layar 1440 px serta 390 px.

### Bukti Fase 7C

- XAMPP dan Playwright menjalankan 56 pemeriksaan pada database uji terisolasi. Cakupannya meliputi akses lintas role, CSRF, filter stok, pemuatan foto produk, keranjang, Tunai, kembalian desimal, konfirmasi manual QRIS, batas tengah malam WITA, idempotensi, perebutan stok terakhir, dan retry setelah respons hilang.
- Trigger khusus di database uji menggagalkan item kedua setelah item pertama ditulis dan stoknya dikurangi. Pemeriksaan SQL membuktikan header, detail dan stok kembali ke keadaan sebelumnya. Database lokal tetap menyimpan dua akun yang sudah ada. Data produk, stok dan penjualan toko masih kosong saat pengecekan.
- Pemeriksaan sintaks lulus untuk 32 PHP dan 11 JavaScript. Screenshot sebelum dan sesudah pada 1440 px serta smoke test 390 px tersedia dalam arsip `fase7c-evidence.zip` yang dibagikan pada sesi Fase 7C.

## Pekerjaan yang masih terbuka

- Pemilik perlu memasukkan katalog, foto resmi, serta stok harian toko agar POS menampilkan produk yang tersedia. Untuk QRIS langsung, gunakan QRIS resmi yang tersedia di toko. Aset QRIS resmi yang bisa ditampilkan dalam POS belum diberikan.
- Pembatalan, penanganan jadwal yang tidak terpenuhi, pengantaran, cek status publik, dan perubahan rincian menunggu keputusan terkait D-04, D-05, D-07, dan D-08. Pilihan Diantar tetap terlihat pada form dan dinonaktifkan sampai D-05 diputuskan.
- Tombol Lihat Spreadsheet masih dinonaktifkan sampai integrasi Google Sheets diputuskan pada D-09. Unggahan bukti bayar menunggu D-10.
- Gambar hero lama Kue Hari Ini dan Form Pesanan mengembalikan HTML. Ganti setelah aset yang cocok dan resmi tersedia. Dependensi frontend CDN masih mengikuti baseline desain. Lihat batasan responsive dan aset di [audit Fase 6](../FRONTEND_AUDIT.md).
