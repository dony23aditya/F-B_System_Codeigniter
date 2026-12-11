<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#102538">
    <meta name="csrf-token" content="<?= esc(csrf_hash()) ?>">
    <meta name="description" content="SAHABIZ F&B Modern System — layar operasional">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="stylesheet" href="/assets/app.css">
    <link rel="stylesheet" href="/assets/demo.css">
    <link rel="stylesheet" href="/assets/operations.css">
    <title><?= esc($pageTitle ?? 'SAHABIZ') ?> · SAHABIZ</title>
</head>
<body class="ops-body module-<?= esc($activeModule) ?>">
<header class="ops-header">
    <div class="ops-header-main">
        <a class="ops-brand" href="/" aria-label="SAHABIZ Workspace">
            <img src="/assets/sahabiz-brand.jpg" alt="">
            <span><b>SAHABIZ</b><small>F&amp;B MODERN SYSTEM</small></span>
        </a>
        <div class="ops-context">
            <span class="ops-outlet"><i aria-hidden="true"></i><span><b><?= esc($outletName) ?></b><small>WORKSPACE DEMO</small></span></span>
            <span class="ops-demo-badge">DATA SIMULASI</span>
        </div>
        <div class="ops-user">
            <span class="ops-avatar"><?= esc(strtoupper(substr($userName ?: 'S', 0, 1))) ?></span>
            <span class="ops-user-name"><?= esc($userName ?: 'Pengguna') ?></span>
            <form method="post" action="/logout"><?= csrf_field() ?><button type="submit" class="ops-logout">Keluar</button></form>
        </div>
    </div>
    <nav class="ops-nav" aria-label="Navigasi modul SAHABIZ">
        <?php $modules = [
            ['pos', 'POS Kasir', '/pos', '▣'],
            ['booking', 'Booking Table', '/booking', '◷'],
            ['kds', 'Kitchen Display', '/kds', '⌁'],
            ['menu', 'Menu Makanan & Minuman', '/menu', '◈'],
            ['ai', 'AI Autopilot', '/ai-autopilot', '✦'],
            ['reports', 'Laporan & Analitik', '/reports', '▤'],
        ]; ?>
        <?php foreach ($modules as [$key, $label, $url, $glyph]): ?>
            <a class="ops-nav-link <?= $activeModule === $key ? 'is-active' : '' ?>" href="<?= esc($url) ?>" <?= $activeModule === $key ? 'aria-current="page"' : '' ?>><span aria-hidden="true"><?= esc($glyph) ?></span><?= esc($label) ?></a>
        <?php endforeach ?>
    </nav>
</header>
<main class="ops-container">
    <?= $this->renderSection('content') ?>
    <footer class="ops-footer"><a href="/">Workspace SAHABIZ</a><span>Demo outlet · pembayaran dan insight AI tidak memakai provider eksternal</span></footer>
</main>
<script src="/assets/operations.js" defer></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
