# SAHABIZ F&B Modern System

## Cakupan
Fondasi saat ini mencakup CodeIgniter 4/PHP, koneksi MySQL melalui `.env`, wizard installer, antarmuka responsif, serta manifest/service worker PWA. Workspace memuat 22 kelompok menu dan 377 sub-menu sesuai spesifikasi pengguna. Semua sub-menu adalah navigasi placeholder; formulir operasional, kolom bisnis, autentikasi pengguna, dan proses domain belum dibuat dan menunggu spesifikasi selanjutnya.

Cakupan usaha yang dituju: Restaurant (Fine Dining, Casual Dining, Family Restaurant); Cafe & Coffee Shop; Bakery & Pastry; Fast Food & Quick Service Restaurant; Food Court; Cloud Kitchen & Ghost Kitchen; Catering & Banquet; Bar & Beverage Shop; Franchise Restaurant; Multi-Outlet F&B Business.

Arsitektur konseptual: Front Office (POS, Order, Table, Reservation); Back Office (Inventory, Purchasing, Recipe, Costing); Kitchen Management (KDS, Kitchen, Preparation, Dispatch); Customer Experience (QR Ordering, Loyalty, CRM, Delivery); Human Resources (Employee, Attendance, Payroll, Shift); Finance & Accounting (Cash Flow, Expense, Profit, Accounting).

## Installer database
Buka `/installer` pada instalasi yang belum diselesaikan. Masukkan URL akhir, host/nama database/username/password/port MySQL dari panel hosting. Installer menguji koneksi, membuat hanya tabel `sahabiz_installation` sebagai penanda teknis, menyimpan konfigurasi ke `.env` dengan permission terbatas, dan membuat `writable/sahabiz-installed.lock`. Kredensial tidak diisi otomatis ulang jika validasi gagal. POST dilindungi CSRF; installer dikunci setelah berhasil. Untuk memasang ulang, buat backup lalu hapus lock file secara manual.

Installer belum membangun tabel operasional karena field dan struktur data domain belum diberikan. Buat database MySQL lebih dahulu melalui panel hosting; installer tidak membuat database di server hosting.

## Pengembangan lokal
PHP 8.2+ dan ekstensi MySQLi, intl, mbstring, json, xml, curl diperlukan. Jalankan `composer install`, salin `.env.example` menjadi `.env`, isi `app.baseURL` dan kredensial MySQL, lalu jalankan `php spark serve`. Untuk HTTP lokal, override `cookie.secure = false` dan `cookie.samesite = Lax` di `.env`; nilai default dan installer production mengatur cookie Secure/SameSite=None untuk HTTPS.

## Persiapan InfinityFree
Paket ZIP menyertakan dependensi `vendor/`. Buat database melalui panel hosting dan gunakan detail database yang diberikan host. Jangan mengunggah `.env` ke repositori publik. Pastikan document root mengarah ke `public/`; bila hosting hanya menyediakan `htdocs`, ikuti prosedur deployment CodeIgniter untuk memisahkan berkas aplikasi dari web root dan menyesuaikan `Paths.php`/front controller. PWA memerlukan HTTPS. Akun hosting belum dikonfigurasi atau diunggahi oleh tahap ini.
