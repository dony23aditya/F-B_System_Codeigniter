<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#082e37">
<link rel="stylesheet" href="/assets/app.css"><link rel="stylesheet" href="/assets/setup.css"><link rel="stylesheet" href="/assets/company.css">
<title>Company Management · SAHABIZ</title>
</head>
<body class="company-page">
<header class="company-top"><a class="setup-brand" href="/"><img src="/assets/sahabiz-brand.jpg" alt="SAHABIZ"><span><b>SAHABIZ</b><small>F&amp;B Modern System</small></span></a><a class="setup-shortcut" href="/">Kembali ke workspace</a></header>
<main class="company-shell">
<div class="company-heading"><div><div class="setup-kicker">BUSINESS CONFIGURATION</div><h1>Company Management</h1><p>Kelola identitas, legalitas, kontak, dan preferensi dasar perusahaan.</p></div><span class="company-state <?= esc($company['status']) ?>"><?= $company['status'] === 'active' ? 'AKTIF' : 'NONAKTIF' ?></span></div>
<?php if ($success): ?><div class="company-alert success" role="status"><?= esc($success) ?></div><?php endif ?>
<?php if ($errors !== []): ?><div class="company-alert error" role="alert"><b>Periksa kembali formulir:</b><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul></div><?php endif ?>
<form method="post" action="/company/save" enctype="multipart/form-data" class="company-form">
<?= csrf_field() ?>
<section class="company-card"><div class="company-section-head"><span>01</span><div><h2>Identitas Perusahaan</h2><p>Nama resmi, nama komersial, dan logo perusahaan.</p></div></div>
<div class="company-grid">
<label class="field wide">Nama Perusahaan <em>*</em><input name="name" maxlength="180" required value="<?= esc(old('name', $company['name'] ?? '')) ?>" autocomplete="organization"></label>
<label class="field">Nama Komersial<input name="commercial_name" maxlength="180" value="<?= esc(old('commercial_name', $company['commercial_name'] ?? '')) ?>"></label>
<label class="field">Logo Perusahaan<input name="company_logo" type="file" accept="image/png,image/jpeg,image/webp"><small>PNG, JPG, atau WebP; maksimal 2 MB.</small></label>
<?php if (! empty($company['logo_path'])): ?><div class="logo-preview"><img src="<?= esc($company['logo_path']) ?>" alt="Logo perusahaan saat ini"><span>Logo tersimpan</span></div><?php endif ?>
<label class="field wide">Alamat<textarea name="address" rows="3" maxlength="4000" autocomplete="street-address"><?= esc(old('address', $company['address'] ?? '')) ?></textarea></label>
</div></section>
<section class="company-card"><div class="company-section-head"><span>02</span><div><h2>Lokasi &amp; Kontak</h2><p>Alamat administrasi dan kanal kontak resmi.</p></div></div>
<div class="company-grid">
<label class="field">Negara<input name="country" maxlength="80" value="<?= esc(old('country', $company['country'] ?? 'Indonesia')) ?>" autocomplete="country-name"></label>
<label class="field">Provinsi<input name="province" maxlength="100" value="<?= esc(old('province', $company['province'] ?? '')) ?>" autocomplete="address-level1"></label>
<label class="field">Kota<input name="city" maxlength="100" value="<?= esc(old('city', $company['city'] ?? '')) ?>" autocomplete="address-level2"></label>
<label class="field">Kecamatan<input name="district" maxlength="100" value="<?= esc(old('district', $company['district'] ?? '')) ?>"></label>
<label class="field">Kode Pos<input name="postal_code" maxlength="20" value="<?= esc(old('postal_code', $company['postal_code'] ?? '')) ?>" autocomplete="postal-code"></label>
<label class="field">Nomor Telepon<input name="phone" type="tel" maxlength="40" value="<?= esc(old('phone', $company['phone'] ?? '')) ?>" autocomplete="tel"></label>
<label class="field">Email<input name="email" type="email" maxlength="190" value="<?= esc(old('email', $company['email'] ?? '')) ?>" autocomplete="email"></label>
<label class="field">Website<input name="website" type="url" maxlength="255" placeholder="https://contoh.id" value="<?= esc(old('website', $company['website'] ?? '')) ?>" autocomplete="url"></label>
</div></section>
<section class="company-card"><div class="company-section-head"><span>03</span><div><h2>Legalitas &amp; Penanggung Jawab</h2><p>Nomor identitas usaha dan nama pihak terkait.</p></div></div>
<div class="company-grid">
<label class="field">NPWP<input name="npwp" maxlength="40" value="<?= esc(old('npwp', $company['npwp'] ?? '')) ?>"></label>
<label class="field">NIB<input name="nib" maxlength="40" value="<?= esc(old('nib', $company['nib'] ?? '')) ?>"></label>
<label class="field">Nama Pemilik<input name="owner_name" maxlength="160" value="<?= esc(old('owner_name', $company['owner_name'] ?? '')) ?>"></label>
<label class="field">Nama Penanggung Jawab<input name="person_in_charge" maxlength="160" value="<?= esc(old('person_in_charge', $company['person_in_charge'] ?? '')) ?>"></label>
</div></section>
<section class="company-card"><div class="company-section-head"><span>04</span><div><h2>Preferensi Perusahaan</h2><p>Mata uang, zona waktu, bahasa, dan status perusahaan.</p></div></div>
<div class="company-grid">
<label class="field">Mata Uang <em>*</em><input name="currency" minlength="3" maxlength="3" required value="<?= esc(old('currency', $company['currency'] ?? 'IDR')) ?>" autocapitalize="characters"><small>Kode mata uang 3 karakter, misalnya IDR.</small></label>
<label class="field">Zona Waktu <em>*</em><input name="timezone" maxlength="64" required value="<?= esc(old('timezone', $company['timezone'] ?? 'Asia/Jakarta')) ?>" placeholder="Asia/Jakarta"></label>
<label class="field">Bahasa<input name="language" maxlength="32" value="<?= esc(old('language', $company['language'] ?? 'id')) ?>" placeholder="id"></label>
<label class="field">Status Perusahaan<select name="status" required><option value="active" <?= old('status', $company['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif</option><option value="inactive" <?= old('status', $company['status'] ?? 'active') === 'inactive' ? 'selected' : '' ?>>Nonaktif</option></select></label>
</div></section>
<div class="company-actions"><a class="company-cancel" href="/">Batal</a><button class="company-save" type="submit">Simpan profil perusahaan</button></div>
</form>
<footer class="company-footer">SAHABIZ · Company Management <span>Perubahan dicatat pada audit log.</span></footer>
</main>
</body>
</html>
