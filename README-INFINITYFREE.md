# SAHABIZ F&B Modern System

## Cakupan usaha
1. Restaurant (Fine Dining, Casual Dining, Family Restaurant).
2. Cafe & Coffee Shop.
3. Bakery & Pastry.
4. Fast Food & Quick Service Restaurant.
5. Food Court.
6. Cloud Kitchen & Ghost Kitchen.
7. Catering & Banquet.
8. Bar & Beverage Shop.
9. Franchise Restaurant.
10. Multi-Outlet F&B Business.

## Arsitektur konseptual
Front Office: POS, Order, Table, Reservation. Back Office: Inventory, Purchasing, Recipe, Costing. Kitchen Management: KDS, Kitchen, Preparation, Dispatch. Customer Experience: QR Ordering, Loyalty, CRM, Delivery. Human Resources: Employee, Attendance, Payroll, Shift. Finance & Accounting: Cash Flow, Expense, Profit, Accounting.

## Navigasi aplikasi
Navigasi workspace kini memuat 22 menu tingkat utama beserta sub-menu yang dikirim pengguna. Daftar sumber ada di `app/Config/SahabizNavigation.php`. Nama yang diberikan dipertahankan, termasuk ejaan `Integartion Settings` dan `Report & Business Intellegence`; sub-menu duplikat pada area berbeda juga tetap ada sesuai daftar asli.

Semua item menu saat ini merupakan navigasi/placeholder. Formulir, kolom input, proses transaksi, otorisasi pengguna, dan fungsi domain belum dibuat. Implementasi rinci menunggu spesifikasi berikutnya dari pengguna. Kerangka ini tidak boleh dianggap sebagai sistem produksi yang sudah menjalankan POS, inventory, payroll, finance, AI, atau fungsi lainnya.

## Stack & pengembangan
Fondasi menggunakan CodeIgniter 4, PHP, MySQL, dan aset awal PWA. Pengembangan memerlukan PHP 8.1+ dengan ekstensi MySQLi, intl, mbstring, json, xml, dan curl. Jalankan `composer install`, salin `.env.example` menjadi `.env`, isi `app.baseURL` serta konfigurasi database, kemudian jalankan `php spark serve`.

## Persiapan InfinityFree
Paket ZIP menyertakan dependensi `vendor/`. Buat database melalui panel hosting dan gunakan detail database yang disediakan host. Jangan mengunggah `.env` berisi rahasia ke repositori publik. Pastikan document root mengarah ke `public/`; bila hosting hanya menyediakan `htdocs`, ikuti prosedur deployment CodeIgniter untuk memisahkan berkas aplikasi dari web root dan menyesuaikan `Paths.php`/front controller. PWA memerlukan HTTPS. Installer interaktif dan proses deployment langsung ke akun hosting belum dilakukan.
