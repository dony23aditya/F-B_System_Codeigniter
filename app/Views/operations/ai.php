<?= $this->extend('operations/layout') ?>
<?= $this->section('content') ?>
<?php
$sampleNames = array_map(static fn ($product) => $product['name'], array_slice($products, 0, 3));
$sampleNames = array_pad($sampleNames, 3, 'Menu demo SAHABIZ');
?>
<section class="module-hero">
    <div><div class="ops-eyebrow">AUTOPILOT INTELLIGENT F&amp;B ASSISTANT</div><h1>AI Autopilot</h1><p>Prediksi penjualan dan saran menu untuk membantu tinjauan operasional.</p></div>
    <div class="hero-actions"><span class="ai-status"><i></i> PROVIDER BELUM TERHUBUNG</span><span class="simulated-pill">SIMULASI</span></div>
</section>
<div class="simulation-banner"><b>Mode simulasi.</b> Nilai prediksi dan rekomendasi berikut adalah contoh statis, bukan hasil AI aktif atau data pelatihan outlet. Tidak ada perubahan otomatis ke harga, menu, atau stok.</div>
<section class="ai-overview-grid">
    <article class="panel ai-forecast-panel"><div class="panel-heading"><div><h2>Prediksi penjualan</h2><p>Contoh satu shift · angka ilustrasi</p></div><span class="forecast-tag">SIMULASI</span></div>
        <div class="forecast-main"><div><small>PERKIRAAN TOTAL PESANAN</small><b>86 <span>order</span></b><p>Contoh estimasi untuk shift makan malam.</p></div><div class="forecast-trend"><span>↗</span><b>+18%</b><small>ilustrasi</small></div></div>
        <div class="forecast-chart" aria-label="Grafik prediksi simulasi"><div class="forecast-chart-head"><span>Contoh volume per jam</span><span>18.00–22.00</span></div><div class="forecast-bars"><i style="height:38%"><b>18</b></i><i style="height:58%"><b>27</b></i><i style="height:82%"><b>39</b></i><i style="height:68%"><b>32</b></i><i style="height:42%"><b>20</b></i></div><div class="forecast-axis"><span>18.00</span><span>19.00</span><span>20.00</span><span>21.00</span><span>22.00</span></div></div>
    </article>
    <article class="panel forecast-side"><div class="panel-heading"><div><h2>Ringkasan contoh</h2><p>Bukan metrik aktual</p></div><span class="ai-spark">✦</span></div>
        <div class="forecast-metric"><span class="metric-icon mint">◷</span><div><small>JAM RAMAI</small><b>19.00–20.00</b><span>ilustrasi shift demo</span></div></div>
        <div class="forecast-metric"><span class="metric-icon peach">♨</span><div><small>PERSIAPAN DAPUR</small><b>Siapkan 34 porsi</b><span>contoh rekomendasi</span></div></div>
        <div class="forecast-metric"><span class="metric-icon lavender">◈</span><div><small>KEYAKINAN MODEL</small><b>—</b><span>belum ada model aktif</span></div></div>
    </article>
</section>
<section class="panel recommendations-panel"><div class="panel-heading"><div><h2>Rekomendasi menu</h2><p>Contoh saran untuk ditinjau staf, bukan keputusan otomatis.</p></div><span class="counter-chip">CONTOH</span></div>
    <div class="recommendation-grid">
        <article class="recommendation-card"><div class="recommendation-rank">01</div><div class="recommendation-copy"><small>IDE PASANGAN MENU</small><h3><?= esc($sampleNames[0]) ?> + <?= esc($sampleNames[1]) ?></h3><p>Contoh bundling untuk diuji pada jam makan malam.</p><span class="recommendation-reason">Saran simulasi · perlu validasi tim outlet</span></div><button type="button" class="ops-button ops-button-muted" data-simulated-action>Tinjau saran</button></article>
        <article class="recommendation-card"><div class="recommendation-rank">02</div><div class="recommendation-copy"><small>PERSEDIAAN PERSIAPAN</small><h3><?= esc($sampleNames[2]) ?></h3><p>Contoh perkiraan kebutuhan sebelum periode ramai.</p><span class="recommendation-reason">Tidak mengubah stok atau resep</span></div><button type="button" class="ops-button ops-button-muted" data-simulated-action>Tinjau saran</button></article>
        <article class="recommendation-card"><div class="recommendation-rank">03</div><div class="recommendation-copy"><small>INSIGHT PENJUALAN</small><h3>Evaluasi menu dengan penjualan rendah</h3><p>Contoh insight ilustratif untuk membantu evaluasi menu.</p><span class="recommendation-reason">Belum dihitung dari transaksi aktual</span></div><button type="button" class="ops-button ops-button-muted" data-simulated-action>Tinjau saran</button></article>
    </div>
</section>
<section class="ai-bottom-note"><span>i</span><p>Integrasi AI belum dikonfigurasi. Tidak ada API key, koneksi provider, atau otomasi aktif pada layar ini.</p></section>
<?= $this->endSection() ?>
