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
<section class="module-hero">
    <div><div class="ops-eyebrow">PRODUCT &amp; MENU MANAGEMENT</div><h1>Menu Makanan &amp; Minuman</h1><p>Katalog produk, kelompok kategori, harga, dan varian aktif untuk outlet demo.</p></div>
    <div class="hero-actions"><span class="demo-label"><i></i> FOTO PRODUK DEMO</span><a class="ops-button ops-button-primary" href="/pos">Buka POS <span>→</span></a></div>
</section>
<section class="panel menu-toolbar">
    <div class="menu-toolbar-title"><div><h2>Katalog produk</h2><p><?= count($products) ?> produk aktif · foto bersifat ilustrasi demo</p></div><span class="counter-chip">MENU DEMO</span></div>
    <div class="menu-controls"><label class="search-box"><span aria-hidden="true">⌕</span><input type="search" placeholder="Cari nama menu…" aria-label="Cari menu" data-menu-search></label><div class="menu-filters" role="group" aria-label="Filter kategori"><button type="button" class="filter-pill is-active" data-menu-filter="all">Semua</button><?php foreach ($categories as $category): ?><button type="button" class="filter-pill" data-menu-filter="<?= (int) $category['id'] ?>"><?= esc($category['name']) ?></button><?php endforeach ?></div></div>
</section>
<section class="menu-grid" data-menu-grid>
    <?php foreach ($products as $product): $image = $images[$product['sku']] ?? null; $productVariants = $variants[(int) $product['id']] ?? []; ?>
        <article class="menu-card" data-menu-card data-category="<?= (int) $product['category_id'] ?>" data-search="<?= esc(mb_strtolower($product['name'] . ' ' . ($product['category_name'] ?? ''), 'UTF-8')) ?>">
            <?php if ($image): ?><img class="menu-photo" src="<?= esc($image) ?>" alt="Foto ilustrasi <?= esc($product['name']) ?>" loading="lazy"><?php else: ?><div class="menu-photo-placeholder"><span>SAHABIZ</span><small>Foto produk belum tersedia</small></div><?php endif ?>
            <div class="menu-card-body">
                <div class="menu-card-kicker"><span><?= esc($product['category_name'] ?? 'Belum dikategorikan') ?></span><span class="availability-chip">Tersedia</span></div>
                <h3><?= esc($product['name']) ?></h3><p><?= esc($product['description'] ?: 'Deskripsi menu belum ditambahkan.') ?></p>
                <div class="variant-row"><small>VARIAN</small><div class="variant-list"><?php if ($productVariants): ?><?php foreach ($productVariants as $variant): ?><span><?= esc($variant['name']) ?><?= (float) $variant['price_delta'] > 0 ? ' · +' . number_format((float) $variant['price_delta'], 0, ',', '.') : '' ?></span><?php endforeach ?><?php else: ?><span class="variant-empty">Varian belum ditetapkan</span><?php endif ?></div></div>
                <div class="menu-card-footer"><div><small>HARGA DASAR</small><b>Rp <?= number_format((float) $product['price'], 0, ',', '.') ?></b></div><span class="stock-state">● Aktif</span></div>
                <a href="/pos" class="menu-order-link">Pilih di POS <span>↗</span></a>
            </div>
        </article>
    <?php endforeach ?>
    <?php if (empty($products)): ?><div class="empty-state">Belum ada produk aktif pada outlet ini.</div><?php endif ?>
</section>
<div class="menu-no-results" data-menu-empty hidden>Tidak ada menu yang cocok dengan pencarian.</div>
<?= $this->endSection() ?>
