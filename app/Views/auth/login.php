<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#082e37"><meta name="csrf-token" content="<?= esc(csrf_hash()) ?>">
<link rel="manifest" href="/manifest.webmanifest"><link rel="stylesheet" href="/assets/app.css"><link rel="stylesheet" href="/assets/demo.css">
<title>Masuk · SAHABIZ F&amp;B Modern System</title></head>
<body class="demo-auth">
<main class="login-wrap"><section class="login-brand"><a href="/" class="auth-logo"><img src="/assets/sahabiz-brand.jpg" alt="SAHABIZ"><span><b>SAHABIZ</b><small>F&amp;B MODERN SYSTEM</small></span></a>
<div class="brand-pitch"><div class="auth-kicker">OPERASIONAL F&amp;B TERINTEGRASI</div><h1>Dari pesanan<br>ke <em>pengalaman.</em></h1><p>Demo POS, meja, dapur, dan pembayaran simulasi dalam satu workspace.</p></div>
<div class="auth-meta"><span class="demo-dot"></span> LINGKUNGAN SIMULASI · TANPA TRANSAKSI NYATA</div></section>
<section class="login-panel"><div class="login-box"><div class="eyebrow">AKSES DEMO</div><h2>Masuk ke SAHABIZ</h2><p class="muted">Gunakan akun kasir demo untuk mencoba alur POS.</p>
<?php if (! empty($error)): ?><div class="login-error" role="alert"><?= esc($error) ?></div><?php endif ?>
<form method="post" action="/login">
<?= csrf_field() ?>
<label for="email">Username</label><input id="email" name="email" type="email" autocomplete="username" value="<?= esc(old('email') ?? 'kasir.demo@sahabiz.id') ?>" required>
<label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" value="DemoPOS2026!" required>
<button class="primary-btn" type="submit">Masuk ke demo <span>→</span></button>
</form>
<aside class="credentials"><b>Akun demo</b><div><span>Username</span><code>kasir.demo@sahabiz.id</code></div><div><span>Password</span><code>DemoPOS2026!</code></div><small>Akun dan data ini hanya untuk simulasi publik. Jangan gunakan untuk data bisnis nyata.</small></aside>
</div><footer class="login-footer">© <?= date('Y') ?> SAHABIZ · PWA responsif</footer></section></main>
<script>if('serviceWorker'in navigator)addEventListener('load',()=>navigator.serviceWorker.register('/service-worker.js'));</script>
</body></html>
