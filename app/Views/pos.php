<?= $this->extend('operations/layout') ?>
<?= $this->section('content') ?>
<?php
$images = [
    'DEMO-FOOD-001' => '/assets/menu/menu-chicken-bowl.jpg',
    'DEMO-FOOD-002' => '/assets/menu/menu-toast.jpg',
    'DEMO-DRINK-001' => '/assets/menu/menu-latte.jpg',
    'DEMO-DRINK-002' => '/assets/menu/menu-lemon-tea.jpg',
];
?>
<section class="module-hero pos-hero">
    <div><div class="ops-eyebrow">POINT OF SALES <span>·</span> KASIR</div><h1>Transaksi baru</h1><p>Pilih menu, tentukan layanan, lalu kirim pesanan ke antrean dapur demo.</p></div>
    <div class="hero-actions"><span class="demo-label"><i></i> PEMBAYARAN SIMULASI</span></div>
</section>
<?php if (empty($outlet)): ?><section class="panel empty-state">Outlet demo belum tersedia. Jalankan <code>php spark db:seed SahabizDemoSeeder</code>.</section><?php else: ?>
<div class="pos-layout ops-pos-layout">
    <section class="panel pos-menu-panel">
        <div class="pos-panel-head"><div><h2>Menu demo</h2><p><?= count($products) ?> produk tersedia di <?= esc($outlet['name']) ?></p></div><div class="order-kind"><button class="kind-btn active" data-kind="takeaway" type="button">Take away</button><button class="kind-btn" data-kind="dine_in" type="button">Dine in</button></div></div>
        <div id="tablePicker" class="table-picker" hidden><label for="tableId">Pilih meja</label><select id="tableId"><option value="">Pilih meja tersedia</option><?php foreach ($tables as $table): ?><?php if ($table['status'] === 'available'): ?><option value="<?= (int) $table['id'] ?>"><?= esc($table['name']) ?> · <?= esc($table['area']) ?> · <?= (int) $table['capacity'] ?> kursi</option><?php endif ?><?php endforeach ?></select></div>
        <div class="pos-menu-tools"><label class="search-box"><span aria-hidden="true">⌕</span><input id="posSearch" type="search" placeholder="Cari menu…" aria-label="Cari menu POS"></label><div class="menu-filters" role="group" aria-label="Filter menu POS"><button type="button" class="filter-pill is-active" data-pos-filter="all">Semua</button><?php foreach ($categories as $category): ?><button type="button" class="filter-pill" data-pos-filter="<?= (int) $category['id'] ?>"><?= esc($category['name']) ?></button><?php endforeach ?></div></div>
        <div class="product-grid pos-product-grid" id="posProducts">
            <?php foreach ($products as $product): $image = $images[$product['sku']] ?? null; ?>
                <article class="product-card pos-product-card" data-pos-product data-category="<?= (int) $product['category_id'] ?>" data-search="<?= esc(mb_strtolower($product['name'], 'UTF-8')) ?>">
                    <?php if ($image): ?><img class="pos-product-photo" src="<?= esc($image) ?>" alt="Foto ilustrasi <?= esc($product['name']) ?>" loading="lazy"><?php else: ?><div class="pos-product-photo-placeholder">Foto menu belum tersedia</div><?php endif ?>
                    <div class="pos-product-info"><span class="product-tag"><?= esc($product['category_id'] ? ($product['sku'] ?? 'MENU DEMO') : 'MENU DEMO') ?></span><h3><?= esc($product['name']) ?></h3><div class="product-bottom"><b>Rp <?= number_format((float) $product['price'], 0, ',', '.') ?></b><button class="add-product" type="button" data-id="<?= (int) $product['id'] ?>" data-name="<?= esc($product['name']) ?>" data-price="<?= (float) $product['price'] ?>" aria-label="Tambah <?= esc($product['name']) ?>">+</button></div></div>
                </article>
            <?php endforeach ?>
        </div>
        <div class="kitchen-note"><span>↗</span><div><b>Tiket dapur otomatis</b><small>Checkout menyimpan order demo agar muncul pada antrean KDS; tidak ada dana nyata yang diproses.</small></div></div>
    </section>
    <aside class="cart-panel pos-cart-panel">
        <div class="cart-title"><div><b>Keranjang</b><small id="cartCount">0 item</small></div><button id="clearCart" class="text-btn" type="button">Kosongkan</button></div>
        <div id="cartItems" class="cart-items"><p class="cart-empty">Pilih menu demo untuk memulai pesanan.</p></div>
        <div class="discount-picker"><label for="discountPercent">Diskon transaksi</label><select id="discountPercent"><option value="0">Tanpa diskon</option><option value="5">Diskon demo 5%</option><option value="10">Diskon demo 10%</option></select><small>Nilai demo tersimpan di order; tidak memakai voucher eksternal.</small></div>
        <div class="cart-total"><span>Subtotal</span><b id="subtotal">Rp 0</b></div><div class="cart-total discount-total"><span>Diskon</span><b id="discountAmount">− Rp 0</b></div><div class="cart-total final-total"><span>Total</span><b id="grandTotal">Rp 0</b></div>
        <div class="tax-note">Pajak belum dikonfigurasi untuk data demo.</div>
        <small class="checkout-storage-note">Order demo dicatat di database bersama untuk antrean KDS; pembayaran tidak memproses dana nyata.</small>
        <button id="sendOrder" class="primary-btn" type="button" disabled>Checkout demo · kirim ke dapur <span>→</span></button>
        <div id="orderResult" class="order-result" aria-live="polite"></div>
        <div id="paymentPanel" class="payment-panel" hidden><b>Pembayaran simulasi</b><small>Tidak menghubungi payment gateway dan tidak memproses dana nyata.</small><button type="button" data-pay="demo_cash">Catat tunai demo</button><button type="button" data-pay="demo_qris">Catat QRIS demo</button></div>
    </aside>
</div>
<section class="panel recent-panel pos-recent-panel"><div class="pos-panel-head"><div><h2>Order demo terbaru</h2><p>Transaksi di database outlet demo · tidak ada dana nyata</p></div><span class="live-chip">AKTIF</span></div><div class="recent-grid"><?php if (empty($orders)): ?><p class="muted">Belum ada pesanan demo. Buat pesanan pertama dari menu di atas.</p><?php else: ?><?php foreach ($orders as $order): ?><article><b><?= esc($order['order_no']) ?></b><span><?= esc(ucwords(str_replace('_', ' ', $order['service_type']))) ?></span><strong>Rp <?= number_format((float) $order['total'], 0, ',', '.') ?></strong><small><?= esc(strtoupper($order['payment_status'])) ?> · <?= esc(strtoupper($order['status'])) ?></small></article><?php endforeach ?><?php endif ?></div></section>
<?php endif ?>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="/assets/pos.js" defer></script>
<?= $this->endSection() ?>
