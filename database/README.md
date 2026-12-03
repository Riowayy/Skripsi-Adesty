# Fondasi database dan akun internal

Fase 7A mengaktifkan login dan hak akses. Fase 7B mengintegrasikan katalog dan stok. Fase 7C mengintegrasikan POS langsung. Fase 7D–7F mencakup pengajuan pesanan, pengelolaan antrean dan konfirmasi pembayaran. Fase 7G mengintegrasikan dashboard dan laporan Pemilik.

## XAMPP

- Gunakan PHP 8.2+ dengan `pdo_mysql`, InnoDB, dan Apache dengan `mod_rewrite` serta `AllowOverride All` untuk direktori proyek. Kombinasi yang diuji adalah PHP 8.5 dan MariaDB 10.11 bawaan XAMPP. DDL ditulis menggunakan sintaks yang juga tersedia di MySQL 8.0.16+, tetapi server MySQL Oracle belum diuji.
- Buat dan pilih database kosong di phpMyAdmin, lalu impor [schema.sql](schema.sql) **satu kali**. File ini memuat seluruh struktur final, termasuk hasil migrasi 002–010, tanpa data awal. Lanjutkan dengan konfigurasi dan pembuatan akun awal di bawah.
- Migrasi 002–009 di folder [migrations/](migrations/) menjadi arsip untuk upgrade bertahap atau pemeriksaan riwayat skema. Untuk database lama yang berisi data, identifikasi migrasi yang sudah diterapkan dan uji upgrade pada salinan. Impor skema final hanya untuk database kosong.
- Salin [config.example.php](config.example.php) menjadi `config.php` di root proyek, misalnya `C:/xampp/htdocs/skripsi-adesty/config.php`, lalu isi konfigurasi MySQL lokal. Web dan CLI memakai file ini. Untuk pengujian, `BERKAT_CONFIG_FILE` dapat menunjuk ke file alternatif di luar document root. Jika proyek dipindahkan lewat ZIP, sertakan `config.php` secara lokal karena file ini diabaikan Git.
- Akun database memerlukan `SELECT` pada `users` dan `SELECT, INSERT, UPDATE` pada `auth_login_attempts` untuk login. Jika memakai CLI pembuatan akun, akun yang dipakai CLI juga memerlukan `INSERT` pada `users`.
- Bootstrap mengatur zona waktu PHP ke `Asia/Makassar` dan koneksi basis data ke UTC. Kolom `DATETIME` menggunakan UTC, sementara `stock_date` menggunakan tanggal bisnis WITA.
- Apache XAMPP memakai `.htaccess` untuk menolak akses HTTP ke `config.php`, skema, CLI, partial, dokumen handover dan metadata Git. Sertakan `.htaccess` ketika membuat ZIP dan pastikan `http://127.0.0.1/skripsi-adesty/config.php` mengembalikan HTTP 403 pada laptop tujuan.

## SMTP (Fase 8A)

- Dari root proyek, jalankan `composer install` dengan PHP XAMPP dan ekstensi OpenSSL aktif. Composer memasang versi PHPMailer yang dikunci di `composer.lock`.
- Tambahkan blok `mail` dari [config.example.php](config.example.php) ke array dalam `config.php` lokal. Isi akun SMTP dan alamat pengirim yang diizinkan oleh penyedia. `owner_email` dan `cashier_email` disiapkan untuk fase notifikasi.
- Contoh Gmail memakai `smtp.gmail.com`, port `587`, dan `encryption` bernilai `tls` (STARTTLS). Gunakan alamat Gmail lengkap sebagai `username` dan [App Password Google](https://support.google.com/accounts/answer/185833) jika akun mendukungnya. Untuk penyedia lain, isi host dan port yang sesuai. Gunakan `ssl` untuk TLS implisit jika ditentukan oleh penyedia.
- Uji dari PowerShell dengan alamat kotak masuk uji yang Anda kendalikan.

  ```powershell
  & 'C:/xampp/php/php.exe' bin/test-smtp.php inbox-uji@example.com
  ```

  Setelah server SMTP menerima pesan, periksa kotak masuk dan folder spam. CLI uji memerlukan alamat penerima eksplisit.

## Antrean email (Fase 8B)

- Akun aplikasi memerlukan `SELECT`, `INSERT`, dan `UPDATE` pada tabel `email_outbox`.
- Panggil `queueOrderEmail()` dengan ID pesanan, jenis notifikasi, penerima, dan isi pesan dalam transaksi pesanan. Gunakan ID antrean yang dikembalikan untuk memanggil `syncOrderEmail()` sesudah commit. Untuk identitas yang sama, antrean memakai isi pesan pertama.
- Jalankan `php bin/sync-email.php` dari root proyek. Satu pemanggilan memproses maksimal 10 event yang jatuh tempo. Event gagal dicoba kembali setelah lima menit, dengan batas lima percobaan total.
- Jika proses berhenti saat mengirim, event dengan sisa percobaan dapat diproses kembali. Jika server SMTP sudah menerima pesan dan proses berhenti sebelum mencatat status `sent`, retry dapat mengirim salinan.

## Notifikasi pesanan untuk petugas (Fase 8C)

- Verifikasi izin akun pada `email_outbox` sebelum aktivasi. Jika antrean aktif dan penulisan event gagal, transaksi pesanan ikut di-rollback.
- Isi `mail.owner_email` dan `mail.cashier_email` di `config.php` lokal, lalu verifikasi SMTP dengan CLI uji Fase 8A. Atur `mail.order_notifications_enabled` ke `true` setelah izin dan alamat siap. Pesanan terjadwal dikirim ke Pemilik dan pesanan hari yang sama dikirim ke Kasir. Jika alamat tujuan kosong atau tidak valid, pesanan tetap tersimpan dan pengiriman untuk role tersebut dilewati.
- Kegagalan SMTP setelah commit meninggalkan event di outbox. Jalankan `php bin/sync-email.php` untuk memproses retry yang sudah jatuh tempo.

## Notifikasi pesanan untuk pelanggan (Fase 8D)

- Pengaturan `mail.order_notifications_enabled` yang sama mengaktifkan email penerimaan pengajuan baru dan email saat pesanan beralih dari `processing` ke `ready`. Keduanya menggunakan alamat pelanggan yang tersimpan pada pesanan.
- Email siap dikirim sesuai metode penerimaan. Saat mengirim atau retry, aplikasi membaca pembayaran yang sudah dikonfirmasi dari transaksi penjualan `completed` yang terhubung ke pesanan.

## Bukti pembayaran QRIS pesanan

- Beri akun runtime izin `SELECT, INSERT` pada `order_payment_proofs`. Pesanan lama tetap bisa diperiksa dan dikonfirmasi.
- Aktifkan `file_uploads`, `fileinfo` dan `gd` di PHP Apache. Gunakan `upload_max_filesize` minimal `5M` dan `post_max_size` yang lebih besar, misalnya `8M`, agar berkas 5 MB beserta data formulir dapat diterima. Restart Apache setelah mengubah `php.ini`.
- Akun Apache perlu akses tulis ke `C:/xampp/berkat-ikhtiar/order-payment-proofs` di luar `htdocs`. Cadangkan folder ini bersama database. Bukti POS tetap berada di folder yang sudah ada.
- Bukti hanya wajib untuk pengajuan baru dengan QRIS dan pilihan Saat Pengajuan. Pengajuan mengikat hash gambar ke kunci draf. Bila perlu mencoba ulang setelah halaman error, pilih kembali gambar yang sama. Berkas dibersihkan pada rollback yang dapat dipastikan. Bila hasil commit belum diketahui, berkas dipertahankan agar bukti yang mungkin sudah tercatat tetap tersedia.
- Pemilik melihat bukti pesanan terjadwal di Kelola Pesanan. Kasir melihat bukti intraday di Pesanan Hari Ini. Tombol Konfirmasi Pembayaran tetap mencatat pembayaran secara manual.

## Nomor telepon pemesan

- Jika akses dibatasi per kolom, akun runtime perlu `SELECT` dan `INSERT` untuk `orders.customer_phone`.
- Pesanan baru memerlukan nomor telepon. Pesanan lama tetap memiliki nilai `NULL` dan menampilkan **Belum tercatat** di detail. Jika kode aplikasi perlu dikembalikan ke versi sebelumnya, biarkan kolom tetap tersedia agar nomor yang sudah dicatat tersimpan.

## Nomor urut harian

- Database yang sudah memakai struktur 002–009 cukup menerapkan [migrasi 010](migrations/010_daily_number_counters.sql) sekali sebelum memakai kode baru. Instalasi baru mendapat tabel ini langsung dari `schema.sql`.
- Beri akun runtime izin `SELECT, INSERT, UPDATE` pada `daily_number_counters`. Akun yang mengimpor migrasi memerlukan izin `CREATE`.
- Nomor `PSN-H`, `PSN-T`, `TRX-P`, `TRX-H`, dan `TRX-T` masing-masing dimulai dari `0001` untuk setiap tanggal WITA. PSN memakai tanggal pengajuan. TRX memakai tanggal penjualan atau konfirmasi pembayaran. Batasnya 9.999 nomor per jenis per hari. Nomor lama tetap tersedia dan tidak memakai jatah urutan baru.

## Invoice pesanan

- Jalankan `composer install` dengan PHP XAMPP untuk memasang Dompdf. Invoice memakai tabel pembayaran dan antrean email yang sudah ada, termasuk `email_outbox` dari migrasi 007. Akun runtime perlu izin baca penjualan dan rincian serta izin antrean email yang dijelaskan di atas.
- Konfirmasi pembayaran pesanan mengantrekan satu email invoice untuk alamat pelanggan yang valid. PDF dilampirkan ketika SMTP siap. Gunakan `php bin/sync-email.php` untuk mencoba ulang event yang jatuh tempo. Kegagalan PDF atau SMTP setelah commit tidak membatalkan pembayaran. Konfirmasi ulang tidak menambah event. Transaksi lama yang sudah dibayar dapat dilihat melalui detail yang berwenang tanpa pengiriman email retroaktif.
- Invoice memakai snapshot item penjualan dan identitas serta jadwal pesanan saat ini, yang tetap sejak pengajuan dalam alur aplikasi. Jika pengeditan identitas atau jadwal setelah pembayaran ditambahkan, pertahankan nilai asli untuk penerbitan ulang invoice.

## Akun awal

Jalankan dari root proyek. Pilih username dan nama sendiri untuk tiap akun. Ganti `owner` menjadi `cashier` saat membuat akun kasir. Password dipilih saat prompt dan diteruskan ke proses PHP melalui stdin.

~~~powershell
& {
    $OutputEncoding = [System.Text.UTF8Encoding]::new($false)
    $role = 'owner'
    $username = Read-Host 'Username'
    $name = Read-Host 'Nama'
    $secret = Read-Host 'Kata sandi (6–32 byte)' -AsSecureString
    $buffer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secret)
    try {
        [Runtime.InteropServices.Marshal]::PtrToStringBSTR($buffer) |
            & 'C:/xampp/php/php.exe' 'bin/create-user.php' $role $username $name
    } finally {
        [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($buffer)
        $secret.Dispose()
    }
}
~~~

Buka `login/login.php`. URL lama `login/login.html` tetap dapat digunakan melalui rewrite Apache ke formulir yang sama. Pemilik masuk ke Dashboard Pemilik, kasir ke Penjualan Harian. Keluar tersedia di profil sidebar Pemilik ketika terbuka dan di header Kasir. Login dan logout memerlukan POST dengan token CSRF. Sesi dibatasi 30 menit tanpa aktivitas atau delapan jam sejak login. Login membatasi 12 pengiriman kredensial per alamat IP yang dilihat server dalam jendela 15 menit. Untuk reverse proxy, atur alamat klien tepercaya pada server sehingga pembatasan tidak memakai satu IP bersama.

## Tabel dan keputusan terbuka

| Kelompok | Tabel | Cakupan |
| --- | --- | --- |
| Autentikasi | `users`, `auth_login_attempts` | Dipakai pada Fase 7A |
| Katalog dan stok | `product_categories`, `products`, `daily_product_stocks`, `stock_adjustment_logs` | Dipakai pada Fase 7B |
| Pesanan | `orders`, `order_items`, `order_status_logs`, `order_change_logs` | Fase 7D memakai tiga tabel pertama untuk pengajuan, snapshot item, dan peristiwa awal |
| Penjualan | `sales_transactions`, `sales_transaction_items` | Transaksi langsung sejak Fase 7C dan pembayaran pesanan sejak Fase 7F |
| Bukti pembayaran | `qris_payment_proofs`, `order_payment_proofs` | Bukti QRIS POS dan bukti QRIS pesanan |
| Antrean integrasi | `google_sheets_sync_outbox`, `email_outbox` | Sinkronisasi penjualan dan notifikasi pesanan |

- Fase 7E menerapkan kewenangan D-01 untuk pengambilan di toko. D-04, D-05 dan D-08 masih menentukan penanganan di luar jam operasional, pengantaran, serta perubahan rincian pesanan.
- QRIS penjualan langsung dan pembayaran pesanan dikonfirmasi manual. D-02/D-03 menetapkan bahwa konfirmasi pembayaran mencatat penjualan pesanan satu kali.
- D-06 disetujui pada Fase 7B. `is_daily_sale` dan `is_orderable` dapat diaktifkan bersamaan.
- D-07 dan D-12 masih menentukan pelacakan publik dan aset resmi. Lihat Fase 7J-A untuk bukti QRIS POS dan Fase 7L-B untuk Google Sheets.

Acuan teknis mencakup pengaturan cookie dan sesi PHP, hashing kata sandi, serta constraint MariaDB. [Sesi PHP](https://www.php.net/manual/en/session.security.ini.php) · [Password hashing PHP](https://www.php.net/manual/en/function.password-hash.php) · [Constraint MariaDB](https://mariadb.com/docs/server/reference/sql-statements/data-definition/constraint)

## Fase 7B

- Kedua flag penawaran mulai dari 0. Tentukan tipe Penjualan atau Pesanan agar produk tampil pada katalog yang sesuai.
- Tambahkan izin runtime `SELECT, INSERT, UPDATE, DELETE` pada `product_categories`, `SELECT, INSERT, UPDATE` pada `products` dan `daily_product_stocks`, serta `INSERT` dan izin kolom `SELECT (stock_id, previous_quantity, new_quantity, reason)` pada `stock_adjustment_logs`. Kelola Produk membaca empat kolom audit tersebut untuk menghitung alokasi intraday ketika Jumlah diubah. Izin akun dan sesi Fase 7A tetap berlaku.
- Pemilik bisa menonaktifkan produk dan mengaktifkannya kembali lewat Edit. Penghapusan kategori ditolak selama masih ada produk yang merujuknya.
- Stok awal memakai tanggal WITA saat produk dibuat dan dicatat bersama produk serta log audit dalam satu transaksi. Sisa stok berkurang otomatis bersama transaksi POS Kasir. Lihat Fase 7I-B untuk pencatatan dan koreksi stok di Kelola Produk.
- Foto opsional JPG, PNG atau WebP maksimal 2 MB dan 4096 × 4096 piksel disimpan di `C:/xampp/berkat-ikhtiar/product-images`, di luar document root. File disajikan melalui PHP dengan MIME gambar. Simpan cadangan direktori foto bersama data database.

## Fase 7C

- Beri akun runtime izin `SELECT, INSERT` pada `sales_transactions` dan `sales_transaction_items`. Izin baca produk dan baca/tulis stok dari Fase 7B tetap dipakai.
- Kasir menjual produk aktif dengan sisa stok pada tanggal WITA berjalan. Header transaksi, snapshot item, dan pengurangan stok menjadi satu commit. Kunci idempotensi unik memastikan retry mengembalikan nomor transaksi yang sama. Payload berbeda untuk kunci yang sudah digunakan ditolak.
- Untuk tunai, backend menyimpan nominal diterima dan kembalian. Untuk QRIS, kasir memeriksa pembayaran melalui sarana resmi toko dan mengonfirmasinya sebelum menyimpan. POS memakai QRIS resmi yang tersedia di toko. Kolom uang diterima dan kembalian tunai bernilai `NULL` untuk QRIS. Status `completed` berarti penjualan langsung telah tercatat.
- `sold_at` disimpan dalam UTC. POS mengonversi awal dan akhir hari WITA ke UTC saat memilih transaksi dan mengubah jam kembali ke WITA untuk tampilan.

## Fase 7D

- Beri akun runtime izin `SELECT, INSERT` pada `orders` dan `order_items`, serta `INSERT` pada `order_status_logs`. Pembatas pengajuan memakai tabel counter `auth_login_attempts` yang sudah ada. Kunci pengajuan dan kunci login memiliki namespace berbeda.
- Server menyimpan `order_placed_at` dan `scheduled_at` dalam UTC. Jadwal ditafsirkan dalam WITA. Tanggal yang sama masuk antrean Kasir hari berjalan, dan tanggal mendatang masuk antrean Pemilik menurut jadwal terdekat.
- `submitted` berarti menunggu pemeriksaan toko. Header, snapshot item dan peristiwa awal disimpan dalam satu transaksi. Tunai dan QRIS disimpan sebagai pilihan metode untuk diperiksa. Pengajuan tidak memotong stok atau membuat penjualan POS.
- Form membuka opsi Diambil di Toko. Diantar menunggu D-05. Alamat dan geotag wajib sesuai penanda pada desain form. Jadwal di luar jam biasa diterima sebagai permintaan untuk diperiksa, menunggu prosedur D-04.
- Draft pengajuan menggunakan kunci idempotensi yang terikat sesi. Konfirmasi sesudah simpan memakai sesi yang sama. Nomor pesanan berfungsi sebagai referensi. Detail hanya tersedia melalui antrean internal sesuai role dan jenis pesanan. Cek status pelanggan menunggu D-07.

## Fase 7E

- Gunakan skema yang sama. Tambahkan izin runtime `UPDATE (status)` pada `orders` serta `SELECT` pada `order_status_logs`. Izin `INSERT` log dari Fase 7D tetap diperlukan.
- Pesanan pengambilan di toko mengikuti `submitted → processing → ready → handed_over`. Pemilik mengelola pesanan terjadwal. Kasir mengelola intraday pada hari WITA berjalan. Server mengunci baris, memeriksa status awal, lalu menyimpan status dan log aktor/waktu dalam satu transaksi.
- Serah terima membutuhkan konfirmasi eksplisit. Riwayat Pemilik memilih pesanan terjadwal dengan status akhir dan log serah terima. Antrean Kasir menampilkan intraday yang selesai pada hari berjalan.

## Fase 7F

- `orders.payment_timing` menerima `NULL` untuk pesanan lama. `sales_transactions.order_id` menerima `NULL` untuk transaksi POS langsung.
- Pelanggan memilih Tunai atau QRIS dan waktu yang diinginkan, yaitu pengajuan atau pengambilan. Petugas mencatat konfirmasi hanya setelah menerima pembayaran penuh. Untuk pesanan tunai, nominal yang disimpan sama dengan total dan kembalian nol. QRIS menyimpan kolom tunai sebagai `NULL`.
- Status pembayaran berasal dari transaksi `completed` dengan `order_id` unik. `cashier_id` berisi akun petugas yang mengonfirmasi, termasuk Pemilik. `sold_at` berisi waktu konfirmasi UTC. Nilai penjualan dihitung dari harga dan jumlah snapshot di `order_items`. Transaksi dan rincian disimpan bersama. Perubahan rincian pada fase berikutnya harus mengambil lock pada pesanan yang sama.
- POS menampilkan transaksi langsung dengan `order_id IS NULL`. Jika pembayaran pesanan lama pernah dicatat manual sebagai POS langsung, periksa riwayat itu sebelum mengonfirmasi pesanan melalui aplikasi.

## Fase 7G

- Dashboard dan laporan Pemilik memakai izin baca serta indeks yang sudah tersedia. Tidak diperlukan migrasi atau izin tambahan.
- `sales_transactions.status = 'completed'` menentukan transaksi yang dihitung. POS langsung dan pembayaran pesanan dibaca dari tabel yang sama. Total dan jumlah berasal dari header transaksi, sedangkan kuantitas serta detail berasal dari snapshot item.
- Filter periode memakai awal hari inklusif sampai awal hari setelah akhir periode secara eksklusif. Kedua batas WITA dikonversi ke UTC. KPI, ranking dan halaman transaksi dibaca dalam satu snapshot basis data per permintaan laporan.
- Ranking mengelompokkan ID produk dan satuan penjualan. Produk tanpa ID dikelompokkan dengan nama snapshot dan satuan. Label memakai snapshot item yang terakhir dicatat dalam kelompok. Detail selalu memakai snapshot dari transaksi yang dipilih.
- Kedua KPI penjualan di Dashboard mencakup hari WITA berjalan. KPI pesanan dan donut memakai jumlah pesanan intraday dan terjadwal pada empat status pengerjaan yang berlaku, tanpa melihat status pembayaran.

## Fase 7I-B

- Indeks unik pada `products.create_request_key` mencegah satu formulir membuat lebih dari satu produk dan tetap mendukung produk bernama sama. Kolom menerima `NULL` untuk produk lama.
- Pada modal Edit Produk, Pemilik memilih tanggal WITA dan mengatur sisa stok produk Penjualan aktif. Pencatatan pertama menetapkan jumlah awal dan sisa. Koreksi berikutnya memperbarui sisa. Perubahan produk, perubahan stok, dan log penyesuaian disimpan dalam satu transaksi. Koreksi dari tampilan usang ditolak bila sisa telah berubah sejak stok dimuat.

## Fase 7J-A

- Akun runtime memerlukan izin `SELECT, INSERT` pada `qris_payment_proofs`. Transaksi QRIS lama tidak memperoleh bukti secara retroaktif.
- Aktifkan `extension=gd` pada PHP Apache/XAMPP dan pastikan PHP menyediakan `fileinfo` serta dekoder JPG, PNG dan WebP. Batas request harus cukup untuk JSON berisi base64 foto 5 MiB, sekitar 7 MB. Aplikasi memerlukan akses baca/tulis pada `C:/xampp/berkat-ikhtiar/qris-payment-proofs` dan membuat direktori itu bila induknya dapat ditulis. Simpan cadangan direktori privat bersama database.
- Bukti POS QRIS terikat satu-per-transaksi melalui primary key `sales_transaction_id`, dengan akun Kasir, waktu UTC, nama berkas acak, MIME dan hash. Logika retry membandingkan hash dan mengembalikan transaksi yang sama. Berkas dibersihkan ketika rollback dapat dipastikan. Jika status commit tidak diketahui, berkas dipertahankan agar transaksi yang mungkin sudah tercatat tetap memiliki fotonya.

## Fase 7L-B

1. Beri akun runtime izin `SELECT, INSERT, UPDATE` pada `google_sheets_sync_outbox`. Gunakan akun dan konfigurasi runtime yang sama untuk perintah sinkronisasi. Untuk upgrade database lama yang belum punya outbox, [migrasi 006 di arsip](migrations/006_google_sheets_sync_outbox.sql) juga mengantrekan transaksi lama berstatus `completed`.
2. Tambahkan bagian `google_sheets` dari [struktur konfigurasi contoh](config.example.php) ke `config.php` di root proyek. Isi `web_app_url` dengan HTTPS Web App `/exec`, `spreadsheet_url` dengan URL dokumen, dan `SYNC_TOKEN` dengan nilai yang sama dengan Script Properties. Pengaturan berbagi spreadsheet sebaiknya **Restricted** dengan akun Pemilik diberi akses. Siapkan tiga tab laporan dan ikuti langkah Apps Script di bawah.
3. Aktifkan ekstensi PHP `curl` untuk Apache dan CLI, dengan verifikasi sertifikat TLS aktif. Buka Laporan Penjualan sebagai Pemilik dan gunakan **Lihat Spreadsheet**. Verifikasi pengiriman pertama pada salinan spreadsheet dengan database sintetis agar ID dan data uji terpisah dari data toko.

Setiap penjualan baru dicoba segera setelah commit. Satu upaya menghabiskan maksimal sekitar lima detik untuk HTTP. Pengiriman yang gagal dicatat dengan kode singkat dan bisa dicoba lagi setelah satu menit. Transaksi yang tercatat saat konfigurasi belum tersedia tetap mengantre.

Dari root proyek, jalankan perintah berikut untuk mengirim maksimal 10 event yang siap per pemanggilan. Jalankan lagi bila masih ada transaksi lama atau upaya gagal.

```powershell
& 'C:/xampp/php/php.exe' 'bin/sync-google-sheets.php'
```

Untuk rollback aplikasi, kembalikan kode pencatatan penjualan ke versi sebelumnya. Simpan tabel outbox agar riwayat upaya tetap tersedia, dan jadwalkan kembali transaksi yang tercatat selama rollback sebelum mengaktifkan versi baru lagi.

### Penerapan filter laporan di Apps Script

1. Mulai pada salinan spreadsheet. Pastikan tab **Ringkasan Harian**, **Transaksi Penjualan**, dan **Rincian Produk Terjual** sudah tersedia. Simpan versi lama script sebagai cadangan, lalu ganti isinya dengan [kode Apps Script](google-sheets-berkat-ikhtiar.gs) melalui **Ekstensi → Apps Script**.
2. Di editor Apps Script, pilih **Layanan → Tambahkan layanan → Google Sheets API** dengan identifier `Sheets`. Jika memakai proyek Google Cloud standar, aktifkan Google Sheets API juga di proyek tersebut. Simpan, jalankan `setupLaporan` dari editor dengan akun pengelola, dan setujui otorisasi. Fungsi ini memperbarui header, mengonversi tanggal teks `YYYY-MM-DD`, memasang filter, dan mendaftarkan trigger. [Panduan Google](https://developers.google.com/apps-script/advanced/sheets)
3. Pada salinan, periksa bahwa **Triggers** memuat satu `refreshReportFilterViews` setelah `setupLaporan` dijalankan ulang. Trigger memeriksa waktu sekitar setiap lima menit dan menerapkan kriteria pada eksekusi berhasil pertama di tanggal baru WITA. Di **Ringkasan Harian**, buka **Data → Ubah tampilan** dan periksa batas **Minggu Ini** dan **Bulan Ini**. Kirim dan ulangi satu transaksi sintetis untuk memeriksa bahwa tanggal terbaca sebagai tanggal native dan total bertambah sekali. [Panduan trigger Google](https://developers.google.com/apps-script/guides/triggers/installable)
4. Setelah salinan lulus, jeda sinkronisasi saat menerapkan kode dan menjalankan `setupLaporan` pada laporan aktif. Di **Deploy → Manage deployments**, edit deployment Web App yang sudah dipakai dan pilih **New version**, sehingga URL `/exec` tetap sama. Pertahankan Script Property `SYNC_TOKEN`, lalu lanjutkan sinkronisasi dan periksa hasil transaksi berikutnya. [Panduan deployment Google](https://developers.google.com/apps-script/concepts/deployments)

Trigger berjalan dengan izin akun yang memasangnya. Jika trigger sengaja dihapus atau akun pengelola diganti, pastikan trigger lama sudah dihapus, hapus Script Property `REPORT_FILTER_TRIGGER_ID`, lalu jalankan `setupLaporan` sekali dengan akun pengelola.

Setelah menyimpan script, muat ulang spreadsheet dengan akun yang memiliki izin edit. Di menu **Filter Laporan**, pilih **Minggu Ini**, **Bulan Ini**, atau **Semua Data**. Menu membuka **Ringkasan Harian** dan mengubah filter standar yang dipakai bersama. **Semua Data** membersihkan semua kriteria filter standar pada tab tersebut. Jika sedang membuka Filter View, tutup tampilan itu sebelum memakai menu. Filter Views tersimpan tetap tersedia melalui **Data → Ubah tampilan**. [Panduan menu Google](https://developers.google.com/apps-script/guides/menus)
