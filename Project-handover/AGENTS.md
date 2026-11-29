# Instruksi Repository untuk Codex — Toko Berkat Ikhtiar

Anda adalah AI coding agent yang membantu pengembangan Sistem Informasi Penjualan dan Pengelolaan Pesanan Kue berbasis web pada Toko Berkat Ikhtiar.

## Model yang dipilih untuk Codex

- **GPT-6.2 Sol** (`gpt-6.2-sol`) dengan **reasoning effort Medium**.
- Konfigurasi proyek ada di `.codex/config.toml`. Jangan menganggap file instruksi mengubah model aktif secara otomatis; verifikasi pada runtime/pemilih model Codex.
- Jangan menaikkan effort atau mengganti model tanpa instruksi pengguna.

## Baca sumber proyek

Sebelum mengubah kode, baca **`codex.md`**, **`skills.md`** (registry skill dan aturan penggunaan) dan bagian **relevan** dari **`prd.md` v1.1** serta **`trd.md` v1.0** di root repository. Panduan lengkap agent, pembatasan fitur, security checklist, dan workflow ada dalam `codex.md`. Jika salah satu file tidak tersedia, laporkan hal itu; jangan mengarang spesifikasinya.

## Aturan inti

- Stack: **PHP Native + HTML/CSS/JavaScript vanilla + MySQL/InnoDB**, PDO prepared statements. **Jangan** memperkenalkan Laravel, React, Inertia.js, atau framework baru tanpa permintaan eksplisit.
- Tiga pengalaman: **Pemilik** (sidebar 5 menu), **Kasir** (bottom nav Penjualan/Pesanan), **Pelanggan tanpa akun** (navbar publik).
- Source of truth: instruksi pengguna terbaru → `prd.md` (bisnis) → `trd.md` (teknis) → `codex.md` (workflow) → desain UI disetujui.
- Kasir menangani **intraday** (pengajuan dan jadwal hari sama, WITA); pemilik menangani pesanan tanggal mendatang. Intraday **bukan** persetujuan otomatis.
- Sistem mencatat transaksi dan memberi laporan penjualan, **tidak** merekonsiliasi penjualan/kas dan **tidak** menyimpan selisih kas. QRIS statis bukan payment gateway.
- Google Sheets, bukti QRIS, custom, dan detail pengantaran belum otomatis disetujui: cek keputusan `[P2]`/`[VALIDASI]` pada PRD/TRD.
- Setiap perubahan data/uang/stok/status: validasi **server**, session/role/CSRF, transaksi database dan perlindungan terhadap pengulangan request sesuai konteks.
- Data contoh di desain bukan data produksi; jangan mengarang alamat, koordinat, foto, kontak, harga, status pembayaran atau rahasia.
- Pelanggan tidak login; lindungi detail pesanan dan geotag dari akses publik yang dapat ditebak.
- Gunakan waktu `Asia/Makassar` (WITA). UI internal desktop; UI pelanggan mobile-first.
- Pengujian skripsi: **Black Box Testing**. Tambahan lint/unit/integration diperbolehkan untuk engineering, tetapi jangan mengaku tes dijalankan jika belum.

## Workflow wajib

1. Inspeksi status repo dan konteks file; identifikasi FR/BR, keputusan terbuka, dan file terdampak.
2. Jelaskan rencana ringkas untuk perubahan multiberkas/berisiko; pertahankan desain dan struktur yang sudah ada.
3. Implementasikan secara kecil, aman, dan tidak di luar scope.
4. Verifikasi melalui `php -l`, pemeriksaan yang tersedia, dan skenario Black Box relevan bila lingkungan memungkinkan.
5. Laporkan file yang berubah, apa yang berfungsi, hasil uji nyata, keterbatasan, dan keputusan yang belum final.

**Jangan** melakukan aksi destruktif terhadap Git/database, deploy publik, atau mengekspos kredensial/data pelanggan tanpa izin. `AGENTS.md` adalah ringkasan otomatis; **`codex.md` adalah referensi instruksi agen yang lebih lengkap**.

## Kontrak kualitas kode dan UI (wajib)

- Sebelum menulis fungsi/halaman baru, **cari kode yang sudah ada**; prioritaskan reuse terhadap partial PHP, helper/service domain, repository PDO, JavaScript utility, dan CSS design tokens. Ikuti `skills.md` §3A dan skill repository `berkat-ikhtiar-lean-php` bila dipasang.
- Terapkan **DRY, KISS, YAGNI** secara realistis: satukan aturan bisnis duplikat, jangan membuat abstraksi satu-pakai, wrapper berlebihan, atau dependency baru untuk kasus sederhana. Keamanan, CSRF, validasi server, RBAC, stok dan integritas transaksi **tidak boleh dihilangkan** demi kode pendek.
- Perubahan UI harus setia pada mockup Stitch yang telah disetujui. Gunakan **Impeccable** untuk mengevaluasi fidelity/layout/typography dan **design-taste-frontend** hanya untuk eksplorasi layar yang belum final; jangan membuat ulang halaman ketika hanya perlu perbaikan minor.
- Setelah perubahan berfungsi, lakukan satu *lean pass*: cek pengulangan nyata, sederhanakan kode yang baru diubah, jalankan ulang pemeriksaan yang tersedia, dan laporkan bukti aktual.

## Kebijakan skills

- `skills.md` adalah rekomendasi/registry, **bukan bukti** bahwa suatu skill sudah terpasang atau berjalan. Sebelum mengandalkan skill eksternal, audit folder lokal dan verifikasi nama/isi `SKILL.md`.
- Aktifkan hanya skill yang relevan untuk tugas dan tidak bertentangan dengan PHP Native, PRD/TRD, atau instruksi terbaru pengguna. Jangan otomatis menginstal/mengaktifkan skill baru tanpa peninjauan.
- Prioritaskan pemeriksaan reusable/lean code, debugging, keamanan, database, Black Box Testing, fidelity UI, dan bukti verifikasi. Laporkan skill yang benar-benar dipakai, bukan sekadar direkomendasikan.

## Kebijakan Minimal Code Changes & Safe Cleanup

1. Sebelum menulis kode baru, telusuri implementasi dan
   dependensi yang sudah tersedia. Gunakan kembali fungsi,
   komponen, query, dan utility yang sesuai.

2. Utamakan perubahan terkecil yang memenuhi kebutuhan.
   Jangan menulis ulang file, halaman, atau modul yang
   sudah berfungsi apabila perubahan lokal sudah cukup.

3. Jangan menambah helper, class, wrapper, dependency,
   migrasi, atau file baru tanpa kebutuhan nyata.

4. Identifikasi kode berulang, kode mati, import tidak
   digunakan, dan implementasi yang sudah digantikan.

5. Sebelum menghapus kode, periksa seluruh referensi,
   pemanggil, route, dan kemungkinan penggunaan dinamis.

6. Hapus kode yang terbukti tidak digunakan dan berkaitan
   langsung dengan perubahan. Jangan melakukan cleanup
   besar-besaran di luar cakupan tugas.

7. Hindari refactor spekulatif dan abstraksi untuk
   kebutuhan yang belum ada (YAGNI).

8. Jangan mengorbankan validasi, keamanan, transaksi
   database, atau keterbacaan demi mengurangi baris kode.

9. Setelah implementasi, lakukan satu lean pass:
   - Periksa duplikasi baru.
   - Hapus kode sementara yang tidak diperlukan.
   - Periksa fungsi yang dapat digunakan kembali.
   - Pastikan tidak ada perubahan di luar scope.

10. Lakukan pengujian terarah dan laporkan perubahan
    serta penghapusan kode yang benar-benar dilakukan.

    ## Efisiensi Eksekusi Agent

- Baca hanya dokumentasi dan file yang relevan dengan tugas.
- Jangan membaca ulang seluruh PRD/TRD jika konteks
  yang diperlukan sudah tersedia dan belum berubah.
- Jangan membuat dokumentasi tambahan tanpa diminta.
- Batasi pengujian pada 5–8 skenario terarah sesuai risiko.
- Gunakan database pengujian terpisah.
- Jangan membuat screenshot, video, atau trace otomatis
  kecuali diminta.
- Jangan mengulang pengujian yang sudah lulus jika tidak
  ada perubahan yang memengaruhi area tersebut.
- Jangan melakukan commit atau push tanpa instruksi.