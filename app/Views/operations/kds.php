<?= $this->extend('operations/layout') ?>
<?= $this->section('content') ?>
<?php
$columns = [
    'queued' => ['Antrean', 'Menunggu dimasak', 'queued'],
    'preparing' => ['Sedang diproses', 'Tiket aktif di dapur', 'preparing'],
    'ready' => ['Siap disajikan', 'Menunggu pengantaran', 'ready'],
];
$grouped = ['queued' => [], 'preparing' => [], 'ready' => []];
foreach ($tickets as $ticket) if (isset($grouped[$ticket['status']])) $grouped[$ticket['status']][] = $ticket;
$preview = [
    ['order_no' => 'DEMO-KDS-101', 'status' => 'queued', 'priority' => 'urgent', 'table_name' => 'Meja Demo 3', 'elapsed_minutes' => 3, 'items' => [['product_name' => 'DEMO · Nasi Ayam Panggang', 'quantity' => 2, 'notes' => 'Contoh tiket']]],
    ['order_no' => 'DEMO-KDS-102', 'status' => 'preparing', 'priority' => 'normal', 'table_name' => 'Take away', 'elapsed_minutes' => 8, 'items' => [['product_name' => 'DEMO · Es Kopi Susu', 'quantity' => 1, 'notes' => 'Contoh tiket']]],
    ['order_no' => 'DEMO-KDS-103', 'status' => 'ready', 'priority' => 'high', 'table_name' => 'Meja Demo 1', 'elapsed_minutes' => 12, 'items' => [['product_name' => 'DEMO · Roti Bakar Cokelat', 'quantity' => 1, 'notes' => 'Contoh tiket']]],
];
?>
<section class="module-hero">
    <div><div class="ops-eyebrow">KITCHEN MANAGEMENT SYSTEM</div><h1>Kitchen Display System</h1><p>Antrean tiket demo outlet dengan prioritas, waktu tunggu, dan tahap persiapan.</p></div>
    <div class="hero-actions"><span class="demo-label"><i></i> <?= empty($tickets) ? 'CONTOH LAYOUT' : 'ORDER DEMO TERSIMPAN' ?></span><button class="ops-button ops-button-muted" type="button" onclick="location.reload()">↻ Muat ulang</button></div>
</section>
<?php if (empty($tickets)): ?><div class="simulation-banner"><b>Contoh tampilan KDS.</b> Kartu di bawah bukan pesanan tersimpan. Kirim order dari POS untuk menampilkan tiket demo yang dapat diproses.</div><?php endif ?>
<div class="kds-summary">
    <?php foreach ($columns as $key => [$title, $subtitle, $class]): ?><div class="kds-summary-card"><span class="kds-summary-icon <?= esc($class) ?>"><?= $key === 'queued' ? '◷' : ($key === 'preparing' ? '⌁' : '✓') ?></span><div><b><?= count($grouped[$key]) ?></b><small><?= esc($title) ?></small></div></div><?php endforeach ?>
    <div class="kds-clock-card"><span>WAKTU LOKAL</span><b><?= esc(date('H:i')) ?></b><small>Asia/Jakarta · demo</small></div>
</div>
<div class="kds-board <?= empty($tickets) ? 'is-preview' : '' ?>">
    <?php foreach ($columns as $status => [$title, $subtitle, $class]): ?>
        <section class="kds-column">
            <div class="kds-column-head"><div><span class="kds-status-mark <?= esc($class) ?>"></span><h2><?= esc($title) ?></h2><small><?= esc($subtitle) ?></small></div><span class="kds-count"><?= empty($tickets) ? '—' : count($grouped[$status]) ?></span></div>
            <div class="kds-card-list">
                <?php $cards = empty($tickets) ? array_values(array_filter($preview, static fn ($ticket) => $ticket['status'] === $status)) : $grouped[$status]; ?>
                <?php if ($cards === []): ?><div class="kds-empty">Belum ada tiket pada tahap ini.</div><?php endif ?>
                <?php foreach ($cards as $ticket): $isPreview = empty($tickets); $priority = $ticket['priority'] ?? 'normal'; ?>
                    <article class="ticket-card priority-<?= esc($priority) ?>" data-ticket-id="<?= $isPreview ? '' : (int) $ticket['ticket_id'] ?>" data-ticket-status="<?= esc($status) ?>">
                        <div class="ticket-top"><div><b><?= esc($ticket['order_no']) ?></b><small><?= esc($ticket['table_name']) ?></small></div><span class="ticket-age <?= (int) $ticket['elapsed_minutes'] >= 10 ? 'is-late' : '' ?>"><?= (int) $ticket['elapsed_minutes'] ?> mnt</span></div>
                        <div class="ticket-priority <?= esc($priority) ?>"><?= $priority === 'urgent' ? 'Prioritas tinggi' : ($priority === 'high' ? 'Prioritas' : 'Reguler') ?></div>
                        <ul class="ticket-items"><?php foreach ($ticket['items'] as $item): ?><li><b><?= (int) $item['quantity'] ?>×</b><span><?= esc($item['product_name']) ?><small><?= esc($item['notes'] ?: '—') ?></small></span></li><?php endforeach ?></ul>
                        <?php if (! $isPreview): ?>
                            <label class="priority-select-label">Prioritas<select data-kds-priority data-ticket-id="<?= (int) $ticket['ticket_id'] ?>"><option value="normal" <?= $priority === 'normal' ? 'selected' : '' ?>>Normal</option><option value="high" <?= $priority === 'high' ? 'selected' : '' ?>>Tinggi</option><option value="urgent" <?= $priority === 'urgent' ? 'selected' : '' ?>>Mendesak</option></select></label>
                            <button type="button" class="ops-button <?= $status === 'ready' ? 'ops-button-muted' : 'ops-button-primary' ?> ticket-action" data-kds-next="<?= $status === 'queued' ? 'preparing' : ($status === 'preparing' ? 'ready' : 'completed') ?>" data-ticket-id="<?= (int) $ticket['ticket_id'] ?>"><?= $status === 'queued' ? 'Mulai memasak →' : ($status === 'preparing' ? 'Tandai siap →' : 'Tandai diambil ✓') ?></button>
                        <?php else: ?><div class="ticket-preview-note">Contoh kartu · tidak tersimpan</div><?php endif ?>
                    </article>
                <?php endforeach ?>
            </div>
        </section>
    <?php endforeach ?>
</div>
<div class="ops-toast" id="opsToast" role="status" aria-live="polite"></div>
<?= $this->endSection() ?>
