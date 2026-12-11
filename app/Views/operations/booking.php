<?= $this->extend('operations/layout') ?>
<?= $this->section('content') ?>
<?php
$stateLabels = ['available' => 'Tersedia', 'occupied' => 'Terisi', 'reserved' => 'Reservasi', 'maintenance' => 'Perawatan'];
$counts = ['available' => 0, 'occupied' => 0, 'reserved' => 0, 'maintenance' => 0];
foreach ($tables as $table) {
    if (isset($counts[$table['status']])) $counts[$table['status']]++;
}
?>
<section class="module-hero">
    <div><div class="ops-eyebrow">FRONT OFFICE <span>·</span> TABLE &amp; FLOOR</div><h1>Booking Table</h1><p>Jadwal reservasi dan status meja outlet. Data reservasi pada contoh layar ini belum tersimpan.</p></div>
    <div class="hero-actions"><span class="demo-label"><i></i> DEMO · RESERVASI SIMULASI</span><button class="ops-button ops-button-muted" type="button" data-simulated-action>+ Booking baru</button></div>
</section>
<section class="panel calendar-panel">
    <div class="panel-heading"><div><h2>Kalender reservasi</h2><p><?= esc(date('F Y', strtotime($selectedDate))) ?> <span class="subtle">· jadwal contoh untuk tampilan</span></p></div><span class="date-range-chip">PILIH TANGGAL</span></div>
    <div class="calendar-strip">
        <?php foreach ($calendar as $day): ?><a class="calendar-day <?= $day['selected'] ? 'is-selected' : '' ?>" href="/booking?date=<?= esc($day['date']) ?>"><small><?= esc($day['weekday']) ?></small><b><?= esc($day['day']) ?></b><span><?= $day['selected'] ? 'Dipilih' : '&nbsp;' ?></span></a><?php endforeach ?>
    </div>
</section>
<div class="booking-layout">
    <section class="panel floor-panel">
        <div class="panel-heading"><div><h2>Denah meja</h2><p>Status dibaca dari data meja demo outlet.</p></div><span class="counter-chip"><?= count($tables) ?> meja</span></div>
        <div class="table-legend">
            <?php foreach ($stateLabels as $state => $label): ?><span><i class="legend-dot <?= esc($state) ?>"></i><?= esc($label) ?> <b><?= (int) ($counts[$state] ?? 0) ?></b></span><?php endforeach ?>
        </div>
        <div class="floor-zones">
            <?php if (empty($tables)): ?><div class="empty-state">Meja demo belum tersedia. Jalankan seeder untuk memuat denah contoh.</div><?php else: ?>
                <?php foreach (['Indoor', 'Teras'] as $area): ?>
                    <?php $areaTables = array_values(array_filter($tables, static fn ($table) => ($table['area'] ?? '') === $area)); if ($areaTables === []) continue; ?>
                    <div class="floor-zone"><div class="zone-heading"><span><?= esc($area) ?></span><small><?= count($areaTables) ?> meja</small></div><div class="table-map">
                        <?php foreach ($areaTables as $table): $status = $table['status']; $label = $stateLabels[$status] ?? ucfirst($status); ?>
                            <button type="button" class="table-node <?= esc($status) ?>" data-table-name="<?= esc($table['name']) ?>" data-table-area="<?= esc($table['area']) ?>" data-table-capacity="<?= (int) $table['capacity'] ?>" aria-label="<?= esc($table['name']) ?>, <?= esc($label) ?>">
                                <span class="table-seat-icon" aria-hidden="true">▱</span><b><?= esc($table['code']) ?></b><small><?= (int) $table['capacity'] ?> kursi</small><em><?= esc($label) ?></em>
                            </button>
                        <?php endforeach ?>
                    </div></div>
                <?php endforeach ?>
            <?php endif ?>
        </div>
        <div class="floor-note"><span>i</span><p>Pilih meja untuk melihat ringkasan. Perubahan status reservasi belum dicatat ke database.</p></div>
    </section>
    <aside class="booking-side">
        <section class="panel booking-detail">
            <div class="panel-heading"><div><h2>Detail booking</h2><p>Contoh tampilan reservasi</p></div><span class="simulated-pill">SIMULASI</span></div>
            <div class="sample-booking-title"><span class="booking-avatar">DP</span><div><b>Demo Guest</b><small>Contoh reservasi · data fiktif</small></div></div>
            <div class="booking-facts"><div><small>TANGGAL &amp; JAM</small><b><?= esc(date('d M Y', strtotime($selectedDate))) ?> · 19.00</b></div><div><small>JUMLAH TAMU</small><b>4 orang</b></div><div><small>MEJA PILIHAN</small><b id="selectedTable">Meja Demo 3</b></div><div><small>KEPERLUAN</small><b>Makan malam</b></div></div>
            <div class="detail-status"><span class="status-dot reserved"></span><b>Contoh · menunggu konfirmasi</b></div>
            <button class="ops-button ops-button-primary full-width" type="button" data-simulated-action>Konfirmasi booking</button>
            <small class="simulated-note">Tombol contoh; reservasi tidak disimpan.</small>
        </section>
        <section class="panel schedule-panel"><div class="panel-heading"><div><h2>Jadwal contoh</h2><p>Hanya untuk pratinjau komponen</p></div></div>
            <article class="schedule-row"><span class="schedule-time">18.30</span><div><b>Demo Guest · 2 orang</b><small>Meja indoor · simulasi</small></div><span class="schedule-state pending">Contoh</span></article>
            <article class="schedule-row"><span class="schedule-time">19.00</span><div><b>Demo Guest · 4 orang</b><small>Meja D03 · simulasi</small></div><span class="schedule-state confirmed">Contoh</span></article>
            <article class="schedule-row"><span class="schedule-time">20.15</span><div><b>Demo Guest · 6 orang</b><small>Teras · simulasi</small></div><span class="schedule-state pending">Contoh</span></article>
        </section>
    </aside>
</div>
<?= $this->endSection() ?>
