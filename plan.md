# Rencana implementasi SAHABIZ F&B Modern System

## Arah produk

SAHABIZ adalah satu aplikasi terpadu dengan konfigurasi fleksibel per outlet untuk restaurant, cafe, bakery, QSR, food court, cloud/ghost kitchen, catering, bar, franchise, dan perusahaan multi-outlet. Sistem menyatukan front office, back office, kitchen management, customer experience, HR, finance, central database/integration, reporting, security, dan AI Autopilot. Navigasi harus mempertahankan 22 kelompok/377 submenu yang ditetapkan pengguna; spesifikasi akun juga menambahkan kelompok Security sebagai domain tersendiri dalam uraian 23 area, sehingga perbedaan label/kelompok harus dicatat dan tidak menghilangkan submenu.

## Arsitektur implementasi

- Backend: CodeIgniter 4, endpoint web/API, validasi request, CSRF, session cookie HTTPS `Secure; HttpOnly; SameSite=None`, service/domain layer, audit trail, dan migrations.
- Database: MySQL kompatibel, schema domain bersifat relasional. Tahap awal memprioritaskan company/outlet/brand, RBAC, product/category/variant/modifier, recipe/version, floor/table/reservation, order/item/payment; tahap berikutnya menambah inventory, purchasing, kitchen, CRM, delivery, finance, HR, assets/QC, franchise, notification, AI/workflows, reporting, dan audit. Transaksi order harus atomik saat mengubah status, mengirim item ke kitchen, mencatat payment, stock movement, journal, loyalty, serta audit; posting keuangan tidak dihapus biasa dan recipe menyimpan version history.
- Frontend: antarmuka admin responsif berbahasa Indonesia, sidebar seluruh navigasi, dashboard role, daftar/detail/form sesuai field yang disebutkan, filter dan tindakan peran; POS touchscreen, KDS, QR customer ordering dan owner dashboard berkembang dari modul inti. Semua layar diberi status yang jujur: data demo, aktif, atau menunggu integrasi.
- Integrasi: adapter untuk WhatsApp Business API, payment gateway/QRIS, thermal printer, barcode/QR, KDS, face recognition, GPS/Maps, SMTP, cloud storage, accounting/food-delivery API, LLM/BI. Kunci vendor hanya lewat secure secrets dan tidak masuk source, demo fixtures, atau konfigurasi publik.
- AI: menyajikan prediction, recommendation, automation, optimization, alerts; pembedaan rekomendasi vs tindakan yang diotorisasi/approval wajib. AI tidak mengubah harga, mengirim pembayaran, menghapus transaksi, atau menerbitkan PO tanpa izin role dan approval, dan semua aktivitas diaudit.
- Preview demo berjalan pada proses CodeIgniter terkelola port 3000. Deployment container/server terpisah dari Preview dan tidak dipublikasikan tanpa persetujuan/konfigurasi yang sesuai.

## Struktur proyek

- `app/Config`: routes, database, cookie, security, navigasi dan capability.
- `app/Controllers` dan `app/Services`: halaman, API dan orkestrasi domain.
- `app/Models` dan `app/Database/Migrations`: persistensi relasional dan evolusi schema.
- `app/Views`, `public/assets`: workspace, halaman modul, POS/KDS/QR demo dan desain responsif.
- `docs`: SRS tersumber, keterlacakan seluruh menu/fitur/field, integrasi, dan roadmap.
- `tests`: pemeriksaan routes, permission, validasi workflow serta unit/integration tests dengan data terisolasi.

## Urutan delivery

1. **Core F&B Foundation**: Company, Outlet, User/RBAC, Product, Category, Recipe, POS, Payment, Table Management; implementasi dan uji alur customer/reservation → meja → order POS/QR → kitchen → recipe/stock → QC/serving → payment/receipt → finance/CRM → AI analysis.
2. **Operational Management**: KDS, Inventory/Stock, Purchasing, Supplier, Reservation, Delivery; FIFO/FEFO, batch/expiry, stock opname, auto-replenishment recommendation dan transfer.
3. **Business Management**: CRM/Loyalty, Marketing/Campaign, HR/attendance/shift/payroll, Finance/Accounting, expenses, budgets dan financial reports.
4. **Enterprise Management**: Multi-outlet, Franchise, Central Kitchen/Warehouse/Purchasing, Asset/Maintenance, QC/Food Safety, audit dan role-based outlet scope.
5. **AI Intelligence**: menu recommendation/engineering, recipe generator, sales forecasting, inventory, dynamic pricing, customer, kitchen, finance, marketing dan business advisor.
6. **AI Autopilot & Automation**: workflow builder, triggers, conditions, approval, scheduled tasks, agents, replenishment, predictive analytics, intelligent notifications, monitoring, error handling dan audit.

Tahapan ini adalah urutan pelaksanaan, bukan pengurangan cakupan. Setiap submenu yang belum memiliki perilaku aktif tetap tampak dan diberi status tahapnya. Jangan mengarang provider integration atau menjalankan tindakan yang berdampak nyata sebelum pengguna menyiapkan kredensial/otorisasi.

## Desain antarmuka

Mengikuti dashboard kasir modern pada foto referensi pengguna: header navy gelap dengan enam tautan modul, permukaan kerja terang, kartu putih bertepi halus, aksen biru/teal/hijau/oranye sesuai jenis layar, dan hierarki tipografi ringkas. POS, Booking Table, KDS, Menu Makanan & Minuman, AI Autopilot, dan Laporan & Analitik masing-masing memiliki rute dan komposisi konten mandiri namun berbagi shell navigasi. POS memakai layout touchscreen dengan menu dan keranjang yang mudah dijangkau; Booking menampilkan kalender dan denah status meja; KDS memprioritaskan antrean dan waktu; Menu menonjolkan foto produk; AI dan laporan membedakan data simulasi dari data demo tersimpan. Desktop memanfaatkan panel sejajar, tablet menyusun dua kolom, dan ponsel menumpuk panel dengan navigasi horizontal. Gunakan aset logo yang tersedia, kontrol keyboard, status terbaca, dan animasi singkat hanya untuk perubahan state.

**Esensi merek:** satu sistem kerja untuk operasi F&B dari pesanan hingga profitabilitas; cerdas, terukur, operasional.

**Suara produk:** ringkas, langsung, dan berorientasi tindakan. Contoh: “Pesanan masuk—dapur sudah menerima tiketnya.” “Stok ayam mencapai batas reorder; tinjau rekomendasi pembelian.”
