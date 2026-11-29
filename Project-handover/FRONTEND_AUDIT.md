# Audit Frontend Fase 6

**Tanggal** — 27 November 2026 (WITA)  
**Lingkungan** — XAMPP Apache, PHP 8.5.12, Node.js 24.22.1, Playwright dengan Microsoft Edge 158.0.4370.45. Rute diuji melalui `http://127.0.0.1/skripsi-adesty/`. Artefak membandingkan tampilan pada 1440 × 900 dan smoke test pada 390 × 844.

Audit mengikuti navigasi dan aturan WITA di PRD §§6, 8, 10 serta TRD §§12 dan 19. Skill yang digunakan meliputi `clean-code`, `berkat-ikhtiar-lean-php`, `systematic-debugging`, `webapp-testing`, dan `verification-before-completion`.

## Hasil per area

| Area | Halaman | Hasil pemeriksaan |
| --- | --- | --- |
| Login | `login/login.html` | Foto lokal dimuat. Toggle kata sandi dan submit simulasi berjalan. |
| Pemilik | Dashboard, Kelola Produk, Kelola Pesanan, Riwayat Pesanan, Laporan Penjualan | Sidebar bersama, lima tautan, indikator aktif, serta lebar 240/72 px lulus. CTA Dashboard, pencarian/filter dan modal detail yang sudah tersedia diuji. |
| Kasir | Penjualan dan Pesanan Hari Ini | Kedua tautan dan indikator aktif lulus. Pencarian POS, panel QRIS statis, kembalian, simpan demo, filter intraday dan modal detail diuji. |
| Pelanggan | Beranda, Kue Hari Ini, Katalog, Form Pesanan | Tautan navbar, CTA Katalog dan breadcrumb lulus. Ikon katalog dimuat. Jumlah, total, hapus item, dan pesan pengajuan simulasi diuji. |

- Dua belas halaman merespons HTTP 200 pada kedua viewport. Setelah perbaikan, tidak ada exception JavaScript, pesan console tingkat error, atau 404 aset lokal pada pemuatan halaman. Kegagalan jaringan dua hero eksternal tercatat terpisah.
- Empat belas berkas PHP lulus `php -l`, sebelas berkas JavaScript lulus `node --check`, dan dua belas stylesheet lokal dimuat serta memiliki aturan CSS yang terbaca di browser.
- Tiga partial navigasi dipakai kembali di masing-masing area. Katalog memakai `aria-current="location"` pada bagian Beranda, sementara halaman lain yang terwakili langsung memakai `aria-current="page"`. Tidak ditemukan tautan runtime ke nama `.html` lama. Sebelas URL lama mengembalikan 404 saat diminta langsung. Login masih sah menggunakan `.html`.
- Tailwind Play CDN tersedia di 11 halaman PHP dan mengeluarkan peringatan standar untuk produksi. Google Fonts, Material Symbols, dan Lucide dimuat selama audit. URL Lucide masih memakai `@latest`. Ketergantungan CDN serta strategi versi/aset lokal tetap perlu diputuskan sebelum deployment.
- Sidebar Pemilik, navbar Kasir dan navbar Pelanggan memiliki tanggung jawab berbeda. CSS tabel Pemilik yang identik sudah dibagi pakai. Handler inline POS dan konfigurasi Tailwind tetap mengikuti prototipe. Tidak diperlukan komponen UI atau dependensi tambahan untuk audit ini.

## Perbaikan

| Temuan yang direproduksi | Perbaikan dan hasil |
| --- | --- |
| SVG Login meminta `login/assets/foto-kue-tradisional.jpg`, HTTP 404. | Referensi menunjuk ke `assets/img/foto-kue-tradisional.jpg` yang tersedia. XAMPP mengirim HTTP 200 dengan MIME `image/jpeg`. |
| CTA **Kelola Pesanan** pada Dashboard hanya menunjuk ke `#`. | CTA membuka `kelola_pesanan.php`, dengan menu Kelola Pesanan aktif. |
| POS memberi label WIB pada jam browser. Browser UTC pada `2026-11-27T16:05:00Z` menampilkan `16:05 WIB`. | POS memformat waktu simulasi di `Asia/Makassar` dan menghasilkan `00.05 WITA`. Dua jam contoh dikonversi dari WIB ke WITA dengan mempertahankan waktu kejadiannya. |
| Header intraday bertanggal 24 Oktober 2024, sementara daftar demo bertanggal 27 November 2026. | Header mengikuti tanggal demo daftar dan format `14.32 WITA`. Baris serta status pesanan tetap sama. |
| Kue Hari Ini pada 390 px melebar hingga 452 px. | Tautan navbar boleh turun ke baris berikutnya di layar sempit. Lebar dokumen kembali 390 px dan tautan Pesanan masih terlihat. |
| Kelola Produk, Riwayat Pesanan, dan Pesanan Hari Ini tidak memiliki judul tab. | Masing-masing kini memiliki `<title>` deskriptif. |

## Masalah tersisa

- Sumber hero Kue Hari Ini dan Form Pesanan mengalihkan permintaan dari `lh3.googleusercontent.com` ke halaman login Google. Permintaan yang mengikuti pengalihan menerima HTTP 200 dengan `text/html`. Browser mencatat `ERR_BLOCKED_BY_ORB` untuk respons gambar. Foto lokal yang cocok dengan kedua desain hero belum tersedia. Foto Login yang ada tidak dipakai sebagai pengganti kedua hero.
- Pada 390 px, lebar dokumen Kelola Produk, Kelola Pesanan, Riwayat dan Laporan masih mencapai 500, 1034, 720 dan 556 px. Tampilan internal ditargetkan untuk desktop. Beranda, Katalog, dan Form Pesanan masih menyembunyikan menu desktop pada layar kecil sesuai struktur prototipenya.
- Login dan pengajuan pelanggan masih simulasi. Tombol Pesan pada kartu, pencarian/filter katalog publik, peta/geotag, tautan lokasi, WhatsApp, dan Spreadsheet belum terhubung ke fungsi atau data resmi. Rentang tanggal Laporan masih berupa kontrol demo. Data transaksi, status dan perubahan yang hanya berjalan di browser belum persisten.

## Kesiapan integrasi MySQL

Struktur frontend dan rute lokal sudah dapat dipakai sebagai dasar template untuk integrasi. Aplikasi masih prototipe. Tahap backend perlu menetapkan skema dan data demo terpisah, koneksi PDO, autentikasi dan hak akses Pemilik/Kasir, CSRF, serta validasi sisi server. POS memerlukan transaksi atomik untuk penjualan dan stok. Status dan agregasi laporan harus berasal dari data tersimpan. Gunakan `Asia/Makassar` pada aturan tanggal backend, termasuk pergantian hari. Selesaikan keputusan PRD yang masih terbuka tentang kewenangan intraday, QRIS, hubungan pesanan dengan penjualan, pengantaran, pelacakan, dan aset resmi sebelum mengaktifkan alur terkait.

Audit ini menguji navigasi langsung antararea prototipe dan alur dalam setiap area. Peralihan role melalui autentikasi dan uji integrasi MySQL menunggu implementasi backend.

## Bukti

- Playwright merekam 24 pemuatan halaman sebelum dan 24 sesudah perbaikan. Empat pemeriksaan awal mereproduksi masalah, dan 77 pemeriksaan interaksi lulus sesudah perbaikan.
- Arsip berisi screenshot dua viewport, hasil browser dan interaksi dalam JSON, hasil lint, hasil probe MIME gambar, serta skrip uji. Jalankan `node audit.cjs after` dan `node interactions.cjs after` dari arsip yang sudah diekstrak saat XAMPP dan Playwright tersedia. [Unduh bukti audit](/C:/Users/NAZRIE~1/AppData/Local/Temp/berkat-frontend-fase6/frontend-audit-evidence.zip)

