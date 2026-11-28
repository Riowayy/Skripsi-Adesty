# Fondasi database dan akun internal

Fase 7A mengaktifkan login dan hak akses. Fase 7B mengintegrasikan katalog dan stok. Fase 7C mengintegrasikan POS langsung. Fase 7D–7F mencakup pengajuan pesanan, pengelolaan antrean dan konfirmasi pembayaran. Fase 7G mengintegrasikan dashboard dan laporan Pemilik.

## XAMPP

- Gunakan PHP 8.2+ dengan `pdo_mysql`, InnoDB, dan Apache dengan `mod_rewrite` serta `AllowOverride All` untuk direktori proyek. Kombinasi yang diuji adalah PHP 8.5 dan MariaDB 10.11 bawaan XAMPP. DDL ditulis menggunakan sintaks yang juga tersedia di MySQL 8.0.16+, tetapi server MySQL Oracle belum diuji.
- Impor [schema.sql](schema.sql) ke database kosong yang sudah dipilih, misalnya `berkat_ikhtiar`. DDL membuat struktur tanpa akun atau seed demo. Gunakan database uji terpisah saat mengulang pengujian atau meninjau perubahan skema.
- Salin bentuk konfigurasi dari [config.example.php](config.example.php) ke folder privat di luar document root. Lokasi bawaan XAMPP adalah `C:/xampp/berkat-ikhtiar/config.php` untuk web dan `C:/xampp/berkat-ikhtiar/provision.php` untuk CLI. `BERKAT_CONFIG_FILE` dapat menunjuk ke file alternatif pada lingkungan proses terkait. Batasi ACL folder sesuai pengguna sistem yang membutuhkannya.
- Gunakan akun database terpisah. Web membutuhkan `SELECT` pada `users` serta `SELECT, INSERT, UPDATE` pada `auth_login_attempts`. CLI pembuatan akun membutuhkan `INSERT` pada `users`. Gunakan kredensial lokal unik untuk masing-masing. Konfigurasi contoh tidak menyertakan kredensial.
- Bootstrap mengatur zona waktu PHP ke `Asia/Makassar` dan koneksi basis data ke UTC. Kolom `DATETIME` menggunakan UTC, sementara `stock_date` menggunakan tanggal bisnis WITA.
- Di XAMPP, `.htaccess` membatasi akses HTTP ke konfigurasi internal, skema, CLI, partial, dokumen handover dan metadata Git. Jika deployment dipindah, verifikasi kembali perlindungan direktori dan gunakan HTTPS agar cookie sesi memakai atribut `Secure`.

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

- Fase 7E menerapkan kewenangan D-01 untuk pengambilan di toko. D-04, D-05 dan D-08 masih menentukan penanganan di luar jam operasional, pengantaran, serta perubahan rincian pesanan.
- QRIS penjualan langsung dan pembayaran pesanan dikonfirmasi manual. D-02/D-03 menetapkan bahwa konfirmasi pembayaran mencatat penjualan pesanan satu kali.
- D-06 disetujui pada Fase 7B. `is_daily_sale` dan `is_orderable` dapat diaktifkan bersamaan.
- D-07, D-09, D-10 dan D-12 masih menentukan pelacakan publik, Sheets, bukti bayar, dan aset resmi. Pembuatan tabel untuk integrasi bersyarat mengikuti keputusan tersebut.

Acuan teknis mencakup pengaturan cookie dan sesi PHP, hashing kata sandi, serta constraint MariaDB. [Sesi PHP](https://www.php.net/manual/en/session.security.ini.php) · [Password hashing PHP](https://www.php.net/manual/en/function.password-hash.php) · [Constraint MariaDB](https://mariadb.com/docs/server/reference/sql-statements/data-definition/constraint)

## Fase 7B

- Pada database Fase 7A yang sudah ada, jalankan sekali [migrasi 002](migrations/002_product_offers_and_stock_audit.sql). Untuk instalasi baru, impor `schema.sql` dahulu dan lanjutkan ke migrasi. Migrasi mempertahankan baris lama. Kedua flag penawaran mulai dari 0 sehingga produk yang sudah ada menunggu klasifikasi eksplisit sebelum terbit.
- Tambahkan izin runtime `SELECT, INSERT, UPDATE, DELETE` pada `product_categories`, `SELECT, INSERT, UPDATE` pada `products` dan `daily_product_stocks`, serta `INSERT` pada `stock_adjustment_logs`. Izin akun dan sesi Fase 7A tetap berlaku.
- Pemilik bisa menonaktifkan produk dan mengaktifkannya kembali lewat Edit. Penghapusan kategori ditolak selama masih ada produk yang merujuknya.
- Stok awal memakai tanggal WITA saat produk dibuat dan dicatat bersama produk serta log audit dalam satu transaksi. Sisa stok berkurang otomatis bersama transaksi POS Kasir. Lihat Fase 7I-B untuk pencatatan dan koreksi stok di Kelola Produk.
- Foto opsional JPG, PNG atau WebP maksimal 2 MB dan 4096 × 4096 piksel disimpan di `C:/xampp/berkat-ikhtiar/product-images`, di luar document root. File disajikan melalui PHP dengan MIME gambar. Simpan cadangan direktori foto bersama data database.

## Fase 7C

- POS memakai skema Fase 7A dan flag produk dari migrasi 002. Tambahkan izin runtime `SELECT, INSERT` pada `sales_transactions` dan `sales_transaction_items`. Izin baca produk dan baca/tulis stok dari Fase 7B tetap dipakai.
- Kasir menjual produk aktif dengan sisa stok pada tanggal WITA berjalan. Header transaksi, snapshot item, dan pengurangan stok menjadi satu commit. Kunci idempotensi unik memastikan retry mengembalikan nomor transaksi yang sama. Payload berbeda untuk kunci yang sudah digunakan ditolak.
- Untuk tunai, backend menyimpan nominal diterima dan kembalian. Untuk QRIS, kasir memeriksa pembayaran melalui sarana resmi toko dan mengonfirmasinya sebelum menyimpan. POS memakai QRIS resmi yang tersedia di toko. Kolom uang diterima dan kembalian tunai bernilai `NULL` untuk QRIS. Status `completed` berarti penjualan langsung telah tercatat.
- `sold_at` disimpan dalam UTC. POS mengonversi awal dan akhir hari WITA ke UTC saat memilih transaksi dan mengubah jam kembali ke WITA untuk tampilan.

## Fase 7D

- Skema dasar dan migrasi 002 sudah mencukupi. Tambahkan izin runtime `SELECT, INSERT` pada `orders` dan `order_items`, serta `INSERT` pada `order_status_logs`. Pembatas pengajuan memakai tabel counter `auth_login_attempts` yang sudah ada. Kunci pengajuan dan kunci login memiliki namespace berbeda.
- Server menyimpan `order_placed_at` dan `scheduled_at` dalam UTC. Jadwal ditafsirkan dalam WITA. Tanggal yang sama masuk antrean Kasir hari berjalan, dan tanggal mendatang masuk antrean Pemilik menurut jadwal terdekat.
- `submitted` berarti menunggu pemeriksaan toko. Header, snapshot item dan peristiwa awal disimpan dalam satu transaksi. Tunai dan QRIS disimpan sebagai pilihan metode untuk diperiksa. Pengajuan tidak memotong stok atau membuat penjualan POS.
- Form membuka opsi Diambil di Toko. Diantar menunggu D-05. Alamat dan geotag wajib sesuai penanda pada desain form. Jadwal di luar jam biasa diterima sebagai permintaan untuk diperiksa, menunggu prosedur D-04.
- Draft pengajuan menggunakan kunci idempotensi yang terikat sesi. Konfirmasi sesudah simpan memakai sesi yang sama. Nomor pesanan berfungsi sebagai referensi. Detail hanya tersedia melalui antrean internal sesuai role dan jenis pesanan. Cek status pelanggan menunggu D-07.

## Fase 7E

- Gunakan skema yang sama. Tambahkan izin runtime `UPDATE (status)` pada `orders` serta `SELECT` pada `order_status_logs`. Izin `INSERT` log dari Fase 7D tetap diperlukan.
- Pesanan pengambilan di toko mengikuti `submitted → processing → ready → handed_over`. Pemilik mengelola pesanan terjadwal. Kasir mengelola intraday pada hari WITA berjalan. Server mengunci baris, memeriksa status awal, lalu menyimpan status dan log aktor/waktu dalam satu transaksi.
- Serah terima membutuhkan konfirmasi eksplisit. Riwayat Pemilik memilih pesanan terjadwal dengan status akhir dan log serah terima. Antrean Kasir menampilkan intraday yang selesai pada hari berjalan.

## Fase 7F

- Jalankan sekali [migrasi 003](migrations/003_order_payments.sql) setelah skema dasar dan migrasi 002. Kedua kolom baru menerima `NULL`. Waktu bayar pesanan lama tetap belum tercatat, dan transaksi POS lama tetap berdiri sendiri. Tidak ada izin runtime tambahan.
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

- Jalankan sekali [migrasi 004](migrations/004_product_create_requests.sql) setelah migrasi 002 dan 003, sebelum memakai form Tambah Produk fase ini. Kolom kunci baru menerima `NULL` untuk produk lama. Indeks unik mencegah satu formulir membuat lebih dari satu produk dan tetap mendukung produk bernama sama. Izin runtime pada tabel `products` tetap sama.
- Pada modal Edit Produk, Pemilik memilih tanggal WITA dan mengatur sisa stok produk Penjualan aktif. Pencatatan pertama menetapkan jumlah awal dan sisa. Koreksi berikutnya memperbarui sisa. Perubahan produk, perubahan stok, dan log penyesuaian disimpan dalam satu transaksi. Koreksi dari tampilan usang ditolak bila sisa telah berubah sejak stok dimuat.

## Fase 7J-A

- Impor sekali [migrasi 005](migrations/005_qris_payment_proofs.sql) ke database yang sudah memakai migrasi 002–004. Akun runtime memerlukan izin `SELECT, INSERT` pada `qris_payment_proofs`. Migrasi tidak mengubah transaksi lama. Transaksi QRIS lama tidak memperoleh bukti secara retroaktif.
- Aktifkan `extension=gd` pada PHP Apache/XAMPP dan pastikan PHP menyediakan `fileinfo` serta dekoder JPG, PNG dan WebP. Batas request harus cukup untuk JSON berisi base64 foto 5 MiB, sekitar 7 MB. Aplikasi memerlukan akses baca/tulis pada `C:/xampp/berkat-ikhtiar/qris-payment-proofs` dan membuat direktori itu bila induknya dapat ditulis. Simpan cadangan direktori privat bersama database.
- Bukti POS QRIS terikat satu-per-transaksi melalui primary key `sales_transaction_id`, dengan akun Kasir, waktu UTC, nama berkas acak, MIME dan hash. Logika retry membandingkan hash dan mengembalikan transaksi yang sama. Berkas dibersihkan ketika rollback dapat dipastikan. Jika status commit tidak diketahui, berkas dipertahankan agar transaksi yang mungkin sudah tercatat tetap memiliki fotonya.
