# Lamonte Management System

Prototype aplikasi administrasi internal Lamonte.id. Dalam pembagian tugas proyek, Alzam menangani modul **Product Management**.

## Fitur saat ini

- Login dengan email atau nama pengguna, pembuatan akun awal dan akun tambahan, logout, lupa/reset password, ganti password, profil akun, serta pergantian akun dengan login ulang.
- CRUD produk: daftar, detail, tambah, ubah, dan hapus.
- Pencarian berdasarkan nama atau SKU serta filter kategori dan status produk.
- Validasi data produk dan konfirmasi sebelum menghapus produk.
- Upload foto produk (JPG, JPEG, PNG, atau WebP; maksimal 2 MB).
- Dashboard ringkas, laporan stok, peringatan stok rendah (ambang 5), dan riwayat perubahan stok.
- Pencarian dan filter tanggal pada riwayat stok.
- Notifikasi sukses serta pesan validasi form.
- Tata letak responsif untuk layar desktop dan mobile.

Fokus penilaian untuk tugas Alzam adalah pengelolaan produk. Fitur laporan dan riwayat stok juga tersedia di repository sebagai bagian dari pengembangan aplikasi, tetapi Customer Management, Lamonte Partner Management, dan Order Management merupakan modul terpisah dan belum tersedia di aplikasi ini.

## Teknologi

- PHP 8.2 atau lebih baru
- Laravel 12
- MySQL (konfigurasi contoh pada `.env.example`)
- Node.js dan npm untuk membangun aset frontend

## Persiapan dan menjalankan aplikasi

1. Pasang dependensi PHP dan JavaScript:

   ```bash
   composer install
   npm install
   ```

2. Salin `.env.example` menjadi `.env`, lalu sesuaikan pengaturan database. Konfigurasi contoh memakai MySQL di `127.0.0.1:3306`, database `lamonte`, username `root`, dan password kosong. Buat database tersebut terlebih dahulu, atau ubah nilainya sesuai lingkungan lokal.

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Di PowerShell, gunakan `Copy-Item .env.example .env` sebagai pengganti perintah `cp` jika diperlukan.

3. Jalankan migrasi database dan buat tautan untuk foto produk:

   ```bash
   php artisan migrate
   php artisan storage:link
   ```

4. Jalankan server aplikasi dan Vite di terminal terpisah:

   ```bash
   php artisan serve
   npm run dev
   ```

   Buka alamat lokal yang ditampilkan oleh `php artisan serve` (umumnya `http://127.0.0.1:8000`). Untuk membangun aset produksi, jalankan `npm run build`.

5. Buat akun pertama melalui halaman `/setup`. Setelah akun tersedia, halaman tersebut tidak lagi dapat dipakai untuk membuat akun awal. Fitur reset password mengirim tautan melalui mailer Laravel; pada konfigurasi contoh `MAIL_MAILER=log`, tautan reset dicatat di `storage/logs/laravel.log`. Atur SMTP di `.env` untuk pengiriman email sungguhan.

## Struktur database

| Tabel | Isi dan relasi |
| --- | --- |
| `users` | Akun pengguna, termasuk nama, email, password, dan token reset password Laravel. |
| `products` | Data produk: SKU unik, nama, kategori, harga, ukuran, stok, deskripsi, foto, dan status. `id` adalah primary key. |
| `stock_movements` | Catatan perubahan stok, termasuk stok sebelum/sesudah dan alasan. `product_id` merujuk ke `products.id`; `created_by` merujuk ke `users.id`. Kedua foreign key boleh kosong dan menjadi `NULL` bila data terkait dihapus. |

Relasi utama: satu produk memiliki banyak catatan riwayat stok; satu pengguna dapat membuat banyak catatan riwayat stok. Tabel `products` dan `stock_movements` dibuat oleh migration di `database/migrations/`.

## Alur utama

1. Masuk menggunakan akun yang dibuat di `/setup`.
2. Kelola data melalui menu **Produk**: cari/filter, buka detail, tambah, edit, atau hapus produk.
3. Masukkan perubahan jumlah stok saat mengedit produk; perubahan tersebut dicatat di **Riwayat Stok**.
4. Pantau ringkasan stok dan produk yang stoknya rendah melalui **Laporan Stok**.
5. Kelola nama/email di **Profil Akun**, tambahkan akun lain dari halaman yang sama, lalu gunakan tombol **Beralih** untuk masuk dengan akun lain. Semua akun menggunakan katalog dan data stok bersama; pergantian akun meminta kata sandi akun tujuan.
6. Ubah kata sandi melalui menu **Ganti Password**.

## Screenshot aplikasi

Screenshot aplikasi belum disertakan dalam repository. Untuk melengkapi bukti dokumentasi, simpan tangkapan layar halaman dashboard, daftar produk, formulir tambah/edit produk, laporan stok, dan riwayat stok ke folder `docs/screenshots/`, lalu tambahkan gambar tersebut di bagian ini.

## Kendala dan solusi

| Kendala | Solusi |
| --- | --- |
| Koneksi database gagal | Pastikan layanan MySQL aktif, database sudah dibuat, dan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, serta `DB_PASSWORD` di `.env` sesuai. |
| Foto produk tidak tampil | Jalankan `php artisan storage:link` dan pastikan file tersimpan di disk `public`. |
| Email reset password tidak terkirim saat pengembangan | Mailer contoh menggunakan `log`; periksa `storage/logs/laravel.log`, atau konfigurasikan SMTP untuk mengirim email. |
| Perubahan aset tidak terlihat | Jalankan `npm run dev` selama pengembangan atau `npm run build` untuk aset produksi, lalu muat ulang halaman. |

## Pengembangan berikutnya

- Tambahkan screenshot penggunaan aplikasi ke dokumentasi.
- Implementasikan modul Customer Management, Partner Management, dan Order Management bila cakupan penilaian mencakup seluruh sistem.
- Tambahkan dan jalankan pengujian fitur untuk alur CRUD, validasi, autentikasi, pencarian, dan perubahan stok.

## Struktur kode penting

- `app/Http/Controllers/` — logika produk, dashboard, autentikasi, laporan, dan riwayat stok.
- `app/Models/` — model `Product`, `StockMovement`, dan `User`.
- `database/migrations/` — definisi tabel dan relasi database.
- `resources/views/` — halaman Blade.
- `public/css/product.css` — gaya aplikasi dan aturan responsif.
- `routes/web.php` — rute aplikasi.
