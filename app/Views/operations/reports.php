<?= $this->extend('operations/layout') ?>
<?= $this->section('content') ?>
<section class="module-hero">
    <div><div class="ops-eyebrow">REPORT &amp; BUSINESS INTELLIGENCE</div><h1>Laporan &amp; Analitik</h1><p>Ringkasan transaksi outlet demo untuk <?= esc($periodStart) ?>–<?= esc($periodEnd) ?>.</p></div>
    <div class="hero-actions"><span class="report-period-chip">7 HARI TERAKHIR</span><span class="demo-label"><i></i> DATA ORDER DEMO</span></div>
</section>
<div class="report-data-note">Perhitungan memakai order demo dengan pembayaran tercatat. Nilai laba kotor memperhitungkan biaya produk yang tersedia.</div>
<section class="report-kpis">
    <article class="panel report-kpi"><span class="kpi-icon revenue">Rp</span><div><small>OMZET</small><b>Rp <?= number_format((float) $summary['revenue'], 0, ',', '.') ?></b><span>Order demo terbayar</span></div><i class="kpi-trend neutral">—</i></article>
    <article class="panel report-kpi"><span class="kpi-icon orders">▤</span><div><small>TRANSAKSI</small><b><?= number_format((int) $summary['transactions'], 0, ',', '.') ?></b><span>Jumlah order demo</span></div><i class="kpi-trend neutral">—</i></article>
    <article class="panel report-kpi"><span class="kpi-icon profit">↗</span><div><small>LABA KOTOR</small><b>Rp <?= number_format((float) $summary['gross_profit'], 0, ',', '.') ?></b><span>Setelah biaya produk</span></div><i class="kpi-trend neutral">—</i></article>
    <article class="panel report-kpi"><span class="kpi-icon average">◉</span><div><small>RATA-RATA ORDER</small><b>Rp <?= number_format((float) $summary['average'], 0, ',', '.') ?></b><span>Omzet ÷ transaksi</span></div><i class="kpi-trend neutral">—</i></article>
</section>
<section class="report-main-grid">
    <article class="panel sales-chart-panel"><div class="panel-heading"><div><h2>Tren omzet harian</h2><p>7 hari terakhir · Rupiah</p></div><span class="chart-legend"><i></i> Omzet</span></div>
        <?php if ((float) $summary['revenue'] <= 0): ?><div class="report-empty">Belum ada order demo terbayar pada periode ini. Transaksi yang dibuat dari POS akan muncul di laporan.</div><?php endif ?>
        <div class="sales-bar-chart" role="img" aria-label="Grafik omzet harian selama tujuh hari">
            <?php foreach ($daily as $day): ?><div class="sales-bar-item"><div class="sales-bar-track"><span class="sales-bar <?= $day['bar_height'] ? '' : 'is-empty' ?>" style="height:<?= (int) $day['bar_height'] ?>%" title="Rp <?= number_format((float) $day['revenue'], 0, ',', '.') ?>"></span></div><b><?= esc($day['label']) ?></b><small><?= $day['transactions'] ? (int) $day['transactions'] . ' order' : '—' ?></small></div><?php endforeach ?>
        </div>
        <div class="chart-period-caption"><span><?= esc($periodStart) ?></span><span><?= esc($periodEnd) ?></span></div>
    </article>
    <article class="panel top-products-panel"><div class="panel-heading"><div><h2>Performa produk</h2><p>Urut omzet · demo</p></div><span class="counter-chip">TOP 5</span></div>
        <?php if (empty($topProducts)): ?><div class="report-empty compact">Produk tampil setelah pembayaran demo tercatat.</div><?php else: ?>
            <div class="top-product-list"><?php foreach ($topProducts as $index => $product): ?><div class="top-product-row"><div class="top-product-label"><span class="product-rank"><?= (int) $index + 1 ?></span><div><b><?= esc($product['product_name']) ?></b><small><?= (int) $product['units'] ?> item terjual</small></div><strong>Rp <?= number_format((float) $product['revenue'], 0, ',', '.') ?></strong></div><div class="product-bar-track"><span style="width:<?= (int) $product['bar_width'] ?>%"></span></div></div><?php endforeach ?></div>
        <?php endif ?>
    </article>
</section>
<section class="report-footer-note"><span>ⓘ</span><p>Semua angka berasal dari data demo SAHABIZ di database. Belum ada integrasi akuntansi, pajak, atau sumber transaksi eksternal.</p></section>
<?= $this->endSection() ?>
