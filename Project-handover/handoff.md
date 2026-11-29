# Handoff pengembangan Toko Berkat Ikhtiar

Dokumen ini merangkum pekerjaan dan pembaruan aplikasi hingga 29 November 2026. Proyek berjalan di `C:/xampp/htdocs/skripsi-adesty` dengan PHP Native, PDO, MariaDB/MySQL InnoDB, HTML, CSS dan JavaScript vanilla. Aturan tanggal bisnis memakai `Asia/Makassar` (WITA).

## Mulai sesi berikutnya

1. Baca [AGENTS.md](AGENTS.md), [codex.md](codex.md), [skills.md](skills.md), serta bagian [PRD](prd.md) dan [TRD](trd.md) yang relevan. Gunakan [DESIGN.md](DESIGN.md) dan halaman yang berjalan sebagai acuan visual. Pakai skill lokal yang sesuai, terapkan DRY, KISS, dan YAGNI, lalu lakukan satu pemeriksaan penyederhanaan dan uji terarah.
2. Jalankan `git status --short` dan `git log --oneline`. Commit `e06ae55` adalah baseline frontend sebelum Fase 7A. Fondasi Fase 7A–7C dan fase integrasi berikutnya dicatat di commit terpisah.
3. Jalankan Apache dan MariaDB di XAMPP. Buka `http://127.0.0.1/skripsi-adesty/login/login.php`. Pemilik masuk ke Dashboard Pemilik dan Kasir masuk ke Penjualan Harian. Halaman [Beranda Pelanggan](../pelanggan/dashboard_pelanggan.php) tersedia tanpa akun.
4. Pemeriksaan skema baca-saja pada 29 November menemukan penanda migrasi 002–005 di database lokal `berkat_ikhtiar`. Untuk instalasi baru, ikuti [README database](../database/README.md). Buat akun melalui [CLI](../bin/create-user.php) bila diperlukan. Konfigurasi PDO web/CLI dan unggahan foto produk berada di `C:/xampp/berkat-ikhtiar`, di luar document root.

## Pembaruan 29 November 2026

- [Dashboard Pemilik](../dashboard%20owner/dashboard.php) menampilkan tooltip **Status Pesanan** saat segmen donut ditunjuk dengan mouse atau difokuskan dengan Tab. Label dan jumlah memakai data yang sama dengan legenda. Tujuh skenario Playwright lulus dengan data uji, termasuk pergantian segmen, fokus keyboard, grafik kosong, dan viewport sempit.
- Detail di [Kelola Pesanan Pemilik](../dashboard%20owner/kelola_pesanan.php), [Riwayat Pemilik](../dashboard%20owner/riwayat.php), dan [Pesanan Harian Kasir](../kasir/pesanan_harian.php) memakai [tombol Google Maps bersama](../app/order-map-link.php) di bawah geotag. [Respons detail internal](../app/order-queue.php) menyusun URL petunjuk arah dari koordinat tersimpan. Tombol tersembunyi jika geotag kosong. Uji Playwright mencakup tujuan yang tepat, tab baru, keyboard, dan batas akses. JavaScript lama dapat mereproduksi geotag terlihat dengan tombol tersembunyi. Ketiga halaman kini memuat `order-queue.js` dengan versi berdasarkan waktu perubahan berkas. Regresi ini lulus di Apache dengan database terpisah. Navigasi di perangkat fisik belum diuji.
- Dropdown **Semua Status** di Kelola Pesanan Pemilik memakai satu panah bawah. Dropdown **Jadwal Terdekat/Terjauh** memakai satu ikon panah atas-bawah. Enam pemeriksaan Playwright lulus, termasuk filter, pengurutan, keyboard, dan viewport sempit.
- Jumlah pada [Form Pesanan Pelanggan](../pelanggan/form_pesanan.php) dan [keranjang POS Kasir](../kasir/bt_input_penjualan.php) bisa diketik atau diubah lewat tombol **+** dan **−**. Form Pelanggan memvalidasi bilangan bulat sesuai batas pengajuan. POS langsung menghitung ulang subtotal dan total saat jumlah valid, serta memblokir penyimpanan jika jumlah di luar batas stok. Tujuh skenario Playwright lulus dengan database terpisah, termasuk transaksi 237 pcs yang menyisakan 13 dari 250 pcs.
- [Kue Hari Ini](../pelanggan/kue_harian.php) memakai [foto jajanan manis di tampah](../assets/img/hero-kue-hari-ini.webp). **Buat Pesanan Kue** memakai [foto risoles, pastel, dan tahu isi dalam kotak](../assets/img/hero-buat-pesanan-gorengan.webp). Kedua foto dibuat dengan ImageGen dan disajikan sebagai WebP lokal melalui [partial banner](../pelanggan/partials/hero-kue.php). Uji browser mencakup 390 px, 1440 px, reduced motion, dan latar hijau cadangan saat gambar gagal dimuat. [Foto kotak kue manis sebelumnya](../assets/img/hero-buat-pesanan-kue.webp) tersedia sebagai alternatif lokal.

Lint PHP dan JavaScript yang diubah serta `git diff --check` lulus pada pemeriksaan terkait. Perubahan sesi ini tidak memerlukan migrasi. Saat handoff diperbarui, `HEAD` berada di `7615097`, staging kosong, dan perubahan masih tersimpan di working tree.

## Riwayat perubahan

| Fase | Hasil |
| --- | --- |
| 1–2 | Baseline refactor frontend memisahkan stylesheet dan script halaman dari markup, termasuk Login dan POS Penjualan Harian. Desain acuan tetap menjadi dasar untuk refactor per area. |
| 3 | Kedua halaman Kasir memakai PHP dan [navbar bawah bersama](../kasir/partials/navbar.php). CSS dan JS Pesanan Hari Ini dipindah ke aset halaman. Tautan Penjualan/Pesanan memakai rute PHP dengan active state. |
| 4 | Dashboard Pemilik menjadi acuan [sidebar bersama](../dashboard%20owner/partials/sidebar.php) pada lima halaman. Pertahankan profil, collapse/expand, warna, ikon, dan active state. CSS/JS halaman dipisah dan CSS tabel yang berulang dipakai bersama. |
| 5 | Empat halaman Pelanggan beralih ke PHP, dengan [navbar Beranda sebagai partial bersama](../pelanggan/partials/navbar.php). Aset dan tautan PHP dibenahi, serta tampilan, form, dan interaksi demo dipertahankan. |
| 6 | Audit dari Login sampai Pelanggan pada desktop 1440 px dan smoke test 390 px. Foto Login diperbaiki ke [foto-kue-tradisional.jpg](../assets/img/foto-kue-tradisional.jpg) dan teruji HTTP 200. CTA Dashboard Pemilik, judul beberapa halaman, label WITA, dan wrapping navbar publik diperbaiki. [Laporan audit](../FRONTEND_AUDIT.md) adalah catatan historis sebelum integrasi backend. |
| 7A | Menambahkan skema awal 11 tabel, konfigurasi PDO di luar folder web, login tunggal Pemilik/Kasir, hash kata sandi, sesi, regenerasi ID, CSRF, pembatasan percobaan login, RBAC, logout dan CLI akun awal. Rute lama Login `.html` dialihkan melalui rewrite Apache ke PHP. |
| 7B | Pemilik mengelola kategori, produk, foto, harga, dan status. D-06 disetujui dengan dua flag independen `is_daily_sale` dan `is_orderable`. Stok awal dicatat saat produk dibuat; sisa stok terpisah per produk/tanggal WITA dan berkurang otomatis dalam transaksi POS. Katalog dan Kue Hari Ini membaca MySQL. Migrasi 002 menambah satu tabel audit dan mempertahankan data lama. Pengujian Playwright terisolasi mencatat 68 pemeriksaan lulus. |
| 7C | POS menampilkan stok tersedia dari MySQL, menghitung harga dan kembalian di server, menyimpan header serta detail secara atomik dengan pengurangan stok, dan menampilkan Transaksi Hari Ini dari basis data menurut WITA. Kasir mengonfirmasi QRIS secara manual setelah melihat pembayaran masuk pada sarana resmi toko. |
| 7D | Form publik menyimpan pengajuan dan harga snapshot beserta peristiwa awal `submitted`. Kasir melihat pengajuan intraday hari ini dan Pemilik melihat pengajuan terjadwal menurut WITA. Detail internal bersifat baca-saja sesuai role. |
| 7E | Pemilik menangani pesanan terjadwal dan Kasir menangani intraday hari berjalan. Tahap pengambilan di toko bergerak melalui `submitted → processing → ready → handed_over`. Serah terima memerlukan konfirmasi eksplisit. Status dan log aktor/waktu disimpan bersama. Riwayat Pemilik menampilkan serah terima pesanan terjadwal. |
| 7F | Pelanggan memilih bayar saat pengajuan atau pengambilan. Konfirmasi manual Tunai/QRIS oleh petugas menghasilkan satu penjualan tertaut dengan snapshot item. Pembayaran, pengerjaan, dan penyerahan ditampilkan sebagai keadaan terpisah. |
| 7G | Dashboard V3.0 dan Laporan Penjualan membaca data MySQL. Laporan menggabungkan transaksi POS dan pembayaran pesanan, dengan filter periode/metode, produk terlaris, pagination, serta detail snapshot. Dashboard memiliki empat KPI dan satu donut status. |

## Perubahan setelah Fase 7G — 28 November 2026

- Login: tombol mata mengganti ikon dan tipe input password dengan benar.
- Sidebar Pemilik: [partial bersama](../dashboard%20owner/partials/sidebar.php) menyimpan status tertutup dan memulihkannya sebelum halaman dirender pada lima halaman Pemilik. Tombol Keluar berada di bawah kartu Pemilik dengan gaya merah dan tooltip yang sama dengan item sidebar.
- Select/dropdown: panah bawaan dinonaktifkan pada kontrol yang sudah memakai ikon panah sendiri agar tidak tampil ganda.
- Kelola Produk: satuan produk baru dibakukan menjadi `pcs`; form menampilkan kolom `Jumlah` untuk stok awal hari ini. Pengaturan stok manual dan tombol `Tampilkan Stok` dihapus. Sisa stok harian ditampilkan dari data stok dan berkurang otomatis melalui transaksi POS.
- Nominal: helper [money-input.js](../assets/js/components/money-input.js) memformat input harga produk dan uang tunai dengan titik pemisah ribuan. Tampilan nominal menggunakan formatter Rupiah yang sudah digunakan tiap halaman.
- POS Kasir: tombol nominal cepat dihapus; kasir mengetik uang pembeli. Kembalian dihitung langsung. Jika pembayaran kurang, jumlah kekurangan dan pesan validasi ditampilkan, tombol simpan dinonaktifkan, dan server tetap menolak nominal yang kurang. QRIS memakai [qris.jpeg](../assets/img/qris.jpeg); gambar dapat dibuka pada dialog layar penuh dan ditutup dengan tombol atau Escape.
- Riwayat Pemilik: filter tanggal menjadi filter bulan; Reset membersihkan pencarian dan bulan serta memulihkan ringkasan; hanya Ekspor Excel yang tersedia. Tombol Cetak Rekap dihapus; ekspor XLSX tersedia melalui [export-riwayat.php](../dashboard%20owner/export-riwayat.php).
- Pelanggan: filter kategori katalog menjadi dropdown yang menerapkan pilihan langsung sambil mempertahankan pencarian dan urutan. Empat halaman pelanggan memakai animasi hero, reveal saat scroll, parallax ringan, dan smooth scroll melalui [customer-motion.js](../assets/js/components/customer-motion.js) dan [partial aset CDN](../pelanggan/partials/customer-motion-assets.php). Reduced Motion memakai fade singkat tanpa perpindahan posisi dan menonaktifkan parallax serta Lenis.
- Animasi publik memakai GSAP 3.15.1, ScrollTrigger dan SplitText; Lenis 1.3.28; serta Motion JavaScript 14.14.0. Ini halaman PHP/JavaScript vanilla, jadi API React/Framer Motion tidak dipakai. Library dimuat dari CDN.

## Titik masuk dan aturan yang perlu dijaga

- [Bootstrap sesi](../app/bootstrap.php), [autentikasi](../app/auth.php), dan [koneksi PDO](../app/database.php) dipakai ulang. `.htaccess` melindungi direktori internal serta berkas konfigurasi dan dokumen.
- [Kelola Produk](../dashboard%20owner/kelola_produk.php) memakai [layanan katalog Pemilik](../app/owner-catalog.php). Produk dinonaktifkan agar riwayat terjaga. Kategori yang masih dirujuk produk tidak dapat dihapus. Stok awal dicatat ketika produk dibuat. Pemilik dapat mencatat atau mengoreksi sisa stok per tanggal WITA melalui modal Edit Produk, dan POS Kasir menguranginya otomatis dan atomik. Satuan produk baru `pcs`. [Katalog publik](../pelanggan/katalog.php) memakai flag pesanan, pencarian, kategori dropdown, dan urutan. [Kue Hari Ini](../pelanggan/kue_harian.php) membaca stok tanggal WITA, termasuk kartu Habis.
- [POS Kasir](../kasir/bt_input_penjualan.php) memakai [layanan penjualan](../app/pos.php), [JavaScript POS](../assets/js/pages/kasir-penjualan.js), dan [helper input nominal](../assets/js/components/money-input.js). POST memerlukan role kasir serta CSRF. Server membaca harga dari database dan memakai nominal dalam satuan sen untuk perhitungan desimal. Transaksi menyimpan snapshot nama, satuan, harga, jumlah diterima dan kembalian tunai. QRIS dikonfirmasi manual oleh petugas; gambar QRIS pada panel dapat diperbesar.
- Skema 7A sudah memiliki `uq_sales_idempotency` dan nomor transaksi unik. POS mengunci produk dan stok dalam urutan ID, lalu menyimpan penjualan, item, dan pengurangan stok dalam satu transaksi. Gunakan kunci draft yang sama saat retry. Harga yang berubah atau stok kurang menghasilkan konflik tanpa penyimpanan parsial.
- `sold_at` tersimpan dalam UTC dan `stock_date` adalah tanggal bisnis WITA. Batas daftar harian berasal dari awal hari WITA yang dikonversi ke UTC. Status `completed` menandai penjualan tercatat. Tunai memiliki jumlah diterima dan kembalian. Pada QRIS kedua kolom tersebut `NULL`.
- [Form Pesanan](../pelanggan/form_pesanan.php) memakai [layanan pengajuan](../app/orders.php) dengan CSRF, pembatasan pengajuan per IP, serta draft idempoten yang terikat sesi. Alamat dan geotag wajib sesuai desain. Geotag dapat dipilih melalui peta Leaflet/OpenStreetMap atau diisi sebagai koordinat. Produk harus aktif dan `is_orderable`. Form menampilkan konfirmasi setelah commit tanpa menyediakan pencarian detail publik.
- [Antrean Kasir](../kasir/pesanan_harian.php) dan [Antrean Pemilik](../dashboard%20owner/kelola_pesanan.php) memakai [layanan antrean](../app/order-queue.php). Detail dimuat setelah pemeriksaan role dan jenis pesanan cocok. `submitted` berarti **Menunggu Pemeriksaan**, dengan jadwal di luar jam biasa ditandai pada detail.
- Instruksi Fase 7E menetapkan cakupan D-01 untuk pengambilan di toko. Kasir dapat memeriksa, memajukan status, dan mengonfirmasi penyerahan pada antrean intraday. Sejak Fase 7I-C, antrean mencakup hari WITA berjalan dan pesanan lama yang belum diserahkan atau masih menunggu konfirmasi pembayaran. Filter Menunggu / Diproses mengelompokkan `submitted` dan `processing` dengan label masing-masing.
- [Riwayat Pemilik](../dashboard%20owner/riwayat.php) bersifat baca-saja, terbatas pada pesanan terjadwal dengan log serah terima. Estimasi yang tampil berasal dari pengajuan. Pemilik dapat mengunduh XLSX sesuai filter bulan dan pencarian melalui [ekspor Riwayat](../dashboard%20owner/export-riwayat.php).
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

- Pemilik perlu melengkapi katalog, foto produk, dan stok tanggal WITA yang ingin ditawarkan. QRIS resmi toko tersedia di `assets/img/qris.jpeg` dan pembayaran diperiksa manual.
- Pembatalan, penanganan jadwal yang tidak terpenuhi, cek status publik, dan perubahan rincian masih menunggu keputusan terkait D-04, D-07, dan D-08. Pilihan **Diantar ke Alamat** sudah aktif dan petugas dapat membuka petunjuk arah dari geotag pesanan.
- Tombol Lihat Spreadsheet masih dinonaktifkan sampai integrasi Google Sheets diputuskan pada D-09. Unggahan bukti bayar menunggu D-10.
- Halaman pelanggan memuat GSAP, Motion, dan Lenis dari CDN. [Audit Fase 6](../FRONTEND_AUDIT.md) memuat kondisi sebelum integrasi backend dan pembaruan banner lokal.

## Verifikasi perubahan setelah Fase 7G

- PHP yang disentuh pada perubahan terbaru lulus `php -l`; JavaScript yang disentuh lulus `node --check`. `git diff --check` tidak menemukan whitespace error; Git hanya memberi peringatan konversi akhir baris LF/CRLF pada working copy.
- Lima URL CDN GSAP, ScrollTrigger, SplitText, Lenis, dan Motion mengembalikan HTTP 200 saat diperiksa.
- Pemeriksaan Playwright pada Kue Hari Ini mengonfirmasi GSAP, SplitText, dan ScrollTrigger aktif dalam mode normal tanpa error console. Saat Reduced Motion disimulasikan, judul/kartu tetap memakai fade singkat, sedangkan Lenis dan parallax dinonaktifkan. Sumber gambar hero masih gagal dimuat (`naturalWidth: 0`), sehingga parallax pada hero tidak terlihat; parallax foto produk tetap aktif. Tiga halaman pelanggan lain belum diperiksa ulang secara visual pada sesi ini.

## Audit integrasi end-to-end — 28 November 2026

HEAD `6059294` masih menjadi commit terakhir. Saat audit dimulai, 30 berkas terlacak berbeda dari HEAD, termasuk satu penghapusan partial stok, dan lima berkas baru belum terlacak. Staging kosong. Kondisi Git menunjukkan pekerjaan pasca-7G belum di-commit. Titik persis sesi CMD terputus belum diketahui. Audit hanya memperbarui dokumen ini.

| Area | Status | Bukti dan batas |
| --- | --- | --- |
| Login, sesi, RBAC, CSRF, koneksi utama | TERINTEGRASI | PDO mengarah ke `berkat_ikhtiar`. Ada dua role aktif. MariaDB 10.11.16 memakai InnoDB, indeks unik utama tersedia, dan akun aplikasi memiliki izin UPDATE khusus kolom `orders.status`. Login kedua role, rotasi sesi, akses silang, dan CSRF diuji pada database terisolasi. |
| Produk, kategori, stok | PARSIAL | Tambah produk/kategori, proteksi kategori terpakai, dan pembacaan katalog/POS terhubung. Stok dibuat hanya saat produk baru ditambahkan untuk tanggal WITA tersebut. Kiriman ulang tambah produk membuat produk dan stok kedua. |
| POS | TERINTEGRASI | Uji tunai membuktikan harga dan kembalian dari server, penolakan stok atau uang kurang, kewajiban konfirmasi QRIS, retry satu kunci menghasilkan satu penjualan, dan rollback header, detail, serta stok saat item kedua gagal. |
| Form dan katalog pelanggan | TERINTEGRASI | Katalog, Kue Hari Ini, daftar produk dalam form, pengajuan, dan bukti pengajuan membaca/menyimpan MySQL. Kiriman ulang draft yang sama menghasilkan nomor yang sama. |
| Antrean, status, pembayaran pesanan | PARSIAL | Endpoint mengelompokkan intraday dan terjadwal menurut WITA, mencatat status, dan mengunci pembayaran hingga satu transaksi tertaut. Tombol Detail/Lihat di kedua antrean gagal sebelum request dikirim. QRIS saat pengajuan menyimpan pilihan, tetapi form hanya mengarahkan ke sarana resmi tanpa menampilkan kode pembayaran. |
| Dashboard, Laporan, Riwayat dan XLSX | TERINTEGRASI | Dashboard dan Laporan menampilkan nilai gabungan POS dan pembayaran pesanan. Riwayat terjadwal dan file XLSX lulus uji hasil filter bulan dan pencarian. |
| Beranda, sinkronisasi tampilan dan akses perangkat | PARSIAL | Beranda masih memuat kartu/harga statis dan tautan `wa.me/` kosong. Halaman yang membaca database memperoleh data terbaru saat dimuat ulang. POS dan aksi antrean memicu reload lokal setelah berhasil. Tab/perangkat lain tidak diperbarui otomatis. Redirect Apache tetap relatif saat Host alternatif disimulasikan. Tunnel eksternal belum terverifikasi. |
| Fitur tertunda | BELUM | Cek status publik, pengantaran, pembatalan/penjadwalan ulang, perubahan rincian/custom, Google Sheets, dan unggah bukti bayar menunggu keputusan terkait. |

### Prioritas dan urutan perbaikan

1. **P1 — Pulihkan kedua antrean.** `order-queue.js` memanggil `BigInt(row.dataset.totalCents)` dan menulis elemen ringkasan yang hanya tersedia pada Riwayat. Playwright mereproduksi `Cannot convert undefined to a BigInt` pada kedua antrean berisi data, dan klik Detail/Lihat tidak memicu request. Batasi logika ringkasan pada Riwayat, lalu uji detail, status, pembayaran, dan filter lewat browser.
2. **P1 — Putuskan pengisian stok lintas hari.** Produk lama tanpa baris stok tanggal WITA berjalan hilang dari POS dan Kue Hari Ini. Saat ini produk harus dibuat baru untuk memperoleh stok awal melalui UI. Setelah kebijakannya diputuskan, tangani sekaligus pengulangan kiriman tambah produk agar stok dan katalog tidak terduplikasi.
3. **P2 — Verifikasi konfigurasi Tunnel sebelum akses lintas perangkat.** Simulasi origin HTTP dengan `X-Forwarded-Proto: https` mempertahankan redirect relatif, tetapi cookie sesi tidak memiliki `Secure`. Rate limit memakai `REMOTE_ADDR`, sehingga klien dapat berbagi kuota jika origin hanya melihat alamat proxy. Periksa pemetaan HTTPS dan IP klien dari proxy tepercaya, lalu uji hostname Tunnel dari perangkat kedua. [Header Cloudflare](https://developers.cloudflare.com/fundamentals/reference/http-headers/)
4. **P2 — Selesaikan keputusan operasional dan konten.** Intraday lewat tengah malam keluar dari antrean kasir dan tidak masuk antrean pemilik. Tentukan penanganannya, perjelas QRIS saat pengajuan, dan selaraskan pratinjau Beranda serta kontak resmi dengan data toko.
5. **P3 — Periksa tampilan sempit dan aset.** Pada viewport 390 px, lebar dokumen Kelola Produk 500 px, Laporan 600 px, dan POS 419 px. Rute yang diukur muat pada 1440 px. Beranda, Katalog, Kue Hari Ini, dan Form Pesanan tidak melampaui viewport 390 px. Gambar hero Kue Hari Ini masih gagal dimuat.

Delapan pemeriksaan terarah mencakup database utama baca-saja, HTTP Apache/redirect, autentikasi, katalog/stok, POS, pesanan/laporan/XLSX, browser 390/1440 px, dan lint 18 PHP serta 8 JavaScript berikut `git diff --check`. Semua operasi tulis pengujian memakai MariaDB terpisah dan data sintetis. Uji pengiriman ulang dilakukan berurutan. Tidak ada screenshot, video, atau trace.

## Fase 7I-A — Perbaikan antrean Pemilik dan Kasir

Temuan pertama audit sudah diperbaiki di [order-queue.js](../assets/js/pages/order-queue.js). Filter bersama sebelumnya menghitung jumlah Rupiah dari atribut `data-total-cents` dan menulis elemen ringkasan yang hanya tersedia di Riwayat. Pada kedua antrean, error saat inisialisasi menghentikan pemasangan handler tombol Detail/Lihat. Filter dan hitungan baris kini tetap dipakai bersama, dengan perhitungan dan pembaruan ringkasan khusus pada Riwayat.

Enam skenario Playwright lulus dengan MariaDB terpisah dan data sintetis. Cakupannya meliputi antrean kosong, detail dan pencarian sesuai role, transisi status hingga penyerahan, konfirmasi Tunai/QRIS manual, RBAC/CSRF dan konfirmasi ulang, serta detail baca-saja, filter bulan, reset dan XLSX pada Riwayat. Uji SQL memastikan satu transaksi per pesanan dan stok POS tidak berubah. `node --check`, lint enam PHP terkait, dan `git diff --check` lulus.

Perubahan fase ini tersimpan di working tree. Blok filter yang diperbaiki bergantung pada perubahan Riwayat pra-7I-A yang juga masih berada di working tree, sehingga satu commit untuk fase ini akan ikut membawa bagian perubahan sebelumnya.

## Fase 7I-B — Stok harian dan pencegahan produk ganda

Temuan stok lintas hari pada audit ditangani di Kelola Produk. Pemilik memilih tanggal WITA dan membuka **Atur Stok** pada produk Penjualan aktif. Pencatatan pertama mengisi stok awal dan sisa. Koreksi memperbarui sisa dengan alasan dan jejak aktor, jumlah sebelum, serta jumlah sesudah. Server mengunci produk lalu stok sesuai urutan POS dan menolak perubahan dari form usang bila sisa sudah berubah. Setiap tanggal memiliki baris sendiri. POS dan Kue Hari Ini tetap membaca tanggal berjalan, sedangkan Katalog tetap memakai flag pesanan.

[Migrasi 004](../database/migrations/004_product_create_requests.sql) menambah kunci unik formulir Tambah Produk. Produk lama tetap memiliki kunci `NULL` dan nama yang sama tetap diperbolehkan. Pembuatan produk, stok awal, dan log berada dalam satu transaksi. Retry dengan kunci yang sama mengakui hasil yang sudah tersimpan. Migrasi diuji pada MariaDB terpisah dan belum diterapkan pada `berkat_ikhtiar`.

Tujuh skenario Playwright/HTTP dan pemeriksaan SQL lulus. Cakupannya meliputi migrasi dengan data lama, isi stok melalui UI, pemisahan tanggal dan tampilan publik/POS, koreksi setelah POS, validasi dan hak akses, retry berurutan dan paralel, serta rollback saat log gagal. Lint empat PHP dan satu JavaScript serta `git diff --check` lulus. Perbaikan masih di working tree karena perubahan pencatatan stok dan produk bertumpang tindih dengan perubahan Kelola Produk sebelumnya.

## Pengeditan produk dan stok dalam satu modal

- Modal Edit Produk memuat sisa stok untuk tanggal WITA yang dipilih. Tanggal tanpa baris stok menampilkan **Belum diatur pada tanggal ini** dan dapat dibiarkan kosong saat hanya mengedit informasi produk. Stok dapat diisi untuk produk Penjualan aktif. Kolom alasan muncul saat jumlah diubah.
- **Simpan Perubahan** menggabungkan pembaruan produk, stok, dan log dalam satu transaksi. Saat jumlah diedit, server membandingkan sisa yang dimuat dengan sisa terkunci sebelum menulis. Konflik stok atau kegagalan log juga membatalkan perubahan produk. Tombol dan modal Atur Stok terpisah sudah dihapus. Form Tambah Produk tetap memakai Jumlah untuk stok awal hari berjalan dan kunci unik dari migrasi 004.
- Tujuh skenario Playwright/HTTP dan SQL lulus pada MariaDB terpisah. Skenario mencakup pilihan tanggal dan stok kosong, simpan gabungan, koreksi usang setelah transaksi POS, rollback karena kegagalan log dan kendala produk, edit informasi tanpa perubahan stok, RBAC/CSRF dan validasi, serta stok awal dan retry Tambah Produk. Lint tiga PHP, satu JavaScript, dan `git diff --check` lulus. Sesi ini tidak menambah migrasi dan tidak mengubah database utama.

## Fase 7I-C — Pesanan intraday tertunda

Daftar dan Detail Kasir menampilkan seluruh intraday hari WITA berjalan serta pesanan dari tanggal sebelumnya yang belum diserahkan. Pesanan pengambilan yang sudah diserahkan tetap tampil selama pembayaran belum dikonfirmasi. Setelah serah terima dan pembayaran lengkap, pesanan lama keluar dari antrean. Tanggal pengambilan ditampilkan pada baris lama di kolom yang sama.

Pemilik tetap menangani pesanan terjadwal. Perubahan status dan konfirmasi pembayaran tetap memeriksa role, CSRF, dan lingkup jenis pesanan. Permintaan konfirmasi ulang bisa menemukan penjualan yang sudah tersimpan walau pesanan lama sudah keluar dari antrean. Indeks unik dan penguncian yang ada tetap mencegah transaksi ganda.

Tujuh skenario Playwright/HTTP dan SQL lulus pada MariaDB terpisah. Cakupan meliputi batas tengah malam WITA, visibilitas pesanan selesai dan belum dibayar, alur Detail hingga serah terima, konfirmasi Tunai/QRIS dan retry paralel, RBAC/CSRF dan antrean Pemilik, serta rollback pembayaran. Lint lima PHP, satu JavaScript, dan `git diff --check` lulus. Database utama tidak diubah dan lingkungan uji dibersihkan setelah pengujian.

## Fase 7I-D — Beranda Pelanggan memakai MySQL

[Beranda Pelanggan](../pelanggan/dashboard_pelanggan.php) memakai query katalog yang sama untuk menampilkan maksimal empat produk aktif yang dapat dipesan, menurut nama lalu ID. Foto memakai endpoint produk yang sudah ada. Jika belum ada foto atau berkasnya hilang, kartu menampilkan **Foto belum tersedia**. Jika katalog kosong, Beranda menampilkan pesan kosong. Harga dan satuan berasal dari produk MySQL. Tautan **Pesan** membuka Form Pesanan yang sudah ada, dengan pilihan kue tetap dilakukan di formulir.

Tautan placeholder WhatsApp dan Petunjuk Arah di Beranda dihapus karena belum ada nomor atau tujuan peta yang terverifikasi. Alamat wilayah yang tercatat di PRD tetap tampil. Grid dan navbar memakai desain yang sama, dan kartu terhubung ke animasi katalog yang sudah ada.

Tujuh skenario Playwright/HTTP dan SQL lulus pada salinan aplikasi serta MariaDB terpisah. Pengujian mencakup katalog kosong, batas produk dan status, pembaruan harga, foto valid dan hilang, tautan Pesan hingga ringkasan, aksi kontak dan navbar, serta grid dan animasi di 390 px dan 1440 px. Fade kartu Beranda tetap menjaga tautan terlihat ketika halaman dimuat ulang pada posisi gulir yang sama. Lint PHP/JavaScript dan `git diff --check` lulus. Tidak ada migrasi, dan database serta berkas foto utama tidak diubah.

## Perbaikan XLSX Riwayat Pesanan

[Ekspor Riwayat](../dashboard%20owner/export-riwayat.php) tetap memakai ZipArchive. Excel membaca header lama sebagai teks putih di atas isian putih berarsir dari indeks pola bawaan. Generator kini menyediakan kedua pola bawaan dan memberi header isian solid `#184C3A` serta teks putih tebal. Excel Table mencakup tujuh kolom dan rentang hasil filter yang dinamis, dengan baris putih/hijau muda. Hasil kosong memiliki slot sisip tabel Excel dan nol baris data.

Sheet **Riwayat Pesanan**, filter bulan/pencarian, sumber data, dan tujuh header tetap berlaku. Nomor pesanan dan teks khusus disimpan sebagai teks. Waktu serah terima memakai WITA. **Estimasi Total (Rp)** memakai tipe angka dan format Rupiah. Header dibekukan, rincian produk dibungkus, dan tinggi baris menyesuaikan panjang rincian.

Tujuh skenario lulus dengan MariaDB terpisah, pemeriksaan ZIP/XML, dan pembukaan normal di Microsoft Excel 16.0. Uji mencakup akses dan filter, ekspor kosong dan berisi data, tabel dan warna, Freeze Panes dan Wrap Text, teks khusus, serta penjumlahan estimasi numerik. Lint PHP dan `git diff --check` lulus. Database utama, UI dashboard, dan logika pesanan tidak diubah.

## Fase 7J-A — Foto kamera untuk QRIS POS

[POS Kasir](../kasir/bt_input_penjualan.php) menampilkan kamera di bawah QRIS statis. Kasir mengaktifkan kamera, mengambil frame lewat Canvas, lalu memeriksa hasil atau mengambil ulang. Foto dan konfirmasi manual wajib sebelum simpan. Saat kamera tidak dapat dipakai, Kasir dapat mencoba kembali atau memilih Tunai. Stream berhenti saat foto diambil, metode berubah, transaksi selesai, atau halaman ditinggalkan. Form pelanggan dan pembayaran pesanan tetap memakai alurnya sendiri.

POS mengirim JPEG kamera lewat JSON bersama kunci draf dan mempertahankan payload yang sama untuk retry pada tab yang sama. Server memvalidasi format JPG, PNG, atau WebP, ukuran 5 MiB, kelengkapan gambar, dan dimensi hingga 4096 px per sisi serta 12 juta piksel. Dekoder GD memeriksa isi gambar. Penanda pengambilan kamera adalah bagian dari kontrak aplikasi. Server tidak dapat memastikan sumber fisik gambar secara absolut dan foto tidak memverifikasi pembayaran otomatis.

Bukti disimpan dengan nama acak di `C:/xampp/berkat-ikhtiar/qris-payment-proofs` di luar htdocs. Satu baris bukti dengan ID Kasir, waktu UTC, dan hash disimpan bersama penjualan dan pengurangan stok. Ulang kirim dengan foto yang sama mengembalikan transaksi yang sama. Pemilik dapat melihat bukti POS melalui [endpoint privat](../kasir/bukti-qris.php), dan Kasir dapat membuka bukti transaksinya sendiri dari daftar Transaksi Hari Ini. Bukti transaksi QRIS lama tetap kosong.

**Langkah manual.** Pilih `berkat_ikhtiar` di phpMyAdmin dan impor [migrasi 005](../database/migrations/005_qris_payment_proofs.sql) sekali setelah migrasi 002–004. Berikan akun runtime izin `SELECT, INSERT` pada tabel baru. Aktifkan `extension=gd` di PHP Apache/XAMPP, restart Apache, dan pastikan akun Apache dapat menulis direktori privat. Buka POS dari HP melalui HTTPS, izinkan kamera, lalu uji pratinjau, foto ulang, penolakan izin, pindah ke Tunai, dan penyimpanan QRIS setelah konfirmasi manual. Periksa tautan bukti dari akun yang berwenang. [Persyaratan Camera API](https://developer.mozilla.org/en-US/docs/Web/API/MediaDevices/getUserMedia)

Delapan skenario Playwright/HTTP dan SQL lulus pada MariaDB, salinan aplikasi, dan direktori bukti terpisah. Browser memakai `MediaStream` sintetis untuk verifikasi kamera dan Canvas. Uji mencakup gerbang simpan, izin ditolak, format dan ukuran, akses, Tunai, retry setelah respons hilang dan retry paralel, serta rollback file dan DB. Lint PHP/JavaScript dan `git diff --check` lulus. Lingkungan uji dibersihkan. Migrasi 005 tidak diterapkan pada database utama dan kamera fisik HP belum diuji.

## Lokasi perangkat dan pengajuan pengantaran

- Form Pesanan menyediakan **Gunakan Lokasi Saya** untuk mengisi geotag setelah pengguna memberi izin. Tombol sasaran di peta memusatkan tampilan dan menandai titik perangkat. Pemilihan titik di peta serta pengisian koordinat manual tetap tersedia. Di HP, izin lokasi memerlukan HTTPS.
- **Diantar ke Alamat** aktif dan disimpan bersama alamat serta geotag melalui skema yang ada. Jadwal tetap diperiksa petugas. Pesanan intraday tetap masuk Kasir dan pesanan terjadwal tetap masuk Pemilik. Tahap akhir pengantaran dikonfirmasi setelah serah terima, dan pembayaran tetap tercatat terpisah. Fase ini memakai aturan jadwal dan harga yang sudah ada.
- Uji Playwright pada MariaDB terpisah memverifikasi lokasi perangkat, pemusatan Leaflet, penolakan izin, pengisian manual, dan pengajuan Diantar dan Diambil. Uji HTTP memverifikasi validasi, pembagian role, status, konfirmasi ulang pembayaran, Riwayat, dan ekspor. Lint PHP/JavaScript dan pemeriksaan diff lulus.
